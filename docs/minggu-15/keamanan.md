# Uji Keamanan Manual dan Hasil

Uji keamanan dilakukan pada aplikasi yang berjalan normal di `http://127.0.0.1:8000` (bukan
lingkungan `phpunit`), sehingga middleware CSRF dan throttle aktif. Tes otomatis Laravel
menonaktifkan CSRF; karena itu pemeriksaan CSRF dilakukan manual melalui HTTP client dan browser.

## 1. Ringkasan hasil

| Kode | Uji | Metode | Hasil | Status |
| --- | --- | --- | --- | --- |
| S01 | `POST /buku` tanpa token CSRF (sesi admin) | Python `requests` tanpa `_token`; browser dari origin `127.0.0.1:8010` | 419 `Page Expired`; data tidak bertambah | Lulus |
| S02 | `POST /login` tanpa token CSRF | Python `requests` tanpa `_token` | 419 | Lulus |
| S03 | Input tidak valid saat tambah buku | `kode`/`judul` kosong, `kategori_id=999` | 302 ke form, pesan validasi, data tetap | Lulus |
| S04 | XSS pada judul dan filter | Simpan `<script>alert('xss')</script>`, cari `<script>` | Ter-escape (`&lt;script&gt;`), tidak ada script mentah | Lulus |
| S05 | Brute force login | 6 kali gagal untuk email sama | Percobaan 1--5 302; ke-6 429 + `Retry-After` | Lulus setelah perbaikan issue #3 |
| S06 | Akses tamu | `GET /buku`, `GET /buku/create` tanpa sesi | 302 ke `/login` | Lulus |

## 2. Detail pengujian

### S01 -- CSRF pada `POST /buku`

Sesi admin login lebih dahulu. Permintaan dikirim tanpa field `_token`:

```
POST /buku
Content-Type: application/x-www-form-urlencoded
Cookie: laravel-session=<sesi admin>

kode=BK088&judul=Tanpa+Token&kategori_id=1
```

Respons: **HTTP 419 Page Expired**. Pemeriksaan `GET /buku` menunjukkan baris tetap `BK001` dan
`BK002`; tidak ada `BK088`. Bukti tampilan: `bukti/15-08-csrf-419.png`.

Catatan: pada Laravel 13, `PreventRequestForgery` menerima permintaan dengan header
`Sec-Fetch-Site: same-origin` sebagai origin yang sah. Fetch dari halaman aplikasi sendiri
(`127.0.0.1:8000` ke `127.0.0.1:8000`) membawa header tersebut sehingga dianggap same-origin;
namun form dari origin lain (`127.0.0.1:8010` -> `127.0.0.1:8000`) membawa `Sec-Fetch-Site:
same-site`/`cross-site` tanpa token sehingga tetap ditolak 419. Uji manual memakai HTTP client
(request tanpa header `Sec-Fetch-Site`) dan halaman origin lain; keduanya menghasilkan 419.

### S02 -- CSRF pada `POST /login`

`POST /login` tanpa token dari klien HTTP mendapat **HTTP 419**; tidak ada redirect ke `/buku`.

### S03 -- Validasi input

`POST /buku` sebagai admin dengan `kode=""`, `judul=""`, `kategori_id=999` menghasilkan 302 ke
`/buku/create` dengan pesan `required` untuk kode dan judul serta pesan kategori tidak valid.
Daftar buku tetap `BK001`, `BK002`. Kode duplikat `BK001` juga ditolak dengan pesan
`The kode has already been taken.` (U05).

### S04 -- XSS

Judul `<script>alert('xss')</script>` disimpan sebagai teks dan ditampilkan Blade sebagai
`&lt;script&gt;alert(&#039;xss&#039;)&lt;/script&gt;`; tidak ada `<script>` mentah di HTML. Filter
`GET /buku?cari=<script>` juga mengembalikan input yang ter-escape. Data uji `BK077` dihapus
kembali sehingga daftar akhir tetap dua buku awal.

### S05 -- Pembatasan percobaan login

- **Sebelum perbaikan (commit `1cdf1b2`):** percobaan 1--7 semuanya 302 ke `/login`, tanpa
  `Retry-After` dan tanpa pesan pembatasan.
- **Sesudah perbaikan (commit `6289bdc`):** percobaan 1--5 tetap 302 dengan pesan
  `Email atau kata sandi salah.`; percobaan ke-6 dan ke-7 mendapat **HTTP 429**,
  `Retry-After` 53 dan 52 detik, halaman `Terlalu banyak percobaan login`.
- Email berbeda dari IP yang sama masih dapat mencoba login (302), dan login benar pada
  percobaan ke-5 (sebelum batas) berhasil (diuji pada `LoginRateLimitTest`).
- Detail: [`catatan-perbaikan.md`](catatan-perbaikan.md), issue
  [#3](https://github.com/HUBfauzi/praktikum-web-new/issues/3).

### S06 -- Akses tamu

Tanpa sesi, `GET /buku` dan `GET /buku/create` sama-sama menghasilkan 302 dengan
`Location: http://127.0.0.1:8000/login`. Route tulis juga dilindungi `can:kelola-buku`; pembaca
mendapat 403 pada create/edit/store/update/destroy (U04).

## 3. Perlindungan yang dipertahankan

- Kata sandi disimpan sebagai hash (cast `hashed` pada model User) dan kolom `password`/`remember_token`
  disembunyikan saat serialisasi.
- `role` tidak masuk `$fillable` sehingga tidak dapat diubah lewat mass assignment.
- Otorisasi dua lapis: `Gate::define('kelola-buku', ...)` + middleware `can:kelola-buku` pada route
  tulis, ditambah `@can` pada Blade hanya untuk tampilan.
- Query buku memakai Eloquent/query builder dengan binding parameter; output Blade memakai `{{ }}`.
- Session diregenerasi saat login, diinvalidasi saat logout, dan form POST memakai `@csrf`.
- Login kini dibatasi 5 percobaan per menit per email (huruf kecil) + IP.

## 4. Keterbatasan pengujian

- Pengujian dilakukan di lingkungan lokal HTTP, belum HTTPS/domain produksi.
- Tidak memakai alat pemindai otomatis (misalnya OWASP ZAP); pengujian terbatas pada skenario
  manual Modul 15 (akses, input, CSRF, XSS, brute force).
- Uji CSRF otomatis tidak tercakup `php artisan test` karena Laravel menonaktifkan middleware CSRF
  pada lingkungan tes; bukti CSRF berasal dari uji manual ini.
