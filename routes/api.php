<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UkmController;
use Illuminate\Support\Facades\Route;

Route::get('/mahasiswa/lookup', [AuthController::class, 'lookup']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/ukm', [UkmController::class, 'index']);
Route::get('/mahasiswa/{id}/ukm', [UkmController::class, 'mahasiswaUkm']);
Route::post('/mahasiswa/ukm', [UkmController::class, 'store']);
Route::put('/mahasiswa/ukm/{id}', [UkmController::class, 'update']);
Route::delete('/mahasiswa/ukm/{id}', [UkmController::class, 'destroy']);