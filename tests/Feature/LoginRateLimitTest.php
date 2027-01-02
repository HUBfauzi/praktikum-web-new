<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class LoginRateLimitTest extends TestCase
{
    use RefreshDatabase;

    private string $password;

    protected function setUp(): void
    {
        parent::setUp();

        $this->password = Str::password(24);
    }

    private function akun(string $email): User
    {
        return User::create([
            'name' => 'Pengguna Uji',
            'email' => $email,
            'password' => Hash::make($this->password),
        ]);
    }

    public function test_percobaan_gagal_kelima_berikutnya_ditolak_429(): void
    {
        $this->akun('uji-batas@example.test');

        for ($i = 0; $i < 5; $i++) {
            $this->from('/login')
                ->post('/login', [
                    'email' => 'uji-batas@example.test',
                    'password' => 'sandi-salah-uji',
                ])
                ->assertRedirect('/login')
                ->assertSessionHasErrors('email');
        }

        $response = $this->from('/login')
            ->post('/login', [
                'email' => 'uji-batas@example.test',
                'password' => 'sandi-salah-uji',
            ]);

        $response->assertStatus(429);
        $response->assertSee('Terlalu banyak percobaan login');
        $response->assertHeader('Retry-After');
    }

    public function test_email_lain_tidak_ikut_terblokir(): void
    {
        $this->akun('suatu@example.test');
        $this->akun('dua@example.test');

        for ($i = 0; $i < 5; $i++) {
            $this->from('/login')->post('/login', [
                'email' => 'suatu@example.test',
                'password' => 'sandi-salah-uji',
            ]);
        }

        $this->from('/login')
            ->post('/login', [
                'email' => 'SUATU@example.test',
                'password' => 'sandi-salah-uji',
            ])
            ->assertStatus(429);

        $this->from('/login')
            ->post('/login', [
                'email' => 'dua@example.test',
                'password' => 'sandi-salah-uji',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');
    }

    public function test_login_benar_sebelum_batas_tetap_berhasil(): void
    {
        $this->akun('benar@example.test');

        for ($i = 0; $i < 4; $i++) {
            $this->from('/login')->post('/login', [
                'email' => 'benar@example.test',
                'password' => 'sandi-salah-uji',
            ]);
        }

        $this->post('/login', [
            'email' => 'benar@example.test',
            'password' => $this->password,
        ])->assertRedirect('/buku');

        $this->assertAuthenticated();
    }
}
