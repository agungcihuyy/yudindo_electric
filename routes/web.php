<?php

use App\Http\Controllers\AdvisorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/company-profile', [HomeController::class, 'index'])->name('company.profile');

Route::view('/shop', 'catalog')->name('shop.index');
Route::redirect('/katalog', '/#produk')->name('catalog');
Route::redirect('/produk', '/#produk')->name('products');
Route::redirect('/about', '/#tentang')->name('about');
Route::redirect('/layanan', '/#nilai')->name('services');
Route::redirect('/kontak', '/#kontak')->name('contact');

Route::post('/advisor/ask', [AdvisorController::class, 'ask'])
    ->middleware('throttle:15,1')
    ->name('advisor.ask');

Route::post('/advisor/chat', [AdvisorController::class, 'chat'])
    ->middleware('throttle:15,1')
    ->name('advisor.chat');

Route::post('/inquiries', [InquiryController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('inquiries.store');
