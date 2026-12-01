<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Merepresentasikan data siswa sekolah yang dapat tercatat pada kunjungan UKS.
 */
class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'nama',
        'kelas',
        'jurusan',
        'jenis_kelamin',
        'no_hp',
    ];

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'siswa_id');
    }

    /**
     * Terapkan pencarian kata kunci berdasarkan nama atau nomor HP siswa.
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        $keyword = trim((string) $search);

        return $query->when($keyword !== '', function (Builder $q) use ($keyword) {
            $q->where(function (Builder $sub) use ($keyword) {
                $sub->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('no_hp', 'like', "%{$keyword}%");
            });
        });
    }

    /**
     * Terapkan filter terstruktur berdasarkan kelas, jurusan, dan jenis kelamin.
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $kelas = trim((string) ($filters['kelas'] ?? ''));
        $jurusan = trim((string) ($filters['jurusan'] ?? ''));
        $jenisKelamin = trim((string) ($filters['jenis_kelamin'] ?? ''));

        return $query
            ->when($kelas !== '', fn (Builder $q) => $q->where('kelas', $kelas))
            ->when($jurusan !== '', fn (Builder $q) => $q->where('jurusan', $jurusan))
            ->when($jenisKelamin !== '', fn (Builder $q) => $q->where('jenis_kelamin', $jenisKelamin));
    }
}
