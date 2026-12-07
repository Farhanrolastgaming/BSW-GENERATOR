<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-rose-500 to-indigo-600 flex items-center justify-center text-white shadow-sm shrink-0">
                    <i data-lucide="shield" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="font-extrabold text-xl sm:text-2xl text-slate-900 tracking-tight">
                        Platform Administration Cockpit
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500">Pusat pemantauan ekosistem BSW GENERATOR, koneksi WordPress, dan aktivitas sistem</p>
                </div>
            </div>
        </div>
    </x-slot>

    <!-- Session Feedback Alert -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-3">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-3">
                <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    @endif

    <!-- 5 Key Performance Indicator (KPI) Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        <!-- Card 1: Total Pengguna -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Pengguna</p>
                    <p class="text-2xl font-black text-slate-900 mt-1.5">{{ number_format($totalUsers) }}</p>
                    <p class="text-[11px] font-medium text-emerald-600 mt-1 flex items-center gap-1">
                        <i data-lucide="trending-up" class="w-3 h-3"></i>
                        <span>+{{ $newUsersThisWeek }} user baru minggu ini</span>
                    </p>
                </div>
                <div class="w-11 h-11 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center shrink-0">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- Card 2: Radar Koneksi WP -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Radar Koneksi WP</p>
                    <p class="text-2xl font-black text-slate-900 mt-1.5">{{ $healthPercentage }}% <span class="text-sm font-semibold text-slate-500">Sehat</span></p>
                    <p class="text-[11px] font-medium mt-1">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold {{ $problematicSitesCount > 0 ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $problematicSitesCount > 0 ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
                            {{ $activeSitesCount }}/{{ $totalSites }} Online
                        </span>
                    </p>
                </div>
                <div class="w-11 h-11 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center shrink-0">
                    <i data-lucide="radio" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- Card 3: Total Publikasi -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Publikasi</p>
                    <p class="text-2xl font-black text-slate-900 mt-1.5">{{ number_format($totalPublishes) }}</p>
                    <p class="text-[11px] font-medium text-purple-600 mt-1 flex items-center gap-1">
                        <i data-lucide="check-circle" class="w-3 h-3"></i>
                        <span>{{ $successRate }}% Sukses terkirim</span>
                    </p>
                </div>
                <div class="w-11 h-11 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center shrink-0">
                    <i data-lucide="send" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- Card 4: Total Artikel AI -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Artikel AI</p>
                    <p class="text-2xl font-black text-slate-900 mt-1.5">{{ number_format($totalArticles) }}</p>
                    <p class="text-[11px] font-medium text-emerald-600 mt-1 flex items-center gap-1">
                        <i data-lucide="file-text" class="w-3 h-3"></i>
                        <span>Artikel tersimpan di platform</span>
                    </p>
                </div>
                <div class="w-11 h-11 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center shrink-0">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- Card 5: Security Guard -->
        <a href="{{ route('admin.security-guard.index') }}" class="block bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md hover:border-rose-200 transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Security Guard</p>
                    <p class="text-2xl font-black text-slate-900 mt-1.5">{{ number_format($blacklistedCount ?? 0) }} <span class="text-sm font-semibold text-slate-500">Blokir</span></p>
                    <p class="text-[11px] font-medium text-rose-600 mt-1 flex items-center gap-1">
                        <i data-lucide="shield-check" class="w-3 h-3"></i>
                        <span>SSRF & Spam Guard Aktif</span>
                    </p>
                </div>
                <div class="w-11 h-11 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center shrink-0">
                    <i data-lucide="shield-alert" class="w-5 h-5"></i>
                </div>
            </div>
        </a>
    </div>

    <!-- Main 2-Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <!-- Left Column (7 cols): Radar + Publikasi Terbaru -->
        <div class="lg:col-span-7 space-y-6 min-w-0">
            <!-- Card 1: WordPress Connection Radar -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900 flex items-center gap-2">
                            <i data-lucide="radio" class="w-4 h-4 text-indigo-600"></i>
                            WordPress Connection Radar
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">Status koneksi REST API dan uji ping cepat</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold {{ $problematicSitesCount > 0 ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                            {{ $activeSitesCount }} / {{ $totalSites }} Online
                        </span>
                        <button type="button"
                                id="btnPingAllDashboard"
                                onclick="pingAllDashboardSites(this)"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-xs transition cursor-pointer">
                            <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                            <span>Pindai Semua</span>
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                                <th class="py-3 px-5">Website & Pemilik</th>
                                <th class="py-3 px-4">Status & Cek</th>
                                <th class="py-3 px-4">Konten</th>
                                <th class="py-3 px-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($radarSites as $site)
                                @php
                                    $host = parse_url($site->url, PHP_URL_HOST) ?: preg_replace('#^https?://#', '', rtrim($site->url, '/'));
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-3.5 px-5">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <img src="{{ $site->favicon_url }}"
                                                 alt="{{ $site->name }}"
                                                 class="w-7 h-7 rounded-lg bg-slate-50 border border-slate-200 p-0.5 object-contain shrink-0"
                                                 onerror="this.onerror=null; this.src='https://s.w.org/favicon.ico?2';">
                                            <div class="min-w-0">
                                                <p class="font-bold text-slate-900 truncate">{{ $site->name }}</p>
                                                <p class="text-[11px] text-slate-400 truncate">{{ $host }} • {{ $site->user->name ?? '-' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            @if($site->status === 'active')
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Online
                                                </span>
                                            @elseif($site->status === 'error' || $site->status === 'invalid')
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Error
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Offline
                                                </span>
                                            @endif
                                            <span class="text-[11px] text-slate-400">
                                                {{ $site->last_checked_at ? $site->last_checked_at->diffForHumans() : $site->updated_at->diffForHumans() }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap text-slate-600">
                                        <span class="font-bold text-slate-800">{{ $site->published_articles_count }}</span> Terbit
                                        <span class="text-slate-300 mx-1">•</span>
                                        <span class="font-bold text-slate-800">{{ $site->draft_articles_count }}</span> Draf
                                    </td>
                                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                        <button type="button"
                                                onclick="pingSiteAjax({{ $site->id }}, this)"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 bg-white hover:bg-indigo-50 border border-slate-200 hover:border-indigo-300 text-slate-700 hover:text-indigo-600 rounded-lg text-[11px] font-semibold shadow-2xs transition cursor-pointer">
                                            <i data-lucide="zap" class="w-3 h-3 text-indigo-500"></i>
                                            <span>Ping</span>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-slate-400">Belum ada situs WordPress terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-5 py-3.5 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-500">Menampilkan {{ $radarSites->count() }} dari {{ $totalSites }} situs</span>
                    <a href="{{ route('admin.radar.index') }}" class="font-semibold text-indigo-600 hover:text-indigo-700 inline-flex items-center gap-1">
                        Buka Radar Lengkap <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>

            <!-- Card 2: Publikasi Artikel Terbaru -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between gap-3">
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900 flex items-center gap-2">
                            <i data-lucide="send" class="w-4 h-4 text-purple-600"></i>
                            Publikasi Artikel Terbaru
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">Pengiriman artikel terbaru ke situs WordPress</p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200 shrink-0">
                        {{ $successRate }}% Sukses
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                                <th class="py-3 px-5">Artikel</th>
                                <th class="py-3 px-4">Target Situs</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-5 text-right">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentPublishes as $pub)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-3.5 px-5 max-w-[230px]">
                                        <p class="font-bold text-slate-900 truncate">{{ $pub->article->title ?? 'Artikel Terhapus' }}</p>
                                        <p class="text-[11px] text-slate-400 truncate">Oleh: {{ $pub->article->user->name ?? '-' }}</p>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap font-medium text-slate-700">
                                        {{ $pub->wordpressSite->name ?? $pub->bloggerSite->name ?? '-' }}
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        @if(in_array($pub->status, ['published', 'success']))
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Sukses
                                            </span>
                                        @elseif($pub->status === 'failed')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                Gagal
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                {{ ucfirst($pub->status) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-5 text-right whitespace-nowrap text-slate-400">
                                        {{ $pub->created_at->diffForHumans() }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-slate-400">Belum ada riwayat publikasi artikel.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-5 py-3.5 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-500">{{ $successfulPublishes }} dari {{ $totalPublishes }} publikasi berhasil</span>
                    <a href="{{ route('admin.content-tracking.index') }}" class="font-semibold text-indigo-600 hover:text-indigo-700 inline-flex items-center gap-1">
                        Tracking Konten <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Right Column (5 cols): Log Aktivitas Pengguna -->
        <div class="lg:col-span-5 min-w-0 h-full bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden flex flex-col justify-between">
            <div>
                <div class="p-5 border-b border-slate-100">
                    <h3 class="text-sm sm:text-base font-bold text-slate-900 flex items-center gap-2">
                        <i data-lucide="activity" class="w-4 h-4 text-purple-600"></i>
                        Log Aktivitas Pengguna
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Linimasa kejadian dan aktivitas operasional platform</p>
                </div>

                <div class="p-5">
                    <div class="relative pl-6 space-y-4 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                        @if($recentActivities->isNotEmpty())
                            @foreach($recentActivities as $activity)
                                <div class="relative group">
                                    <div class="absolute -left-6 top-1.5 w-3 h-3 rounded-full bg-white border-2 border-indigo-600 group-hover:scale-125 transition-transform shadow-xs"></div>
                                    <div>
                                        <p class="text-xs font-bold text-slate-900 leading-snug">{{ $activity->description }}</p>
                                        <div class="flex items-center gap-2 text-[10px] text-slate-400 mt-0.5">
                                            <span>{{ $activity->created_at->diffForHumans() }}</span>
                                            @if($activity->ip_address)
                                                <span>•</span>
                                                <span>IP: {{ $activity->ip_address }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @elseif($fallbackPublishes->isNotEmpty())
                            @foreach($fallbackPublishes as $pub)
                                <div class="relative group">
                                    <div class="absolute -left-6 top-1.5 w-3 h-3 rounded-full bg-white border-2 border-purple-600 group-hover:scale-125 transition-transform shadow-xs"></div>
                                    <div>
                                        <p class="text-xs font-bold text-slate-900 leading-snug">
                                            User <strong>{{ $pub->article->user->name ?? 'User' }}</strong> mempublikasikan artikel <em>"{{ \Illuminate\Support\Str::limit($pub->article->title ?? 'Artikel', 30) }}"</em>
                                        </p>
                                        <p class="text-[11px] text-slate-500 mt-0.5">Target: {{ $pub->wordpressSite->name ?? 'WordPress' }} ({{ ucfirst($pub->status) }})</p>
                                        <p class="text-[10px] text-slate-400 mt-0.5">{{ $pub->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="py-8 text-center text-slate-400 text-xs">
                                Belum ada aktivitas operasional tercatat.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="px-5 py-3.5 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-400">Audit trail aman & terenkripsi</span>
                <a href="{{ route('admin.logs.index') }}" class="font-semibold text-indigo-600 hover:text-indigo-700 inline-flex items-center gap-1">
                    Lihat Semua Log <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
        </div>
    </div>

    <script>
        async function pingSiteAjax(siteId, buttonEl) {
            const originalHtml = buttonEl.innerHTML;
            buttonEl.disabled = true;
            buttonEl.innerHTML = '<span class="inline-block animate-spin mr-1">⏳</span> Cek...';

            try {
                const response = await fetch(`/admin/sites/${siteId}/ping`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    }
                });
                const data = await response.json();
                alert(data.message);
                window.location.reload();
            } catch (err) {
                alert('Gagal menghubungi endpoint ping admin.');
            } finally {
                buttonEl.disabled = false;
                buttonEl.innerHTML = originalHtml;
            }
        }

        async function pingAllDashboardSites(buttonEl) {
            const originalHtml = buttonEl.innerHTML;
            buttonEl.disabled = true;
            buttonEl.innerHTML = '<span class="inline-block animate-spin mr-1">⏳</span> Memindai...';

            try {
                const response = await fetch(`{{ route('admin.radar.ping-all') }}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    }
                });
                await response.json();
                window.location.reload();
            } catch (err) {
                alert('Gagal memindai semua situs.');
            } finally {
                buttonEl.disabled = false;
                buttonEl.innerHTML = originalHtml;
            }
        }
    </script>
</x-app-layout>
