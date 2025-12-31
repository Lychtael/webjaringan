<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController; // Jika nanti ada fitur komen
use Illuminate\Support\Facades\Route;

// 1. Publik: Siapa pun bisa liat daftar catatan di halaman depan
Route::get('/', [PostController::class, 'index'])->name('posts.index');

// 2. Wajib Login: Untuk liat Detail, Komen, dan Admin Panel
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Lihat Detail Post
    Route::get('/notes/{slug}', [PostController::class, 'show'])->name('post.show');

    // Dashboard Admin Panel
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Route untuk Admin Kelola Postingan (CRUD)
    Route::resource('admin/posts', PostController::class)->except(['index', 'show']);
});

require __DIR__.'/auth.php';