@extends('layouts.app')

@section('title', 'Tambah Siswa - Sistem Informasi UKS')
@section('topbar_title', 'Tambah Data Siswa')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-heading">Tambah Data Siswa</h1>
        <p class="page-subtitle">Isi data identitas siswa untuk pencatatan layanan UKS.</p>
    </div>
    <div class="action-group">
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
</div>

<section class="form-box" aria-label="Form tambah siswa">
    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf
        @include('siswa._form')

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Data Siswa</button>
            <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection
