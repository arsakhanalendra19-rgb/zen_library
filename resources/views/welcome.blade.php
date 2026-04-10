<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZEN Library - The Silent Archive</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800;900&family=Space+Mono:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px; 
            background-color: #000; /* Dimulai dari gelap */
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #E2E2E2; 
            color: #111827;
            overflow-x: hidden;
            overflow-y: hidden; /* Mencegah scroll saat animasi intro jalan */
        }

        .font-mono {
            font-family: 'Space Mono', monospace;
        }

        /* =========================================
           1. THE CINEMATIC INTRO (THE KANJI EXPLOSION)
           ========================================= */
        #cinematic-intro {
            position: fixed;
            inset: 0;
            z-index: 999999;
            background-color: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            perspective: 1000px;
        }

        /* Kanji yang meledak */
        .the-kanji-drop {
            font-size: 15vw;
            font-weight: 900;
            color: #fff;
            line-height: 1;
            text-shadow: 0 0 30px rgba(255,255,255,0.8);
            will-change: transform, opacity, filter;
            animation: kanjiExplosion 2.5s cubic-bezier(0.77, 0, 0.175, 1) forwards;
        }

        /* Keyframes untuk Kanji membesar menabrak layar */
        @keyframes kanjiExplosion {
            0% { transform: scale(0); opacity: 0; filter: blur(20px); }
            30% { transform: scale(1); opacity: 1; filter: blur(0px); }
            55% { transform: scale(1.1); opacity: 1; filter: blur(0px); } /* Tahan sebentar / build up */
            100% { transform: scale(60); opacity: 0; filter: blur(10px); } /* Meledak ke kamera */
        }

        /* Transisi intro menghilang */
        #cinematic-intro.hide-intro {
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.8s ease;
        }

        /* =========================================
           2. THE CONSTRUCT (KANJI BACKGROUND & TEXT)
           ========================================= */
        .kanji-bg {
            position: absolute;
            top: 25%;
            left: 50%;
            transform: translate(-50%, -50%) scale(1.5);
            font-size: 50vw;
            font-weight: 900;
            color: rgba(0, 0, 0, 0.03); 
            z-index: 0;
            pointer-events: none;
            user-select: none;
            line-height: 1;
            opacity: 0;
            filter: blur(30px);
            transition: opacity 3s cubic-bezier(0.19, 1, 0.22, 1), 
                        transform 4s cubic-bezier(0.19, 1, 0.22, 1), 
                        filter 3s cubic-bezier(0.19, 1, 0.22, 1);
        }

        body.sequence-active .kanji-bg {
            opacity: 1;
            filter: blur(0);
            transform: translate(-50%, -50%) scale(1);
        }

        .cinematic-text span {
            display: inline-block;
            opacity: 0;
            transform: translateY(60px) scale(0.9);
            filter: blur(10px);
            letter-spacing: -0.05em;
            transition: all 2s cubic-bezier(0.19, 1, 0.22, 1);
        }

        body.sequence-active .cinematic-text span {
            opacity: 1;
            transform: translateY(0) scale(1);
            filter: blur(0);
            letter-spacing: normal;
        }

        /* =========================================
           3. EFEK-EFEK MEWAH LAINNYA
           ========================================= */
        @keyframes float-spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            25% { transform: translate(-50%, -52%) rotate(1deg); }
            50% { transform: translate(-50%, -50%) rotate(0deg); }
            75% { transform: translate(-50%, -48%) rotate(-1deg); }
            100% { transform: translate(-50%, -50%) rotate(0deg); }
        }
        body.sequence-active .kanji-bg.floating {
            animation: float-spin 20s 4s ease-in-out infinite;
        }

        .nav-link { position: relative; }
        .nav-link::after {
            content: ''; position: absolute; width: 0; height: 1px; bottom: -2px; left: 0;
            background-color: #000; transition: width 0.3s ease-in-out;
        }
        .nav-link:hover::after { width: 100%; }

        /* Magnet Card Hover */
        .feature-card {
            position: relative;
            background: rgba(255, 255, 255, 0);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.4s ease, background 0.3s ease;
            overflow: hidden;
        }
        .feature-card::before {
            content: ""; position: absolute; inset: 0;
            background: radial-gradient(800px circle at var(--mouse-x) var(--mouse-y), rgba(255,255,255,0.8), transparent 40%);
            opacity: 0; transition: opacity 0.5s; z-index: 0; pointer-events: none;
        }
        .feature-card:hover::before { opacity: 1; }
        .feature-card > * { position: relative; z-index: 1; }
    </style>
</head>
<body class="selection:bg-black selection:text-white relative">

    <div id="cinematic-intro">
        <div class="the-kanji-drop font-mono">禅</div>
    </div>

    <div class="fixed inset-0 z-50 pointer-events-none opacity-[0.05]" style="background-image: url('data:image/svg+xml,%3Csvg viewBox=%220 0 200 200%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cfilter id=%22noiseFilter%22%3E%3CfeTurbulence type=%22fractalNoise%22 baseFrequency=%220.9%22 numOctaves=%223%22 stitchTiles=%22stitch%22/%3E%3C/filter%3E%3Crect width=%22100%25%22 height=%22100%25%22 filter=%22url(%23noiseFilter)%22/%3E%3C/svg%3E');"></div>

    <div class="kanji-bg" id="parallax-kanji">禅</div>

    <nav class="w-full fixed top-0 left-0 right-0 z-40 px-6 md:px-12 py-6 flex justify-between items-center bg-[#E2E2E2]/80 backdrop-blur-xl border-b border-black/5" data-aos="fade-down" data-aos-delay="2000" data-aos-duration="1500">
        <div class="flex items-center gap-4">
            <span class="text-xl md:text-2xl font-black tracking-[0.2em] uppercase font-mono text-black hover:scale-105 transition-transform duration-500 cursor-pointer">
                ZEN<span class="text-gray-400">LIB</span>
            </span>
            <span class="text-[10px] font-bold text-gray-400 tracking-widest hidden lg:block border-l border-black/20 pl-4">
                図書館
            </span>
        </div>
        
        <div class="hidden md:flex items-center gap-8 font-mono text-[10px] font-bold uppercase tracking-widest text-gray-500">
            <a href="#home" class="nav-link text-black">Home</a>
            <a href="#philosophy" class="nav-link hover:text-black transition-colors">Philosophy</a>
            <a href="#features" class="nav-link hover:text-black transition-colors">System</a>
        </div>

        <div class="flex items-center gap-6">
            <a href="{{ route('login') }}" class="nav-link font-mono text-[10px] font-bold uppercase tracking-widest text-black transition-colors">
                Log In
            </a>
            <a href="{{ route('register') }}" class="hidden sm:inline-block bg-black text-white px-6 py-2.5 rounded-full font-mono text-[9px] font-bold uppercase tracking-widest hover:bg-gray-800 hover:-translate-y-0.5 transition-all shadow-[0_10px_30px_rgba(0,0,0,0.15)]">
                Register
            </a>
        </div>
    </nav>

    <section id="home" class="relative z-10 min-h-screen flex flex-col justify-center items-center px-6 text-center pt-32 pb-32">
        <p class="font-mono text-[10px] md:text-xs font-bold tracking-[0.3em] uppercase text-gray-500 mb-6 italic" data-aos="fade-up" data-aos-delay="1800" data-aos-duration="1500">
            Welcome to the sanctuary
        </p>
        
        <h1 class="cinematic-text text-6xl md:text-8xl lg:text-[10rem] font-black tracking-tighter uppercase leading-[0.85] mb-8 text-black flex flex-col">
            <span style="transition-delay: 1.5s;">Silence</span>
            <span style="transition-delay: 1.8s;" class="text-gray-400">The Noise</span>
        </h1>
        
        <p class="max-w-lg mx-auto text-sm md:text-base text-gray-600 font-medium leading-relaxed mb-12" data-aos="fade-up" data-aos-delay="2400" data-aos-duration="1500">
            A minimalist library management system designed for absolute focus Discover, reserve, and immerse yourself in the flow of knowledge without distractions
        </p>

        <div data-aos="zoom-in" data-aos-delay="2800" data-aos-duration="1500">
            <a href="{{ route('login') }}" class="group relative overflow-hidden bg-black text-white px-12 py-5 rounded-full font-mono text-[10px] font-bold uppercase tracking-widest hover:shadow-[0_20px_50px_rgba(0,0,0,0.3)] hover:-translate-y-1 transition-all duration-500 inline-flex items-center gap-3">
                <span class="relative z-10">Enter Archive</span> 
                <span class="relative z-10 transition-transform duration-500 group-hover:translate-x-3">&rarr;</span>
            </a>
        </div>
    </section>

    <div class="px-4 md:px-8 pb-32">
        <section id="philosophy" class="rounded-[3rem] relative z-10 py-40 px-6 bg-black text-white text-center flex flex-col items-center overflow-hidden" data-aos="zoom-in-up" data-aos-duration="1500">
            <div class="max-w-4xl mx-auto relative z-10">
                <h2 class="text-3xl md:text-5xl lg:text-6xl font-black italic uppercase tracking-tighter leading-tight mb-8" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1200">
                    "In a world cluttered with information, <br> <span class="text-gray-500">clarity becomes a luxury"</span>
                </h2>
                <p class="font-mono text-[10px] uppercase tracking-[0.3em] text-gray-400" data-aos="fade-up" data-aos-delay="500" data-aos-duration="1200">ZEN LIBRARY</p>
            </div>
        </section>
    </div>

    <section id="features" class="relative z-10 py-20 px-6 md:px-12 max-w-7xl mx-auto">
        <div class="mb-24 text-center" data-aos="fade-up" data-aos-duration="1200">
            <h3 class="text-4xl lg:text-5xl font-black tracking-tighter uppercase mb-4 text-black">Core Architecture</h3>
            <p class="font-mono text-[10px] uppercase tracking-widest text-gray-500">Built for seamless reading experience</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 lg:gap-12" id="cards-container">
            <div class="feature-card group flex flex-col items-start border border-black/10 bg-white/40 backdrop-blur-md p-10 rounded-[2rem] hover:border-black/30 hover:-translate-y-3 hover:shadow-[0_30px_60px_rgba(0,0,0,0.08)] transition-all duration-500" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1200">
                <span class="font-mono text-4xl font-black text-gray-300 mb-8 group-hover:text-black transition-colors duration-500">01</span>
                <h4 class="text-2xl font-black uppercase tracking-tight mb-4">Absolute Focus</h4>
                <p class="text-sm text-gray-600 leading-relaxed group-hover:text-gray-900 transition-colors duration-500">
                    A brutalist, monochrome interface that removes visual clutter, allowing your mind to focus entirely on the catalog.
                </p>
            </div>
            
            <div class="feature-card group flex flex-col items-start border border-black/10 bg-white/40 backdrop-blur-md p-10 rounded-[2rem] hover:border-black/30 hover:-translate-y-3 hover:shadow-[0_30px_60px_rgba(0,0,0,0.08)] transition-all duration-500" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1200">
                <span class="font-mono text-4xl font-black text-gray-300 mb-8 group-hover:text-black transition-colors duration-500">02</span>
                <h4 class="text-2xl font-black uppercase tracking-tight mb-4">Fluid Tracking</h4>
                <p class="text-sm text-gray-600 leading-relaxed group-hover:text-gray-900 transition-colors duration-500">
                    Monitor your reading history, active loans, and overdue alerts in real-time with zero friction.
                </p>
            </div>

            <div class="feature-card group flex flex-col items-start border border-black/10 bg-white/40 backdrop-blur-md p-10 rounded-[2rem] hover:border-black/30 hover:-translate-y-3 hover:shadow-[0_30px_60px_rgba(0,0,0,0.08)] transition-all duration-500" data-aos="fade-up" data-aos-delay="500" data-aos-duration="1200">
                <span class="font-mono text-4xl font-black text-gray-300 mb-8 group-hover:text-black transition-colors duration-500">03</span>
                <h4 class="text-2xl font-black uppercase tracking-tight mb-4">Curated Archive</h4>
                <p class="text-sm text-gray-600 leading-relaxed group-hover:text-gray-900 transition-colors duration-500">
                    A carefully structured database categorizing everything from the profound sciences to classic literature.
                </p>
            </div>
        </div>
    </section>

    <section class="relative z-10 py-40 px-6 text-center border-t border-black/10 mt-20">
        <div data-aos="zoom-in" data-aos-duration="1500">
            <h2 class="text-5xl md:text-8xl font-black tracking-tighter uppercase mb-12 text-black">Ready to begin?</h2>
            <a href="{{ route('register') }}" class="bg-black text-white px-12 py-5 rounded-full font-mono text-[10px] font-bold uppercase tracking-widest hover:-translate-y-2 hover:shadow-[0_20px_50px_rgba(0,0,0,0.3)] hover:bg-gray-900 transition-all duration-500 inline-block">
                Become a Member
            </a>
        </div>
    </section>

    <footer class="relative z-10 bg-black text-white pt-24 pb-12 px-6 md:px-12">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
            <div class="col-span-1 md:col-span-2">
                <span class="text-3xl font-black tracking-[0.2em] uppercase font-mono text-white block mb-6">
                    ZEN LIBRARY
                </span>
                <p class="text-sm text-gray-400 max-w-sm leading-relaxed">
                    Designed and built with intention. A sanctuary for those who seek knowledge in silence.
                </p>
            </div>
            
            <div>
                <h5 class="font-mono text-[10px] font-bold uppercase tracking-widest text-gray-500 mb-6">Navigation</h5>
                <ul class="space-y-4 text-sm text-gray-300 font-medium">
                    <li><a href="{{ route('login') }}" class="hover:text-white hover:translate-x-2 transition-all inline-block">Login Area</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-white hover:translate-x-2 transition-transform inline-block">Registration</a></li>
                    {{-- Diarahkan ke user.explore (Katalog Buku) --}}
                    <li><a href="{{ route('user.explore') }}" class="hover:text-white hover:translate-x-2 transition-transform inline-block">The Catalog</a></li>
                </ul>
            </div>

          <div>
    <h5 class="font-mono text-[10px] font-bold uppercase tracking-widest text-gray-500 mb-6">Legal</h5>
    <ul class="space-y-4 text-sm text-gray-300 font-medium">
        <li><a href="{{ route('legal.privacy') }}" class="hover:text-white hover:translate-x-2 transition-transform inline-block">Privacy Policy</a></li>
        <li><a href="{{ route('legal.terms') }}" class="hover:text-white hover:translate-x-2 transition-transform inline-block">Terms of Service</a></li>
        <li><a href="{{ route('legal.rules') }}" class="hover:text-white hover:translate-x-2 transition-transform inline-block">Library Rules</a></li>
    </ul>
</div>

        <div class="max-w-7xl mx-auto border-t border-white/20 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="font-mono text-[10px] uppercase tracking-widest text-gray-500">
                &copy; {{ date('Y') }} ZEN LABS. All rights reserved.
            </p>
            <p class="font-mono text-[10px] uppercase tracking-widest text-gray-400 italic">
                Keep it Zen.
            </p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // THE NEW AWAKENING SEQUENCE: KANJI EXPLOSION
        window.addEventListener('load', () => {
            const intro = document.getElementById('cinematic-intro');
            
            // Waktu saat animasi Kanji melebar dan menabrak kamera selesai (sekitar 2.3 detik)
            setTimeout(() => {
                intro.classList.add('hide-intro'); // Pudar hilangkan layar hitam
                document.body.style.overflowY = 'auto'; // Izinkan scroll
                
                // Memicu kemunculan teks utama dan background
                document.body.classList.add('sequence-active');
                
                // Floating lambat untuk Kanji di background dimulai setelah semuanya stabil
                setTimeout(() => {
                    document.getElementById('parallax-kanji').classList.add('floating');
                }, 4000);

                // Inisiasi AOS Scroll
                AOS.init({
                    once: true,
                    easing: 'ease-out-cubic', 
                    offset: 100,
                });

            }, 2300); 
        });

        // PARALLAX KANJI SCROLL
        window.addEventListener('scroll', () => {
            const scrolled = window.scrollY;
            const kanji = document.getElementById('parallax-kanji');
            kanji.style.transform = `translate(-50%, calc(-50% + ${scrolled * 0.3}px)) scale(${1 + scrolled * 0.0005})`;
        });

        // SMOOTH SCROLL NAVBAR
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // MAGNETIC CARD EFFECT
        document.getElementById("cards-container").onmousemove = e => {
            for(const card of document.getElementsByClassName("feature-card")) {
                const rect = card.getBoundingClientRect(),
                      x = e.clientX - rect.left,
                      y = e.clientY - rect.top;

                const centerX = rect.width / 2, centerY = rect.height / 2;
                const rotateX = -(y - centerY) / 25, rotateY = (x - centerX) / 25;

                card.style.setProperty("--mouse-x", `${x}px`);
                card.style.setProperty("--mouse-y", `${y}px`);
                
                if(card.matches(':hover')) {
                    card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.02) translateY(-10px)`;
                }
            }
        };
        
        document.getElementById("cards-container").onmouseleave = () => {
             for(const card of document.getElementsByClassName("feature-card")) {
                 card.style.transform = `perspective(1000px) rotateX(0deg) rotateY(0deg) scale(1) translateY(0)`;
             }
        };
    </script>
</body>
</html>