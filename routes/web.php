<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Posts;

Route::view('/', 'welcome');

Route::get('/posts', Posts::class)->name('posts.index');
Route::middleware('auth')->group(function () {
    // Posts Livewire handles its own auth checks; grouping ensures login redirect for the page if we choose later
});

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
