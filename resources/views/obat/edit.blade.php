@extends('layouts.app')

@section('title', 'Edit Obat - Sistem Informasi UKS')
@section('topbar_title', 'Edit Data Obat')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-heading">Edit Data Obat</h1>
        <p class="page-subtitle">Perbarui jumlah stok, tanggal kedaluwarsa, atau foto untuk {{ $obat->nama_obat }}.</p>
    </div>
    <div class="action-group">
        <a href="{{ route('obat.show', $obat) }}" class="btn btn-secondary">Lihat Detail</a>
        <a href="{{ route('obat.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
</div>

<section class="form-box" aria-label="Form edit obat">
    <form action="{{ route('obat.update', $obat) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('obat._form', ['obat' => $obat])

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('obat.show', $obat) }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection
