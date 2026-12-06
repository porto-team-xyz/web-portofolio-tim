<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KontakController;

// Menyimpan pesan kontak
Route::post('/kontak', [KontakController::class, 'store'])->name('kontak.store');


// route untuk halaman index
Route::view('/', 'home')->name('home');