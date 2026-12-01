<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

/**
 * Mengisi data 10 siswa kelas XI D jurusan PPLG sesuai daftar absensi.
 */
class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $daftarSiswa = [
            [
                'nama' => 'Ahmad Adnan Okhtar',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => null,
            ],
            [
                'nama' => 'Alysa Septia Ramadhani',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => null,
            ],
            [
                'nama' => 'Andra Sapto Anggoro',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => null,
            ],
            [
                'nama' => 'Farah Nabila Alinda Saraswati',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => null,
            ],
            [
                'nama' => 'Lulu Ramadhani Khairunisa',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => null,
            ],
            [
                'nama' => 'Muhammad Arvin Putra Felix',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => null,
            ],
            [
                'nama' => 'Muhammad Ihsan',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => null,
            ],
            [
                'nama' => 'Muhammad Kevin Niscala',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => null,
            ],
            [
                'nama' => 'Mona Hilmatu Zihny',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => null,
            ],
            [
                'nama' => 'Ryan Fadhila Ahmad',
                'kelas' => 'XI D',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => null,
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
