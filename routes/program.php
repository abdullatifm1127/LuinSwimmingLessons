<?php

use Illuminate\Support\Facades\Route;

Route::get('/program', function () {
    return view('program');
})->name('program');
