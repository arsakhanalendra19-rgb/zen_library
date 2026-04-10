@extends('layouts.main')

@section('container')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

{{-- 1. HERO SLIDER SECTION --}}
{{-- 1. HERO SLIDER SECTION --}}
<div class="relative mb-12">
    <div class="swiper heroSwiper rounded-[3rem] shadow-2xl border border-white/10 overflow-hidden h-[380px]">
        <div class="swiper-wrapper">
            
            {{-- Slide 1 --}}
            <div class="swiper-slide relative bg-white p-12 md:p-16">
                <div class="relative z-20 max-w-xl">
                    <h1 class="text-5xl md:text-7xl font-black text-black italic tracking-tighter uppercase leading-[0.8] mb-6">
                      In My Zone<br>Keep It ZEN
                    </h1>
                    <p class="text-gray-500 font-bold italic text-[11px] mb-8 leading-relaxed max-w-xs border-l-2 border-black/5 pl-4">
                        Focus and clarity. Noise fades, and learning flows naturally here.
                    </p>
                    <a href="{{ route('user.explore') }}"  class="inline-block bg-black text-white px-8 py-4 rounded-full font-black italic uppercase text-[10px] tracking-widest hover:scale-105 transition shadow-xl">
                        Start Exploring
                    </a>
                </div>
                
                {{-- TEMPAT GAMBAR KAMU (Slide 1) --}}
                <div class="absolute top-0 right-0 w-[55%] h-full z-10">
                  <img src="{{ asset('img/akuhebat.jpeg') }}" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-700" style="mask-image: linear-gradient(to left, black 70%, transparent 100%);">
                </div>
            </div>

            {{-- Slide 2 --}}
            <div class="swiper-slide relative bg-zinc-900 p-12 md:p-16 text-white">
                <div class="relative z-20 max-w-xl">
                    <h1 class="text-5xl md:text-7xl font-black italic tracking-tighter uppercase leading-[0.8] mb-6">
                        Stay In<br><span class="text-white/20">Your</span> Zone
                    </h1>
                    <p class="text-white/40 font-bold italic text-[11px] mb-8 leading-relaxed max-w-xs border-l-2 border-white/10 pl-4">
                        Discover, reserve, and pick up assets seamlessly.
                    </p>
                    <a href="#explore" class="inline-block bg-white text-black px-8 py-4 rounded-full font-black italic uppercase text-[10px] tracking-widest hover:scale-105 transition shadow-xl">
                        Check Updates
                    </a>
                </div>

                {{-- TEMPAT GAMBAR KAMU (Slide 2) --}}
                <div class="absolute top-0 right-0 w-[55%] h-full z-10">
                                  <img src="{{ asset('img/apa.jpeg') }}" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-700" style="mask-image: linear-gradient(to left, black 70%, transparent 100%);">
                </div>
            </div>

        </div>
        <div class="swiper-pagination !text-left !left-12 !bottom-8"></div>
    </div>
</div>

{{-- MAIN CONTENT EXPLORE --}}
<div class="space-y-24 pb-20" id="explore">
    
    {{-- 3. SECTION: NEW ARRIVALS --}}
    <section>
        <div class="flex justify-between items-center mb-6 px-2 border-l-2 border-white/10 pl-4">
            <h2 class="text-2xl font-black text-white italic uppercase tracking-tighter">New <span class="text-white">Arrivals</span></h2>
            <a href="{{ route('user.explore') }}" class="text-[9px] font-black text-white uppercase tracking-widest hover:text-white transition">All Collection →</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
            @foreach($newBooks as $book)
                <a href="{{ route('user.books.show', $book->id) }}" class="group bg-white rounded-[2rem] p-4 flex flex-col transition-all duration-500 shadow-xl border border-gray-100">
                    <div class="relative rounded-[1.5rem] overflow-hidden aspect-[3/4.5] mb-5 bg-gray-100 flex items-center justify-center shadow-inner">
                        @if($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-[10px] font-black text-gray-200 uppercase italic">{{ $book->category->name ?? 'General' }}</span>
                        @endif
                        
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center backdrop-blur-[2px]">
                            <span class="bg-black text-white px-6 py-2.5 text-[9px] font-black uppercase tracking-widest italic rounded-full shadow-2xl border border-white/10">View Detail</span>
                        </div>
                    </div>
                    <div class="px-1">
                        <h5 class="font-black text-[12px] text-black uppercase tracking-tight truncate mb-1">{{ $book->title }}</h5>
                        <p class="text-[10px] text-gray-400 font-bold uppercase italic leading-none">{{ $book->author }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 4. SECTION: TRENDING NOW --}}
    <section class="bg-white/5 -mx-4 px-8 py-16 rounded-[4rem] border border-white/5 shadow-inner">
        <div class="flex justify-between items-center mb-10 px-2">
            <div>
                <h2 class="text-3xl font-black text-white italic uppercase tracking-tighter">Trending <span class="text-red-500">Books</span></h2>
                <p class="text-[9px] text-white/30 font-bold uppercase tracking-[0.2em] mt-1">Most Requested Assets this week</p>
            </div>
            <div class="flex items-center gap-6">
                {{-- TAMBAHAN: View All untuk Trending --}}
                <a href="{{ route('user.explore', ['sort' => 'popular']) }}" class="text-[9px] font-black text-white/40 uppercase tracking-widest hover:text-white transition">All collection →</a>
                <span class="bg-red-500 text-white text-[9px] font-black px-4 py-1.5 rounded-full italic animate-pulse shadow-[0_0_15px_rgba(239,68,68,0.4)]">LIVE TRAFFIC</span>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
            @foreach($trendingBooks as $book)
                <a href="{{ route('user.books.show', $book->id) }}" class="group bg-white rounded-[2rem] p-4 flex flex-col transition-all duration-500 shadow-2xl">
                    <div class="relative rounded-[1.5rem] overflow-hidden aspect-[3/4.5] mb-5 bg-gray-100 flex items-center justify-center shadow-inner">
                        @if($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-[10px] font-black text-gray-300 uppercase italic">TRENDING</span>
                        @endif
                        {{-- Tambahan overlay di card Trending agar konsisten --}}
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center backdrop-blur-[2px]">
                            <span class="bg-black text-white px-6 py-2.5 text-[9px] font-black uppercase tracking-widest italic rounded-full shadow-2xl border border-white/10">View Detail</span>
                        </div>
                    </div>
                    <div class="px-1">
                        <h5 class="font-black text-[12px] text-black uppercase tracking-tight truncate mb-1">{{ $book->title }}</h5>
                        <div class="flex justify-between items-center mt-4 border-t pt-2">
                             <span class="text-[9px] font-black {{ $book->transactions_count > 10 ? 'text-red-500' : 'text-emerald-500' }} italic uppercase">
                                {{ $book->transactions_count > 10 ? 'Hot' : 'Stable' }}
                             </span>
                             <span class="text-[8px] font-black text-gray-400">{{ $book->transactions_count }} Reads</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 5. SECTION: RECOMMENDED FOR YOU --}}
    <section>
        <div class="flex justify-between items-center mb-6 px-2 border-l-2 border-blue-400/30 pl-4">
            <div>
                <h2 class="text-2xl font-black text-white italic uppercase tracking-tighter">Recommended <span class="text-blue-400">For You</span></h2>
                <p class="text-[10px] text-white/30 font-bold uppercase italic mt-1">Based on your activity</p>
            </div>
            {{-- TAMBAHAN: View All untuk Recommended --}}
            <a href="{{ route('user.explore') }}" class="text-[9px] font-black text-white/40 uppercase tracking-widest hover:text-white transition">All Collection →</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
            @foreach($recommendedBooks as $book)
                <a href="{{ route('user.books.show', $book->id) }}" class="group bg-white rounded-[2rem] p-4 flex flex-col transition-all duration-500 shadow-xl border border-gray-100">
                    <div class="relative rounded-[1.5rem] overflow-hidden aspect-[3/4.5] mb-5 bg-gray-50 flex items-center justify-center shadow-inner">
                        @if($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-[10px] font-black text-gray-200 uppercase italic">MATCH</span>
                        @endif
                        {{-- Tambahan overlay di card Recommended agar konsisten --}}
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center backdrop-blur-[2px]">
                            <span class="bg-black text-white px-6 py-2.5 text-[9px] font-black uppercase tracking-widest italic rounded-full shadow-2xl border border-white/10">View Detail</span>
                        </div>
                    </div>
                    <div class="px-1 flex flex-col flex-1">
                        <h5 class="font-black text-[12px] text-black uppercase tracking-tight truncate mb-1">{{ $book->title }}</h5>
                        <div class="flex-1 mt-6 border-t border-gray-100 pt-3 flex justify-between items-center text-[9px] font-black uppercase italic">
                            <span class="text-blue-500">99% Match</span>
                            <span class="text-gray-300">{{ $book->category->name ?? 'ZEN_LABS' }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
</div>

{{-- Style dan Script tetap sama --}}
<style>
    /* Kontainer Pagination */
    .heroSwiper .swiper-pagination {
        /* Taruh di tengah secara horizontal */
        left: 50% !important;
        transform: translateX(-50%);
        bottom: 20px !important; /* Jarak dari bawah slide */
        
        width: auto !important;
        display: flex !important;
        align-items: center;
        justify-content: center;
        gap: 8px;
        z-index: 50 !important;
        
        /* Tambahkan background transparan biar gak tumpah tindih visualnya */
        padding: 8px 16px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(4px);
        border-radius: 50px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Titik Biasa */
    .heroSwiper .swiper-pagination-bullet {
        margin: 0 !important;
        width: 7px;
        height: 7px;
        background: rgba(150, 150, 150, 0.5);
        opacity: 1;
        transition: all 0.3s ease;
    }

    /* Titik Aktif (Kapsul) */
    .heroSwiper .swiper-pagination-bullet-active {
        width: 25px;
        border-radius: 10px;
        background: #000 !important;
    }

    /* Penyesuaian warna saat di slide gelap */
    .bg-zinc-900 .swiper-pagination-bullet-active,
    .swiper-slide-active.bg-zinc-900 ~ .swiper-pagination .swiper-pagination-bullet-active {
        background: #fff !important;
    }

    /* Jika layar kecil, pastikan tidak menabrak teks */
    @media (max-width: 768px) {
        .heroSwiper .swiper-pagination {
            bottom: 10px !important;
            transform: translateX(-50%) scale(0.8);
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new Swiper('.heroSwiper', {
            loop: true,
            speed: 800,
            autoplay: { 
                delay: 5000,
                disableOnInteraction: false 
            },
            pagination: { 
                el: '.swiper-pagination', 
                clickable: true 
            },
            // Pakai effect fade supaya gambar di belakang nanti transisinya halus
            effect: 'fade',
            fadeEffect: { crossFade: true },
        });
    });
</script>

@endsection