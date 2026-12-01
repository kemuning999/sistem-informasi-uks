<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Merepresentasikan data obat dan perlengkapan P3K di UKS.
 */
class Obat extends Model
{
    private const FOTO_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    protected $table = 'obat';

    protected $fillable = [
        'nama_obat',
        'kategori',
        'jumlah_stok',
        'satuan',
        'tanggal_kadaluarsa',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_stok' => 'integer',
            'tanggal_kadaluarsa' => 'date',
        ];
    }

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'obat_id');
    }

    public function isStokMenipis(): bool
    {
        return $this->jumlah_stok <= (int) config('uks.stok_menipis_batas', 10);
    }

    public function isKadaluarsa(): bool
    {
        return $this->tanggal_kadaluarsa !== null
            && $this->tanggal_kadaluarsa->lt(now()->startOfDay());
    }

    public function isHampirKadaluarsa(int $hari = 30): bool
    {
        if ($this->tanggal_kadaluarsa === null || $this->isKadaluarsa()) {
            return false;
        }

        return $this->tanggal_kadaluarsa->lte(now()->startOfDay()->addDays($hari));
    }

    /**
     * Ambil path foto obat dari disk public berdasarkan ID obat tanpa menambah kolom tabel.
     */
    public function getFotoPath(): ?string
    {
        if (! $this->id) {
            return null;
        }

        $disk = Storage::disk('public');

        foreach (self::FOTO_EXTENSIONS as $ext) {
            $path = "obat/{$this->id}.{$ext}";
            if ($disk->exists($path)) {
                return $path;
            }
        }

        return null;
    }

    public function getFotoUrl(): ?string
    {
        $path = $this->getFotoPath();

        if (! $path) {
            return null;
        }

        $version = Storage::disk('public')->lastModified($path);

        return asset('storage/' . $path) . '?v=' . $version;
    }

    public function saveFoto(UploadedFile $file): string
    {
        $this->deleteFoto();

        $ext = strtolower((string) ($file->guessExtension() ?: $file->getClientOriginalExtension()));
        if ($ext === 'jpeg') {
            $ext = 'jpg';
        }
        if (! in_array($ext, self::FOTO_EXTENSIONS, true)) {
            $ext = 'jpg';
        }

        return (string) $file->storeAs('obat', "{$this->id}.{$ext}", 'public');
    }

    public function deleteFoto(): void
    {
        if (! $this->id) {
            return;
        }

        $disk = Storage::disk('public');

        foreach (self::FOTO_EXTENSIONS as $ext) {
            $path = "obat/{$this->id}.{$ext}";
            if ($disk->exists($path)) {
                $disk->delete($path);
            }
        }
    }

    /**
     * Terapkan pencarian kata kunci berdasarkan nama obat atau perlengkapan.
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        $keyword = trim((string) $search);

        return $query->when($keyword !== '', function (Builder $q) use ($keyword) {
            $q->where('nama_obat', 'like', "%{$keyword}%");
        });
    }

    /**
     * Terapkan filter kategori, kondisi jumlah stok, dan status kedaluwarsa.
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $kategori = trim((string) ($filters['kategori'] ?? ''));
        $stokStatus = trim((string) ($filters['stok_status'] ?? ''));
        $kadaluarsaStatus = trim((string) ($filters['kadaluarsa_status'] ?? ''));
        $batasMenipis = (int) config('uks.stok_menipis_batas', 10);
        $hariIni = now()->toDateString();
        $batasSegera = now()->addDays(30)->toDateString();

        return $query
            ->when($kategori !== '', fn (Builder $q) => $q->where('kategori', $kategori))
            ->when($stokStatus === 'aman', fn (Builder $q) => $q->where('jumlah_stok', '>', $batasMenipis))
            ->when($stokStatus === 'menipis', fn (Builder $q) => $q->where('jumlah_stok', '<=', $batasMenipis))
            ->when($stokStatus === 'habis', fn (Builder $q) => $q->where('jumlah_stok', 0))
            ->when($kadaluarsaStatus === 'kadaluarsa', fn (Builder $q) => $q->whereDate('tanggal_kadaluarsa', '<', $hariIni))
            ->when($kadaluarsaStatus === 'hampir_kadaluarsa', function (Builder $q) use ($hariIni, $batasSegera) {
                $q->whereDate('tanggal_kadaluarsa', '>=', $hariIni)
                    ->whereDate('tanggal_kadaluarsa', '<=', $batasSegera);
            })
            ->when($kadaluarsaStatus === 'aman', fn (Builder $q) => $q->whereDate('tanggal_kadaluarsa', '>', $batasSegera));
    }
}
