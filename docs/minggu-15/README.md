# Pertemuan 15 - UAT, Keamanan, Deployment Lokal, dan Demonstrasi

Dokumen hasil praktik individu untuk Modul 15 Praktikum Pemrograman Web (INF11197).

- **Nama:** Muhammad Fauzi
- **NIM:** 2401020160
- **Aplikasi dasar:** katalog buku Modul 14 (commit `1cdf1b2`, tag `minggu-14`)
- **Branch kerja:** `praktik/minggu-15`
- **Repository:** <https://github.com/HUBfauzi/praktikum-web-new>
- **Status deployment:** **belum dideploy** ke staging/hosting; dijalankan dan didemonstrasikan secara lokal.

## Daftar artefak

| Artefak | Berkas |
| --- | --- |
| Matriks UAT dan uji keamanan (input, peran, harapan, aktual, bukti, status) | [`matriks-uat.md`](matriks-uat.md) |
| Catatan perbaikan issue #3 dan uji ulang | [`catatan-perbaikan.md`](catatan-perbaikan.md) |
| Uji keamanan manual dan hasilnya | [`keamanan.md`](keamanan.md) |
| Instruksi menjalankan aplikasi, bukti konfigurasi tanpa rahasia, dan checklist deployment | [`deployment.md`](deployment.md) |
| Skenario demonstrasi dua peran, refleksi pengguna, dan evaluasi | [`demo-refleksi.md`](demo-refleksi.md) |
| Tangkapan layar aplikasi asli | [`bukti/`](bukti/) |

## Ringkasan hasil

- UAT U01--U06 lulus seluruhnya: pencarian pembaca, CRUD admin BK003, penolakan route tulis pembaca (403), validasi kode duplikat, dan pengalihan setelah logout.
- Uji keamanan manual S01--S06 lulus: CSRF tanpa token (419), input tidak valid, XSS ter-escape, batas percobaan login (429), dan akses tamu dialihkan ke login.
- Temuan nyata: percobaan login gagal berulang tidak dibatasi. Dicatat pada issue
  [#3](https://github.com/HUBfauzi/praktikum-web-new/issues/3), diperbaiki pada commit `6289bdc`,
  lalu diuji ulang.
- `php artisan test`: **22 tes lulus, 105 assertion**.
- Staging/hosting tidak tersedia dan tidak diizinkan dosen, sehingga aplikasi dijalankan lokal
  dengan `php artisan serve`; keterbatasan dijelaskan jujur pada [`deployment.md`](deployment.md).

## Berkas kode yang berubah

| Berkas | Perubahan |
| --- | --- |
| `app/Providers/AppServiceProvider.php` | Menambahkan named rate limiter `login` (5 percobaan per menit per email huruf kecil + IP) dengan respons 429. |
| `routes/web.php` | Memasang middleware `throttle:login` pada `POST /login`. |
| `resources/views/auth/throttle.blade.php` | Halaman 429 berbahasa Indonesia dengan sisa waktu tunggu. |
| `tests/Feature/AksesBukuTest.php` | Tes akses tamu/pembaca/admin sesuai Modul 15 (4 tes). |
| `tests/Feature/LoginRateLimitTest.php` | Tes batas login, isolasi email lain, dan login benar sebelum batas (3 tes). |

CRUD, login, relasi kategori-buku, Gate, dan middleware `can:kelola-buku` dari Modul 11--14 tidak
dihapus. Kata sandi akun uji dan nilai rahasia `.env` tidak ditulis di dokumen maupun repository.
