<?php

use Illuminate\Support\Facades\Route;

// 1. Halaman utama sekarang adalah LOGIN
Route::get('/', function () {
    return view('login');
});

// 2. Halaman PORTOFOLIO dipindah ke alamat /portofolio
Route::get('/portofolio', function () {
    return view('welcome');
});