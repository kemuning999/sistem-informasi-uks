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

<search>
    <form action="{{ route('siswa.index') }}" method="GET" class="filter-bar" aria-label="Pencarian dan filter siswa">
        <div class="filter-field">
            <label for="search" class="form-label">Cari NIS atau Nama</label>
            <input
                type="search"
                id="search"
                name="search"
                class="form-control"
                value="{{ $filters['search'] ?? '' }}"
                placeholder="Ketik NIS atau nama siswa"
                autocapitalize="none"
                spellcheck="false"
            >
        </div>

        <div class="filter-field">
            <label for="kelas" class="form-label">Filter Kelas</label>
            <select id="kelas" name="kelas" class="form-control">
                <option value="">Semua Kelas</option>
                @foreach ($daftarKelas as $kelasItem)
                    <option value="{{ $kelasItem }}" @selected(($filters['kelas'] ?? '') === $kelasItem)>
                        {{ $kelasItem }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Cari</button>
            @if (! empty($filters['search']) || ! empty($filters['kelas']))
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>
</search>

@if ($siswa->isEmpty())
    <div class="empty-state">
        @if (! empty($filters['search']) || ! empty($filters['kelas']))
            <h2 class="empty-state-title">Data siswa tidak ditemukan</h2>
            <p class="empty-state-text">Tidak ada siswa yang sesuai dengan kata kunci atau kelas yang dipilih.</p>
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
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Jenis Kelamin</th>
                    <th>No. Telepon</th>
                    <th>Kunjungan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($siswa as $index => $item)
                    <tr>
                        <td class="num-col">{{ $siswa->firstItem() + $index }}</td>
                        <td class="num-col">{{ $item->nis }}</td>
                        <td><strong>{{ $item->nama }}</strong></td>
                        <td>{{ $item->kelas }}</td>
                        <td>{{ $item->jenis_kelamin }}</td>
                        <td class="num-col">{{ $item->no_telepon ?: '-' }}</td>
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
                                    data-confirm-message="Yakin ingin menghapus data siswa {{ $item->nama }} ({{ $item->nis }})?"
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
