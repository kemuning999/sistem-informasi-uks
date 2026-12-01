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
        $batasKadaluarsa = now()->addDays(30)->toDateString();

        $totalSiswa = Siswa::count();
        $totalObat = Obat::count();
        $totalKunjungan = Kunjungan::count();
        $jumlahObatMenipis = Obat::where('jumlah_stok', '<=', $batasStokMenipis)->count();
        $jumlahObatPerluPerhatianKadaluarsa = Obat::whereDate('tanggal_kadaluarsa', '<=', $batasKadaluarsa)->count();

        $obatMenipis = Obat::where('jumlah_stok', '<=', $batasStokMenipis)
            ->orderBy('jumlah_stok')
            ->orderBy('nama_obat')
            ->take(5)
            ->get();

        $obatKadaluarsa = Obat::whereDate('tanggal_kadaluarsa', '<=', $batasKadaluarsa)
            ->orderBy('tanggal_kadaluarsa')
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
            'jumlahObatPerluPerhatianKadaluarsa',
            'obatMenipis',
            'obatKadaluarsa',
            'kunjunganTerbaru'
        ));
    }
}
