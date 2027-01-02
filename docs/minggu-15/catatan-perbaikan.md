# Catatan Perbaikan dan Uji Ulang

## 1. Temuan

- **Issue:** [#3 Percobaan login gagal berulang tidak dibatasi](https://github.com/HUBfauzi/praktikum-web-new/issues/3)
- **Ditemukan:** 2 Januari 2027 saat uji keamanan manual aplikasi Modul 14 (commit `1cdf1b2`, tag
  `minggu-14`).
- **Peran/alat:** penyerang tanpa login, HTTP client Python `requests` ke aplikasi lokal.

### Langkah reproduksi

1. Buka `GET /login`, ambil token CSRF.
2. Kirim `POST /login` dengan email `uji-batas@example.test` dan kata sandi salah.
3. Ulangi langkah 1--2 sebanyak 7 kali dari alamat IP yang sama.
4. Periksa status HTTP, header `Location`, dan ada/tidaknya `Retry-After` atau pesan pembatasan.

### Hasil sebelum perbaikan

| Percobaan | Status | Location | Retry-After | Pesan |
| --- | --- | --- | --- | --- |
| 1--5 | 302 | `http://127.0.0.1:8000/login` | tidak ada | `Email atau kata sandi salah.` |
| 6 | 302 | `http://127.0.0.1:8000/login` | tidak ada | `Email atau kata sandi salah.` |
| 7 | 302 | `http://127.0.0.1:8000/login` | tidak ada | `Email atau kata sandi salah.` |

Tidak ada pembatasan; penyerang dapat mencoba kata sandi tanpa henti (berpotensi brute force).

## 2. Penyebab

`POST /login` hanya menjalankan validasi dan `Auth::attempt()`. Tidak ada rate limiter atau
middleware throttle pada route login, sehingga setiap percobaan gagal selalu diproses dan
dialihkan kembali ke `/login`. Pesan kesalahan juga seragam sehingga tidak ada indikasi perlunya
menunggu.

## 3. Perubahan

Commit perbaikan: `6289bdc` (`Minggu 15: batasi percobaan login dan tambah tes akses buku`) pada
branch `praktik/minggu-15`, lalu digabungkan ke `main` dan ditandai tag `minggu-15`.

| Berkas | Perubahan |
| --- | --- |
| `app/Providers/AppServiceProvider.php` | Mendefinisikan named limiter `login`: `Limit::perMinute(5)->by(Str::lower(email).'\|'.ip)`; respons 429 memakai view `auth.throttle` dan header `Retry-After` dari framework. |
| `routes/web.php` | `POST /login` diberi middleware `throttle:login`. |
| `resources/views/auth/throttle.blade.php` | Halaman 429 berbahasa Indonesia: `Terlalu banyak percobaan login`, sisa detik, dan tautan kembali ke login. |
| `tests/Feature/AksesBukuTest.php` | 4 tes akses: tamu dialihkan, pembaca melihat daftar, pembaca ditolak di form, admin dapat membuka form. |
| `tests/Feature/LoginRateLimitTest.php` | 3 tes: percobaan ke-6 mendapat 429 + `Retry-After`, email lain tidak ikut terblokir (termasuk variasi huruf besar), dan login benar sebelum batas tetap berhasil. |

Kata sandi fixture tes dibuat acak saat tes berjalan (`Str::password(24)`), bukan kata sandi akun
nyata. Batas dikunci per email huruf kecil + alamat IP sehingga email lain dari IP yang sama tetap
dapat mencoba login.

## 4. Uji ulang setelah perbaikan

### 4.1 Uji HTTP manual

| Percobaan | Status | Location / isi | Retry-After |
| --- | --- | --- | --- |
| 1--5 | 302 | `/login` | tidak ada |
| 6 | **429** | Halaman `Terlalu banyak percobaan login` | 53 detik |
| 7 | **429** | Halaman `Terlalu banyak percobaan login` | 52 detik |

- Login dengan email lain setelah blokir tetap mendapat 302 ke `/login` (tidak ikut terblokir).
- Login dengan kredensial benar sebelum percobaan ke-5 tetap berhasil (diuji otomatis pada
  `LoginRateLimitTest`).
- Data pengguna dan buku tidak berubah.

### 4.2 Tes otomatis

```
php artisan test --filter=AksesBukuTest
  Tests: 4 passed (5 assertions)

php artisan test --filter=LoginRateLimitTest
  Tests: 3 passed (31 assertions)

php artisan test
  Tests: 22 passed (105 assertions)
```

### 4.3 Bukti tambahan

- Tangkapan layar halaman 429: `bukti/15-09-throttle-429.png`.
- Matriks UAT/keamanan lengkap: [`matriks-uat.md`](matriks-uat.md).
- Issue #3 ditutup setelah komentar uji ulang berisi hasil di atas dan tautan commit.
