<?php

namespace App\Http\Controllers;

use App\Exports\ObatExport;
use App\Models\Obat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Mengelola CRUD data obat dan perlengkapan P3K, unggah foto ke storage, serta export laporan.
 */
class ObatController extends Controller
{
    private const KATEGORI_LIST = [
        'Obat Demam',
        'Obat Maag',
        'Perlengkapan P3K',
        'Obat Bebas',
        'Obat Luar',
        'Obat Pencernaan',
        'Antiseptik',
        'Vitamin & Suplemen',
    ];

    private const SATUAN_LIST = [
        'tablet',
        'pcs',
        'botol',
        'kapsul',
        'sachet',
        'strip',
        'lembar',
        'kotak',
        'tube',
        'roll',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $filters = $request->only(['kategori', 'stok_status', 'kadaluarsa_status']);

        $obat = Obat::query()
            ->withCount('kunjungan')
            ->search($search)
            ->filter($filters)
            ->orderBy('nama_obat')
            ->paginate(10)
            ->withQueryString();

        $daftarKategori = Obat::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('obat.index', compact(
            'obat',
            'daftarKategori',
            'search',
            'filters'
        ));
    }

    public function create(): View
    {
        return view('obat.create', [
            'kategoriList' => self::KATEGORI_LIST,
            'satuanList' => self::SATUAN_LIST,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        unset($data['gambar']);

        $obat = Obat::create($data);

        if ($request->hasFile('gambar')) {
            $obat->saveFoto($request->file('gambar'));
        }

        return redirect()
            ->route('obat.show', $obat)
            ->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function show(Obat $obat): View
    {
        $obat->load([
            'kunjungan' => fn ($query) => $query
                ->with('siswa')
                ->orderByDesc('tanggal_kunjungan')
                ->orderByDesc('id'),
        ]);

        return view('obat.show', compact('obat'));
    }

    public function edit(Obat $obat): View
    {
        return view('obat.edit', [
            'obat' => $obat,
            'kategoriList' => self::KATEGORI_LIST,
            'satuanList' => self::SATUAN_LIST,
        ]);
    }

    public function update(Request $request, Obat $obat): RedirectResponse
    {
        $data = $this->validatedData($request);
        unset($data['gambar']);

        $obat->update($data);

        if ($request->hasFile('gambar')) {
            $obat->saveFoto($request->file('gambar'));
        } elseif ($request->boolean('hapus_gambar')) {
            $obat->deleteFoto();
        }

        return redirect()
            ->route('obat.show', $obat)
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat): RedirectResponse
    {
        if ($obat->kunjungan()->exists()) {
            return back()->with('error', 'Data obat tidak dapat dihapus karena masih digunakan pada riwayat kunjungan UKS.');
        }

        try {
            $obat->delete();
        } catch (QueryException) {
            return back()->with('error', 'Data obat tidak dapat dihapus karena masih terhubung dengan riwayat kunjungan.');
        }

        $obat->deleteFoto();

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $search = trim((string) $request->query('search', ''));
        $filters = $request->only(['kategori', 'stok_status', 'kadaluarsa_status']);

        return Excel::download(
            new ObatExport($search, $filters),
            'data-obat-uks-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function exportPdf(Request $request): Response
    {
        $search = trim((string) $request->query('search', ''));
        $filters = $request->only(['kategori', 'stok_status', 'kadaluarsa_status']);

        $obat = Obat::query()
            ->search($search)
            ->filter($filters)
            ->orderBy('nama_obat')
            ->get();

        $pdf = Pdf::loadView('pdf.obat', [
            'obat' => $obat,
            'search' => $search,
            'filters' => $filters,
            'tanggalExport' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-data-obat-' . now()->format('Y-m-d') . '.pdf');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama_obat' => ['required', 'string', 'max:120'],
            'kategori' => ['required', 'string', 'max:60'],
            'jumlah_stok' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'satuan' => ['required', 'string', 'max:30'],
            'tanggal_kadaluarsa' => ['required', 'date'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
