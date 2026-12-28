# Alur MVC dan Rencana Route

## 1. Peta route

| Method | URI | Middleware | Fungsi | Hasil rancangan |
| --- | --- | --- | --- | --- |
| GET | `/buku` | `auth` | Daftar buku | Semua buku, form filter `cari` dan `kategori_id`. |
| GET | `/buku?cari=Laravel` | `auth` | Cari judul | Hanya `BK002 Belajar Laravel`. |
| GET | `/buku?kategori_id=1` | `auth` | Filter kategori | `BK001` dan `BK002` (kategori Pemrograman). |
| GET | `/buku?cari=TidakAda` | `auth` | Hasil kosong | Pesan `Buku tidak ditemukan.` |
| GET | `/buku/create` | `auth`, `can:kelola-buku` | Form tambah | Admin 200; pembaca 403. |
| POST | `/buku` | `auth`, `can:kelola-buku`, CSRF | Simpan buku | Admin 302; pembaca 403; validasi tetap berjalan. |
| GET | `/buku/{buku}/edit` | `auth`, `can:kelola-buku` | Form ubah | Admin 200; pembaca 403. |
| PUT/PATCH | `/buku/{buku}` | `auth`, `can:kelola-buku`, CSRF | Ubah buku | Admin 302; pembaca 403. |
| DELETE | `/buku/{buku}` | `auth`, `can:kelola-buku`, CSRF | Hapus buku | Admin 302; pembaca 403. |

Route tidak diubah. Perlindungan route tulis dari Modul 12 tetap dipertahankan.

## 2. Alur MVC pencarian dan filter

| Langkah | Komponen | Tanggung jawab | Hasil |
| --- | --- | --- | --- |
| 1 | Route `GET /buku` (`auth`) | Memastikan pengguna sudah login. | Pengunjung tanpa sesi dialihkan ke `/login`. |
| 2 | `BukuController@index(Request $request)` | Memvalidasi `cari` (`nullable`, `string`, `max:100`) dan `kategori_id` (`nullable`, `integer`, `exists:kategoris,id`). | Input benar diteruskan; input salah ditolak dengan pesan validasi. |
| 3 | Model `Kategori` | Mengambil daftar kategori untuk pilihan filter. | `kategoris` terurut berdasarkan `nama`. |
| 4 | Model `Buku` dengan relasi `kategori` | Menyusun query Eloquent: filter judul `LIKE %cari%` bila `cari` tidak kosong, filter `kategori_id` bila dipilih, urut `kode`. | Koleksi buku sesuai filter. |
| 5 | `resources/views/buku/index.blade.php` | Menampilkan form GET, pesan status/validasi, tabel buku, dan pesan kosong. | Admin melihat aksi; pembaca tidak. |
| 6 | Gate `kelola-buku` | Menentukan tampilan dan akses route tulis. | Hanya `role === admin` yang boleh menulis. |

## 3. Rencana perubahan kode Modul 14

| Komponen | Keadaan awal (Modul 12) | Perubahan yang direncanakan |
| --- | --- | --- |
| `BukuController@index` | Mengambil semua buku tanpa membaca query filter. | Memvalidasi `cari`/`kategori_id`, memfilter Eloquent, dan mengirim `bukus`, `kategoris`, `cari`, `kategoriId` ke view. |
| `resources/views/buku/index.blade.php` | Daftar dan aksi menurut peran. | Menambah form GET filter, pesan validasi, dan keadaan kosong; perbedaan peran tetap. |
| Model, migration, route, view form | Sudah berjalan. | Tidak diubah. |
| Tes dan dokumentasi | Belum ada tes fitur khusus filter. | Menambah tes fitur filter/otorisasi dan memperbarui README. |

Perubahan hanya dilakukan pada `index` controller dan view daftar, serta tes dan dokumentasi
sesuai batasan Modul 13.
