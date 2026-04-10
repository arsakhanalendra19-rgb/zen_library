<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
   public function index(Request $request)
{
    $search = $request->query('search');

    if ($search) {
        $books = Book::where('title', 'LIKE', "%{$search}%")
                     ->orWhere('author', 'LIKE', "%{$search}%")
                     ->get();
    } else {
        $books = Book::all();
    }

    return view('admin.books', compact('books'));
}

    public function create()
    {
        return view('admin.create_book');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'category' => 'required',
            'stock' => 'required|numeric',
            'cover' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            
            // Simpan file ke public/storage/covers
            $file->move(public_path('storage/covers'), $nama_file);
            $data['cover'] = 'covers/' . $nama_file;
        }

        Book::create($data);

        return redirect()->route('books.index');
    }

    public function destroy(Book $book)
    {
        // Hapus file fisik jika ada di folder storage/covers
        if ($book->cover && file_exists(public_path('storage/' . $book->cover))) {
            unlink(public_path('storage/' . $book->cover));
        }

        $book->delete();
        return redirect()->route('books.index');
    }
}