<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\User;
use App\Models\Transaction;
use Carbon\Carbon;

class AdminController extends Controller
{
  public function dashboard(Request $request)
    {
        // 1. Data Kotak Statistik Atas
        $totalBooks = Book::count();
        $totalMembers = \App\Models\User::where('role', 'member')->count(); 
        $activeTransactions = Transaction::where('status', 'borrowed')->count();

        // 2. Logika Pemilihan Bulan
        $selectedMonth = $request->input('month', date('m')); 
        $selectedYear = date('Y');

        $chartLabels = [];
        $chartBorrows = [];
        $chartReturns = [];

        $daysInMonth = Carbon::create($selectedYear, $selectedMonth)->daysInMonth;
        $monthName = Carbon::create($selectedYear, $selectedMonth)->format('M');
        $fullMonthName = Carbon::create($selectedYear, $selectedMonth)->format('F');

        // 3. Looping Tanggal
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $date = Carbon::create($selectedYear, $selectedMonth, $i)->toDateString();
            
            $chartLabels[] = sprintf('%02d', $i) . ' ' . $monthName;
            $chartBorrows[] = Transaction::whereDate('created_at', $date)->count();
            $chartReturns[] = Transaction::where('status', 'returned')
                                         ->whereDate('updated_at', $date)
                                         ->count();
        }

        $totalLoansPeriod = array_sum($chartBorrows);
        $maxDaily = !empty($chartBorrows) ? max($chartBorrows) : 0;

        // ---> TAMBAHAN BARU: JIKA REQUEST DARI AJAX (TANPA RELOAD) <---
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'labels'     => $chartLabels,
                'borrows'    => $chartBorrows,
                'returns'    => $chartReturns,
                'totalLoans' => $totalLoansPeriod,
                'maxDaily'   => $maxDaily,
                'monthName'  => $fullMonthName
            ]);
        }

        // 4. Ambil Log Aktivitas Terbaru (Untuk load pertama kali)
        $recentActivities = Transaction::with(['member', 'book'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBooks', 'totalMembers', 'activeTransactions', 
            'chartLabels', 'chartBorrows', 'chartReturns', 
            'selectedMonth', 'totalLoansPeriod', 'recentActivities', 'maxDaily', 'fullMonthName'
        ));
    }
}