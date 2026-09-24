<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\TunjanganController;
use App\Http\Controllers\PotonganController;

Route::get('/', function () {
    return redirect()->route('karyawan.index');
});

// Route Cetak Slip Gaji (Harus di atas Route::resource agar tidak terbentur)
Route::get('/karyawan/{id}/cetak-slip', [KaryawanController::class, 'cetakSlip'])->name('karyawan.cetak-slip');

Route::resource('jabatan', JabatanController::class);
Route::resource('karyawan', KaryawanController::class);
Route::resource('tunjangan', TunjanganController::class);
Route::resource('potongan', PotonganController::class);
Route::get('/', function () {
    return view('welcome');
});
