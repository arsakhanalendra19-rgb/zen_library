<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - ZEN Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;900&family=Space+Mono:ital,wght@0,400;0,700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style> 
        body { 
            font-family: 'Inter', sans-serif; 
            /* Background Grey Metallic persis seperti halaman utama */
            background: 
                linear-gradient(115deg, rgba(255,255,255,0) 45%, rgba(255,255,255,0.1) 50%, rgba(255,255,255,0) 55%),
                radial-gradient(ellipse at 80% 0%, rgba(209, 213, 219, 0.3) 0%, transparent 60%),
                linear-gradient(135deg, #111827 0%, #4b5563 18%, #9ca3af 32%, #e5e7eb 42%, #6b7280 55%, #9ca3af 75%, #111827 100%);
            background-attachment: fixed;
            background-size: 130% 130%;
        } 
        .font-mono { font-family: 'Space Mono', monospace; } 
        .noise-bg { 
            position: fixed; inset: 0; pointer-events: none; z-index: 0; opacity: 0.04; 
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E"); 
        }
    </style>
</head>
<body class="antialiased selection:bg-black selection:text-white overflow-x-hidden relative">
    <div class="noise-bg"></div>

    <div class="relative z-10 max-w-4xl mx-auto px-6 py-20 md:py-32">
        <a href="/" class="group inline-flex items-center gap-3 px-6 py-3 rounded-full bg-black/80 border border-white/10 text-zinc-300 hover:text-white hover:bg-black transition-all mb-16 font-mono text-[10px] uppercase tracking-widest backdrop-blur-xl shadow-xl" data-aos="fade-down">
            <span class="group-hover:-translate-x-1 transition-transform">&larr;</span> Return to Home
        </a>

        <div class="mb-20" data-aos="fade-up" data-aos-delay="100">
            <div class="flex items-center gap-3 mb-6">
               
                <span class="font-mono text-[10px] uppercase tracking-[0.4em] text-zinc-800 font-bold">Legal Document</span>
            </div>
            <h1 class="text-5xl md:text-7xl font-black italic uppercase tracking-tighter mb-4 text-black drop-shadow-sm">
                Privacy Policy
            </h1>
            <p class="font-mono text-xs uppercase tracking-widest text-zinc-700 font-bold">Effective Date: {{ date('F Y') }}</p>
        </div>

        <div class="space-y-8 text-sm md:text-base leading-relaxed font-light">
            <div class="p-10 rounded-[2.5rem] bg-black/60 border border-white/10 backdrop-blur-xl shadow-2xl hover:bg-black/70 transition-colors" data-aos="fade-up" data-aos-delay="200">
                <p class="text-2xl font-black text-white italic tracking-tight mb-4 uppercase">"We value your privacy as much as we value silence."</p>
                <p class="text-zinc-300">At ZEN Library, our mission is to provide a sanctuary for focused learning. To maintain the integrity of our system and secure our physical assets, we collect specific data points from our members.</p>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <div class="p-10 rounded-[2.5rem] bg-black/60 border border-white/10 backdrop-blur-xl shadow-2xl hover:bg-black/70 transition-colors" data-aos="fade-up" data-aos-delay="300">
                    <div class="font-mono text-3xl font-black text-zinc-500 mb-6">01</div>
                    <h2 class="text-lg font-black text-white uppercase tracking-widest mb-4 italic">Data We Collect</h2>
                    <ul class="space-y-3 text-zinc-300 text-sm">
                        <li class="flex gap-3"><span class="text-white">&bull;</span> Identity Data: Name, student ID, and email.</li>
                        <li class="flex gap-3"><span class="text-white">&bull;</span> Transactional Data: Active loans & history.</li>
                        <li class="flex gap-3"><span class="text-white">&bull;</span> System Logs: Login times and interactions.</li>
                    </ul>
                </div>

                <div class="p-10 rounded-[2.5rem] bg-black/60 border border-white/10 backdrop-blur-xl shadow-2xl hover:bg-black/70 transition-colors" data-aos="fade-up" data-aos-delay="400">
                    <div class="font-mono text-3xl font-black text-zinc-500 mb-6">02</div>
                    <h2 class="text-lg font-black text-white uppercase tracking-widest mb-4 italic">Use of Info</h2>
                    <p class="text-zinc-300 text-sm">Your data is strictly utilized for core operations: verifying identity, processing book loans, tracking overdues, and generating anonymous analytics to improve the archive.</p>
                </div>

                <div class="md:col-span-2 p-10 rounded-[2.5rem] bg-black/60 border border-white/10 backdrop-blur-xl shadow-2xl hover:bg-black/70 transition-colors" data-aos="fade-up" data-aos-delay="500">
                    <div class="font-mono text-3xl font-black text-zinc-500 mb-6">03</div>
                    <h2 class="text-lg font-black text-white uppercase tracking-widest mb-4 italic">Data Protection</h2>
                    <p class="text-zinc-300 text-sm md:text-base">Your reading history is securely stored within the ZEN Database. We do not sell, trade, or distribute your personal information or reading preferences to any third-party entities. The sanctuary remains uncompromised.</p>
                </div>
            </div>
        </div>
    </div>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ once: true, offset: 50, duration: 1000 });</script>
</body>
</html>