<?php

use App\Http\Controllers\PostCommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return "home page";
});

Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

Route::controller(PostController::class)->name('posts.')->group(function () {
    Route::get('/posts', 'index')->name('index');
    Route::get('/posts/create', 'create')->name('create');
    Route::post('/posts/store', 'store')->name('store');
    Route::get('/posts/{post}', 'show')->name('show');
});

Route::controller(UserController::class)->group(function () {
    Route::post('/users/store', 'store')->name('users.store');
});

Route::post('/comments/store', [PostCommentController::class, 'store'])->name('comments.store');

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->name('admin.dashboard');
