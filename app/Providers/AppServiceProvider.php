<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; // Tambahkan ini
use App\Models\Book; // Tambahkan ini

class AppServiceProvider extends ServiceProvider
{
    public function register(): void { }

 public function boot(): void
{
    \Illuminate\Support\Facades\View::composer('*', function ($view) {
        if (auth()->check()) {
            $user = auth()->user();
            $notifications = collect();
            $today = \Carbon\Carbon::now();

            if ($user->role == 'admin') {
                // NOTIF ADMIN: Stok kritis
                $notifications = \App\Models\Book::where('stock', '<', 5)
                    ->latest()->take(5)->get()
                    ->map(fn($item) => [
                        'type' => 'inventory',
                        'title' => $item->title ?? 'Untitled',
                        'stock' => $item->stock,
                    ]);
            } else {
                // NOTIF USER: Cari Member dulu berdasarkan user_id
                $member = \App\Models\Member::where('user_id', $user->id)->first();
                if ($member) {
                    $notifications = \App\Models\Transaction::with('book')
                        ->where('member_id', $member->id)
                        ->where('status', 'borrowed')
                        ->get()
                        ->map(function($item) use ($today) {
                            $dueDate = \Carbon\Carbon::parse($item->return_date);
                            $diff = (int)$today->diffInDays($dueDate, false);

                            if ($diff < 0) {
                                return [
                                    'type' => 'overdue',
                                    'title' => $item->book->title ?? 'Unknown',
                                    'late_days' => abs($diff),
                                    'fine_amount' => abs($diff) * 5000,
                                ];
                            } elseif ($diff <= 2) {
                                return [
                                    'type' => 'deadline',
                                    'title' => $item->book->title ?? 'Unknown',
                                    'days_left' => $diff == 0 ? 'Hari Ini' : $diff . ' Hari',
                                ];
                            }
                            return null;
                        })->filter()->take(5);
                }
            }
            $view->with('realNotifs', $notifications);
        }
    });
}
}