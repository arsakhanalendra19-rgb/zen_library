@extends('layouts.main')

@section('container')
{{-- HEADER TITLE & SEARCH BAR --}}
<div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
    <div>
        <h1 class="text-5xl lg:text-6xl font-black text-white italic tracking-tighter uppercase leading-none drop-shadow-md">
            ACTIVE <span class="text-white/60">MEMBERS</span>
        </h1>
        <p class="text-white/80 font-bold text-[10px] tracking-[0.2em] uppercase mt-3 italic drop-shadow-sm">
            Directory of students registered in the community
        </p>
    </div>

    {{-- SEARCH BAR: Minimalist Light Style --}}
    <form action="{{ route('admin.members.index') }}" method="GET" class="relative group mt-2 md:mt-0">
        <input type="text" name="search" value="{{ request('search') }}" 
            placeholder="Search members..." 
            class="bg-white/80 backdrop-blur-md border border-white/20 text-black text-[11px] rounded-xl py-4 pl-12 pr-6 w-full md:w-72 focus:outline-none focus:bg-white focus:ring-2 focus:ring-black/20 transition-all placeholder:text-zinc-500 font-bold italic tracking-wide shadow-lg">
        
        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-zinc-500 group-focus-within:text-black transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
    </form>
</div>

{{-- JIKA HASIL PENCARIAN KOSONG --}}
@if(request('search') && $members->isEmpty())
    <div class="text-center py-24 bg-white/50 backdrop-blur-md rounded-[2.5rem] border border-white/20 mb-8 shadow-xl">
        <p class="text-black italic uppercase tracking-[0.3em] text-[11px] font-black">
            No members found for "<span class="text-red-500">{{ request('search') }}</span>"
        </p>
        <a href="{{ route('admin.members.index') }}" class="text-zinc-500 text-[9px] font-black uppercase mt-6 inline-block underline underline-offset-4 tracking-widest hover:text-black transition-colors">
            Clear Search
        </a>
    </div>
@endif

{{-- TABLE CARD --}}
<div class="bg-white border border-zinc-100 rounded-[2.5rem] overflow-hidden shadow-xl">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-zinc-50 border-b border-zinc-100">
                    <th class="px-8 py-5 text-[9px] font-black text-zinc-500 uppercase tracking-[0.2em] italic">No</th>
                    <th class="py-5 text-[9px] font-black text-zinc-500 uppercase tracking-[0.2em] italic">Member Name</th>
                    <th class="py-5 text-[9px] font-black text-zinc-500 uppercase tracking-[0.2em] italic">Email Address</th>
                    <th class="py-5 text-[9px] font-black text-zinc-500 uppercase tracking-[0.2em] italic">Registration Date</th>
                    <th class="px-8 py-5 text-[9px] font-black text-zinc-500 uppercase tracking-[0.2em] text-center italic">Manage</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-50">
                @forelse($members as $member)
                <tr class="group hover:bg-zinc-50/50 transition-colors">
                    <td class="px-8 py-5 text-sm font-black text-zinc-400 italic">
                        {{ str_pad($loop->iteration + ($members->currentPage() - 1) * $members->perPage(), 2, '0', STR_PAD_LEFT) }}
                    </td>
                    
                    <td class="py-5">
                        <span class="text-base font-black text-black uppercase tracking-tight italic group-hover:text-zinc-600 transition-colors">
                            {{ $member->name }}
                        </span>
                    </td>
                    
                    <td class="py-5">
                        <span class="text-[11px] text-zinc-500 font-black uppercase tracking-widest italic">
                            {{ $member->email }}
                        </span>
                    </td>
                    
                    <td class="py-5">
                        <span class="text-[10px] text-zinc-500 font-black uppercase tracking-widest italic">
                            {{ $member->created_at->format('d M Y') }}
                        </span>
                    </td>
                    
                    <td class="px-8 py-5 text-center">
                        <form action="{{ route('members.destroy', $member->id) }}" method="POST" class="delete-form inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn-delete flex items-center justify-center gap-2 bg-zinc-50 border border-zinc-200 hover:bg-red-50 hover:border-red-200 text-zinc-400 hover:text-red-500 px-5 py-2.5 rounded-xl transition-all w-[120px] mx-auto">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                <span class="text-[9px] font-black uppercase tracking-widest italic">Remove</span>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                {{-- Jika tidak ada data member --}}
                <tr>
                    <td colspan="5" class="py-20 text-center text-zinc-300 text-[11px] font-black uppercase tracking-[0.5em] italic">
                        No Members Found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if(method_exists($members, 'hasPages') && $members->hasPages())
    <div class="px-8 py-5 border-t border-zinc-100 bg-white">
        {{ $members->links() }}
    </div>
    @endif

    {{-- FOOTER UPDATED UNTUK PAGINATION --}}
    <div class="px-8 py-6 bg-zinc-50 border-t border-zinc-100 flex justify-between items-center text-[10px] font-black text-zinc-400 uppercase tracking-widest italic">
        <span>Displaying {{ $members->firstItem() ?? 0 }}-{{ $members->lastItem() ?? 0 }} of {{ $members->total() ?? 0 }} Users</span>
        <div class="flex gap-6">
            <span class="flex items-center gap-2 text-zinc-500">
                <span class="w-1.5 h-1.5 bg-black rounded-full animate-pulse"></span> Secure Records
            </span>
        </div>
    </div>
</div>

{{-- SCRIPT SWEETALERT --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function(e) {
            const form = this.closest('.delete-form');
            
            Swal.fire({
                title: 'REMOVE MEMBER?',
                text: "This user record will be permanently deleted from the database.",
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
</script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'SUCCESS',
        text: "The member has been removed successfully.",
        showConfirmButton: false,
        timer: 2000,
        background: '#ffffff',
        color: '#000000',
        customClass: {
            popup: 'rounded-[2.5rem] border border-zinc-100 shadow-2xl text-[10px] font-black'
        }
    });
</script>
@endif

@endsection