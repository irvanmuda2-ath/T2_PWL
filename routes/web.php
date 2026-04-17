<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/produk', function () {
    return view('pages.layout.produk');
});

Route::get('/profil', function () {
    return view('pages.layout.profil');
});

Route::get('/tentang', function () {
    return view('pages.layout.tentang-kami');
});