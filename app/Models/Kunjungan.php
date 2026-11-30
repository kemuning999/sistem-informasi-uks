<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Merepresentasikan catatan kunjungan siswa dan pemberian obat di UKS.
 */
class Kunjungan extends Model
{
    protected $table = 'kunjungan';

    protected $fillable = [
        'siswa_id',
        'obat_id',
        'tanggal_kunjungan',
        'keluhan',
        'tindakan',
        'jumlah_obat',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
            'jumlah_obat' => 'integer',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }

    /**
     * Terapkan filter tanggal, siswa, kelas, obat, dan kata kunci keluhan/siswa.
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $siswaId = $filters['siswa_id'] ?? null;
        $kelas = trim((string) ($filters['kelas'] ?? ''));
        $obatId = $filters['obat_id'] ?? null;
        $tanggalDari = trim((string) ($filters['tanggal_dari'] ?? ''));
        $tanggalSampai = trim((string) ($filters['tanggal_sampai'] ?? ''));

        return $query
            ->when($search !== '', function (Builder $q) use ($search) {
                $q->where(function (Builder $sub) use ($search) {
                    $sub->where('keluhan', 'like', "%{$search}%")
                        ->orWhere('tindakan', 'like', "%{$search}%")
                        ->orWhereHas('siswa', function (Builder $siswaQuery) use ($search) {
                            $siswaQuery->where('nama', 'like', "%{$search}%")
                                ->orWhere('nis', 'like', "%{$search}%");
                        });
                });
            })
            ->when(filled($siswaId), fn (Builder $q) => $q->where('siswa_id', $siswaId))
            ->when($kelas !== '', function (Builder $q) use ($kelas) {
                $q->whereHas('siswa', fn (Builder $siswaQuery) => $siswaQuery->where('kelas', $kelas));
            })
            ->when(filled($obatId), fn (Builder $q) => $q->where('obat_id', $obatId))
            ->when($tanggalDari !== '', fn (Builder $q) => $q->whereDate('tanggal_kunjungan', '>=', $tanggalDari))
            ->when($tanggalSampai !== '', fn (Builder $q) => $q->whereDate('tanggal_kunjungan', '<=', $tanggalSampai));
    }
}
