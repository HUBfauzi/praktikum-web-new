# Pertemuan 13 - Perencanaan Praktik Aplikasi Terintegrasi

Dokumen rancangan individu untuk Modul 13 Praktikum Pemrograman Web (INF11197).

- **Nama:** Muhammad Fauzi
- **NIM:** 2401020160
- **Aplikasi dasar:** katalog buku Modul 12 (commit `e7711f6`, tag `minggu-12`)
- **Repository:** <https://github.com/HUBfauzi/praktikum-web-new>
- **Rencana branch implementasi Modul 14:** `praktik/filter-buku`

## Status dokumen

Dokumen dan gambar pada folder ini adalah **artefak rancangan**. Belum ada kode fitur baru yang
ditambahkan pada Pertemuan 13. Wireframe pada folder ini adalah gambar rancangan, bukan tangkapan
layar aplikasi yang sudah berjalan. Implementasi rancangan dilakukan pada Pertemuan 14.

## Daftar artefak

| Artefak | Berkas |
| --- | --- |
| Lembar kebutuhan, pengguna, masalah, dan matriks peran | [`kebutuhan.md`](kebutuhan.md) |
| Skema tiga tabel dan aturan integritas | [`skema-data.md`](skema-data.md), [`skema-erd.png`](skema-erd.png) |
| Alur MVC dan rencana route | [`alur-mvc.md`](alur-mvc.md) |
| Wireframe rancangan final dan awal | [`wireframe.md`](wireframe.md) |
| Lima butir backlog dan kriteria penerimaan | [`backlog.md`](backlog.md) |
| Catatan konsultasi dan revisi rancangan | [`konsultasi.md`](konsultasi.md) |

## Ringkasan keputusan rancangan

1. Pengguna terdiri atas **admin** (petugas laboratorium) dan **pembaca** (mahasiswa).
2. Fitur yang direncanakan hanya **filter GET judul dan kategori** pada daftar buku; CRUD, login,
   relasi kategori-buku, dan pembatasan route dari Modul 12 tetap dipertahankan.
3. Perubahan kode dibatasi pada `BukuController@index`, `resources/views/buku/index.blade.php`,
   serta tes dan dokumentasi. Model, route, migration, dan view form tidak diubah.
4. Hasil pencarian `cari=Laravel` adalah satu baris `BK002 Belajar Laravel`. Filter
   `kategori_id=1` menampilkan `BK001` dan `BK002`. Pencarian tanpa hasil menampilkan pesan
   `Buku tidak ditemukan.`
5. Tampilan memakai HTML dan kontrol browser biasa tanpa CSS, dengan perbedaan peran yang tetap
   terlihat: admin memperoleh tautan Tambah Buku serta kolom Aksi, pembaca tidak.

## Keterlacakan revisi

Rancangan awal hanya memiliki filter judul (`cari`). Hasil konsultasi meminta penambahan filter
kategori, validasi masukan filter, dan wireframe keadaan kosong. Perbandingan gambar awal dan
final tersedia di [`konsultasi.md`](konsultasi.md) serta folder [`awal/`](awal/).
