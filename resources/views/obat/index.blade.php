@extends('layouts.app')

@section('title', 'Data Obat & P3K - Sistem Informasi UKS')
@section('topbar_title', 'Data Obat & P3K')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-heading">Data Obat &amp; Perlengkapan P3K</h1>
        <p class="page-subtitle">Kelola jumlah stok obat, perlengkapan P3K, tanggal kedaluwarsa, dan foto kemasan.</p>
    </div>
    <div class="action-group">
        <a href="{{ route('obat.export.excel', request()->query()) }}" class="btn btn-secondary">Export Excel</a>
        <a href="{{ route('obat.export.pdf', request()->query()) }}" class="btn btn-secondary">Export PDF</a>
        <a href="{{ route('obat.create') }}" class="btn btn-primary">Tambah Obat</a>
    </div>
</div>

@php
    $hasSearch = $search !== '';
    $hasFilter = collect($filters)->filter(fn ($value) => filled($value))->isNotEmpty();
@endphp

<div class="toolbar-stack">
    <search class="toolbar-panel" aria-label="Pencarian data obat">
        <p class="toolbar-title">Pencarian Data</p>
        <form action="{{ route('obat.index') }}" method="GET" class="filter-bar">
            <div class="filter-field">
                <label for="search" class="form-label">Cari Nama Obat / Perlengkapan P3K</label>
                <input
                    type="search"
                    id="search"
                    name="search"
                    class="form-control"
                    value="{{ $search }}"
                    placeholder="Ketik nama obat atau alat P3K"
                    autocapitalize="none"
                    spellcheck="false"
                >
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Cari</button>
                @if ($hasSearch)
                    <a href="{{ route('obat.index') }}" class="btn btn-secondary">Reset Pencarian</a>
                @endif
            </div>
        </form>
    </search>

    <section class="toolbar-panel" aria-label="Filter data obat">
        <p class="toolbar-title">Filter Data</p>
        <form action="{{ route('obat.index') }}" method="GET" class="filter-bar">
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
                    <option value="aman" @selected(($filters['stok_status'] ?? '') === 'aman')>
                        Stok Aman (&gt; {{ config('uks.stok_menipis_batas', 10) }})
                    </option>
                    <option value="menipis" @selected(($filters['stok_status'] ?? '') === 'menipis')>
                        Stok Menipis (&le; {{ config('uks.stok_menipis_batas', 10) }})
                    </option>
                    <option value="habis" @selected(($filters['stok_status'] ?? '') === 'habis')>
                        Stok Habis (0)
                    </option>
                </select>
            </div>

            <div class="filter-field">
                <label for="kadaluarsa_status" class="form-label">Status Kedaluwarsa</label>
                <select id="kadaluarsa_status" name="kadaluarsa_status" class="form-control">
                    <option value="">Semua Masa Berlaku</option>
                    <option value="aman" @selected(($filters['kadaluarsa_status'] ?? '') === 'aman')>
                        Berlaku (&gt; 30 hari)
                    </option>
                    <option value="hampir_kadaluarsa" @selected(($filters['kadaluarsa_status'] ?? '') === 'hampir_kadaluarsa')>
                        Mendekati Kedaluwarsa (&le; 30 hari)
                    </option>
                    <option value="kadaluarsa" @selected(($filters['kadaluarsa_status'] ?? '') === 'kadaluarsa')>
                        Sudah Kedaluwarsa
                    </option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Filter</button>
                @if ($hasFilter)
                    <a href="{{ route('obat.index') }}" class="btn btn-secondary">Reset Filter</a>
                @endif
            </div>
        </form>
    </section>
</div>

@if ($obat->isEmpty())
    <div class="empty-state">
        @if ($hasSearch || $hasFilter)
            <h2 class="empty-state-title">Obat tidak ditemukan</h2>
            <p class="empty-state-text">Tidak ada obat atau perlengkapan P3K yang sesuai dengan pencarian atau filter saat ini.</p>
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
                    <th>Foto</th>
                    <th>Nama Obat</th>
                    <th>Kategori</th>
                    <th>Jumlah Stok</th>
                    <th>Tanggal Kedaluwarsa</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($obat as $index => $item)
                    @php
                        $fotoUrl = $item->getFotoUrl();
                    @endphp
                    <tr>
                        <td class="num-col">{{ $obat->firstItem() + $index }}</td>
                        <td>
                            @if ($fotoUrl)
                                <img
                                    src="{{ $fotoUrl }}"
                                    alt="Foto {{ $item->nama_obat }}"
                                    class="thumb-sm"
                                >
                            @else
                                <span class="thumb-placeholder">Tanpa Foto</span>
                            @endif
                        </td>
                        <td><strong>{{ $item->nama_obat }}</strong></td>
                        <td>{{ $item->kategori }}</td>
                        <td class="num-col">{{ $item->jumlah_stok }} {{ $item->satuan }}</td>
                        <td class="num-col">{{ $item->tanggal_kadaluarsa?->format('d/m/Y') ?? '-' }}</td>
                        <td>
                            @if ($item->jumlah_stok === 0)
                                <span class="badge badge-danger">Habis</span>
                            @elseif ($item->isStokMenipis())
                                <span class="badge badge-warning">Menipis</span>
                            @else
                                <span class="badge badge-neutral">Aman</span>
                            @endif

                            @if ($item->isKadaluarsa())
                                <span class="badge badge-danger">Kedaluwarsa</span>
                            @elseif ($item->isHampirKadaluarsa())
                                <span class="badge badge-warning">Segera ED</span>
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
