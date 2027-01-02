# Praktikum Pemrograman Web (INF11197)

Proyek praktikum mata kuliah **Pemrograman Web (INF11197)** — Semester V, Jurusan Teknik Informatika, Fakultas Teknik dan Teknologi Kemaritiman, Universitas Maritim Raja Ali Haji.

- **Nama:** Muhammad Fauzi
- **NIM:** 2401020160
- **Framework:** Laravel 13
- **PHP:** 8.3

## Daftar Pertemuan

| Minggu | Materi | Tag |
| ------ | ------ | ---------- |
| 9 | Pengenalan Laravel dan Pola MVC (Model + data contoh array, route, controller, Blade, 404) | `minggu-9` |
| 10 | Migration, Eloquent, Relasi Kategori–Buku, CRUD dan Validasi | `minggu-10` |
| 11 | Autentikasi, Session, Middleware, dan CSRF | `minggu-11` |
| 12 | Otorisasi Multi-Role (admin/pembaca), Gate, dan Keamanan Input | `minggu-12` |
| 13 | Perencanaan Praktik Aplikasi Terintegrasi (rancangan filter katalog) | `minggu-13` |
| 14 | Implementasi dan Integrasi Katalog (filter judul/kategori, pengujian, perbaikan) | `minggu-14` |
| 15 | UAT, uji keamanan, perbaikan, deployment lokal, dan demonstrasi | `minggu-15` |

## Struktur Penting

```
app/Models/Buku.php                             # Model buku
app/Models/User.php                             # Model akun (autentikasi dan role)
app/Http/Controllers/BukuController.php         # Controller buku
app/Http/Controllers/Auth/LoginController.php   # Login dan logout
app/Http/Middleware/PreventBackHistoryCache.php # Cegah cache halaman setelah logout
app/Providers/AppServiceProvider.php            # Gate kelola-buku
routes/web.php                                  # Definisi route
resources/views/buku/                           # Blade: daftar dan form buku
resources/views/auth/login.blade.php            # Blade: form login
database/migrations/                            # Struktur tabel kategoris, bukus, dan role users
database/seeders/                               # Data awal kategori dan buku
```

## Cara Menjalankan

1. Salin konfigurasi environment:

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

2. Sesuaikan koneksi basis data pada `.env` (MySQL/MariaDB):

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=praktikum_web_new
   DB_USERNAME=root
   DB_PASSWORD=
   SESSION_DRIVER=file
   ```

3. Buat basis data lalu jalankan migrasi dan seeder:

   ```bash
   mysql -u root -e "CREATE DATABASE praktikum_web_new"
   php artisan migrate --seed
   ```

4. Jalankan server lokal:

   ```bash
   php artisan serve
   ```

5. Buka <http://127.0.0.1:8000/buku>.

Panduan lokal lengkap (termasuk pembuatan akun uji dan pembersihan cache rate limiter) ada di
[`docs/minggu-15/deployment.md`](docs/minggu-15/deployment.md). Jalankan tes otomatis dengan
`php artisan test`.

## URL Pengujian Minggu 9

| URL | Hasil |
| --- | ----- |
| `/buku` | Daftar empat buku contoh (BK001–BK004) |
| `/buku?cari=Laravel` | Hanya BK002 |
| `/buku/BK004` | Detail BK004 |
| `/buku/BK999` | HTTP 404 |

## URL Pengujian Minggu 10

| Method | URL | Hasil |
| ------ | --- | ----- |
| GET | `/buku` | Daftar buku beserta nama kategorinya |
| GET | `/buku/create` | Form tambah buku |
| POST | `/buku` | Menyimpan buku baru (validasi kode unik) |
| GET | `/buku/{id}/edit` | Form ubah buku dengan nilai lama |
| PUT | `/buku/{id}` | Menyimpan perubahan buku |
| DELETE | `/buku/{id}` | Menghapus buku |

Route resource dijalankan dengan `Route::resource('buku', BukuController::class)->except('show')`,
sehingga halaman detail minggu 9 tidak lagi dipakai.

## URL Pengujian Minggu 11

| Method | URL | Hasil |
| ------ | --- | ----- |
| GET | `/login` | Form login |
| POST | `/login` | Validasi dan autentikasi akun |
| POST | `/logout` | Mengakhiri session lalu kembali ke `/login` |
| GET | `/buku` | Hanya untuk pengguna yang sudah login |

Route `/buku` dilindungi middleware `auth`. Pengunjung tanpa session dialihkan ke `/login`.

### Membuat akun uji

Akun uji dibuat melalui tinker dengan kata sandi pilihan sendiri (jangan gunakan kata sandi
asli dan jangan menuliskan kata sandi ke laporan):

```bash
php artisan tinker --execute="\App\Models\User::updateOrCreate(
    ['email' => 'mahasiswa@example.test'],
    ['name' => 'Mahasiswa Praktikum', 'password' => \Illuminate\Support\Facades\Hash::make('GANTI_DENGAN_SANDI_KUAT')]
);"
```

### Catatan keamanan

- `Auth::attempt()` mencocokkan email dengan hash kata sandi pada tabel `users`.
- Session diregenerasi setelah login dan diinvalidasi saat logout.
- Seluruh form POST memakai `@csrf`.
- Laravel 13 mengizinkan POST same-origin melalui header `Sec-Fetch-Site`, sehingga uji
  "POST tanpa token" harus dilakukan dari origin lain (misalnya `curl`) agar memperoleh HTTP 419.
- Middleware `PreventBackHistoryCache` menambahkan header `Cache-Control: no-store` agar
  tombol Back tidak menampilkan halaman `/buku` setelah logout.

## URL Pengujian Minggu 12

Migrasi `add_role_to_users_table` menambahkan kolom `role` dengan nilai bawaan `pembaca`.
Akun `mahasiswa@example.test` diubah menjadi `admin`, sedangkan akun baru
`pembaca@example.test` memakai role `pembaca`. Peran tidak dimasukkan ke `$fillable`
agar tidak dapat diubah melalui mass assignment.

| Method | URL | Admin | Pembaca |
| ------ | --- | ----- | ------- |
| GET | `/buku` | 200 daftar + tombol tulis | 200 daftar tanpa tombol tulis |
| GET | `/buku/create` | 200 form | 403 Forbidden |
| POST | `/buku` | 302 jika valid, 302 + error jika tidak valid | 403, data tetap |
| GET | `/buku/{buku}/edit` | 200 form | 403 Forbidden |
| PUT/PATCH | `/buku/{buku}` | 302 jika valid | 403 Forbidden |
| DELETE | `/buku/{buku}` | 302 | 403 Forbidden |
| POST | `/buku` tanpa token CSRF | 419 Page Expired | 419 Page Expired |

Otorisasi dilakukan di dua lapisan: `Gate::define('kelola-buku', ...)` dan middleware
`can:kelola-buku` pada route tulis, sedangkan directive `@can('kelola-buku')` pada Blade
hanya menyembunyikan tombol. Pengunjung tanpa login tetap dialihkan ke `/login` oleh
middleware `auth`.

### Catatan issue keamanan

Saat pengujian peer, route tulis sempat hanya dilindungi `auth` sementara tombol
disembunyikan di Blade. Pembaca yang mengirim `POST /buku` langsung masih berhasil
menyimpan data. Perbaikan berupa grup route `can:kelola-buku` di `routes/web.php`;
setelah perbaikan pembaca memperoleh HTTP 403 dan jumlah buku tidak berubah. Detail
langkah reproduksi dan uji ulang dicatat pada laporan Pertemuan 12.

## Rancangan Minggu 13

Pertemuan 13 berfokus pada rancangan dan belum menambah kode fitur. Artefak rancangan tersimpan
di folder [`docs/minggu-13`](docs/minggu-13/):

- [Lembar kebutuhan dan matriks peran](docs/minggu-13/kebutuhan.md)
- [Skema tiga tabel](docs/minggu-13/skema-data.md)
- [Alur MVC dan rencana route](docs/minggu-13/alur-mvc.md)
- [Wireframe rancangan](docs/minggu-13/wireframe.md)
- [Backlog dan kriteria penerimaan](docs/minggu-13/backlog.md)
- [Catatan konsultasi dan revisi rancangan](docs/minggu-13/konsultasi.md)

Rencana implementasi Modul 14 adalah filter `GET /buku` dengan parameter `cari` (judul) dan
`kategori_id` (kategori) pada branch `praktik/filter-buku`. Wireframe pada dokumen tersebut
adalah artefak rancangan, bukan tangkapan layar program yang sudah dijalankan.

## URL Pengujian Minggu 14

Implementasi dilakukan pada branch `praktik/filter-buku` dan digabungkan ke `main` dengan tag
`minggu-14`. Perubahan dibatasi pada `BukuController@index`, `resources/views/buku/index.blade.php`,
tes fitur, dan README. Model, migration, route, dan view form tidak diubah.

| Method | URL | Hasil |
| ------ | --- | ----- |
| GET | `/buku` | Semua buku beserta form filter `cari` dan `kategori_id` |
| GET | `/buku?cari=Laravel` | Hanya BK002 Belajar Laravel |
| GET | `/buku?kategori_id=1` | BK001 Dasar PHP dan BK002 Belajar Laravel (kategori Pemrograman) |
| GET | `/buku?cari=TidakAda` | Pesan `Buku tidak ditemukan.` |
| GET | `/buku?cari=&kategori_id=` | Filter kosong diabaikan; semua buku tampil |
| GET | `/buku?kategori_id=999` | Ditolak validasi, dialihkan ke `/buku` dengan pesan kesalahan |
| GET | `/buku/create` | Admin 200 form; pembaca 403 Forbidden |

Admin tetap melihat tautan Tambah Buku, kolom Aksi, tautan Ubah, dan tombol Hapus. Pembaca
tetap dapat mencari dan memfilter tanpa melihat atau mengakses fungsi tulis. Validasi filter
menolak `cari` lebih dari 100 karakter serta `kategori_id` yang bukan bilangan bulat atau tidak
ada di tabel `kategoris`, menampilkan pesan kesalahan, dan mempertahankan input terakhir.

### Catatan issue filter

Saat pengujian ditemukan validasi GET bawaan (`$request->validate`) mengalihkan ke
`url()->previous()` sehingga pesan kesalahan tidak tampil dan permintaan berulang dapat
mengalihkan ke URL yang sama. Temuan dicatat pada issue #2:
<https://github.com/HUBfauzi/praktikum-web-new/issues/2>. Perbaikan memakai `Validator` dan
mengalihkan eksplisit ke `route('buku.index')` dengan error serta old input, kemudian view
menampilkan daftar pesan validasi. Pengujian fitur dijalankan dengan `php artisan test`
(15 tes lulus).

## UAT, Keamanan, dan Demo Minggu 15

Pertemuan 15 melengkapi UAT dua peran, uji keamanan manual, dan satu siklus perbaikan issue pada
branch `praktik/minggu-15`, lalu digabungkan ke `main` dengan tag `minggu-15`. CRUD, login, relasi
kategori-buku, serta otorisasi route dari Modul 11--14 tetap dipertahankan.

Artefak dokumentasi tersimpan di [`docs/minggu-15`](docs/minggu-15/):

- [Ringkasan dan daftar artefak](docs/minggu-15/README.md)
- [Matriks UAT dan uji keamanan](docs/minggu-15/matriks-uat.md)
- [Catatan perbaikan issue #3 dan uji ulang](docs/minggu-15/catatan-perbaikan.md)
- [Uji keamanan manual](docs/minggu-15/keamanan.md)
- [Cara menjalankan, bukti konfigurasi tanpa rahasia, dan checklist deployment](docs/minggu-15/deployment.md)
- [Skenario demo, refleksi pengguna, dan evaluasi](docs/minggu-15/demo-refleksi.md)
- Tangkapan layar aplikasi asli di [`docs/minggu-15/bukti`](docs/minggu-15/bukti/)

### Perbaikan keamanan login (issue #3)

Saat uji keamanan manual ditemukan percobaan login gagal berulang tidak dibatasi. Temuan dicatat
pada issue [#3](https://github.com/HUBfauzi/praktikum-web-new/issues/3), diperbaiki dengan named
rate limiter `login` (5 percobaan per menit per kombinasi email huruf kecil + IP) dan middleware
`throttle:login` pada `POST /login`, lalu diuji ulang. Percobaan ke-6 mendapat HTTP 429 dengan
header `Retry-After`; email lain dari IP yang sama tidak ikut terblokir.

### Hasil pengujian

| Perintah | Hasil |
| --- | --- |
| `php artisan test --filter=AksesBukuTest` | 4 tes lulus, 5 assertion |
| `php artisan test --filter=LoginRateLimitTest` | 3 tes lulus, 31 assertion |
| `php artisan test` | 22 tes lulus, 105 assertion |

Uji keamanan manual (CSRF tanpa token -> 419, validasi input, XSS ter-escape, akses tamu, dan rate
limit) dilakukan terhadap aplikasi lokal `http://127.0.0.1:8000`; rinciannya ada di
[`docs/minggu-15/matriks-uat.md`](docs/minggu-15/matriks-uat.md).

### Status deployment

**Belum dideploy** ke staging/hosting karena tidak tersedia/diizinkan. Aplikasi didemonstrasikan
secara lokal dengan `php artisan serve --host=127.0.0.1 --port=8000` (`APP_ENV=local`,
`APP_DEBUG=true`). Konfigurasi produksi (`APP_ENV=production`, `APP_DEBUG=false`, document root ke
`public`, `composer install --no-dev --optimize-autoloader`, `php artisan optimize`) dan
keterbatasannya dijelaskan di [`docs/minggu-15/deployment.md`](docs/minggu-15/deployment.md).
Kata sandi akun uji dan nilai rahasia `.env` tidak ditulis di repository maupun laporan.

## Catatan

- File `.env` tidak di-commit (lihat `.gitignore`).
- Setiap minggu disimpan sebagai commit terpisah agar riwayat pengerjaan terlihat pada `git log`.
