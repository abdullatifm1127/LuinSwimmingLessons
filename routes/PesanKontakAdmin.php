<?php

use Illuminate\Support\Facades\Route;

Route::get('/admin/pesan-kontak', function () {
    return view('PesanKontakAdmin');
})->name('admin.pesan-kontak');
