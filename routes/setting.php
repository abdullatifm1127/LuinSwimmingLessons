<?php

use Illuminate\Support\Facades\Route;

Route::get('/admin/pengaturan', function () {
    return view('setting');
})->name('admin.pengaturan');
