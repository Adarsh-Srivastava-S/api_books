<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ── Auth Routes ──────────────────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);

    // Protected auth routes
    Route::middleware('jwt.auth')->group(function () {
        Route::get('profile', [AuthController::class, 'profile']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

// ── Books Routes (all protected) ─────────────────────────────────────────
Route::middleware('jwt.auth')->prefix('books')->group(function () {
    Route::get('/',       [BookController::class, 'index']);
    Route::post('/',      [BookController::class, 'store']);
    Route::get('/{id}',   [BookController::class, 'show']);
    Route::put('/{id}',   [BookController::class, 'update']);
    Route::delete('/{id}',[BookController::class, 'destroy']);
});

// ── Fallback ─────────────────────────────────────────────────────────────
Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'Route not found',
    ], 404);
});
