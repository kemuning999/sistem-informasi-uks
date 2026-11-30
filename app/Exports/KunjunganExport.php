<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Mengekspor riwayat kunjungan UKS terfilter ke format Excel (.xlsx).
 */
class KunjunganExport extends DefaultValueBinder implements FromCollection, ShouldAutoSize, WithCustomValueBinder, WithHeadings, WithMapping, WithStyles
{
    private int $nomor = 0;

    public function __construct(private readonly array $filters = [])
    {
    }

    public function collection(): Enumerable
    {
        return Kunjungan::query()
            ->with(['siswa', 'obat'])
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
            'NIS',
            'Nama Siswa',
            'Kelas',
            'Keluhan',
            'Tindakan',
            'Obat Diberikan',
            'Jumlah',
            'Satuan',
            'Keterangan',
        ];
    }

    public function map(mixed $row): array
    {
        $this->nomor++;

        return [
            $this->nomor,
            $row->tanggal_kunjungan?->format('d/m/Y') ?? '-',
            (string) ($row->siswa?->nis ?? '-'),
            $row->siswa?->nama ?? '-',
            $row->siswa?->kelas ?? '-',
            $row->keluhan,
            $row->tindakan,
            $row->obat?->nama_obat ?? '-',
            $row->jumlah_obat,
            $row->obat?->satuan ?? '-',
            $row->keterangan ?: '-',
        ];
    }

    public function bindValue(Cell $cell, mixed $value): bool
    {
        if (is_string($value) && ctype_digit($value) && strlen($value) >= 5) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
