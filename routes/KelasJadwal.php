<?php

use Illuminate\Support\Facades\Route;

Route::get('/admin/kelas-jadwal', function () {
    return view('KelasJadwal');
})->name('admin.kelas-jadwal');
