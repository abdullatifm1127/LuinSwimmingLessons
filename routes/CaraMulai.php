<?php

use Illuminate\Support\Facades\Route;

Route::get('/cara-mulai', function () {
    return view('CaraMulai');
})->name('cara-mulai');
