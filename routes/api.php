<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CommentController;

// --- Endpoint Autentikasi Publik ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// --- Endpoint Berita Publik (Bisa diakses tanpa login) ---
Route::get('/posts', [PostController::class, 'index']); // Daftar Berita
Route::get('/posts/{post}', [PostController::class, 'show']); // Detail Berita


    // ... rute lainnya ..
// --- Endpoint yang Membutuhkan Autentikasi (Passport) ---
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/posts', [App\Http\Controllers\Api\PostController::class, 'index']);

     // Rute untuk MENGAMBIL SEMUA POST
    // Route::get('/posts', [App\Http\Controllers\Api\PostController::class, 'index']);
    
    // // Rute untuk MENGAMBIL DETAIL SATU POST (Ini yang menyebabkan 404 Anda)
    // Route::get('/posts/{post}', [App\Http\Controllers\Api\PostController::class, 'show']);

    // Endpoint untuk membuat Berita baru (Harus login)
    Route::post('/posts', [PostController::class, 'store']); // <-- Ditambahkan dari kode pertama

    // Endpoint Tambah Komentar (Harus login)
    Route::post('/posts/{post}/comments', [CommentController::class, 'store']);
});