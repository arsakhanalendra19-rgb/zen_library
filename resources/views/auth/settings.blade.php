@extends('layouts.main')

@section('container')
<div class="max-w-6xl mx-auto">
    {{-- HEADER --}}
    <div class="mb-10 text-white">
        <h1 class="text-5xl font-black italic tracking-tighter uppercase leading-none">
            Account <span class="text-zinc-300">Settings</span>
        </h1>
        <p class="text-white/80 font-bold text-[10px] tracking-[0.3em] uppercase mt-3 italic">
            Personalize your identity and secure your access
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
        
        {{-- CARD 1: PROFILE INFORMATION --}}
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-black/5 border border-zinc-100 overflow-hidden flex flex-col">
            <div class="bg-zinc-50 border-b border-zinc-100 p-8 flex items-center justify-between">
                <h3 class="text-black font-black italic uppercase tracking-widest text-[11px] flex items-center gap-3">
                    <span class="w-2 h-2 bg-black rounded-full"></span>
                    Profile Information
                </h3>
                <span class="text-[9px] font-black text-zinc-400 uppercase tracking-widest italic">THE PERSONA</span>
            </div>
            
            <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" class="p-10 space-y-8 flex-1">
                @csrf
                @method('PUT')

                @if(session('success_profile'))
                    <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-6 py-4 rounded-2xl text-[10px] font-black uppercase italic tracking-widest animate-pulse">
                        ✓ {{ session('success_profile') }}
                    </div>
                @endif

                {{-- AVATAR UPLOAD --}}
                <div class="flex items-center gap-8 p-6 bg-zinc-50 rounded-[2rem] border border-zinc-100">
                    <div class="relative group">
                        <div class="w-24 h-24 bg-black rounded-full overflow-hidden border-4 border-white shadow-xl transition-transform group-hover:scale-105">
                            @if(auth()->user()->avatar)
                                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" class="w-full h-full object-cover" id="preview-avatar">
                            @else
                                <div id="placeholder-avatar" class="w-full h-full flex items-center justify-center text-white text-3xl font-black italic uppercase">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                                <img src="" class="w-full h-full object-cover hidden" id="preview-avatar">
                            @endif
                        </div>
                    </div>
                    <div class="flex-1">
                        <label class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-600 block mb-3 italic">Profile Image</label>
                        <input type="file" name="avatar" accept="image/*" onchange="previewImage(this)"
                            class="text-[9px] text-zinc-600 font-bold file:mr-4 file:py-2 file:px-6 file:rounded-full file:border-0 file:text-[9px] file:font-black file:uppercase file:bg-black file:text-white hover:file:bg-zinc-800 file:transition-all cursor-pointer">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-600 ml-4 italic">Full Name</label>
                    <input type="text" name="name" value="{{ auth()->user()->name }}" 
                        class="w-full bg-zinc-50 border border-zinc-200 rounded-2xl py-5 px-8 text-[13px] font-bold text-black focus:ring-1 focus:ring-black focus:bg-white transition-all outline-none">
                </div>

                <div class="space-y-2">
                    <label class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-600 ml-4 italic">Email Address</label>
                    <input type="email" name="email" value="{{ auth()->user()->email }}" 
                        class="w-full bg-zinc-50 border border-zinc-200 rounded-2xl py-5 px-8 text-[13px] font-bold text-black focus:ring-1 focus:ring-black focus:bg-white transition-all outline-none">
                </div>

                <input type="hidden" name="update_type" value="profile">
                <button type="submit" class="w-full bg-black text-white font-black italic uppercase py-5 rounded-2xl hover:bg-zinc-800 transition-all tracking-[0.3em] text-[10px] shadow-xl shadow-black/10 active:scale-[0.98] mt-4">
                    Update Profile
                </button>
            </form>
        </div>

        {{-- CARD 2: SECURITY & PASSWORD --}}
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-black/5 border border-zinc-100 overflow-hidden flex flex-col">
            <div class="bg-zinc-950 p-8 flex items-center justify-between">
                <h3 class="text-white font-black italic uppercase tracking-widest text-[11px] flex items-center gap-3">
                    <span class="w-2 h-2 bg-red-500 rounded-full"></span>
                    Security & Password
                </h3>
                <span class="text-[9px] font-black text-zinc-500 uppercase tracking-widest italic">Encrypted</span>
            </div>

            <form action="{{ route('settings.update') }}" method="POST" class="p-10 space-y-6 flex-1">
                @csrf
                @method('PUT')

                @if(session('success_password'))
                    <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-6 py-4 rounded-2xl text-[10px] font-black uppercase italic tracking-widest">
                        ✓ {{ session('success_password') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-zinc-50 border border-red-100 text-red-500 px-6 py-4 rounded-2xl text-[9px] font-black uppercase italic tracking-[0.1em]">
                        <ul class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>— {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

           {{-- Current Password --}}
<div class="space-y-2">
    <label class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-600 ml-4 italic">Current Password</label>
    <div class="relative group">
      <input type="password" name="current_password" id="current_password" placeholder="••••••••" required
    class="w-full bg-zinc-50 border border-zinc-200 rounded-2xl py-5 pl-8 pr-16 text-[13px] font-bold focus:ring-1 focus:ring-red-500 focus:bg-white transition-all outline-none placeholder:text-zinc-400">
        <button type="button" onclick="togglePassword('current_password', this)" class="absolute right-6 top-1/2 -translate-y-1/2 opacity-30 hover:opacity-100 transition-opacity">
            <img src="https://img.icons8.com/material-rounded/20/000000/visible.png" class="eye-icon">
        </button>
    </div>
</div>

<div class="h-[1px] bg-zinc-100 my-2"></div>

{{-- New Password --}}
<div class="space-y-2">
    <label class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-600 ml-4 italic">New Password</label>
    <div class="relative group">
    <input type="password" name="current_password" id="current_password" placeholder="••••••••" required
    class="w-full bg-zinc-50 border border-zinc-200 rounded-2xl py-5 pl-8 pr-16 text-[13px] font-bold focus:ring-1 focus:ring-red-500 focus:bg-white transition-all outline-none placeholder:text-zinc-400">
        <button type="button" onclick="togglePassword('new_password', this)" class="absolute right-6 top-1/2 -translate-y-1/2 opacity-30 hover:opacity-100 transition-opacity">
            <img src="https://img.icons8.com/material-rounded/20/000000/visible.png" class="eye-icon">
        </button>
    </div>
</div>

{{-- Confirm New Password --}}
<div class="space-y-2">
    <label class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-600 ml-4 italic">Confirm New Password</label>
    <div class="relative group">
      <input type="password" name="new_password_confirmation" id="new_password_confirmation" placeholder="••••••••"
    class="w-full bg-zinc-50 border border-zinc-200 rounded-2xl py-5 pl-8 pr-16 text-[13px] font-bold focus:ring-1 focus:ring-black focus:bg-white transition-all outline-none placeholder:text-zinc-400">
        <button type="button" onclick="togglePassword('new_password_confirmation', this)" class="absolute right-6 top-1/2 -translate-y-1/2 opacity-30 hover:opacity-100 transition-opacity">
            <img src="https://img.icons8.com/material-rounded/20/000000/visible.png" class="eye-icon">
        </button>
    </div>
</div>

                <input type="hidden" name="update_type" value="password">
                <button type="submit" class="w-full bg-zinc-200 text-zinc-700 font-black italic uppercase py-5 rounded-2xl hover:bg-black hover:text-white transition-all tracking-[0.3em] text-[10px] active:scale-[0.98] mt-4">
                    Update 
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('preview-avatar');
                const placeholder = document.getElementById('placeholder-avatar');
                
                if(preview) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                if(placeholder) {
                    placeholder.classList.add('hidden');
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

 function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    const icon = button.querySelector('.eye-icon');
    
    if (input.type === "password") {
        input.type = "text";
        // Menggunakan icon mata terbuka yang lebih clean
        icon.src = "https://img.icons8.com/material-rounded/20/000000/eye-checked.png"; 
        button.classList.add('opacity-100');
    } else {
        input.type = "password";
        icon.src = "https://img.icons8.com/material-rounded/20/000000/visible.png";
        button.classList.remove('opacity-100');
    }
}
</script>
@endsection