<?php

use Illuminate\Support\Facades\Route;

Route::get('/admin/pengaturan', function () {
    return view('Pengaturan');
})->name('admin.pengaturan');
