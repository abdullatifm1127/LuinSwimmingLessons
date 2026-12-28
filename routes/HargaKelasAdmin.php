<?php

use Illuminate\Support\Facades\Route;

Route::get('/admin/harga-kelas', function () {
    return view('HargaKelasAdmin');
})->name('admin.harga-kelas');
