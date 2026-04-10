<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZEN LIBRARY - New Credentials</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[#0c0c0c] text-white h-screen flex items-center justify-center px-6">
    <div class="max-w-md w-full">
        <div class="mb-10 text-center">
            <h2 class="text-3xl font-black italic tracking-tighter mb-2 uppercase">New Credentials</h2>
            <p class="text-zinc-500 font-bold text-[10px] tracking-[0.3em] uppercase">Update your security access</p>
        </div>

        <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="group">
                <label class="block text-[10px] font-black uppercase tracking-widest text-zinc-600 mb-2 group-focus-within:text-white transition-colors">Confirm Identity (Email)</label>
                <input type="email" name="email" value="{{ $email ?? old('email') }}" required readonly
                       class="w-full bg-zinc-900/30 border border-zinc-800 text-zinc-500 rounded-2xl py-4 px-5 text-xs font-bold outline-none cursor-not-allowed">
            </div>

            <div class="group">
                <label class="block text-[10px] font-black uppercase tracking-widest text-zinc-600 mb-2 group-focus-within:text-white transition-colors">New Password</label>
                <input type="password" name="password" placeholder="MINIMUM 8 CHARACTERS" required autofocus
                       class="w-full bg-zinc-900/50 border border-zinc-800 rounded-2xl py-4 px-5 text-xs font-bold focus:border-white focus:bg-zinc-800 outline-none transition-all placeholder:text-zinc-700">
            </div>

            <div class="group">
                <label class="block text-[10px] font-black uppercase tracking-widest text-zinc-600 mb-2 group-focus-within:text-white transition-colors">Repeat Password</label>
                <input type="password" name="password_confirmation" placeholder="RE-TYPE PASSWORD" required
                       class="w-full bg-zinc-900/50 border border-zinc-800 rounded-2xl py-4 px-5 text-xs font-bold focus:border-white focus:bg-zinc-800 outline-none transition-all placeholder:text-zinc-700">
            </div>

            @if ($errors->any())
                <div class="text-red-500 text-[9px] font-bold uppercase tracking-widest text-center mt-2">
                    {{ $errors->first() }}
                </div>
            @endif

            <button type="submit" class="w-full bg-white text-black font-black py-4 rounded-2xl hover:bg-zinc-300 transition-colors tracking-[0.2em] uppercase italic text-xs mt-4">
                Update Password
            </button>
        </form>
    </div>
</body>
</html>