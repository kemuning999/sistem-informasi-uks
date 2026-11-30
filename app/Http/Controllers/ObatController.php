<?php

namespace App\Http\Controllers;

use App\Exports\ObatExport;
use App\Models\Obat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Mengelola CRUD data obat dan perlengkapan P3K, unggah gambar, serta export laporan.
 */
class ObatController extends Controller
{
    private const KATEGORI_LIST = [
        'Obat Bebas',
        'Obat Luar',
        'Obat Pencernaan',
        'Antiseptik',
        'Perlengkapan P3K',
        'Vitamin & Suplemen',
    ];

    private const SATUAN_LIST = [
        'Tablet',
        'Kapsul',
        'Botol',
        'Sachet',
        'Strip',
        'Lembar',
        'Kotak',
        'Tube',
        'Roll',
        'Pcs',
    ];

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'kategori', 'stok_status']);

        $obat = Obat::query()
            ->withCount('kunjungan')
            ->filter($filters)
            ->orderBy('nama_obat')
            ->paginate(10)
            ->withQueryString();

        $daftarKategori = Obat::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('obat.index', compact('obat', 'daftarKategori', 'filters'));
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

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('obat', 'public');
        }

        $obat = Obat::create($data);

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
        $oldImage = $obat->gambar;
        $newImage = null;

        if ($request->hasFile('gambar')) {
            $newImage = $request->file('gambar')->store('obat', 'public');
            $data['gambar'] = $newImage;
        } elseif ($request->boolean('hapus_gambar')) {
            $data['gambar'] = null;
        } else {
            unset($data['gambar']);
        }

        $obat->update($data);

        if (($newImage !== null || $request->boolean('hapus_gambar')) && $oldImage) {
            Storage::disk('public')->delete($oldImage);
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

        $gambarPath = $obat->gambar;

        try {
            $obat->delete();
        } catch (QueryException) {
            return back()->with('error', 'Data obat tidak dapat dihapus karena masih terhubung dengan riwayat kunjungan.');
        }

        if ($gambarPath) {
            Storage::disk('public')->delete($gambarPath);
        }

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $filters = $request->only(['search', 'kategori', 'stok_status']);

        return Excel::download(
            new ObatExport($filters),
            'data-obat-uks-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function exportPdf(Request $request): Response
    {
        $filters = $request->only(['search', 'kategori', 'stok_status']);
        $obat = Obat::query()
            ->filter($filters)
            ->orderBy('nama_obat')
            ->get();

        $pdf = Pdf::loadView('pdf.obat', [
            'obat' => $obat,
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
            'stok' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:30'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
