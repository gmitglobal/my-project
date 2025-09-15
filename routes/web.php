<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ClientController;

// Client site route (পাবলিক ব্লগ)
Route::get('/', [ClientController::class, 'index'])->name('client.posts.index');

// Admin site route (CRUD system)
Route::prefix('admin')->group(function () {
    Route::resource('posts', PostController::class);
});
