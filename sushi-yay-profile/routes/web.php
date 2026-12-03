<?php

use App\Http\Controllers\CompanyProfileController;
use Illuminate\Support\Facades\Route;

// Pastikan rute utama '/' mengarah ke fungsi index di Controller kita
Route::get('/', [CompanyProfileController::class, 'index'])->name('home');
Route::get('/about', [CompanyProfileController::class, 'about'])->name('about');
Route::get('/catalog', [CompanyProfileController::class, 'catalog'])->name('catalog');
Route::get('/contact', [CompanyProfileController::class, 'contact'])->name('contact');
Route::get('/developer-profile', [CompanyProfileController::class, 'developer'])->name('developer');

