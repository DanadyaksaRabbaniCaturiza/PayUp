<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\KaryawanController;

Route::get('/', [AuthController::class, 'showLogin']);
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'processLogin']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/admin', [AuthController::class, 'dashboard']);

Route::get('/karyawan', [KaryawanController::class, 'showKaryawan']);
Route::post('/registerAkunBaru', [KaryawanController::class, 'makeAccount']);

Route::get('/jabatan', [JabatanController::class, 'index']);
Route::get('/jabatan/create', [JabatanController::class, 'create']);
Route::post('/jabatan', [JabatanController::class, 'store']);
