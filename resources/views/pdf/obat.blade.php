@extends('pdf.layout')

@section('title', 'Laporan Data Obat - Sistem Informasi UKS')
@section('report_title', 'Laporan Persediaan Obat & Perlengkapan P3K')
@section('total_rows', (string) $obat->count())

@if (! empty($filters['search']) || ! empty($filters['kategori']) || ! empty($filters['stok_status']))
    @section('report_filter')
        Filter:
        @if (! empty($filters['search'])) Pencarian "{{ $filters['search'] }}" @endif
        @if (! empty($filters['kategori'])) Kategori "{{ $filters['kategori'] }}" @endif
        @if (! empty($filters['stok_status'])) Status "{{ $filters['stok_status'] }}" @endif
    @endsection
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
                    <th style="width: 75px;">Stok</th>
                    <th style="width: 72px;">Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($obat as $index => $item)
                    <tr>
                        <td class="num">{{ $index + 1 }}</td>
                        <td>{{ $item->nama_obat }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td class="num">{{ $item->stok }} {{ $item->satuan }}</td>
                        <td>
                            @if ($item->stok === 0)
                                Habis
                            @elseif ($item->isStokMenipis())
                                Menipis
                            @else
                                Aman
                            @endif
                        </td>
                        <td>{{ $item->keterangan ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
