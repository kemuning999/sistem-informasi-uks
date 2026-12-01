<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

/**
 * Mengisi 3 data awal siswa contoh PDF dan 10 siswa kelas XI D jurusan PPLG
 * dengan nomor HP simulasi (bukan nomor pribadi asli) untuk kebutuhan demonstrasi.
 */
class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $daftarSiswa = [
            // Data awal siswa sesuai contoh dokumen resmi PDF.
            [
                'nama' => 'Ahmad Fauzan',
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => '081200001001',
            ],
            [
                'nama' => 'Rizky Pratama',
                'kelas' => 'XI PPLG 2',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => '081200001002',
            ],
            [
                'nama' => 'Dinda Putri',
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => '081200001003',
            ],
            // 10 siswa dari daftar absensi kelas XI D jurusan PPLG.
            [
                'nama' => 'Ahmad Adnan Okhtar',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => '081200001004',
            ],
            [
                'nama' => 'Alysa Septia Ramadhani',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => '081200001005',
            ],
            [
                'nama' => 'Andra Sapto Anggoro',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => '081200001006',
            ],
            [
                'nama' => 'Farah Nabila Alinda Saraswati',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => '081200001007',
            ],
            [
                'nama' => 'Lulu Ramadhani Khairunisa',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => '081200001008',
            ],
            [
                'nama' => 'Muhammad Arvin Putra Felix',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => '081200001009',
            ],
            [
                'nama' => 'Muhammad Ihsan',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => '081200001010',
            ],
            [
                'nama' => 'Muhammad Kevin Niscala',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => '081200001011',
            ],
            [
                'nama' => 'Mona Hilmatu Zihny',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => '081200001012',
            ],
            [
                'nama' => 'Ryan Fadhila Ahmad',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => '081200001013',
            ],
        ];

        foreach ($daftarSiswa as $siswa) {
            Siswa::updateOrCreate(
                [
                    'nama' => $siswa['nama'],
                    'kelas' => $siswa['kelas'],
                ],
                $siswa
            );
        }
    }
}
