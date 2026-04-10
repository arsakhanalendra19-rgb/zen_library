<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController; // TAMBAHKAN INI
use Illuminate\Support\Facades\Route;

// Halaman Login
Route::get('/', function () {
    return view('login');
});

// Halaman Register
Route::get('/register', function () {
    return view('register');
});

// Group Admin (Biar lebih rapi)
Route::prefix('admin')->group(function () {
    // Route Buku
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books/store', [BookController::class, 'store'])->name('books.store');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

    // Route Member
    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
});