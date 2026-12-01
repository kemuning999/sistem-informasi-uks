@extends('pdf.layout')

@section('title', 'Laporan Data Siswa - Sistem Informasi UKS')
@section('report_title', 'Laporan Data Siswa UKS')
@section('total_rows', (string) $siswa->count())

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
    if (! empty($filters['jenis_kelamin'])) {
        $filterParts[] = 'Jenis Kelamin "' . $filters['jenis_kelamin'] . '"';
    }
@endphp

@if (! empty($filterParts))
    @section('report_filter', implode(', ', $filterParts))
@endif

@section('content')
    @if ($siswa->isEmpty())
        <p class="empty-note">Tidak ada data siswa yang sesuai dengan kriteria laporan.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th style="width: 28px;">No</th>
                    <th>Nama Siswa</th>
                    <th style="width: 78px;">Kelas</th>
                    <th style="width: 82px;">Jurusan</th>
                    <th style="width: 78px;">Jenis Kelamin</th>
                    <th style="width: 95px;">No. HP</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($siswa as $index => $item)
                    <tr>
                        <td class="num">{{ $index + 1 }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->kelas }}</td>
                        <td>{{ $item->jurusan }}</td>
                        <td>{{ $item->jenis_kelamin }}</td>
                        <td class="num">{{ $item->no_hp ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
