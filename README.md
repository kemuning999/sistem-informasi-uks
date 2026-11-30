# Sistem Informasi UKS

Aplikasi web **Sistem Informasi Unit Kesehatan Sekolah (UKS)** berbasis **Laravel 12** dan **MySQL** untuk membantu pencatatan data siswa, pengelolaan stok obat dan perlengkapan P3K, serta pencatatan kunjungan siswa ke UKS secara digital.

## Teknologi yang Digunakan

- **Framework:** Laravel 12
- **Bahasa Pemrograman:** PHP 8.2+
- **Database:** MySQL (Eloquent ORM, Migration, dan Seeder)
- **Tampilan:** Blade Template, CSS Native, dan JavaScript
- **Export Laporan:** `maatwebsite/excel` (Excel `.xlsx`) dan `barryvdh/laravel-dompdf` (PDF `.pdf`)
- **Lingkungan Lokal:** Laragon

## Fitur Aplikasi

- **Dashboard:** Ringkasan jumlah siswa, jumlah obat, total kunjungan, jumlah obat stok menipis (`<= 10`), daftar kunjungan terbaru, dan daftar obat yang perlu diisi ulang.
- **CRUD Data Siswa:** Tambah, tampilkan, detail beserta riwayat kunjungan siswa, ubah, dan hapus data siswa dengan validasi NIS unik.
- **CRUD Data Obat & P3K:** Kelola data obat dan perlengkapan P3K, validasi stok non-negatif, unggah foto obat melalui Laravel Storage (`public`), serta pembersihan gambar lama saat diperbarui atau dihapus.
- **CRUD Data Kunjungan:** Pencatatan tanggal kunjungan, keluhan, tindakan, dan obat yang diberikan dengan transaksi database (`DB::transaction` + `lockForUpdate`) sehingga stok otomatis berkurang saat dibuat, disesuaikan saat diubah, dan dikembalikan saat dihapus.
- **Pencarian & Filter:** Pencarian berbasis query database untuk data siswa (NIS/nama, kelas), obat (nama, kategori, status stok), serta kunjungan (kata kunci, kelas, siswa, obat, dan rentang tanggal).
- **Export Excel & PDF:** Unduh laporan data siswa, data obat, dan riwayat kunjungan dalam format `.xlsx` dan `.pdf`.

## Struktur Database & Relasi

Tiga tabel utama yang saling terhubung:

1. **`siswa`**: `id`, `nis` (unik), `nama`, `kelas`, `jenis_kelamin`, `alamat`, `no_telepon` (opsional), `created_at`, `updated_at`.
2. **`obat`**: `id`, `nama_obat`, `kategori`, `stok`, `satuan`, `gambar` (opsional), `keterangan` (opsional), `created_at`, `updated_at`.
3. **`kunjungan`**: `id`, `siswa_id`, `obat_id`, `tanggal_kunjungan`, `keluhan`, `tindakan`, `jumlah_obat`, `keterangan` (opsional), `created_at`, `updated_at`.

Relasi Eloquent:
- `Siswa` `hasMany` `Kunjungan`
- `Obat` `hasMany` `Kunjungan`
- `Kunjungan` `belongsTo` `Siswa`
- `Kunjungan` `belongsTo` `Obat`

Foreign key `siswa_id` dan `obat_id` menggunakan kebijakan `ON DELETE RESTRICT` agar riwayat kunjungan tidak kehilangan data siswa atau obat apabila masih dirujuk oleh catatan kunjungan.

## Persyaratan Instalasi

- PHP `>= 8.2` (ekstensi `pdo_mysql`, `gd`, `zip`, `xml`, `fileinfo`, `mbstring`)
- Composer
- MySQL / MariaDB (tersedia di Laragon)

## Cara Menjalankan Project di Laragon

1. **Clone repository ke folder `C:\laragon\www`:**
   ```bash
   cd C:\laragon\www
   git clone <url-repository> sistem-informasi-uks
   cd sistem-informasi-uks
   ```

2. **Pasang dependency PHP:**
   ```bash
   composer install
   ```

3. **Buat file `.env` dan generate application key:**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database MySQL:**
   Buat database MySQL (misalnya lewat HeidiSQL, phpMyAdmin, atau terminal MySQL Laragon):
   ```sql
   CREATE DATABASE sistem_informasi_uks CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
   Lalu sesuaikan bagian database di file `.env`:
   ```ini
   APP_URL=http://sistem-informasi-uks.test

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sistem_informasi_uks
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   > Catatan: Sesuaikan `DB_PORT` dengan port MySQL di Laragon Anda (default `3306`, atau misalnya `3316` jika diubah pada pengaturan Laragon).

5. **Jalankan migration, seeder, dan storage link:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
   Seeder akan mengisi 10 data siswa contoh, 10 data obat/P3K, dan 10 catatan kunjungan demonstrasi (simulasi).

6. **Jalankan aplikasi:**
   - Nyalakan **Apache/Nginx** dan **MySQL** di Laragon, lalu buka `http://sistem-informasi-uks.test` (atau `http://localhost/sistem-informasi-uks/public`).
   - Alternatif lewat terminal: jalankan `php artisan serve` dan buka `http://127.0.0.1:8000`.

## Pengujian

File `phpunit.xml` memakai SQLite `:memory:` sehingga aman dijalankan tanpa mengubah data MySQL lokal:

```bash
php artisan test
```
