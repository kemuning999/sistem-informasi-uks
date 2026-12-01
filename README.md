# Sistem Informasi UKS

Aplikasi web **Sistem Informasi Unit Kesehatan Sekolah (UKS)** berbasis **Laravel 12** dan **MySQL** untuk membantu pencatatan data siswa, pengelolaan persediaan obat dan perlengkapan P3K, serta pencatatan kunjungan siswa ke UKS secara digital sesuai dokumen **Soal Pra Assesment PKL 2627**.

## Teknologi yang Digunakan

- **Framework:** Laravel 12
- **Bahasa Pemrograman:** PHP 8.2+
- **Database:** MySQL (`uks_pplg`) menggunakan Eloquent ORM, Migration, dan Seeder
- **Tampilan:** Blade Template, CSS Native, dan JavaScript (desain sederhana putih & merah)
- **Export Laporan:** `maatwebsite/excel` (Excel `.xlsx`) dan `barryvdh/laravel-dompdf` (PDF `.pdf`)
- **Lingkungan Lokal:** Laragon

## Fitur Utama & Fitur Tambahan

- **Dashboard Statistik:** Ringkasan jumlah siswa, jumlah obat, total kunjungan, obat stok menipis (`<= 10`), pemantauan obat kedaluwarsa/mendekati kedaluwarsa, serta daftar kunjungan terbaru.
- **CRUD Data Siswa:** Tambah, tampilkan, detail beserta riwayat kunjungan siswa, ubah, dan hapus data siswa (`nama`, `kelas`, `jurusan`, `jenis_kelamin`, `no_hp`).
- **CRUD Data Obat & P3K:** Kelola `nama_obat`, `kategori`, `jumlah_stok`, `satuan`, dan `tanggal_kadaluarsa`, disertai **Upload Foto Obat** yang disimpan pada `storage/app/public/obat` tanpa menambah kolom di luar struktur tabel utama.
- **CRUD Data Kunjungan:** Pencatatan `siswa_id`, `obat_id`, `tanggal_kunjungan`, `keluhan`, dan `jumlah_obat` dengan transaksi database (`DB::transaction` + `lockForUpdate`) sehingga `jumlah_stok` obat otomatis berkurang saat kunjungan dicatat, disesuaikan saat diubah, dan dikembalikan saat dihapus.
- **Pencarian Data (Terpisah):** Pencarian berbasis kata kunci pada halaman Siswa, Obat, dan Kunjungan.
- **Filter Data (Terpisah):** Filter terstruktur berdasarkan kelas, jurusan, jenis kelamin, kategori obat, status stok, status kedaluwarsa, siswa, obat, dan rentang tanggal kunjungan.
- **Export Excel & PDF:** Unduh laporan data siswa, data obat, dan riwayat kunjungan dalam format `.xlsx` dan `.pdf`.

## Struktur Database & Relasi

Nama database: **`uks_pplg`**

1. **`siswa`**: `id`, `nama`, `kelas`, `jurusan`, `jenis_kelamin`, `no_hp` (opsional), `created_at`, `updated_at`.
2. **`obat`**: `id`, `nama_obat`, `kategori`, `jumlah_stok`, `satuan`, `tanggal_kadaluarsa`, `created_at`, `updated_at`.
3. **`kunjungan`**: `id`, `siswa_id`, `obat_id`, `tanggal_kunjungan`, `keluhan`, `jumlah_obat`, `created_at`, `updated_at`.

Relasi Eloquent:
- `Siswa` `hasMany` `Kunjungan` (`1 : N`)
- `Obat` `hasMany` `Kunjungan` (`1 : N`)
- `Kunjungan` `belongsTo` `Siswa` (`N : 1`)
- `Kunjungan` `belongsTo` `Obat` (`N : 1`)

Foreign key `siswa_id` dan `obat_id` menggunakan kebijakan `ON DELETE RESTRICT` untuk menjaga integritas data riwayat kunjungan.

## Persyaratan Instalasi

- PHP `>= 8.2` (ekstensi `pdo_mysql`, `gd`, `zip`, `xml`, `fileinfo`, `mbstring`)
- Composer
- MySQL / MariaDB (tersedia di Laragon)

## Cara Menjalankan Project di Laragon

1. **Clone repository ke folder `C:\laragon\www`:**
   ```bash
   cd C:\laragon\www
   git clone https://github.com/kemuning999/sistem-informasi-uks.git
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

4. **Konfigurasi database MySQL (`uks_pplg`):**
   Buat database MySQL `uks_pplg` melalui HeidiSQL, phpMyAdmin, atau terminal MySQL Laragon:
   ```sql
   CREATE DATABASE uks_pplg CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
   Sesuaikan konfigurasi database di file `.env`:
   ```ini
   APP_URL=http://sistem-informasi-uks.test

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=uks_pplg
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   > Catatan: Sesuaikan `DB_PORT` dengan port MySQL di Laragon Anda (default `3306`, atau misalnya `3316` jika diubah pada pengaturan Laragon).

5. **Jalankan migration, seeder, dan storage link:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
   Seeder akan mengisi 3 data awal siswa contoh PDF (`Ahmad Fauzan`, `Rizky Pratama`, `Dinda Putri`), 10 siswa kelas `XI D` jurusan `PPLG`, 3 data awal obat/P3K (`Paracetamol` stok awal 50 `tablet`, `Antasida` stok awal 30 `tablet`, `Plester Luka` stok awal 100 `pcs`), serta 3 catatan kunjungan simulasi (`[Data Simulasi]`) yang terhubung hanya ke data contoh fiktif PDF dengan penyesuaian stok akhir yang konsisten (`48`, `29`, `98`).

6. **Jalankan aplikasi:**
   - Nyalakan **Apache/Nginx** dan **MySQL** di Laragon, lalu buka `http://sistem-informasi-uks.test`.
   - Alternatif lewat terminal: jalankan `php artisan serve` dan buka `http://127.0.0.1:8000`.

## Pengujian

File `phpunit.xml` menggunakan SQLite `:memory:` sehingga aman dijalankan tanpa mengubah data MySQL lokal:

```bash
php artisan test
```
