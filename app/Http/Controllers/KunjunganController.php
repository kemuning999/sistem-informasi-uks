<?php

namespace App\Http\Controllers;

use App\Exports\KunjunganExport;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Mengelola CRUD kunjungan UKS dengan pengelolaan jumlah stok obat berbasis transaksi.
 */
class KunjunganController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $filters = $request->only(['siswa_id', 'kelas', 'jurusan', 'obat_id', 'tanggal_dari', 'tanggal_sampai']);

        $kunjungan = Kunjungan::query()
            ->with(['siswa', 'obat'])
            ->search($search)
            ->filter($filters)
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $daftarSiswa = Siswa::query()->orderBy('kelas')->orderBy('nama')->get();
        $daftarKelas = Siswa::query()->select('kelas')->distinct()->orderBy('kelas')->pluck('kelas');
        $daftarJurusan = Siswa::query()->select('jurusan')->distinct()->orderBy('jurusan')->pluck('jurusan');
        $daftarObat = Obat::query()->orderBy('nama_obat')->get();

        return view('kunjungan.index', compact(
            'kunjungan',
            'daftarSiswa',
            'daftarKelas',
            'daftarJurusan',
            'daftarObat',
            'search',
            'filters'
        ));
    }

    public function create(Request $request): View
    {
        $daftarSiswa = Siswa::query()->orderBy('kelas')->orderBy('nama')->get();
        $daftarObat = Obat::query()->orderBy('nama_obat')->get();
        $selectedSiswaId = $request->query('siswa_id');

        return view('kunjungan.create', compact('daftarSiswa', 'daftarObat', 'selectedSiswaId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $kunjungan = DB::transaction(function () use ($data) {
            $obat = Obat::query()->lockForUpdate()->findOrFail($data['obat_id']);
            $jumlah = (int) $data['jumlah_obat'];

            $this->ensureObatTidakKadaluarsa($obat);
            $this->ensureStokMencukupi($obat, $jumlah);

            $obat->jumlah_stok -= $jumlah;
            $obat->save();

            return Kunjungan::create($data);
        });

        return redirect()
            ->route('kunjungan.show', $kunjungan)
            ->with('success', 'Data kunjungan UKS berhasil dicatat dan stok obat telah diperbarui.');
    }

    public function show(Kunjungan $kunjungan): View
    {
        $kunjungan->load(['siswa', 'obat']);

        return view('kunjungan.show', compact('kunjungan'));
    }

    public function edit(Kunjungan $kunjungan): View
    {
        $kunjungan->load(['siswa', 'obat']);
        $daftarSiswa = Siswa::query()->orderBy('kelas')->orderBy('nama')->get();
        $daftarObat = Obat::query()->orderBy('nama_obat')->get();

        return view('kunjungan.edit', compact('kunjungan', 'daftarSiswa', 'daftarObat'));
    }

    public function update(Request $request, Kunjungan $kunjungan): RedirectResponse
    {
        $data = $this->validatedData($request);

        DB::transaction(function () use ($data, $kunjungan) {
            $lockedKunjungan = Kunjungan::query()->lockForUpdate()->findOrFail($kunjungan->id);
            $oldObatId = (int) $lockedKunjungan->obat_id;
            $oldJumlah = (int) $lockedKunjungan->jumlah_obat;
            $newObatId = (int) $data['obat_id'];
            $newJumlah = (int) $data['jumlah_obat'];

            // Kunci baris obat secara terurut agar tidak terjadi deadlock saat pembaruan bersamaan.
            $obatIds = collect([$oldObatId, $newObatId])->unique()->sort()->values();
            $lockedObat = Obat::query()
                ->whereIn('id', $obatIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $oldObat = $lockedObat->get($oldObatId);
            $newObat = $lockedObat->get($newObatId);

            $this->ensureObatTidakKadaluarsa($newObat);

            $oldObat->jumlah_stok += $oldJumlah;
            $oldObat->save();

            $this->ensureStokMencukupi($newObat, $newJumlah);

            $newObat->jumlah_stok -= $newJumlah;
            $newObat->save();

            $lockedKunjungan->update($data);
        });

        return redirect()
            ->route('kunjungan.show', $kunjungan)
            ->with('success', 'Data kunjungan UKS berhasil diperbarui dan stok obat telah disesuaikan.');
    }

    public function destroy(Kunjungan $kunjungan): RedirectResponse
    {
        DB::transaction(function () use ($kunjungan) {
            $lockedKunjungan = Kunjungan::query()->lockForUpdate()->findOrFail($kunjungan->id);
            $obat = Obat::query()->lockForUpdate()->findOrFail($lockedKunjungan->obat_id);

            $obat->jumlah_stok += $lockedKunjungan->jumlah_obat;
            $obat->save();

            $lockedKunjungan->delete();
        });

        return redirect()
            ->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil dihapus dan stok obat telah dikembalikan.');
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $search = trim((string) $request->query('search', ''));
        $filters = $request->only(['siswa_id', 'kelas', 'jurusan', 'obat_id', 'tanggal_dari', 'tanggal_sampai']);

        return Excel::download(
            new KunjunganExport($search, $filters),
            'riwayat-kunjungan-uks-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function exportPdf(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $filters = $request->only(['siswa_id', 'kelas', 'jurusan', 'obat_id', 'tanggal_dari', 'tanggal_sampai']);

        $kunjungan = Kunjungan::query()
            ->with(['siswa', 'obat'])
            ->search($search)
            ->filter($filters)
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id')
            ->get();

        $pdf = Pdf::loadView('pdf.kunjungan', [
            'kunjungan' => $kunjungan,
            'search' => $search,
            'filters' => $filters,
            'tanggalExport' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-kunjungan-uks-' . now()->format('Y-m-d') . '.pdf');
    }

    private function ensureObatTidakKadaluarsa(Obat $obat): void
    {
        if ($obat->isKadaluarsa()) {
            $tanggal = $obat->tanggal_kadaluarsa?->format('d/m/Y') ?? '-';

            throw ValidationException::withMessages([
                'obat_id' => "Obat {$obat->nama_obat} sudah kedaluwarsa pada {$tanggal} dan tidak dapat diberikan kepada siswa.",
            ]);
        }
    }

    private function ensureStokMencukupi(Obat $obat, int $jumlah): void
    {
        if ($obat->jumlah_stok < $jumlah) {
            throw ValidationException::withMessages([
                'jumlah_obat' => "Stok obat {$obat->nama_obat} tidak mencukupi. Tersedia {$obat->jumlah_stok} {$obat->satuan}.",
            ]);
        }
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'siswa_id' => ['required', 'integer', 'exists:siswa,id'],
            'obat_id' => ['required', 'integer', 'exists:obat,id'],
            'tanggal_kunjungan' => ['required', 'date'],
            'keluhan' => ['required', 'string', 'max:1000'],
            'jumlah_obat' => ['required', 'integer', 'min:1', 'max:4294967295'],
        ]);
    }
}
