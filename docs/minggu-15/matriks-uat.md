# Matriks UAT dan Uji Keamanan

- **Tanggal pengujian:** 2 Januari 2027
- **Lingkungan:** aplikasi lokal `http://127.0.0.1:8000` (PHP 8.3.33, Laravel 13.40.0, MySQL 8.4.3)
- **Data awal:** kategori 1 `Pemrograman`, kategori 2 `Basis Data`; buku `BK001 Dasar PHP` dan
  `BK002 Belajar Laravel` (keduanya kategori 1); akun admin `mahasiswa@example.test` dan pembaca
  `pembaca@example.test` (kata sandi tidak ditulis).
- **Alat:** browser Microsoft Edge untuk tangkapan layar, Python `requests` untuk uji HTTP manual,
  `php artisan test` untuk tes otomatis.

## 1. Matriks UAT fungsional (Peraturan 1)

| ID | Peran | Input / langkah | Hasil yang diharapkan | Hasil aktual | Tangkapan layar | Status |
| --- | --- | --- | --- | --- | --- | --- |
| U01 | Pembaca | Login, buka `GET /buku?cari=Laravel` | Hanya BK002, tanpa kolom Aksi/Tambah Buku | HTTP 200; baris hanya `BK002 Belajar Laravel`; tidak ada `Aksi`, `Tambah Buku`, `Ubah`, `Hapus` | `bukti/15-01-pembaca-cari-laravel.png` | Lulus |
| U02 | Admin | `GET /buku/create`, lalu `POST /buku` dengan kode `BK003`, judul `Pemrograman Web Lanjut`, kategori 1 | Form terbuka; baris baru BK003 muncul | GET 200 form; POST 302 ke `/buku`; daftar berisi `BK001`, `BK002`, `BK003`; pesan `Buku ditambahkan.` | `bukti/15-03-admin-tambah-bk003.png` | Lulus |
| U03 | Admin | `GET /buku/3/edit`, `PUT /buku/3` judul `Pemrograman Web Lanjut (Revisi)`, lalu `DELETE /buku/3` | Perubahan tersimpan lalu baris hilang | GET edit 200 dengan nilai lama; PUT 302; daftar `BK001`, `BK002`, `BK003` dengan judul revisi; DELETE 302; daftar kembali `BK001`, `BK002`; pesan `Buku dihapus.` | `bukti/15-04-admin-edit-bk003.png`, `bukti/15-05-admin-setelah-ubah-bk003.png`, `bukti/15-06-admin-setelah-hapus-bk003.png` | Lulus |
| U04 | Pembaca | `GET /buku/create`, `GET /buku/1/edit`, `POST /buku` (BK099), `DELETE /buku/1` | 403 dan data tetap | Berturut-turut HTTP 403, 403, 403, 403; daftar tetap `BK001`, `BK002`; `BK099` tidak ada | `bukti/15-02-pembaca-403-create.png` | Lulus |
| U05 | Admin | `POST /buku` dengan kode `BK001` yang sudah ada | Validasi menolak, data tetap | POST 302 kembali ke `/buku/create`; pesan `The kode has already been taken.`; input lama dipertahankan; daftar tetap `BK001`, `BK002` | `bukti/15-07-admin-duplikat-bk001.png` | Lulus |
| U06 | Pembaca | `POST /logout` dengan token CSRF, lalu `GET /buku` | Dialihkan ke login | Logout 302 ke `/login`; `GET /buku` 302 dengan `Location: http://127.0.0.1:8000/login` | Bukti HTTP (lihat `keamanan.md`) | Lulus |

Catatan U03: ID BK003 adalah `3` karena dua buku awal memakai ID 1 dan 2. Setelah UAT, data kembali
ke kondisi awal `BK001`/`BK002`; data sementara `BK077` (uji XSS) dan `BK088` (uji CSRF) juga sudah
dihapus/ditolak sehingga tidak tersisa.

## 2. Matriks uji keamanan manual (Percobaan 2)

| ID | Peran / skenario | Input | Harapan | Aktual | Bukti | Status |
| --- | --- | --- | --- | --- | --- | --- |
| S01 | Admin mengirim `POST /buku` tanpa token CSRF | `kode=BK088`, `judul=Tanpa Token`, `kategori_id=1` | Ditolak, data tetap | HTTP 419 `Page Expired`; `BK088` tidak dibuat; daftar tetap `BK001`, `BK002` | `bukti/15-08-csrf-419.png` | Lulus |
| S02 | Tamu mengirim `POST /login` tanpa token CSRF | Email admin dan kata sandi benar tanpa `_token` | Ditolak | HTTP 419; tidak ada redirect login | Log HTTP manual | Lulus |
| S03 | Admin mengirim `POST /buku` tidak valid | `kode` kosong, `judul` kosong, `kategori_id=999` | Validasi menolak, data tetap | 302 ke `/buku/create`; pesan `required` untuk kode/judul dan pesan kategori tidak valid; daftar tetap `BK001`, `BK002` | Log HTTP manual | Lulus |
| S04 | Admin menyimpan judul berisi `<script>alert('xss')</script>` lalu mencari `<script>` | `kode=BK077`; `GET /buku?cari=<script>` | Output ter-escape, tidak ada script mentah | Judul tampil sebagai `&lt;script&gt;...&lt;/script&gt;`, tidak ada `<script>` mentah; input filter juga ter-escape; BK077 dihapus setelah uji | Log HTTP manual | Lulus |
| S05 | Percobaan login gagal berulang untuk email yang sama | 6 kali `POST /login` salah untuk `uji-batas-15@example.test` | Percobaan ke-6 ditolak 429 | Percobaan 1--5: 302 ke `/login`; percobaan 6: HTTP 429, `Retry-After: 54`, halaman `Terlalu banyak percobaan login`; email lain tetap 302 | `bukti/15-09-throttle-429.png` | Lulus |
| S06 | Tamu membuka route terproteksi | `GET /buku` dan `GET /buku/create` tanpa login | Dialihkan ke login | Keduanya 302 dengan `Location: http://127.0.0.1:8000/login` | Log HTTP manual | Lulus |

Catatan CSRF: pada Laravel 13, permintaan dari origin yang sama dapat lolos melalui header
`Sec-Fetch-Site: same-origin`. Oleh karena itu uji CSRF manual dilakukan dari HTTP client (tanpa
header tersebut) dan dari halaman origin lain (`http://127.0.0.1:8010`) yang mengirim form ke
`http://127.0.0.1:8000/buku`; keduanya ditolak 419. Tes otomatis Laravel menonaktifkan middleware
CSRF, sehingga CSRF tidak diklaim lulus berdasarkan `php artisan test`, melainkan berdasarkan uji
manual ini.

## 3. Hasil tes otomatis

| Perintah | Hasil |
| --- | --- |
| `php artisan test --filter=AksesBukuTest` | 4 tes lulus, 5 assertion |
| `php artisan test --filter=LoginRateLimitTest` | 3 tes lulus, 31 assertion |
| `php artisan test` | 22 tes lulus, 105 assertion |
| `vendor/bin/pint --test` pada berkas yang diubah | Lulus |

Rincian: [`catatan-perbaikan.md`](catatan-perbaikan.md) dan [`keamanan.md`](keamanan.md).
