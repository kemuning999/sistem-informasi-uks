<?php

namespace App\Exports;

use App\Models\Siswa;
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
 * Mengekspor data siswa terfilter/tercari ke format Excel (.xlsx).
 */
class SiswaExport extends DefaultValueBinder implements FromCollection, ShouldAutoSize, WithCustomValueBinder, WithHeadings, WithMapping, WithStyles
{
    private int $nomor = 0;

    public function __construct(
        private readonly string $search = '',
        private readonly array $filters = []
    ) {
    }

    public function collection(): Enumerable
    {
        return Siswa::query()
            ->search($this->search)
            ->filter($this->filters)
            ->orderBy('kelas')
            ->orderBy('nama')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Siswa',
            'Kelas',
            'Jurusan',
            'Jenis Kelamin',
            'No. HP',
        ];
    }

    public function map(mixed $row): array
    {
        $this->nomor++;

        return [
            $this->nomor,
            $row->nama,
            $row->kelas,
            $row->jurusan,
            $row->jenis_kelamin,
            $row->no_hp ?: '-',
        ];
    }

    public function bindValue(Cell $cell, mixed $value): bool
    {
        // Pertahankan kolom No. HP sebagai teks agar angka nol di depan tidak hilang.
        if (is_string($value) && $value !== '' && (($cell->getColumn() === 'F' && $cell->getRow() > 1) || (ctype_digit($value) && strlen($value) >= 5))) {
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
