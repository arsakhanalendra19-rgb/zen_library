@extends('layouts.main')

@section('container')
{{-- HEADER: Clean & Bright (White Text for Metal BG) --}}
<div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
    <div class="flex flex-col md:flex-row md:items-center gap-6">
        <div>
            <h1 class="text-5xl lg:text-4xl font-black text-white italic tracking-tighter uppercase leading-none drop-shadow-md">
                MANAGE <span class="text-white/60">COLLECTION</span>
            </h1>
        </div>

        {{-- SEARCH BAR: Minimalist Light Style --}}
        <form action="{{ route('books.index') }}" method="GET" class="relative group mt-2 md:mt-0">
            <input type="text" name="search" value="{{ request('search') }}" 
                placeholder="Search titles or categories..." 
                class="bg-white/80 backdrop-blur-md border border-white/20 text-black text-[11px] rounded-xl py-4 pl-12 pr-6 w-full md:w-72 focus:outline-none focus:bg-white focus:ring-2 focus:ring-black/20 transition-all placeholder:text-zinc-500 font-bold italic tracking-wide shadow-lg">
            
            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-zinc-500 group-focus-within:text-black transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </form>
    </div>

    {{-- ADD BUTTON: Bold Contrast --}}
    <a href="{{ route('books.create') }}" class="inline-flex items-center justify-center gap-3 bg-black hover:bg-zinc-800 text-white px-8 py-4 rounded-full font-black italic text-[10px] tracking-widest transition-all duration-300 shadow-xl hover:shadow-none hover:translate-y-1">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
        </svg>
        <span>ADD COLLECTION</span>
    </a>
</div>

{{-- JIKA HASIL KOSONG PADA PENCARIAN --}}
@if(request('search') && $books->isEmpty())
    <div class="text-center py-24 bg-white/50 backdrop-blur-md rounded-[2.5rem] border border-white/20 mb-8 shadow-xl">
        <p class="text-black italic uppercase tracking-[0.3em] text-[11px] font-black">
            No records found for "<span class="text-red-500">{{ request('search') }}</span>"
        </p>
        <a href="{{ route('books.index') }}" class="text-zinc-500 text-[9px] font-black uppercase mt-6 inline-block underline underline-offset-4 tracking-widest hover:text-black transition-colors">
            Clear Search
        </a>
    </div>
@endif

{{-- TABLE CARD: Elegant White --}}
<div class="bg-white border border-zinc-100 rounded-[2.5rem] overflow-hidden shadow-2xl">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-zinc-50 border-b border-zinc-100">
                    <th class="px-8 py-5 text-[9px] font-black text-zinc-500 uppercase tracking-[0.2em] italic">Preview</th>
                    <th class="py-5 text-[9px] font-black text-zinc-500 uppercase tracking-[0.2em] italic">Book Details</th>
                    <th class="py-5 text-[9px] font-black text-zinc-500 uppercase tracking-[0.2em] text-center italic">Stock</th>
                    <th class="px-8 py-5 text-[9px] font-black text-zinc-500 uppercase tracking-[0.2em] text-right italic">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-50">
                @forelse($books as $book)
                <tr class="group hover:bg-zinc-50/80 transition-colors">
                    {{-- Visual Cover --}}
                    <td class="px-8 py-5">
                        <div class="w-12 h-16 bg-zinc-100 rounded-xl overflow-hidden border border-zinc-200 shadow-sm group-hover:border-zinc-400 group-hover:shadow-md transition-all">
                            @if($book->cover)
                                <img src="{{ asset('storage/'.$book->cover) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-zinc-300" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"/></svg>
                                </div>
                            @endif
                        </div>
                    </td>

                    {{-- Info Buku --}}
                    <td class="py-5">
                        <div class="flex flex-col">
                            <span class="text-sm font-black text-black uppercase tracking-tight leading-tight italic group-hover:text-zinc-600 transition-colors">{{ $book->title }}</span>
                            <span class="text-[10px] text-zinc-400 font-bold mt-1 uppercase tracking-[0.2em] italic">{{ $book->category }}</span>
                        </div>
                    </td>

                    {{-- Stock --}}
                    <td class="py-5 text-center">
                        <span class="text-base font-black text-black italic">{{ $book->stock }}</span>
                        <span class="text-[9px] text-zinc-400 block uppercase font-black tracking-widest mt-0.5">Units</span>
                    </td>

                    {{-- Actions --}}
                    <td class="px-8 py-5">
                        <div class="flex justify-end gap-3">
                            <a href="{{ route('books.edit', $book->id) }}" class="p-2.5 text-zinc-400 hover:text-black hover:bg-zinc-100 transition-all rounded-xl border border-transparent">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </a>
                            
                            <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="delete-form m-0">
                                @csrf 
                                @method('DELETE')
                                <button type="button" class="p-2.5 text-zinc-400 hover:text-red-500 hover:bg-red-50 transition-all rounded-xl border border-transparent btn-delete">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-20 text-center text-zinc-300 text-[11px] font-black uppercase tracking-[0.5em] italic">
                        No Archive Found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if($books->hasPages())
    <div class="px-8 py-5 border-t border-zinc-100 bg-white">
        {{ $books->links() }}
    </div>
    @endif

    {{-- FOOTER: Clean Version --}}
    <div class="px-8 py-6 bg-zinc-50 border-t border-zinc-100 flex justify-between items-center text-[10px] font-black text-zinc-400 uppercase tracking-widest italic">
        <span>Displaying {{ $books->firstItem() ?? 0 }}-{{ $books->lastItem() ?? 0 }} of {{ $books->total() }} Records</span>
        <div class="flex gap-6">
            <span class="flex items-center gap-2 text-zinc-500"><span class="w-1.5 h-1.5 bg-black rounded-full"></span> Data Secured</span>
            <span class="flex items-center gap-2 text-zinc-400"><span class="w-1.5 h-1.5 bg-zinc-300 rounded-full"></span> Active List</span>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function(e) {
            const form = this.closest('.delete-form');
            
            Swal.fire({
                title: 'DELETE RECORD?',
                text: "This action will permanently remove this item.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#000000',
                cancelButtonColor: '#f4f4f5',
                confirmButtonText: 'CONFIRM',
                cancelButtonText: 'CANCEL',
                background: '#ffffff',
                color: '#000000',
                customClass: {
                    popup: 'rounded-[2.5rem] border border-zinc-100 shadow-2xl',
                    confirmButton: 'rounded-xl font-black italic text-[10px] px-8 py-3 tracking-widest uppercase',
                    cancelButton: 'rounded-xl font-black italic text-[10px] px-8 py-3 tracking-widest uppercase text-zinc-400'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'SUCCESS',
            text: "{{ session('success') }}",
            background: '#ffffff',
            color: '#000000',
            showConfirmButton: false,
            timer: 2000,
            customClass: {
                popup: 'rounded-[2.5rem] border border-zinc-100 shadow-2xl text-[10px] font-black'
            }
        });
    @endif
</script>
@endsection