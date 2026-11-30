<?php

namespace Database\Seeders;

use App\Models\Obat;
use Illuminate\Database\Seeder;

/**
 * Mengisi data awal obat dan perlengkapan P3K UKS.
 */
class ObatSeeder extends Seeder
{
    public function run(): void
    {
        $daftarObat = [
            [
                'nama_obat' => 'Paracetamol 500 mg',
                'kategori' => 'Obat Bebas',
                'stok' => 48,
                'satuan' => 'Tablet',
                'keterangan' => 'Pereda demam dan sakit kepala ringan.',
            ],
            [
                'nama_obat' => 'Antasida Doen',
                'kategori' => 'Obat Pencernaan',
                'stok' => 30,
                'satuan' => 'Tablet',
                'keterangan' => 'Meredakan nyeri lambung atau maag sebelum makan.',
            ],
            [
                'nama_obat' => 'Oralit Sachet',
                'kategori' => 'Obat Pencernaan',
                'stok' => 24,
                'satuan' => 'Sachet',
                'keterangan' => 'Larutan rehidrasi untuk siswa lemas atau diare ringan.',
            ],
            [
                'nama_obat' => 'Betadine Solution 30 ml',
                'kategori' => 'Antiseptik',
                'stok' => 8,
                'satuan' => 'Botol',
                'keterangan' => 'Antiseptik pembersih luka gores atau lecet.',
            ],
            [
                'nama_obat' => 'Plester Luka Kain',
                'kategori' => 'Perlengkapan P3K',
                'stok' => 65,
                'satuan' => 'Lembar',
                'keterangan' => 'Penutup luka ringan pada jari atau kulit.',
            ],
            [
                'nama_obat' => 'Kasa Steril 16x16 cm',
                'kategori' => 'Perlengkapan P3K',
                'stok' => 6,
                'satuan' => 'Kotak',
                'keterangan' => 'Penutup luka bersih dan kompres luka.',
            ],
            [
                'nama_obat' => 'Minyak Kayu Putih 60 ml',
                'kategori' => 'Obat Luar',
                'stok' => 14,
                'satuan' => 'Botol',
                'keterangan' => 'Meredakan pusing, mual, dan masuk angin.',
            ],
            [
                'nama_obat' => 'Alkohol Swab 70%',
                'kategori' => 'Antiseptik',
                'stok' => 50,
                'satuan' => 'Lembar',
                'keterangan' => 'Pembersih area kulit sekitar luka atau alat P3K.',
            ],
            [
                'nama_obat' => 'Tablet Tambah Darah',
                'kategori' => 'Vitamin & Suplemen',
                'stok' => 36,
                'satuan' => 'Tablet',
                'keterangan' => 'Program pencegahan anemia bagi siswi.',
            ],
            [
                'nama_obat' => 'Salep Luka Bakar',
                'kategori' => 'Obat Luar',
                'stok' => 4,
                'satuan' => 'Tube',
                'keterangan' => 'Pertolongan pertama luka bakar ringan saat praktik bengkel/lab.',
            ],
        ];

        foreach ($daftarObat as $obat) {
            Obat::firstOrCreate(['nama_obat' => $obat['nama_obat']], $obat);
        }
    }
}
