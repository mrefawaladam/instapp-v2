<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

// Auth API routes - using web middleware to enable session
Route::prefix('auth')->middleware('web')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('api.auth.register');
    Route::post('/login', [AuthController::class, 'login'])->name('api.auth.login');
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.auth.logout')->middleware('auth');
    Route::get('/me', [AuthController::class, 'me'])->name('api.auth.me')->middleware('auth');
});

Route::prefix('profile')->middleware('web')->group(function () {
    Route::post('/', [ProfileController::class, 'update'])->name('api.profile.update')->middleware('auth');
    Route::get('/{username}', [ProfileController::class, 'show'])->name('api.profile.show');
    Route::post('/{userId}/follow', [ProfileController::class, 'follow'])->name('api.profile.follow')->middleware('auth');
    Route::delete('/{userId}/follow', [ProfileController::class, 'unfollow'])->name('api.profile.unfollow')->middleware('auth');
});

// Posts API routes - using web middleware to enable session
Route::prefix('posts')->middleware('web')->group(function () {
    Route::get('/feed', [PostController::class, 'feed'])->name('api.posts.feed')->middleware('auth');
    Route::get('/user/{userId}', [PostController::class, 'getByUserId'])->name('api.posts.user');
    Route::get('/{id}', [PostController::class, 'show'])->name('api.posts.show');
    Route::post('/', [PostController::class, 'store'])->name('api.posts.store')->middleware('auth');
    Route::post('/{id}', [PostController::class, 'update'])->name('api.posts.update')->middleware('auth');
    Route::delete('/{id}', [PostController::class, 'destroy'])->name('api.posts.destroy')->middleware('auth');
});

// Likes API routes - using web middleware to enable session
Route::prefix('likes')->middleware('web')->group(function () {
    Route::post('/posts/{postId}', [LikeController::class, 'toggle'])->name('api.likes.toggle')->middleware('auth');
    Route::get('/posts/{postId}', [LikeController::class, 'count'])->name('api.likes.count');
});

// Comments API routes - using web middleware to enable session
Route::prefix('comments')->middleware('web')->group(function () {
    Route::get('/posts/{postId}', [CommentController::class, 'getByPostId'])->name('api.comments.post');
    Route::post('/posts/{postId}', [CommentController::class, 'store'])->name('api.comments.store')->middleware('auth');
    Route::post('/{id}', [CommentController::class, 'update'])->name('api.comments.update')->middleware('auth');
    Route::delete('/{id}', [CommentController::class, 'destroy'])->name('api.comments.destroy')->middleware('auth');
});

// Search API routes - using web middleware to enable session
Route::prefix('search')->middleware('web')->group(function () {
    Route::get('/', [SearchController::class, 'search'])->name('api.search');
});

