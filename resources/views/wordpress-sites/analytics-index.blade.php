<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl sm:text-2xl text-slate-900 tracking-tight">
                    {{ __('Analisis & Performa Website') }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Pilih website WordPress atau blog Google Blogger untuk meninjau riwayat publikasi, kesehatan format SEO, dan performa pembaca artikel.</p>
            </div>
            @php
                $bloggerSites = $bloggerSites ?? collect();
                $totalAllSites = $sites->count() + $bloggerSites->count();
            @endphp
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto space-y-5">
        @if($totalAllSites > 0)
            <!-- Table Container (SaaS Compact View) -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                <!-- Search & Filter Bar -->
                <div class="p-4 sm:p-5 border-b border-slate-100 bg-slate-50/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="relative flex-1 max-w-md">
                        <input type="text" 
                               id="analyticsSiteSearch" 
                               placeholder="Cari website atau blog berdasarkan nama atau URL domain..." 
                               oninput="filterAnalyticsSites(this.value)"
                               class="w-full text-xs py-2 pl-9 pr-3 rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 bg-white placeholder-slate-400 shadow-2xs">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <span id="siteMatchCount" class="font-medium text-slate-700">{{ $totalAllSites }}</span> dari {{ $totalAllSites }} website & blog ditampilkan
                    </div>
                </div>

                <!-- Table Content -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[780px]">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                <th scope="col" class="py-3.5 px-5">Website & Domain</th>
                                <th scope="col" class="py-3.5 px-4">Status REST API</th>
                                <th scope="col" class="py-3.5 px-4">Akun WP</th>
                                <th scope="col" class="py-3.5 px-4">Terakhir Diperbarui</th>
                                <th scope="col" class="py-3.5 px-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="analyticsTableBody" class="divide-y divide-slate-100 text-xs">
                            @foreach($sites as $site)
                                @php
                                    $host = parse_url($site->url, PHP_URL_HOST) ?: preg_replace('#^https?://#', '', rtrim($site->url, '/'));
                                @endphp
                                <tr class="site-table-row hover:bg-indigo-50/40 transition-colors group"
                                    data-name="{{ strtolower($site->name) }}"
                                    data-url="{{ strtolower($site->url) }}"
                                    data-host="{{ strtolower($host) }}">
                                    <!-- Website & Domain -->
                                    <td class="py-4 px-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-200/90 p-1.5 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                                                <img src="{{ $site->favicon_url }}" 
                                                     alt="{{ $site->name }}" 
                                                     class="w-6 h-6 object-contain rounded"
                                                     onerror="this.onerror=null; this.src='https://s.w.org/favicon.ico?2';">
                                            </div>
                                            <div class="min-w-0">
                                                <a href="{{ route('wordpress-sites.analytics', $site) }}" class="font-bold text-slate-900 group-hover:text-indigo-600 transition-colors truncate block text-sm">
                                                    {{ $site->name }}
                                                </a>
                                                <a href="{{ $site->url }}" 
                                                   target="_blank" 
                                                   onclick="event.stopPropagation()" 
                                                   class="text-slate-400 hover:text-indigo-600 transition-colors inline-flex items-center gap-1 text-[11px] font-medium mt-0.5 truncate">
                                                    <span>{{ $host }}</span>
                                                    <i data-lucide="external-link" class="w-3 h-3 text-slate-300"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Status REST API -->
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        @if($site->status === 'active')
                                            <span class="inline-flex items-center bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-2.5 py-1 rounded-full border border-emerald-200/80">
                                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5 animate-pulse"></span>
                                                Terkoneksi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center bg-rose-50 text-rose-700 text-[11px] font-semibold px-2.5 py-1 rounded-full border border-rose-200/80">
                                                <span class="w-1.5 h-1.5 bg-rose-500 rounded-full mr-1.5"></span>
                                                Gagal Terkoneksi
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Akun WP -->
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-100/80 text-slate-700 rounded-lg font-medium text-xs border border-slate-200/60">
                                            <i data-lucide="user" class="w-3 h-3 text-slate-400"></i>
                                            <span>{{ $site->wp_username }}</span>
                                        </div>
                                    </td>

                                    <!-- Terakhir Diperbarui -->
                                    <td class="py-4 px-4 whitespace-nowrap text-slate-500 text-xs">
                                        <div class="flex items-center gap-1.5">
                                            <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-400"></i>
                                            <span>{{ $site->updated_at->diffForHumans() }}</span>
                                        </div>
                                    </td>

                                    <!-- Aksi -->
                                    <td class="py-4 px-5 text-right whitespace-nowrap">
                                        <a href="{{ route('wordpress-sites.analytics', $site) }}" 
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-white hover:bg-indigo-600 text-indigo-700 hover:text-white border border-indigo-200 hover:border-indigo-600 transition-all duration-150 shadow-2xs group/btn">
                                            <i data-lucide="bar-chart-2" class="w-3.5 h-3.5 text-indigo-600 group-hover/btn:text-white transition-colors"></i>
                                            <span>Buka Analisis</span>
                                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-indigo-400 group-hover/btn:text-white group-hover/btn:translate-x-0.5 transition-all"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach

                            {{-- Google Blogger Rows --}}
                            @foreach($bloggerSites as $bSite)
                                @php
                                    $bHost = parse_url($bSite->url, PHP_URL_HOST) ?: preg_replace('#^https?://#', '', rtrim($bSite->url, '/'));
                                @endphp
                                <tr class="site-table-row hover:bg-orange-50/40 transition-colors group"
                                    data-name="{{ strtolower($bSite->name) }}"
                                    data-url="{{ strtolower($bSite->url) }}"
                                    data-host="{{ strtolower($bHost) }}">
                                    <!-- Blog & Domain -->
                                    <td class="py-4 px-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-orange-50 border border-orange-200/80 p-1.5 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-transform">
                                                <img src="{{ asset('image/blogger.png') }}" alt="Blogger" class="w-6 h-6 object-contain rounded">
                                            </div>
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-2">
                                                    <a href="{{ route('blogger.analytics', $bSite) }}" class="font-bold text-slate-900 group-hover:text-orange-600 transition-colors truncate block text-sm">
                                                        {{ $bSite->name }}
                                                    </a>
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-orange-100 text-orange-700 border border-orange-200">
                                                        Blogger
                                                    </span>
                                                </div>
                                                <a href="{{ $bSite->url }}" 
                                                   target="_blank" 
                                                   onclick="event.stopPropagation()" 
                                                   class="text-slate-400 hover:text-orange-600 transition-colors inline-flex items-center gap-1 text-[11px] font-medium mt-0.5 truncate">
                                                    <span>{{ $bHost }}</span>
                                                    <i data-lucide="external-link" class="w-3 h-3 text-slate-300"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Status OAuth -->
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        @if($bSite->status === 'active')
                                            <span class="inline-flex items-center bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-2.5 py-1 rounded-full border border-emerald-200/80">
                                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5 animate-pulse"></span>
                                                OAuth Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center bg-rose-50 text-rose-700 text-[11px] font-semibold px-2.5 py-1 rounded-full border border-rose-200/80">
                                                <span class="w-1.5 h-1.5 bg-rose-500 rounded-full mr-1.5"></span>
                                                Perlu Re-Auth
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Akun Google -->
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-orange-50/70 text-orange-800 rounded-lg font-medium text-xs border border-orange-200/60">
                                            <i data-lucide="mail" class="w-3 h-3 text-orange-500"></i>
                                            <span class="truncate max-w-[140px]">{{ $bSite->google_account_email ?: 'Google Account' }}</span>
                                        </div>
                                    </td>

                                    <!-- Terakhir Diperbarui -->
                                    <td class="py-4 px-4 whitespace-nowrap text-slate-500 text-xs">
                                        <div class="flex items-center gap-1.5">
                                            <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-400"></i>
                                            <span>{{ $bSite->updated_at->diffForHumans() }}</span>
                                        </div>
                                    </td>

                                    <!-- Aksi -->
                                    <td class="py-4 px-5 text-right whitespace-nowrap">
                                        <a href="{{ route('blogger.analytics', $bSite) }}" 
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-white hover:bg-orange-600 text-orange-700 hover:text-white border border-orange-200 hover:border-orange-600 transition-all duration-150 shadow-2xs group/btn">
                                            <i data-lucide="bar-chart-2" class="w-3.5 h-3.5 text-orange-600 group-hover/btn:text-white transition-colors"></i>
                                            <span>Buka Analisis</span>
                                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-orange-400 group-hover/btn:text-white group-hover/btn:translate-x-0.5 transition-all"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Empty Search Match State -->
                <div id="noAnalyticsMatch" class="hidden py-12 px-6 text-center">
                    <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="search-x" class="w-6 h-6"></i>
                    </div>
                    <h4 class="text-sm font-bold text-slate-800">Website tidak ditemukan</h4>
                    <p class="text-xs text-slate-500 mt-1">Tidak ada website yang sesuai dengan kata kunci pencarian Anda.</p>
                </div>
            </div>
        @else
            <!-- Global Empty State -->
            <div class="bg-white rounded-2xl border border-slate-200 p-8 sm:p-12 text-center max-w-lg mx-auto shadow-xs">
                <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-indigo-100">
                    <i data-lucide="globe" class="w-8 h-8"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-1">Belum Ada Website WordPress</h3>
                <p class="text-sm text-slate-500 mb-6">Hubungkan akun WordPress Anda pada menu Daftar & Integrasi terlebih dahulu untuk melihat analisis dan grafik performanya.</p>
                <a href="{{ route('wordpress-sites.create') }}" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-violet-600 text-white rounded-xl text-sm font-semibold hover:shadow-lg hover:shadow-indigo-500/25 transition shadow-xs">
                    <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Tambah Website Sekarang
                </a>
            </div>
        @endif
    </div>

    @if($totalAllSites > 0)
        <script>
            function filterAnalyticsSites(query) {
                const q = query.toLowerCase().trim();
                const rows = document.querySelectorAll('.site-table-row');
                let matchCount = 0;

                rows.forEach(row => {
                    const name = row.getAttribute('data-name') || '';
                    const url = row.getAttribute('data-url') || '';
                    const host = row.getAttribute('data-host') || '';

                    if (!q || name.includes(q) || url.includes(q) || host.includes(q)) {
                        row.classList.remove('hidden');
                        matchCount++;
                    } else {
                        row.classList.add('hidden');
                    }
                });

                const countEl = document.getElementById('siteMatchCount');
                if (countEl) {
                    countEl.textContent = matchCount;
                }

                const noMatch = document.getElementById('noAnalyticsMatch');
                if (noMatch) {
                    if (matchCount === 0 && q) {
                        noMatch.classList.remove('hidden');
                    } else {
                        noMatch.classList.add('hidden');
                    }
                }
            }
        </script>
    @endif
</x-app-layout>
