# Wireframe Rancangan

> **Penting:** Seluruh gambar di bawah adalah **wireframe rancangan**, bukan tangkapan layar
> aplikasi yang sudah dijalankan. Setiap gambar memuat label merah
> "WIREFRAME RANCANGAN - BUKAN HASIL PROGRAM" dan alamat contoh yang diawali kata `RANCANGAN`.
> Implementasi kode dilakukan pada Pertemuan 14.

## 1. Unsur tampilan yang direncanakan

Urutan elemen pada halaman daftar buku:

1. Judul `Daftar Buku`.
2. Kalimat `Masuk sebagai {nama} ({role})`.
3. Tombol `Keluar` dalam form POST logout dengan CSRF.
4. Form filter `GET /buku` berisi input `Cari judul`, pilihan `Kategori` (opsi `Semua`
   ditambah daftar kategori), dan tombol `Terapkan`.
5. Tautan `Tambah Buku` hanya untuk admin.
6. Pesan status/validasi bila ada.
7. Tabel `Kode | Judul | Kategori | Aksi`; kolom `Aksi` hanya untuk admin dan berisi
   `Ubah` serta tombol `Hapus`.
8. Baris `Buku tidak ditemukan.` bila hasil filter kosong; jumlah kolom menyesuaikan peran
   (4 kolom untuk admin, 3 kolom untuk pembaca).

## 2. Rancangan final

### Admin

![Wireframe rancangan admin final](wireframe-admin.png)

Admin melihat tautan Tambah Buku, kolom Aksi, tautan Ubah, dan tombol Hapus. Contoh alamat
`RANCANGAN GET /buku?kategori_id=1` menampilkan `BK001` dan `BK002` pada kategori Pemrograman.

### Pembaca

![Wireframe rancangan pembaca final](wireframe-pembaca.png)

Pembaca dapat memakai filter yang sama, tetapi tidak melihat tautan Tambah Buku maupun kolom
Aksi. Contoh `RANCANGAN GET /buku?cari=Laravel` menghasilkan satu baris `BK002 Belajar Laravel`.

### Hasil kosong

![Wireframe rancangan hasil kosong](wireframe-kosong.png)

Pencarian tanpa hasil menampilkan pesan `Buku tidak ditemukan.` di dalam tabel.

## 3. Rancangan awal sebelum revisi

Rancangan awal hanya memiliki input `Cari judul` tanpa pilihan kategori dan belum memiliki
wireframe keadaan kosong. Kedua gambar awal disimpan untuk keterlacakan revisi:

- [`awal/wireframe-admin-awal.png`](awal/wireframe-admin-awal.png)
- [`awal/wireframe-pembaca-awal.png`](awal/wireframe-pembaca-awal.png)
