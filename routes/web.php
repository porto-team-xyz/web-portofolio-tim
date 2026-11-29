<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KontakController;

// Menampilkan halaman kontak
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
// Menyimpan pesan kontak
Route::post('/kontak', [KontakController::class, 'store'])->name('kontak.store');


// route untuk halaman test
Route::get('/', function () {return view('test');});