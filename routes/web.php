<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AntrianController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dokter', function () {
    return view('pages.dokter');
});

Route::get('/layanan', function () {
    return view('pages.layanan');
});

Route::get('/kontak', function () {
    return view('pages.kontak');
});

Route::resource('antrian', AntrianController::class);