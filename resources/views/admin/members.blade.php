@extends('layouts.main')

@section('container')
<div class="bg-white rounded-[3rem] p-10 shadow-2xl min-h-[500px]">
    <div class="flex justify-between items-center mb-10">
        <h2 class="text-5xl font-black text-black tracking-tighter">Manage member data</h2>
        <button class="bg-[#00D95A] hover:bg-[#00C250] text-white px-8 py-3 rounded-2xl font-bold transition shadow-lg flex items-center gap-2">
            <span class="text-xl">+</span> Add member
        </button>
    </div>

    <div class="overflow-hidden">
        <table class="w-full text-left border-separate border-spacing-y-4">
            <thead>
                <tr class="text-zinc-400 text-sm font-black uppercase tracking-[0.2em]">
                    <th class="px-6 pb-4">NO</th>
                    <th class="px-6 pb-4">NAME</th>
                    <th class="px-6 pb-4">EMAIL</th>
                    <th class="px-6 pb-4 text-center">ACTION</th>
                </tr>
            </thead>
            <tbody class="text-black font-bold text-2xl italic tracking-tighter">
                @forelse ($members as $index => $member)
                <tr class="group hover:bg-zinc-50 transition-all duration-300">
                    <td class="px-6 py-4">{{ $index + 1 }}</td>
                    <td class="px-6 py-4">{{ $member->name }}</td>
                    <td class="px-6 py-4 lowercase">{{ $member->email }}</td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center gap-6">
                            <button class="text-zinc-300 hover:text-black transition uppercase text-xs font-black italic underline tracking-widest">EDIT</button>
                            <button class="text-zinc-300 hover:text-red-600 transition uppercase text-xs font-black italic underline tracking-widest">DELETE</button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-20 text-zinc-300 italic">No members found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection