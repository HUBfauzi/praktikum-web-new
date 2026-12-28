# Skema Data Tiga Tabel

Skema dipertahankan dari Modul 12. Tidak ada tabel baru, kolom baru, atau perubahan migration
pada Modul 13.

![Rancangan skema data tiga tabel](skema-erd.png)

## 1. Tabel `users`

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key, auto increment. |
| `name` | varchar(255) | Nama pengguna. |
| `email` | varchar(255) | Unik; dipakai untuk login. |
| `password` | varchar(255) | Menyimpan hash kata sandi, bukan teks asli. |
| `role` | varchar(20) | Nilai `admin` atau `pembaca`; nilai bawaan `pembaca`. |
| `created_at`, `updated_at` | timestamp | Waktu pembuatan dan perubahan data. |

`role` tidak dimasukkan ke `$fillable` agar tidak dapat diubah melalui mass assignment.

## 2. Tabel `kategoris`

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key, auto increment. |
| `nama` | varchar(255) | Unik; label kategori yang tampil di daftar dan pilihan filter. |
| `created_at`, `updated_at` | timestamp | Waktu pembuatan dan perubahan data. |

Relasi: satu kategori memiliki banyak buku (`Kategori::bukus()` / `hasMany`).

## 3. Tabel `bukus`

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key, auto increment. |
| `kode` | varchar(10) | Unik; contoh `BK001`. |
| `judul` | varchar(255) | Judul buku. |
| `kategori_id` | bigint unsigned | Foreign key ke `kategoris.id`. |
| `created_at`, `updated_at` | timestamp | Waktu pembuatan dan perubahan data. |

Relasi: satu buku termasuk satu kategori (`Buku::kategori()` / `belongsTo`).

## 4. Relasi dan aturan integritas

- `kategoris` 1 -- N `bukus` melalui `bukus.kategori_id`.
- Tidak ada foreign key langsung antara `users` dan `bukus`; identitas dan peran pengguna
  dipakai pada lapisan autentikasi dan Gate `kelola-buku`.
- `users.email` unik dan kata sandi disimpan sebagai hash.
- `kategoris.nama` unik.
- `bukus.kode` unik dan `bukus.kategori_id` wajib mengacu ke baris `kategoris` yang ada.
- Menghapus kategori yang masih dipakai buku tidak tersedia pada aplikasi ini.

## 5. Data awal yang dipakai untuk pengujian

| Tabel | Data |
| --- | --- |
| `kategoris` | `1 = Pemrograman`, `2 = Basis Data` |
| `bukus` | `BK001 = Dasar PHP` (Pemrograman), `BK002 = Belajar Laravel` (Pemrograman) |
| `users` | Satu akun admin dan satu akun pembaca; kata sandi tidak dicantumkan di dokumen. |
