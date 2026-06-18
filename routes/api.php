<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\OrderController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/test', fn() => response()->json(['message' => 'API Laravel berjalan']));

/*
|--------------------------------------------------------------------------
| AUTH (Public)
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| BOOKS & CATEGORIES (Public)
|--------------------------------------------------------------------------
*/
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/books',      [BookController::class, 'index']);
Route::get('/books/{id}', [BookController::class, 'show']);

/*
|--------------------------------------------------------------------------
| PROTECTED (Butuh Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // ── USER ──────────────────────────────────────────────────────────────
    Route::get('/user',    fn(Request $r) => response()->json($r->user()));
    Route::post('/logout', [AuthController::class, 'logout']);

    // ── FAVORITES ─────────────────────────────────────────────────────────
    Route::get('/favorites',                [FavoriteController::class, 'index']);
    Route::post('/favorites/toggle',        [FavoriteController::class, 'toggle']);
    Route::get('/favorites/check/{bookId}', [FavoriteController::class, 'check']);
    Route::delete('/favorites/{bookId}',    [FavoriteController::class, 'destroy']);

    // ── ORDERS ────────────────────────────────────────────────────────────
    Route::get('/orders',              [OrderController::class, 'index']);
    Route::post('/orders',             [OrderController::class, 'store']);
    Route::get('/orders/{id}',         [OrderController::class, 'show']);
    Route::put('/orders/{id}/cancel',  [OrderController::class, 'cancel']); // ← tambah
});