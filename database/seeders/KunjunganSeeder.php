<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

/**
 * Mengisi beberapa catatan kunjungan simulasi untuk keperluan demonstrasi aplikasi.
 */
class KunjunganSeeder extends Seeder
{
    public function run(): void
    {
        $siswaByNama = Siswa::all()->keyBy('nama');
        $obatByNama = Obat::all()->keyBy('nama_obat');

        $daftarKunjungan = [
            [
                'nama_siswa' => 'Ahmad Adnan Okhtar',
                'nama_obat' => 'Paracetamol',
                'tanggal_kunjungan' => now()->subDays(4)->toDateString(),
                'keluhan' => '[Simulasi] Pusing ringan setelah kegiatan upacara pagi.',
                'jumlah_obat' => 1,
            ],
            [
                'nama_siswa' => 'Alysa Septia Ramadhani',
                'nama_obat' => 'Antasida',
                'tanggal_kunjungan' => now()->subDays(3)->toDateString(),
                'keluhan' => '[Simulasi] Nyeri lambung ringan sebelum jam istirahat.',
                'jumlah_obat' => 1,
            ],
            [
                'nama_siswa' => 'Andra Sapto Anggoro',
                'nama_obat' => 'Plester Luka',
                'tanggal_kunjungan' => now()->subDays(2)->toDateString(),
                'keluhan' => '[Simulasi] Luka gores kecil pada jari tangan saat praktik.',
                'jumlah_obat' => 2,
            ],
            [
                'nama_siswa' => 'Farah Nabila Alinda Saraswati',
                'nama_obat' => 'Paracetamol',
                'tanggal_kunjungan' => now()->subDay()->toDateString(),
                'keluhan' => '[Simulasi] Badan terasa lelah dan demam ringan setelah olahraga.',
                'jumlah_obat' => 1,
            ],
            [
                'nama_siswa' => 'Muhammad Ihsan',
                'nama_obat' => 'Plester Luka',
                'tanggal_kunjungan' => now()->toDateString(),
                'keluhan' => '[Simulasi] Lecet ringan pada pergelangan tangan saat praktikum.',
                'jumlah_obat' => 1,
            ],
        ];

        foreach ($daftarKunjungan as $item) {
            $siswa = $siswaByNama->get($item['nama_siswa']);
            $obat = $obatByNama->get($item['nama_obat']);

            if (! $siswa || ! $obat) {
                continue;
            }

            $existing = Kunjungan::query()
                ->where('siswa_id', $siswa->id)
                ->where('obat_id', $obat->id)
                ->whereDate('tanggal_kunjungan', $item['tanggal_kunjungan'])
                ->where('keluhan', $item['keluhan'])
                ->first();

            if ($existing) {
                $existing->update(['jumlah_obat' => $item['jumlah_obat']]);
            } else {
                Kunjungan::create([
                    'siswa_id' => $siswa->id,
                    'obat_id' => $obat->id,
                    'tanggal_kunjungan' => $item['tanggal_kunjungan'],
                    'keluhan' => $item['keluhan'],
                    'jumlah_obat' => $item['jumlah_obat'],
                ]);
            }
        }
    }
}
