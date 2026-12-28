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

## Catatan

- File `.env` tidak di-commit (lihat `.gitignore`).
- Setiap minggu disimpan sebagai commit terpisah agar riwayat pengerjaan terlihat pada `git log`.
