<?php

namespace Database\Seeders;

use App\Models\Obat;
use Illuminate\Database\Seeder;

/**
 * Mengisi data awal obat dan perlengkapan P3K sesuai soal Pra Assesment PKL.
 */
class ObatSeeder extends Seeder
{
    public function run(): void
    {
        $daftarObat = [
            [
                'nama_obat' => 'Paracetamol',
                'kategori' => 'Obat Demam',
                'jumlah_stok' => 50,
                'satuan' => 'tablet',
                'tanggal_kadaluarsa' => now()->addMonths(18)->toDateString(),
            ],
            [
                'nama_obat' => 'Antasida',
                'kategori' => 'Obat Maag',
                'jumlah_stok' => 30,
                'satuan' => 'tablet',
                'tanggal_kadaluarsa' => now()->addMonths(12)->toDateString(),
            ],
            [
                'nama_obat' => 'Plester Luka',
                'kategori' => 'Perlengkapan P3K',
                'jumlah_stok' => 100,
                'satuan' => 'pcs',
                'tanggal_kadaluarsa' => now()->addMonths(24)->toDateString(),
            ],
        ];

        foreach ($daftarObat as $obat) {
            Obat::firstOrCreate(['nama_obat' => $obat['nama_obat']], $obat);
        }
    }
}
