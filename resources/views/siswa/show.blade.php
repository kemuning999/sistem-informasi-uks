@extends('layouts.app')

@section('title', 'Detail Siswa - Sistem Informasi UKS')
@section('topbar_title', 'Detail Siswa')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-heading">{{ $siswa->nama }}</h1>
        <p class="page-subtitle">NIS {{ $siswa->nis }} | Kelas {{ $siswa->kelas }}</p>
    </div>
    <div class="action-group">
        <a href="{{ route('kunjungan.create', ['siswa_id' => $siswa->id]) }}" class="btn btn-primary">Tambah Kunjungan</a>
        <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-secondary">Edit</a>
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<section class="detail-box" aria-labelledby="profil-siswa-heading">
    <div class="detail-box-header">
        <h2 id="profil-siswa-heading" class="section-title">Informasi Siswa</h2>
        <form
            action="{{ route('siswa.destroy', $siswa) }}"
            method="POST"
            data-confirm-delete
            data-confirm-title="Hapus Data Siswa"
            data-confirm-message="Yakin ingin menghapus data siswa {{ $siswa->nama }}?"
        >
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger-outline btn-sm">Hapus</button>
        </form>
    </div>

    <table class="detail-table">
        <tbody>
            <tr>
                <th scope="row">NIS</th>
                <td class="num-col">{{ $siswa->nis }}</td>
            </tr>
            <tr>
                <th scope="row">Nama Lengkap</th>
                <td>{{ $siswa->nama }}</td>
            </tr>
            <tr>
                <th scope="row">Kelas</th>
                <td>{{ $siswa->kelas }}</td>
            </tr>
            <tr>
                <th scope="row">Jenis Kelamin</th>
                <td>{{ $siswa->jenis_kelamin }}</td>
            </tr>
            <tr>
                <th scope="row">No. Telepon</th>
                <td class="num-col">{{ $siswa->no_telepon ?: '-' }}</td>
            </tr>
            <tr>
                <th scope="row">Alamat</th>
                <td>{{ $siswa->alamat }}</td>
            </tr>
            <tr>
                <th scope="row">Total Kunjungan UKS</th>
                <td>{{ $siswa->kunjungan->count() }} kali</td>
            </tr>
        </tbody>
    </table>
</section>

<section class="section-block" aria-labelledby="riwayat-siswa-heading">
    <div class="section-header">
        <h2 id="riwayat-siswa-heading" class="section-title">Riwayat Kunjungan UKS</h2>
    </div>

    @if ($siswa->kunjungan->isEmpty())
        <div class="empty-state">
            <h3 class="empty-state-title">Belum ada riwayat kunjungan</h3>
            <p class="empty-state-text">Siswa ini belum pernah tercatat berkunjung ke ruang UKS.</p>
            <a href="{{ route('kunjungan.create', ['siswa_id' => $siswa->id]) }}" class="btn btn-primary btn-sm">Tambah Kunjungan</a>
        </div>
    @else
        <div tabindex="0" role="region" aria-labelledby="riwayat-siswa-heading" class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Keluhan</th>
                        <th>Tindakan</th>
                        <th>Obat Diberikan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($siswa->kunjungan as $riwayat)
                        <tr>
                            <td class="num-col">{{ $riwayat->tanggal_kunjungan->format('d/m/Y') }}</td>
                            <td>{{ $riwayat->keluhan }}</td>
                            <td>{{ $riwayat->tindakan }}</td>
                            <td>
                                {{ $riwayat->obat?->nama_obat ?? '-' }}
                                ({{ $riwayat->jumlah_obat }} {{ $riwayat->obat?->satuan ?? '' }})
                            </td>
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
