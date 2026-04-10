@extends('layouts.main')

@section('container')
<div class="max-w-3xl mx-auto bg-white rounded-lg shadow-2xl overflow-hidden mt-10">
    <div class="p-6 bg-zinc-100 border-b border-zinc-200">
        <h2 class="text-2xl font-bold text-black italic font-serif">Add New Book to Zone</h2>
    </div>

    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6 text-black">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="col-span-2">
                <label class="block text-sm font-bold uppercase tracking-wider mb-2">Book Title</label>
                <input type="text" name="title" class="w-full border-2 border-zinc-200 rounded-md p-3 focus:border-black outline-none transition" placeholder="Enter book title..." required>
            </div>

            <div>
                <label class="block text-sm font-bold uppercase tracking-wider mb-2">Author</label>
                <input type="text" name="author" class="w-full border-2 border-zinc-200 rounded-md p-3 focus:border-black outline-none transition" placeholder="Author name" required>
            </div>

            <div>
                <label class="block text-sm font-bold uppercase tracking-wider mb-2">Category</label>
                <select name="category" class="w-full border-2 border-zinc-200 rounded-md p-3 focus:border-black outline-none transition">
                    <option value="RPL">RPL</option>
                    <option value="TKJ">TKJ</option>
                    <option value="NON-FIKSI">NON-FIKSI</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold uppercase tracking-wider mb-2">Stock</label>
                <input type="number" name="stock" class="w-full border-2 border-zinc-200 rounded-md p-3 focus:border-black outline-none transition" placeholder="0" required>
            </div>

            <div>
                <label class="block text-sm font-bold uppercase tracking-wider mb-2">Cover Image</label>
                <input type="file" name="cover" class="w-full text-sm text-zinc-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-black file:text-white hover:file:bg-zinc-800">
            </div>
        </div>

        <div class="flex justify-end pt-6 gap-4">
            <a href="{{ route('books.index') }}" class="px-6 py-3 text-zinc-400 hover:text-black transition uppercase text-xs font-bold tracking-widest">Cancel</a>
            <button type="submit" class="bg-black text-white px-10 py-3 rounded-md hover:bg-zinc-800 transition uppercase text-xs font-bold tracking-[0.2em] shadow-lg">
                Save to Database
            </button>
        </div>
    </form>
</div>
@endsection