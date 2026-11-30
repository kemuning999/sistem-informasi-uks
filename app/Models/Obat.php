<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Merepresentasikan data obat dan perlengkapan P3K di UKS.
 */
class Obat extends Model
{
    protected $table = 'obat';

    protected $fillable = [
        'nama_obat',
        'kategori',
        'stok',
        'satuan',
        'gambar',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'stok' => 'integer',
        ];
    }

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'obat_id');
    }

    public function isStokMenipis(): bool
    {
        return $this->stok <= (int) config('uks.stok_menipis_batas', 10);
    }

    /**
     * Terapkan filter pencarian nama obat, kategori, dan kondisi stok.
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $kategori = trim((string) ($filters['kategori'] ?? ''));
        $stokStatus = trim((string) ($filters['stok_status'] ?? ''));
        $batasMenipis = (int) config('uks.stok_menipis_batas', 10);

        return $query
            ->when($search !== '', fn (Builder $q) => $q->where('nama_obat', 'like', "%{$search}%"))
            ->when($kategori !== '', fn (Builder $q) => $q->where('kategori', $kategori))
            ->when($stokStatus === 'menipis', fn (Builder $q) => $q->where('stok', '<=', $batasMenipis))
            ->when($stokStatus === 'habis', fn (Builder $q) => $q->where('stok', 0));
    }
}
