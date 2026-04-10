<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZEN Library - Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Zen+Antique&display=swap" rel="stylesheet">
    
<style>
    /* 1. MENGGUNAKAN FONT INTER */
    body { 
        font-family: 'Inter', sans-serif;
        font-size: 0.5rem;
        font-weight: 700;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: var(--chrome);
        font-style: italic;
    }

    html {
        scroll-behavior: smooth;
    }

    .logo-class { 
        font-family: 'Zen Antique', serif !important; 
    }

    /* TOMBOL DAN LINK JUGA PAKAI INTER */
    a, button {
        font-family: 'Inter', sans-serif !important;
    }

    /* --- BACKGROUND METALLIC GREY (SOFTER GLARE) --- */
    .bg-silver-gradient { 
        background: 
            /* 1. Kilauan cahaya diagonal dibuat sangat tipis (Opacity 0.1) */
            linear-gradient(115deg, rgba(255,255,255,0) 45%, rgba(255,255,255,0.1) 50%, rgba(255,255,255,0) 55%),
            
            /* 2. Highlight sudut atas diredam warnanya jadi abu-abu muda, bukan putih */
            radial-gradient(ellipse at 80% 0%, rgba(209, 213, 219, 0.3) 0%, transparent 60%),
            
            /* 3. Base Metal: Pure White dihapus, diganti Soft Silver (#e5e7eb) */
            linear-gradient(135deg,
                #111827 0%,    /* Hitam keabuan pekat di ujung */
                #4b5563 18%,   /* Abu-abu medium */
                #9ca3af 32%,   /* Abu-abu terang */
                #e5e7eb 42%,   /* Puncak kilap (Soft Silver, bukan putih) */
                #6b7280 55%,   /* Bayangan lekukan dalam */
                #9ca3af 75%,   /* Pantulan cahaya sekunder ringan */
                #111827 100%   /* Ujung hitam keabuan pekat */
            );
        background-attachment: fixed;
        background-size: 130% 130%; 
        position: relative;
    }

    /* Efek Noise (Tekstur metalik) */
    .bg-silver-gradient::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
        opacity: 0.04; 
        pointer-events: none; 
        z-index: 0;
    }

    /* Memastikan semua konten tetap berada di atas tekstur metal */
    .bg-silver-gradient > * {
        position: relative;
        z-index: 1;
    }
    
    #sidebar { 
        transition: margin-left 0.3s ease; 
    }

    .sidebar-is-closed #sidebar { 
        margin-left: -14rem !important; 
        transition: none !important; 
    }

    .sidebar-closed { 
        margin-left: -14rem !important; 
    }

    ::-webkit-scrollbar { width: 5px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.2); border-radius: 10px; }

    /* FONT ZEN LIBRARY (GRADASI SILVER CHROME) */
    .text-zen-gradient {
        font-family: 'Zen antique', serif !important;
        /* Gradasi Linear menyamping: Putih -> Silver -> Putih lagi (efek kilau) */
        background: linear-gradient(
            to right, 
            #ffffff 0%, 
            #cbd5e1 25%, 
            #f8fafc 50%, 
            #94a3b8 75%, 
            #ffffff 100%
        );
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        display: inline-block;
        
        /* Memberikan ketajaman pada tepi huruf agar tidak menyatu dengan background */
        filter: drop-shadow(0px 2px 3px rgba(0,0,0,0.5));
        
        /* Animasi kilauan halus (Opsional, teks akan terlihat berkilau pelan) */
        animation: shine 5s linear infinite;
    }

    @keyframes shine {
        to {
            background-position: 200% center;
        }
    }
</style>

    <script>
        (function() {
            const status = localStorage.getItem('sidebarStatus');
            if (status === 'closed') {
                document.documentElement.classList.add('sidebar-is-closed');
            }
        })();
    </script>
</head>
<body class="bg-gray-200 overflow-hidden">
    <div class="flex h-screen">
        
        {{-- SIDEBAR --}}
        <aside id="sidebar" class="w-52 bg-[#E2E2E2] flex flex-col border-r border-gray-400 z-50">
            <div class="p-5 border-b border-gray-400">
                <div class="flex items-center gap-3">
                    @if(auth()->check())
                        <div class="w-10 h-10 bg-black rounded-full overflow-hidden flex items-center justify-center shadow-lg shrink-0 border border-gray-300">
                            @if(auth()->user()->avatar)
                                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-white font-bold italic text-lg">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            @endif
                        </div>
                        <div class="overflow-hidden">
                            <h3 class="font-black text-black leading-none italic uppercase truncate text-sm">{{ auth()->user()->name }}</h3>
                            <p class="text-[9px] text-gray-600 font-bold uppercase tracking-widest mt-1">
                                {{-- PERBAIKAN: Supaya role yang tampil selalu akurat --}}
                                {{ auth()->user()->role == 'admin' && !request()->is('user*') ? 'Officer' : 'Student Member' }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>
            
            <nav class="mt-4 flex-1 px-0">
                @if(auth()->check())
                    {{-- PERBAIKAN: Jika bukan admin, atau jika sedang di halaman user, maka tampilkan menu user --}}
                    @if(auth()->user()->role != 'admin' || request()->is('user*'))
                        <a href="{{ route('user.dashboard') }}" 
                           class="flex items-center gap-3 px-6 py-4 text-black hover:bg-gray-300 transition {{ request()->routeIs('user.dashboard') ? 'bg-[#B7B7B7] font-bold' : '' }}">
                            <img src="https://img.icons8.com/material-sharp/24/000000/home.png" class="w-4 h-4"/>
                            <span class="italic uppercase text-[11px] font-bold tracking-tight">Home</span>
                        </a>
                        <a href="{{ route('user.explore') }}" 
                           class="flex items-center gap-3 px-6 py-4 text-black border-y border-gray-400 hover:bg-gray-300 transition {{ request()->routeIs('user.explore') ? 'bg-[#B7B7B7] font-bold' : '' }}">
                            <img src="https://img.icons8.com/material-sharp/24/000000/bookmark.png" class="w-4 h-4"/>
                            <span class="italic uppercase text-[11px] font-bold tracking-tight">Books</span>
                        </a>
                        <a href="{{ route('user.history') }}" 
                           class="flex items-center gap-3 px-6 py-4 text-black border-b border-gray-400 hover:bg-gray-300 transition {{ request()->routeIs('user.history') ? 'bg-[#B7B7B7] font-bold' : '' }}">
                            <img src="https://img.icons8.com/material-sharp/24/000000/time-machine.png" class="w-4 h-4"/>
                            <span class="italic uppercase text-[11px] font-bold tracking-tight">Loan History</span>
                        </a>

                        {{-- Tambahkan di dalam <nav> bagian user --}}
<a href="{{ route('user.wishlist.index') }}" 
   class="flex items-center gap-3 px-6 py-4 text-black border-b border-gray-400 hover:bg-gray-300 transition {{ request()->routeIs('user.wishlist.*') ? 'bg-[#B7B7B7] font-bold' : '' }}">
    <img src="https://img.icons8.com/material-sharp/24/000000/like--v1.png" class="w-4 h-4"/>
    <span class="italic uppercase text-[11px] font-bold tracking-tight">Wishlist</span>
</a>
                    @else
                        {{-- TAMPILAN KHUSUS ADMIN --}}
                        <a href="{{ route('admin.dashboard') }}" 
                           class="flex items-center gap-3 px-6 py-4 text-black hover:bg-gray-300 transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#B7B7B7] font-bold' : '' }}">
                            <img src="https://img.icons8.com/material-sharp/24/000000/home.png" class="w-4 h-4"/>
                            <span class="italic uppercase text-[11px] font-bold tracking-tight">Dashboard</span>
                        </a>
                        <a href="{{ route('books.index') }}" 
                           class="flex items-center gap-3 px-6 py-4 text-black border-y border-gray-400 hover:bg-gray-300 transition {{ request()->routeIs('books.*') ? 'bg-[#B7B7B7] font-bold' : '' }}">
                            <img src="https://img.icons8.com/material-sharp/24/000000/book.png" class="w-4 h-4"/>
                            <span class="italic uppercase text-[11px] font-bold tracking-tight">Book Data</span>
                        </a>
                        <a href="{{ route('admin.members.index') }}" 
                           class="flex items-center gap-3 px-6 py-4 text-black border-b border-gray-400 hover:bg-gray-300 transition {{ request()->routeIs('admin.members.*') ? 'bg-[#B7B7B7] font-bold' : '' }}">
                            <img src="https://img.icons8.com/material-sharp/24/000000/conference-call.png" class="w-4 h-4"/>
                            <span class="italic uppercase text-[11px] font-bold tracking-tight">Members Data</span>
                        </a>
                        <a href="{{ route('admin.transactions.index') }}" 
                           class="flex items-center gap-3 px-6 py-4 text-black border-b border-gray-400 hover:bg-gray-300 transition {{ request()->routeIs('admin.transactions.*') ? 'bg-[#B7B7B7] font-bold' : '' }}">
                            <img src="https://img.icons8.com/material-sharp/24/000000/database.png" class="w-4 h-4"/>
                            <span class="italic uppercase text-[11px] font-bold tracking-tight">Transactions</span>
                        </a>
                        <a href="{{ route('admin.categories.index') }}" 
                           class="flex items-center gap-3 px-6 py-4 text-black border-b border-gray-400 hover:bg-gray-300 transition {{ request()->routeIs('admin.categories.*') ? 'bg-[#B7B7B7] font-bold' : '' }}">
                            <img src="https://img.icons8.com/material-sharp/24/000000/tags.png" class="w-4 h-4"/>
                            <span class="italic uppercase text-[11px] font-bold tracking-tight">Category</span>
                        </a>
                    @endif
                @endif

                <div class="px-0">
                    <a href="{{ route('settings.edit') }}" 
                        class="flex items-center gap-3 px-6 py-4 text-black border-t border-gray-400 hover:bg-gray-300 transition {{ request()->routeIs('settings.*') ? 'bg-[#B7B7B7] font-bold' : '' }}">
                        <img src="https://img.icons8.com/material-sharp/24/000000/settings.png" class="w-4 h-4"/>
                        <span class="italic uppercase text-[11px] font-bold tracking-tight">Account Settings</span>
                    </a>
                </div>
            </nav>

            <div class="p-4 border-t border-gray-400">
                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="button" id="logout-button" class="w-full flex items-center gap-3 px-4 py-3 text-red-700 font-black italic uppercase text-[11px] hover:bg-red-50 rounded-lg transition">
                        <img src="https://img.icons8.com/material-rounded/20/7f1d1d/logout-rounded-left.png" class="w-4 h-4"/>
                        Log out
                    </button>
                </form>
            </div>
        </aside>

        {{-- MAIN CONTENT --}}
        <div class="flex-1 flex flex-col overflow-hidden bg-silver-gradient transition-all duration-300 ">
            
            <header class="h-16 flex items-center justify-between px-6 border-b border-gray-500 bg-black/10 backdrop-blur-sm relative z-50">
                <div class="flex items-center gap-4">
                    <button id="toggleSidebar" class="p-2 rounded-lg hover:bg-white/20 transition text-white/80">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <div class="hidden sm:block">
                        <span class="text-2xl font-normal uppercase tracking-widest text-zen-gradient">ZEN LIBRARY</span>
                    </div>
                </div>

                {{-- SEARCH BAR (HANYA TAMPIL DI TAMPILAN USER) --}}
                <div class="flex-1 flex justify-center px-4 hidden lg:flex">
                    @if(auth()->check() && (auth()->user()->role != 'admin' || request()->is('user*')))
                    <form action="{{ route('user.explore') }}" method="GET" class="relative w-full max-w-[400px] transition-all duration-500 focus-within:max-w-[400px]">
                        <div class="relative flex items-center w-full">
                            <div class="absolute left-5 pointer-events-none">
                                <svg class="w-5 h-5 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            
                            <input 
                                type="text" 
                                name="search" 
                                placeholder="SEARCH BOOKS..." 
                                value="{{ request('search') }}"
                                class="w-full bg-white/20 backdrop-blur-md border border-gray-400/50 py-3 pl-14 pr-6 rounded-full italic text-[11px] font-black tracking-[0.2em] uppercase focus:outline-none focus:ring-2 focus:ring-black/10 focus:bg-white/40 transition-all duration-300 placeholder:text-black/40 shadow-inner"
                            >
                            
                            <div class="absolute right-6 hidden group-focus-within:block">
                                <span class="text-[9px] font-black text-black/30 italic tracking-widest">ENTER ↵</span>
                            </div>
                        </div>
                    </form>
                    @endif
                </div> 
{{-- NOTIFICATIONS & SETTINGS --}}
<div class="flex items-center gap-3 relative"> {{-- Ditambah relative di sini --}}
    
    {{-- Notification Wrapper --}}
    <div class="relative">
        <button id="notification-btn" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 transition border border-white/10 relative">
            <img src="https://img.icons8.com/material-sharp/20/ffffff/bell.png" class="opacity-80">
            @if(isset($realNotifs) && $realNotifs->count() > 0)
                <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border border-black animate-pulse"></span>
            @endif
        </button>

        {{-- Dropdown: Pastikan top-full agar muncul tepat di bawah button --}}
        <div id="notification-dropdown" class="hidden absolute right-0 mt-3 w-72 bg-[#E2E2E2] rounded-[1.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.5)] border border-gray-400 overflow-hidden z-[9999]">
            <div class="p-4 border-b border-gray-400 bg-zinc-100/50 backdrop-blur-md">
                <h4 class="text-[9px] font-black uppercase tracking-[0.2em] text-black italic">Recent Alerts</h4>
            </div>
            
            <div class="max-h-64 overflow-y-auto">
                @if(isset($realNotifs) && $realNotifs->count() > 0)
                    @foreach($realNotifs as $notif)
                        @if(auth()->user()->role == 'admin')
                            <div class="p-4 border-b border-gray-300 bg-zinc-50 hover:bg-zinc-100 transition cursor-default">
                                <p class="text-[9px] font-black uppercase text-zinc-500 italic">Inventory</p>
                                <p class="text-[9px] text-zinc-800 font-bold mt-1 uppercase leading-tight">
                                    Stock Low: "{{ $notif['title'] }}" ({{ $notif['stock'] }} left)
                                </p>
                            </div>
                        @else
                            @if($notif['type'] == 'deadline')
                                <div class="p-4 border-b border-gray-300 bg-amber-50 hover:bg-amber-100 transition">
                                    <p class="text-[9px] font-black uppercase text-amber-700 italic">Due Soon</p>
                                    <p class="text-[9px] text-zinc-600 font-bold mt-1 uppercase leading-tight">
                                        Return "{{ $notif['title'] }}" in {{ $notif['days_left'] }}.
                                    </p>
                                </div>
                            @elseif($notif['type'] == 'overdue')
                                <div class="p-4 border-b border-gray-300 bg-red-50 hover:bg-red-100 transition">
                                    <p class="text-[9px] font-black uppercase text-red-700 italic">Overdue</p>
                                    <p class="text-[9px] text-zinc-800 font-bold mt-1 uppercase leading-tight">
                                        "{{ $notif['title'] }}" is {{ $notif['late_days'] }} days late.
                                    </p>
                                    <span class="inline-block mt-2 text-[7px] bg-red-700 text-white px-2 py-0.5 rounded-full font-black italic">
                                        FINE: Rp {{ number_format($notif['fine_amount'], 0, ',', '.') }}
                                    </span>
                                </div>
                            @endif
                        @endif
                    @endforeach
                @else
                    <div class="p-8 text-center">
                        <p class="text-[8px] font-bold text-gray-400 uppercase italic">All Systems Clear</p>
                    </div>
                @endif
            </div>

            <div class="p-3 text-center bg-gray-100 border-t border-gray-300">
                <span class="text-[7px] font-black text-zinc-400 uppercase tracking-widest italic">End of Notifications</span>
            </div>
        </div>
    </div>

   {{-- Admin Toggle Button Perbaikan --}}
@if(auth()->user()->role == 'admin')
    @php
        // Cek apakah user sedang berada di area admin atau area user
        $isAdminArea = request()->is('admin*') || request()->routeIs('books.*') || request()->routeIs('members.*');
    @endphp

    <a href="{{ $isAdminArea ? route('user.dashboard') : route('admin.dashboard') }}" 
       class="flex items-center gap-2 px-3 py-2 {{ $isAdminArea ? 'bg-white/10 border-white/20' : 'bg-red-600/20 border-red-500/50' }} border rounded-full transition-all hover:scale-105">
        <span class="text-[8px] font-black text-white italic uppercase tracking-widest hidden md:block">
            {{ $isAdminArea ? 'To User View' : 'Back To Admin' }}
        </span>
    </a>
@endif

    <p id="clock" class="text-[10px] font-mono text-white/90 font-bold"></p>
    
    <a href="{{ route('settings.edit') }}" class="w-8 h-8 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 transition border border-white/10">
        <img src="https://img.icons8.com/material-sharp/16/ffffff/settings.png" class="opacity-70">
    </a>
</div>
            </header>
            
            <main class="flex-1 overflow-x-hidden overflow-y-auto p-8">
                <div class="max-w-7xl mx-auto">
                    @yield('container')
                </div>
            </main>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const btn = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');

    if (localStorage.getItem('sidebarStatus') === 'closed') {
        sidebar.classList.add('sidebar-closed');
    }

    btn.addEventListener('click', () => {
        document.documentElement.classList.remove('sidebar-is-closed');
        
        sidebar.classList.toggle('sidebar-closed');
        localStorage.setItem('sidebarStatus', sidebar.classList.contains('sidebar-closed') ? 'closed' : 'open');
    });

    function updateClock() {
        const now = new Date();
        document.getElementById('clock').innerText = now.toLocaleTimeString('en-GB');
    }
    setInterval(updateClock, 1000);
    updateClock();

    document.getElementById('logout-button').addEventListener('click', function(e) {
        Swal.fire({
            title: 'Leave Your Zen Space?',
            text: "Are you sure you want to log out from your reading sanctuary?",
            icon: 'warning',
            iconColor: '#000000', 
            showCancelButton: true,
            confirmButtonText: 'YES, LOGOUT',
            cancelButtonText: 'CANCEL',
            background: '#ffffff',
            color: '#000000',
            backdrop: `rgba(0, 0, 0, 0.8)`,
            padding: '3em',
            width: '32em',
            buttonsStyling: false,
            customClass: {
                icon: 'border-2 border-black mt-0 mb-6 mx-auto', 
                popup: 'border-2 border-black rounded-[2rem] shadow-[15px_15px_0px_0px_rgba(0,0,0,1)]',
                title: 'text-2xl font-black italic uppercase tracking-tighter mb-4',
                htmlContainer: 'text-sm font-bold text-gray-500 italic',
                actions: 'mt-8 flex gap-4 w-full justify-center',
                confirmButton: 'bg-black text-white px-8 py-3 rounded-full font-black italic uppercase text-[11px] tracking-widest hover:scale-105 transition-all shadow-xl',
                cancelButton: 'bg-white text-black border-2 border-black px-8 py-3 rounded-full font-black italic uppercase text-[11px] tracking-widest hover:bg-gray-100 transition-all'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('logout-form').submit();
            }
        })
    });

    const notifBtn = document.getElementById('notification-btn');
    const notifDropdown = document.getElementById('notification-dropdown');

    if(notifBtn) {
        notifBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            notifDropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!notifDropdown.contains(e.target) && e.target !== notifBtn) {
                notifDropdown.classList.add('hidden');
            }
        });
    }

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);

            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
</script>
</body>
</html>