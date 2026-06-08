<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\OrderController;

Route::get('/test', function () {
    return response()->json(['message' => 'API Laravel berjalan']);
});

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/categories',    [CategoryController::class, 'index']);
Route::get('/books',         [BookController::class, 'index']);
Route::get('/books/{id}',    [BookController::class, 'show']);
Route::get('/search-books',  [BookController::class, 'search']);

/*
|--------------------------------------------------------------------------
| Protected (auth:sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', fn(Request $request) => response()->json($request->user()));
    Route::post('/logout', [AuthController::class, 'logout']);

    // Favorites
    Route::get('/favorites',              [FavoriteController::class, 'index']);
    Route::post('/favorites/toggle',      [FavoriteController::class, 'toggle']);   
    Route::delete('/favorites/{bookId}',  [FavoriteController::class, 'destroy']);  
    // Orders
    Route::get('/orders',  [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
});