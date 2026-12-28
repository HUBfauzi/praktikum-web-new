<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BukuFilterTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $pembaca;

    private Kategori $pemrograman;

    private Kategori $basisData;

    private Buku $dasarPhp;

    private Buku $belajarLaravel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'name' => 'Admin Uji',
            'email' => 'admin@example.test',
        ]);
        $this->admin->forceFill(['role' => 'admin'])->save();

        $this->pembaca = User::factory()->create([
            'name' => 'Pembaca Uji',
            'email' => 'pembaca@example.test',
        ]);

        $this->pemrograman = Kategori::create(['nama' => 'Pemrograman']);
        $this->basisData = Kategori::create(['nama' => 'Basis Data']);

        $this->dasarPhp = Buku::create([
            'kode' => 'BK001',
            'judul' => 'Dasar PHP',
            'kategori_id' => $this->pemrograman->id,
        ]);
        $this->belajarLaravel = Buku::create([
            'kode' => 'BK002',
            'judul' => 'Belajar Laravel',
            'kategori_id' => $this->pemrograman->id,
        ]);
    }

    public function test_admin_mencari_judul_laravel(): void
    {
        $this->actingAs($this->admin)
            ->get('/buku?cari=Laravel')
            ->assertOk()
            ->assertSee('BK002')
            ->assertSee('Belajar Laravel')
            ->assertDontSee('BK001')
            ->assertSee('Tambah Buku')
            ->assertSee('Aksi')
            ->assertSee('value="Laravel"', false);
    }

    public function test_pembaca_mencari_judul_tanpa_aksi_tulis(): void
    {
        $this->actingAs($this->pembaca)
            ->get('/buku?cari=Laravel')
            ->assertOk()
            ->assertSee('BK002')
            ->assertDontSee('BK001')
            ->assertDontSee('Tambah Buku')
            ->assertDontSee('Aksi')
            ->assertDontSee('Ubah')
            ->assertDontSee('Hapus');
    }

    public function test_filter_kategori_pemrograman_menampilkan_dua_buku(): void
    {
        $this->actingAs($this->admin)
            ->get('/buku?kategori_id='.$this->pemrograman->id)
            ->assertOk()
            ->assertSee('BK001')
            ->assertSee('BK002')
            ->assertSee('value="'.$this->pemrograman->id.'" selected', false);
    }

    public function test_pencarian_tanpa_hasil_menampilkan_pesan_kosong(): void
    {
        $this->actingAs($this->admin)
            ->get('/buku?cari=TidakAda')
            ->assertOk()
            ->assertSee('Buku tidak ditemukan.')
            ->assertDontSee('BK001')
            ->assertDontSee('BK002');
    }

    public function test_nilai_filter_kosong_menampilkan_semua_buku(): void
    {
        $this->actingAs($this->pembaca)
            ->get('/buku?cari=&kategori_id=')
            ->assertOk()
            ->assertSee('BK001')
            ->assertSee('BK002');
    }

    public function test_cari_lebih_dari_100_karakter_ditolak_dengan_pesan_dan_input_dipertahankan(): void
    {
        $cari = str_repeat('A', 101);

        $this->actingAs($this->admin)
            ->followingRedirects()
            ->get('/buku?cari='.$cari)
            ->assertOk()
            ->assertSee('The cari field must not be greater than 100 characters.')
            ->assertSee($cari);
    }

    public function test_kategori_id_tidak_ada_ditolak_dan_tidak_mengalihkan_ke_url_yang_sama(): void
    {
        $url = '/buku?kategori_id=999';

        $this->actingAs($this->admin)
            ->get($url)
            ->assertRedirect('/buku')
            ->assertSessionHasErrors('kategori_id')
            ->assertSessionHasInput('kategori_id', '999');

        $this->actingAs($this->admin)
            ->get($url)
            ->assertRedirect('/buku');

        $this->actingAs($this->admin)
            ->followingRedirects()
            ->get($url)
            ->assertOk()
            ->assertSee('The selected kategori id is invalid.');
    }

    public function test_kategori_id_bukan_angka_ditolak(): void
    {
        $this->actingAs($this->admin)
            ->followingRedirects()
            ->get('/buku?kategori_id=abc')
            ->assertOk()
            ->assertSee('The kategori id field must be an integer.');
    }

    public function test_kata_kunci_dengan_tag_html_di_escape_pada_input(): void
    {
        $this->actingAs($this->admin)
            ->get('/buku?cari='.urlencode('<b>Uji</b>'))
            ->assertOk()
            ->assertSee('value="&lt;b&gt;Uji&lt;/b&gt;"', false)
            ->assertDontSee('value="<b>Uji</b>"', false);
    }

    public function test_pembaca_tetap_ditolak_pada_semua_route_tulis(): void
    {
        $this->actingAs($this->pembaca)->get('/buku/create')->assertForbidden();
        $this->actingAs($this->pembaca)->get('/buku/'.$this->dasarPhp->id.'/edit')->assertForbidden();
        $this->actingAs($this->pembaca)->post('/buku', [
            'kode' => 'BK910',
            'judul' => 'Tidak Boleh',
            'kategori_id' => $this->pemrograman->id,
        ])->assertForbidden();
        $this->actingAs($this->pembaca)->put('/buku/'.$this->dasarPhp->id, [
            'kode' => 'BK001',
            'judul' => 'Diubah Pembaca',
            'kategori_id' => $this->pemrograman->id,
        ])->assertForbidden();
        $this->actingAs($this->pembaca)->delete('/buku/'.$this->dasarPhp->id)->assertForbidden();

        $this->assertDatabaseCount('bukus', 2);
        $this->assertDatabaseHas('bukus', ['kode' => 'BK001', 'judul' => 'Dasar PHP']);
    }

    public function test_admin_tetap_dapat_menambah_mengubah_dan_menghapus_buku(): void
    {
        $this->actingAs($this->admin)->post('/buku', [
            'kode' => 'BK901',
            'judul' => 'Buku Uji',
            'kategori_id' => $this->basisData->id,
        ])->assertRedirect(route('buku.index'));

        $this->assertDatabaseHas('bukus', ['kode' => 'BK901', 'judul' => 'Buku Uji']);

        $buku = Buku::where('kode', 'BK901')->firstOrFail();

        $this->actingAs($this->admin)
            ->get('/buku/'.$buku->id.'/edit')
            ->assertOk()
            ->assertSee('Ubah Buku');

        $this->actingAs($this->admin)->put('/buku/'.$buku->id, [
            'kode' => 'BK901',
            'judul' => 'Buku Uji Diubah',
            'kategori_id' => $this->pemrograman->id,
        ])->assertRedirect(route('buku.index'));

        $this->assertDatabaseHas('bukus', ['kode' => 'BK901', 'judul' => 'Buku Uji Diubah']);

        $this->actingAs($this->admin)
            ->delete('/buku/'.$buku->id)
            ->assertRedirect(route('buku.index'));

        $this->assertDatabaseMissing('bukus', ['kode' => 'BK901']);
    }

    public function test_validasi_kode_duplikat_dan_judul_kosong_tetap_berjalan(): void
    {
        $this->actingAs($this->admin)->post('/buku', [
            'kode' => 'BK001',
            'judul' => 'Duplikat',
            'kategori_id' => $this->pemrograman->id,
        ])->assertSessionHasErrors('kode');

        $this->actingAs($this->admin)->post('/buku', [
            'kode' => 'BK902',
            'judul' => '',
            'kategori_id' => $this->pemrograman->id,
        ])->assertSessionHasErrors('judul');

        $this->assertDatabaseCount('bukus', 2);
    }

    public function test_pengunjung_tanpa_login_dialihkan_ke_login(): void
    {
        $this->get('/buku')->assertRedirect(route('login'));
    }
}
