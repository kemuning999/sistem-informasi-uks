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

    public function __construct(private readonly array $filters = [])
    {
    }

    public function collection(): Enumerable
    {
        return Obat::query()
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
            'Stok',
            'Satuan',
            'Status Stok',
            'Keterangan',
        ];
    }

    public function map(mixed $row): array
    {
        $this->nomor++;
        $statusStok = $row->stok === 0
            ? 'Habis'
            : ($row->isStokMenipis() ? 'Menipis' : 'Aman');

        return [
            $this->nomor,
            $row->nama_obat,
            $row->kategori,
            $row->stok,
            $row->satuan,
            $statusStok,
            $row->keterangan ?: '-',
        ];
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
