<?php

namespace App\Http\Controllers;

use App\Models\Book; // <--- PASTIKAN BARIS INI ADA
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function toggle(Book $book)
    {
        $user = auth()->user();
        
        // Logic toggle wishlist...
        if ($user->wishlists()->where('book_id', $book->id)->exists()) {
            $user->wishlists()->detach($book->id);
            return back();
        }

        $user->wishlists()->attach($book->id);
        return back();
    }
    public function index()
{
    $wishlists = auth()->user()->wishlists()->latest()->get();
    return view('user.wishlist', compact('wishlists'));
}   
}