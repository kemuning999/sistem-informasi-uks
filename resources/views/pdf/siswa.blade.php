@extends('pdf.layout')

@section('title', 'Laporan Data Siswa - Sistem Informasi UKS')
@section('report_title', 'Laporan Data Siswa UKS')
@section('total_rows', (string) $siswa->count())

@if (! empty($filters['search']) || ! empty($filters['kelas']))
    @section('report_filter')
        Filter:
        @if (! empty($filters['search'])) Pencarian "{{ $filters['search'] }}" @endif
        @if (! empty($filters['kelas'])) Kelas "{{ $filters['kelas'] }}" @endif
    @endsection
@endif

@section('content')
    @if ($siswa->isEmpty())
        <p class="empty-note">Tidak ada data siswa yang sesuai dengan kriteria laporan.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th style="width: 28px;">No</th>
                    <th style="width: 82px;">NIS</th>
                    <th>Nama Siswa</th>
                    <th style="width: 78px;">Kelas</th>
                    <th style="width: 72px;">Jenis Kelamin</th>
                    <th>Alamat</th>
                    <th style="width: 85px;">No. Telepon</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($siswa as $index => $item)
                    <tr>
                        <td class="num">{{ $index + 1 }}</td>
                        <td class="num">{{ $item->nis }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->kelas }}</td>
                        <td>{{ $item->jenis_kelamin }}</td>
                        <td>{{ $item->alamat }}</td>
                        <td class="num">{{ $item->no_telepon ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
