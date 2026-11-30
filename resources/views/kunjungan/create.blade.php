@extends('layouts.app')

@section('title', 'Catat Kunjungan - Sistem Informasi UKS')
@section('topbar_title', 'Catat Kunjungan UKS')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-heading">Catat Kunjungan Siswa ke UKS</h1>
        <p class="page-subtitle">Stok obat akan otomatis berkurang sesuai jumlah yang diberikan.</p>
    </div>
    <div class="action-group">
        <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
</div>

@if ($daftarSiswa->isEmpty() || $daftarObat->isEmpty())
    <div class="alert alert-error" role="alert">
        <div>
            <span class="alert-tag">Data pendukung belum lengkap:</span>
            <span>Pastikan minimal ada 1 data siswa dan 1 data obat sebelum mencatat kunjungan.</span>
        </div>
    </div>
@endif

<section class="form-box" aria-label="Form catat kunjungan">
    <form action="{{ route('kunjungan.store') }}" method="POST">
        @csrf
        @include('kunjungan._form', ['selectedSiswaId' => $selectedSiswaId ?? null])

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Kunjungan</button>
            <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection
