@extends('layouts.app')

@section('title', 'Detail Kunjungan - Sistem Informasi UKS')
@section('topbar_title', 'Detail Kunjungan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-heading">Detail Kunjungan UKS</h1>
        <p class="page-subtitle">
            Tanggal {{ $kunjungan->tanggal_kunjungan->format('d/m/Y') }} | {{ $kunjungan->siswa?->nama ?? '-' }}
        </p>
    </div>
    <div class="action-group">
        <a href="{{ route('kunjungan.edit', $kunjungan) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<section class="detail-box" aria-labelledby="detail-kunjungan-heading">
    <div class="detail-box-header">
        <h2 id="detail-kunjungan-heading" class="section-title">Rincian Pemeriksaan &amp; Obat</h2>
        <form
            action="{{ route('kunjungan.destroy', $kunjungan) }}"
            method="POST"
            data-confirm-delete
            data-confirm-title="Hapus Data Kunjungan"
            data-confirm-message="Yakin ingin menghapus catatan kunjungan ini? Stok obat sebanyak {{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat?->satuan ?? '' }} akan dikembalikan."
        >
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger-outline btn-sm">Hapus</button>
        </form>
    </div>

    <table class="detail-table">
        <tbody>
            <tr>
                <th scope="row">Tanggal Kunjungan</th>
                <td class="num-col">{{ $kunjungan->tanggal_kunjungan->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <th scope="row">Siswa</th>
                <td>
                    @if ($kunjungan->siswa)
                        <a href="{{ route('siswa.show', $kunjungan->siswa) }}">
                            {{ $kunjungan->siswa->nama }} ({{ $kunjungan->siswa->nis }})
                        </a>
                    @else
                        -
                    @endif
                </td>
            </tr>
            <tr>
                <th scope="row">Kelas</th>
                <td>{{ $kunjungan->siswa?->kelas ?? '-' }}</td>
            </tr>
            <tr>
                <th scope="row">Obat Diberikan</th>
                <td>
                    @if ($kunjungan->obat)
                        <a href="{{ route('obat.show', $kunjungan->obat) }}">{{ $kunjungan->obat->nama_obat }}</a>
                        ({{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat->satuan }})
                    @else
                        -
                    @endif
                </td>
            </tr>
            <tr>
                <th scope="row">Keluhan</th>
                <td>{{ $kunjungan->keluhan }}</td>
            </tr>
            <tr>
                <th scope="row">Tindakan Penanganan</th>
                <td>{{ $kunjungan->tindakan }}</td>
            </tr>
            <tr>
                <th scope="row">Keterangan Tambahan</th>
                <td>{{ $kunjungan->keterangan ?: '-' }}</td>
            </tr>
        </tbody>
    </table>
</section>
@endsection
