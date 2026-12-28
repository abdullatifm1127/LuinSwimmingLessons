<?php

use Illuminate\Support\Facades\Route;

Route::get('/admin', function () {
    return view('HomePageAdmin');
})->name('admin.dashboard');
