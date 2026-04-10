<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ZEN LIBRARY - Sign In</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-black text-white h-screen flex overflow-hidden">
    <div class="hidden lg:flex w-1/2 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&q=80');">
        <div class="bg-black/40 w-full h-full flex items-center justify-center backdrop-blur-sm">
             <h1 class="text-6xl font-extrabold tracking-[0.5em] text-white/20">ZEN</h1>
        </div>
    </div>

    <div class="w-full lg:w-1/2 flex flex-col justify-center px-16 bg-zinc-900/50">
        <div class="max-w-md w-full mx-auto">
            <h2 class="text-4xl font-bold mb-2">ZEN LIBRARY</h2>
            <p class="text-zinc-400 mb-8 font-light italic text-xl">Sign in</p>
            
            <form action="#" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Email</label>
                    <input type="email" placeholder="Input your email" class="w-full bg-white text-black py-3 px-4 rounded-md focus:ring-2 focus:ring-zen-silver outline-none">
                </div>
                <div class="relative">
                    <label class="block text-sm font-medium mb-2">Password</label>
                    <input type="password" placeholder="Input your password" class="w-full bg-white text-black py-3 px-4 rounded-md outline-none">
                </div>
                
                <div class="flex items-center justify-between text-xs text-zinc-400">
                    <label class="flex items-center"><input type="checkbox" class="mr-2"> Remember me</label>
                    <a href="#" class="hover:underline">Forgot password?</a>
                </div>

                <button class="w-full bg-white text-black font-bold py-3 rounded-md hover:bg-zinc-200 transition tracking-widest uppercase shadow-lg shadow-white/5">
                    Submit
                </button>
            </form>
            
            <p class="mt-8 text-center text-sm text-zinc-500">
                don't have an account? <a href="/register" class="text-white hover:underline">Sign up</a>
            </p>
        </div>
    </div>
</body>
</html>