<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookController;

// Test route
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'API Laravel 12 is working!',
        'version' => app()->version(),
        'timestamp' => now()->toDateTimeString()
    ]);
});

// Protected route example
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Book API Routes - Tanpa trailing slash
Route::get('/books', [BookController::class, 'index']);
Route::get('/books/search', [BookController::class, 'search']);
Route::post('/books', [BookController::class, 'store']);
Route::get('/books/{id}', [BookController::class, 'show'])->where('id', '[0-9]+');
Route::put('/books/{id}', [BookController::class, 'update'])->where('id', '[0-9]+');
Route::delete('/books/{id}', [BookController::class, 'destroy'])->where('id', '[0-9]+');