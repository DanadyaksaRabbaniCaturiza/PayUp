<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\PenggajianController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'processLogin']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/admin', [AuthController::class, 'dashboard']);
Route::get('/karyawan', [KaryawanController::class, 'showKaryawan']);

Route::post('/registerAkunBaru', [KaryawanController::class, 'makeAccount']);
Route::get('/profile/{id}', [KaryawanController::class, 'showProfile'])->name('karyawan.showProfile');
Route::delete('/profile/{id}', [KaryawanController::class, 'deleteKaryawan'])->name('karyawan.delete');
Route::put('/profile/{id}', [KaryawanController::class, 'updateKaryawan'])->name('karyawan.update');

Route::get('/jabatan', [JabatanController::class, 'index']);
Route::get('/jabatan/create', [JabatanController::class, 'create']);
Route::post('/jabatan', [JabatanController::class, 'store']);

Route::get('/penggajian', [PenggajianController::class, 'showPenggajian']);
Route::patch('/penggajian/{id}', [PenggajianController::class, 'changeStatus'])->name('status.change');