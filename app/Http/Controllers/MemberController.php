<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // Pastikan model User di-import

class MemberController extends Controller
{
    public function index(Request $request)
    {
        // 1. Tangkap kata kunci dari search bar (jika ada)
        $search = $request->input('search');

        // 2. Query database
        $members = User::where('role', 'member')
            ->when($search, function ($query, $search) {
                // Jika ada pencarian, cari berdasarkan Nama ATAU Email
                return $query->where(function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->latest() // Urutkan dari member yang paling baru mendaftar
            ->paginate(10) // MENGGUNAKAN PAGINATION (10 data per halaman)
            ->withQueryString(); // Agar saat pindah halaman, hasil search tidak hilang

        return view('admin.members', compact('members'));
    }

    public function destroy($id)
    {
        $member = User::findOrFail($id);
        
        // Pastikan admin tidak menghapus dirinya sendiri jika perlu
        if (auth()->id() == $member->id) {
            return back()->with('error', 'Cannot self-terminate.');
        }

        $member->delete();

        return back()->with('success', 'Member access revoked.');
    }
}