<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UkmController;
use Illuminate\Support\Facades\Route;

// Referensi & Auth
Route::get('/prodi', [AuthController::class, 'prodi']);
Route::get('/mahasiswa/lookup', [AuthController::class, 'lookup']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Daftar & Detail UKM
Route::get('/ukm', [UkmController::class, 'index']);
<<<<<<< HEAD
Route::get('/ukm/{id}', [UkmController::class, 'show'])->whereNumber('id');

// Pendaftaran UKM
Route::post('/pendaftaran', [UkmController::class, 'storePendaftaran']);
Route::get('/pendaftaran/saya', [UkmController::class, 'myPendaftaran']);
Route::patch('/pendaftaran/{id}/batal', [UkmController::class, 'cancel'])->whereNumber('id');
Route::patch('/pendaftaran/{id}/keputusan', [UkmController::class, 'decide'])->whereNumber('id');
Route::get('/pendaftaran/{id}/surat', [UkmController::class, 'surat'])->whereNumber('id');

// Alias kompatibilitas rute awal backend
Route::get('/mahasiswa/{id}/ukm', [UkmController::class, 'mahasiswaUkm']);
Route::post('/mahasiswa/ukm', [UkmController::class, 'store']);
Route::put('/mahasiswa/ukm/{id}', [UkmController::class, 'update']);
Route::delete('/mahasiswa/ukm/{id}', [UkmController::class, 'destroy']);
=======
Route::get('/ukm/{id}', [UkmController::class, 'show']);

Route::post('/pendaftaran', [UkmController::class, 'store']);
Route::get('/pendaftaran/saya', [UkmController::class, 'myPendaftaran']);
Route::patch('/pendaftaran/{id}/batal', [UkmController::class, 'cancel']);
>>>>>>> 1efb3fe98441e4daecd6a91a1930b4bdb330175d
