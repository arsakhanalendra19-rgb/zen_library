@extends('layouts.main')

@section('container')
{{-- 1. HEADER SECTION --}}
<div class="mb-12 flex flex-col md:flex-row justify-between items-start md:items-end border-b border-white/10 pb-10">
    <div class="mb-6 md:mb-0">
        <h1 class="text-5xl font-black text-white italic tracking-tighter uppercase leading-none">
            Library <span class="text-black/60">Catalog</span>
        </h1>
      
    </div>
    
    <div class="text-right">

        <p class="text-white font-black italic text-sm uppercase tracking-tighter">{{ date('D, d M Y') }}</p>
    </div>
</div>

{{-- 3. FILTER & SORT --}}
<div class="flex flex-col md:flex-row items-center justify-between gap-6 mb-10">
    <div class="flex items-center gap-3 overflow-x-auto no-scrollbar w-full md:w-auto pb-2">
        <a href="{{ route('user.explore') }}" 
           class="whitespace-nowrap px-6 py-2.5 rounded-full text-[10px] font-black uppercase italic tracking-widest transition-all 
           {{ !request('category') ? 'bg-white text-black shadow-[0_0_20px_rgba(255,255,255,0.2)]' : 'bg-white/5 border border-white/10 text-white/50 hover:text-white' }}">
            All collection
        </a>

        @foreach($categories as $category)
            <a href="{{ route('user.explore', ['category' => $category->name, 'search' => request('search')]) }}" 
               class="whitespace-nowrap px-6 py-2.5 rounded-full text-[10px] font-black uppercase italic tracking-widest transition-all 
               {{ request('category') == $category->name ? 'bg-white text-black shadow-[0_0_20px_rgba(255,255,255,0.2)]' : 'bg-white/5 border border-white/10 text-white/50 hover:text-white hover:bg-white/10' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <div class="flex items-center gap-4 w-full md:w-auto border-t md:border-t-0 border-white/5 pt-4 md:pt-0">
        <span class="text-[9px] font-black text-white/20 uppercase tracking-widest italic whitespace-nowrap">Sort Analysis:</span>
        <select onchange="window.location.href=this.value" class="bg-transparent border-none text-white text-[10px] font-black uppercase italic tracking-widest focus:ring-0 cursor-pointer">
            <option value="{{ route('user.explore', ['sort' => 'latest']) }}" class="bg-zinc-900" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest Upload</option>
            <option value="{{ route('user.explore', ['sort' => 'popular']) }}" class="bg-zinc-900" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
            <option value="{{ route('user.explore', ['sort' => 'stock']) }}" class="bg-zinc-900" {{ request('sort') == 'stock' ? 'selected' : '' }}>Stock Availability</option>
        </select>
    </div>
</div>

{{-- 4. THE GRID --}}
{{-- 4. THE GRID (Adjusted to match Dashboard) --}}
@if($books->isEmpty())
    <div class="py-32 text-center border-2 border-dashed border-white/5 rounded-[3rem]">
        <h2 class="text-7xl font-black text-white/5 italic uppercase tracking-tighter">Empty Node</h2>
        <p class="text-white/40 text-[10px] font-bold uppercase tracking-[0.5em] mt-4">No records found.</p>
    </div>
@else
   <div id="books-grid" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">{{-- Gap disesuaikan jadi 6 --}}
        @foreach($books as $book)
        {{-- Card Container: Rounded disesuaikan ke [2rem] agar identik --}}
        <a href="{{ route('user.books.show', $book->id) }}" class="group bg-white rounded-[2rem] p-4 flex flex-col transition-all duration-500 shadow-xl border border-gray-100">
            
            {{-- Image Container: Aspect Ratio disesuaikan ke [3/4.5] --}}
            <div class="relative rounded-[1.5rem] overflow-hidden aspect-[3/4.5] mb-5 bg-gray-100 flex items-center justify-center shadow-inner">
                @if($book->cover)
                    <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                @else
                    <span class="text-[10px] font-black text-gray-200 uppercase italic">
                        {{ $book->category->name ?? 'General' }}
                    </span>
                @endif
                
                {{-- Hover Overlay: Detail Button --}}
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center backdrop-blur-[2px]">
                    <span class="bg-black text-white px-6 py-2.5 text-[9px] font-black uppercase tracking-widest italic rounded-full shadow-2xl border border-white/10">
                        View detail
                    </span>
                </div>
            </div>

            {{-- Info Content: Menggunakan ukuran teks Dashboard --}}
            <div class="px-1">
                <h5 class="font-black text-[12px] text-black uppercase tracking-tight truncate mb-1">
                    {{ $book->title }}
                </h5>
                <p class="text-[10px] text-gray-400 font-bold uppercase italic leading-none">
                    {{ $book->author }}
                </p>
            </div>
        </a>
        @endforeach
    </div>
    @endif
   
   
 {{-- 5. PAGINATION (LOAD MORE) --}}
<div id="pagination-container" class="mt-24 mb-10 flex flex-col items-center">
    @if($books->hasMorePages())
        <button id="load-more-btn" data-url="{{ $books->nextPageUrl() }}" 
                class="px-8 py-3 bg-white/5 border border-white/80 text-white text-[10px] font-black italic uppercase tracking-widest rounded-full hover:bg-white hover:text-black transition-all shadow-[0_0_15px_rgba(255,255,255,0.05)] hover:shadow-[0_0_20px_rgba(255,255,255,0.3)]">
            Load More Archives
        </button>
    @endif
    
    <p id="end-message" class="{{ $books->hasMorePages() ? 'hidden' : '' }} mt-4 text-[9px] font-black text-white/20 uppercase tracking-[0.4em]">
        End of Archive Node
    </p>
</div>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    .pagination svg { width: 1.5rem; display: inline; }
    .pagination span, .pagination a { 
        background-color: transparent !important; 
        color: white !important; 
        border: none !important; 
        font-weight: 900 !important;
        font-style: italic !important;
        text-transform: uppercase !important;
        font-size: 10px !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Jalankan event listener ke container pagination (Event Delegation)
    const paginationContainer = document.getElementById('pagination-container');
    const booksGrid = document.getElementById('books-grid');

    if (paginationContainer && booksGrid) {
        paginationContainer.addEventListener('click', async function(e) {
            // Cek apakah yang diklik adalah tombol Load More
            if (e.target && e.target.id === 'load-more-btn') {
                const btn = e.target;
                const url = btn.getAttribute('data-url');
                
                // Ubah state tombol jadi loading
                const originalText = btn.innerHTML;
                btn.innerHTML = 'EXTRACTING DATA...';
                btn.classList.add('animate-pulse', 'pointer-events-none', 'opacity-50');
                
                try {
                    // Fetch halaman selanjutnya
                    const response = await fetch(url, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const htmlString = await response.text();
                    
                    // Parse HTML yang didapat dari server
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(htmlString, 'text/html');
                    
                    // Ambil isi grid buku yang baru
                    const newBooks = doc.getElementById('books-grid').innerHTML;
                    
                    // Masukkan buku baru ke grid yang ada di layar (smooth append)
                    booksGrid.insertAdjacentHTML('beforeend', newBooks);
                    
                    // Cek apakah di halaman baru tersebut masih ada tombol Load More
                    const newBtn = doc.getElementById('load-more-btn');
                    
                    if (newBtn) {
                        // Jika masih ada halaman berikutnya, update URL di tombol
                        btn.setAttribute('data-url', newBtn.getAttribute('data-url'));
                        btn.innerHTML = originalText;
                        btn.classList.remove('animate-pulse', 'pointer-events-none', 'opacity-50');
                    } else {
                        // Jika sudah tidak ada halaman, hapus tombol dan tampilkan pesan END
                        btn.remove();
                        document.getElementById('end-message').classList.remove('hidden');
                    }
                    
                } catch (error) {
                    console.error('Node extraction failed:', error);
                    btn.innerHTML = 'ERROR. TRY AGAIN';
                    btn.classList.remove('animate-pulse', 'pointer-events-none', 'opacity-50');
                }
            }
        });
    }
});
</script>

@endsection