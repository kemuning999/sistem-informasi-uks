<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\View\View;

/**
 * Menampilkan ringkasan statistik dan aktivitas terbaru UKS dari database.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $batasStokMenipis = (int) config('uks.stok_menipis_batas', 10);

        $totalSiswa = Siswa::count();
        $totalObat = Obat::count();
        $totalKunjungan = Kunjungan::count();
        $jumlahObatMenipis = Obat::where('stok', '<=', $batasStokMenipis)->count();

        $obatMenipis = Obat::where('stok', '<=', $batasStokMenipis)
            ->orderBy('stok')
            ->orderBy('nama_obat')
            ->take(5)
            ->get();

        $kunjunganTerbaru = Kunjungan::with(['siswa', 'obat'])
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        return view('dashboard', compact(
            'batasStokMenipis',
            'totalSiswa',
            'totalObat',
            'totalKunjungan',
            'jumlahObatMenipis',
            'obatMenipis',
            'kunjunganTerbaru'
        ));
    }
}
