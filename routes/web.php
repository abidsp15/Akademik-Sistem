<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SiswaController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\UjianController;
use App\Http\Controllers\PesertaController;

Route::get('/', function () {
    return redirect('/siswa');
});

Route::get('laporan/ujian-tanggal', [UjianController::class, 'laporanTanggal'])->name('laporan.ujian_tanggal');
Route::get('laporan/jumlah-peserta', [UjianController::class, 'laporanPeserta'])->name('laporan.jumlah_peserta');
Route::get('laporan/lulus', [UjianController::class, 'laporanLulus'])->name('laporan.lulus');
Route::get('laporan/tidak-lulus', [UjianController::class, 'laporanTidakLulus'])->name('laporan.tidak_lulus');

Route::resource('siswa', SiswaController::class);

Route::resource('matpel', MataPelajaranController::class);

Route::resource('ujian', UjianController::class);

Route::resource('peserta', PesertaController::class);