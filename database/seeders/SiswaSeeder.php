<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

/**
 * Mengisi data 10 siswa kelas XI D dengan NIS simulasi unik untuk demonstrasi aplikasi.
 */
class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $daftarSiswa = [
            [
                'nis' => '2026110001',
                'nama' => 'Ahmad Adnan Okhtar',
                'kelas' => 'XI D',
                'jenis_kelamin' => 'Laki-laki',
                'alamat' => 'Jl. Pendidikan No. 1 (Data Simulasi)',
                'no_telepon' => '081200001101',
            ],
            [
                'nis' => '2026110002',
                'nama' => 'Alysa Septia Ramadhani',
                'kelas' => 'XI D',
                'jenis_kelamin' => 'Perempuan',
                'alamat' => 'Jl. Pendidikan No. 2 (Data Simulasi)',
                'no_telepon' => '081200001102',
            ],
            [
                'nis' => '2026110003',
                'nama' => 'Andra Sapto Anggoro',
                'kelas' => 'XI D',
                'jenis_kelamin' => 'Laki-laki',
                'alamat' => 'Jl. Pendidikan No. 3 (Data Simulasi)',
                'no_telepon' => '081200001103',
            ],
            [
                'nis' => '2026110004',
                'nama' => 'Farah Nabila Alinda Saraswati',
                'kelas' => 'XI D',
                'jenis_kelamin' => 'Perempuan',
                'alamat' => 'Jl. Pendidikan No. 4 (Data Simulasi)',
                'no_telepon' => '081200001104',
            ],
            [
                'nis' => '2026110005',
                'nama' => 'Lulu Ramadhani Khairunisa',
                'kelas' => 'XI D',
                'jenis_kelamin' => 'Perempuan',
                'alamat' => 'Jl. Pendidikan No. 5 (Data Simulasi)',
                'no_telepon' => '081200001105',
            ],
            [
                'nis' => '2026110006',
                'nama' => 'Muhammad Arvin Putra Felix',
                'kelas' => 'XI D',
                'jenis_kelamin' => 'Laki-laki',
                'alamat' => 'Jl. Pendidikan No. 6 (Data Simulasi)',
                'no_telepon' => '081200001106',
            ],
            [
                'nis' => '2026110007',
                'nama' => 'Muhammad Ihsan',
                'kelas' => 'XI D',
                'jenis_kelamin' => 'Laki-laki',
                'alamat' => 'Jl. Pendidikan No. 7 (Data Simulasi)',
                'no_telepon' => '081200001107',
            ],
            [
                'nis' => '2026110008',
                'nama' => 'Muhammad Kevin Niscala',
                'kelas' => 'XI D',
                'jenis_kelamin' => 'Laki-laki',
                'alamat' => 'Jl. Pendidikan No. 8 (Data Simulasi)',
                'no_telepon' => '081200001108',
            ],
            [
                'nis' => '2026110009',
                'nama' => 'Mona Hilmatu Zihny',
                'kelas' => 'XI D',
                'jenis_kelamin' => 'Perempuan',
                'alamat' => 'Jl. Pendidikan No. 9 (Data Simulasi)',
                'no_telepon' => '081200001109',
            ],
            [
                'nis' => '2026110010',
                'nama' => 'Ryan Fadhila Ahmad',
                'kelas' => 'XI D',
                'jenis_kelamin' => 'Laki-laki',
                'alamat' => 'Jl. Pendidikan No. 10 (Data Simulasi)',
                'no_telepon' => '081200001110',
            ],
        ];

        foreach ($daftarSiswa as $siswa) {
            Siswa::updateOrCreate(['nis' => $siswa['nis']], $siswa);
        }
    }
}
