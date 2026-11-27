<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/company-profile', function () {
    return view('welcome');
})->name('company.profile');

Route::get('/katalog', function () {
    return view('catalog');
})->name('catalog');

Route::get('/produk', function () {
    return view('catalog');
})->name('products');

Route::get('/about', function () {
    return redirect('/#about');
})->name('about');

Route::get('/layanan', function () {
    return redirect('/#layanan');
})->name('services');

Route::get('/kontak', function () {
    return redirect('/#kontak');
})->name('contact');
