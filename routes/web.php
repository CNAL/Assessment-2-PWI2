<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama'  => 'Chrysels Nicha Aime Laoh',
        'kelas' => 'D4SM-48-01',
        'nim'   => '707082400010',
    ]);
});

Route::view('/contact', 'pages.contact');

// Satu controller dapat memiliki beberapa method
Route::get('/product', [ProductController::class, 'index']);
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);

use App\Http\Controllers\SapaController;

Route::get('/sapa', [SapaController::class, 'index']);

use App\Http\Controllers\MahasiswaController;

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

// Menyimpan produk setelah validasi input.
Route::post('/product', [ProductController::class, 'store']);

// Detail, edit, update, dan hapus produk (Modul 10).
Route::get('/product/{id}', [ProductController::class, 'show']);
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);
Route::put('/product/{id}', [ProductController::class, 'update']);
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

Route::resource('/category', \App\Http\Controllers\CategoryController::class);
