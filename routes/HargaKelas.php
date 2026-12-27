<?php

use Illuminate\Support\Facades\Route;

Route::get('/harga-kelas', function () {
    return view('HargaKelas');
})->name('harga-kelas');
