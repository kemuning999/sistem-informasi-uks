@extends('layouts.app')

@section('title', 'Edit Kunjungan - Sistem Informasi UKS')
@section('topbar_title', 'Edit Kunjungan UKS')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-heading">Edit Data Kunjungan</h1>
        <p class="page-subtitle">Perbarui catatan kunjungan {{ $kunjungan->siswa?->nama ?? '' }}.</p>
    </div>
    <div class="action-group">
        <a href="{{ route('kunjungan.show', $kunjungan) }}" class="btn btn-secondary">Lihat Detail</a>
        <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
</div>

<section class="form-box" aria-label="Form edit kunjungan">
    <form action="{{ route('kunjungan.update', $kunjungan) }}" method="POST">
        @csrf
        @method('PUT')
        @include('kunjungan._form', ['kunjungan' => $kunjungan])

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('kunjungan.show', $kunjungan) }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection
