@extends('layouts.main')

@section('container')
{{-- 1. HEADER SECTION --}}
<div class="mb-12 flex flex-col md:flex-row justify-between items-start md:items-end border-b border-white/10 pb-10">
    <div class="mb-6 md:mb-0">
        <h1 class="text-5xl font-black text-white italic tracking-tighter uppercase leading-none">
            Saved <span class="text-white/80">Archives</span>
        </h1>
        <p class="font-mono text-[10px] uppercase tracking-[0.3em] text-white mt-4">
            Your personal collection of curated nodes
        </p>
    </div>
    
    <div class="text-right">
        <p class="text-white font-black italic text-sm uppercase tracking-tighter">
            Total: {{ $wishlists->count() }} Items
        </p>
    </div>
</div>

{{-- 2. THE GRID --}}
@if($wishlists->isEmpty())
    {{-- Empty State --}}
    <div class="py-32 text-center border-2 border-dashed border-white/5 rounded-[3rem] flex flex-col items-center justify-center">
        <div class="w-20 h-20 mb-6 bg-white/5 rounded-full flex items-center justify-center text-zinc-600">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
            </svg>
        </div>
        <h2 class="text-4xl font-black text-white/10 italic uppercase tracking-tighter">Null Reference</h2>
        <p class="text-white/40 text-[10px] font-bold uppercase tracking-[0.5em] mt-4 mb-8">No books saved in your wishlist.</p>
        <a href="{{ route('user.explore') }}" class="px-8 py-3 bg-white text-black text-[10px] font-black uppercase italic tracking-widest rounded-full hover:bg-zinc-200 transition-all">
            Explore Collection
        </a>
    </div>
@else
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
        @foreach($wishlists as $book)
        {{-- Card Container (Identik dengan Explore) --}}
        <div class="group relative bg-white rounded-[2rem] p-4 flex flex-col transition-all duration-500 shadow-xl border border-gray-100">
            
            {{-- Tombol Remove (Absolute) --}}
            <form action="{{ route('user.wishlist.toggle', $book->id) }}" method="POST" class="absolute top-6 right-6 z-20">
                @csrf
                <button type="submit" class="w-8 h-8 rounded-full flex items-center justify-center bg-red-500 text-white shadow-lg backdrop-blur-md transition-all duration-300 hover:scale-110">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                    </svg>
                </button>
            </form>

            {{-- Link ke Detail --}}
            <a href="{{ route('user.books.show', $book->id) }}" class="flex flex-col h-full">
                {{-- Image --}}
                <div class="relative rounded-[1.5rem] overflow-hidden aspect-[3/4.5] mb-5 bg-gray-100 flex items-center justify-center shadow-inner">
                    @if($book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    @else
                        <span class="text-[10px] font-black text-gray-200 uppercase italic">
                            {{ $book->category->name ?? 'General' }}
                        </span>
                    @endif
                    
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center backdrop-blur-[2px]">
                        <span class="bg-black text-white px-6 py-2.5 text-[9px] font-black uppercase tracking-widest italic rounded-full shadow-2xl border border-white/10">
                            Read Detail
                        </span>
                    </div>
                </div>

                {{-- Info --}}
                <div class="px-1">
                    <h5 class="font-black text-[12px] text-black uppercase tracking-tight truncate mb-1">
                        {{ $book->title }}
                    </h5>
                    <p class="text-[10px] text-gray-400 font-bold uppercase italic leading-none">
                        {{ $book->author }} p
                    </p>
                </div>
            </a>
        </div>
        @endforeach
    </div>
@endif

<style>
    /* Noise Texture Overlay untuk kesan premium */
    .noise-overlay {
        position: fixed; inset: 0; pointer-events: none; z-index: 50; opacity: 0.02;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
    }
</style>
@endsection