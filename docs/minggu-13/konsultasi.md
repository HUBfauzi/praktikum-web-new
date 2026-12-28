# Catatan Konsultasi Rancangan dan Revisi

## 1. Identitas konsultasi

| Item | Keterangan |
| --- | --- |
| Nama mahasiswa | Muhammad Fauzi |
| NIM | 2401020160 |
| Mata kuliah | Praktikum Pemrograman Web (INF11197) |
| Topik | Rancangan filter katalog buku Pertemuan 13 |
| Tanggal konsultasi | 8 Desember 2026 |
| Kegiatan | Konsultasi rancangan sebelum implementasi Modul 14 |
| Bahan yang dibawa | Lembar kebutuhan, matriks peran, skema tiga tabel, alur MVC, wireframe awal |

## 2. Ringkasan umpan balik

1. Rancangan awal hanya menyediakan filter judul (`cari`). Filter kategori (`kategori_id`)
   perlu ditambahkan pada form GET agar pembaca dan admin dapat menelusuri buku berdasarkan
   kategori.
2. Masukan filter harus divalidasi: `cari` opsional dengan panjang maksimal 100 karakter dan
   `kategori_id` opsional yang harus ada di tabel `kategoris`. Pesan kesalahan perlu
   ditampilkan.
3. Wireframe perlu menunjukkan keadaan hasil kosong dengan pesan `Buku tidak ditemukan.`
4. Tampilan tetap HTML tanpa CSS dan perbedaan peran tetap dipertahankan: pembaca tidak boleh
   melihat kolom Aksi atau tautan Tambah Buku.
5. Perubahan kode dibatasi pada `BukuController@index`, view daftar, tes, dan dokumentasi.
   Model, route, dan migration tidak diubah. Implementasi dilakukan pada branch
   `praktik/filter-buku`.

## 3. Keputusan konsultasi

Rancangan **disetujui dengan revisi**. Revisi yang disepakati adalah penambahan filter
kategori, validasi masukan filter, dan wireframe keadaan kosong. Rancangan final kemudian
dipakai sebagai acuan implementasi Pertemuan 14.

## 4. Revisi rancangan yang dapat ditelusuri

| Unsur | Rancangan awal | Rancangan final (setelah konsultasi) | Bukti |
| --- | --- | --- | --- |
| Filter | Hanya input `cari` (judul). | Input `cari` dan pilihan `kategori_id` dari tabel `kategoris`. | `awal/wireframe-admin-awal.png`, `awal/wireframe-pembaca-awal.png`, dan `wireframe-admin.png`, `wireframe-pembaca.png`. |
| Validasi | Belum dirinci. | `cari` nullable string maks. 100; `kategori_id` nullable integer `exists:kategoris,id`. | `kebutuhan.md`, `alur-mvc.md`, `backlog.md` butir 1 dan AC-06. |
| Keadaan kosong | Belum ada wireframe khusus. | Wireframe hasil kosong menampilkan `Buku tidak ditemukan.` | `wireframe-kosong.png`, AC-04. |
| Peran | Pembaca tanpa tombol tulis. | Dipertahankan; jumlah kolom pesan kosong menyesuaikan peran. | `wireframe-pembaca.png`, AC-02 dan AC-07. |

## 5. Keterlacakan perubahan

- Sebelum revisi: gambar awal tersimpan di folder [`awal/`](awal/).
- Setelah revisi: gambar final tersimpan di [`wireframe-admin.png`](wireframe-admin.png),
  [`wireframe-pembaca.png`](wireframe-pembaca.png), dan
  [`wireframe-kosong.png`](wireframe-kosong.png).
- Revisi tercatat pada backlog butir 1--3 dan kriteria penerimaan AC-01 sampai AC-06.
- Seluruh berkas rancangan masuk ke commit dan tag `minggu-13` pada repository
  <https://github.com/HUBfauzi/praktikum-web-new>.
- Implementasi revisi dijadwalkan pada branch `praktik/filter-buku` untuk Modul 14.
