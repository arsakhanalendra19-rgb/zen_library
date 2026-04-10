@extends('layouts.main')

@section('container')
<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white tracking-tight italic uppercase">
            Add New <span class="text-white">book</span>
        </h1>
    </div>

    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" 
          class="bg-white rounded-[2.5rem] p-10 space-y-6 shadow-2xl">
        @csrf

        <div class="space-y-4">
            {{-- 01. TITLE --}}
            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-black/30 mb-2 italic"> Book Title</label>
                <input type="text" name="title" value="{{ old('title') }}" 
                       class="w-full bg-zinc-100 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-black transition-all uppercase" 
                       placeholder="e.g. SAPIENS: A BRIEF HISTORY" required>
            </div>

            {{-- 02. AUTHOR --}}
            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-black/30 mb-2 italic">Author</label>
                <input type="text" name="author" value="{{ old('author') }}" 
                       class="w-full bg-zinc-100 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-black transition-all uppercase" 
                       placeholder="Author Name" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                {{-- 03. STOCK --}}
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-black/30 mb-2 italic">Stock</label>
                    <input type="number" name="stock" value="{{ old('stock') }}" 
                           class="w-full bg-zinc-100 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-black transition-all" 
                           placeholder="0" required>
                </div>
                {{-- 04. CATEGORY --}}
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-black/30 mb-2 italic"> Classification</label>
                    <select name="category" class="w-full bg-zinc-100 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-black outline-none uppercase" required>
                        <option value="" disabled selected>SELECT CATEGORY</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->name }}" {{ old('category') == $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- 05. SYNOPSIS --}}
            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-black/30 mb-2 italic"> Synopsis </label>
                <textarea name="synopsis" rows="5" 
                          class="w-full bg-zinc-100 border-none rounded-2xl px-6 py-4 text-sm font-medium focus:ring-2 focus:ring-black transition-all italic resize-none" 
                          placeholder="WRITE A BRIEF OVERVIEW OF THE ASSET...">{{ old('synopsis') }}</textarea>
            </div>

            {{-- 06. COVER PREVIEW (SAMA DENGAN EDIT) --}}
            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-black/30 mb-3 italic"> Cover Visual</label>
                
                <div class="flex items-center gap-6 bg-zinc-50 p-4 rounded-2xl border border-zinc-100">
                    <div class="shrink-0">
                        {{-- Image Hidden by default sampai user pilih file --}}
                        <img id="cover-preview" src="" alt="Cover Preview" class="w-20 h-28 object-cover rounded-xl shadow-md border border-zinc-200 hidden transition-all">
                        {{-- Placeholder saat belum ada gambar --}}
                        <div id="image-placeholder" class="w-20 h-28 bg-zinc-200 rounded-xl flex items-center justify-center border-2 border-dashed border-zinc-300">
                            <svg class="w-8 h-8 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    </div>

                    <div class="w-full">
                        <input type="file" name="cover" id="cover-input" accept="image/*"
                               class="w-full text-xs text-zinc-400 file:mr-4 file:py-3 file:px-6 file:rounded-full file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-black file:text-white hover:file:bg-zinc-800 transition-all cursor-pointer" required>
                        <p class="mt-2 text-[9px] text-zinc-400 uppercase italic">* Cover Art.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ACTION BUTTONS --}}
        <div class="pt-6 flex gap-3">
            <button type="submit" class="flex-1 bg-black text-white py-5 rounded-2xl font-black text-[11px] uppercase tracking-[0.2em] italic hover:bg-zinc-800 transition-all shadow-lg">
                Inject to Database
            </button>
            <a href="{{ route('books.index') }}" class="px-8 py-5 bg-zinc-100 text-black/40 rounded-2xl font-black text-[11px] uppercase tracking-[0.2em] italic hover:bg-zinc-200 transition-all text-center">
                Discard
            </a>
        </div>
    </form>
</div>

{{-- SCRIPT LIVE PREVIEW --}}
<script>
    const coverInput = document.getElementById('cover-input');
    const coverPreview = document.getElementById('cover-preview');
    const imagePlaceholder = document.getElementById('image-placeholder');

    coverInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                coverPreview.src = e.target.result;
                coverPreview.classList.remove('hidden');
                imagePlaceholder.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection