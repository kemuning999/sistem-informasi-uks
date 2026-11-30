@extends('pdf.layout')

@section('title', 'Laporan Riwayat Kunjungan - Sistem Informasi UKS')
@section('report_title', 'Laporan Riwayat Kunjungan Siswa UKS')
@section('total_rows', (string) $kunjungan->count())

@php
    $filterParts = [];
    if (! empty($filters['search'])) {
        $filterParts[] = 'Pencarian "' . $filters['search'] . '"';
    }
    if (! empty($filters['kelas'])) {
        $filterParts[] = 'Kelas "' . $filters['kelas'] . '"';
    }
    if (! empty($filters['tanggal_dari'])) {
        $filterParts[] = 'Dari ' . $filters['tanggal_dari'];
    }
    if (! empty($filters['tanggal_sampai'])) {
        $filterParts[] = 'Sampai ' . $filters['tanggal_sampai'];
    }
@endphp

@if (! empty($filterParts))
    @section('report_filter', 'Filter: ' . implode(', ', $filterParts))
@endif

@section('content')
    @if ($kunjungan->isEmpty())
        <p class="empty-note">Tidak ada riwayat kunjungan yang sesuai dengan kriteria laporan.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th style="width: 26px;">No</th>
                    <th style="width: 68px;">Tanggal</th>
                    <th style="width: 74px;">NIS</th>
                    <th style="width: 115px;">Nama Siswa</th>
                    <th style="width: 68px;">Kelas</th>
                    <th>Keluhan</th>
                    <th>Tindakan</th>
                    <th style="width: 110px;">Obat &amp; Jumlah</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kunjungan as $index => $item)
                    <tr>
                        <td class="num">{{ $index + 1 }}</td>
                        <td class="num">{{ $item->tanggal_kunjungan?->format('d/m/Y') ?? '-' }}</td>
                        <td class="num">{{ $item->siswa?->nis ?? '-' }}</td>
                        <td>{{ $item->siswa?->nama ?? '-' }}</td>
                        <td>{{ $item->siswa?->kelas ?? '-' }}</td>
                        <td>{{ $item->keluhan }}</td>
                        <td>{{ $item->tindakan }}</td>
                        <td>
                            {{ $item->obat?->nama_obat ?? '-' }}
                            ({{ $item->jumlah_obat }} {{ $item->obat?->satuan ?? '' }})
                        </td>
                        <td>{{ $item->keterangan ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
