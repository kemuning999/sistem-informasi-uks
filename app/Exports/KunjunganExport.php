<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Mengekspor riwayat kunjungan UKS terfilter/tercari ke format Excel (.xlsx).
 */
class KunjunganExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    private int $nomor = 0;

    public function __construct(
        private readonly string $search = '',
        private readonly array $filters = []
    ) {
    }

    public function collection(): Enumerable
    {
        return Kunjungan::query()
            ->with(['siswa', 'obat'])
            ->search($this->search)
            ->filter($this->filters)
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal Kunjungan',
            'Nama Siswa',
            'Kelas',
            'Jurusan',
            'Keluhan',
            'Obat Diberikan',
            'Jumlah Obat',
            'Satuan',
        ];
    }

    public function map(mixed $row): array
    {
        $this->nomor++;

        return [
            $this->nomor,
            $row->tanggal_kunjungan?->format('d/m/Y') ?? '-',
            $row->siswa?->nama ?? '-',
            $row->siswa?->kelas ?? '-',
            $row->siswa?->jurusan ?? '-',
            $row->keluhan,
            $row->obat?->nama_obat ?? '-',
            $row->jumlah_obat,
            $row->obat?->satuan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
