# Lembar Kebutuhan dan Matriks Peran

## 1. Pengguna, masalah, dan kebutuhan terukur

| Pengguna | Peran | Masalah | Kebutuhan terukur |
| --- | --- | --- | --- |
| Petugas laboratorium | Admin | Daftar buku sulit ditelusuri ketika jumlah buku bertambah. | Dapat mencari judul dan memfilter kategori pada halaman daftar, tetap dapat menambah, mengubah, dan menghapus buku melalui form yang sudah ada. |
| Mahasiswa | Pembaca | Tidak cepat menemukan buku yang dicari. | Dapat mencari judul dan memfilter kategori, melihat hasil yang sama seperti admin, tetapi tidak memperoleh akses fungsi tulis. |

## 2. Kebutuhan fungsional

1. Sistem menampilkan daftar buku beserta kode, judul, dan nama kategori.
2. Sistem menyediakan form filter `GET /buku` dengan parameter `cari` (judul) dan `kategori_id`.
3. Pencarian judul bersifat sebagian (`LIKE %kata%`) dan tidak peka huruf besar/kecil sesuai
   perilaku MySQL.
4. Filter kategori menampilkan buku yang memiliki `kategori_id` sesuai pilihan. Pilihan
   `Semua` berarti tanpa filter kategori.
5. Nilai `cari` kosong dan `kategori_id` kosong berarti tidak memfilter data.
6. Kata kunci `Laravel` menghasilkan hanya `BK002 Belajar Laravel`.
7. Kategori `Pemrograman` (`kategori_id=1`) menampilkan `BK001 Dasar PHP` dan
   `BK002 Belajar Laravel`.
8. Pencarian tanpa hasil menampilkan pesan `Buku tidak ditemukan.`
9. Admin memiliki tautan `Tambah Buku`, kolom `Aksi`, tautan `Ubah`, dan tombol `Hapus`.
10. Pembaca tidak melihat tautan `Tambah Buku`, kolom `Aksi`, maupun tombol tulis.

## 3. Kebutuhan non-fungsional dan batasan

- Tampilan memakai HTML dan kontrol browser biasa tanpa CSS.
- Validasi `cari` berupa string opsional dengan panjang maksimal 100 karakter.
- Validasi `kategori_id` berupa bilangan bulat opsional yang harus ada di tabel `kategoris`.
- Input pengguna tidak dirangkai menjadi SQL mentah; query memakai Eloquent/query builder.
- Keluaran Blade memakai escaping `{{ }}`.
- Fungsi tulis tetap dilindungi middleware `auth` dan `can:kelola-buku` serta CSRF.
- Tidak menambah tabel baru, fitur peminjaman, atau fitur di luar filter daftar buku.
- Satu aplikasi dan satu repository individu dilanjutkan dari Modul 12.

## 4. Daftar use case

| Kode | Use case | Aktor | Ringkasan |
| --- | --- | --- | --- |
| UC-01 | Login dan logout | Admin, pembaca | Autentikasi memakai email dan kata sandi ter-hash; logout mengakhiri sesi. |
| UC-02 | Melihat daftar buku | Admin, pembaca | `GET /buku` menampilkan daftar buku dengan kategori. |
| UC-03 | Mencari buku berdasarkan judul | Admin, pembaca | `GET /buku?cari=Laravel` memfilter judul dan menampilkan `BK002`. |
| UC-04 | Memfilter buku berdasarkan kategori | Admin, pembaca | `GET /buku?kategori_id=1` menampilkan buku kategori Pemrograman. |
| UC-05 | Mengelola buku (CRUD) | Admin | Tambah, ubah, dan hapus buku dengan validasi dan CSRF. |
| UC-06 | Mencoba akses tulis sebagai pembaca | Pembaca | Pembaca mendapat HTTP 403 ketika membuka atau mengirim route tulis. |

## 5. Matriks kebutuhan dan hak akses

| Fitur | Admin | Pembaca | Kriteria penerimaan |
| --- | --- | --- | --- |
| Login/logout | Ya | Ya | Akun ber-hash; keluar mengakhiri sesi. |
| Daftar dan cari | Ya | Ya | `cari=Laravel` menghasilkan `BK002`. |
| Filter kategori | Ya | Ya | `Pemrograman` menampilkan `BK001` dan `BK002`. |
| Tambah/ubah/hapus | Ya | Tidak | Pembaca mendapat 403 walau mengetik URL langsung. |
