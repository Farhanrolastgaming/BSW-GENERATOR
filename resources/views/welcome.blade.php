<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BSW GENERATOR | Platform Otomatisasi Artikel Wordpress</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('image/Logo Bsw.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass-nav {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-12px); }
        }
        .animate-float-slow {
            animation: floatSlow 6s ease-in-out infinite;
        }
    </style>
</head>
<body class="antialiased bg-slate-50 text-slate-800 selection:bg-indigo-500 selection:text-white" 
      x-data="{ mobileMenuOpen: false, scrolledFromTop: false, activeFaq: 1 }" 
      @scroll.window="scrolledFromTop = (window.pageYOffset > 20) ? true : false">
    
    <!-- ========================================================================= -->
    <!-- 1. NAVIGATION BAR (Sticky Glassmorphic)                                    -->
    <!-- ========================================================================= -->
    <nav :class="{ 'glass-nav shadow-sm border-slate-200/80': scrolledFromTop, 'bg-transparent border-transparent': !scrolledFromTop }" 
         class="fixed w-full z-50 transition-all duration-300 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Brand Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="/" class="flex items-center gap-3 group">
                        <div class="w-14 h-12 flex items-center justify-center transform group-hover:scale-105 transition-transform duration-300">
                            <img src="{{ asset('image/Logo Bsw.png') }}?v={{ filemtime(public_path('image/Logo Bsw.png')) }}" alt="BSW Logo" class="w-full h-full object-contain">
                        </div>
                        <span class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">BSW GENERATOR</span>
                    </a>
                </div>

                <!-- Desktop Navigation Menu -->
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="#beranda" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors">Beranda</a>
                    <a href="#fitur" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors">Fitur Unggulan</a>
                    <a href="#cara-kerja" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors">Cara Kerja</a>
                    <a href="#komparasi" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors">Komparasi</a>
                    <a href="#keamanan" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors">Keamanan</a>
                    <a href="#faq" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors">FAQ</a>
                </div>

                <!-- Auth Buttons (Desktop) -->
                <div class="hidden sm:flex items-center space-x-3">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-md shadow-indigo-200 transition-all">
                                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                                <span>Buka Dashboard</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-indigo-600 transition-colors px-3 py-2">
                                Masuk
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 border border-transparent text-sm font-bold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 shadow-md shadow-indigo-200 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                                    <span>Daftar Gratis</span>
                                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>

                <!-- Mobile Menu Button -->
                <div class="lg:hidden flex items-center">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="text-slate-600 hover:text-slate-900 p-2 rounded-xl border border-slate-200">
                        <i data-lucide="menu" class="w-6 h-6" x-show="!mobileMenuOpen"></i>
                        <i data-lucide="x" class="w-6 h-6" x-show="mobileMenuOpen" x-cloak></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             class="lg:hidden absolute top-20 left-0 w-full bg-white shadow-2xl border-b border-slate-100 p-4" x-cloak>
            <div class="space-y-2">
                <a href="#beranda" @click="mobileMenuOpen = false" class="block px-3 py-2.5 text-base font-semibold text-slate-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl">Beranda</a>
                <a href="#fitur" @click="mobileMenuOpen = false" class="block px-3 py-2.5 text-base font-semibold text-slate-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl">Fitur Unggulan</a>
                <a href="#cara-kerja" @click="mobileMenuOpen = false" class="block px-3 py-2.5 text-base font-semibold text-slate-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl">Cara Kerja</a>
                <a href="#komparasi" @click="mobileMenuOpen = false" class="block px-3 py-2.5 text-base font-semibold text-slate-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl">Komparasi</a>
                <a href="#keamanan" @click="mobileMenuOpen = false" class="block px-3 py-2.5 text-base font-semibold text-slate-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl">Keamanan</a>
                <a href="#faq" @click="mobileMenuOpen = false" class="block px-3 py-2.5 text-base font-semibold text-slate-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl">FAQ</a>
                
                <div class="border-t border-slate-100 pt-4 mt-2">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="block w-full text-center px-4 py-3 text-base font-bold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 shadow-md">Buka Dashboard</a>
                        @else
                            <div class="grid grid-cols-2 gap-3">
                                <a href="{{ route('login') }}" class="flex justify-center items-center px-4 py-2.5 border border-slate-200 text-sm font-bold text-slate-700 bg-white rounded-xl hover:bg-slate-50">Masuk</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="flex justify-center items-center px-4 py-2.5 border border-transparent text-sm font-bold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 shadow-md">Daftar</a>
                                @endif
                            </div>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- ========================================================================= -->
    <!-- 2. HERO SECTION + INTERACTIVE LIVE UI SHOWCASE                           -->
    <!-- ========================================================================= -->
    <main id="beranda" class="pt-32 pb-16 lg:pt-40 lg:pb-24 overflow-hidden relative">
        <!-- Background Ornaments -->
        <div class="absolute inset-0 bg-slate-50">
            <div class="absolute inset-0" style="background-image: radial-gradient(#e2e8f0 1.2px, transparent 1.2px); background-size: 36px 36px;"></div>
        </div>
        <div class="absolute top-10 right-1/4 w-[500px] h-[500px] bg-indigo-400/20 rounded-full mix-blend-multiply filter blur-[90px] pointer-events-none"></div>
        <div class="absolute top-40 left-1/4 w-[550px] h-[550px] bg-purple-400/20 rounded-full mix-blend-multiply filter blur-[100px] pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

            <!-- Main Heading -->
            <h1 class="text-4xl sm:text-5xl lg:text-7xl font-black tracking-tight text-slate-900 mb-6 leading-[1.15]">
                Kelola Multi-WordPress & <br class="hidden sm:block"/>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600">
                    Produksi Artikel SEO via AI
                </span>
            </h1>
            
            <!-- Subtitle -->
            <p class="max-w-3xl text-base sm:text-xl text-slate-600 mx-auto mb-10 leading-relaxed font-normal">
                Platform otomasi terpadu untuk pemilik PBN, blogger, dan media agensi. Hasilkan artikel berstandar <strong>Yoast SEO 100%</strong>, sisipkan link Wikipedia & permalink otomatis, serta publikasikan massal ke berbagai website dalam hitungan detik.
            </p>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row justify-center items-center gap-4 mb-6">
                <a href="{{ route('register') }}" class="w-full sm:w-auto inline-flex justify-center items-center gap-2.5 px-8 py-4 border border-transparent text-base sm:text-lg font-bold rounded-2xl text-white bg-indigo-600 hover:bg-indigo-700 shadow-xl shadow-indigo-300/50 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                    <i data-lucide="sparkles" class="w-5 h-5 text-amber-300"></i>
                    <span>Mulai Sekarang — Gratis</span>
                    <i data-lucide="arrow-right" class="w-5 h-5"></i>
                </a>
                <a href="#cara-kerja" class="w-full sm:w-auto inline-flex justify-center items-center gap-2 px-8 py-4 border border-slate-200 text-base sm:text-lg font-bold rounded-2xl text-slate-700 bg-white hover:bg-slate-50 hover:border-slate-300 shadow-xs transition-all duration-300">
                    <i data-lucide="play-circle" class="w-5 h-5 text-indigo-600"></i>
                    <span>Pelajari Cara Kerja</span>
                </a>
            </div>

            <!-- Trust Badges -->
            <div class="flex flex-wrap items-center justify-center gap-y-2 gap-x-6 text-xs text-slate-500 font-semibold mb-16">
                <span class="flex items-center gap-1.5"><i data-lucide="check" class="w-4 h-4 text-emerald-500"></i> Tanpa Kartu Kredit</span>
                <span class="flex items-center gap-1.5"><i data-lucide="check" class="w-4 h-4 text-emerald-500"></i> Setup 2 Menit</span>
                <span class="flex items-center gap-1.5"><i data-lucide="check" class="w-4 h-4 text-emerald-500"></i> Kredensial Terenkripsi AES-256</span>
                <span class="flex items-center gap-1.5"><i data-lucide="check" class="w-4 h-4 text-emerald-500"></i> Kompatibel WP 6.x</span>
            </div>
            
            <!-- High-Fidelity App UI Showcase (Replaces Generic Unsplash Mockup) -->
            <div class="relative max-w-5xl mx-auto animate-float-slow text-left">
                <div class="rounded-3xl border border-slate-200/80 shadow-2xl bg-white overflow-hidden ring-1 ring-slate-900/5">
                    <!-- Browser Window Bar -->
                    <div class="h-11 bg-slate-900 px-4 flex items-center justify-between border-b border-slate-800">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                            <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                            <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                            <span class="ml-2 text-xs font-mono text-slate-400">bswgenerator.app / editor / preview</span>
                        </div>
                        <div class="hidden sm:flex items-center gap-2 text-[11px] text-emerald-400 font-semibold bg-emerald-950/60 px-2.5 py-0.5 rounded-full border border-emerald-800">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>REST API 200 OK</span>
                        </div>
                    </div>

                    <!-- Application Dashboard Workspace Mockup -->
                    <div class="p-4 sm:p-6 bg-slate-50/50">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                            <!-- Left: Article Content Preview (8 cols) -->
                            <div class="lg:col-span-7 bg-white p-5 rounded-2xl border border-slate-200/70 shadow-xs space-y-4">
                                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">AI SEO Draft</span>
                                        <span class="text-xs text-slate-400">Target: <strong>Portal Solo Raya</strong></span>
                                    </div>
                                    <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-100 flex items-center gap-1">
                                        <i data-lucide="check-circle-2" class="w-3 h-3"></i> Siap Publikasi
                                    </span>
                                </div>

                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Paragraf Meta Deskripsi (Outbound Wikipedia):</p>
                                    <p class="text-xs text-slate-600 mt-1 leading-relaxed bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                                        Panduan terlengkap eksplorasi kuliner khas <a href="#" class="text-indigo-600 font-bold underline">Surakarta</a> dari pagi hingga malam hari dengan rekomendasi kuliner legendaris dan tips hemat.
                                    </p>
                                </div>

                                <div>
                                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900 border-l-4 border-indigo-600 pl-3 leading-snug">
                                        <a href="#" class="hover:text-indigo-600">Rekomendasi Kuliner Legendaris di Surakarta Paling Wajib Dicoba</a>
                                    </h3>
                                    <p class="text-[10px] text-indigo-500 font-mono mt-1 pl-3">Live Permalink WP otomatis disematkan pada tag H2 ↗</p>
                                </div>

                                <div class="flex items-center justify-between pt-2 text-xs text-slate-500 border-t border-slate-100">
                                    <span>Focus Keyphrase: <strong class="text-slate-800">Kuliner Surakarta</strong></span>
                                    <span>Jumlah Kata: <strong class="text-slate-800">842 Kata</strong></span>
                                </div>
                            </div>

                            <!-- Right: Live Yoast SEO Audit Panel (5 cols) -->
                            <div class="lg:col-span-5 bg-white p-5 rounded-2xl border border-slate-200/70 shadow-xs flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
                                        <div class="flex items-center gap-1.5">
                                            <i data-lucide="activity" class="w-4 h-4 text-emerald-600"></i>
                                            <span class="text-xs font-extrabold text-slate-900">Audit Yoast SEO Realtime</span>
                                        </div>
                                        <span class="text-xs font-black px-2 py-0.5 rounded-full bg-emerald-500 text-white">100% HIJAU</span>
                                    </div>

                                    <!-- Checklist Items -->
                                    <ul class="space-y-2 text-xs text-slate-600">
                                        <li class="flex items-center gap-2">
                                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-500 shrink-0"></i>
                                            <span>Focus Keyphrase ada di Judul H2</span>
                                        </li>
                                        <li class="flex items-center gap-2">
                                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-500 shrink-0"></i>
                                            <span>Keyphrase di Paragraf Pembuka</span>
                                        </li>
                                        <li class="flex items-center gap-2">
                                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-500 shrink-0"></i>
                                            <span>Outbound Link Wikipedia Otomatis</span>
                                        </li>
                                        <li class="flex items-center gap-2">
                                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-500 shrink-0"></i>
                                            <span>Featured Image di Dalam Konten</span>
                                        </li>
                                        <li class="flex items-center gap-2">
                                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-500 shrink-0"></i>
                                            <span>Live Permalink pada Tag H2</span>
                                        </li>
                                    </ul>
                                </div>

                                <div class="mt-4 pt-3 border-t border-slate-100">
                                    <button type="button" class="w-full py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-bold text-xs rounded-xl shadow-md flex items-center justify-center gap-1.5">
                                        <i data-lucide="send" class="w-3.5 h-3.5"></i>
                                        <span>Terbitkan ke WordPress Sekarang</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Glow Background -->
                <div class="absolute inset-0 bg-gradient-to-t from-indigo-500 via-purple-500 to-pink-500 opacity-20 filter blur-3xl -z-10 transform translate-y-10 scale-105 rounded-3xl pointer-events-none"></div>
            </div>
        </div>
    </main>

    <!-- ========================================================================= -->
    <!-- 3. METRICS & SOCIAL PROOF COUNTER BAR                                     -->
    <!-- ========================================================================= -->
    <section class="py-12 bg-white border-y border-slate-100 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div class="p-4">
                    <p class="text-3xl sm:text-5xl font-black text-indigo-600">10x</p>
                    <p class="text-xs sm:text-sm font-bold text-slate-900 mt-1">Lebih Cepat</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Dari penulisan & posting manual</p>
                </div>
                <div class="p-4">
                    <p class="text-3xl sm:text-5xl font-black text-emerald-600">100%</p>
                    <p class="text-xs sm:text-sm font-bold text-slate-900 mt-1">Yoast SEO Score</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Kepatuhan on-page berstandar hijau</p>
                </div>
                <div class="p-4">
                    <p class="text-3xl sm:text-5xl font-black text-purple-600">10 Situs</p>
                    <p class="text-xs sm:text-sm font-bold text-slate-900 mt-1">Terkoneksi Serentak</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Manajemen multi-web dalam 1 akun</p>
                </div>
                <div class="p-4">
                    <p class="text-3xl sm:text-5xl font-black text-slate-800">AES-256</p>
                    <p class="text-xs sm:text-sm font-bold text-slate-900 mt-1">Enkripsi Kredensial</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Keamanan tingkat tinggi & tanpa plugin</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 4. CARA KERJA (#cara-kerja) - 3 LANGKAH MUDAH                              -->
    <!-- ========================================================================= -->
    <section id="cara-kerja" class="py-24 bg-slate-50 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="mt-4 text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">
                    3 Langkah dari Ide Hingga Tayang di WordPress
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
                <!-- Step 1 -->
                <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-xl transition-all duration-300 relative group">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center font-black text-xl mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                        1
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Hubungkan Website WordPress</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Masukkan URL website dan Application Password Anda. Sistem memverifikasi koneksi REST API secara instan tanpa perlu kata sandi utama atau plugin tambahan.
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-xl transition-all duration-300 relative group">
                    <div class="w-14 h-14 rounded-2xl bg-purple-50 border border-purple-100 text-purple-600 flex items-center justify-center font-black text-xl mb-6 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                        2
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Generate Konten SEO via AI</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Ketikkan Focus Keyword dan topik. AI Gemini akan menulis artikel komprehensif, menyusun meta deskripsi, menyematkan outbound link Wikipedia daerah, dan thumbnail.
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-xl transition-all duration-300 relative group">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center font-black text-xl mb-6 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                        3
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Satu Klik Publikasi Massal</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Pilih mode Publish Langsung, Draft, atau Jadwalkan. Sistem otomatis membungkus tag H2 dengan live permalink dan menyinkronkan kategori WordPress Anda.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 5. FITUR UNGGULAN BENTO GRID (#fitur)                                      -->
    <!-- ========================================================================= -->
    <section id="fitur" class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="mt-4 text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">
                    Dirancang Khusus untuk Kebutuhan SEO Profesional
                </h2>
                <p class="mt-3 text-base text-slate-600">
                    Bukan sekadar menulis teks biasa. BSW GENERATOR menghasilkan konten yang teroptimasi secara on-page hingga ke detail teknis WordPress.
                </p>
            </div>

            <!-- Bento Grid 6 Features -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Bento 1 -->
                <div class="bg-slate-50 p-8 rounded-3xl border border-slate-200/80 hover:border-indigo-200 hover:shadow-lg transition-all">
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-5">
                        <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Yoast SEO Ready (100% Hijau)</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Paragraf meta deskripsi diformat di atas H2, parameter meta <code class="text-xs bg-slate-200 px-1 py-0.5 rounded">_yoast_wpseo_title</code>, focus keyphrase, dan audit on-page 7 kriteria otomatis terpenuhi.
                    </p>
                </div>

                <!-- Bento 2 -->
                <div class="bg-slate-50 p-8 rounded-3xl border border-slate-200/80 hover:border-indigo-200 hover:shadow-lg transition-all">
                    <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center mb-5">
                        <i data-lucide="globe" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Smart Geotargeting & Wikipedia Link</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Mendeteksi nama kota/daerah dalam topik artikel, menghubungi REST API resmi Wikipedia, dan menyisipkan outbound link otoritatif secara otomatis di paragraf pembuka.
                    </p>
                </div>

                <!-- Bento 3 -->
                <div class="bg-slate-50 p-8 rounded-3xl border border-slate-200/80 hover:border-indigo-200 hover:shadow-lg transition-all">
                    <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center mb-5">
                        <i data-lucide="link" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Live Permalink Auto-Wrapping</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Saat artikel diterbitkan ke WordPress, sistem mengambil permalink resmi dan otomatis membungkus judul di tag H2 menjadi internal link yang memperkuat SEO on-page.
                    </p>
                </div>

                <!-- Bento 4 -->
                <div class="bg-slate-50 p-8 rounded-3xl border border-slate-200/80 hover:border-indigo-200 hover:shadow-lg transition-all">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center mb-5">
                        <i data-lucide="image" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">In-Content Featured Image</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Thumbnail yang diunggah otomatis disematkan langsung di dalam isi konten tepat di bawah tag H2 dengan ALT text optimal, dan otomatis disinkronkan ke WordPress Media Library.
                    </p>
                </div>

                <!-- Bento 5 -->
                <div class="bg-slate-50 p-8 rounded-3xl border border-slate-200/80 hover:border-indigo-200 hover:shadow-lg transition-all">
                    <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center mb-5">
                        <i data-lucide="activity" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">WordPress Connection Radar</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Pantau status seluruh website Anda dalam satu radar visual. Mengetahui secara cepat apakah koneksi Active (200 OK), Error Kredensial, atau Host Unreachable.
                    </p>
                </div>

                <!-- Bento 6 -->
                <div class="bg-slate-50 p-8 rounded-3xl border border-slate-200/80 hover:border-indigo-200 hover:shadow-lg transition-all">
                    <div class="w-12 h-12 rounded-xl bg-cyan-100 text-cyan-700 flex items-center justify-center mb-5">
                        <i data-lucide="layers" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Kategori & Tag WordPress Live</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Mengambil taksonomi kategori dan sub-kategori asli dari WordPress secara real-time. Tidak perlu membuat kategori manual di dua tempat terpisah.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 6. KOMPARASI: CARA MANUAL VS BSW GENERATOR (#komparasi)                   -->
    <!-- ========================================================================= -->
    <section id="komparasi" class="py-24 bg-slate-900 text-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="mt-4 text-3xl sm:text-4xl font-black text-white tracking-tight">
                    Mengapa Praktisi SEO Memilih BSW GENERATOR?
                </h2>
                <p class="mt-3 text-base text-slate-400">
                    Bandingkan proses produksi konten cara manual dengan alur otomatisasi BSW GENERATOR.
                </p>
            </div>

            <!-- Comparison Table Container -->
            <div class="bg-slate-800/80 rounded-3xl border border-slate-700 overflow-hidden shadow-2xl backdrop-blur-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="border-b border-slate-700 bg-slate-850">
                                <th class="p-4 sm:p-5 font-bold text-slate-300 w-1/3">Aspek Alur Kerja</th>
                                <th class="p-4 sm:p-5 font-bold text-slate-400 w-1/3">Cara Manual Konvensional</th>
                                <th class="p-4 sm:p-5 font-black text-emerald-400 bg-emerald-950/40 w-1/3 border-l border-emerald-800/40">
                                    <span class="flex items-center gap-1.5">
                                        <i data-lucide="zap" class="w-4 h-4 text-amber-300"></i>
                                        <span>Dengan BSW GENERATOR</span>
                                    </span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/60 text-slate-300">
                            <tr>
                                <td class="p-4 sm:p-5 font-bold text-white">Waktu per Artikel</td>
                                <td class="p-4 sm:p-5 text-slate-400 flex items-center gap-2">
                                    <i data-lucide="x" class="w-4 h-4 text-rose-400 shrink-0"></i>
                                    <span>2 - 3 jam per artikel</span>
                                </td>
                                <td class="p-4 sm:p-5 font-bold text-emerald-300 bg-emerald-950/20 border-l border-emerald-800/40">
                                    <span class="flex items-center gap-2">
                                        <i data-lucide="check" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                                        <span>Kurang dari 30 detik</span>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="p-4 sm:p-5 font-bold text-white">Audit Yoast SEO</td>
                                <td class="p-4 sm:p-5 text-slate-400 flex items-center gap-2">
                                    <i data-lucide="x" class="w-4 h-4 text-rose-400 shrink-0"></i>
                                    <span>Ceklis dan revisi manual berulang kali</span>
                                </td>
                                <td class="p-4 sm:p-5 font-bold text-emerald-300 bg-emerald-950/20 border-l border-emerald-800/40">
                                    <span class="flex items-center gap-2">
                                        <i data-lucide="check" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                                        <span>100% Otomatis Hijau & Terpenuhi</span>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="p-4 sm:p-5 font-bold text-white">Publikasi Multi-Website</td>
                                <td class="p-4 sm:p-5 text-slate-400 flex items-center gap-2">
                                    <i data-lucide="x" class="w-4 h-4 text-rose-400 shrink-0"></i>
                                    <span>Login ke WP-Admin satu per satu</span>
                                </td>
                                <td class="p-4 sm:p-5 font-bold text-emerald-300 bg-emerald-950/20 border-l border-emerald-800/40">
                                    <span class="flex items-center gap-2">
                                        <i data-lucide="check" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                                        <span>1-Klik ke seluruh website tujuan</span>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="p-4 sm:p-5 font-bold text-white">Outbound Link Otoritatif</td>
                                <td class="p-4 sm:p-5 text-slate-400 flex items-center gap-2">
                                    <i data-lucide="x" class="w-4 h-4 text-rose-400 shrink-0"></i>
                                    <span>Riset manual link Wikipedia daerah di Google</span>
                                </td>
                                <td class="p-4 sm:p-5 font-bold text-emerald-300 bg-emerald-950/20 border-l border-emerald-800/40">
                                    <span class="flex items-center gap-2">
                                        <i data-lucide="check" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                                        <span>Otomasi OpenSearch Wikipedia ID</span>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="p-4 sm:p-5 font-bold text-white">Keamanan Kredensial</td>
                                <td class="p-4 sm:p-5 text-slate-400 flex items-center gap-2">
                                    <i data-lucide="x" class="w-4 h-4 text-rose-400 shrink-0"></i>
                                    <span>Berbagi password akun admin berisiko tinggi</span>
                                </td>
                                <td class="p-4 sm:p-5 font-bold text-emerald-300 bg-emerald-950/20 border-l border-emerald-800/40">
                                    <span class="flex items-center gap-2">
                                        <i data-lucide="check" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                                        <span>Application Password tersandi AES-256</span>
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 7. KEAMANAN & ENKRIPSI (TRUST CENTER) (#keamanan)                         -->
    <!-- ========================================================================= -->
    <section id="keamanan" class="py-24 bg-slate-50 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-indigo-900 to-slate-900 rounded-3xl p-8 sm:p-14 text-white shadow-xl relative overflow-hidden">
                <div class="relative z-10 max-w-3xl">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-indigo-500/20 border border-indigo-400/30 text-indigo-300 text-xs font-bold mb-6">
                        <i data-lucide="shield-check" class="w-4 h-4 text-emerald-400"></i>
                        <span>Keamanan Data & Privasi Terjamin</span>
                    </div>

                    <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight mb-4 leading-snug">
                        Website Anda Aman Tanpa Berbagi Kata Sandi Utama
                    </h2>
                    <p class="text-slate-300 text-sm sm:text-base leading-relaxed mb-8">
                        BSW GENERATOR mengadopsi standar otentikasi resmi <strong>WordPress Application Password</strong>. Anda tidak perlu memasang plugin pihak ketiga yang berpotensi memperlambat situs, dan kredensial Anda tersimpan terenkripsi dengan aman di database.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div class="bg-white/5 border border-white/10 p-4 rounded-2xl">
                            <h4 class="font-bold text-sm text-indigo-200 mb-1">Proteksi SSRF</h4>
                            <p class="text-xs text-slate-400">Memblokir akses ke alamat IP privat & jaringan internal.</p>
                        </div>
                        <div class="bg-white/5 border border-white/10 p-4 rounded-2xl">
                            <h4 class="font-bold text-sm text-indigo-200 mb-1">Enkripsi AES-256</h4>
                            <p class="text-xs text-slate-400">Kredensial Application Password dienkripsi dua arah.</p>
                        </div>
                        <div class="bg-white/5 border border-white/10 p-4 rounded-2xl">
                            <h4 class="font-bold text-sm text-indigo-200 mb-1">Hak Akses Fleksibel</h4>
                            <p class="text-xs text-slate-400">Akses dapat dicabut kapan pun langsung dari admin WordPress.</p>
                        </div>
                    </div>
                </div>

                <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-indigo-600/20 rounded-full filter blur-3xl pointer-events-none"></div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 8. FREQUENTLY ASKED QUESTIONS (FAQ) (#faq)                                 -->
    <!-- ========================================================================= -->
    <section id="faq" class="py-24 bg-white relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="mt-4 text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">
                    FAQ
                </h2>
                <p class="mt-3 text-base text-slate-600">
                    Semua yang perlu Anda ketahui tentang BSW GENERATOR.
                </p>
            </div>

            <!-- FAQ Accordion Items -->
            <div class="space-y-4">
                <!-- FAQ 1 -->
                <div class="border border-slate-200 rounded-2xl overflow-hidden transition-colors" :class="{ 'border-indigo-300 bg-indigo-50/20': activeFaq === 1 }">
                    <button type="button" @click="activeFaq = (activeFaq === 1 ? null : 1)" class="w-full px-6 py-5 text-left font-bold text-slate-900 flex justify-between items-center gap-4">
                        <span class="text-sm sm:text-base">Apakah saya harus menginstal plugin khusus di WordPress saya?</span>
                        <i data-lucide="chevron-down" class="w-5 h-5 text-slate-400 transition-transform duration-200 shrink-0" :class="{ 'rotate-180 text-indigo-600': activeFaq === 1 }"></i>
                    </button>
                    <div x-show="activeFaq === 1" x-collapse class="px-6 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Sama sekali tidak perlu! BSW GENERATOR berkomunikasi langsung dengan <strong>WordPress REST API resmi (Core)</strong> yang sudah aktif secara default di semua instalasi WordPress sejak versi 4.7 ke atas.
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="border border-slate-200 rounded-2xl overflow-hidden transition-colors" :class="{ 'border-indigo-300 bg-indigo-50/20': activeFaq === 2 }">
                    <button type="button" @click="activeFaq = (activeFaq === 2 ? null : 2)" class="w-full px-6 py-5 text-left font-bold text-slate-900 flex justify-between items-center gap-4">
                        <span class="text-sm sm:text-base">Apakah format artikel yang dihasilkan benar-benar lolos uji Yoast SEO?</span>
                        <i data-lucide="chevron-down" class="w-5 h-5 text-slate-400 transition-transform duration-200 shrink-0" :class="{ 'rotate-180 text-indigo-600': activeFaq === 2 }"></i>
                    </button>
                    <div x-show="activeFaq === 2" x-collapse class="px-6 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Ya, 100%! Struktur artikel kami dirancang khusus mengikuti standar Yoast SEO: paragraf meta deskripsi tepat di atas H2, judul utama H2, featured image disematkan di bawah H2, focus keyword di paragraf pembuka, outbound link otoritatif Wikipedia, hingga integrasi Yoast Title dan Meta Description.
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="border border-slate-200 rounded-2xl overflow-hidden transition-colors" :class="{ 'border-indigo-300 bg-indigo-50/20': activeFaq === 3 }">
                    <button type="button" @click="activeFaq = (activeFaq === 3 ? null : 3)" class="w-full px-6 py-5 text-left font-bold text-slate-900 flex justify-between items-center gap-4">
                        <span class="text-sm sm:text-base">Berapa banyak website WordPress yang bisa saya hubungkan?</span>
                        <i data-lucide="chevron-down" class="w-5 h-5 text-slate-400 transition-transform duration-200 shrink-0" :class="{ 'rotate-180 text-indigo-600': activeFaq === 3 }"></i>
                    </button>
                    <div x-show="activeFaq === 3" x-collapse class="px-6 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Setiap akun pengguna dapat mengelola hingga <strong>10 website WordPress aktif</strong> sekaligus. Anda bisa mendistribusikan artikel ke satu situs tertentu maupun publikasi serentak ke seluruh situs.
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="border border-slate-200 rounded-2xl overflow-hidden transition-colors" :class="{ 'border-indigo-300 bg-indigo-50/20': activeFaq === 4 }">
                    <button type="button" @click="activeFaq = (activeFaq === 4 ? null : 4)" class="w-full px-6 py-5 text-left font-bold text-slate-900 flex justify-between items-center gap-4">
                        <span class="text-sm sm:text-base">Apakah saya bisa menjadwalkan artikel atau menyimpannya sebagai Draf?</span>
                        <i data-lucide="chevron-down" class="w-5 h-5 text-slate-400 transition-transform duration-200 shrink-0" :class="{ 'rotate-180 text-indigo-600': activeFaq === 4 }"></i>
                    </button>
                    <div x-show="activeFaq === 4" x-collapse class="px-6 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Tentu saja. BSW GENERATOR mendukung 3 mode publikasi fleksibel: <strong>Publikasi Langsung (Publish Now)</strong>, <strong>Simpan sebagai Draf (Draft)</strong> untuk peninjauan di WP-Admin, serta <strong>Jadwalkan (Schedule)</strong> dengan pemilih tanggal dan waktu otomatis.
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="border border-slate-200 rounded-2xl overflow-hidden transition-colors" :class="{ 'border-indigo-300 bg-indigo-50/20': activeFaq === 5 }">
                    <button type="button" @click="activeFaq = (activeFaq === 5 ? null : 5)" class="w-full px-6 py-5 text-left font-bold text-slate-900 flex justify-between items-center gap-4">
                        <span class="text-sm sm:text-base">Bagaimana jika terjadi kegagalan koneksi atau error di server WordPress?</span>
                        <i data-lucide="chevron-down" class="w-5 h-5 text-slate-400 transition-transform duration-200 shrink-0" :class="{ 'rotate-180 text-indigo-600': activeFaq === 5 }"></i>
                    </button>
                    <div x-show="activeFaq === 5" x-collapse class="px-6 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Sistem dilengkapi dengan fitur <strong>WordPress Connection Radar</strong> dan pelacak respon error REST API secara otomatis. Anda dapat melakukan tes ping koneksi satu-klik dan memeriksa status HTTP response secara transparan.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 9. CALL TO ACTION (CTA BANNER)                                            -->
    <!-- ========================================================================= -->
    <section class="bg-slate-950 py-24 relative overflow-hidden border-t border-slate-800">
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-900/40 via-purple-900/30 to-pink-900/20 pointer-events-none"></div>
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h2 class="text-3xl sm:text-5xl font-black text-white mb-6 leading-tight">
                Siap Mengotomatisasi Workflow WordPress Anda?
            </h2>
            <p class="text-base sm:text-xl text-slate-300 mb-10 max-w-2xl mx-auto leading-relaxed">
                Bergabunglah dengan praktisi SEO lainnya dan rasakan kemudahan memangkas 90% waktu pengelolaan konten WordPress Anda hari ini.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('register') }}" class="w-full sm:w-auto inline-flex justify-center items-center gap-2 px-10 py-5 text-base sm:text-lg font-bold rounded-2xl text-slate-900 bg-white hover:bg-slate-100 shadow-2xl hover:scale-105 transition-all duration-300">
                    <i data-lucide="zap" class="w-5 h-5 text-indigo-600"></i>
                    <span>Buat Akun Gratis Sekarang</span>
                </a>
                <a href="{{ route('login') }}" class="w-full sm:w-auto inline-flex justify-center items-center px-8 py-5 text-base font-semibold text-slate-300 hover:text-white transition">
                    Sudah punya akun? Masuk
                </a>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 10. FOOTER                                                                -->
    <!-- ========================================================================= -->
    <footer class="bg-slate-950 py-14 border-t border-slate-800/80 text-slate-400 text-xs sm:text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
                <!-- Col 1: Brand & Tagline -->
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-14 h-12 flex items-center justify-center">
                            <img src="{{ asset('image/Logo Bsw.png') }}?v={{ filemtime(public_path('image/Logo Bsw.png')) }}" alt="BSW Logo" class="w-full h-full object-contain">
                        </div>
                        <span class="text-xl font-black text-white tracking-tight">BSW GENERATOR</span>
                    </div>
                    <p class="text-slate-400 text-xs sm:text-sm max-w-md leading-relaxed">
                        Platform otomasi konten dan manajemen multi-WordPress berbasis AI cerdas. Menghasilkan artikel berstandar Yoast SEO 100% dan mendistribusikan konten massal secara aman melalui REST API resmi.
                    </p>
                </div>

                <!-- Col 2: Navigasi Cepat -->
                <div>
                    <h4 class="font-bold text-white text-sm mb-4 uppercase tracking-wider">Navigasi</h4>
                    <ul class="space-y-2.5">
                        <li><a href="#beranda" class="hover:text-indigo-400 transition-colors">Beranda</a></li>
                        <li><a href="#fitur" class="hover:text-indigo-400 transition-colors">Fitur Unggulan</a></li>
                        <li><a href="#cara-kerja" class="hover:text-indigo-400 transition-colors">Cara Kerja</a></li>
                        <li><a href="#komparasi" class="hover:text-indigo-400 transition-colors">Komparasi</a></li>
                        <li><a href="#faq" class="hover:text-indigo-400 transition-colors">Tanya Jawab (FAQ)</a></li>
                    </ul>
                </div>

                <!-- Col 3: Legal & Keamanan -->
                <div>
                    <h4 class="font-bold text-white text-sm mb-4 uppercase tracking-wider">Keamanan & Legal</h4>
                    <ul class="space-y-2.5">
                        <li><a href="#keamanan" class="hover:text-indigo-400 transition-colors">Standar Keamanan</a></li>
                        <li><a href="#" class="hover:text-indigo-400 transition-colors">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-indigo-400 transition-colors">Syarat & Ketentuan</a></li>
                        <li><a href="#" class="hover:text-indigo-400 transition-colors">Dukungan REST API</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-800 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} BSW GENERATOR. Seluruh hak cipta dilindungi.</p>
                <p>Dibuat untuk praktisi SEO, blogger, dan pemilik jaringan situs WordPress.</p>
            </div>
        </div>
    </footer>

    <!-- Lucide Icons Script -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
        });
    </script>
</body>
</html>
