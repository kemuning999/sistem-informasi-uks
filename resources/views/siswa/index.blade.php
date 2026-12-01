@extends('layouts.app')

@section('title', 'Data Siswa - Sistem Informasi UKS')
@section('topbar_title', 'Data Siswa')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-heading">Data Siswa</h1>
        <p class="page-subtitle">Daftar siswa terdaftar untuk pencatatan layanan dan riwayat kunjungan UKS.</p>
    </div>
    <div class="action-group">
        <a href="{{ route('siswa.export.excel', request()->query()) }}" class="btn btn-secondary">Export Excel</a>
        <a href="{{ route('siswa.export.pdf', request()->query()) }}" class="btn btn-secondary">Export PDF</a>
        <a href="{{ route('siswa.create') }}" class="btn btn-primary">Tambah Siswa</a>
    </div>
</div>

@php
    $hasSearch = $search !== '';
    $hasFilter = collect($filters)->filter(fn ($value) => filled($value))->isNotEmpty();
@endphp

<div class="toolbar-stack">
    <search class="toolbar-panel" aria-label="Pencarian data siswa">
        <p class="toolbar-title">Pencarian Data</p>
        <form action="{{ route('siswa.index') }}" method="GET" class="filter-bar">
            <div class="filter-field">
                <label for="search" class="form-label">Cari Nama atau No. HP Siswa</label>
                <input
                    type="search"
                    id="search"
                    name="search"
                    class="form-control"
                    value="{{ $search }}"
                    placeholder="Ketik nama siswa atau nomor HP"
                    autocapitalize="none"
                    spellcheck="false"
                >
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Cari</button>
                @if ($hasSearch)
                    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Reset Pencarian</a>
                @endif
            </div>
        </form>
    </search>

    <section class="toolbar-panel" aria-label="Filter data siswa">
        <p class="toolbar-title">Filter Data</p>
        <form action="{{ route('siswa.index') }}" method="GET" class="filter-bar">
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
                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" class="form-control">
                    <option value="">Semua Jenis Kelamin</option>
                    <option value="Laki-laki" @selected(($filters['jenis_kelamin'] ?? '') === 'Laki-laki')>Laki-laki</option>
                    <option value="Perempuan" @selected(($filters['jenis_kelamin'] ?? '') === 'Perempuan')>Perempuan</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Filter</button>
                @if ($hasFilter)
                    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Reset Filter</a>
                @endif
            </div>
        </form>
    </section>
</div>

@if ($siswa->isEmpty())
    <div class="empty-state">
        @if ($hasSearch || $hasFilter)
            <h2 class="empty-state-title">Data siswa tidak ditemukan</h2>
            <p class="empty-state-text">Tidak ada siswa yang sesuai dengan kata kunci pencarian atau filter yang dipilih.</p>
            <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Tampilkan Semua Siswa</a>
        @else
            <h2 class="empty-state-title">Belum ada data siswa</h2>
            <p class="empty-state-text">Tambahkan data siswa terlebih dahulu sebelum mencatat kunjungan UKS.</p>
            <a href="{{ route('siswa.create') }}" class="btn btn-primary">Tambah Siswa Pertama</a>
        @endif
    </div>
@else
    <div tabindex="0" role="region" aria-labelledby="siswa-table-heading" class="table-wrapper">
        <table class="data-table">
            <caption id="siswa-table-heading" class="visually-hidden">Tabel daftar siswa</caption>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Jenis Kelamin</th>
                    <th>No. HP</th>
                    <th>Kunjungan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($siswa as $index => $item)
                    <tr>
                        <td class="num-col">{{ $siswa->firstItem() + $index }}</td>
                        <td><strong>{{ $item->nama }}</strong></td>
                        <td>{{ $item->kelas }}</td>
                        <td>{{ $item->jurusan }}</td>
                        <td>{{ $item->jenis_kelamin }}</td>
                        <td class="num-col">{{ $item->no_hp ?: '-' }}</td>
                        <td class="num-col">
                            <span class="badge badge-neutral">{{ $item->kunjungan_count }} kali</span>
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('siswa.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a>
                                <a href="{{ route('siswa.edit', $item) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form
                                    action="{{ route('siswa.destroy', $item) }}"
                                    method="POST"
                                    data-confirm-delete
                                    data-confirm-title="Hapus Data Siswa"
                                    data-confirm-message="Yakin ingin menghapus data siswa {{ $item->nama }} ({{ $item->kelas }})?"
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

    {{ $siswa->links('partials.pagination') }}
@endif
@endsection
