<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

// Halaman Utama
Route::get('/', [PublicController::class, 'home'])->name('home');

// Halaman Tenaga Pendidik
Route::get('/tenaga-pendidik', [PublicController::class, 'teachers'])->name('teachers');

// Halaman Galeri
Route::get('/galeri', [PublicController::class, 'gallery'])->name('gallery');

// Halaman Kontak Kami
Route::get('/kontak-kami', [PublicController::class, 'contact'])->name('contact');
Route::post('/kontak-kami', [PublicController::class, 'contactSubmit'])->name('contact.submit');

// Halaman Berita
Route::get('/berita/{slug}', [PublicController::class, 'postDetail'])->name('post.detail');

// Halaman Statis (Profil, PPDB, Informasi, dll)
// HARUS DIPALING BAWAH
Route::get('/{slug}', [PublicController::class, 'page'])->name('page');