<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::view('/login', 'auth.login')->name('login');
Route::view('/ukm', 'ukm.index')->name('ukm.index');
Route::get('/ukm/{id}', function (string $id) {
    return view('ukm.detail', ['ukmId' => $id]);
})->whereNumber('id')->name('ukm.detail');

Route::get('/ukm/{id}/daftar', function (string $id) {
    return view('ukm.daftar', ['ukmId' => $id]);
})->whereNumber('id')->name('ukm.daftar');

Route::view('/ukm-saya', 'ukm.saya')->name('ukm.saya');
