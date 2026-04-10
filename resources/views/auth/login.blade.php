<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-black text-white overflow-hidden">
    <div class="flex h-screen">
        <div class="hidden lg:block lg:w-1/2 bg-cover bg-center" style="background-image: url('URL_GAMBAR_JENNIE_KAMU');">
            <div class="h-full w-full bg-black/40 flex items-end p-12">
                <h1 class="text-4xl font-bold tracking-widest">ZEN ZONE</h1>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-12 bg-zinc-900">
            <div class="w-full max-w-md space-y-8">
                <div>
                    <h2 class="text-3xl font-extrabold tracking-tight">ZEN LIBRARY</h2>
                    <p class="text-gray-400">Sign in to your account</p>
                </div>
                <form class="mt-8 space-y-6">
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm text-gray-400">Email address</label>
                            <input type="email" class="w-full bg-black border border-zinc-700 rounded-lg p-3 focus:border-white outline-none">
                        </div>
                        <div>
                            <label class="text-sm text-gray-400">Password</label>
                            <input type="password" class="w-full bg-black border border-zinc-700 rounded-lg p-3 focus:border-white outline-none">
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-white text-black font-bold py-3 rounded-lg hover:bg-zinc-200 transition">
                        Submit
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html> 