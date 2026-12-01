<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

/**
 * Mengisi 3 data awal siswa contoh PDF dan 10 siswa kelas XI D jurusan PPLG.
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
                'no_hp' => null,
            ],
            [
                'nama' => 'Rizky Pratama',
                'kelas' => 'XI PPLG 2',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => null,
            ],
            [
                'nama' => 'Dinda Putri',
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => null,
            ],
            // 10 siswa dari daftar absensi kelas XI D jurusan PPLG.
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
