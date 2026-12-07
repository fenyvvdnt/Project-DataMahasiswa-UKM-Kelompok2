<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UkmController;
use Illuminate\Support\Facades\Route;

Route::get('/mahasiswa/lookup', [AuthController::class, 'lookup']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/ukm', [UkmController::class, 'index']);
Route::get('/ukm/{id}', [UkmController::class, 'show']);

Route::post('/pendaftaran', [UkmController::class, 'store']);
Route::get('/pendaftaran/saya', [UkmController::class, 'myPendaftaran']);
Route::patch('/pendaftaran/{id}/batal', [UkmController::class, 'cancel']);