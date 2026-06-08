<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\LaporanController;


Route::get('/', fn() => redirect()->route('mahasiswa.index'));

Route::resource('mahasiswa', MahasiswaController::class);
Route::resource('dosen', DosenController::class);
Route::resource('prodi', ProdiController::class);
Route::get('/laporan',[LaporanController::class,'index'])
    ->name('laporan');
