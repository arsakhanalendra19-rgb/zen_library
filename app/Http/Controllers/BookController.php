<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
   public function index(Request $request)
{
    $search = $request->query('search');

    $books = Book::latest() // Menampilkan buku terbaru di atas
        ->when($search, function ($query, $search) {
            return $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('author', 'LIKE', "%{$search}%")
                  ->orWhere('category', 'LIKE', "%{$search}%"); // Tambahan agar kategori bisa dicari
            });
        })
        ->paginate(12)
        ->withQueryString(); // Lebih simpel daripada ->appends()

    return view('admin.books', compact('books', 'search'));
}   
    // UNTUK USER: Menampilkan halaman explore dengan pagination & search
public function userIndex(Request $request)
{
    $categories = Category::all(); 
    $search = $request->query('search');
    $categoryFilter = $request->query('category'); // Ini berisi nama kategori, misal: 'philosophy'
    $sort = $request->query('sort', 'latest');

    $query = Book::query();

    // 1. Logika Filter Kategori (Disesuaikan dengan kolom 'category' tipe string)
    if ($categoryFilter) {
        // Kita langsung cek ke kolom 'category' di tabel books
        $query->where('category', $categoryFilter);
    }

    // 2. Logika Search
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('author', 'LIKE', "%{$search}%");
        });
    }

    // 3. Logika Sorting
    switch ($sort) {
        case 'popular':
            $query->orderBy('views', 'desc');
            break;
        case 'stock':
            $query->orderBy('stock', 'desc');
            break;
        default:
            $query->latest();
            break;
    }

    $books = $query->paginate(15)->withQueryString();

    $recentNotifications = Book::where('stock', '<', 10     )
                                ->latest()
                                ->take(5)
                                ->get();

    return view('user.explore', compact('books', 'categories', 'recentNotifications'));
}

    public function create()
    {
        $categories = Category::all();
        return view('admin.create_book', compact('categories'));
    }

   public function store(Request $request)
{
    // Simpan hasil validasi ke dalam variabel $validated
    $validated = $request->validate([
        'title' => 'required',
        'author' => 'required',
        'category' => 'required',
        'stock' => 'required|numeric',
        'synopsis' => 'required',
        'cover' => 'image|mimes:jpeg,png,jpg|max:2048'
    ]);

    if ($request->hasFile('cover')) {
        $file = $request->file('cover');
        $nama_file = time() . "_" . $file->getClientOriginalName();
        $path = $file->storeAs('covers', $nama_file, 'public');
        
        // Masukkan path cover ke dalam array $validated
        $validated['cover'] = $path;
    }

    // Gunakan $validated, bukan $request->all()
    Book::create($validated);

    return redirect()->route('books.index')->with('success', 'Asset Injected to Database');
}

   public function show(Book $book)
{
    // Setiap kali halaman detail dibuka, tambah 1 poin view
    $book->increment('views'); 

    return view('user.book_detail', compact('book'));
}

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();
        return view('admin.edit_book', compact('book', 'categories'));
    }
public function update(Request $request, $id)
{
    $book = Book::findOrFail($id);
    
    // 1. Validasi data - SESUAIKAN dengan name="..." di form Blade kamu
    $validated = $request->validate([
        'title'    => 'required|string|max:255',
        'author'   => 'required|string|max:255',
        'category' => 'required',
        'stock'    => 'required|numeric|min:0',
        'synopsis' => 'required', // Tambahkan ini agar synopsis tersimpan
        'cover'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
    ]);

    // 2. Handle Upload Cover Baru
    if ($request->hasFile('cover')) {
        // Hapus cover lama dari storage jika ada
        if ($book->cover) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($book->cover);
        }
        // Simpan cover baru
        $validated['cover'] = $request->file('cover')->store('covers', 'public');
    }

    // 3. Eksekusi Update
    // Menggunakan $validated memastikan hanya data yang lolos validasi yang masuk ke database
    $book->update($validated);

    return redirect()->route('books.index')->with('success', 'Asset Protocol Overwritten Successfully');
}

    public function destroy(Book $book)
    {
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();
        return redirect()->route('books.index')->with('success', 'Asset Permanently Deleted');
    }
    
}