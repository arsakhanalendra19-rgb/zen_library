@extends('layouts.main')

@section('container')
<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white tracking-tight italic uppercase">
            Edit <span class="text-white">book</span>
        </h1>
    </div>

    <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data" 
          class="bg-white rounded-[2.5rem] p-10 space-y-6 shadow-2xl">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            {{-- 01. TITLE --}}
            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-black/30 mb-2 italic"> Book Title</label>
                <input type="text" name="title" value="{{ $book->title }}" 
                       class="w-full bg-zinc-100 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-black transition-all uppercase" required>
            </div>

            {{-- 02. AUTHOR --}}
            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-black/30 mb-2 italic"> Primary Author</label>
                <input type="text" name="author" value="{{ $book->author }}" 
                       class="w-full bg-zinc-100 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-black transition-all uppercase" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                {{-- 03. STOCK --}}
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-black/30 mb-2 italic"> Stock Units</label>
                    <input type="number" name="stock" value="{{ $book->stock }}" 
                           class="w-full bg-zinc-100 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-black transition-all" required>
                </div>
                {{-- 04. CATEGORY --}}
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-black/30 mb-2 italic"> Classification</label>
                    <select name="category" class="w-full bg-zinc-100 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-black outline-none uppercase">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->name }}" {{ $book->category == $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- 05. SYNOPSIS --}}
            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-black/30 mb-2 italic"> Synopsis / Abstract</label>
                <textarea name="synopsis" rows="5" 
                          class="w-full bg-zinc-100 border-none rounded-2xl px-6 py-4 text-sm font-medium focus:ring-2 focus:ring-black transition-all italic resize-none" 
                          placeholder="UPDATE ASSET DESCRIPTION...">{{ $book->synopsis }}</textarea>
            </div>

            {{-- 06. COVER PREVIEW --}}
            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-black/30 mb-3 italic"> Update Visual (Optional)</label>
                
                <div class="flex items-center gap-6 bg-zinc-50 p-4 rounded-2xl border border-zinc-100">
                    <div class="shrink-0">
                        @if($book->cover)
                            <img id="cover-preview" src="{{ asset('storage/' . $book->cover) }}" alt="Cover Preview" class="w-20 h-28 object-cover rounded-xl shadow-md border border-zinc-200 transition-all">
                        @else
                            <img id="cover-preview" src="" alt="Cover Preview" class="w-20 h-28 object-cover rounded-xl shadow-md border border-zinc-200 hidden transition-all">
                        @endif
                    </div>

                    <div class="w-full">
                        <input type="file" name="cover" id="cover-input" accept="image/*"
                               class="w-full text-xs text-zinc-400 file:mr-4 file:py-3 file:px-6 file:rounded-full file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-black file:text-white hover:file:bg-zinc-800 transition-all cursor-pointer">
                        <p class="mt-2 text-[9px] text-zinc-400 uppercase italic">* Select a new file to overwrite current cover.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ACTION BUTTONS --}}
        <div class="pt-6 flex gap-3">
            <button type="submit" class="flex-1 bg-black text-white py-5 rounded-2xl font-black text-[11px] uppercase tracking-[0.2em] italic hover:bg-zinc-800 transition-all shadow-lg">
                Overwrite Records
            </button>
            <a href="{{ route('books.index') }}" class="px-8 py-5 bg-zinc-100 text-black/40 rounded-2xl font-black text-[11px] uppercase tracking-[0.2em] italic hover:bg-zinc-200 transition-all text-center">
                Abort
            </a>
        </div>
    </form>
</div>

{{-- SCRIPT DI DALAM SECTION AGAR JALAN --}}
<script>
    const coverInput = document.getElementById('cover-input');
    const coverPreview = document.getElementById('cover-preview');

    coverInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                coverPreview.src = e.target.result;
                coverPreview.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection