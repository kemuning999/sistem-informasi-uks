<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::redirect('/dashboard', '/');

Route::get('/siswa/export/excel', [SiswaController::class, 'exportExcel'])->name('siswa.export.excel');
Route::get('/siswa/export/pdf', [SiswaController::class, 'exportPdf'])->name('siswa.export.pdf');
Route::resource('siswa', SiswaController::class);

Route::get('/obat/export/excel', [ObatController::class, 'exportExcel'])->name('obat.export.excel');
Route::get('/obat/export/pdf', [ObatController::class, 'exportPdf'])->name('obat.export.pdf');
Route::resource('obat', ObatController::class);

Route::get('/kunjungan/export/excel', [KunjunganController::class, 'exportExcel'])->name('kunjungan.export.excel');
Route::get('/kunjungan/export/pdf', [KunjunganController::class, 'exportPdf'])->name('kunjungan.export.pdf');
Route::resource('kunjungan', KunjunganController::class);
