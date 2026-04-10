<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - ZEN Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Zen+Antique&family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        /* Menggunakan Inter untuk UI yang lebih bersih dan modern */
        body {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
        }
        
        /* Font khusus judul */
        

        /* 1. OPTIMASI: Ditambahkan will-change agar GPU yang bekerja */
        .bg-sayap {
            background-image: url("{{ asset('img/sayap.jpeg') }}");
            background-size: cover;
            background-position: center;
            animation: slowZoom 20s ease-in-out infinite alternate;
            will-change: transform; 
        }

        @keyframes slowZoom {
            from { transform: scale(1.05); }
            to { transform: scale(1.15); }
        }

        /* 2. OPTIMASI: Ditambahkan will-change untuk animasi masuk */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up {
            animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            will-change: transform, opacity;
        }

        /* 3. OPTIMASI: Blur dikurangi jadi 12px (Tetap cantik, tapi jauh lebih ringan) */
        .glass-card {
            background: rgba(5, 5, 5, 0.5);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 40px 80px rgba(0,0,0,0.8), inset 0 1px 0 rgba(255,255,255,0.1);
        }

        /* Styling Input Box Premium */
        .input-dark {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: white;
            transition: all 0.3s ease;
        }
        .input-dark:focus {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 0 20px rgba(255,255,255,0.05);
        }

        /* Memperbaiki autofill browser */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active{
            -webkit-box-shadow: 0 0 0 30px rgba(20,20,20,1) inset !important;
            -webkit-text-fill-color: white !important;
            transition: background-color 5000s ease-in-out 0s;
        }
    </style>
</head>
<body class="h-screen flex items-center justify-center p-6 overflow-hidden relative selection:bg-white selection:text-black">
    
    {{-- Background Area --}}
    <div class="absolute inset-0 bg-sayap opacity-60"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-black/20"></div> 
    
    {{-- Main Glass Card --}}
    <div class="glass-card w-full max-w-[420px] rounded-[2.5rem] p-10 relative z-10 animate-fade-up">
        
        {{-- Header Form --}}
        <div class="mb-10 text-center">
            <h2 class="font-zen text-3xl font-black text-white italic tracking-tighter leading-none mb-3 drop-shadow-xl">
                Create Account<span class="text-white/20"></span>
            </h2>
            <div class="flex items-center justify-center gap-3">
                <span class="text-[10px] font-bold uppercase tracking-widest text-zinc-400">Join the archive</span>
            </div>
        </div>

        {{-- Form Area --}}
        <form action="{{ route('register.store') }}" method="POST" class="space-y-5">
            @csrf
            
            {{-- FULL NAME --}}
            <div class="group relative">
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Full Name" required
                    class="input-dark w-full rounded-2xl py-4 px-5 font-medium text-sm outline-none placeholder:text-zinc-600 placeholder:font-normal @error('name') border-red-500/50 bg-red-500/5 focus:border-red-500 @enderror">
                
                @error('name')
                    <p class="text-red-500 text-[10px] font-bold uppercase tracking-widest mt-2 flex items-center gap-1 px-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- EMAIL --}}
            <div class="group relative">
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Email Address" required
                    class="input-dark w-full rounded-2xl py-4 px-5 font-medium text-sm outline-none placeholder:text-zinc-600 placeholder:font-normal @error('email') border-red-500/50 bg-red-500/5 focus:border-red-500 @enderror">
                
                @error('email')
                    <p class="text-red-500 text-[10px] font-bold uppercase tracking-widest mt-2 flex items-center gap-1 px-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- PASSWORD & CONFIRM --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="group relative">
                    <input type="password" name="password" placeholder="Password" required
                        class="input-dark w-full rounded-2xl py-4 px-5 font-medium text-sm outline-none placeholder:text-zinc-600 placeholder:font-normal @error('password') border-red-500/50 bg-red-500/5 focus:border-red-500 @enderror">
                </div>
                
                <div class="group relative">
                    <input type="password" name="password_confirmation" placeholder="Confirm" required
                        class="input-dark w-full rounded-2xl py-4 px-5 font-medium text-sm outline-none placeholder:text-zinc-600 placeholder:font-normal">
                </div>
            </div>
            
            @error('password')
                <p class="text-red-500 text-[10px] font-bold uppercase tracking-widest mt-1 flex items-center gap-1 px-1">
                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ $message }}
                </p>
            @enderror

            {{-- BUTTON SUBMIT --}}
            <div class="pt-4">
                <button type="submit" class="group w-full bg-white text-black font-bold py-4 rounded-2xl hover:bg-zinc-200 hover:-translate-y-1 hover:shadow-[0_15px_30px_rgba(255,255,255,0.15)] transition-all duration-300 flex items-center justify-center gap-2">
                    <span class="tracking-widest text-xs uppercase">Sign Up</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </div>
        </form>

        {{-- FOOTER LINK --}}
        <div class="mt-8 pt-8 border-t border-white/5 text-center">
            <p class="text-zinc-500 font-medium text-xs">
                Already registered? 
                <a href="{{ route('login') }}" class="text-white font-bold ml-1 hover:underline underline-offset-4 decoration-white/30 hover:decoration-white transition-all">Log in here</a>
            </p>
        </div>
    </div>

    {{-- WATERMARK BAWAH --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 text-[10px] font-bold text-white/20 uppercase tracking-[0.5em] pointer-events-none whitespace-nowrap drop-shadow-md">
        ZEN SYSTEM &copy; 2026
    </div>

</body>
</html>