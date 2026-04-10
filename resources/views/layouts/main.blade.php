<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZEN Library - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-silver-gradient {
            background: linear-gradient(135deg, #999999 0%, #444444 100%);
        }
        #sidebar {
            transition: margin-left 0.3s ease-in-out;
        }
        .sidebar-closed {
            margin-left: -18rem; 
        }
    </style>
</head>
<body class="bg-gray-200 overflow-hidden">
    <div class="flex h-screen">
        
        <div id="sidebar" class="w-72 bg-[#D9D9D9] flex flex-col border-r border-gray-400 z-50">
            <div class="p-6 flex items-center justify-between border-b border-gray-400">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-black rounded-full flex items-center justify-center text-white font-bold">A</div>
                    <div>
                        <h3 class="font-bold text-black leading-none">Administrator</h3>
                        <p class="text-[10px] text-gray-600">Petugas Perpus</p>
                    </div>
                </div>
            </div>
            
            <nav class="mt-10 px-0">
                <a href="/" class="flex items-center gap-4 px-8 py-4 text-black hover:bg-gray-400 transition {{ request()->is('/') ? 'bg-[#B7B7B7]' : '' }}">
                    <img src="https://img.icons8.com/material-sharp/24/000000/home.png" class="w-5 h-5"/>
                    <span class="font-bold">Dashboard</span>
                </a>

                <a href="{{ route('books.index') }}" class="flex items-center gap-4 px-8 py-4 {{ request()->routeIs('books.*') ? 'bg-[#B7B7B7]' : '' }} text-black border-y border-gray-400 transition">
                    <img src="https://img.icons8.com/material-sharp/24/000000/book.png" class="w-5 h-5"/>
                    <span class="font-bold">Book data</span>
                </a>

                <a href="{{ route('members.index') }}" class="flex items-center gap-4 px-8 py-4 {{ request()->routeIs('members.*') ? 'bg-[#B7B7B7]' : '' }} text-black hover:bg-gray-400 transition">
                    <img src="https://img.icons8.com/material-sharp/24/000000/conference-call.png" class="w-5 h-5"/>
                    <span class="font-bold">Member data</span>
                </a>

                <a href="#" class="flex items-center gap-4 px-8 py-4 text-black hover:bg-gray-400 transition">
                    <img src="https://img.icons8.com/material-sharp/24/000000/file-invoice.png" class="w-5 h-5"/>
                    <span class="font-bold">Transaction</span>
                </a>
            </nav>
        </div>

        <div class="flex-1 flex flex-col overflow-hidden bg-silver-gradient transition-all duration-300">
            
            <header class="h-16 flex items-center justify-between px-6 border-b border-gray-500 shadow-sm bg-opacity-50 text-black">
                <div class="flex items-center gap-4">
                    <button id="toggleSidebar" class="p-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition">
                        <svg class="w-8 h-8 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    
                    <form action="{{ route('books.index') }}" method="GET" class="relative w-64 lg:w-96">
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Search book title or author..." 
                               class="w-full bg-white border border-gray-400 rounded-full py-1 px-4 text-sm italic pr-10 focus:outline-none">
                        <button type="submit" class="absolute right-3 top-1.5">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </form>
                </div>

                <div class="flex items-center gap-6">
                    <span class="hidden md:block text-2xl font-serif text-white italic tracking-widest uppercase opacity-80">ZEN LIBRARY</span>
                    <button class="bg-red-600 text-white px-3 py-1 rounded text-xs font-bold shadow-md hover:bg-red-700 transition">
                        Logout
                    </button>
                </div>
            </header>

            <main class="flex-1 p-10 overflow-y-auto">
                @yield('container')
            </main>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('toggleSidebar');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('sidebar-closed');
        });
    </script>
</body>
</html>