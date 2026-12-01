<?php

namespace App\Exports;

use App\Models\Obat;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Mengekspor data obat dan perlengkapan P3K ke format Excel (.xlsx).
 */
class ObatExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    private int $nomor = 0;

    public function __construct(
        private readonly string $search = '',
        private readonly array $filters = []
    ) {
    }

    public function collection(): Enumerable
    {
        return Obat::query()
            ->search($this->search)
            ->filter($this->filters)
            ->orderBy('nama_obat')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Obat',
            'Kategori',
            'Jumlah Stok',
            'Satuan',
            'Status Stok',
            'Tanggal Kadaluarsa',
            'Status Kadaluarsa',
        ];
    }

    public function map(mixed $row): array
    {
        $this->nomor++;

        $statusStok = $row->jumlah_stok === 0
            ? 'Habis'
            : ($row->isStokMenipis() ? 'Menipis' : 'Aman');

        $statusKadaluarsa = $row->isKadaluarsa()
            ? 'Kadaluarsa'
            : ($row->isHampirKadaluarsa() ? 'Mendekati Kadaluarsa' : 'Berlaku');

        return [
            $this->nomor,
            $row->nama_obat,
            $row->kategori,
            $row->jumlah_stok,
            $row->satuan,
            $statusStok,
            $row->tanggal_kadaluarsa?->format('d/m/Y') ?? '-',
            $statusKadaluarsa,
        ];
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
