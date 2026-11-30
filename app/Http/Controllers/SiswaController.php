<?php

namespace App\Http\Controllers;

use App\Exports\SiswaExport;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Mengelola CRUD data siswa serta export laporan Excel dan PDF.
 */
class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'kelas']);

        $siswa = Siswa::query()
            ->withCount('kunjungan')
            ->filter($filters)
            ->orderBy('kelas')
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $daftarKelas = Siswa::query()
            ->select('kelas')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        return view('siswa.index', compact('siswa', 'daftarKelas', 'filters'));
    }

    public function create(): View
    {
        return view('siswa.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $siswa = Siswa::create($data);

        return redirect()
            ->route('siswa.show', $siswa)
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Siswa $siswa): View
    {
        $siswa->load([
            'kunjungan' => fn ($query) => $query
                ->with('obat')
                ->orderByDesc('tanggal_kunjungan')
                ->orderByDesc('id'),
        ]);

        return view('siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa): View
    {
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $data = $this->validatedData($request, $siswa);
        $siswa->update($data);

        return redirect()
            ->route('siswa.show', $siswa)
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        if ($siswa->kunjungan()->exists()) {
            return back()->with('error', 'Data siswa tidak dapat dihapus karena masih memiliki riwayat kunjungan UKS.');
        }

        try {
            $siswa->delete();
        } catch (QueryException) {
            return back()->with('error', 'Data siswa tidak dapat dihapus karena masih terhubung dengan data lain.');
        }

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $filters = $request->only(['search', 'kelas']);

        return Excel::download(
            new SiswaExport($filters),
            'data-siswa-uks-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function exportPdf(Request $request): Response
    {
        $filters = $request->only(['search', 'kelas']);
        $siswa = Siswa::query()
            ->filter($filters)
            ->orderBy('kelas')
            ->orderBy('nama')
            ->get();

        $pdf = Pdf::loadView('pdf.siswa', [
            'siswa' => $siswa,
            'filters' => $filters,
            'tanggalExport' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-data-siswa-' . now()->format('Y-m-d') . '.pdf');
    }

    private function validatedData(Request $request, ?Siswa $siswa = null): array
    {
        return $request->validate([
            'nis' => ['required', 'string', 'max:30', Rule::unique('siswa', 'nis')->ignore($siswa?->id)],
            'nama' => ['required', 'string', 'max:120'],
            'kelas' => ['required', 'string', 'max:30'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'alamat' => ['required', 'string', 'max:500'],
            'no_telepon' => ['nullable', 'string', 'max:25'],
        ]);
    }
}
