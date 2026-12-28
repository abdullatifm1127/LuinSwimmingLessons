<?php

use Illuminate\Support\Facades\Route;

Route::get('/admin/pesan-kontak', function () {
    return view('PesanKontak');
})->name('admin.pesan-kontak');
