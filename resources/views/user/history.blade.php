@extends('layouts.main')

@section('container')
{{-- Header Section --}}
<div class="mb-12 flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
    <div>
        <h1 class="text-5xl font-black text-white italic tracking-tighter uppercase leading-[0.8]">
            Transaction <span class="text-white/80">History</span>
        </h1>
        <p class="text-white/60 font-bold mt-4 text-[11px] italic tracking-tight flex items-center gap-2 uppercase tracking-widest">
            Monitoring all active digital assets and historical transmissions.
        </p>
    </div>
    
    {{-- Quick Stat --}}
    <div class="bg-white/10 backdrop-blur-md border border-white/10 rounded-2xl px-6 py-3 hidden lg:flex items-center gap-4">
        <div class="text-right">
            <p class="text-[9px] font-black text-white uppercase tracking-widest leading-none">Total Logs</p>
            <p class="text-xl font-black text-white italic leading-none mt-1">{{ $loans->count() }}</p>
        </div>
        <div class="w-[1px] h-8 bg-white/20"></div>
        <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-black">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
        </div>
    </div>
</div>

{{-- Main Table Container --}}
<div class="bg-white rounded-[3rem] shadow-[0_32px_64px_-12px_rgba(0,0,0,0.15)] overflow-hidden border border-gray-100">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100">
                    <th class="p-8 text-[10px] font-black uppercase tracking-[0.3em] text-gray-400">Status</th>
                    <th class="p-8 text-[10px] font-black uppercase tracking-[0.3em] text-gray-400">Book Asset</th>
                    <th class="p-8 text-[10px] font-black uppercase tracking-[0.3em] text-gray-400">Activity Date</th>
                    <th class="p-8 text-[10px] font-black uppercase tracking-[0.3em] text-gray-400 text-right">Return Limit</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($loans as $loan)
                <tr class="hover:bg-gray-50/50 transition-all duration-300 group">
                    {{-- Status Badge --}}
                    <td class="p-8">
                        @if($loan->status == 'pending')
                            <div class="flex items-center gap-2 text-amber-500">
                                <div class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></div>
                                <span class="text-[10px] font-black uppercase italic tracking-widest">{{ $loan->status }}</span>
                            </div>
                        @else
                            <div class="flex items-center gap-2 text-emerald-500">
                                <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                                <span class="text-[10px] font-black uppercase italic tracking-widest">{{ $loan->status }}</span>
                            </div>
                        @endif
                    </td>

                    {{-- Book Asset Column with Cover --}}
                    <td class="p-8">
                        <div class="flex items-center gap-6">
                            {{-- Book Cover --}}
                            <div class="w-14 h-20 flex-shrink-0 bg-gray-100 rounded-xl overflow-hidden shadow-lg border border-gray-100 group-hover:scale-105 transition-transform duration-500">
                                <img src="{{ asset('storage/' . $loan->book->cover) }}" 
                                     alt="{{ $loan->book->title }}" 
                                     class="w-full h-full object-cover">
                            </div>

                            {{-- Book Info --}}
                            <div class="flex flex-col">
                                <span class="text-black font-black italic uppercase text-sm leading-none tracking-tight group-hover:text-blue-600 transition-colors">
                                    {{ $loan->book->title }}
                                </span>
                                <div class="flex items-center gap-2 mt-2">
                                    <span class="px-2 py-0.5 bg-gray-100 text-gray-400 text-[8px] font-black uppercase tracking-widest rounded border border-gray-200/50">
                                     {{-- Tambahkan ->name agar yang muncul hanya nama kategorinya saja --}}
{{ $loan->book->category ?? 'GENERAL' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </td>

                    {{-- Request Date --}}
                    <td class="p-8">
                        <div class="flex flex-col">
                            <span class="text-black font-bold text-xs">{{ \Carbon\Carbon::parse($loan->borrow_date)->format('d F') }}</span>
                            <span class="text-gray-300 text-[9px] font-bold uppercase tracking-tighter mt-1">{{ \Carbon\Carbon::parse($loan->borrow_date)->format('Y') }}</span>
                        </div>
                    </td>

                    {{-- Return Limit --}}
                    <td class="p-8 text-right">
                        @if($loan->status == 'borrowed' || $loan->status == 'returned')
                            <span class="text-black font-black italic text-xs tracking-tight">
                                {{ \Carbon\Carbon::parse($loan->return_date)->format('d/m/Y') }}
                            </span>
                        @else
                            <span class="text-gray-500 font-black italic text-[9px] tracking-[0.2em]">PENDING_VERIF</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-32 text-center">
                        <div class="max-w-xs mx-auto">
                            <div class="w-20 h-20 bg-gray-50 rounded-[2rem] flex items-center justify-center mx-auto mb-6 border border-gray-100 text-gray-200">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                            <h3 class="text-xl font-black text-black italic uppercase tracking-tighter">No Active Cycles</h3>
                            <p class="text-gray-400 text-xs font-bold mt-2 uppercase tracking-widest">The transmission log is currently clear.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Navigation --}}
<div class="mt-12 flex justify-center">
    <a href="{{ route('user.dashboard') }}" class="group flex items-center gap-6 bg-white border border-gray-100 px-10 py-5 rounded-full shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-500">
        <div class="w-8 h-8 rounded-full bg-black flex items-center justify-center text-white group-hover:rotate-[-45deg] transition-transform duration-500">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </div>
        <span class="text-black font-black italic uppercase text-[11px] tracking-[0.3em]">Return to Core Dashboard</span>
    </a>
</div>
@endsection