<?php

use App\Http\Controllers\BookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/authors/{author}/books', [BookController::class, 'authorBooks']);
Route::post('/authors/{author}/books', [BookController::class, 'storeForAuthor']);
Route::get('/books/{book}/author', [BookController::class, 'bookAuthor']);
Route::put('/books/{book}/author', [BookController::class, 'updateAuthor']);
Route::delete('/books/{book}/author', [BookController::class, 'removeAuthor']);