<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center">
                <a href="{{ route('wordpress-sites.analytics.index') }}" class="text-slate-500 hover:text-indigo-600 mr-3 p-1.5 rounded-lg hover:bg-slate-100 transition" title="Kembali ke Daftar Website">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                </a>
                <div class="flex items-center gap-3">
                    @if($isBlogger ?? false)
                        <div class="w-11 h-11 rounded-xl bg-orange-50 border border-orange-200 p-2 flex items-center justify-center shrink-0 shadow-sm">
                            <img src="{{ asset('image/blogger.png') }}" alt="Blogger" class="w-7 h-7 object-contain rounded">
                        </div>
                    @else
                        <div class="w-11 h-11 rounded-xl bg-white border border-slate-200 p-2 flex items-center justify-center shrink-0 shadow-sm">
                            <img src="{{ $wordpressSite->favicon_url }}" 
                                 alt="{{ $wordpressSite->name }}" 
                                 class="w-7 h-7 object-contain rounded"
                                 onerror="this.onerror=null; this.src='https://s.w.org/favicon.ico?2';">
                        </div>
                    @endif
                    <div>
                        <div class="flex items-center space-x-2">
                            <h2 class="font-extrabold text-2xl text-slate-900 leading-tight">
                                {{ $wordpressSite->name }}
                            </h2>
                            @if($isBlogger ?? false)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-orange-50 text-orange-800 border border-orange-300">
                                    Google Blogger
                                </span>
                            @endif
                        </div>
                        <a href="{{ $wordpressSite->url }}" target="_blank" class="text-xs text-indigo-700 hover:text-indigo-900 font-semibold hover:underline flex items-center mt-1">
                            {{ $wordpressSite->url }}
                            <i data-lucide="external-link" class="w-3.5 h-3.5 ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ ($isBlogger ?? false) ? route('blogger.analytics', ['blogger_site' => $wordpressSite, 'refresh' => 1]) : route('wordpress-sites.analytics', ['wordpress_site' => $wordpressSite, 'refresh' => 1]) }}" class="inline-flex items-center px-3.5 py-2 bg-white border border-slate-300 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50 shadow-sm transition">
                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5 mr-1.5 text-slate-600"></i> {{ ($isBlogger ?? false) ? 'Refresh Data Blogger' : 'Refresh Data WP' }}
                </a>
                <a href="{{ route('articles.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 rounded-xl text-xs font-bold text-white shadow-sm transition">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 mr-1.5"></i> Generate Artikel Baru
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Include Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @if($errorMessage)
        <div class="mb-6 p-4 bg-amber-50 border border-amber-300 text-amber-900 rounded-xl flex items-center shadow-sm">
            <i data-lucide="alert-triangle" class="w-5 h-5 mr-3 text-amber-600 shrink-0"></i>
            <div>
                <strong class="font-bold">Perhatian:</strong> {{ $errorMessage }}
            </div>
        </div>
    @endif

    <div class="max-w-7xl mx-auto space-y-8">
        <!-- Section Title & Hint -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h3 class="text-xl font-extrabold text-slate-900 flex items-center">
                    <i data-lucide="list" class="w-5 h-5 mr-2 text-indigo-600"></i>
                    Daftar Artikel Terpublikasi & Analisis Performa
                </h3>
            </div>
            <span class="text-xs text-slate-700 font-bold bg-slate-200 px-3 py-1 rounded-full self-start sm:self-auto">
                Menampilkan {{ count($posts) }} Artikel
            </span>
        </div>

        @if(count($posts) > 0)
            <!-- List of Published Posts Cards -->
            <div class="space-y-6">
                @foreach($posts as $index => $post)
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden hover:border-indigo-400 hover:shadow-md transition-all">
                        <!-- Top Header: Title, URL, Categories, Date -->
                        <div class="p-5 sm:p-6 border-b border-slate-100 bg-slate-50/50">
                            <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                                <div class="flex-1 min-w-0">
                                    <!-- Categories Badges -->
                                    <div class="flex flex-wrap items-center gap-2 mb-2">
                                        @foreach($post['categories'] as $cat)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-800 border border-indigo-200">
                                                <i data-lucide="folder" class="w-3 h-3 mr-1"></i> {{ $cat }}
                                            </span>
                                        @endforeach
                                        <span class="text-xs text-slate-400">•</span>
                                        <span class="text-xs text-slate-600 font-medium flex items-center">
                                            <i data-lucide="calendar" class="w-3.5 h-3.5 mr-1 text-slate-400"></i> {{ $post['date'] }}
                                        </span>
                                        <span class="text-xs text-slate-400">•</span>
                                        <span class="text-xs text-slate-600 font-medium flex items-center">
                                            <i data-lucide="clock" class="w-3.5 h-3.5 mr-1 text-slate-400"></i> {{ $post['reading_time'] }} menit baca ({{ $post['word_count'] }} kata)
                                        </span>
                                    </div>

                                    <!-- Post Title -->
                                    <h4 class="text-xl font-extrabold text-slate-900 leading-snug">
                                        {{ $post['title'] }}
                                    </h4>

                                    <!-- Link to Live Post -->
                                    @if($post['link'])
                                        <a href="{{ $post['link'] }}" target="_blank" class="inline-flex items-center text-xs text-indigo-700 hover:text-indigo-900 font-semibold hover:underline mt-1.5">
                                            <i data-lucide="external-link" class="w-3.5 h-3.5 mr-1"></i> {{ $post['link'] }}
                                        </a>
                                    @endif
                                </div>

                                <!-- SEO Score Badge -->
                                <div class="shrink-0 flex items-center md:flex-col items-end justify-between">
                                    <div class="text-right">
                                        <span class="text-[11px] uppercase tracking-wider text-slate-500 font-bold block mb-1">SEO Score</span>
                                        <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-extrabold {{ $post['analytics']['seo_score'] >= 85 ? 'bg-emerald-100 text-emerald-900 border border-emerald-300' : 'bg-blue-100 text-blue-900 border border-blue-300' }}">
                                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 mr-1.5"></i> {{ $post['analytics']['seo_score'] }}/100
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Middle Content: Preview Content, Featured Image, Meta Description, Tags -->
                        <div class="p-5 sm:p-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
                            <!-- Featured Image (3 cols) -->
                            <div class="lg:col-span-3">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block mb-1.5">Featured Image</span>
                                @if($post['featured_image'])
                                    <div class="rounded-xl overflow-hidden border border-slate-200 aspect-video lg:aspect-[4/3] bg-slate-100 shadow-sm group relative">
                                        <img src="{{ $post['featured_image'] }}" alt="{{ $post['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    </div>
                                @else
                                    <div class="rounded-xl border-2 border-dashed border-slate-200 aspect-video lg:aspect-[4/3] bg-slate-50 flex flex-col items-center justify-center text-slate-400 p-4 text-center">
                                        <i data-lucide="image" class="w-8 h-8 mb-1 text-slate-300"></i>
                                        <span class="text-xs font-medium">Tidak ada featured image</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Meta Description & Preview Content Snippet (5 cols) -->
                            <div class="lg:col-span-5 space-y-3.5">
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block mb-1">
                                        Meta Description (Yoast SEO)
                                    </span>
                                    <p class="text-xs text-slate-800 bg-slate-100/70 p-3.5 rounded-xl border border-slate-200 leading-relaxed font-normal">
                                        {{ $post['meta_description'] ?: 'Tidak ada meta description spesifik yang terdeteksi.' }}
                                    </p>
                                </div>

                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block mb-1">
                                        Cuplikan Isi Konten
                                    </span>
                                    <p class="text-xs text-slate-600 leading-relaxed italic">
                                        "{{ $post['content_snippet'] }}..."
                                    </p>
                                </div>
                            </div>

                            <!-- Tags (4 cols) -->
                            <div class="lg:col-span-4 space-y-2">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block mb-1">
                                    Tags & Focus Keywords ({{ count($post['tags']) }})
                                </span>
                                @if(count($post['tags']) > 0)
                                    <div class="flex flex-wrap gap-1.5 max-h-40 overflow-y-auto pr-1">
                                        @foreach($post['tags'] as $tag)
                                            <span class="inline-flex items-center text-xs bg-indigo-50 hover:bg-indigo-100 text-indigo-900 px-2.5 py-1 rounded-lg border border-indigo-200 font-medium transition-colors">
                                                <i data-lucide="tag" class="w-3 h-3 mr-1 text-indigo-500"></i> {{ $tag }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-xs text-slate-400 italic">Belum ada tags khusus pada artikel ini.</p>
                                @endif
                            </div>
                        </div>

                        <!-- Bottom Strip: Clickable Metric Buttons that show the Chart Modal with Crisp Visible Text -->
                        <div class="p-4 sm:p-5 bg-slate-900 text-white border-t border-slate-800">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-center space-x-2 text-xs text-slate-300 font-bold uppercase tracking-wider">
                                    <i data-lucide="activity" class="w-4 h-4 text-emerald-400"></i>
                                    <span>Klik Metrik untuk Tampilkan Grafik:</span>
                                </div>

                                <div class="grid grid-cols-2 sm:flex sm:items-center gap-3 sm:gap-6">
                                    <!-- Metric 1: Views (Clickable) -->
                                    <button type="button" 
                                            onclick='openArticleChartModal({{ json_encode($post["title"]) }}, "views", {{ json_encode($post["analytics"]["history"]) }})' 
                                            class="flex items-center space-x-2.5 p-2.5 rounded-xl bg-slate-800 hover:bg-emerald-950 border border-slate-700 hover:border-emerald-400 transition-all text-left group cursor-pointer focus:outline-none">
                                        <div class="w-8 h-8 rounded-lg bg-emerald-500/20 text-emerald-300 group-hover:bg-emerald-500 group-hover:text-white transition flex items-center justify-center">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </div>
                                        <div>
                                            <span class="text-[10px] text-slate-300 uppercase tracking-wider font-bold block flex items-center">
                                                Views <i data-lucide="trending-up" class="w-2.5 h-2.5 ml-1 text-emerald-400"></i>
                                            </span>
                                            <span class="text-sm font-extrabold text-white group-hover:text-emerald-300 transition">{{ number_format($post['analytics']['views']) }}</span>
                                        </div>
                                    </button>

                                    <!-- Metric 2: Share Links (Clickable) -->
                                    <button type="button" 
                                            onclick='openArticleChartModal({{ json_encode($post["title"]) }}, "shares", {{ json_encode($post["analytics"]["history"]) }})' 
                                            class="flex items-center space-x-2.5 p-2.5 rounded-xl bg-slate-800 hover:bg-blue-950 border border-slate-700 hover:border-blue-400 transition-all text-left group cursor-pointer focus:outline-none">
                                        <div class="w-8 h-8 rounded-lg bg-blue-500/20 text-blue-300 group-hover:bg-blue-500 group-hover:text-white transition flex items-center justify-center">
                                            <i data-lucide="share-2" class="w-4 h-4"></i>
                                        </div>
                                        <div>
                                            <span class="text-[10px] text-slate-300 uppercase tracking-wider font-bold block flex items-center">
                                                Shares <i data-lucide="bar-chart-2" class="w-2.5 h-2.5 ml-1 text-blue-400"></i>
                                            </span>
                                            <span class="text-sm font-extrabold text-white group-hover:text-blue-300 transition">{{ number_format($post['analytics']['shares']) }}</span>
                                        </div>
                                    </button>

                                    <!-- Metric 3: Comments (Clickable) -->
                                    <button type="button" 
                                            onclick='openArticleChartModal({{ json_encode($post["title"]) }}, "comments", {{ json_encode($post["analytics"]["history"]) }})' 
                                            class="flex items-center space-x-2.5 p-2.5 rounded-xl bg-slate-800 hover:bg-purple-950 border border-slate-700 hover:border-purple-400 transition-all text-left group cursor-pointer focus:outline-none">
                                        <div class="w-8 h-8 rounded-lg bg-purple-500/20 text-purple-300 group-hover:bg-purple-500 group-hover:text-white transition flex items-center justify-center">
                                            <i data-lucide="message-square" class="w-4 h-4"></i>
                                        </div>
                                        <div>
                                            <span class="text-[10px] text-slate-300 uppercase tracking-wider font-bold block flex items-center">
                                                Komentar <i data-lucide="line-chart" class="w-2.5 h-2.5 ml-1 text-purple-400"></i>
                                            </span>
                                            <span class="text-sm font-extrabold text-white group-hover:text-purple-300 transition">{{ number_format($post['analytics']['comments']) }}</span>
                                        </div>
                                    </button>

                                    <!-- Metric 4: All Traffic (Clickable) -->
                                    <button type="button" 
                                            onclick='openArticleChartModal({{ json_encode($post["title"]) }}, "all", {{ json_encode($post["analytics"]["history"]) }})' 
                                            class="flex items-center space-x-2.5 p-2.5 rounded-xl bg-slate-800 hover:bg-amber-950 border border-slate-700 hover:border-amber-400 transition-all text-left group cursor-pointer focus:outline-none">
                                        <div class="w-8 h-8 rounded-lg bg-amber-500/20 text-amber-300 group-hover:bg-amber-500 group-hover:text-white transition flex items-center justify-center">
                                            <i data-lucide="pie-chart" class="w-4 h-4"></i>
                                        </div>
                                        <div>
                                            <span class="text-[10px] text-slate-300 uppercase tracking-wider font-bold block">Engagement</span>
                                            <span class="text-sm font-extrabold text-amber-300">{{ $post['analytics']['engagement_rate'] }}%</span>
                                        </div>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- No Posts Found -->
            <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center shadow-sm">
                <div class="w-16 h-16 bg-slate-100 text-slate-400 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="file-x" class="w-8 h-8"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-1">Belum Ada Artikel yang Terpublikasi</h3>
                <p class="text-sm text-slate-600 max-w-md mx-auto mb-6">
                    Tidak ditemukan artikel berstatus published pada website WordPress ini, atau artikel belum tersinkronisasi.
                </p>
                <a href="{{ route('articles.create') }}" class="inline-flex items-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold text-sm transition shadow-sm">
                    <i data-lucide="sparkles" class="w-4 h-4 mr-2"></i> Buat & Post Artikel ke Website Ini
                </a>
            </div>
        @endif
    </div>

    {{-- ======================================================== --}}
    {{-- MODAL POPUP GRAFIK INTERAKTIF CHART.JS (CLEAN HIGH CONTRAST) --}}
    {{-- ======================================================== --}}
    <div id="chartModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-950/70 backdrop-blur-md flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 max-w-3xl w-full overflow-hidden transition-all transform animate-in fade-in zoom-in duration-200">
            <!-- Modal Header -->
            <div class="p-6 border-b border-slate-100 flex items-start justify-between bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 text-white">
                <div>
                    <div class="flex items-center space-x-2">
                        <span id="modalMetricBadge" class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/30 text-emerald-300 border border-emerald-400/30">
                            Grafik Traffic
                        </span>
                        <span class="text-xs text-slate-300 font-medium">WordPress REST API Real-Time Track</span>
                    </div>
                    <h3 id="modalChartTitle" class="text-xl font-extrabold mt-2.5 text-white line-clamp-1">
                        Grafik Performa Artikel
                    </h3>
                    <p id="modalChartSubtitle" class="text-xs text-slate-200 mt-1">
                        Tren data 7 hari terakhir
                    </p>
                </div>
                <button type="button" onclick="closeChartModal()" class="text-slate-400 hover:text-white p-2 rounded-xl hover:bg-white/10 transition">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <!-- Modal Body (Canvas Chart) -->
            <div class="p-6 bg-white">
                <!-- Filter Tabs inside modal with clear active/inactive contrast -->
                <div class="flex flex-wrap items-center gap-2 mb-5 border-b border-slate-100 pb-4">
                    <button type="button" id="tabMetricViews" onclick="switchModalMetric('views')" class="px-3.5 py-2 rounded-xl text-xs font-bold transition">
                        <i data-lucide="eye" class="w-3.5 h-3.5 inline mr-1"></i> Views
                    </button>
                    <button type="button" id="tabMetricShares" onclick="switchModalMetric('shares')" class="px-3.5 py-2 rounded-xl text-xs font-bold transition">
                        <i data-lucide="share-2" class="w-3.5 h-3.5 inline mr-1"></i> Share Links
                    </button>
                    <button type="button" id="tabMetricComments" onclick="switchModalMetric('comments')" class="px-3.5 py-2 rounded-xl text-xs font-bold transition">
                        <i data-lucide="message-square" class="w-3.5 h-3.5 inline mr-1"></i> Komentar
                    </button>
                    <button type="button" id="tabMetricAll" onclick="switchModalMetric('all')" class="px-3.5 py-2 rounded-xl text-xs font-bold transition">
                        <i data-lucide="layers" class="w-3.5 h-3.5 inline mr-1"></i> Semua Gabungan
                    </button>
                </div>

                <div class="relative h-72 w-full bg-slate-50/50 p-2 rounded-xl border border-slate-100">
                    <canvas id="trafficChartCanvas"></canvas>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between text-xs text-slate-600">
                <span class="flex items-center font-medium">
                    <i data-lucide="check-circle" class="w-4 h-4 mr-1.5 text-emerald-600"></i>
                    Data tersinkronisasi dengan REST API WordPress
                </span>
                <button type="button" onclick="closeChartModal()" class="px-5 py-2 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl transition shadow-sm">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- JavaScript for Interactive Chart Modal --}}
    <script>
        let currentChartInstance = null;
        let activeHistoryData = null;
        let activeArticleTitle = '';
        let activeMetricType = 'views';

        // Prepare aggregated site data from all posts for top cards
        const allPosts = @json($posts);
        
        function getAggregatedHistory() {
            const labels = @json($posts[0]['analytics']['history']['labels'] ?? []);
            const aggregatedViews = [0, 0, 0, 0, 0, 0, 0];
            const aggregatedShares = [0, 0, 0, 0, 0, 0, 0];
            const aggregatedComments = [0, 0, 0, 0, 0, 0, 0];

            allPosts.forEach(post => {
                if (post.analytics && post.analytics.history) {
                    const h = post.analytics.history;
                    for (let i = 0; i < 7; i++) {
                        aggregatedViews[i] += (h.views[i] || 0);
                        aggregatedShares[i] += (h.shares[i] || 0);
                        aggregatedComments[i] += (h.comments[i] || 0);
                    }
                }
            });

            return {
                labels: labels,
                views: aggregatedViews,
                shares: aggregatedShares,
                comments: aggregatedComments
            };
        }

        // Open Modal from Top Summary Cards
        function openSiteMetricModal(metricType) {
            activeArticleTitle = "Seluruh Website: {{ $wordpressSite->name }}";
            activeHistoryData = getAggregatedHistory();
            activeMetricType = metricType;
            showChartModal();
        }

        // Open Modal from Individual Article Click
        function openArticleChartModal(title, metricType, history) {
            activeArticleTitle = title;
            activeHistoryData = history;
            activeMetricType = metricType;
            showChartModal();
        }

        function showChartModal() {
            document.getElementById('modalChartTitle').innerText = activeArticleTitle;
            document.getElementById('chartModal').classList.remove('hidden');
            renderChart(activeMetricType);
            lucide.createIcons();
        }

        function closeChartModal() {
            document.getElementById('chartModal').classList.add('hidden');
            if (currentChartInstance) {
                currentChartInstance.destroy();
                currentChartInstance = null;
            }
        }

        function switchModalMetric(metricType) {
            activeMetricType = metricType;
            renderChart(metricType);
        }

        function updateTabStyles(metricType) {
            const tabs = ['views', 'shares', 'comments', 'all'];
            tabs.forEach(t => {
                const btn = document.getElementById('tabMetric' + t.charAt(0).toUpperCase() + t.slice(1));
                if (!btn) return;
                if (t === metricType) {
                    btn.className = "px-4 py-2 rounded-xl text-xs font-bold transition bg-indigo-600 text-white shadow-sm ring-2 ring-indigo-300";
                } else {
                    btn.className = "px-4 py-2 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition";
                }
            });
        }

        function renderChart(metricType) {
            updateTabStyles(metricType);

            const badge = document.getElementById('modalMetricBadge');
            const subtitle = document.getElementById('modalChartSubtitle');

            if (metricType === 'views') {
                badge.innerText = 'Grafik Traffic Views';
                badge.className = 'px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/30 text-emerald-300 border border-emerald-400/40';
                subtitle.innerText = 'Jumlah views dan kunjungan pembaca per hari (7 hari terakhir)';
            } else if (metricType === 'shares') {
                badge.innerText = 'Grafik Share Links';
                badge.className = 'px-3 py-1 rounded-full text-xs font-bold bg-blue-500/30 text-blue-300 border border-blue-400/40';
                subtitle.innerText = 'Frekuensi link artikel dibagikan oleh audiens (7 hari terakhir)';
            } else if (metricType === 'comments') {
                badge.innerText = 'Grafik Komentar';
                badge.className = 'px-3 py-1 rounded-full text-xs font-bold bg-purple-500/30 text-purple-300 border border-purple-400/40';
                subtitle.innerText = 'Jumlah interaksi komentar artikel per hari (7 hari terakhir)';
            } else {
                badge.innerText = 'Grafik Performa Komprehensif';
                badge.className = 'px-3 py-1 rounded-full text-xs font-bold bg-amber-500/30 text-amber-300 border border-amber-400/40';
                subtitle.innerText = 'Perbandingan Views, Shares, dan Komentar (7 hari terakhir)';
            }

            const ctx = document.getElementById('trafficChartCanvas').getContext('2d');
            if (currentChartInstance) {
                currentChartInstance.destroy();
            }

            const labels = activeHistoryData.labels || ['H-6', 'H-5', 'H-4', 'H-3', 'H-2', 'H-1', 'Hari ini'];

            let datasets = [];

            if (metricType === 'views') {
                datasets = [{
                    label: 'Views (Tayangan)',
                    data: activeHistoryData.views || [],
                    borderColor: '#059669',
                    backgroundColor: 'rgba(5, 150, 105, 0.15)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#059669',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    borderWidth: 3
                }];
            } else if (metricType === 'shares') {
                datasets = [{
                    label: 'Share Links',
                    data: activeHistoryData.shares || [],
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.15)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#2563eb',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    borderWidth: 3
                }];
            } else if (metricType === 'comments') {
                datasets = [{
                    label: 'Komentar',
                    data: activeHistoryData.comments || [],
                    borderColor: '#7c3aed',
                    backgroundColor: 'rgba(124, 58, 237, 0.15)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#7c3aed',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    borderWidth: 3
                }];
            } else {
                datasets = [
                    {
                        label: 'Views',
                        data: activeHistoryData.views || [],
                        borderColor: '#059669',
                        backgroundColor: 'rgba(5, 150, 105, 0.05)',
                        fill: false,
                        tension: 0.4,
                        borderWidth: 2.5,
                        pointRadius: 4
                    },
                    {
                        label: 'Share Links',
                        data: activeHistoryData.shares || [],
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.05)',
                        fill: false,
                        tension: 0.4,
                        borderWidth: 2.5,
                        pointRadius: 4
                    },
                    {
                        label: 'Komentar',
                        data: activeHistoryData.comments || [],
                        borderColor: '#7c3aed',
                        backgroundColor: 'rgba(124, 58, 237, 0.05)',
                        fill: false,
                        tension: 0.4,
                        borderWidth: 2.5,
                        pointRadius: 4
                    }
                ];
            }

            currentChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: metricType === 'all',
                            position: 'top',
                            labels: {
                                font: {
                                    family: 'sans-serif',
                                    size: 12,
                                    weight: 'bold'
                                },
                                color: '#0f172a'
                            }
                        },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            titleFont: { size: 13, weight: 'bold' },
                            bodyFont: { size: 12 },
                            padding: 12,
                            cornerRadius: 10
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#e2e8f0'
                            },
                            ticks: {
                                font: { size: 12, weight: '600' },
                                color: '#334155'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: { size: 12, weight: '600' },
                                color: '#334155'
                            }
                        }
                    }
                }
            });
        }

        // Close on ESC or click outside
        window.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeChartModal();
            }
        });
        document.getElementById('chartModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeChartModal();
            }
        });
    </script>
</x-app-layout>
