<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl sm:text-2xl text-slate-900 tracking-tight">
                    {{ __('Performa Tayangan Website') }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Pantau akumulasi tayangan halaman (views) dan dinamika lalu lintas pembaca konten SEO secara berkala
                </p>
            </div>

            @if($selectedSite)
                @php
                    $activeSiteKey = $selectedSiteKey ?? $selectedSite->id;
                @endphp
                <!-- Unified Header Action Buttons in One Sleek Row -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <!-- Sync Otomatis dari WP / Blogger (Primary Action) -->
                    <form method="POST" action="{{ ($isBlogger ?? false) ? route('seo.blogger.sync', $selectedSite) : route('seo.sites.sync', $selectedSite) }}">
                        @csrf
                        <button type="submit" 
                                class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-bold rounded-xl text-xs sm:text-sm transition shadow-sm hover:shadow-indigo-500/20 active:scale-95"
                                title="Sinkronkan artikel terbaru dan perbarui tautan kata kunci target">
                            <i data-lucide="refresh-cw" class="w-4 h-4 mr-2"></i> {{ ($isBlogger ?? false) ? 'Sinkronisasi Blogger' : 'Sinkronisasi Artikel' }}
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </x-slot>

    <!-- Include Chart.js (Local UMD Bundle with Fallback) -->
    <script src="{{ asset('js/chart.umd.js') }}"></script>
    <script>
        if (typeof window.Chart === 'undefined') {
            document.write('<script src="https://cdn.jsdelivr.net/npm/chart.js"><\/script>');
        }
    </script>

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
                <h3 class="text-lg font-bold text-slate-900 mb-2">Belum Ada Website WordPress Terhubung</h3>
                <p class="text-sm text-slate-500 mb-6 leading-relaxed">
                    Untuk mulai memantau analitik tayangan halaman dan peringkat kata kunci, silakan hubungkan website WordPress klien terlebih dahulu.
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
                            <form method="GET" action="{{ route('seo.traffic') }}" class="inline-flex items-center">
                                <input type="hidden" name="range" value="{{ $range }}">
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

                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">
                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5 animate-pulse"></span>
                                Terhubung
                            </span>
                        </div>

                        <div class="flex items-center gap-2.5 mt-1 text-xs text-slate-500 flex-wrap">
                            <a href="{{ $selectedSite->url }}" target="_blank" class="hover:text-indigo-600 flex items-center gap-1 font-mono text-[11px]">
                                {{ parse_url($selectedSite->url, PHP_URL_HOST) ?: $selectedSite->url }} <i data-lucide="external-link" class="w-3 h-3"></i>
                            </a>
                            <span>•</span>
                            <span>Klien: <strong class="text-slate-700">{{ $selectedSite->user->name ?? 'BSW Client' }}</strong></span>
                            <span>•</span>
                            <span class="text-slate-400">
                                Sinkronisasi Terakhir: <strong class="text-slate-600">{{ $selectedSite->last_synced_at ? $selectedSite->last_synced_at->diffForHumans() : 'Belum pernah' }}</strong>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 self-stretch md:self-auto justify-end border-t md:border-t-0 pt-3 md:pt-0 border-slate-100 text-xs text-slate-500">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 font-medium">
                        <i data-lucide="database" class="w-3.5 h-3.5 text-indigo-500"></i>
                        <span>Artikel Terindeks: <strong class="text-slate-800">{{ $totalPublishedPosts }}</strong> Post</span>
                    </span>
                </div>
            </div>

            <!-- KPI Metric Cards Grid (Formal, Views-Centered) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                <!-- Card 1: Tayangan Periode Terpilih -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span id="kpiRangeTitle" class="text-xs font-bold text-slate-400 uppercase tracking-wider">
                            @if($range === 'today') Tayangan Hari Ini
                            @elseif($range === 'yesterday') Tayangan Kemarin
                            @elseif($range === '7days') Tayangan (7 Hari)
                            @elseif($range === '30days') Tayangan (30 Hari)
                            @elseif($range === 'this_month') Tayangan Bulan Ini
                            @else Tayangan Bulan Terkini
                            @endif
                        </span>
                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </div>
                    </div>
                    <div class="mt-3 flex items-baseline gap-2">
                        <span id="kpiPeriodVisitors" class="text-2xl font-extrabold text-slate-900">
                            {{ number_format($periodVisitors) }}
                        </span>
                        <span class="text-xs text-slate-400 font-medium">views</span>
                    </div>
                    <div class="mt-2 text-xs text-slate-500 flex items-center justify-between">
                        <span id="kpiPeriodPageviews">{{ number_format($periodPageviews) }} pageviews</span>
                    </div>
                </div>

                <!-- Card 2: Pertumbuhan Periode -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pertumbuhan</span>
                        <div class="w-8 h-8 rounded-lg {{ ($periodGrowth !== null && $periodGrowth >= 0) ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-600' }} flex items-center justify-center">
                            <i data-lucide="{{ ($periodGrowth !== null && $periodGrowth >= 0) ? 'trending-up' : 'activity' }}" class="w-4 h-4"></i>
                        </div>
                    </div>
                    <div class="mt-3 flex items-baseline gap-2">
                        @if($periodGrowth !== null)
                            <span id="kpiGrowthValue" class="text-2xl font-extrabold {{ $periodGrowth >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $periodGrowth >= 0 ? '+' : '' }}{{ $periodGrowth }}%
                            </span>
                            <span id="kpiGrowthLabel" class="text-xs text-slate-400 font-medium">{{ $growthLabel }}</span>
                        @else
                            <span id="kpiGrowthValue" class="text-lg font-bold text-slate-700">
                                Periode Awal
                            </span>
                            <span id="kpiGrowthLabel" class="text-xs text-slate-400 font-medium hidden"></span>
                        @endif
                    </div>
                    <div id="kpiGrowthSub" class="mt-2 text-xs text-slate-500">
                        @if($prevPeriodVisitors > 0)
                            Periode sebelumnya: {{ number_format($prevPeriodVisitors) }} views
                        @else
                            Tahap awal operasional
                        @endif
                    </div>
                </div>

                <!-- Card 3: Rekor Tayangan Tertinggi -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Puncak Tayangan</span>
                        <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                            <i data-lucide="award" class="w-4 h-4"></i>
                        </div>
                    </div>
                    <div class="mt-3 flex items-baseline gap-2">
                        <span class="text-2xl font-extrabold text-slate-900">
                            {{ number_format($peakVisitors) }}
                        </span>
                        <span class="text-xs text-slate-400 font-medium">views</span>
                    </div>
                    <div class="mt-2 text-xs text-slate-500">
                        Tertinggi sepanjang catatan
                    </div>
                </div>

                <!-- Card 4: Total Artikel WordPress -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Artikel Terbit (WP)</span>
                        <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                            <i data-lucide="file-check" class="w-4 h-4"></i>
                        </div>
                    </div>
                    <div class="mt-3 flex items-baseline gap-2">
                        <span class="text-2xl font-extrabold text-slate-900">
                            {{ number_format($totalPublishedPosts) }}
                        </span>
                        <span class="text-xs text-slate-400 font-medium">artikel</span>
                    </div>
                    <div class="mt-2 text-xs text-slate-500 flex items-center justify-between">
                        <span>Tayangan Artikel: <strong class="text-indigo-600">{{ number_format($totalArticleViews ?? 0) }}</strong> views</span>
                        <span class="text-[11px] font-mono px-1.5 py-0.5 rounded bg-purple-50 text-purple-700">Tersinkron</span>
                    </div>
                </div>
            </div>

            <!-- Chart.js Trend Visualizer Card with Interactive Date Filter Buttons -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <div class="flex items-center gap-2">
                            <h4 class="font-bold text-base sm:text-lg text-slate-900 flex items-center gap-2">
                                <i data-lucide="line-chart" class="w-5 h-5 text-indigo-600"></i>
                                Kurva Tren Tayangan Halaman (Views)
                            </h4>
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                Terverifikasi
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            Grafik berkala volume tayangan artikel berdasarkan rentang waktu evaluasi
                        </p>
                    </div>

                    <!-- Interactive Date Range Filter Pills (Instant AJAX with Fallback) -->
                    <div class="flex items-center bg-slate-100 p-1 rounded-xl text-xs font-semibold gap-1 self-stretch sm:self-auto overflow-x-auto" id="rangePillsContainer">
                        @php
                            $rangesList = [
                                'today' => 'Hari Ini',
                                'yesterday' => 'Kemarin',
                                '7days' => '7 Hari',
                                'this_month' => 'Bulan Ini',
                                'monthly' => 'Bulanan',
                            ];
                        @endphp
                        @foreach($rangesList as $rKey => $rLabel)
                            <a href="{{ route('seo.traffic', ['site_id' => $activeSiteKey, 'range' => $rKey]) }}"
                               data-range="{{ $rKey }}"
                               onclick="switchDateRange(event, this, '{{ route('seo.traffic', ['site_id' => $activeSiteKey]) }}', '{{ $rKey }}')"
                               class="range-pill px-3 py-1.5 rounded-lg transition whitespace-nowrap cursor-pointer {{ $range === $rKey ? 'active-pill bg-white text-indigo-600 shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900' }}">
                                {{ $rLabel }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Canvas Visualizer -->
                <div class="w-full h-72 sm:h-80 relative">
                    <canvas id="trafficTrendChart"></canvas>
                </div>

                @if($periodVisitors === 0)
                    <div class="mt-4 p-3.5 bg-slate-50 border border-slate-200 rounded-xl flex items-start gap-3 text-xs text-slate-700">
                        <i data-lucide="info" class="w-4 h-4 text-slate-500 shrink-0 mt-0.5"></i>
                        <div>
                            <strong>Informasi Aktivitas:</strong> 
                            Belum ada catatan tayangan pada rentang waktu ini. Silakan tekan tombol <strong>"Sinkronisasi Artikel"</strong> di atas untuk memperbarui data dari WordPress.
                        </div>
                    </div>
                @endif
            </div>

            <!-- Synced WordPress Articles & Individual Views Breakdown Table -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <h4 class="font-bold text-sm sm:text-base text-slate-900">
                                {{ ($isBlogger ?? false) ? 'Tayangan Riil Tiap Artikel Blogger' : 'Tayangan Riil Tiap Artikel WordPress' }}
                            </h4>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">
                            {{ ($isBlogger ?? false) ? 'Daftar artikel hasil sinkronisasi Blogger API beserta catatan tayangan dari BSW Tracker' : 'Daftar artikel hasil sinkronisasi API beserta catatan tayangan asli dari WordPress' }}
                        </p>
                    </div>

                    <div>
                        @if(!($isBlogger ?? false))
                            <!-- Quick View Sync (Fast: ~1-2s for latest articles) -->
                            <form method="POST" action="{{ route('seo.traffic.sync_views') }}" class="inline-flex">
                                @csrf
                                <input type="hidden" name="site_id" value="{{ $selectedSite->id }}">
                                <input type="hidden" name="mode" value="quick">
                                <button type="submit" 
                                        class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 text-xs font-semibold transition shadow-xs"
                                        title="Tarik tayangan artikel terbaru secara cepat (~1-2 detik)">
                                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5 mr-1.5 text-indigo-600"></i> Tarik Tayangan Terbaru
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                @if($isBlogger ?? false)
                    @php
                        $bloggerTrackerSnippet = '<script defer="defer" src="' . route('seo.tracker.script') . '" data-site="blogger_' . $selectedSite->id . '"></script>';
                    @endphp
                    <div class="mx-5 mt-4 p-4 rounded-xl bg-orange-50/70 border border-orange-200/80 text-xs">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-2">
                            <div class="flex items-center gap-2 font-bold text-orange-900">
                                <i data-lucide="code-2" class="w-4 h-4 text-orange-600 shrink-0"></i>
                                <span>Pasang Script Pelacak Otomatis di Blogger (Agar Views Bertambah Otomatis)</span>
                            </div>
                            <button type="button"
                                    onclick="navigator.clipboard.writeText(document.getElementById('bloggerTrackerCode').textContent).then(() => { this.textContent = '✓ Tersalin'; setTimeout(() => { this.textContent = 'Salin Script'; }, 2000); })"
                                    class="self-start sm:self-auto px-2.5 py-1 rounded-lg bg-orange-600 hover:bg-orange-700 text-white font-semibold text-[11px] transition cursor-pointer">
                                Salin Script
                            </button>
                        </div>
                        <p class="text-orange-800/90 mb-2 leading-relaxed">
                            Google Blogger API tidak menyediakan jumlah views secara publik. Tempelkan 1 baris script di bawah ini di <strong>Blogger → Tema → Edit HTML</strong> (tepat sebelum <code class="bg-white/80 px-1 rounded">&lt;/body&gt;</code>) agar setiap pengunjung artikel Blogspot otomatis tercatat ke <strong>Performa Trafik</strong> dan <strong>Top Trending Berita</strong>:
                        </p>
                        <pre id="bloggerTrackerCode" class="p-2.5 rounded-lg bg-slate-900 text-emerald-300 font-mono text-[11px] overflow-x-auto select-all">{{ $bloggerTrackerSnippet }}</pre>
                    </div>
                @else
                    @php
                        $wpTrackerSnippet = '<script defer="defer" src="' . route('seo.tracker.script') . '" data-site="' . $selectedSite->id . '"></script>';
                    @endphp
                    <div class="mx-5 mt-4 p-4 rounded-xl bg-indigo-50/70 border border-indigo-200/80 text-xs">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-2">
                            <div class="flex items-center gap-2 font-bold text-indigo-900">
                                <i data-lucide="package" class="w-4 h-4 text-indigo-600 shrink-0"></i>
                                <span>Plugin Tracker Harian WordPress (Otomatis Catat Views Harian)</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('seo.sites.tracker_plugin', $selectedSite) }}"
                                   class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-[11px] inline-flex items-center gap-1.5 transition shadow-2xs">
                                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                    <span>Download Plugin (.zip)</span>
                                </a>
                                <button type="button"
                                        onclick="navigator.clipboard.writeText(document.getElementById('wpTrackerCode').textContent).then(() => { this.textContent = '✓ Tersalin'; setTimeout(() => { this.textContent = 'Salin Script'; }, 2000); })"
                                        class="px-2.5 py-1.5 rounded-lg bg-white hover:bg-slate-50 text-indigo-700 border border-indigo-200 font-semibold text-[11px] transition cursor-pointer">
                                    Salin Script
                                </button>
                            </div>
                        </div>
                        <p class="text-indigo-800/90 mb-2 leading-relaxed">
                            Unduh file plugin <strong>BSW Daily Traffic Tracker (.zip)</strong> lalu unggah di <strong>WP Admin → Plugins → Add New → Upload Plugin → Activate</strong>, atau tempelkan script di bawah ini sebelum <code class="bg-white/80 px-1 rounded">&lt;/body&gt;</code>:
                        </p>
                        <pre id="wpTrackerCode" class="p-2.5 rounded-lg bg-slate-900 text-emerald-300 font-mono text-[11px] overflow-x-auto select-all">{{ $wpTrackerSnippet }}</pre>
                    </div>
                @endif

                @if(!empty($syncedPosts) && $syncedPosts->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs sm:text-sm">
                            <thead class="bg-slate-50 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200">
                                <tr>
                                    <th class="py-3 px-5">Judul Artikel</th>
                                    <th class="py-3 px-5">Tanggal Publikasi</th>
                                    <th class="py-3 px-5">Jumlah Tayangan<!--  --></th>
                                    <th class="py-3 px-5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($syncedPosts as $post)
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="py-3.5 px-5 font-semibold text-slate-900 max-w-md">
                                            <div class="flex items-center gap-2">
                                                <i data-lucide="file-text" class="w-4 h-4 text-slate-400 shrink-0"></i>
                                                <span class="truncate" title="{{ $post->title }}">{{ $post->title }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-5 text-slate-500 whitespace-nowrap">
                                            {{ $post->published_at ? $post->published_at->translatedFormat('d M Y') : '-' }}
                                        </td>
                                        <td class="py-3.5 px-5 whitespace-nowrap">
                                            @if($post->views_count > 0)
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                    <i data-lucide="eye" class="w-3.5 h-3.5 mr-1 text-indigo-500"></i>
                                                    {{ number_format($post->views_count) }} views
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-xs text-slate-400 font-mono bg-slate-50">
                                                    0 views
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                            @if($post->url)
                                                <a href="{{ route('seo.tracker.visit_link', ['site_id' => $activeSiteKey ?? $selectedSite->id, 'url' => $post->url]) }}" 
                                                   target="_blank" 
                                                   class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 transition shadow-2xs hover:text-indigo-600"
                                                   title="Buka artikel live (sekaligus merekam +1 tayangan)">
                                                    <span>Buka Live</span>
                                                    <i data-lucide="external-link" class="w-3 h-3 ml-1 text-slate-400"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-8 text-center text-slate-400 text-xs">
                        Belum ada artikel tersinkronisasi. Klik tombol "Sinkronisasi Artikel" di atas untuk memuat data pos dari WordPress.
                    </div>
                @endif
            </div>
        @endif
    </div>

    @push('scripts')
    <script>
        function switchDateRange(event, el, baseUrl, rangeKey) {
            if (event && event.preventDefault) {
                event.preventDefault();
            }

            // Immediately switch visual active button
            document.querySelectorAll('#rangePillsContainer .range-pill').forEach(pill => {
                pill.classList.remove('active-pill', 'bg-white', 'text-indigo-600', 'shadow-xs', 'font-bold');
                pill.classList.add('text-slate-600', 'hover:text-slate-900');
            });
            el.classList.add('active-pill', 'bg-white', 'text-indigo-600', 'shadow-xs', 'font-bold');
            el.classList.remove('text-slate-600', 'hover:text-slate-900');

            const targetUrl = baseUrl + (baseUrl.includes('?') ? '&' : '?') + 'range=' + rangeKey;

            // Push state smoothly to address bar
            if (window.history && window.history.pushState) {
                window.history.pushState({ range: rangeKey }, '', targetUrl);
            }

            // Fetch data via JSON (instant)
            fetch(targetUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.status !== 'success') {
                    window.location.href = targetUrl;
                    return;
                }

                // 1. Update Card 1 Title & Numbers
                const elTitle = document.getElementById('kpiRangeTitle');
                if (elTitle) elTitle.textContent = data.rangeTitle;

                const elVisitors = document.getElementById('kpiPeriodVisitors');
                if (elVisitors) elVisitors.textContent = data.periodVisitorsFormatted;

                const elPageviews = document.getElementById('kpiPeriodPageviews');
                if (elPageviews) elPageviews.textContent = data.periodPageviewsFormatted + ' pageviews';

                // 2. Update Card 2 Growth
                const elGrowthVal = document.getElementById('kpiGrowthValue');
                const elGrowthLabel = document.getElementById('kpiGrowthLabel');
                const elGrowthSub = document.getElementById('kpiGrowthSub');

                if (elGrowthVal) {
                    if (data.periodGrowth !== null) {
                        const isPos = data.periodGrowth >= 0;
                        elGrowthVal.className = 'text-2xl font-extrabold ' + (isPos ? 'text-emerald-600' : 'text-rose-600');
                        elGrowthVal.textContent = (isPos ? '+' : '') + data.periodGrowth + '%';
                        if (elGrowthLabel) {
                            elGrowthLabel.className = 'text-xs text-slate-400 font-medium';
                            elGrowthLabel.textContent = data.growthLabel;
                        }
                    } else {
                        elGrowthVal.className = 'text-lg font-bold text-slate-700';
                        elGrowthVal.textContent = 'Periode Awal';
                        if (elGrowthLabel) elGrowthLabel.className = 'text-xs text-slate-400 font-medium hidden';
                    }
                }
                if (elGrowthSub) {
                    if (data.prevPeriodVisitors > 0) {
                        elGrowthSub.textContent = 'Periode sebelumnya: ' + data.prevPeriodVisitorsFormatted + ' views';
                    } else {
                        elGrowthSub.textContent = 'Tahap awal operasional';
                    }
                }

                // 3. Update Chart.js smoothly
                if (window.trafficChartInstance && data.chartData) {
                    const chart = window.trafficChartInstance;
                    const labels = data.chartData.labels;
                    const visitors = data.chartData.visitors;
                    const isSingle = labels.length === 1;

                    chart.config.type = isSingle ? 'bar' : 'line';
                    chart.data.labels = labels;
                    chart.data.datasets[0].data = visitors;
                    chart.data.datasets[0].borderWidth = isSingle ? 1.5 : 3;
                    chart.data.datasets[0].borderRadius = isSingle ? 8 : 0;
                    chart.data.datasets[0].pointRadius = isSingle ? 0 : (labels.length > 20 ? 3 : 5);

                    const canvas = document.getElementById('trafficTrendChart');
                    if (canvas) {
                        const ctx = canvas.getContext('2d');
                        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
                        gradient.addColorStop(0, 'rgba(99, 102, 241, 0.40)');
                        gradient.addColorStop(1, 'rgba(99, 102, 241, 0.00)');
                        chart.data.datasets[0].backgroundColor = isSingle ? 'rgba(99, 102, 241, 0.85)' : gradient;
                    }

                    const maxVal = visitors.length > 0 ? Math.max(...visitors) : 0;
                    chart.options.scales.y.suggestedMax = maxVal > 0 ? Math.ceil(maxVal * 1.15) : 10;
                    chart.options.scales.x.offset = isSingle;
                    chart.update();
                }
            })
            .catch(err => {
                console.error('AJAX range switch error, fallback to page reload:', err);
                window.location.href = targetUrl;
            });
        }

        function renderTrafficChart() {
            const canvas = document.getElementById('trafficTrendChart');
            if (!canvas) return;

            // Wait until window.Chart is loaded
            if (typeof window.Chart === 'undefined') {
                setTimeout(renderTrafficChart, 60);
                return;
            }

            // Cleanly destroy any existing chart on this canvas to prevent "Canvas is already in use" errors
            if (window.trafficChartInstance) {
                window.trafficChartInstance.destroy();
                window.trafficChartInstance = null;
            }

            const labels = {!! json_encode($chartData['labels'] ?? []) !!};
            const visitors = {!! json_encode($chartData['visitors'] ?? []) !!};

            const maxVal = visitors.length > 0 ? Math.max(...visitors) : 0;
            const suggestedYMax = maxVal > 0 ? Math.ceil(maxVal * 1.15) : 10;
            const isSinglePoint = labels.length === 1;

            const ctx = canvas.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 300);
            gradient.addColorStop(0, 'rgba(99, 102, 241, 0.40)');
            gradient.addColorStop(1, 'rgba(99, 102, 241, 0.00)');

            window.trafficChartInstance = new window.Chart(canvas, {
                type: isSinglePoint ? 'bar' : 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Tayangan (Views)',
                        data: visitors,
                        borderColor: '#6366f1',
                        backgroundColor: isSinglePoint ? 'rgba(99, 102, 241, 0.85)' : gradient,
                        borderWidth: isSinglePoint ? 1.5 : 3,
                        borderRadius: isSinglePoint ? 8 : 0,
                        maxBarThickness: 56,
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#4f46e5',
                        pointBorderWidth: 2.5,
                        pointRadius: isSinglePoint ? 0 : (labels.length > 20 ? 3 : 5),
                        pointHoverRadius: 7,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            titleColor: '#ffffff',
                            bodyColor: '#e2e8f0',
                            padding: 12,
                            cornerRadius: 10,
                            titleFont: { size: 12, weight: 'bold' },
                            bodyFont: { size: 13 },
                            callbacks: {
                                label: function(context) {
                                    const val = context.parsed.y !== undefined ? context.parsed.y : context.raw;
                                    return ' ' + Number(val).toLocaleString('id-ID') + ' tayangan (views)';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            suggestedMax: suggestedYMax,
                            grid: { color: 'rgba(226, 232, 240, 0.6)' },
                            ticks: {
                                font: { size: 11 },
                                color: '#64748b',
                                precision: 0,
                                callback: function(value) {
                                    return value >= 1000 ? (value / 1000) + 'k' : value;
                                }
                            }
                        },
                        x: {
                            offset: isSinglePoint,
                            grid: { display: false },
                            ticks: { font: { size: 11 }, color: '#64748b' }
                        }
                    }
                }
            });
        }

        // Execute immediately if DOM is ready, or wait for DOMContentLoaded
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', renderTrafficChart);
        } else {
            renderTrafficChart();
        }
    </script>
    @endpush
</x-app-layout>
