@extends('pdf.layout')

@section('title', 'Laporan Data Obat - Sistem Informasi UKS')
@section('report_title', 'Laporan Persediaan Obat & Perlengkapan P3K')
@section('total_rows', (string) $obat->count())

@php
    $filterParts = [];
    if (! empty($search)) {
        $filterParts[] = 'Pencarian "' . $search . '"';
    }
    if (! empty($filters['kategori'])) {
        $filterParts[] = 'Kategori "' . $filters['kategori'] . '"';
    }
    if (! empty($filters['stok_status'])) {
        $filterParts[] = 'Stok "' . $filters['stok_status'] . '"';
    }
    if (! empty($filters['kadaluarsa_status'])) {
        $filterParts[] = 'Kedaluwarsa "' . $filters['kadaluarsa_status'] . '"';
    }
@endphp

@if (! empty($filterParts))
    @section('report_filter', implode(', ', $filterParts))
@endif

@section('content')
    @if ($obat->isEmpty())
        <p class="empty-note">Tidak ada data obat atau perlengkapan P3K yang sesuai dengan kriteria laporan.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th style="width: 28px;">No</th>
                    <th>Nama Obat / P3K</th>
                    <th style="width: 110px;">Kategori</th>
                    <th style="width: 85px;">Jumlah Stok</th>
                    <th style="width: 85px;">Tgl. Kedaluwarsa</th>
                    <th style="width: 95px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($obat as $index => $item)
                    <tr>
                        <td class="num">{{ $index + 1 }}</td>
                        <td>{{ $item->nama_obat }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td class="num">{{ $item->jumlah_stok }} {{ $item->satuan }}</td>
                        <td class="num">{{ $item->tanggal_kadaluarsa?->format('d/m/Y') ?? '-' }}</td>
                        <td>
                            {{ $item->jumlah_stok === 0 ? 'Habis' : ($item->isStokMenipis() ? 'Menipis' : 'Aman') }}
                            /
                            {{ $item->isKadaluarsa() ? 'Kedaluwarsa' : ($item->isHampirKadaluarsa() ? 'Segera ED' : 'Berlaku') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
