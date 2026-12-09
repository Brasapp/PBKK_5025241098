<?php

use App\Http\Controllers\HelloController;
use Illuminate\Support\Facades\Route;

// Halaman bawaan Laravel: bukti instalasi berhasil
Route::get('/', function () {
    return view('welcome');
});

// Hello World: Route → Controller → Blade view
Route::get('/hello', [HelloController::class, 'index'])->name('hello');
Route::get('/hello/{name}', [HelloController::class, 'greet'])
    ->where('name', '[\pL \-]{1,50}')
    ->name('hello.name');

// Versi paling sederhana: rute langsung mengembalikan teks
Route::get('/hello-text', fn () => 'Hello, World!');
