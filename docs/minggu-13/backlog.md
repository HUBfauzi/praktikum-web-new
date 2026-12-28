# Backlog Praktik Individu dan Kriteria Penerimaan

## 1. Lima butir backlog Modul 14

| Urutan | Langkah praktik Modul 14 | Bukti selesai | Status rancangan |
| --- | --- | --- | --- |
| 1 | Validasi `cari` (maksimal 100 karakter) dan `kategori_id` yang ada di tabel `kategoris`. | Input salah ditolak dengan pesan; input benar diterima. | Direncanakan untuk branch `praktik/filter-buku`. |
| 2 | `BukuController@index` memfilter data dengan Eloquent. | `cari=Laravel` hanya menampilkan `BK002`; `kategori_id=1` menampilkan `BK001` dan `BK002`. | Direncanakan. |
| 3 | Blade daftar menampilkan form filter dan tetap membedakan peran. | Admin melihat kolom Aksi dan Tambah Buku; pembaca tidak. | Direncanakan. |
| 4 | Uji CRUD admin, larangan pembaca, dan relasi kategori. | Matriks uji terisi; issue temuan dicatat dan ditutup. | Direncanakan. |
| 5 | Commit perubahan dan susun laporan. | Riwayat Git dan bukti browser asli. | Direncanakan. |

## 2. Kriteria penerimaan

| Kode | Kriteria penerimaan |
| --- | --- |
| AC-01 | Diberikan akun admin dan data `BK001`/`BK002`, ketika admin membuka `GET /buku?cari=Laravel`, maka hanya baris `BK002 Belajar Laravel` yang tampil, kolom Aksi tetap ada, dan form filter menampilkan nilai `Laravel`. |
| AC-02 | Diberikan akun pembaca dan data `BK001`/`BK002`, ketika pembaca membuka `GET /buku?cari=Laravel`, maka hanya `BK002` tampil tanpa kolom Aksi dan tanpa tautan Tambah Buku. |
| AC-03 | Diberikan akun admin atau pembaca, ketika membuka `GET /buku?kategori_id=1` (kategori Pemrograman), maka `BK001 Dasar PHP` dan `BK002 Belajar Laravel` tampil dan pilihan kategori menunjukkan Pemrograman. |
| AC-04 | Diberikan akun yang sudah login, ketika membuka `GET /buku?cari=TidakAda`, maka tidak ada baris buku dan tampil pesan `Buku tidak ditemukan.` dengan jumlah kolom sesuai peran. |
| AC-05 | Diberikan `cari` kosong atau `kategori_id` kosong pada `GET /buku`, maka tidak ada filter yang diterapkan dan seluruh buku tampil tanpa error. |
| AC-06 | Diberikan input filter tidak valid (`cari` lebih dari 100 karakter atau `kategori_id` yang tidak ada di `kategoris`), maka permintaan ditolak dengan pesan validasi yang terlihat, bukan error 500, dan data tidak berubah. |
| AC-07 | Diberikan akun pembaca, ketika membuka `GET /buku/create` atau mengirim `POST /buku`, maka hasilnya HTTP 403 Forbidden dan jumlah buku tidak berubah. |
| AC-08 | Diberikan akun admin, ketika menambah, mengubah, atau menghapus buku dengan data valid dan token CSRF, maka CRUD tetap berhasil (302) dan relasi kategori tampil benar; kode duplikat atau judul kosong ditolak validasi. |

## 3. Rencana branch dan commit

- Branch kerja Modul 14: `praktik/filter-buku` dari branch utama.
- Commit awal implementasi filter, dilanjutkan perbaikan issue yang ditemukan saat pengujian.
- Setelah lulus uji, branch digabungkan ke `main`, diberi tag `minggu-14`, dan didorong ke
  repository bersama laporan.
