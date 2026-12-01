@extends('pdf.layout')

@section('title', 'Laporan Riwayat Kunjungan - Sistem Informasi UKS')
@section('report_title', 'Laporan Riwayat Kunjungan Siswa UKS')
@section('total_rows', (string) $kunjungan->count())

@php
    $filterParts = [];
    if (! empty($search)) {
        $filterParts[] = 'Pencarian "' . $search . '"';
    }
    if (! empty($filters['kelas'])) {
        $filterParts[] = 'Kelas "' . $filters['kelas'] . '"';
    }
    if (! empty($filters['jurusan'])) {
        $filterParts[] = 'Jurusan "' . $filters['jurusan'] . '"';
    }
    if (! empty($filters['tanggal_dari'])) {
        $filterParts[] = 'Dari ' . $filters['tanggal_dari'];
    }
    if (! empty($filters['tanggal_sampai'])) {
        $filterParts[] = 'Sampai ' . $filters['tanggal_sampai'];
    }
@endphp

@if (! empty($filterParts))
    @section('report_filter', implode(', ', $filterParts))
@endif

@section('content')
    @if ($kunjungan->isEmpty())
        <p class="empty-note">Tidak ada riwayat kunjungan yang sesuai dengan kriteria laporan.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th style="width: 26px;">No</th>
                    <th style="width: 72px;">Tanggal</th>
                    <th style="width: 130px;">Nama Siswa</th>
                    <th style="width: 95px;">Kelas / Jurusan</th>
                    <th>Keluhan</th>
                    <th style="width: 125px;">Obat &amp; Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kunjungan as $index => $item)
                    <tr>
                        <td class="num">{{ $index + 1 }}</td>
                        <td class="num">{{ $item->tanggal_kunjungan?->format('d/m/Y') ?? '-' }}</td>
                        <td>{{ $item->siswa?->nama ?? '-' }}</td>
                        <td>{{ $item->siswa ? $item->siswa->kelas . ' - ' . $item->siswa->jurusan : '-' }}</td>
                        <td>{{ $item->keluhan }}</td>
                        <td>
                            {{ $item->obat?->nama_obat ?? '-' }}
                            ({{ $item->jumlah_obat }} {{ $item->obat?->satuan ?? '' }})
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
