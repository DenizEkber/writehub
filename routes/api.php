<?php

use App\Http\Controllers\Api\LikeController;
use App\Http\Controllers\Api\BookmarkController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    // Like routes
    Route::post('/articles/{article}/like', [LikeController::class, 'toggle'])->name('api.articles.like');
    
    // Bookmark routes
    Route::post('/articles/{article}/bookmark', [BookmarkController::class, 'toggle'])->name('api.articles.bookmark');
});