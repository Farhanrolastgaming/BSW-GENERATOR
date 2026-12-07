<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl sm:text-2xl text-slate-900 tracking-tight">
                    {{ __('Daftar & Integrasi Website') }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Kelola koneksi website WordPress dan Blogspot Blogger Anda dalam satu dashboard terpadu.</p>
            </div>
            
            <!-- Action Buttons: WP & Blogger -->
            <div class="flex items-center gap-2.5 flex-wrap">
                <!-- Tambah WordPress -->
                @if($wpSites->count() < 10)
                    <a href="{{ route('wordpress-sites.create') }}" class="inline-flex items-center justify-center px-3.5 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-500 hover:to-indigo-600 border border-transparent rounded-xl font-semibold text-xs sm:text-sm text-white hover:shadow-md transition-all duration-200 shadow-2xs cursor-pointer">
                        <i data-lucide="plus" class="w-4 h-4 mr-1.5"></i> Tambah WordPress
                    </a>
                @else
                    <button disabled title="Batas kuota 10 website WordPress tercapai" class="inline-flex items-center justify-center px-3.5 py-2.5 bg-slate-200 text-slate-400 rounded-xl font-semibold text-xs sm:text-sm cursor-not-allowed">
                        <i data-lucide="shield-alert" class="w-4 h-4 mr-1.5"></i> Kuota WP Penuh
                    </button>
                @endif

                <!-- Sambungkan Blogger (Google OAuth) -->
                <a href="{{ route('blogger.connect') }}" class="inline-flex items-center justify-center px-3.5 py-2.5 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 border border-transparent rounded-xl font-semibold text-xs sm:text-sm text-white hover:shadow-md hover:shadow-orange-500/20 transition-all duration-200 shadow-2xs cursor-pointer" title="Hubungkan blog dari akun Google Blogger Anda">
                    <img src="{{ asset('image/blogger.png') }}" alt="Blogger" class="w-4 h-4 mr-1.5 object-contain rounded-xs">
                    <span>Sambungkan Blogger</span>
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Session Feedback Alerts -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl flex items-center justify-between shadow-xs">
            <div class="flex items-center">
                <i data-lucide="check-circle" class="w-5 h-5 mr-3 text-emerald-500 shrink-0"></i>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    @endif
    @if(session('warning'))
        <div class="mb-6 p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl flex items-center justify-between shadow-xs">
            <div class="flex items-center">
                <i data-lucide="alert-triangle" class="w-5 h-5 mr-3 text-amber-500 shrink-0"></i>
                <span class="text-sm font-medium">{{ session('warning') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-amber-500 hover:text-amber-700 cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl flex items-center justify-between shadow-xs">
            <div class="flex items-center">
                <i data-lucide="x-circle" class="w-5 h-5 mr-3 text-rose-500 shrink-0"></i>
                <span class="text-sm font-medium">{{ session('error') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    @endif

    @if(!$isBloggerConfigured)
        <!-- Info Banner Kredensial Google .env -->
        <div class="mb-6 p-4 bg-sky-50 border border-sky-200 rounded-2xl flex items-start gap-3.5 shadow-xs">
            <div class="p-2 bg-sky-100 text-sky-600 rounded-xl shrink-0">
                <i data-lucide="sparkles" class="w-5 h-5"></i>
            </div>
            <div class="text-xs text-sky-900 flex-1 leading-relaxed">
                <h4 class="font-bold text-sm text-sky-950 mb-0.5">Integrasi Google Blogger / Blogspot Siap Digunakan</h4>
                <p class="text-sky-800">
                    Sistem sudah siap menerima koneksi Blogger via OAuth 2.0. Untuk mulai menghubungkan blog Anda, masukkan <code class="font-mono bg-sky-100 text-sky-900 px-1 py-0.5 rounded">GOOGLE_BLOGGER_CLIENT_ID</code> dan <code class="font-mono bg-sky-100 text-sky-900 px-1 py-0.5 rounded">GOOGLE_BLOGGER_CLIENT_SECRET</code> dari Google Cloud Console di file <code class="font-mono bg-sky-100 text-sky-900 px-1 py-0.5 rounded">.env</code>.
                </p>
            </div>
        </div>
    @endif

    @if($totalSitesCount > 0)
        <!-- Bento Summary Strip -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
            <!-- Metric 1: Kapasitas Akun -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-xs flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Website & Blog</span>
                    <span class="p-1.5 rounded-lg bg-indigo-50 text-indigo-600">
                        <i data-lucide="server" class="w-4 h-4"></i>
                    </span>
                </div>
                <div class="mt-2.5">
                    <div class="flex items-baseline gap-2">
                        <span class="text-2xl font-black text-slate-900">{{ $totalSitesCount }}</span>
                        <span class="text-xs font-bold text-slate-400">Website Terhubung</span>
                    </div>
                    <div class="flex items-center gap-3 mt-2 text-[11px] text-slate-600 font-semibold">
                        <span class="inline-flex items-center gap-1 text-indigo-600">
                            <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                            {{ $wpSites->count() }} WordPress
                        </span>
                        <span class="inline-flex items-center gap-1 text-orange-600">
                            <span class="w-2 h-2 rounded-full bg-orange-600"></span>
                            {{ $bloggerSites->count() }} Blogger
                        </span>
                    </div>
                </div>
            </div>

            <!-- Metric 2: Total Artikel Terbit -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-xs flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Artikel Terpublikasi</span>
                    <span class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600">
                        <i data-lucide="file-check-2" class="w-4 h-4"></i>
                    </span>
                </div>
                <div class="mt-2.5">
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-2xl font-black text-slate-900">{{ $totalPublishesCount }}</span>
                        <span class="text-xs font-semibold text-slate-500">Postingan</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-2">
                        Otomatis terbit ke platform WP & Blogspot
                    </p>
                </div>
            </div>

            <!-- Metric 3: Filter & Instant Search -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-xs flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pencarian Cepat</span>
                    <span class="p-1.5 rounded-lg bg-slate-50 text-slate-500">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                </div>
                <div class="mt-2.5 relative">
                    <input type="text" 
                           id="siteSearchInput" 
                           placeholder="Cari nama situs, domain, atau akun..." 
                           oninput="handleSiteSearch(this.value)" 
                           class="w-full text-xs py-2 pl-8 pr-3 rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 bg-slate-50/50 text-slate-700 placeholder:text-slate-400">
                    <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2"></i>
                </div>
            </div>
        </div>

        <!-- Platform Filter Tabs -->
        <div class="flex items-center justify-between gap-3 mb-5 flex-wrap">
            <div class="inline-flex items-center gap-1 p-1 bg-slate-100 rounded-xl text-xs font-semibold">
                <button type="button" 
                        onclick="filterPlatform('all', this)" 
                        class="platform-tab-btn active px-3.5 py-1.5 rounded-lg bg-white text-indigo-700 shadow-xs transition cursor-pointer">
                    Semua Platform ({{ $totalSitesCount }})
                </button>
                <button type="button" 
                        onclick="filterPlatform('wordpress', this)" 
                        class="platform-tab-btn px-3.5 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition cursor-pointer">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                        WordPress ({{ $wpSites->count() }})
                    </span>
                </button>
                <button type="button" 
                        onclick="filterPlatform('blogger', this)" 
                        class="platform-tab-btn px-3.5 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition cursor-pointer">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-orange-600"></span>
                        Blogger / Blogspot ({{ $bloggerSites->count() }})
                    </span>
                </button>
            </div>
        </div>

        <!-- Modern Bento Cards Grid (WordPress + Blogger Unified) -->
        <div id="sitesGridContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
            
            {{-- ========================================== --}}
            {{-- 1. WORDPRESS SITES CARDS                   --}}
            {{-- ========================================== --}}
            @foreach($wpSites as $site)
                @php
                    $host = parse_url($site->url, PHP_URL_HOST) ?: preg_replace('#^https?://#', '', rtrim($site->url, '/'));
                    $adminUrl = rtrim($site->url, '/') . '/wp-admin';
                @endphp
                <div class="site-card bg-white rounded-2xl border border-slate-200/90 hover:border-indigo-400 shadow-xs hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between overflow-hidden group"
                     data-platform="wordpress"
                     data-name="{{ strtolower($site->name) }}" 
                     data-url="{{ strtolower($site->url) }}"
                     data-status="{{ $site->status }}">
                    
                    <!-- Card Top Area -->
                    <div class="p-5 sm:p-6">
                        <!-- Favicon, Title, Status & Actions Menu -->
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <!-- Favicon -->
                                <div class="w-11 h-11 rounded-xl bg-indigo-50/70 border border-indigo-100 p-2 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                                    <img src="{{ $site->favicon_url }}" 
                                         alt="{{ $site->name }}" 
                                         class="w-7 h-7 object-contain rounded"
                                         onerror="this.onerror=null; this.src='https://s.w.org/favicon.ico?2';">
                                </div>
                                
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5 mb-0.5">
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase tracking-wider bg-indigo-100 text-indigo-700">
                                            WordPress
                                        </span>
                                    </div>
                                    <h3 class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-indigo-600 transition-colors truncate" title="{{ $site->name }}">
                                        {{ $site->name }}
                                    </h3>
                                    <a href="{{ $site->url }}" target="_blank" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium inline-flex items-center gap-1 hover:underline truncate" title="{{ $site->url }}">
                                        <span class="truncate">{{ $host }}</span>
                                        <i data-lucide="external-link" class="w-3 h-3 shrink-0"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- Status Badge -->
                            <div class="shrink-0">
                                @if($site->status === 'active')
                                    <span class="inline-flex items-center bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-2.5 py-1 rounded-full border border-emerald-200">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5 animate-pulse"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center bg-rose-50 text-rose-700 text-[11px] font-semibold px-2.5 py-1 rounded-full border border-rose-200">
                                        <span class="w-1.5 h-1.5 bg-rose-500 rounded-full mr-1.5"></span>
                                        Invalid
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Bento Info Chips -->
                        <div class="mt-4 pt-3.5 border-t border-slate-100 grid grid-cols-2 gap-2 text-xs">
                            <div class="bg-slate-50 rounded-xl p-2.5 border border-slate-100 flex flex-col justify-center">
                                <span class="text-[10px] uppercase font-semibold text-slate-400">Username WP</span>
                                <span class="font-bold text-slate-800 truncate mt-0.5" title="{{ $site->wp_username }}">
                                    {{ $site->wp_username }}
                                </span>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-2.5 border border-slate-100 flex flex-col justify-center">
                                <span class="text-[10px] uppercase font-semibold text-slate-400">Total Terbit</span>
                                <span class="font-bold text-indigo-600 truncate mt-0.5">
                                    {{ $site->article_publishes_count }} Artikel
                                </span>
                            </div>
                        </div>

                        <!-- Direct Shortcut: WP Admin -->
                        <div class="mt-3">
                            <a href="{{ $adminUrl }}" 
                               target="_blank" 
                               class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 hover:border-slate-300 transition shadow-2xs">
                                <i data-lucide="layout-dashboard" class="w-3.5 h-3.5 text-slate-500"></i>
                                <span>Buka WP Admin</span>
                                <i data-lucide="external-link" class="w-3 h-3 text-slate-400"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card Actions Footer -->
                    <div class="px-5 py-3 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between gap-2">
                        <a href="{{ route('wordpress-sites.analytics', $site) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-indigo-600 hover:text-indigo-800 transition">
                            <i data-lucide="bar-chart-2" class="w-4 h-4"></i>
                            <span>Analisis SEO</span>
                        </a>

                        <div class="flex items-center gap-1">
                            <!-- Pasang Plugin Views -->
                            <form action="{{ route('wordpress-sites.install-views-plugin', $site) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="p-1.5 text-indigo-600 hover:text-indigo-800 hover:bg-indigo-50 rounded-lg transition cursor-pointer" title="Pasang / Aktifkan Plugin Post Views Counter">
                                    <i data-lucide="plug-zap" class="w-4 h-4"></i>
                                </button>
                            </form>

                            <!-- Uji Koneksi -->
                            <form action="{{ route('wordpress-sites.test', $site) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="p-1.5 text-emerald-600 hover:text-emerald-800 hover:bg-emerald-50 rounded-lg transition cursor-pointer" title="Uji Koneksi REST API">
                                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                                </button>
                            </form>
                            
                            <!-- Edit -->
                            <a href="{{ route('wordpress-sites.edit', $site) }}" class="p-1.5 text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition" title="Edit Kredensial">
                                <i data-lucide="settings" class="w-4 h-4"></i>
                            </a>

                            <!-- Delete -->
                            <form action="{{ route('wordpress-sites.destroy', $site) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus website {{ addslashes($site->name) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer" title="Hapus Website">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- ========================================== --}}
            {{-- 2. BLOGGER / BLOGSPOT SITES CARDS          --}}
            {{-- ========================================== --}}
            @foreach($bloggerSites as $bSite)
                @php
                    $bHost = $bSite->clean_host;
                @endphp
                <div class="site-card bg-white rounded-2xl border border-slate-200/90 hover:border-orange-400 shadow-xs hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between overflow-hidden group"
                     data-platform="blogger"
                     data-name="{{ strtolower($bSite->name) }}" 
                     data-url="{{ strtolower($bSite->url) }}"
                     data-status="{{ $bSite->status }}">
                    
                    <!-- Card Top Area -->
                    <div class="p-5 sm:p-6">
                        <!-- Favicon, Title, Status & Actions Menu -->
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <!-- Favicon -->
                                <div class="w-11 h-11 rounded-xl bg-orange-50/70 border border-orange-100 p-2 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                                    <img src="{{ $bSite->favicon_url }}" 
                                         alt="{{ $bSite->name }}" 
                                         class="w-7 h-7 object-contain rounded"
                                         onerror="this.onerror=null; this.src='{{ asset('image/blogger.png') }}';">
                                </div>
                                
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5 mb-0.5">
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase tracking-wider bg-orange-100 text-orange-700">
                                            Blogger
                                        </span>
                                    </div>
                                    <h3 class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-orange-600 transition-colors truncate" title="{{ $bSite->name }}">
                                        {{ $bSite->name }}
                                    </h3>
                                    <a href="{{ $bSite->url }}" target="_blank" class="text-xs text-orange-600 hover:text-orange-800 font-medium inline-flex items-center gap-1 hover:underline truncate" title="{{ $bSite->url }}">
                                        <span class="truncate">{{ $bHost }}</span>
                                        <i data-lucide="external-link" class="w-3 h-3 shrink-0"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- Status Badge -->
                            <div class="shrink-0">
                                @if($bSite->status === 'active')
                                    <span class="inline-flex items-center bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-2.5 py-1 rounded-full border border-emerald-200">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5 animate-pulse"></span>
                                        Terkoneksi
                                    </span>
                                @else
                                    <span class="inline-flex items-center bg-rose-50 text-rose-700 text-[11px] font-semibold px-2.5 py-1 rounded-full border border-rose-200">
                                        <span class="w-1.5 h-1.5 bg-rose-500 rounded-full mr-1.5"></span>
                                        Terputus
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Bento Info Chips -->
                        <div class="mt-4 pt-3.5 border-t border-slate-100 grid grid-cols-2 gap-2 text-xs">
                            <div class="bg-slate-50 rounded-xl p-2.5 border border-slate-100 flex flex-col justify-center">
                                <span class="text-[10px] uppercase font-semibold text-slate-400">Akun Google</span>
                                <span class="font-bold text-slate-800 truncate mt-0.5" title="{{ $bSite->google_account_email }}">
                                    {{ $bSite->google_account_email ?: 'Google OAuth' }}
                                </span>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-2.5 border border-slate-100 flex flex-col justify-center">
                                <span class="text-[10px] uppercase font-semibold text-slate-400">Total Postingan</span>
                                <span class="font-bold text-orange-600 truncate mt-0.5">
                                    {{ $bSite->posts_count }} Post
                                </span>
                            </div>
                        </div>

                        <!-- Direct Shortcut: Buka Blogspot -->
                        <div class="mt-3">
                            <a href="{{ $bSite->url }}" 
                               target="_blank" 
                               class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold bg-orange-50/60 hover:bg-orange-100/70 text-orange-800 border border-orange-200 hover:border-orange-300 transition shadow-2xs">
                                <i data-lucide="globe" class="w-3.5 h-3.5 text-orange-600"></i>
                                <span>Buka Blogspot</span>
                                <i data-lucide="external-link" class="w-3 h-3 text-orange-500"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card Actions Footer -->
                    <div class="px-5 py-3 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between gap-2">
                        <span class="text-[11px] font-semibold text-slate-500 flex items-center gap-1">
                            <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i>
                            <span>{{ $bSite->created_at ? $bSite->created_at->format('d M Y') : 'Google API v3' }}</span>
                        </span>

                        <div class="flex items-center gap-1">
                            <!-- Sinkronisasi Data Blog -->
                            <form action="{{ route('blogger.sync', $bSite) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="p-1.5 text-emerald-600 hover:text-emerald-800 hover:bg-emerald-50 rounded-lg transition cursor-pointer" title="Sinkronisasi Info Blog dari Google">
                                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                                </button>
                            </form>

                            <!-- Putuskan Koneksi -->
                            <form action="{{ route('blogger.destroy', $bSite) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin memutuskan blog Blogger {{ addslashes($bSite->name) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer" title="Putuskan Koneksi Blogger">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- No search results state -->
        <div id="noSearchMatch" class="hidden bg-white rounded-2xl border border-slate-200 p-8 text-center max-w-md mx-auto my-6 shadow-xs">
            <i data-lucide="search-x" class="w-8 h-8 text-slate-400 mx-auto mb-2"></i>
            <h4 class="text-sm font-bold text-slate-800">Website tidak ditemukan</h4>
            <p class="text-xs text-slate-500 mt-1">Tidak ada website yang sesuai dengan filter atau kata kunci pencarian Anda.</p>
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-2xl border border-slate-200 p-8 sm:p-12 text-center max-w-lg mx-auto shadow-xs">
            <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-indigo-100">
                <i data-lucide="globe" class="w-8 h-8"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-1">Belum Ada Website atau Blog</h3>
            <p class="text-sm text-slate-500 mb-6">Hubungkan website WordPress atau blog Blogger pertama Anda untuk memulai publikasi konten secara otomatis.</p>
            
            <div class="flex items-center justify-center gap-3 flex-wrap">
                <a href="{{ route('wordpress-sites.create') }}" class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white rounded-xl text-xs sm:text-sm font-semibold hover:shadow-md transition shadow-2xs">
                    <i data-lucide="plus" class="w-4 h-4 mr-1.5"></i> Hubungkan WordPress
                </a>
                <a href="{{ route('blogger.connect') }}" class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-amber-500 to-orange-600 text-white rounded-xl text-xs sm:text-sm font-semibold hover:shadow-md transition shadow-2xs">
                    <i data-lucide="plus" class="w-4 h-4 mr-1.5"></i> Sambungkan Blogger
                </a>
            </div>
        </div>
    @endif

    <script>
        let currentPlatform = 'all';

        function filterPlatform(platform, btnElement) {
            currentPlatform = platform;
            
            // Update Tab styles
            document.querySelectorAll('.platform-tab-btn').forEach(btn => {
                btn.classList.remove('active', 'bg-white', 'text-indigo-700', 'shadow-xs');
                btn.classList.add('text-slate-600');
            });
            btnElement.classList.add('active', 'bg-white', 'text-indigo-700', 'shadow-xs');
            btnElement.classList.remove('text-slate-600');

            applyFilters();
        }

        function handleSiteSearch() {
            applyFilters();
        }

        function applyFilters() {
            const query = (document.getElementById('siteSearchInput')?.value || '').toLowerCase().trim();
            const cards = document.querySelectorAll('.site-card');
            let matchCount = 0;

            cards.forEach(card => {
                const p = card.getAttribute('data-platform') || '';
                const name = card.getAttribute('data-name') || '';
                const url = card.getAttribute('data-url') || '';

                const matchesPlatform = (currentPlatform === 'all') || (p === currentPlatform);
                const matchesSearch = (!query) || name.includes(query) || url.includes(query);

                if (matchesPlatform && matchesSearch) {
                    card.classList.remove('hidden');
                    matchCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            const noMatch = document.getElementById('noSearchMatch');
            if (noMatch) {
                if (matchCount === 0 && (query || currentPlatform !== 'all')) {
                    noMatch.classList.remove('hidden');
                } else {
                    noMatch.classList.add('hidden');
                }
            }
        }
    </script>
</x-app-layout>
