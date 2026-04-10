<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in - ZEN Library</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Zen+Antique&family=Inter:wght@300;400;600;700;900&family=Space+Mono:ital,wght@0,400;0,700&display=swap" rel="stylesheet">

<style>
    /* Menggunakan Inter untuk font UI utama */
    body {
        font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
    }
    
    /* Class khusus untuk font Zen Antique */
    /* .font-zen {
        font-family: 'Zen Antique', serif;
    } */

    /* Font khusus elemen teknis/kecil */
    .font-mono {
        font-family: 'Space Mono', monospace;
    }

    /* Efek noise tekstur premium */
    .noise-overlay {
        position: absolute; inset: 0; pointer-events: none; z-index: 1; opacity: 0.05;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
    }

    /* Memperbaiki autofill browser agar background tidak berubah terang */
    input:-webkit-autofill,
    input:-webkit-autofill:hover, 
    input:-webkit-autofill:focus, 
    input:-webkit-autofill:active{
        -webkit-box-shadow: 0 0 0 30px #0a0a0a inset !important;
        -webkit-text-fill-color: white !important;
        transition: background-color 5000s ease-in-out 0s;
    }
</style>
</head>
<body class="bg-[#050505] text-white h-screen flex overflow-hidden selection:bg-white selection:text-black">
    
    {{-- BAGIAN KIRI: VISUAL HERO --}}
    <div class="hidden lg:flex w-1/2 relative overflow-hidden group">
        <div class="noise-overlay"></div>
         
        {{-- Gambar dengan animasi zoom pelan (Ken Burns effect) --}}
        <img src="{{ asset('img/jennie.jpeg') }}" 
             class="absolute inset-0 w-full h-full object-cover transition-transform duration-[15s] ease-out group-hover:scale-110"
             alt="Library Aesthetic">
        
        {{-- Gradasi elegan menutupi gambar agar teks terbaca --}}
        <div class="absolute inset-0 bg-gradient-to-t from-[#050505] via-black/40 to-transparent z-10"></div>
        
        {{-- Konten Teks di Kiri --}}
        <div class="relative z-20 w-full h-full flex flex-col justify-end p-20 pb-24">
            <h1 class="font-zen text-7xl lg:text-7xl font-black italic leading-[0.85] text-white drop-shadow-2xl">
                ZEN Library<span class="text-white/20 text-7xl"></span>
            </h1>
            <p class="font-mono text-xs uppercase tracking-[0.3em] text-zinc-400 mt-6 border-zinc-600 ">
                Silence the noise Read in peace
            </p>
        </div>
    </div>

    {{-- BAGIAN KANAN: FORM LOGIN --}}
    <div class="w-full lg:w-1/2 flex flex-col justify-center px-8 sm:px-16 lg:px-24 bg-[#050505] border-l border-white/5 relative z-10">
        
        {{-- Hiasan Latar (Lingkaran Glow Sangat Halus) --}}
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-white/[0.015] rounded-full blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/3"></div>

        <div class="max-w-md w-full mx-auto relative z-10">
            {{-- Header Form --}}
            <div class="mb-12">
                <h2 class="text-4xl lg:text-5xl font-black italic tracking-tighter mb-4 uppercase">Welcome back</h2>
                <div class="flex items-center gap-3">
                    <p class="font-mono text-zinc-500 font-bold text-[10px] tracking-widest uppercase">Please enter your details</p>
                </div>
            </div>

            {{-- Alert Error Global (Misal salah password) --}}
            @if(session()->has('loginError'))
                <div class="bg-red-500/10 border border-red-500/30 text-red-500 p-4 rounded-2xl text-[10px] font-bold uppercase mb-8 tracking-widest flex items-center gap-3 backdrop-blur-sm">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>{{ session('loginError') }}</span>
                </div>
            @endif
            
            {{-- Form Login Utama --}}
            <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
                @csrf 
                
                {{-- Input Email --}}
                <div class="group relative">
                    <label class="block font-sans text-xs font-bold uppercase tracking-widest text-zinc-400 mb-2 group-focus-within:text-white transition-colors">
                        Email Address
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required autofocus
                           class="w-full bg-white/[0.03] rounded-2xl py-4 px-5 text-sm font-medium text-white outline-none transition-all placeholder:text-zinc-600 placeholder:font-normal
                           @error('email') border border-red-500 focus:bg-red-500/5 focus:shadow-[0_0_20px_rgba(239,68,68,0.1)] @else border border-white/10 focus:border-white focus:bg-white/10 focus:shadow-[0_0_20px_rgba(255,255,255,0.05)] @enderror">
                    
                    {{-- Pesan Validasi Email --}}
                    @error('email')
                        <p class="text-red-500 text-[10px] font-bold uppercase tracking-widest mt-2 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

              {{-- Input Password --}}
                <div class="group relative">
                    <label class="block font-sans text-xs font-bold uppercase tracking-widest text-zinc-400 mb-2 group-focus-within:text-white transition-colors">
                        Password
                    </label>
                    <div class="relative flex items-center">
                        <input type="password" name="password" id="passwordInput" placeholder="Enter your password" required
                               class="w-full bg-white/[0.03] rounded-2xl py-4 px-5 pr-12 text-sm font-medium text-white outline-none transition-all placeholder:text-zinc-600 border border-white/10 focus:border-white focus:bg-white/10
                               @error('password') border-red-500 @enderror">
                        
                        {{-- Tombol Mata --}}
                        <button type="button" onclick="togglePassword()" class="absolute right-4 flex items-center justify-center text-zinc-500 hover:text-white transition-colors focus:outline-none">
                            <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>

                    @error('password')
                        <p class="text-red-500 text-[10px] font-bold uppercase tracking-widest mt-2 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
                
                    {{-- Pesan Validasi Password --}}
                    @error('password')
                        <p class="text-red-500 text-[10px] font-bold uppercase tracking-widest mt-2 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
                
                {{-- Opsi Bawah Input --}}
                <div class="flex items-center justify-between font-sans text-xs font-medium text-zinc-500 px-1 mt-2">
                    <label class="flex items-center cursor-pointer hover:text-white transition-colors group">
                        <input type="checkbox" name="remember" class="mr-3 w-4 h-4 accent-white bg-zinc-800 border-zinc-700 rounded cursor-pointer"> 
                        <span class="group-hover:text-white transition-colors">Remember me</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="hover:text-white transition-colors underline decoration-zinc-700 underline-offset-4 hover:decoration-white">Forgot password?</a>
                </div>

                {{-- Tombol Submit --}}
                <div class="pt-4">
                    <button type="submit" class="w-full bg-white text-black py-4 rounded-2xl hover:bg-zinc-200 transition-all transform hover:-translate-y-1 hover:shadow-[0_15px_30px_rgba(255,255,255,0.15)] group flex justify-center items-center gap-2">
                        <span class="font-bold tracking-widest uppercase text-xs">Log In</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </div>
            </form>
            
            {{-- Navigasi Register --}}
            <div class="mt-10 text-center border-t border-white/5 pt-8">
                <p class="font-sans text-xs font-medium text-zinc-500">
                    Don't have an account? 
                    <a href="{{ route('register') }}" class="text-white font-bold ml-1 hover:underline underline-offset-4 decoration-white/30 hover:decoration-white transition-all">Sign up</a>
                </p>
            </div>
        </div>
    </div>

</body>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('passwordInput');
        const eyeIcon = document.getElementById('eyeIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            // Ganti ikon ke mata tertutup (slash)
            eyeIcon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.888 9.888L3 3m18 18l-6.888-6.888" />
            `;
        } else {
            passwordInput.type = 'password';
            // Balikkan ke ikon mata terbuka
            eyeIcon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            `;
        }
    }
</script>
</html>