<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\TransaksiController;

Route::get('/', function () {
    return redirect()->route('mahasiswa.index');
});

Route::resource('mahasiswa', MahasiswaController::class);

Route::resource('prodi', ProdiController::class)->except('show');
Route::resource('dosen', DosenController::class)->except('show');
Route::resource('matakuliah', MatakuliahController::class)->except('show');
Route::resource('transaksi', TransaksiController::class)->except('show');
