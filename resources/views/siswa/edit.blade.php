@extends('layouts.app')

@section('title', 'Edit Siswa - Sistem Informasi UKS')
@section('topbar_title', 'Edit Data Siswa')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-heading">Edit Data Siswa</h1>
        <p class="page-subtitle">Perbarui informasi untuk {{ $siswa->nama }}.</p>
    </div>
    <div class="action-group">
        <a href="{{ route('siswa.show', $siswa) }}" class="btn btn-secondary">Lihat Detail</a>
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
</div>

<section class="form-box" aria-label="Form edit siswa">
    <form action="{{ route('siswa.update', $siswa) }}" method="POST">
        @csrf
        @method('PUT')
        @include('siswa._form', ['siswa' => $siswa])

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('siswa.show', $siswa) }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection
