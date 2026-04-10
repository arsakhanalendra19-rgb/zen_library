@extends('layouts.main')

@section('container')
{{-- HEADER TITLE & SEARCH BAR --}}
<div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
    <div>
        <h1 class="text-5xl lg:text-6xl font-black text-white italic tracking-tighter uppercase leading-none drop-shadow-md">
            TRANSACTION <span class="text-white/60">LOG</span>
        </h1>
        <p class="text-white/80 font-bold text-[10px] tracking-[0.2em] uppercase mt-3 italic drop-shadow-sm">
            Review and manage book movements within the community
        </p>
    </div>

    {{-- SEARCH BAR: Minimalist Light Style --}}
    <form action="{{ route('admin.transactions.index') }}" method="GET" class="relative group mt-2 md:mt-0">
        <input type="text" name="search" value="{{ request('search') }}" 
            placeholder="Search book or borrower..." 
            class="bg-white/80 backdrop-blur-md border border-white/20 text-black text-[11px] rounded-xl py-4 pl-12 pr-6 w-full md:w-72 focus:outline-none focus:bg-white focus:ring-2 focus:ring-black/20 transition-all placeholder:text-zinc-500 font-bold italic tracking-wide shadow-lg">
        
        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-zinc-500 group-focus-within:text-black transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
    </form>
</div>

{{-- JIKA HASIL PENCARIAN KOSONG --}}
@if(request('search') && $transactions->isEmpty())
    <div class="text-center py-24 bg-white/50 backdrop-blur-md rounded-[2.5rem] border border-white/20 mb-8 shadow-xl">
        <p class="text-black italic uppercase tracking-[0.3em] text-[11px] font-black">
            No transactions found for "<span class="text-red-500">{{ request('search') }}</span>"
        </p>
        <a href="{{ route('admin.transactions.index') }}" class="text-zinc-500 text-[9px] font-black uppercase mt-6 inline-block underline underline-offset-4 tracking-widest hover:text-black transition-colors">
            Clear Search
        </a>
    </div>
@endif

{{-- TABLE CARD: Elegant White --}}
<div class="bg-white border border-zinc-100 rounded-[2.5rem] overflow-hidden shadow-xl">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-zinc-50 border-b border-zinc-100">
                    <th class="px-8 py-5 text-[9px] font-black text-zinc-500 uppercase tracking-[0.2em] italic">Book Details</th>
                    <th class="py-5 text-[9px] font-black text-zinc-500 uppercase tracking-[0.2em] italic">Borrower</th>
                    <th class="py-5 text-[9px] font-black text-zinc-500 uppercase tracking-[0.2em] italic">Borrow Date</th>
                    <th class="py-5 text-[9px] font-black text-zinc-500 uppercase tracking-[0.2em] italic">Status</th>
                    <th class="py-5 text-[9px] font-black text-zinc-500 uppercase tracking-[0.2em] italic">Deadline</th>
                    <th class="px-8 py-5 text-[9px] font-black text-zinc-500 uppercase tracking-[0.2em] text-center italic">Manage</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-50">
                @forelse($transactions as $trx)
                <tr class="group hover:bg-zinc-50/50 transition-colors">
                    {{-- Judul Buku --}}
                    <td class="px-8 py-5">
                        <span class="text-[13px] font-black text-black uppercase tracking-tight italic group-hover:text-zinc-600 transition-colors">
                            {{ $trx->book->title ?? 'Unknown Book' }}
                        </span>
                    </td>

                    {{-- Peminjam --}}
                    <td class="py-5">
                        <span class="text-[11px] text-zinc-600 font-bold uppercase italic tracking-wide">
                            {{ $trx->member?->name ?? 'Unknown User' }}
                        </span>
                    </td>

                    {{-- Tanggal Pinjam --}}
                    <td class="py-5">
                        <span class="text-[10px] text-zinc-500 font-black uppercase tracking-widest">
                            {{ $trx->created_at->format('d M Y') }}
                        </span>
                    </td>

                    {{-- Status --}}
                    <td class="py-5">
                        <span class="px-3 py-1 rounded-full text-[8px] font-black uppercase tracking-widest {{ $trx->status == 'borrowed' ? 'bg-amber-100 text-amber-700 border border-amber-200' : ($trx->status == 'returned' ? 'bg-emerald-100 text-emerald-700 border border-emerald-200' : 'bg-zinc-100 text-zinc-600 border border-zinc-200') }}">
                            {{ $trx->status }}
                        </span>
                    </td>

                    {{-- Deadline --}}
                    <td class="py-5">
                        <span class="text-[10px] font-black uppercase tracking-tighter {{ \Carbon\Carbon::parse($trx->return_date)->isPast() && $trx->status == 'borrowed' ? 'text-red-600 italic' : 'text-zinc-500' }}">
                            {{ \Carbon\Carbon::parse($trx->return_date)->format('d M Y') }}
                        </span>
                    </td>

                    {{-- Action / Manage --}}
                    <td class="px-8 py-5 text-center">
                        <div class="flex justify-center">
                            @if($trx->status == 'pending')
                                <form action="{{ route('admin.transactions.approve', $trx->id) }}" method="POST">
                                    @csrf
                                    <button class="bg-black text-white px-5 py-2 rounded-xl text-[9px] font-black uppercase italic tracking-widest hover:bg-zinc-800 transition-all shadow-lg shadow-black/5">
                                        Confirm
                                    </button>
                                </form>
                            
                            @elseif($trx->status == 'borrowed')
                                <form action="{{ route('admin.transactions.return', $trx->id) }}" method="POST">
                                    @csrf
                                    <button class="bg-white text-black border-2 border-black px-5 py-2 rounded-xl text-[9px] font-black uppercase italic tracking-widest hover:bg-black hover:text-white transition-all">
                                        Has Been Returned
                                    </button>
                                </form>
                            
                            @else
                                <div class="flex items-center gap-1 text-emerald-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-[9px] font-black uppercase italic tracking-widest">Completed</span>
                                </div>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-16 text-center text-zinc-400 text-[10px] font-black uppercase tracking-[0.5em] italic">
                        No activity recorded
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if(method_exists($transactions, 'hasPages') && $transactions->hasPages())
    <div class="px-8 py-5 border-t border-zinc-100 bg-white">
        {{ $transactions->links() }}
    </div>
    @endif

    {{-- FOOTER --}}
    <div class="px-8 py-6 bg-zinc-50 flex justify-between items-center border-t border-zinc-100 text-[10px] font-black text-zinc-500 uppercase tracking-widest italic">
        <span>Displaying {{ $transactions->firstItem() ?? 0 }}-{{ $transactions->lastItem() ?? 0 }} of {{ $transactions->total() ?? 0 }} Records</span>
        <div class="flex gap-6">
            <span class="flex items-center gap-2 text-zinc-500">
                <span class="w-1.5 h-1.5 bg-black rounded-full animate-pulse"></span> Live Circulation
            </span>
        </div>
    </div>
</div>
@endsection