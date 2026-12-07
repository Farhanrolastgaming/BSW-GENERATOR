<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl sm:text-2xl text-slate-900 tracking-tight flex items-center gap-2.5">
                    <span>{{ __('Top Trending Berita') }}</span>
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Pantau daftar artikel berita paling banyak dibaca dan viral klien berdasarkan statistik pembaca aktual
                </p>
            </div>

            @if($selectedSite)
                @php
                    $activeSiteKey = $selectedSiteKey ?? $selectedSite->id;
                @endphp
                <!-- Unified Header Action Buttons in One Sleek Row -->
                <div class="flex flex-wrap items-center gap-2">
                    <!-- Sync Otomatis dari WP / Blogger (Primary Action) -->
                    <form method="POST" action="{{ ($isBlogger ?? false) ? route('seo.blogger.sync', $selectedSite) : route('seo.sites.sync', $selectedSite) }}">
                        @csrf
                        <button type="submit" 
                                class="inline-flex items-center px-3.5 py-2 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-bold rounded-xl text-xs sm:text-sm transition shadow-sm hover:shadow-indigo-500/20 active:scale-95"
                                title="Ambil artikel live dan perbarui daftar artikel terbaru">
                            <i data-lucide="refresh-cw" class="w-3.5 h-3.5 mr-1.5"></i> {{ ($isBlogger ?? false) ? 'Sync Blogger' : 'Sync WP' }}
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto space-y-6">
        <!-- Flash Alerts -->
        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center text-emerald-800 text-sm shadow-sm">
                <i data-lucide="check-circle-2" class="w-5 h-5 mr-3 text-emerald-600 shrink-0"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl flex items-center text-rose-800 text-sm shadow-sm">
                <i data-lucide="alert-circle" class="w-5 h-5 mr-3 text-rose-600 shrink-0"></i>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        @endif

        @if(!$selectedSite)
            <!-- Empty State: No Sites Connected -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-12 text-center max-w-xl mx-auto">
                <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="globe-2" class="w-8 h-8"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Belum Ada Website Terhubung</h3>
                <p class="text-sm text-slate-500 mb-6 leading-relaxed">
                    Hubungkan website WordPress Anda terlebih dahulu untuk mengaktifkan pemantauan ranking keyword Google.
                </p>
                <a href="{{ route('wordpress-sites.create') }}" class="inline-flex items-center px-5 py-2.5 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 transition shadow-sm text-sm">
                    <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Tambah Website WordPress
                </a>
            </div>
        @else
            <!-- Sleek Integrated Domain Switcher Bar (Clean, Unified, No Redundancy) -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="w-11 h-11 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center overflow-hidden shrink-0 shadow-xs">
                        <img src="{{ $selectedSite->favicon_url }}" 
                             alt="{{ $selectedSite->name }}" 
                             class="w-6 h-6 object-contain"
                             onerror="this.onerror=null; this.src='https://s.w.org/favicon.ico?2';">
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <!-- Integrated Domain Switcher Dropdown -->
                            <form method="GET" action="{{ route('seo.keywords') }}" class="inline-flex items-center">
                                <div class="relative inline-block">
                                    <select name="site_id" 
                                            onchange="this.form.submit()" 
                                            class="bg-slate-50 hover:bg-slate-100 border border-slate-300 text-slate-900 text-sm font-extrabold rounded-xl py-1 pl-3 pr-8 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 cursor-pointer transition shadow-2xs">
                                        @if($sites->isNotEmpty())
                                            <optgroup label="Website WordPress">
                                                @foreach($sites as $s)
                                                    <option value="{{ $s->id }}" {{ ($activeSiteKey ?? $selectedSite->id) == $s->id ? 'selected' : '' }}>
                                                        {{ $s->name }} ({{ parse_url($s->url, PHP_URL_HOST) ?: $s->url }})
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endif
                                        @if(($bloggerSites ?? collect())->isNotEmpty())
                                            <optgroup label="Google Blogger">
                                                @foreach($bloggerSites as $b)
                                                    <option value="blogger_{{ $b->id }}" {{ ($activeSiteKey ?? '') === 'blogger_' . $b->id ? 'selected' : '' }}>
                                                        [Blogger] {{ $b->name }} ({{ parse_url($b->url, PHP_URL_HOST) ?: $b->url }})
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endif
                                    </select>
                                </div>
                            </form>

                            @if($isBlogger ?? false)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-orange-50 text-orange-700 border border-orange-200 shrink-0">
                                    Google Blogger
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center gap-2.5 mt-1 text-xs text-slate-500 flex-wrap">
                            <a href="{{ $selectedSite->url }}" target="_blank" class="hover:text-indigo-600 flex items-center gap-1 font-mono text-[11px]">
                                {{ parse_url($selectedSite->url, PHP_URL_HOST) ?: $selectedSite->url }} <i data-lucide="external-link" class="w-3 h-3"></i>
                            </a>
                            <span>•</span>
                            <span>Klien: <strong class="text-slate-700">{{ $selectedSite->user->name ?? 'BSW Client' }}</strong></span>
                            <span>•</span>
                            <span class="text-slate-400">
                                Sinkron: <strong class="text-slate-600">{{ $selectedSite->last_synced_at ? $selectedSite->last_synced_at->diffForHumans() : 'Belum pernah sync' }}</strong>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 self-stretch md:self-auto justify-end border-t md:border-t-0 pt-3 md:pt-0 border-slate-100 text-xs text-slate-500">
                    <a href="{{ route('seo.traffic', ['site_id' => $activeSiteKey]) }}" 
                       class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 font-semibold text-xs transition">
                        <i data-lucide="line-chart" class="w-3.5 h-3.5 mr-1 text-slate-500"></i> Lihat Kurva Trafik
                    </a>
                </div>
            </div>

            <!-- Top Trending Berita Controls & Period Tabs -->
            <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 rounded-3xl p-6 sm:p-7 text-white shadow-xl border border-indigo-900/60 relative overflow-hidden">
                <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -left-10 -top-10 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-white/10">
                    <div>
                        <div class="flex items-center gap-2 mb-1.5">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-black bg-amber-500/20 text-amber-300 border border-amber-400/30">
                                <i data-lucide="flame" class="w-3.5 h-3.5 mr-1 text-amber-400"></i> TOP TRENDING BERITA
                            </span>
                            <span class="text-xs text-slate-400">•</span>
                            <span class="text-xs font-semibold text-slate-300">{{ $selectedSite->name }}</span>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-black text-white tracking-tight">
                            Berita Paling Trending & Banyak Dibaca
                        </h3>
                        <p class="text-xs text-slate-300 mt-1 max-w-xl">
                            Urutan artikel dengan jumlah interaksi dan pembaca riil paling tinggi pada website klien.
                        </p>
                    </div>

                    <!-- Period Filter Tabs -->
                    <div class="flex items-center gap-1.5 bg-white/10 backdrop-blur-md p-1.5 rounded-2xl border border-white/15 self-start md:self-auto">
                        <a href="{{ route('seo.keywords', ['site_id' => $activeSiteKey, 'period' => 'month']) }}" 
                           class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 {{ $period === 'month' ? 'bg-amber-400 text-slate-950 shadow-md font-black' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                            <i data-lucide="calendar" class="w-3.5 h-3.5"></i> Bulan Ini
                        </a>
                        <a href="{{ route('seo.keywords', ['site_id' => $activeSiteKey, 'period' => 'week']) }}" 
                           class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 {{ $period === 'week' ? 'bg-amber-400 text-slate-950 shadow-md font-black' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                            <i data-lucide="zap" class="w-3.5 h-3.5"></i> Minggu Ini
                        </a>
                        <a href="{{ route('seo.keywords', ['site_id' => $activeSiteKey, 'period' => 'all']) }}" 
                           class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 {{ $period === 'all' ? 'bg-amber-400 text-slate-950 shadow-md font-black' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                            <i data-lucide="globe" class="w-3.5 h-3.5"></i> Semua Waktu
                        </a>
                    </div>
                </div>

                @if($isFallbackTrending)
                    <div class="relative z-10 mt-3 p-3 rounded-xl bg-amber-500/15 border border-amber-400/30 text-amber-200 text-xs flex items-center gap-2">
                        <i data-lucide="info" class="w-4 h-4 text-amber-400 shrink-0"></i>
                        <span>Menampilkan berita terpopuler sepanjang waktu karena belum ada artikel baru yang dipublikasikan pada periode filter ini.</span>
                    </div>
                @endif

                <!-- Top 3 Trending Podium Cards -->
                @if($trendingPosts->isNotEmpty())
                    <div class="relative z-10 grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 mt-6">
                        <!-- #1 Top Trending -->
                        @if($topPost)
                            <div class="group relative rounded-2xl bg-gradient-to-b from-amber-500/20 via-slate-900/90 to-slate-900 border-2 border-amber-400/70 p-5 shadow-xl hover:border-amber-400 hover:shadow-amber-500/20 transition-all flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-3">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-amber-400 text-slate-950 shadow-md">
                                            🥇 #1 TRENDING TERATAS
                                        </span>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-black bg-amber-500/20 text-amber-300 border border-amber-400/30">
                                            <i data-lucide="eye" class="w-3.5 h-3.5 mr-1"></i>
                                            {{ number_format($topPost->views_count) }} Views
                                        </span>
                                    </div>

                                    <h4 class="font-extrabold text-white text-base leading-snug line-clamp-2 group-hover:text-amber-300 transition-colors">
                                        {{ $topPost->title }}
                                    </h4>

                                    <p class="text-xs text-slate-300 mt-2 line-clamp-2 leading-relaxed">
                                        {{ $topPost->meta_desc ?: 'Berita trending teratas dengan jumlah pembaca terbanyak.' }}
                                    </p>

                                    <div class="flex items-center gap-2 mt-3 text-[11px] text-slate-400 flex-wrap">
                                        <span><i data-lucide="calendar" class="w-3 h-3 inline mr-1 text-slate-500"></i>{{ $topPost->published_at ? $topPost->published_at->translatedFormat('d M Y') : '-' }}</span>
                                    </div>
                                </div>

                                <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between">
                                    <span class="text-[11px] font-bold text-amber-300 flex items-center">
                                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping mr-1.5"></span>
                                        Paling Viral
                                    </span>
                                    @if($topPost->url)
                                        <a href="{{ $topPost->url }}" target="_blank" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold text-xs transition shadow-sm">
                                            Baca Berita <i data-lucide="external-link" class="w-3 h-3 ml-1.5"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- #2 Top Trending -->
                        @if($top2Post)
                            <div class="group relative rounded-2xl bg-gradient-to-b from-slate-700/30 via-slate-900/90 to-slate-900 border border-slate-400/50 p-5 shadow-lg hover:border-slate-300 transition-all flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-3">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-black bg-slate-200 text-slate-900 shadow-sm">
                                            🥈 #2 TRENDING
                                        </span>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-bold bg-white/10 text-slate-200 border border-white/15">
                                            <i data-lucide="eye" class="w-3.5 h-3.5 mr-1"></i>
                                            {{ number_format($top2Post->views_count) }} Views
                                        </span>
                                    </div>

                                    <h4 class="font-bold text-white text-base leading-snug line-clamp-2 group-hover:text-slate-200 transition-colors">
                                        {{ $top2Post->title }}
                                    </h4>

                                    <p class="text-xs text-slate-300 mt-2 line-clamp-2 leading-relaxed">
                                        {{ $top2Post->meta_desc ?: 'Artikel terpopuler posisi ke-2 paling diminati pembaca.' }}
                                    </p>

                                    <div class="flex items-center gap-2 mt-3 text-[11px] text-slate-400 flex-wrap">
                                        <span><i data-lucide="calendar" class="w-3 h-3 inline mr-1 text-slate-500"></i>{{ $top2Post->published_at ? $top2Post->published_at->translatedFormat('d M Y') : '-' }}</span>
                                    </div>
                                </div>

                                <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between">
                                    <span class="text-[11px] font-semibold text-slate-300">
                                        ⚡ Sangat Populer
                                    </span>
                                    @if($top2Post->url)
                                        <a href="{{ $top2Post->url }}" target="_blank" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-white/15 hover:bg-white/25 text-white font-bold text-xs transition border border-white/20">
                                            Baca Berita <i data-lucide="external-link" class="w-3 h-3 ml-1.5"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- #3 Top Trending -->
                        @if($top3Post)
                            <div class="group relative rounded-2xl bg-gradient-to-b from-orange-900/20 via-slate-900/90 to-slate-900 border border-orange-400/40 p-5 shadow-lg hover:border-orange-400 transition-all flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-3">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-black bg-amber-700 text-amber-50 shadow-sm">
                                            🥉 #3 TRENDING
                                        </span>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-bold bg-orange-500/20 text-orange-300 border border-orange-400/30">
                                            <i data-lucide="eye" class="w-3.5 h-3.5 mr-1"></i>
                                            {{ number_format($top3Post->views_count) }} Views
                                        </span>
                                    </div>

                                    <h4 class="font-bold text-white text-base leading-snug line-clamp-2 group-hover:text-orange-200 transition-colors">
                                        {{ $top3Post->title }}
                                    </h4>

                                    <p class="text-xs text-slate-300 mt-2 line-clamp-2 leading-relaxed">
                                        {{ $top3Post->meta_desc ?: 'Artikel trending posisi ke-3 dengan evaluasi interaksi tinggi.' }}
                                    </p>

                                    <div class="flex items-center gap-2 mt-3 text-[11px] text-slate-400 flex-wrap">
                                        <span><i data-lucide="calendar" class="w-3 h-3 inline mr-1 text-slate-500"></i>{{ $top3Post->published_at ? $top3Post->published_at->translatedFormat('d M Y') : '-' }}</span>
                                    </div>
                                </div>

                                <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between">
                                    <span class="text-[11px] font-semibold text-orange-300">
                                        📈 Naik Daun
                                    </span>
                                    @if($top3Post->url)
                                        <a href="{{ $top3Post->url }}" target="_blank" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-white/15 hover:bg-white/25 text-white font-bold text-xs transition border border-white/20">
                                            Baca Berita <i data-lucide="external-link" class="w-3 h-3 ml-1.5"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="relative z-10 mt-6 p-8 rounded-2xl bg-white/5 border border-white/10 text-center">
                        <i data-lucide="sparkles" class="w-8 h-8 mx-auto text-amber-400 mb-2"></i>
                        <p class="font-bold text-white text-sm">Belum Ada Data Berita Tersinkron</p>
                        <p class="text-xs text-slate-300 mt-1 max-w-sm mx-auto">Klik tombol <strong>Sync WP</strong> di bagian kanan atas untuk menarik data artikel live via WordPress REST API.</p>
                    </div>
                @endif
            </div>

            <!-- Tabel Peringkat Lengkap Top Trending Berita -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                    <div>
                        <h4 class="font-bold text-sm sm:text-base text-slate-900 flex items-center gap-2">
                            <i data-lucide="award" class="w-4 h-4 text-amber-500"></i>
                            <span>Peringkat Berita Paling Banyak Dibaca</span>
                        </h4>
                        <p class="text-xs text-slate-500 mt-0.5">Daftar artikel terurut berdasarkan total views pembaca aktual website {{ $selectedSite->name }}</p>
                    </div>
                    <span class="text-xs font-bold text-slate-700 bg-slate-100 px-3 py-1 rounded-full border border-slate-200">
                        {{ $trendingPosts->count() }} Berita Terdaftar
                    </span>
                </div>

                @if($trendingPosts->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs sm:text-sm">
                            <thead class="bg-slate-50 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200">
                                <tr>
                                    <th class="py-3 px-5 text-center w-16">Peringkat</th>
                                    <th class="py-3 px-5">Judul Berita & Target URL</th>
                                    <th class="py-3 px-5">Tanggal Terbit</th>
                                    <th class="py-3 px-5">Views Pembaca</th>
                                    <th class="py-3 px-5">Status Popularitas</th>
                                    <th class="py-3 px-5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($trendingPosts as $index => $post)
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <!-- Rank Badge -->
                                        <td class="py-3.5 px-5 text-center">
                                            @if($index === 0)
                                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-amber-100 text-amber-800 font-black text-xs border border-amber-300 shadow-xs">
                                                    🥇 #1
                                                </span>
                                            @elseif($index === 1)
                                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-slate-200 text-slate-800 font-black text-xs border border-slate-300">
                                                    🥈 #2
                                                </span>
                                            @elseif($index === 2)
                                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-orange-100 text-orange-800 font-black text-xs border border-orange-300">
                                                    🥉 #3
                                                </span>
                                            @else
                                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-slate-100 text-slate-700 font-bold text-xs border border-slate-200">
                                                    #{{ $index + 1 }}
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Title and URL -->
                                        <td class="py-3.5 px-5">
                                            <div class="font-extrabold text-slate-900 hover:text-indigo-600 transition-colors">
                                                {{ $post->title }}
                                            </div>
                                            @if($post->url)
                                                <a href="{{ $post->url }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 font-mono text-[11px] flex items-center gap-1 max-w-md truncate mt-0.5">
                                                    {{ $post->url }} <i data-lucide="external-link" class="w-3 h-3 shrink-0"></i>
                                                </a>
                                            @endif
                                        </td>

                                        <!-- Published Date -->
                                        <td class="py-3.5 px-5 text-slate-600 text-xs whitespace-nowrap">
                                            {{ $post->published_at ? $post->published_at->translatedFormat('d M Y') : '-' }}
                                        </td>

                                        <!-- Views Count -->
                                        <td class="py-3.5 px-5 whitespace-nowrap">
                                            <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-black {{ $index < 3 ? 'bg-amber-100 text-amber-900 border border-amber-300' : 'bg-slate-100 text-slate-900 border border-slate-200' }}">
                                                <i data-lucide="eye" class="w-3.5 h-3.5 mr-1.5 {{ $index < 3 ? 'text-amber-600' : 'text-slate-500' }}"></i>
                                                {{ number_format($post->views_count) }} Views
                                            </span>
                                        </td>

                                        <!-- Popularity Badge -->
                                        <td class="py-3.5 px-5 whitespace-nowrap">
                                            @if($index === 0)
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-black bg-rose-100 text-rose-800 border border-rose-300">
                                                    🔥 Sangat Viral
                                                </span>
                                            @elseif($index < 3)
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                                    ⚡ Top Trending
                                                </span>
                                            @elseif($index < 10)
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-800 border border-blue-200">
                                                    📈 Populer
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                                    🌱 Bertumbuh
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Action -->
                                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                            @if($post->url)
                                                <a href="{{ $post->url }}" target="_blank" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-slate-50 hover:bg-indigo-50 border border-slate-200 hover:border-indigo-300 text-indigo-700 font-bold text-xs transition shadow-2xs">
                                                    Buka Berita <i data-lucide="external-link" class="w-3.5 h-3.5 ml-1"></i>
                                                </a>
                                            @else
                                                <span class="text-slate-400 text-xs italic">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-12 text-center text-slate-400">
                        <i data-lucide="file-x" class="w-10 h-10 mx-auto mb-2 text-slate-300"></i>
                        <p class="text-sm font-semibold text-slate-700">Belum ada artikel yang tersinkronkan</p>
                        <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                            Gunakan tombol "Sync WP" di atas untuk menyinkronkan data artikel dari website Anda.
                        </p>
                    </div>
                @endif
            </div>
        @endif
    </div>
</x-app-layout>
