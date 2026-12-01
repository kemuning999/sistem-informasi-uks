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
        'jumlah_obat',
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
     * Terapkan pencarian kata kunci berdasarkan keluhan, nama siswa, atau nama obat.
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        $keyword = trim((string) $search);

        return $query->when($keyword !== '', function (Builder $q) use ($keyword) {
            $q->where(function (Builder $sub) use ($keyword) {
                $sub->where('keluhan', 'like', "%{$keyword}%")
                    ->orWhereHas('siswa', fn (Builder $siswaQuery) => $siswaQuery->where('nama', 'like', "%{$keyword}%"))
                    ->orWhereHas('obat', fn (Builder $obatQuery) => $obatQuery->where('nama_obat', 'like', "%{$keyword}%"));
            });
        });
    }

    /**
     * Terapkan filter terstruktur berdasarkan siswa, kelas, jurusan, obat, dan rentang tanggal.
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $siswaId = $filters['siswa_id'] ?? null;
        $kelas = trim((string) ($filters['kelas'] ?? ''));
        $jurusan = trim((string) ($filters['jurusan'] ?? ''));
        $obatId = $filters['obat_id'] ?? null;
        $tanggalDari = trim((string) ($filters['tanggal_dari'] ?? ''));
        $tanggalSampai = trim((string) ($filters['tanggal_sampai'] ?? ''));

        return $query
            ->when(filled($siswaId), fn (Builder $q) => $q->where('siswa_id', $siswaId))
            ->when($kelas !== '', function (Builder $q) use ($kelas) {
                $q->whereHas('siswa', fn (Builder $siswaQuery) => $siswaQuery->where('kelas', $kelas));
            })
            ->when($jurusan !== '', function (Builder $q) use ($jurusan) {
                $q->whereHas('siswa', fn (Builder $siswaQuery) => $siswaQuery->where('jurusan', $jurusan));
            })
            ->when(filled($obatId), fn (Builder $q) => $q->where('obat_id', $obatId))
            ->when($tanggalDari !== '', fn (Builder $q) => $q->whereDate('tanggal_kunjungan', '>=', $tanggalDari))
            ->when($tanggalSampai !== '', fn (Builder $q) => $q->whereDate('tanggal_kunjungan', '<=', $tanggalSampai));
    }
}
