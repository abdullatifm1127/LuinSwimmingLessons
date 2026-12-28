<?php

use Illuminate\Support\Facades\Route;

Route::get('/admin/pendaftaran', function () {
    return view('pendaftaran');
})->name('admin.pendaftaran');
