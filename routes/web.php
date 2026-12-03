<?php

use App\Http\Controllers\AdminContentController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyProfileController;
use Illuminate\Support\Facades\Route;

// 1. Route Halaman Pengunjung (Frontend)
Route::get('/', [CompanyProfileController::class, 'index'])->name('home');
Route::get('/about', [CompanyProfileController::class, 'about'])->name('about');
Route::get('/catalog', [CompanyProfileController::class, 'catalog'])->name('catalog');
Route::get('/contact', [CompanyProfileController::class, 'contact'])->name('contact');
Route::get('/developer-profile', [CompanyProfileController::class, 'developer'])->name('developer');

// 2. Route Login, Register, & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']);

// 3. Route Halaman Admin (Dilindungi Middleware CekAdmin)
Route::middleware(['cek.admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminProductController::class, 'dashboard'])->name('dashboard');

    // CRUD Menu Sushi (Product) + Export PDF
    Route::get('/products/export-pdf', [AdminProductController::class, 'exportPdf'])->name('products.pdf');
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('products.destroy');

    // CRUD Data Users
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    // CRUD Artikel / Berita
    Route::get('/articles', [AdminContentController::class, 'articlesIndex'])->name('articles.index');
    Route::post('/articles', [AdminContentController::class, 'articlesStore'])->name('articles.store');
    Route::put('/articles/{id}', [AdminContentController::class, 'articlesUpdate'])->name('articles.update');
    Route::delete('/articles/{id}', [AdminContentController::class, 'articlesDestroy'])->name('articles.destroy');

    // CRUD Profil Perusahaan
    Route::get('/profiles', [AdminContentController::class, 'profilesIndex'])->name('profiles.index');
    Route::post('/profiles', [AdminContentController::class, 'profilesStore'])->name('profiles.store');
    Route::put('/profiles/{id}', [AdminContentController::class, 'profilesUpdate'])->name('profiles.update');
    Route::delete('/profiles/{id}', [AdminContentController::class, 'profilesDestroy'])->name('profiles.destroy');

    // CRUD Galeri
    Route::get('/galleries', [AdminContentController::class, 'galleriesIndex'])->name('galleries.index');
    Route::post('/galleries', [AdminContentController::class, 'galleriesStore'])->name('galleries.store');
    Route::put('/galleries/{id}', [AdminContentController::class, 'galleriesUpdate'])->name('galleries.update');
    Route::delete('/galleries/{id}', [AdminContentController::class, 'galleriesDestroy'])->name('galleries.destroy');
});
