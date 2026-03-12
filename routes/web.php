<?php

use App\Http\Controllers\AdminAuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PenulisDashboardController;
use App\Http\Controllers\PenulisAuthController;
use App\Http\Controllers\PenulisArtikelController;
use App\Http\Controllers\Beranda;
use App\Http\Controllers\CRUDPenulis;
use App\Http\Controllers\Halaman;
use App\Http\Controllers\PenulisCategoryController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\NotificationController;

// Public routes
Route::get('/', [Beranda::class, 'index']);
Route::post('/notifications/mark-read', [NotificationController::class, 'markAsRead'])
    ->name('notifications.markAsRead');
Route::get('/search', [Beranda::class, 'search'])->name('search');
Route::get('/show/{slug}', [Beranda::class, 'show'])->name('artikel.show');
Route::prefix('halaman')->group(function () {
    Route::get('/konsultasi', [Halaman::class, 'index'])->name('konsultasi.index');
    Route::get('/team', [Halaman::class, 'team'])->name('konsultasi.team');
    Route::get('/visimisi', [Halaman::class, 'visimisi'])->name('konsultasi.visimisi');
    Route::get('/litigasi', [Halaman::class, 'litigasi'])->name('konsultasi.litigasi');
    Route::get('/nonlitigasi', [Halaman::class, 'nonlitigasi'])->name('konsultasi.nonlitigasi');
    Route::get('/edukasi', [Halaman::class, 'edukasi'])->name('konsultasi.edukasi');
    Route::get('/berita', [Halaman::class, 'berita'])->name('konsultasi.berita');
    Route::get('/show', [Halaman::class, 'show'])->name('konsultasi.show');
    Route::get('/{slug}', [Halaman::class, 'kategori'])->name('halaman.kategori');
});

// Penulis auth routes (unauthenticated only)
Route::prefix('penulis')->name('penulis.')->group(function () {
    Route::middleware(['guest:penulis'])->group(function () {
        Route::get('/login', [PenulisAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [PenulisAuthController::class, 'login'])->name('login.submit');
    });

    // Logout harus dalam middleware auth
    Route::middleware(['auth:penulis'])->post('/logout', [PenulisAuthController::class, 'logout'])->name('logout');
});

// Admin routes - semua dalam middleware auth:web
Route::prefix('admin')->name('admin.')->middleware(['auth:web', 'verified'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // logout admin
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    Route::get('/editprofile', [AdminDashboardController::class, 'editprofile'])->name('editprofile');
    Route::put('/updateprofile/{id}', [AdminDashboardController::class, 'updateprofile'])->name('updateprofile');

    // Penulis Routes
    Route::prefix('authors')->group(function () {
        Route::get('/', [CRUDPenulis::class, 'index'])->name('penulis.index');
        Route::get('/create', [CRUDPenulis::class, 'create'])->name('penulis.create');
        Route::post('/store', [CRUDPenulis::class, 'store'])->name('penulis.store');
        Route::get('/edit/{slug}', [CRUDPenulis::class, 'edit'])->name('penulis.edit');
        Route::get('/resetpassword/{slug}', [CRUDPenulis::class, 'resetpassword'])->name('penulis.resetpassword');
        Route::put('/update/{slug}', [CRUDPenulis::class, 'update'])->name('penulis.update');
        Route::delete('/delete/{slug}', [CRUDPenulis::class, 'destroy'])->name('penulis.delete');
        Route::get('/detail/{slug}', [CRUDPenulis::class, 'detail'])->name('penulis.detail');
    });

    // pengajuan Routes
    Route::prefix('pengajuan')->group(function () {
        Route::get('/', [ArticleController::class, 'pengajuan'])->name('pengajuan.index');
        Route::get('/detail/{slug}', [ArticleController::class, 'show'])->name('pengajuan.detail');
        Route::put('/review/{article}', [ArticleController::class, 'review'])->name('pengajuan.review');
        Route::delete('/delete/{id}', [ArticleController::class, 'deleteComment'])->name('pengajuan.delete');
    });

    // Artikel Routes
    Route::prefix('artikel')->group(function () {
        Route::get('/', [ArtikelController::class, 'index'])->name('artikel.index');
        Route::get('/detail/{slug}', [ArtikelController::class, 'show'])->name('artikel.detail');
    });

    // Category Routes
    Route::prefix('kategori')->group(function () {
        Route::get('/', [ArtikelController::class, 'category'])->name('category.index');
    });

    Route::prefix('materi')->group(function () {
        Route::get('/', [MateriController::class, 'materiadmin'])->name('materi.materiadmin');
    });
});

// Penulis authenticated routes
Route::prefix('penulis')->name('penulis.')->middleware(['auth:penulis', 'verified'])->group(function () {
    Route::get('/dashboard', [PenulisDashboardController::class, 'index'])->name('dashboard');

    Route::get('/editprofile', [PenulisDashboardController::class, 'editProfile'])->name('editProfile');
    Route::put('/updateProfile/{id}', [PenulisDashboardController::class, 'updateProfile'])->name('updateProfile');


    // Route Untuk Materi
    Route::prefix('materi')->group(function () {
        Route::get('/', [MateriController::class, 'index'])->name('materi.index');
        Route::get('/create', [MateriController::class, 'create'])->name('materi.create');
        Route::post('/store', [MateriController::class, 'store'])->name('materi.store');
        Route::get('/edit/{slug}', [MateriController::class, 'edit'])->name('materi.edit');
        Route::put('/update/{slug}', [MateriController::class, 'update'])->name('materi.update');
        Route::get('/detail/{slug}', [MateriController::class, 'show'])->name('materi.detail');
        Route::delete('/delete/{slug}', [MateriController::class, 'destroy'])->name('materi.delete');
    });

    // Artikel untuk penulis
    Route::prefix('articles')->group(function () {
        Route::get('/', [PenulisArtikelController::class, 'index'])->name('articles.index');
        Route::get('/create', [PenulisArtikelController::class, 'create'])->name('articles.create');
        Route::post('/store', [PenulisArtikelController::class, 'store'])->name('articles.store');
        Route::get('/edit/{slug}', [PenulisArtikelController::class, 'edit'])->name('articles.edit');
        Route::put('/update/{slug}', [PenulisArtikelController::class, 'update'])->name('articles.update');
        Route::get('/detail/{slug}', [PenulisArtikelController::class, 'detail'])->name('articles.detail');
        Route::delete('/delete/{slug}', [PenulisArtikelController::class, 'destroy'])->name('articles.delete');
    });

    // Category untuk penulis
    Route::prefix('category')->group(function () {
        Route::get('/', [PenulisCategoryController::class, 'index'])->name('category.index');
        Route::get('/create', [PenulisCategoryController::class, 'create'])->name('category.create');
        Route::post('/store', [PenulisCategoryController::class, 'store'])->name('category.store');
        Route::get('/edit/{slug}', [PenulisCategoryController::class, 'edit'])->name('category.edit');
        Route::post('/update/{slug}', [PenulisCategoryController::class, 'update'])->name('category.update');
        Route::delete('/delete/{slug}', [PenulisCategoryController::class, 'destroy'])->name('category.delete');
    });
});
