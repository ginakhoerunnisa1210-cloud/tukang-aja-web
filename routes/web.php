<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/tentang-kami', 'tentang-kami')->name('tentang-kami');
Route::view('/layanan', 'layanan')->name('layanan');
Route::view('/portofolio', 'portofolio')->name('portofolio');
Route::view('/kontak', 'kontak')->name('kontak');
