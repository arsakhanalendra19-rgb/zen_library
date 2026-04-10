<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZEN LIBRARY - Forgot Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            /* Menggunakan asset() Laravel untuk mengambil gambar dari public/img/ */
            background-image: url("{{ asset('img/Bunga Mekar.png') }}");
            background-size: cover; /* Gambar menutupi seluruh layar */
            background-position: center; /* Gambar rata tengah */
            background-repeat: no-repeat; /* Gambar tidak diulang */
        }
    </style>
</head>
<body class="text-white h-screen flex items-center justify-center px-6">
    <div class="max-w-md w-full bg-black/70 p-10 rounded-3xl backdrop-blur-sm border border-white/10 shadow-2xl">
        <div class="mb-10 text-center">
            <h2 class="text-3xl font-black italic tracking-tighter mb-2 uppercase text-white">Reset Access</h2>
            <p class="text-zinc-300 font-bold text-[10px] tracking-[0.3em] uppercase">Enter email to receive reset link</p>
        </div>

        @if (session('status'))
            <div class="bg-white/10 border border-white/20 text-white p-4 rounded-2xl text-[10px] font-bold uppercase mb-6 text-center">
                {{ session('status') }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-5">
            @csrf
            <div class="group">
                <label class="block text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-2 group-focus-within:text-white transition-colors">Registered Email</label>
                <input type="email" name="email" placeholder="YOUR@EMAIL.COM" required
                       class="w-full bg-black/50 border border-zinc-700 rounded-2xl py-4 px-5 text-xs font-bold text-white focus:border-white focus:bg-black/80 outline-none transition-all placeholder:text-zinc-600">
                @error('email') <span class="text-red-500 text-[9px] uppercase mt-1">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="w-full bg-white text-black font-black py-4 rounded-2xl hover:bg-zinc-200 transition-colors tracking-[0.2em] uppercase italic text-xs mt-4 shadow-lg">
                Send Reset Link
            </button>
        </form>

        <div class="mt-8 text-center">
            <a href="{{ route('login') }}" class="text-[10px] font-black uppercase tracking-widest text-zinc-400 hover:text-white transition-colors">
                ← Back to Login
            </a>
        </div>
    </div>
</body>
</html>