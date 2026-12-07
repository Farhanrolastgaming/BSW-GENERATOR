<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
            <div class="min-w-0">
                <h2 class="font-bold text-xl sm:text-2xl text-slate-900 tracking-tight">
                    {{ __('Pusat Laporan Bulanan SEO') }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Ringkasan traffic, produktivitas konten, dan laporan artikel terbit (WordPress & Blogger) dalam format PDF & CSV.
                </p>
            </div>

            <!-- Filters & Export Center -->
            @if($selectedSite)
                <div class="flex flex-wrap items-center xl:justify-end gap-2 shrink-0">
                    <form method="GET" action="{{ route('seo.reports') }}" class="flex flex-wrap items-center gap-2">
                        <!-- Domain Switcher (WordPress & Google Blogger) -->
                        <div class="relative">
                            <select name="site_id"
                                    onchange="this.form.submit()"
                                    class="h-9 bg-white border border-slate-300 text-slate-800 text-xs rounded-xl focus:ring-indigo-500 focus:border-indigo-50 pl-8 pr-8 font-bold shadow-2xs cursor-pointer hover:border-slate-400 transition max-w-[250px] truncate">
                                @if($sites->isNotEmpty())
                                    <optgroup label="WordPress">
                                        @foreach($sites as $s)
                                            <option value="{{ $s->id }}" {{ !$isBlogger && $selectedSite->id === $s->id ? 'selected' : '' }}>
                                                [WP] {{ $s->name }} ({{ parse_url($s->url, PHP_URL_HOST) ?: $s->url }})
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endif
                                @if($bloggerSites->isNotEmpty())
                                    <optgroup label="Google Blogger">
                                        @foreach($bloggerSites as $b)
                                            <option value="blogger_{{ $b->id }}" {{ $isBlogger && $selectedSite->id === $b->id ? 'selected' : '' }}>
                                                [Blogger] {{ $b->name }} ({{ parse_url($b->url, PHP_URL_HOST) ?: $b->url }})
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5 text-slate-400">
                                <i data-lucide="globe" class="w-3.5 h-3.5 text-indigo-500"></i>
                            </div>
                        </div>

                        <!-- Month Selector -->
                        <select name="month"
                                onchange="this.form.submit()"
                                class="h-9 bg-white border border-slate-300 text-slate-800 text-xs rounded-xl focus:ring-indigo-500 focus:border-indigo-500 pl-3 pr-7 font-semibold shadow-2xs cursor-pointer hover:border-slate-400 transition">
                            @php
                                $months = [
                                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
                                    7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                ];
                            @endphp
                            @foreach($months as $num => $name)
                                <option value="{{ $num }}" {{ $selectedMonth === $num ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>

                        <!-- Year Selector -->
                        <select name="year"
                                onchange="this.form.submit()"
                                class="h-9 bg-white border border-slate-300 text-slate-800 text-xs rounded-xl focus:ring-indigo-500 focus:border-indigo-500 pl-3 pr-7 font-mono font-bold shadow-2xs cursor-pointer hover:border-slate-400 transition">
                            @for($y = date('Y'); $y >= 2022; $y--)
                                <option value="{{ $y }}" {{ $selectedYear === $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endfor
                        </select>
                    </form>

                    <!-- Action Buttons -->
                    <div class="flex items-center gap-2">
                        <a href="{{ route('seo.reports.pdf', ['site_id' => $selectedSiteKey, 'month' => $selectedMonth, 'year' => $selectedYear]) }}"
                           class="h-9 inline-flex items-center px-3.5 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-bold rounded-xl text-xs transition shadow-sm hover:shadow-indigo-500/25 whitespace-nowrap">
                            <i data-lucide="file-down" class="w-3.5 h-3.5 mr-1.5"></i> Download PDF Resmi
                        </a>

                        <a href="{{ route('seo.reports.csv', ['site_id' => $selectedSiteKey, 'month' => $selectedMonth, 'year' => $selectedYear]) }}"
                           class="h-9 inline-flex items-center px-3 bg-white hover:bg-slate-50 text-slate-700 font-semibold rounded-xl text-xs transition border border-slate-300 shadow-2xs whitespace-nowrap">
                            <i data-lucide="sheet" class="w-3.5 h-3.5 mr-1.5 text-emerald-600"></i> CSV
                        </a>
                    </div>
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
            <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center shadow-xs">
                <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="globe" class="w-8 h-8"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Belum Ada Website Terhubung</h3>
                <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">
                    Hubungkan situs WordPress atau Google Blogger terlebih dahulu untuk melihat dan mengunduh Laporan Bulanan SEO.
                </p>
                <a href="{{ route('wordpress-sites.index') }}" class="mt-5 inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Kelola Website & Blog</span>
                </a>
            </div>
        @else
            @php
                $visitorsCount = $visitorsCount ?? ($trafficStat?->visitors_count ?? 0);
                $prevVisitorsCount = $prevVisitorsCount ?? ($prevTrafficStat?->visitors_count ?? 0);
                $periodLabel = ($months[$selectedMonth] ?? $selectedMonth) . ' ' . $selectedYear;
            @endphp

            <!-- 1. Ringkasan Traffic & Produktivitas Konten (4 KPI Cards) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- KPI 1: Total Pengunjung (Visitors) -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Pengunjung</p>
                            <p class="text-2xl font-black text-slate-900 mt-1.5">{{ number_format($visitorsCount) }}</p>
                            <div class="mt-2 flex items-center gap-1.5 text-[11px] font-semibold">
                                @if($momGrowth > 0)
                                    <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700">+{{ $momGrowth }}% MoM</span>
                                @elseif($momGrowth < 0)
                                    <span class="px-1.5 py-0.5 rounded bg-rose-50 text-rose-700">{{ $momGrowth }}% MoM</span>
                                @else
                                    <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600">0% MoM</span>
                                @endif
                                <span class="text-slate-400">vs {{ number_format($prevVisitorsCount) }} bln lalu</span>
                            </div>
                        </div>
                        <div class="w-11 h-11 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center shrink-0">
                            <i data-lucide="users" class="w-5 h-5"></i>
                        </div>
                    </div>
                </div>

                <!-- KPI 2: Total Tayangan (Page Views) -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Tayangan (Views)</p>
                            <p class="text-2xl font-black text-sky-600 mt-1.5">{{ number_format($monthlyPageViews) }}</p>
                            <p class="text-[11px] text-slate-500 mt-2">
                                Total kumulatif post: <span class="font-bold text-slate-700">{{ number_format($totalPostViews) }}</span>
                            </p>
                        </div>
                        <div class="w-11 h-11 bg-sky-50 text-sky-600 rounded-xl flex items-center justify-center shrink-0">
                            <i data-lucide="eye" class="w-5 h-5"></i>
                        </div>
                    </div>
                </div>

                <!-- KPI 3: Artikel Terbit Bulan Ini -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Artikel Terbit</p>
                            <p class="text-2xl font-black text-emerald-600 mt-1.5">{{ number_format($publishedPosts->count()) }}</p>
                            <div class="mt-2 flex items-center gap-1.5 text-[11px] font-semibold">
                                @if($articlesMomGrowth > 0)
                                    <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700">+{{ $articlesMomGrowth }}%</span>
                                @elseif($articlesMomGrowth < 0)
                                    <span class="px-1.5 py-0.5 rounded bg-rose-50 text-rose-700">{{ $articlesMomGrowth }}%</span>
                                @else
                                    <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600">0%</span>
                                @endif
                                <span class="text-slate-400">vs {{ number_format($prevPublishedCount) }} bln lalu</span>
                            </div>
                        </div>
                        <div class="w-11 h-11 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center shrink-0">
                            <i data-lucide="file-text" class="w-5 h-5"></i>
                        </div>
                    </div>
                </div>

                <!-- KPI 4: Produktivitas Konten -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Produktivitas Konten</p>
                            <p class="text-2xl font-black text-purple-600 mt-1.5">{{ number_format($avgWordCount) }} <span class="text-xs font-semibold text-slate-400">kata/artikel</span></p>
                            <p class="text-[11px] text-slate-500 mt-2">
                                Terbit: <span class="font-bold text-emerald-600">{{ $successPublishCount }}</span> •
                                Draf: <span class="font-bold text-slate-700">{{ $draftArticlesCount }}</span> •
                                Gagal: <span class="font-bold text-rose-600">{{ $failedPublishCount }}</span>
                            </p>
                        </div>
                        <div class="w-11 h-11 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center shrink-0">
                            <i data-lucide="sparkles" class="w-5 h-5"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Grafik Tren Kunjungan (Harian pada Bulan Terpilih) -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900 flex items-center gap-2">
                            <i data-lucide="trending-up" class="w-4 h-4 text-indigo-600"></i>
                            Grafik Tren Kunjungan — {{ $periodLabel }}
                        </h3>
                        <p class="text-xs text-slate-500">Kunjungan harian (Pengunjung &amp; Tayangan) sepanjang bulan {{ $periodLabel }}</p>
                    </div>
                </div>
                <div class="h-64">
                    <canvas id="reportTrafficTrendChart"></canvas>
                </div>
            </div>

            <!-- 3. Daftar Artikel Terbit -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/50">
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900 flex items-center gap-2">
                            <i data-lucide="list-checks" class="w-4 h-4 text-indigo-600"></i>
                            Daftar Artikel Terbit — {{ $periodLabel }}
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Daftar artikel yang diterbitkan pada periode {{ $periodLabel }} dan siap diekspor ke PDF maupun CSV.
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                                <th class="py-3.5 px-4 w-12 text-center">No</th>
                                <th class="py-3.5 px-4">Judul Artikel</th>
                                <th class="py-3.5 px-4">Link Artikel</th>
                                <th class="py-3.5 px-4 whitespace-nowrap">Tanggal Publish</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse($publishedPosts as $index => $post)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3.5 px-4 text-center font-semibold text-slate-400">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="py-3.5 px-4 font-bold text-slate-900 max-w-md">
                                        {{ $post->title }}
                                    </td>
                                    <td class="py-3.5 px-4 max-w-md">
                                        <a href="{{ $post->url }}" target="_blank" rel="noopener noreferrer"
                                           class="text-xs font-mono text-indigo-600 hover:underline break-all inline-flex items-center gap-1">
                                            <span>{{ $post->url }}</span>
                                            <i data-lucide="external-link" class="w-3 h-3 shrink-0"></i>
                                        </a>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap text-xs text-slate-600">
                                        {{ $post->published_at ? $post->published_at->format('d M Y, H:i') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-12 px-5 text-center text-slate-400">
                                        <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                            <i data-lucide="file-text" class="w-6 h-6"></i>
                                        </div>
                                        <p class="font-bold text-slate-700">Belum ada artikel terbit di periode {{ $periodLabel }}</p>
                                        <p class="text-xs text-slate-400 mt-1">Artikel yang diterbitkan atau disinkronkan pada bulan ini akan otomatis tampil di sini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <script src="{{ asset('js/chart.umd.js') }}"></script>
            <script>
                function renderReportTrafficChart() {
                    const ctx = document.getElementById('reportTrafficTrendChart');
                    if (!ctx) return;

                    if (typeof window.Chart === 'undefined') {
                        setTimeout(renderReportTrafficChart, 60);
                        return;
                    }

                    if (window.reportTrafficChartInstance) {
                        window.reportTrafficChartInstance.destroy();
                        window.reportTrafficChartInstance = null;
                    }

                    const trendData = @json($trafficTrend);
                    const visitorsData = trendData.map(item => Number(item.visitors || 0));
                    const viewsData = trendData.map(item => Number(item.views || 0));
                    const maxVal = Math.max(0, ...visitorsData, ...viewsData);

                    window.reportTrafficChartInstance = new window.Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: trendData.map(item => item.label),
                            datasets: [
                                {
                                    label: 'Pengunjung (Visitors)',
                                    data: visitorsData,
                                    backgroundColor: 'rgba(79, 70, 229, 0.85)',
                                    borderRadius: 6,
                                },
                                {
                                    label: 'Tayangan (Views)',
                                    data: viewsData,
                                    backgroundColor: 'rgba(14, 165, 233, 0.75)',
                                    borderRadius: 6,
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'top',
                                    labels: { boxWidth: 12, font: { size: 11 } }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    suggestedMax: maxVal > 0 ? Math.ceil(maxVal * 1.15) : 10,
                                    ticks: { precision: 0, font: { size: 11 } }
                                },
                                x: {
                                    ticks: { font: { size: 11 } }
                                }
                            }
                        }
                    });
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', renderReportTrafficChart);
                } else {
                    renderReportTrafficChart();
                }

                async function savePostGooglePage(postId, selectEl) {
                    const savedBadge = document.getElementById(`page-saved-${postId}`);
                    try {
                        const res = await fetch(`/seo/reports/post-page/${postId}`, {
                            method: 'PATCH',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({ google_page: selectEl.value })
                        });
                        if (res.ok && savedBadge) {
                            savedBadge.classList.remove('hidden');
                            setTimeout(() => savedBadge.classList.add('hidden'), 2000);
                        }
                    } catch (e) {
                        console.error('Failed to save google_page:', e);
                        alert('Gagal menyimpan status Page.');
                    }
                }

                function showAutoCheckStatus(message, type = 'info') {
                    const box = document.getElementById('auto-check-status');
                    if (!box) return;
                    box.className = 'px-5 py-3 text-xs font-medium border-b border-slate-100';
                    if (type === 'error') {
                        box.classList.add('bg-rose-50', 'text-rose-700');
                    } else if (type === 'success') {
                        box.classList.add('bg-emerald-50', 'text-emerald-700');
                    } else {
                        box.classList.add('bg-indigo-50', 'text-indigo-700');
                    }
                    box.textContent = message;
                    box.classList.remove('hidden');
                }

                async function autoCheckPostGooglePage(postId, btnEl = null) {
                    const originalHtml = btnEl ? btnEl.innerHTML : null;
                    if (btnEl) {
                        btnEl.disabled = true;
                        btnEl.innerHTML = '...';
                    }

                    try {
                        const res = await fetch(`/seo/reports/post-page/${postId}/auto-check`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                            }
                        });
                        const data = await res.json();

                        if (!res.ok || !data.success) {
                            showAutoCheckStatus(data.message || 'Gagal melakukan cek otomatis.', 'error');
                            return false;
                        }

                        const selectEl = document.getElementById(`google-page-select-${postId}`);
                        if (selectEl && data.google_page) {
                            selectEl.value = data.google_page;
                        }
                        const savedBadge = document.getElementById(`page-saved-${postId}`);
                        if (savedBadge) {
                            savedBadge.classList.remove('hidden');
                            setTimeout(() => savedBadge.classList.add('hidden'), 2000);
                        }
                        return true;
                    } catch (e) {
                        console.error('Auto check error:', e);
                        showAutoCheckStatus('Terjadi kesalahan jaringan saat cek otomatis.', 'error');
                        return false;
                    } finally {
                        if (btnEl && originalHtml !== null) {
                            btnEl.disabled = false;
                            btnEl.innerHTML = originalHtml;
                        }
                    }
                }

                async function autoCheckAllPosts() {
                    const selects = Array.from(document.querySelectorAll('select[data-post-id]'));
                    if (selects.length === 0) return;

                    const btnAll = document.getElementById('btn-auto-check-all');
                    const btnAllText = document.getElementById('btn-auto-check-all-text');
                    if (btnAll) btnAll.disabled = true;

                    let successCount = 0;
                    for (let i = 0; i < selects.length; i++) {
                        const postId = selects[i].getAttribute('data-post-id');
                        if (btnAllText) btnAllText.textContent = `Memeriksa ${i + 1}/${selects.length}...`;
                        showAutoCheckStatus(`Sedang mengecek posisi Google artikel ${i + 1} dari ${selects.length}...`, 'info');

                        const ok = await autoCheckPostGooglePage(postId, null);
                        if (!ok) {
                            if (btnAll) btnAll.disabled = false;
                            if (btnAllText) btnAllText.textContent = 'Cek Otomatis Semua';
                            return;
                        }
                        successCount++;
                    }

                    showAutoCheckStatus(`Selesai! ${successCount} artikel berhasil diperiksa dan disimpan otomatis.`, 'success');
                    if (btnAll) btnAll.disabled = false;
                    if (btnAllText) btnAllText.textContent = 'Cek Otomatis Semua';
                }
            </script>
        @endif
    </div>
</x-app-layout>
