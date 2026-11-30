@extends('layouts.app')

@section('title', 'Tambah Obat - Sistem Informasi UKS')
@section('topbar_title', 'Tambah Data Obat')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-heading">Tambah Data Obat &amp; P3K</h1>
        <p class="page-subtitle">Masukkan data persediaan obat atau perlengkapan P3K baru.</p>
    </div>
    <div class="action-group">
        <a href="{{ route('obat.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
</div>

<section class="form-box" aria-label="Form tambah obat">
    <form action="{{ route('obat.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('obat._form')

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Data Obat</button>
            <a href="{{ route('obat.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection
