@extends('layouts.app')

@section('title', 'Dashboard - Sistem Informasi UKS')
@section('topbar_title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-heading">Ringkasan Layanan UKS</h1>
    </div>
    <div class="action-group">
        <a href="{{ route('kunjungan.create') }}" class="btn btn-primary">Tambah Kunjungan</a>
    </div>
</div>

<section class="stats-grid" aria-label="Ringkasan data UKS">
    <a href="{{ route('siswa.index') }}" class="stat-card">
        <span class="stat-label">Total Siswa</span>
        <span class="stat-value">{{ $totalSiswa }}</span>
        <span class="stat-meta">Lihat data siswa</span>
    </a>

    <a href="{{ route('obat.index') }}" class="stat-card">
        <span class="stat-label">Total Obat</span>
        <span class="stat-value">{{ $totalObat }}</span>
        <span class="stat-meta">Lihat data obat</span>
    </a>

    <a href="{{ route('kunjungan.index') }}" class="stat-card">
        <span class="stat-label">Total Kunjungan</span>
        <span class="stat-value">{{ $totalKunjungan }}</span>
        <span class="stat-meta">Lihat data kunjungan</span>
    </a>

    <a href="{{ route('obat.index', ['stok_status' => 'menipis']) }}" class="stat-card">
        <span class="stat-label">Obat Stok Menipis (&le; {{ $batasStokMenipis }})</span>
        <span class="stat-value">{{ $jumlahObatMenipis }}</span>
        <span class="stat-meta">Lihat stok menipis</span>
    </a>
</section>

<section class="section-block" aria-labelledby="recent-visits-heading">
    <div class="section-header">
        <h2 id="recent-visits-heading" class="section-title">Data Kunjungan Terbaru</h2>
        <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
    </div>

    @if ($kunjunganTerbaru->isEmpty())
        <div class="empty-state">
            <h3 class="empty-state-title">Belum ada data kunjungan</h3>
            <p class="empty-state-text">Tambahkan catatan kunjungan siswa pertama melalui tombol di bawah.</p>
            <a href="{{ route('kunjungan.create') }}" class="btn btn-primary btn-sm">Tambah Kunjungan</a>
        </div>
    @else
        <div tabindex="0" role="region" aria-labelledby="recent-visits-heading" class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Siswa</th>
                        <th>Kelas / Jurusan</th>
                        <th>Keluhan</th>
                        <th>Obat Diberikan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kunjunganTerbaru as $item)
                        <tr>
                            <td class="num-col">{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td>
                            <td>{{ $item->siswa?->nama ?? '-' }}</td>
                            <td>{{ $item->siswa ? $item->siswa->kelas . ' - ' . $item->siswa->jurusan : '-' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($item->keluhan, 55) }}</td>
                            <td>
                                {{ $item->obat?->nama_obat ?? '-' }}
                                ({{ $item->jumlah_obat }} {{ $item->obat?->satuan ?? '' }})
                            </td>
                            <td>
                                <a href="{{ route('kunjungan.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

<section class="section-block" aria-labelledby="low-stock-heading">
    <div class="section-header">
        <h2 id="low-stock-heading" class="section-title">Obat dengan Stok Menipis</h2>
        <a href="{{ route('obat.index', ['stok_status' => 'menipis']) }}" class="btn btn-secondary btn-sm">Kelola Obat</a>
    </div>

    @if ($obatMenipis->isEmpty())
        <div class="empty-state">
            <h3 class="empty-state-title">Stok obat masih aman</h3>
            <p class="empty-state-text">Belum ada obat dengan sisa stok &le; {{ $batasStokMenipis }}.</p>
        </div>
    @else
        <div tabindex="0" role="region" aria-labelledby="low-stock-heading" class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Jumlah Stok</th>
                        <th>Tanggal Kedaluwarsa</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($obatMenipis as $item)
                        <tr>
                            <td>{{ $item->nama_obat }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td class="num-col">{{ $item->jumlah_stok }} {{ $item->satuan }}</td>
                            <td class="num-col">{{ $item->tanggal_kadaluarsa?->format('d/m/Y') ?? '-' }}</td>
                            <td>
                                @if ($item->jumlah_stok === 0)
                                    <span class="badge badge-danger">Habis</span>
                                @else
                                    <span class="badge badge-warning">Menipis</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('obat.edit', $item) }}" class="btn btn-secondary btn-sm">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

<section class="section-block" aria-labelledby="expiry-heading">
    <div class="section-header">
        <h2 id="expiry-heading" class="section-title">
            Obat Kedaluwarsa / Mendekati Kedaluwarsa ({{ $jumlahObatPerluPerhatianKadaluarsa }})
        </h2>
        <a href="{{ route('obat.index', ['kadaluarsa_status' => 'hampir_kadaluarsa']) }}" class="btn btn-secondary btn-sm">Periksa Obat</a>
    </div>

    @if ($obatKadaluarsa->isEmpty())
        <div class="empty-state">
            <h3 class="empty-state-title">Masa berlaku obat masih aman</h3>
            <p class="empty-state-text">Belum ada obat yang kedaluwarsa atau mendekati tanggal kedaluwarsa dalam 30 hari.</p>
        </div>
    @else
        <div tabindex="0" role="region" aria-labelledby="expiry-heading" class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Jumlah Stok</th>
                        <th>Tanggal Kedaluwarsa</th>
                        <th>Status Kedaluwarsa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($obatKadaluarsa as $item)
                        <tr>
                            <td>{{ $item->nama_obat }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td class="num-col">{{ $item->jumlah_stok }} {{ $item->satuan }}</td>
                            <td class="num-col">{{ $item->tanggal_kadaluarsa?->format('d/m/Y') ?? '-' }}</td>
                            <td>
                                @if ($item->isKadaluarsa())
                                    <span class="badge badge-danger">Kedaluwarsa</span>
                                @else
                                    <span class="badge badge-warning">Segera Kedaluwarsa</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('obat.edit', $item) }}" class="btn btn-secondary btn-sm">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
