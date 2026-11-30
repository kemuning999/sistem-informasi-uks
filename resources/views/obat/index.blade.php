@extends('layouts.app')

@section('title', 'Data Obat & P3K - Sistem Informasi UKS')
@section('topbar_title', 'Data Obat & P3K')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-heading">Data Obat &amp; Perlengkapan P3K</h1>
        <p class="page-subtitle">Kelola stok obat, perlengkapan P3K, dan foto kemasan untuk identifikasi petugas.</p>
    </div>
    <div class="action-group">
        <a href="{{ route('obat.export.excel', request()->query()) }}" class="btn btn-secondary">Export Excel</a>
        <a href="{{ route('obat.export.pdf', request()->query()) }}" class="btn btn-secondary">Export PDF</a>
        <a href="{{ route('obat.create') }}" class="btn btn-primary">Tambah Obat</a>
    </div>
</div>

<search>
    <form action="{{ route('obat.index') }}" method="GET" class="filter-bar" aria-label="Pencarian dan filter obat">
        <div class="filter-field">
            <label for="search" class="form-label">Cari Nama Obat</label>
            <input
                type="search"
                id="search"
                name="search"
                class="form-control"
                value="{{ $filters['search'] ?? '' }}"
                placeholder="Ketik nama obat atau alat P3K"
                autocapitalize="none"
                spellcheck="false"
            >
        </div>

        <div class="filter-field">
            <label for="kategori" class="form-label">Kategori</label>
            <select id="kategori" name="kategori" class="form-control">
                <option value="">Semua Kategori</option>
                @foreach ($daftarKategori as $kategoriItem)
                    <option value="{{ $kategoriItem }}" @selected(($filters['kategori'] ?? '') === $kategoriItem)>
                        {{ $kategoriItem }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="filter-field">
            <label for="stok_status" class="form-label">Status Stok</label>
            <select id="stok_status" name="stok_status" class="form-control">
                <option value="">Semua Stok</option>
                <option value="menipis" @selected(($filters['stok_status'] ?? '') === 'menipis')>
                    Stok Menipis (&le; {{ config('uks.stok_menipis_batas', 10) }})
                </option>
                <option value="habis" @selected(($filters['stok_status'] ?? '') === 'habis')>
                    Stok Habis (0)
                </option>
            </select>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Cari</button>
            @if (! empty($filters['search']) || ! empty($filters['kategori']) || ! empty($filters['stok_status']))
                <a href="{{ route('obat.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>
</search>

@if ($obat->isEmpty())
    <div class="empty-state">
        @if (! empty($filters['search']) || ! empty($filters['kategori']) || ! empty($filters['stok_status']))
            <h2 class="empty-state-title">Obat tidak ditemukan</h2>
            <p class="empty-state-text">Tidak ada obat atau perlengkapan P3K yang sesuai dengan filter saat ini.</p>
            <a href="{{ route('obat.index') }}" class="btn btn-secondary">Tampilkan Semua Obat</a>
        @else
            <h2 class="empty-state-title">Belum ada data obat</h2>
            <p class="empty-state-text">Tambahkan obat atau perlengkapan P3K untuk mencatat pemberian obat saat kunjungan.</p>
            <a href="{{ route('obat.create') }}" class="btn btn-primary">Tambah Obat Pertama</a>
        @endif
    </div>
@else
    <div tabindex="0" role="region" aria-labelledby="obat-table-heading" class="table-wrapper">
        <table class="data-table">
            <caption id="obat-table-heading" class="visually-hidden">Tabel daftar obat dan P3K</caption>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Obat</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($obat as $index => $item)
                    <tr>
                        <td class="num-col">{{ $obat->firstItem() + $index }}</td>
                        <td>
                            @if ($item->gambar)
                                <img
                                    src="{{ asset('storage/' . $item->gambar) }}"
                                    alt="Foto {{ $item->nama_obat }}"
                                    class="thumb-sm"
                                >
                            @else
                                <span class="thumb-placeholder">Tanpa Foto</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $item->nama_obat }}</strong>
                            @if ($item->keterangan)
                                <br><span class="form-hint">{{ \Illuminate\Support\Str::limit($item->keterangan, 60) }}</span>
                            @endif
                        </td>
                        <td>{{ $item->kategori }}</td>
                        <td class="num-col">{{ $item->stok }} {{ $item->satuan }}</td>
                        <td>
                            @if ($item->stok === 0)
                                <span class="badge badge-danger">Habis</span>
                            @elseif ($item->isStokMenipis())
                                <span class="badge badge-warning">Menipis</span>
                            @else
                                <span class="badge badge-neutral">Aman</span>
                            @endif
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('obat.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a>
                                <a href="{{ route('obat.edit', $item) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form
                                    action="{{ route('obat.destroy', $item) }}"
                                    method="POST"
                                    data-confirm-delete
                                    data-confirm-title="Hapus Data Obat"
                                    data-confirm-message="Yakin ingin menghapus data obat {{ $item->nama_obat }}?"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger-outline btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $obat->links('partials.pagination') }}
@endif
@endsection
