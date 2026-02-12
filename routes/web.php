<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookController::class, 'index'])->name('books.index');
Route::get('/create', [BookController::class, 'create'])->name('books.create')->middleware('auth');
Route::post('/store', [BookController::class, 'store'])->name('books.store')->middleware('auth');
Route::get('/libro/{book}', [BookController::class, 'show'])->name('books.show')->middleware('auth');
Route::get('/private', [BookController::class, 'private'])->name('books.private')->middleware('auth');
