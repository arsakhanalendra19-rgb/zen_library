@extends('layouts.main')

@section('container')
<div class="bg-[#F3F4F6] rounded-[2rem] p-10 shadow-2xl min-h-[600px]">
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-4xl font-extrabold text-black tracking-tight">Manage book data</h2>
        <a href="{{ route('books.create') }}" class="bg-[#00D95A] hover:bg-[#00C250] text-white px-8 py-3 rounded-xl font-bold transition shadow-[0_10px_20px_rgba(0,217,90,0.3)]">
            + Add book
        </a>
    </div>

    <div class="overflow-hidden">
        <table class="w-full text-left">
            <thead>
                <tr class="text-zinc-400 text-xs font-black uppercase tracking-[0.2em] border-b-2 border-zinc-200">
                    <th class="pb-5">NO</th>
                    <th class="pb-5 text-center">COVER</th>
                    <th class="pb-5">BOOK TITLE</th>
                    <th class="pb-5">CATEGORY</th>
                    <th class="pb-5">STOCK</th>
                    <th class="pb-5 text-center">ACTION</th>
                </tr>
            </thead>
            <tbody class="text-black italic font-bold text-xl">
                @foreach($books as $index => $book)
                <tr class="border-b border-zinc-100 group">
                    <td class="py-6">{{ $index + 1 }}</td>
                    <td class="py-6">
                        <div class="flex justify-center">
                            @if($book->cover)
                                <img src="{{ asset('storage/'.$book->cover) }}" class="h-24 w-16 object-cover rounded-lg shadow-xl border border-zinc-200">
                            @else
                                <div class="h-24 w-16 bg-zinc-200 rounded-lg animate-pulse"></div>
                            @endif
                        </div>
                    </td>
                    <td class="py-6 tracking-tighter">{{ $book->title }}</td>
                    <td class="py-6 uppercase text-sm font-black">{{ $book->category }}</td>
                    <td class="py-6">{{ $book->stock }}</td>
                    <td class="py-6">
                        <div class="flex justify-center gap-4">
                            <button class="text-zinc-300 hover:text-black transition uppercase text-xs font-black italic underline">Edit</button>
                            <form action="{{ route('books.destroy', $book->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="text-zinc-300 hover:text-red-600 transition uppercase text-xs font-black italic underline">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection