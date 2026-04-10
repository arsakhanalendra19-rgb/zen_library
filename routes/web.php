<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController; 
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// --- LANDING PAGE ---
Route::get('/', function () { return view('welcome'); });

// --- LEGAL ---
Route::view('/privacy-policy', 'legal.privacy')->name('legal.privacy');
Route::view('/terms-of-service', 'legal.terms')->name('legal.terms');
Route::view('/library-rules', 'legal.rules')->name('legal.rules');

// --- 1. GUEST ROUTES ---
Route::middleware('guest')->group(function () {
    Route::get('/login', function () { return view('login'); })->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');
    Route::get('/register', [RegisterController::class, 'index'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
    
    // Password Reset
    Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// --- 2. AUTH ROUTES ---
Route::middleware('auth')->group(function () {

    // Pengatur Redirect Home
    Route::get('/home', function () {
        return auth()->user()->role == 'admin' 
            ? redirect()->route('admin.dashboard') 
            : redirect()->route('user.dashboard');
    });

    // Settings (Akses Universal)
    Route::get('/settings', [RegisterController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [RegisterController::class, 'update'])->name('settings.update');

    // --- ADMIN ROUTES (Hanya Role Admin) ---
    Route::prefix('admin')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::resource('books', BookController::class);
        Route::get('/members', [MemberController::class, 'index'])->name('admin.members.index');
        Route::delete('/members/{id}', [MemberController::class, 'destroy'])->name('members.destroy');
        Route::get('/transactions', [TransactionController::class, 'index'])->name('admin.transactions.index');
        Route::post('/transactions/{transaction}/approve', [TransactionController::class, 'approve'])->name('admin.transactions.approve');
        Route::post('/transactions/{transaction}/return', [TransactionController::class, 'returnBook'])->name('admin.transactions.return');
        Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');
    });

    // --- USER ROUTES (Bisa diakses Admin & Member) ---
    Route::prefix('user')->group(function () { 
        Route::get('/dashboard', [UserController::class, 'index'])->name('user.dashboard');
        Route::get('/explore', [BookController::class, 'userIndex'])->name('user.explore');
        Route::get('/book/{book}', [BookController::class, 'show'])->name('user.books.show');
        Route::post('/borrow/{id}', [TransactionController::class, 'borrow'])->name('user.borrow');
        Route::get('/history', [TransactionController::class, 'history'])->name('user.history');
        
        // Wishlist
        Route::get('/wishlist', [WishlistController::class, 'index'])->name('user.wishlist.index');
        Route::post('/wishlist/toggle/{book}', [WishlistController::class, 'toggle'])->name('user.wishlist.toggle');
    });

    // Logout
    Route::post('/logout', function() {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');

}); // Penutup Middleware Auth