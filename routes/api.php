<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you may register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Build your API here.
|
*/

// Public API resource routes for articles (index, store, show, update, destroy)
Route::apiResource('articles', ArticleController::class);

// Optional: protect the API with authentication (Sanctum / other guard)
// Uncomment and adjust middleware if your app uses Sanctum or another guard.
// Route::middleware('auth:sanctum')->group(function () {
//     Route::apiResource('articles', ArticleController::class);
// });

// Optional: versioned API example
// Route::prefix('v1')->name('api.v1.')->group(function () {
//     Route::apiResource('articles', ArticleController::class);
// });
