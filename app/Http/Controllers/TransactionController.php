<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    // Fungsi untuk Admin melihat daftar transaksi dengan fitur SEARCH & PAGINATION
    public function index(Request $request)
    {
        $search = $request->input('search');

        $transactions = Transaction::with(['member', 'book'])
            ->when($search, function ($query, $search) {
                // Mencari berdasarkan judul buku ATAU nama member peminjam
                return $query->whereHas('book', function($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%');
                })->orWhereHas('member', function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->paginate(10) // Pagination per 10 data sesuai permintaan
            ->withQueryString(); // Mempertahankan parameter search saat pindah halaman

        return view('admin.transactions', compact('transactions'));
    }

    public function borrow($id) 
    {
        $book = Book::findOrFail($id);
        
        // 1. Validasi Stok
        if ($book->stock <= 0) {
            return back()->with('error', 'STOK HABIS: Buku ini sedang tidak tersedia.');
        }

        // Ambil atau buat data member
        $member = Member::firstOrCreate(
            ['user_id' => auth()->id()],
            [
                'name'    => auth()->user()->name,
                'email'   => auth()->user()->email,
                'phone'   => '0000',
                'address' => 'Update your address'
            ]
        );

        // 2. CEK DUPLIKAT (Status pending atau borrowed)
        $isAlreadyBorrowing = Transaction::where('member_id', $member->id)
            ->where('book_id', $id)
            ->whereIn('status', ['pending', 'borrowed'])
            ->exists();

        if ($isAlreadyBorrowing) {
            return back()->with('error', 'DUPLICATE REQUEST: Kamu masih memiliki transaksi aktif untuk buku ini.');
        }

        // 3. Buat transaksi baru
        Transaction::create([
            'book_id'     => $id,
            'member_id'   => $member->id,
            'status'      => 'pending',
            'borrow_date' => now(),
            'return_date' => now(), 
        ]);

        return redirect()->route('user.history')->with('success', 'Request Protokol Berhasil Dikirim.');
    }

    public function approve(Transaction $transaction) 
    {
        $transaction->update([
            'status' => 'borrowed',
            'return_date' => now()->addDays(7) 
        ]);

        $transaction->book->decrement('stock'); 

        return back()->with('success', 'Buku telah diserahkan.');
    }

    public function history()
{
    $member = Member::where('user_id', auth()->id())->first();
    
    // PERBAIKAN: Gunakan dot notation 'book.category'
    $loans = $member 
        ? Transaction::with('book.category')->where('member_id', $member->id)->latest()->get() 
        : collect([]);

    return view('user.history', compact('loans'));
}

    public function returnBook(Transaction $transaction)
    {
        // 1. Ubah status jadi returned
        $transaction->update([
            'status' => 'returned',
            'actual_return_date' => now() 
        ]);

        // 2. Kembalikan stok buku
        $transaction->book->increment('stock');

        return back()->with('success', 'Asset Restored: Stok buku telah diperbarui.');
    }
}