<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', function () {
    try {
        $prodiList = DB::table('prodi')
            ->select('id', 'nama_prodi')
            ->orderBy('id')
            ->get();
    } catch (\Throwable $e) {
        $prodiList = collect();
    }

    return view('auth.login', [
        'prodiList' => $prodiList,
        'recaptchaSiteKey' => config('services.recaptcha.site_key'),
    ]);
})->name('login');

Route::view('/ukm', 'ukm.index')->name('ukm.index');

Route::get('/ukm/{id}', function (string $id) {
    return view('ukm.detail', ['ukmId' => $id]);
})->whereNumber('id')->name('ukm.detail');

Route::get('/ukm/{id}/daftar', function (string $id) {
    return view('ukm.daftar', ['ukmId' => $id]);
})->whereNumber('id')->name('ukm.daftar');

Route::view('/ukm-saya', 'ukm.saya')->name('ukm.saya');
