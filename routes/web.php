<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', fn() => redirect()->route('posts.index'));

// IMPORTANT: /posts/create must come BEFORE /posts/{post} to avoid conflict
Route::get('/posts/create',          [PostController::class, 'create'])->name('posts.create');
Route::post('/posts',                [PostController::class, 'store'])->name('posts.store');
Route::get('/posts',                 [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post}',          [PostController::class, 'show'])->name('posts.show');
Route::get('/posts/{post}/edit',     [PostController::class, 'edit'])->name('posts.edit');
Route::put('/posts/{post}',          [PostController::class, 'update'])->name('posts.update');
Route::delete('/posts/{post}',       [PostController::class, 'destroy'])->name('posts.destroy');
Route::post('/posts/{post}/restore', [PostController::class, 'restore'])->name('posts.restore');