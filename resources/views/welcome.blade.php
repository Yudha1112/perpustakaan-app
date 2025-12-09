<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Perpustakaan Digital IBI-K57') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,800;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        h1, h2, h3, h4 { font-family: 'Playfair Display', serif; }
        
        .hero-bg {
            background-color: #0f172a;
            background-image: 
                radial-gradient(at 0% 0%, rgba(56, 189, 248, 0.1) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(234, 179, 8, 0.1) 0px, transparent 50%);
        }

        /* 3D Float Animation */
        @keyframes float-slow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
        @keyframes float-medium {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .animate-float-slow { animation: float-slow 8s ease-in-out infinite; }
        .animate-float-medium { animation: float-medium 6s ease-in-out infinite; }
        
        /* Glass Effect */
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .glass-dark {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        /* Book Card Hover Effect */
        .book-card {
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px -5px rgba(0, 0, 0, 0.1), 0 10px 20px -5px rgba(79, 70, 229, 0.1);
        }
    </style>
</head>
<body class="antialiased bg-slate-50 text-slate-900 selection:bg-amber-400 selection:text-indigo-950">

    <nav class="fixed w-full z-50 transition-all duration-300 bg-white/80 backdrop-blur-xl border-b border-slate-200/60 supports-[backdrop-filter]:bg-white/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="/" class="flex items-center gap-3 group">
                    <div class="relative w-10 h-10">
                        <div class="absolute inset-0 bg-amber-400 rounded-full blur opacity-20 group-hover:opacity-40 transition duration-500"></div>
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="relative w-full h-full object-contain drop-shadow-sm">
                    </div>
                    <div class="flex flex-col">
                        <span class="font-bold text-xl tracking-tight text-slate-900 leading-none font-serif group-hover:text-indigo-700 transition">DIGILIB</span>
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] mt-0.5">IBI Kosgoro 1957</span>
                    </div>
                </a>

                <div class="hidden md:flex items-center gap-8">
                    <a href="#koleksi" class="text-sm font-semibold text-slate-600 hover:text-indigo-700 transition">Koleksi</a>
                    <a href="#layanan" class="text-sm font-semibold text-slate-600 hover:text-indigo-700 transition">Layanan</a>
                    <a href="#" class="text-sm font-semibold text-slate-600 hover:text-indigo-700 transition">Jurnal</a>
                    
                    <div class="h-6 w-px bg-slate-200"></div>

                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 rounded-full bg-slate-100 text-slate-900 font-bold hover:bg-slate-200 transition text-sm">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-bold text-slate-700 hover:text-indigo-700 transition px-2">Masuk</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-6 py-2.5 bg-indigo-950 text-white text-sm font-bold rounded-full transition shadow-lg shadow-indigo-900/20 hover:shadow-indigo-900/40 hover:-translate-y-0.5 border border-transparent hover:border-indigo-800">
                                    Daftar Sekarang
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <section class="relative pt-32 pb-32 lg:pt-48 lg:pb-40 overflow-hidden hero-bg">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute inset-0 z-0">
                <img src="{{ asset('images/institut.png') }}" alt="Gedung Kampus" class="w-full h-full object-cover opacity-20 mix-blend-luminosity filter contrast-125">
                <div class="absolute inset-0 bg-gradient-to-t from-[#0f172a] via-[#0f172a]/90 to-transparent"></div>
            </div>
            
            <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-indigo-600/20 rounded-full blur-[120px] mix-blend-screen animate-pulse"></div>
            <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-amber-500/10 rounded-full blur-[100px] mix-blend-screen"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid lg:grid-cols-12 gap-12 lg:gap-20 items-center">
                
                <div class="lg:col-span-7 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/5 border border-white/10 backdrop-blur-md mb-8 shadow-[0_0_20px_rgba(255,255,255,0.05)]">
                        <span class="flex h-2 w-2 rounded-full bg-amber-400 shadow-[0_0_10px_#fbbf24]"></span>
                        <span class="text-indigo-100 text-xs font-bold tracking-widest uppercase">Official Digital Library</span>
                    </div>

                    <h1 class="text-5xl lg:text-7xl font-bold text-white mb-6 leading-[1.1] tracking-tight drop-shadow-lg">
                        Jendela Dunia <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-200 via-amber-400 to-amber-500">Akademik Anda.</span>
                    </h1>
                    
                    <p class="text-lg text-slate-300 mb-10 leading-relaxed font-light max-w-2xl mx-auto lg:mx-0">
                        Akses ribuan referensi ilmiah, jurnal terakreditasi, dan repositori skripsi Institut Bisnis & Informatika Kosgoro 1957 dalam satu genggaman.
                    </p>

                    <div class="relative max-w-lg mx-auto lg:mx-0 group">
                        <div class="absolute -inset-1 bg-gradient-to-r from-amber-400 to-indigo-600 rounded-full blur opacity-25 group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
                        <div class="relative bg-white/10 backdrop-blur-md p-2 rounded-full border border-white/20 flex shadow-2xl">
                            <input type="text" placeholder="Cari judul buku, skripsi, atau penulis..." class="w-full bg-transparent border-none text-white placeholder-slate-400 focus:ring-0 px-6 py-3 font-medium">
                            <button class="bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-indigo-950 font-bold py-3 px-8 rounded-full transition-all shadow-lg transform hover:-translate-y-0.5">
                                Cari
                            </button>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-wrap justify-center lg:justify-start gap-3 text-sm text-slate-400">
                        <span>Populer:</span>
                        <a href="#" class="px-3 py-1 rounded-full bg-white/5 hover:bg-white/10 hover:text-amber-400 border border-white/5 transition">Manajemen</a>
                        <a href="#" class="px-3 py-1 rounded-full bg-white/5 hover:bg-white/10 hover:text-amber-400 border border-white/5 transition">Teknologi</a>
                        <a href="#" class="px-3 py-1 rounded-full bg-white/5 hover:bg-white/10 hover:text-amber-400 border border-white/5 transition">Bisnis</a>
                    </div>
                </div>

                <div class="lg:col-span-5 relative hidden lg:block perspective-1000">
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[120%] h-[120%] bg-indigo-500/20 rounded-full blur-[80px]"></div>
                    
                    <div class="relative z-20 animate-float-slow group">
                        <div class="glass-dark rounded-3xl p-6 transform rotate-y-12 rotate-x-6 hover:rotate-0 transition-all duration-700 ease-out shadow-2xl border-t border-l border-white/20">
                            <div class="flex justify-between items-center mb-6 border-b border-white/10 pb-4">
                                <div class="flex gap-2">
                                    <div class="w-2.5 h-2.5 rounded-full bg-red-500/80"></div>
                                    <div class="w-2.5 h-2.5 rounded-full bg-yellow-500/80"></div>
                                    <div class="w-2.5 h-2.5 rounded-full bg-green-500/80"></div>
                                </div>
                                <div class="text-[10px] text-slate-400 font-mono tracking-widest uppercase">IBI-K57 Digital Access</div>
                            </div>
                            
                            <div class="flex gap-5">
                                <div class="w-[40%] bg-slate-800 rounded-xl aspect-[3/4] shadow-2xl overflow-hidden relative group-hover:shadow-[0_0_30px_rgba(251,191,36,0.3)] transition-all duration-500">
                                    <img src="{{ asset('images/Himsisko.jpg') }}" 
                                         alt="Himsisko" 
                                         class="w-full h-full object-cover transition duration-700 transform group-hover:scale-110">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                                    <div class="absolute bottom-3 left-3">
                                        <p class="text-[10px] text-amber-400 font-bold uppercase tracking-wider">New Release</p>
                                    </div>
                                </div>
                                
                                <div class="w-[60%] space-y-4 pt-2">
                                    <div class="space-y-2">
                                        <div class="h-2 w-16 bg-indigo-500/50 rounded-full"></div>
                                        <div class="h-4 w-full bg-slate-700/50 rounded animate-pulse"></div>
                                        <div class="h-4 w-3/4 bg-slate-700/50 rounded"></div>
                                    </div>
                                    
                                    <div class="space-y-2 pt-2">
                                        <div class="h-2 w-full bg-slate-800 rounded"></div>
                                        <div class="h-2 w-full bg-slate-800 rounded"></div>
                                        <div class="h-2 w-5/6 bg-slate-800 rounded"></div>
                                    </div>
                                    
                                    <div class="pt-4 flex items-center gap-3">
                                        <div class="px-4 py-1.5 rounded-lg bg-amber-500 text-indigo-950 text-xs font-bold shadow-lg shadow-amber-500/20">
                                            Borrow
                                        </div>
                                        <div class="p-1.5 rounded-lg border border-white/20 text-white/50">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" /></svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="absolute top-[60%] -left-12 z-30 animate-float-medium" style="animation-delay: 1.5s;">
                        <div class="glass-dark px-5 py-4 rounded-2xl flex items-center gap-4 shadow-xl border-l-4 border-l-green-500">
                            <div class="relative">
                                <span class="absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-20 animate-ping"></span>
                                <div class="bg-green-500/20 p-2 rounded-full text-green-400 relative">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <p class="text-[10px] text-slate-400 uppercase tracking-wider">Status Server</p>
                                <p class="text-sm font-bold text-white">Online 24/7</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-4 lg:gap-6">
                <div class="glass-dark p-6 rounded-2xl text-center group hover:bg-white/5 transition border-t border-white/10">
                    <p class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-b from-white to-slate-400 group-hover:to-amber-400 transition-all">10k+</p>
                    <p class="text-xs text-slate-400 mt-2 uppercase tracking-widest font-semibold">Koleksi Buku</p>
                </div>
                <div class="glass-dark p-6 rounded-2xl text-center group hover:bg-white/5 transition border-t border-white/10">
                    <p class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-b from-white to-slate-400 group-hover:to-amber-400 transition-all">2.5k</p>
                    <p class="text-xs text-slate-400 mt-2 uppercase tracking-widest font-semibold">E-Journal</p>
                </div>
                <div class="glass-dark p-6 rounded-2xl text-center group hover:bg-white/5 transition border-t border-white/10">
                    <p class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-b from-white to-slate-400 group-hover:to-amber-400 transition-all">500+</p>
                    <p class="text-xs text-slate-400 mt-2 uppercase tracking-widest font-semibold">Skripsi</p>
                </div>
                <div class="glass-dark p-6 rounded-2xl text-center group hover:bg-white/5 transition border-t border-white/10">
                    <p class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-b from-white to-slate-400 group-hover:to-amber-400 transition-all">1k+</p>
                    <p class="text-xs text-slate-400 mt-2 uppercase tracking-widest font-semibold">Anggota</p>
                </div>
            </div>
        </div>
    </section>

    <section id="layanan" class="py-24 bg-slate-50 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-indigo-600 font-bold tracking-wider uppercase text-xs mb-2 block">Fasilitas Kampus</span>
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">Layanan Akademik Premium</h2>
                <div class="w-20 h-1 bg-amber-500 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 hover:border-indigo-100 hover:shadow-xl hover:shadow-indigo-900/5 transition-all duration-300 group">
                    <div class="w-16 h-16 bg-indigo-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-indigo-600 group-hover:rotate-6 transition-all duration-300">
                        <svg class="w-8 h-8 text-indigo-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 font-serif">Katalog Digital (OPAC)</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">Pencarian koleksi fisik dan digital yang cepat dan presisi menggunakan standar metadata internasional.</p>
                </div>

                <div class="bg-slate-900 p-8 rounded-3xl shadow-2xl shadow-indigo-900/10 transform md:-translate-y-4 border border-slate-800 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-amber-500/10 rounded-full blur-3xl -mr-10 -mt-10 group-hover:bg-amber-500/20 transition"></div>
                    <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-amber-500 transition-all duration-300">
                        <svg class="w-8 h-8 text-amber-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3 font-serif">Repository Ilmiah</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Arsip digital skripsi, tesis, dan publikasi dosen IBI-K57 yang dapat diakses untuk referensi penelitian.</p>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 hover:border-indigo-100 hover:shadow-xl hover:shadow-indigo-900/5 transition-all duration-300 group">
                    <div class="w-16 h-16 bg-indigo-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-indigo-600 group-hover:-rotate-6 transition-all duration-300">
                        <svg class="w-8 h-8 text-indigo-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 font-serif">E-Journal Access</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">Akses langsung ke berbagai database jurnal nasional dan internasional yang dilanggan oleh kampus.</p>
                </div>
            </div>
        </div>
    </section>


    <footer class="bg-slate-950 text-slate-400 py-16 border-t border-slate-900 relative overflow-hidden">
        <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(#6366f1 1px, transparent 1px); background-size: 32px 32px;"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                <div class="lg:col-span-1">
                    <div class="flex items-center gap-3 mb-6">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-10 h-auto grayscale brightness-200 contrast-200">
                        <span class="font-bold text-2xl text-white font-serif tracking-tight">DIGILIB</span>
                    </div>
                    <p class="text-sm leading-relaxed mb-6">
                        Institut Bisnis & Informatika Kosgoro 1957. <br>
                        Membangun generasi unggul melalui literasi digital yang inklusif.
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-amber-500 hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-amber-500 hover:text-white transition"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-amber-500 hover:text-white transition"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-6 font-serif">Jelajahi</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#" class="hover:text-amber-500 transition duration-300 flex items-center gap-2"><span class="w-1 h-1 bg-slate-600 rounded-full"></span> Koleksi Terbaru</a></li>
                        <li><a href="#" class="hover:text-amber-500 transition duration-300 flex items-center gap-2"><span class="w-1 h-1 bg-slate-600 rounded-full"></span> Topik Populer</a></li>
                        <li><a href="#" class="hover:text-amber-500 transition duration-300 flex items-center gap-2"><span class="w-1 h-1 bg-slate-600 rounded-full"></span> Jurnal Internasional</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-6 font-serif">Layanan</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#" class="hover:text-amber-500 transition duration-300">Keanggotaan</a></li>
                        <li><a href="#" class="hover:text-amber-500 transition duration-300">Peminjaman Ruang</a></li>
                        <li><a href="#" class="hover:text-amber-500 transition duration-300">Cek Plagiasi</a></li>
                        <li><a href="#" class="hover:text-amber-500 transition duration-300">Panduan Akses</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-6 font-serif">Kontak</h4>
                    <ul class="space-y-4 text-sm">
                        <li class="flex gap-4 items-start">
                            <div class="mt-1 p-1 bg-white/10 rounded">
                                <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <span class="leading-relaxed">Kampus IBI-K57, Lenteng Agung, Jakarta Selatan.</span>
                        </li>
                        <li class="flex gap-4 items-center">
                            <div class="p-1 bg-white/10 rounded">
                                <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <span>library@ibi-k57.ac.id</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-slate-900 pt-8 flex flex-col md:flex-row justify-between items-center text-sm">
                <p>&copy; {{ date('Y') }} IBI-K57 Digital Library.</p>
                <div class="flex gap-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-white transition">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>