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
| 11 | Autentikasi dan Otorisasi | `minggu-11` |

## Struktur Penting

```
app/Models/Buku.php                        # Model buku
app/Http/Controllers/BukuController.php    # Controller buku
routes/web.php                             # Definisi route
resources/views/buku/                      # Blade: daftar, detail, form
database/migrations/                       # Struktur tabel kategoris & bukus
database/seeders/                          # Data awal kategori dan buku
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

## Catatan

- File `.env` tidak di-commit (lihat `.gitignore`).
- Setiap minggu disimpan sebagai commit terpisah agar riwayat pengerjaan terlihat pada `git log`.
