<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('posts.index');
});

// Route pour la liste des articles
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

// Route pour un article spécifique avec validation implicite
Route::get('/posts/{slug}', [PostController::class, 'show'])
    ->where('slug', '[a-z0-9\-]+')
    ->name('posts.show');
