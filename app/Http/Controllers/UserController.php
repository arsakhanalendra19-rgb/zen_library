<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class UserController extends Controller
{
   public function index(Request $request)
{
    $categories = \App\Models\Category::all();

    // 1. New Arrivals: 5 Buku terbaru
    $newBooks = \App\Models\Book::with('category')->latest()->take(5)->get();

    // 2. Trending: Berdasarkan jumlah transaksi terbanyak
    $trendingBooks = \App\Models\Book::with('category')
        ->withCount('transactions')
        ->orderBy('transactions_count', 'desc')
        ->take(5)
        ->get();

    // 3. Recommended: Acak atau berdasarkan logika tertentu
    $recommendedBooks = \App\Models\Book::with('category')->inRandomOrder()->take(5)->get();

    return view('user.dashboard', compact(
        'categories', 
        'newBooks', 
        'trendingBooks', 
        'recommendedBooks'
    ));
}
}