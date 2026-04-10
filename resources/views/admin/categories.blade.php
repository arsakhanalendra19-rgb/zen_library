@extends('layouts.main')

@section('container')
<div class="p-4 md:p-8">
    
    {{-- HEADER: Clean & Bold --}}
    <div class="mb-10 text-white">
        <h1 class="text-4xl font-black italic tracking-tighter uppercase leading-none">
            Category <span class="text-zinc-300">Management</span>
        </h1>
        <p class="text-white/80 font-bold text-[10px] tracking-[0.2em] uppercase mt-3 italic">
            Organize and structure your library collection
        </p>
    </div>

    <div class="flex flex-col lg:flex-row gap-8 items-start">
        
        {{-- LEFT: FORM INPUT (Compact Card) --}}
        <div class="w-full lg:w-[350px] shrink-0">
            <div class="bg-white border border-zinc-100 rounded-[2.5rem] p-8 shadow-xl">
                <h2 class="text-black font-black uppercase italic tracking-widest text-[9px] mb-6 flex items-center gap-3">
                    <span class="w-2 h-2 bg-black rounded-full animate-pulse"></span>
                    Create New Entry
                </h2>

                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-[8px] font-black uppercase tracking-[0.2em] text-zinc-500 mb-2 ml-2">Category Name</label>
                        <input type="text" name="name" required placeholder="E.G. PHILOSOPHY" 
                            class="w-full bg-zinc-50 border border-zinc-200 rounded-2xl py-4 px-6 text-[11px] font-bold uppercase tracking-widest text-black focus:outline-none focus:ring-1 focus:ring-black/10 transition-all placeholder:text-zinc-400 italic">
                    </div>

                    <button type="submit" class="w-full bg-black text-white py-5 rounded-full font-black text-[10px] uppercase italic tracking-[0.3em] hover:bg-zinc-800 transition-all active:scale-95 shadow-lg shadow-black/10">
                        Add Category
                    </button>
                </form>
            </div>
        </div>

        {{-- RIGHT: TABLE LIST (Clean White) --}}
        <div class="flex-1 w-full">
            <div class="bg-white border border-zinc-100 rounded-[2.5rem] overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-zinc-50 border-b border-zinc-100">
                                <th class="px-8 py-5 text-[9px] font-black text-zinc-600 uppercase tracking-[0.3em] italic">Indexed Categories</th>
                                <th class="px-8 py-5 text-[9px] font-black text-zinc-600 uppercase tracking-[0.3em] italic text-right">Control</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-50">
                            @forelse($categories as $category)
                            <tr class="group hover:bg-zinc-50/50 transition-all">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <span class="text-zinc-400 font-black italic group-hover:text-zinc-600 transition text-xs">
                                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <span class="text-black font-black italic uppercase tracking-widest text-sm group-hover:text-zinc-600 transition">
                                            {{ $category->name }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline-block">
                                        @csrf @method('DELETE')
                                        <button class="text-[9px] font-black text-zinc-400 hover:text-red-500 uppercase italic tracking-widest transition-all hover:scale-105">
                                            [ Remove ]
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="px-8 py-20 text-center text-zinc-500 text-[10px] font-black uppercase tracking-[0.5em] italic">
                                    No categories found
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- FOOTER --}}
                <div class="px-8 py-4 bg-zinc-50 flex justify-between items-center text-[9px] font-black text-zinc-500 uppercase tracking-widest italic border-t border-zinc-100">
                    <span>Total Archive: {{ $categories->count() }}</span>
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 bg-black rounded-full"></span>
                        <span>System Live</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection