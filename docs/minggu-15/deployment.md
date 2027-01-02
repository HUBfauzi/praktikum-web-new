# Deployment, Lingkungan Lokal, dan Bukti Konfigurasi

## 1. Status deployment

**Belum dideploy** ke staging maupun hosting. Staging/hosting tidak tersedia dan tidak diizinkan
dosen untuk digunakan pada praktikum ini, sehingga aplikasi dijalankan dan didemonstrasikan secara
lokal dengan `php artisan serve` di `http://127.0.0.1:8000`.

Keterbatasan lingkungan lokal yang perlu dicatat jujur:

- `APP_ENV=local` dan `APP_DEBUG=true`; bukan konfigurasi produksi.
- Server pengembangan PHP (`php artisan serve`) hanya untuk pengembangan/demonstrasi, bukan layanan
  produksi.
- Koneksi HTTP tanpa TLS, tanpa domain publik, dan hanya dapat diakses dari mesin lokal.
- Basis data MySQL lokal `praktikum_web_new`; bukan basis data bersama/staging.
- Rate limiter login memakai cache `database` lokal; pada produksi perlu cache store yang sesuai
  (misalnya Redis/database terkelola).

## 2. Bukti konfigurasi aktif (tanpa rahasia)

Nilai di bawah dibaca dari konfigurasi aktif aplikasi lokal. `APP_KEY`, `DB_PASSWORD`, dan rahasia
lain tidak ditulis; `.env` tidak di-commit karena tercantum di `.gitignore`.

| Kunci | Nilai aktif (tidak rahasia) |
| --- | --- |
| `APP_NAME` | `Laravel` |
| `APP_ENV` | `local` |
| `APP_DEBUG` | `true` |
| `APP_URL` | `http://localhost:8000` |
| URL demonstrasi | `http://127.0.0.1:8000` |
| `APP_KEY` | *(disamarkan; hanya ada di `.env` lokal)* |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` / `DB_PORT` | `127.0.0.1` / `3306` |
| `DB_DATABASE` | `praktikum_web_new` |
| `DB_USERNAME` / `DB_PASSWORD` | *(terisi di `.env` lokal; disamarkan)* |
| `SESSION_DRIVER` | `file` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `database` |
| `LOG_CHANNEL` / `LOG_LEVEL` | `stack` / `debug` |
| `MAIL_MAILER` | `log` |

Pemeriksaan `php artisan about --only=environment` menunjukkan Laravel 13.40.0, PHP 8.3.33,
Composer 2.10.3, environment `local`, debug `ENABLED`, maintenance `OFF`.

## 3. Versi dan dependensi

| Komponen | Versi / keterangan |
| --- | --- |
| Sistem operasi | Windows 11 |
| PHP | 8.3.33 (ZTS, CLI) |
| Composer | 2.10.3 |
| Laravel Framework | 13.40.0 |
| MySQL | 8.4.3 (Laragon) |
| Web server lokal | `php artisan serve --host=127.0.0.1 --port=8000` |
| Dependensi utama | `laravel/framework` 13.40.0, `laravel/tinker` 3.0.2 |
| Dependensi pengembangan | `phpunit/phpunit` 12.5.43, `laravel/pint` 1.32.1, `fakerphp/faker` 1.24.1, `mockery/mockery` 1.6.15 |
| Backup basis data lokal | `mysqldump` ke berkas di luar repository pada 2 Januari 2027 (13.044 byte); tidak di-commit |

## 4. Cara menjalankan aplikasi secara lokal

1. Pastikan PHP 8.3+, Composer, dan MySQL tersedia.
2. Di root repository:

   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   ```

3. Atur koneksi MySQL pada `.env` lokal (jangan di-commit), contoh tanpa rahasia:

   ```env
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=praktikum_web_new
   DB_USERNAME=root
   DB_PASSWORD=
   SESSION_DRIVER=file
   CACHE_STORE=database
   ```

4. Buat basis data, lalu jalankan migrasi dan seeder:

   ```bash
   mysql -u root -e "CREATE DATABASE praktikum_web_new"
   php artisan migrate --seed
   ```

5. Buat akun uji admin dan pembaca melalui tinker dengan kata sandi kuat pilihan sendiri
   (jangan menuliskan kata sandi ke laporan/repository). Contoh membuat akun admin:

   ```bash
   php artisan tinker --execute="\App\Models\User::updateOrCreate(
       ['email' => 'mahasiswa@example.test'],
       ['name' => 'Mahasiswa Praktikum', 'password' => \Illuminate\Support\Facades\Hash::make('GANTI_SANDI_KUAT')]
   );"
   ```

   Untuk akun pembaca gunakan email `pembaca@example.test`; role bawaan adalah `pembaca`, sedangkan
   akun admin diubah role-nya menjadi `admin` melalui tinker/seed. Kredensial akun uji disampaikan
   secara aman terpisah kepada dosen, tidak ditulis di dokumen ini.

6. Jalankan server lokal:

   ```bash
   php artisan serve --host=127.0.0.1 --port=8000
   ```

7. Buka `http://127.0.0.1:8000/login`, login sesuai peran, lalu buka `/buku`.
8. Untuk membersihkan hitungan rate limiter lokal setelah pengujian login berulang:

   ```bash
   php artisan cache:clear
   ```

## 5. Bukti route dan middleware

`php artisan route:list --json` (setelah perbaikan) menunjukkan:

| Method | URI | Middleware |
| --- | --- | --- |
| GET/HEAD | `/buku` | `web`, `auth` |
| POST | `/buku` | `web`, `auth`, `can:kelola-buku` (+ CSRF web) |
| GET/HEAD | `/buku/create` | `web`, `auth`, `can:kelola-buku` |
| PUT/PATCH | `/buku/{buku}` | `web`, `auth`, `can:kelola-buku` |
| DELETE | `/buku/{buku}` | `web`, `auth`, `can:kelola-buku` |
| GET/HEAD | `/buku/{buku}/edit` | `web`, `auth`, `can:kelola-buku` |
| GET/HEAD | `/login` | `web` |
| POST | `/login` | `web`, `throttle:login` |
| POST | `/logout` | `web` |

Middleware `web` mencakup CSRF, session, dan `PreventBackHistoryCache` yang ditambahkan aplikasi.

## 6. Checklist deployment aman Modul 15

| Tahap | Tindakan dan pemeriksaan | Status pada praktikum ini |
| --- | --- | --- |
| Sebelum unggah | Commit kode, backup DB, catat versi PHP/Composer dan dependensi | Commit di branch `praktik/minggu-15`, lalu digabung ke `main` dengan tag `minggu-15`; backup DB lokal dibuat di luar repo; versi tercatat di atas. |
| Konfigurasi | `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` sesuai lokasi; `.env` privat | **Belum diterapkan** karena belum ada staging/hosting. Rekomendasi produksi ada di bagian 7. |
| Server | Document root ke `public`; `storage` dan `bootstrap/cache` dapat ditulis web server | Lokal: `php artisan serve` melayani folder `public`. Konfigurasi web server produksi belum dibuat karena belum dideploy. |
| Rilis | `composer install --no-dev --optimize-autoloader`; migrasi setelah backup/izin; `php artisan optimize` | **Belum dijalankan** karena hanya lingkungan lokal; tidak ada migrasi baru pada Modul 15. Perintah produksi dicatat di bagian 7. |
| Verifikasi | Buka `/login` dan `/buku`; uji admin/pembaca, filter, logout; catat URL/bukti | Dilakukan di lokal `http://127.0.0.1:8000`; bukti ada di [`matriks-uat.md`](matriks-uat.md) dan folder `bukti/`. |

## 7. Rekomendasi konfigurasi produksi (belum diterapkan)

Saat staging/hosting tersedia dan diizinkan pengelola:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-staging-anda.example
LOG_LEVEL=warning
SESSION_SECURE_COOKIE=true
```

Langkah rilis yang direncanakan (hanya dijalankan pada lingkungan yang diizinkan, setelah backup
dan persetujuan pengelola):

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
```

Peringatan: jangan menjalankan migrasi pada basis data bersama tanpa backup dan persetujuan
pengelola, dan jangan membuat `APP_KEY` baru pada aplikasi produksi yang sudah digunakan.

## 8. Hasil verifikasi lokal

- `php artisan test`: 22 tes lulus, 105 assertion.
- Uji dua peran dan filter: lihat [`matriks-uat.md`](matriks-uat.md) (U01--U06, S01--S06).
- Aplikasi lokal berjalan di `http://127.0.0.1:8000`; status deployment: **lokal / belum dideploy**.
