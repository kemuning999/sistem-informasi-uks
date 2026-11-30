<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

/**
 * Mengisi 10 catatan kunjungan simulasi untuk keperluan demonstrasi aplikasi.
 */
class KunjunganSeeder extends Seeder
{
    public function run(): void
    {
        $siswaByNis = Siswa::all()->keyBy('nis');
        $obatByNama = Obat::all()->keyBy('nama_obat');

        $daftarKunjungan = [
            [
                'kode_demo' => '#1',
                'nis' => '2026110001',
                'nama_obat' => 'Paracetamol 500 mg',
                'tanggal_kunjungan' => now()->subDays(9)->toDateString(),
                'keluhan' => 'Sakit kepala ringan setelah pelajaran olahraga pagi (simulasi).',
                'tindakan' => 'Istirahat di ruang UKS 20 menit dan pemberian 1 tablet pereda nyeri (simulasi).',
                'jumlah_obat' => 1,
            ],
            [
                'kode_demo' => '#2',
                'nis' => '2026110002',
                'nama_obat' => 'Tablet Tambah Darah',
                'tanggal_kunjungan' => now()->subDays(8)->toDateString(),
                'keluhan' => 'Merasa lemas saat mengikuti jam pelajaran ketiga (simulasi).',
                'tindakan' => 'Diberikan air putih hangat, istirahat, dan 1 tablet suplemen (simulasi).',
                'jumlah_obat' => 1,
            ],
            [
                'kode_demo' => '#3',
                'nis' => '2026110003',
                'nama_obat' => 'Plester Luka Kain',
                'tanggal_kunjungan' => now()->subDays(7)->toDateString(),
                'keluhan' => 'Luka gores kecil pada jari tangan saat kegiatan praktik (simulasi).',
                'tindakan' => 'Area luka dibersihkan dengan air mengalir lalu ditutup plester (simulasi).',
                'jumlah_obat' => 2,
            ],
            [
                'kode_demo' => '#4',
                'nis' => '2026110004',
                'nama_obat' => 'Antasida Doen',
                'tanggal_kunjungan' => now()->subDays(6)->toDateString(),
                'keluhan' => 'Nyeri ulu hati ringan karena terlambat sarapan (simulasi).',
                'tindakan' => 'Diberikan 1 tablet antasida kunyah dan istirahat hingga bel istirahat (simulasi).',
                'jumlah_obat' => 1,
            ],
            [
                'kode_demo' => '#5',
                'nis' => '2026110005',
                'nama_obat' => 'Minyak Kayu Putih 60 ml',
                'tanggal_kunjungan' => now()->subDays(5)->toDateString(),
                'keluhan' => 'Perut kembung dan pusing ringan sebelum istirahat siang (simulasi).',
                'tindakan' => 'Oles minyak kayu putih dan istirahat berbaring 20 menit (simulasi).',
                'jumlah_obat' => 1,
            ],
            [
                'kode_demo' => '#6',
                'nis' => '2026110006',
                'nama_obat' => 'Betadine Solution 30 ml',
                'tanggal_kunjungan' => now()->subDays(4)->toDateString(),
                'keluhan' => 'Lecet ringan pada lutut saat latihan di lapangan sekolah (simulasi).',
                'tindakan' => 'Luka dibersihkan dan diolesi cairan antiseptik (simulasi).',
                'jumlah_obat' => 1,
            ],
            [
                'kode_demo' => '#7',
                'nis' => '2026110007',
                'nama_obat' => 'Oralit Sachet',
                'tanggal_kunjungan' => now()->subDays(3)->toDateString(),
                'keluhan' => 'Merasa haus dan lemas setelah aktivitas ekstrakurikuler (simulasi).',
                'tindakan' => 'Diberikan 1 sachet larutan oralit dan istirahat di ruang UKS (simulasi).',
                'jumlah_obat' => 1,
            ],
            [
                'kode_demo' => '#8',
                'nis' => '2026110008',
                'nama_obat' => 'Alkohol Swab 70%',
                'tanggal_kunjungan' => now()->subDays(2)->toDateString(),
                'keluhan' => 'Goresan ringan di punggung tangan saat membersihkan meja kelas (simulasi).',
                'tindakan' => 'Area sekitar luka dibersihkan menggunakan alkohol swab (simulasi).',
                'jumlah_obat' => 2,
            ],
            [
                'kode_demo' => '#9',
                'nis' => '2026110009',
                'nama_obat' => 'Kasa Steril 16x16 cm',
                'tanggal_kunjungan' => now()->subDays(1)->toDateString(),
                'keluhan' => 'Luka lecet pada siku saat mengikuti kegiatan baris-berbaris (simulasi).',
                'tindakan' => 'Luka dibersihkan lalu ditutup dengan kasa steril (simulasi).',
                'jumlah_obat' => 1,
            ],
            [
                'kode_demo' => '#10',
                'nis' => '2026110010',
                'nama_obat' => 'Salep Luka Bakar',
                'tanggal_kunjungan' => now()->toDateString(),
                'keluhan' => 'Kulit jari terasa perih terkena solder hangat saat praktik (simulasi).',
                'tindakan' => 'Dialiri air sejuk 10 menit lalu diolesi salep luka bakar (simulasi).',
                'jumlah_obat' => 1,
            ],
        ];

        foreach ($daftarKunjungan as $item) {
            $siswa = $siswaByNis->get($item['nis']);
            $obat = $obatByNama->get($item['nama_obat']);

            if (! $siswa || ! $obat) {
                continue;
            }

            $keteranganDemo = "[Data Demonstrasi {$item['kode_demo']}] Catatan simulasi untuk demonstrasi aplikasi, bukan riwayat kesehatan sebenarnya.";

            Kunjungan::updateOrCreate(
                [
                    'siswa_id' => $siswa->id,
                    'keterangan' => $keteranganDemo,
                ],
                [
                    'obat_id' => $obat->id,
                    'tanggal_kunjungan' => $item['tanggal_kunjungan'],
                    'keluhan' => $item['keluhan'],
                    'tindakan' => $item['tindakan'],
                    'jumlah_obat' => $item['jumlah_obat'],
                ]
            );
        }
    }
}
