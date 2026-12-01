@extends('layouts.app')

@section('title', 'Data Kunjungan - Sistem Informasi UKS')
@section('topbar_title', 'Data Kunjungan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-heading">Data Kunjungan UKS</h1>
        <p class="page-subtitle">Catatan kunjungan siswa, keluhan, serta obat dan jumlah yang diberikan.</p>
    </div>
    <div class="action-group">
        <a href="{{ route('kunjungan.export.excel', request()->query()) }}" class="btn btn-secondary">Export Excel</a>
        <a href="{{ route('kunjungan.export.pdf', request()->query()) }}" class="btn btn-secondary">Export PDF</a>
        <a href="{{ route('kunjungan.create') }}" class="btn btn-primary">Tambah Kunjungan</a>
    </div>
</div>

@php
    $hasSearch = $search !== '';
    $hasFilter = collect($filters)->filter(fn ($value) => filled($value))->isNotEmpty();
@endphp

<div class="toolbar-stack">
    <search class="toolbar-panel" aria-label="Pencarian data kunjungan">
        <p class="toolbar-title">Pencarian Data</p>
        <form action="{{ route('kunjungan.index') }}" method="GET" class="filter-bar">
            <div class="filter-field">
                <label for="search" class="form-label">Cari Siswa, Keluhan, atau Obat</label>
                <input
                    type="search"
                    id="search"
                    name="search"
                    class="form-control"
                    value="{{ $search }}"
                    placeholder="Ketik nama siswa, keluhan, atau nama obat"
                    autocapitalize="none"
                    spellcheck="false"
                >
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Cari</button>
                @if ($hasSearch)
                    <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Reset Pencarian</a>
                @endif
            </div>
        </form>
    </search>

    <section class="toolbar-panel" aria-label="Filter data kunjungan">
        <p class="toolbar-title">Filter Data</p>
        <form action="{{ route('kunjungan.index') }}" method="GET" class="filter-bar">
            <div class="filter-field">
                <label for="kelas" class="form-label">Kelas</label>
                <select id="kelas" name="kelas" class="form-control">
                    <option value="">Semua Kelas</option>
                    @foreach ($daftarKelas as $kelasItem)
                        <option value="{{ $kelasItem }}" @selected(($filters['kelas'] ?? '') === $kelasItem)>
                            {{ $kelasItem }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-field">
                <label for="jurusan" class="form-label">Jurusan</label>
                <select id="jurusan" name="jurusan" class="form-control">
                    <option value="">Semua Jurusan</option>
                    @foreach ($daftarJurusan as $jurusanItem)
                        <option value="{{ $jurusanItem }}" @selected(($filters['jurusan'] ?? '') === $jurusanItem)>
                            {{ $jurusanItem }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-field">
                <label for="siswa_id" class="form-label">Siswa</label>
                <select id="siswa_id" name="siswa_id" class="form-control">
                    <option value="">Semua Siswa</option>
                    @foreach ($daftarSiswa as $siswaItem)
                        <option value="{{ $siswaItem->id }}" @selected((string) ($filters['siswa_id'] ?? '') === (string) $siswaItem->id)>
                            {{ $siswaItem->nama }} ({{ $siswaItem->kelas }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-field">
                <label for="obat_id" class="form-label">Obat</label>
                <select id="obat_id" name="obat_id" class="form-control">
                    <option value="">Semua Obat</option>
                    @foreach ($daftarObat as $obatItem)
                        <option value="{{ $obatItem->id }}" @selected((string) ($filters['obat_id'] ?? '') === (string) $obatItem->id)>
                            {{ $obatItem->nama_obat }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-field">
                <label for="tanggal_dari" class="form-label">Dari Tanggal</label>
                <input
                    type="date"
                    id="tanggal_dari"
                    name="tanggal_dari"
                    class="form-control"
                    value="{{ $filters['tanggal_dari'] ?? '' }}"
                >
            </div>

            <div class="filter-field">
                <label for="tanggal_sampai" class="form-label">Sampai Tanggal</label>
                <input
                    type="date"
                    id="tanggal_sampai"
                    name="tanggal_sampai"
                    class="form-control"
                    value="{{ $filters['tanggal_sampai'] ?? '' }}"
                >
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Filter</button>
                @if ($hasFilter)
                    <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Reset Filter</a>
                @endif
            </div>
        </form>
    </section>
</div>

@if ($kunjungan->isEmpty())
    <div class="empty-state">
        @if ($hasSearch || $hasFilter)
            <h2 class="empty-state-title">Riwayat kunjungan tidak ditemukan</h2>
            <p class="empty-state-text">Tidak ada catatan kunjungan yang sesuai dengan pencarian atau filter yang dipilih.</p>
            <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Tampilkan Semua Kunjungan</a>
        @else
            <h2 class="empty-state-title">Belum ada catatan kunjungan</h2>
            <p class="empty-state-text">Mulai catat kunjungan siswa ke UKS untuk memantau riwayat kesehatan dan stok obat.</p>
            <a href="{{ route('kunjungan.create') }}" class="btn btn-primary">Catat Kunjungan Pertama</a>
        @endif
    </div>
@else
    <div tabindex="0" role="region" aria-labelledby="kunjungan-table-heading" class="table-wrapper">
        <table class="data-table">
            <caption id="kunjungan-table-heading" class="visually-hidden">Tabel riwayat kunjungan UKS</caption>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Siswa</th>
                    <th>Kelas / Jurusan</th>
                    <th>Keluhan</th>
                    <th>Obat &amp; Jumlah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kunjungan as $index => $item)
                    <tr>
                        <td class="num-col">{{ $kunjungan->firstItem() + $index }}</td>
                        <td class="num-col">{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td>
                        <td><strong>{{ $item->siswa?->nama ?? '-' }}</strong></td>
                        <td>{{ $item->siswa ? $item->siswa->kelas . ' - ' . $item->siswa->jurusan : '-' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($item->keluhan, 55) }}</td>
                        <td>
                            {{ $item->obat?->nama_obat ?? '-' }}<br>
                            <span class="form-hint">{{ $item->jumlah_obat }} {{ $item->obat?->satuan ?? '' }}</span>
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('kunjungan.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a>
                                <a href="{{ route('kunjungan.edit', $item) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form
                                    action="{{ route('kunjungan.destroy', $item) }}"
                                    method="POST"
                                    data-confirm-delete
                                    data-confirm-title="Hapus Data Kunjungan"
                                    data-confirm-message="Yakin ingin menghapus kunjungan {{ $item->siswa?->nama ?? 'ini' }}? Stok obat sebanyak {{ $item->jumlah_obat }} {{ $item->obat?->satuan ?? '' }} akan dikembalikan."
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

    {{ $kunjungan->links('partials.pagination') }}
@endif
@endsection
