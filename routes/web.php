<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;

Route::get('/', function () {
    return view('welcome');
});

// ========== ROUTES API ARTICLES ==========
Route::get('/api/articles', [ArticleController::class, 'index']);
Route::post('/api/articles', [ArticleController::class, 'store']); 
Route::get('/api/articles/{article}', [ArticleController::class, 'show']);
Route::put('/api/articles/{article}', [ArticleController::class, 'update']);       // ← TAMBAH INI
Route::delete('/api/articles/{article}', [ArticleController::class, 'destroy']);  // ← TAMBAH INI
// ========== END API ROUTES ==========