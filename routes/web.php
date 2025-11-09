<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Public routes
Route::get('/login', function () {
    return Inertia::render('Auth/Login');
})->name('login')->middleware('guest');

Route::get('/register', function () {
    return Inertia::render('Auth/Register');
})->name('register')->middleware('guest');

// Protected routes
Route::get('/', function () {
    return Inertia::render('Feed');
})->name('feed')->middleware('auth.custom');

Route::get('/profile', function () {
    return Inertia::render('Profile');
})->name('profile')->middleware('auth.custom');

Route::get('/profile/{username}', function (string $username) {
    return Inertia::render('Profile', ['username' => $username]);
})->name('profile.user')->middleware('auth.custom');

Route::get('/posts/create', function () {
    return Inertia::render('CreatePost');
})->name('posts.create')->middleware('auth.custom');

Route::get('/search', function () {
    return Inertia::render('Search');
})->name('search')->middleware('auth.custom');
