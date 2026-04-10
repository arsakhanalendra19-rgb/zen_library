@extends('layouts.main')

@section('container')
{{-- CEK STATUS PEMINJAMAN --}}
@php
    $hasActiveTransaction = false;
    if(auth()->check()) {
        $member = \App\Models\Member::where('user_id', auth()->id())->first();
        if($member) {
            $hasActiveTransaction = \App\Models\Transaction::where('member_id', $member->id)
                ->where('book_id', $book->id)
                ->whereIn('status', ['pending', 'borrowed'])
                ->exists();
        }
    }
@endphp

{{-- 1. NAVIGATION --}}
<div class="mb-10">
    <a href="{{ route('user.explore') }}" class="group inline-flex items-center gap-3 text-zinc-500 hover:text-black transition-colors">
        <div class="p-2 rounded-full border border-zinc-400 group-hover:border-black transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
        </div>
        <span class="text-xs font-black uppercase tracking-[0.3em] italic text-zinc-400 group-hover:text-black transition-colors">Back</span>
    </a>
</div>

{{-- 2. MAIN CARD --}}
<div class="bg-white rounded-[3.5rem] shadow-[0_40px_80px_rgba(0,0,0,0.5)] overflow-hidden border border-white/10">
    <div class="flex flex-col md:flex-row gap-0">
      
        {{-- Left: Cover Section --}}
        <div class="w-full md:w-1/2 bg-zinc-100 p-8 md:p-20 flex items-start justify-center relative overflow-hidden">
            <div class="relative z-10 group md:sticky md:top-10 w-full flex justify-center">
                @if($book->cover)
                    <img src="{{ asset('storage/' . $book->cover) }}" 
                         class="w-full max-w-[450px] h-auto shadow-[40px_40px_80px_rgba(0,0,0,0.3)] rounded-3xl transform group-hover:scale-[1.05] transition-transform duration-700 object-contain">
                @else
                    <div class="w-72 h-[450px] bg-zinc-200 rounded-3xl flex items-center justify-center text-zinc-400 font-black italic uppercase tracking-widest border-2 border-dashed border-zinc-300">
                        No Asset Cover
                    </div>
                @endif
                
                <div class="absolute -bottom-16 -right-16 text-[12rem] font-black italic opacity-[0.04] select-none pointer-events-none text-black">
                    ZEN
                </div>
            </div>
        </div>

        {{-- Right: Info Section --}}
        <div class="flex-1 p-12 md:p-16 flex flex-col justify-between bg-white text-black">
            <div>
                <div class="flex justify-between items-start mb-10">
                    <span class="px-5 py-2 bg-black text-white text-[10px] font-black uppercase tracking-[0.3em] italic rounded-full shadow-lg">
                        {{ $book->category }}
                    </span>
                    
                    {{-- STOCK & WISHLIST SECTION --}}
                    <div class="flex flex-col items-end">
                        <div class="flex items-center gap-4">
                            
                         {{-- TOMBOL WISHLIST (TOGGLE MODE) --}}
@php
    $isWishlisted = auth()->check() && auth()->user()->wishlists()->where('book_id', $book->id)->exists();
@endphp

<form action="{{ route('user.wishlist.toggle', $book->id) }}" method="POST" class="m-0">
    @csrf
    <button type="submit" 
        class="p-2 transition-all duration-300 hover:scale-125 active:scale-95 {{ $isWishlisted ? 'text-red-500' : 'text-zinc-300 hover:text-red-400' }}">
        <svg xmlns="http://www.w3.org/2000/svg" 
            class="w-8 h-8" 
            fill="{{ $isWishlisted ? 'currentColor' : 'none' }}" 
            viewBox="0 0 24 24" 
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
        </svg>
    </button>
</form>

                            <div class="flex items-baseline gap-1">
                                <span class="text-5xl font-black italic leading-none tracking-tighter {{ $book->stock > 0 ? 'text-black' : 'text-red-600' }}">
                                    {{ $book->stock }}
                                </span>
                                <span class="text-xs font-black uppercase italic text-zinc-300">/ Units</span>
                            </div>
                        </div>
                        <span class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-400 mt-1">
                            {{ $book->stock > 0 ? 'Archive Availability' : 'System Depleted' }}
                        </span>
                    </div>
                </div>
                
                <h1 class="text-4xl font-black italic leading-[0.85] tracking-tighter uppercase mb-6 text-black">
                    {{ $book->title }}
                </h1>
                
                <p class="text-xl font-bold text-zinc-400 italic mb-12 border-l-4 border-zinc-100 pl-5">
                    Authorized by <span class="text-zinc-600">{{ $book->author }}</span>
                </p>
                
                <div class="space-y-5">
                    <h3 class="text-[15px] font-black uppercase tracking-[0.4em] text-zinc-300 flex items-center gap-4">
                        <span>Synopsis</span>
                        <div class="h-[1px] flex-1 bg-zinc-100"></div>
                    </h3>
                    <p class="text-zinc-500 text-lg leading-relaxed italic font-medium max-w-2xl">
                        {{ $book->synopsis ?? 'Data description is currently encrypted or unavailable.' }}
                    </p>
                </div>
            </div>

            {{-- 3. ACTION SECTION --}}
            <div class="mt-20">
                @if($hasActiveTransaction)
                    <div class="w-full bg-orange-50 text-orange-500 py-7 rounded-full font-black text-sm italic uppercase tracking-[0.4em] text-center border-2 border-dashed border-orange-200 shadow-inner">
                        Active Transaction Detected
                    </div>
                    <p class="text-[10px] text-center mt-4 font-bold text-orange-400 italic uppercase">Anda sedang meminjam buku ini</p>
                
                @elseif($book->stock > 0)
                    <form action="{{ route('user.borrow', $book->id) }}" method="POST" id="borrow-form">
                        @csrf
                        <button type="button" onclick="confirmBorrow()" class="group relative w-full bg-black text-white py-7 rounded-full overflow-hidden transition-all hover:shadow-[0_25px_50px_rgba(0,0,0,0.3)] hover:-translate-y-1">
                            <div class="absolute inset-0 bg-zinc-800 translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>
                            <span class="relative font-black text-sm italic uppercase tracking-[0.5em]">
                                Request borrow
                            </span>
                        </button>
                    </form>
                
                @else
                    <div class="w-full bg-zinc-50 text-zinc-300 py-7 rounded-full font-black text-sm italic uppercase tracking-[0.4em] text-center border-2 border-dashed border-zinc-200">
                        Out of Stock // Access Denied
                    </div>
                @endif
                
                <div class="mt-8 flex items-center justify-center gap-4">
                    <div class="h-[1px] w-8 bg-zinc-100"></div>
                    <p class="text-[9px] font-bold text-zinc-400 uppercase tracking-[0.3em] italic">
                        Physical asset collection required at library Zen
                    </p>
                    <div class="h-[1px] w-8 bg-zinc-100"></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT NOTIFIKASI --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmBorrow() {
        Swal.fire({
            title: 'REQUEST BORROW?',
            text: "Are you sure you want to request this book?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#000000',
            cancelButtonColor: '#71717a',
            confirmButtonText: 'YES, REQUEST',
            cancelButtonText: 'CANCEL',
            background: '#ffffff',
            color: '#000000',
            customClass: {
                title: 'font-black italic',
                confirmButton: 'rounded-full font-black italic px-6',
                cancelButton: 'rounded-full font-black italic px-6'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('borrow-form').submit();
            }
        })
    }

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'SUCCESS',
            text: "{{ session('success') }}",
            timer: 3000,
            showConfirmButton: false,
            background: '#000000',
            color: '#ffffff'
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'DENIED',
            text: "{{ session('error') }}",
            background: '#ffffff',
            color: '#ff0000'
        });
    @endif
</script>
@endsection