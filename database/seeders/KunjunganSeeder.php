<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Mengisi kunjungan simulasi menggunakan data contoh fiktif PDF dan mengurangi stok sekali saja secara konsisten.
 */
class KunjunganSeeder extends Seeder
{
    public function run(): void
    {
        $siswaByNama = Siswa::all()->keyBy('nama');
        $obatByNama = Obat::all()->keyBy('nama_obat');

        // Hanya memakai siswa contoh fiktif dari PDF agar tidak mengaitkan keluhan simulasi dengan siswa asli.
        $daftarKunjungan = [
            [
                'nama_siswa' => 'Ahmad Fauzan',
                'nama_obat' => 'Paracetamol',
                'tanggal_kunjungan' => now()->subDays(2)->toDateString(),
                'keluhan' => '[Data Simulasi] Demam ringan dan pusing setelah kegiatan upacara pagi.',
                'jumlah_obat' => 2,
            ],
            [
                'nama_siswa' => 'Rizky Pratama',
                'nama_obat' => 'Antasida',
                'tanggal_kunjungan' => now()->subDay()->toDateString(),
                'keluhan' => '[Data Simulasi] Nyeri lambung ringan sebelum waktu istirahat.',
                'jumlah_obat' => 1,
            ],
            [
                'nama_siswa' => 'Dinda Putri',
                'nama_obat' => 'Plester Luka',
                'tanggal_kunjungan' => now()->toDateString(),
                'keluhan' => '[Data Simulasi] Luka gores kecil pada jari tangan saat kegiatan praktik.',
                'jumlah_obat' => 2,
            ],
        ];

        foreach ($daftarKunjungan as $item) {
            $siswa = $siswaByNama->get($item['nama_siswa']);
            $obat = $obatByNama->get($item['nama_obat']);

            if (! $siswa || ! $obat) {
                continue;
            }

            DB::transaction(function () use ($siswa, $obat, $item): void {
                $sudahAda = Kunjungan::query()
                    ->where('siswa_id', $siswa->id)
                    ->where('obat_id', $obat->id)
                    ->whereDate('tanggal_kunjungan', $item['tanggal_kunjungan'])
                    ->where('keluhan', $item['keluhan'])
                    ->lockForUpdate()
                    ->exists();

                if ($sudahAda) {
                    return;
                }

                $lockedObat = Obat::query()->lockForUpdate()->findOrFail($obat->id);
                $jumlah = (int) $item['jumlah_obat'];

                if ($lockedObat->jumlah_stok < $jumlah) {
                    return;
                }

                $lockedObat->jumlah_stok -= $jumlah;
                $lockedObat->save();

                Kunjungan::create([
                    'siswa_id' => $siswa->id,
                    'obat_id' => $lockedObat->id,
                    'tanggal_kunjungan' => $item['tanggal_kunjungan'],
                    'keluhan' => $item['keluhan'],
                    'jumlah_obat' => $jumlah,
                ]);
            });
        }
    }
}
