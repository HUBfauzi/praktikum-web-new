# Demonstrasi, Refleksi Pengguna, dan Evaluasi

## 1. Urutan demonstrasi dua peran

Urutan mengikuti Modul 15 Percobaan 4. Seluruh langkah dijalankan sendiri di lokal
`http://127.0.0.1:8000` pada 2 Januari 2027.

| Langkah | Aksi | Hasil aktual | Bukti |
| --- | --- | --- | --- |
| 1 | Login sebagai pembaca (`pembaca@example.test`) | 302 ke `/buku`; header menampilkan `Masuk sebagai Pembaca Uji (pembaca)` | Langkah awal U01 |
| 2 | Cari `Laravel` | Hanya `BK002 Belajar Laravel`; tidak ada Tambah Buku, kolom Aksi, Ubah, atau Hapus | `bukti/15-01-pembaca-cari-laravel.png` |
| 3 | Buka langsung `/buku/create` | HTTP 403 `This action is unauthorized.` | `bukti/15-02-pembaca-403-create.png` |
| 4 | Logout, lalu buka `/buku` | Logout 302 ke `/login`; `/buku` kembali mengalihkan 302 ke `/login` | U06 |
| 5 | Login sebagai admin (`mahasiswa@example.test`) | 302 ke `/buku`; tampil `Tambah Buku` dan kolom `Aksi` | `bukti/15-03-admin-tambah-bk003.png` |
| 6 | Tambah `BK003 Pemrograman Web Lanjut` | 302 ke `/buku`; pesan `Buku ditambahkan.`; baris BK003 muncul | `bukti/15-03-admin-tambah-bk003.png` |
| 7 | Ubah BK003 menjadi `Pemrograman Web Lanjut (Revisi)` | Form edit terisi data lama; 302; pesan `Buku diperbarui.` | `bukti/15-04-admin-edit-bk003.png`, `bukti/15-05-admin-setelah-ubah-bk003.png` |
| 8 | Hapus BK003 | 302; pesan `Buku dihapus.`; daftar kembali BK001 dan BK002 | `bukti/15-06-admin-setelah-hapus-bk003.png` |
| 9 | Tunjukkan kode duplikat BK001 | Validasi menolak dengan `The kode has already been taken.` dan input lama dipertahankan | `bukti/15-07-admin-duplikat-bk001.png` |
| 10 | Tunjukkan hasil tes otomatis, commit, dan lokasi aplikasi | `php artisan test`: 22 lulus, 105 assertion; commit `6289bdc` di branch `praktik/minggu-15`, merge ke `main`, tag `minggu-15`; aplikasi lokal `http://127.0.0.1:8000` (belum dideploy) | Bagian 4 [`catatan-perbaikan.md`](catatan-perbaikan.md) |

## 2. Refleksi pengguna

### Admin (petugas laboratorium)

- Pencarian judul dan filter kategori tetap mudah digunakan; perbedaan peran terlihat jelas karena
  tautan Tambah Buku dan kolom Aksi hanya muncul untuk admin.
- Alur tambah, ubah, dan hapus berjalan konsisten dengan pesan status yang jelas. Validasi kode
  duplikat mencegah data ganda dan mempertahankan isian pengguna.
- Catatan perbaikan: pesan validasi bawaan Laravel masih berbahasa Inggris
  (`The kode has already been taken.`); tampilan sengaja memakai HTML polos tanpa CSS sesuai batasan
  praktikum. Pada pengembangan berikutnya pesan validasi dapat disesuaikan ke bahasa Indonesia.

### Pembaca (mahasiswa)

- Pembaca dapat menemukan buku dengan cepat (`Laravel` -> hanya BK002) tanpa melihat kontrol yang
  tidak boleh digunakan.
- Percobaan membuka `/buku/create` melalui URL langsung ditolak 403, sehingga pembaca memahami
  bahwa pembatasan bukan hanya menyembunyikan tombol.
- Halaman login kini memberi batas percobaan yang jelas (halaman 429 dengan sisa waktu tunggu)
  ketika terjadi percobaan gagal berulang.

## 3. Peer review dan evaluasi terhadap kriteria Modul 13

Evaluasi dilakukan mandiri memakai kriteria penerimaan tim Modul 13 (tidak ada reviewer eksternal
yang hadir pada saat pengerjaan; hasil ini dapat menjadi bahan peer review di kelas):

| Kriteria | Bukti | Status |
| --- | --- | --- |
| AC-01 Filter `cari=Laravel` admin | `BukuFilterTest`, UAT lanjutan Modul 14 | Terpenuhi |
| AC-02 Filter `cari=Laravel` pembaca tanpa aksi | U01, `bukti/15-01-pembaca-cari-laravel.png`, `BukuFilterTest` | Terpenuhi |
| AC-03 Filter kategori | `BukuFilterTest` | Terpenuhi |
| AC-04 Hasil kosong menampilkan pesan | `BukuFilterTest` | Terpenuhi |
| AC-05 Filter kosong diabaikan | `BukuFilterTest` | Terpenuhi |
| AC-06 Input filter tidak valid ditolak dengan pesan | `BukuFilterTest`, uji manual S03 | Terpenuhi |
| AC-07 Pembaca ditolak 403 pada route tulis, data tetap | U04, S01/S02, `AksesBukuTest` | Terpenuhi |
| AC-08 CRUD admin dan validasi tetap berjalan | U02, U03, U05, `BukuFilterTest` | Terpenuhi |

Temuan baru Modul 15: route login belum dibatasi terhadap percobaan gagal berulang. Temuan dicatat
sebagai issue #3, diperbaiki, lalu diuji ulang sampai lulus. Untuk CSRF, diketahui bahwa Laravel 13
memakai header `Sec-Fetch-Site` untuk permintaan same-origin; pengujian CSRF manual dilakukan dari
HTTP client dan origin lain agar benar-benar menguji penolakan 419.

## 4. Refleksi proses

- Memisahkan tes otomatis (akses, filter, rate limit) dan uji manual (CSRF, XSS, input tidak
  valid) membantu menemukan celah yang tidak tercakup tes bawaan.
- Mencatat temuan lebih dulu pada issue GitHub membuat penyebab, perbaikan, dan uji ulang dapat
  ditelusuri lewat commit dan komentar issue.
- Ketiadaan staging membuat konfigurasi produksi (`APP_ENV=production`, `APP_DEBUG=false`,
  `composer install --no-dev`, `php artisan optimize`) belum dapat diverifikasi di server nyata;
  hal ini dicatat sebagai keterbatasan, bukan diklaim sudah selesai.
- Kesulitan kecil: cache rate limiter lokal perlu dibersihkan (`php artisan cache:clear`) sebelum
  mengulang pengujian manual login, dan pesan `419 Page Expired` tidak muncul dari fetch
  same-origin karena perilaku keamanan browser/Laravel 13.
