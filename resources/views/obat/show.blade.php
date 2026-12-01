@extends('layouts.app')

@section('title', 'Detail Obat - Sistem Informasi UKS')
@section('topbar_title', 'Detail Obat')

@section('content')
@php
    $fotoUrl = $obat->getFotoUrl();
@endphp

<div class="page-header">
    <div>
        <h1 class="page-heading">{{ $obat->nama_obat }}</h1>
        <p class="page-subtitle">{{ $obat->kategori }} | Sisa stok: {{ $obat->jumlah_stok }} {{ $obat->satuan }}</p>
    </div>
    <div class="action-group">
        <a href="{{ route('obat.edit', $obat) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('obat.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<section class="detail-box" aria-labelledby="detail-obat-heading">
    <div class="detail-box-header">
        <h2 id="detail-obat-heading" class="section-title">Informasi Obat &amp; P3K</h2>
        <form
            action="{{ route('obat.destroy', $obat) }}"
            method="POST"
            data-confirm-delete
            data-confirm-title="Hapus Data Obat"
            data-confirm-message="Yakin ingin menghapus data obat {{ $obat->nama_obat }}?"
        >
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger-outline btn-sm">Hapus</button>
        </form>
    </div>

    <table class="detail-table">
        <tbody>
            <tr>
                <th scope="row">Nama Obat</th>
                <td>{{ $obat->nama_obat }}</td>
            </tr>
            <tr>
                <th scope="row">Kategori</th>
                <td>{{ $obat->kategori }}</td>
            </tr>
            <tr>
                <th scope="row">Jumlah Stok</th>
                <td class="num-col">{{ $obat->jumlah_stok }} {{ $obat->satuan }}</td>
            </tr>
            <tr>
                <th scope="row">Status Persediaan</th>
                <td>
                    @if ($obat->jumlah_stok === 0)
                        <span class="badge badge-danger">Habis</span>
                    @elseif ($obat->isStokMenipis())
                        <span class="badge badge-warning">Menipis</span>
                    @else
                        <span class="badge badge-neutral">Aman</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th scope="row">Tanggal Kedaluwarsa</th>
                <td class="num-col">
                    {{ $obat->tanggal_kadaluarsa?->translatedFormat('d F Y') ?? '-' }}
                    @if ($obat->isKadaluarsa())
                        <span class="badge badge-danger">Sudah Kedaluwarsa</span>
                    @elseif ($obat->isHampirKadaluarsa())
                        <span class="badge badge-warning">Mendekati Kedaluwarsa</span>
                    @else
                        <span class="badge badge-neutral">Berlaku</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th scope="row">Foto Obat</th>
                <td>
                    @if ($fotoUrl)
                        <img src="{{ $fotoUrl }}" alt="Foto {{ $obat->nama_obat }}" class="detail-image">
                    @else
                        <span>Belum ada foto yang diunggah.</span>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>
</section>

<section class="section-block" aria-labelledby="pemakaian-obat-heading">
    <div class="section-header">
        <h2 id="pemakaian-obat-heading" class="section-title">Riwayat Pemakaian Obat</h2>
    </div>

    @if ($obat->kunjungan->isEmpty())
        <div class="empty-state">
            <h3 class="empty-state-title">Belum ada pemakaian</h3>
            <p class="empty-state-text">Obat ini belum pernah diberikan pada catatan kunjungan UKS.</p>
        </div>
    @else
        <div tabindex="0" role="region" aria-labelledby="pemakaian-obat-heading" class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Kelas / Jurusan</th>
                        <th>Jumlah Diberikan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($obat->kunjungan as $riwayat)
                        <tr>
                            <td class="num-col">{{ $riwayat->tanggal_kunjungan->format('d/m/Y') }}</td>
                            <td>{{ $riwayat->siswa?->nama ?? '-' }}</td>
                            <td>{{ $riwayat->siswa ? $riwayat->siswa->kelas . ' - ' . $riwayat->siswa->jurusan : '-' }}</td>
                            <td class="num-col">{{ $riwayat->jumlah_obat }} {{ $obat->satuan }}</td>
                            <td>
                                <a href="{{ route('kunjungan.show', $riwayat) }}" class="btn btn-secondary btn-sm">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
