<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white shadow-xs">
                        <i data-lucide="file-spreadsheet" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="font-extrabold text-xl sm:text-2xl text-slate-900 tracking-tight">
                            Tracking Konten Pengguna
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500">
                            Pantau riwayat artikel yang digenerate dan dipublikasikan seluruh pengguna di berbagai website WordPress.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Export Dropdown Menu (XLSX Table & CSV Format) -->
            <div class="relative inline-block text-left" id="exportDropdownWrapper">
                <button type="button" 
                        onclick="toggleExportDropdown()" 
                        id="btnExportDropdown" 
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold rounded-xl shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    <span>Unduh Laporan</span>
                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-md bg-emerald-700/80 text-emerald-100 uppercase tracking-wider">XLSX / CSV</span>
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 ml-0.5 transition-transform" id="exportChevron"></i>
                </button>

                <!-- Dropdown List Menu (Simple 2 Choices: Excel & CSV Sesuai Filter) -->
                <div id="exportMenu" 
                     class="hidden absolute right-0 mt-2 w-72 origin-top-right rounded-2xl bg-white shadow-xl ring-1 ring-slate-900/10 focus:outline-hidden z-50 p-2 divide-y divide-slate-100 border border-slate-100">
                    
                    <div class="px-3 py-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        Pilih Format Laporan
                    </div>

                    <div class="py-1 space-y-1">
                        <!-- 1. XLSX Option -->
                        <button type="button" 
                                onclick="downloadFilteredReport('xlsx')" 
                                class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-left hover:bg-emerald-50 text-slate-700 hover:text-emerald-800 transition group cursor-pointer">
                            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <p class="font-bold text-xs text-slate-900 group-hover:text-emerald-800">Microsoft Excel</p>
                                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-md bg-emerald-100 text-emerald-800">.XLSX</span>
                                </div>
                                <p class="text-[11px] text-slate-400 truncate">Format tabel rapi & bergaris</p>
                            </div>
                        </button>

                        <!-- 2. CSV Option -->
                        <button type="button" 
                                onclick="downloadFilteredReport('csv')" 
                                class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-left hover:bg-indigo-50 text-slate-700 hover:text-indigo-800 transition group cursor-pointer">
                            <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0">
                                <i data-lucide="file-text" class="w-4 h-4"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <p class="font-bold text-xs text-slate-900 group-hover:text-indigo-800">Comma Separated</p>
                                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-md bg-indigo-100 text-indigo-800">.CSV</span>
                                </div>
                                <p class="text-[11px] text-slate-400 truncate">File teks ringan standar</p>
                            </div>
                        </button>
                    </div>

                    <div class="px-3 py-2 bg-slate-50/70 rounded-b-xl">
                        <p class="text-[10px] text-slate-500 leading-snug">
                            💡 Mengunduh otomatis sesuai data hasil filter saat ini.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <!-- 4 Summary Metric Cards (Cleaned & Neatly Aligned) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Total Articles -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Artikel</p>
                    <p class="text-2xl font-black text-slate-900 mt-1.5 leading-none">{{ number_format($totalArticlesCount) }}</p>
                    <p class="text-[11px] font-medium text-slate-400 mt-2">Seluruh konten tergenerate</p>
                </div>
                <div class="w-11 h-11 bg-indigo-50 border border-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="layers" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- Sudah Terbit -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Sudah Terbit di WP</p>
                    <p class="text-2xl font-black text-emerald-600 mt-1.5 leading-none">{{ number_format($publishedCount) }}</p>
                    <p class="text-[11px] font-medium text-emerald-600 mt-2 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span>{{ $totalArticlesCount > 0 ? round(($publishedCount / $totalArticlesCount) * 100, 1) : 0 }}% terpublikasi</span>
                    </p>
                </div>
                <div class="w-11 h-11 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- Draft di WP -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Draft di WordPress</p>
                    <p class="text-2xl font-black text-amber-600 mt-1.5 leading-none">{{ number_format($draftCount) }}</p>
                    <p class="text-[11px] font-medium text-amber-600 mt-2 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        <span>Draf di admin WP</span>
                    </p>
                </div>
                <div class="w-11 h-11 bg-amber-50 border border-amber-100 text-amber-600 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="file-edit" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- Disimpan di Lokal -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Disimpan di Lokal</p>
                    <p class="text-2xl font-black text-slate-700 mt-1.5 leading-none">{{ number_format($localCount) }}</p>
                    <p class="text-[11px] font-medium text-slate-400 mt-2 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                        <span>Belum ke WordPress</span>
                    </p>
                </div>
                <div class="w-11 h-11 bg-slate-100 border border-slate-200 text-slate-600 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="hard-drive" class="w-5 h-5"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Toolbar (Neatly Structured in 2 Clean Tiers) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs mb-6">
        <form id="contentTrackingFilterForm" action="{{ route('admin.content-tracking.index') }}" method="GET" class="space-y-4">
            
            <!-- Tier 1: Search, Author, Website, Status (4 Equal Columns) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                <!-- Search Input -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Cari Judul / Keyphrase</label>
                    <div class="relative">
                        <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input type="text" 
                               id="titleLiveSearchInput"
                               name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Ketik kata kunci..." 
                               class="w-full pl-9 pr-3 py-2 text-xs text-slate-800 bg-white border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 shadow-2xs">
                    </div>
                </div>

                <!-- Author Filter (Live Search) -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1 flex items-center justify-between">
                        <span>Author</span>
                    </label>
                    <div class="relative">
                        <i data-lucide="user" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                        <input type="text" 
                               id="authorLiveSearchInput"
                               name="author" 
                               value="{{ request('author', optional($authors->firstWhere('id', request('user_id')))->name) }}" 
                               list="authorsDatalist"
                               placeholder="Ketik nama author..." 
                               autocomplete="off"
                               class="w-full pl-9 pr-10 py-2 text-xs text-slate-800 bg-white border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 shadow-2xs transition">
                        <datalist id="authorsDatalist">
                            @foreach($authors as $auth)
                                <option value="{{ $auth->name }}">{{ $auth->email }}</option>
                            @endforeach
                        </datalist>

                        <!-- Clear Button (✕) on the Right Side -->
                        <button type="button" 
                                id="clearAuthorBtn" 
                                onclick="clearAuthorLiveSearch()" 
                                style="right: 0.75rem;"
                                class="{{ empty(request('author')) && empty(request('user_id')) ? 'hidden' : '' }} absolute right-3 top-1/2 -translate-y-1/2 z-10 text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer"
                                title="Hapus pencarian author">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </button>

                        <!-- Loading Spinner on the Right Side -->
                        <div id="authorSearchSpinner" style="right: 0.75rem;" class="hidden absolute right-3 top-1/2 -translate-y-1/2 z-10 text-indigo-600 pointer-events-none">
                            <svg class="animate-spin w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Domain Web Filter (Pilih dari List atau Ketik Sendiri) -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">
                        Domain Web
                    </label>
                    <div class="relative">
                        <i data-lucide="globe" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                        <input type="text" 
                               id="siteLiveSearchInput"
                               name="site" 
                               value="{{ request('site', optional($sites->firstWhere('id', request('site_id')))->name) }}" 
                               list="sitesDatalist"
                               placeholder="Pilih atau ketik domain/nama..." 
                               autocomplete="off"
                               class="w-full pl-9 pr-10 py-2 text-xs text-slate-800 bg-white border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 shadow-2xs transition">
                        <datalist id="sitesDatalist">
                            @foreach($sites as $st)
                                <option value="{{ $st->name }}">{{ preg_replace('#^https?://#', '', rtrim($st->url, '/')) }}</option>
                            @endforeach
                        </datalist>

                        <!-- Clear Button (✕) on the Right Side -->
                        <button type="button" 
                                id="clearSiteBtn" 
                                onclick="clearSiteLiveSearch()" 
                                style="right: 0.75rem;"
                                class="{{ empty(request('site')) && empty(request('site_id')) ? 'hidden' : '' }} absolute right-3 top-1/2 -translate-y-1/2 z-10 text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer"
                                title="Hapus pencarian domain">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </button>

                        <!-- Loading Spinner on the Right Side -->
                        <div id="siteSearchSpinner" style="right: 0.75rem;" class="hidden absolute right-3 top-1/2 -translate-y-1/2 z-10 text-indigo-600 pointer-events-none">
                            <svg class="animate-spin w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Status Publikasi</label>
                    <select name="status" class="w-full py-2 px-3 text-xs text-slate-800 bg-white border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 shadow-2xs">
                        <option value="">Semua Status</option>
                        <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>🟢 Sudah Terbit</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>🟡 Draft di WP</option>
                        <option value="local" {{ request('status') === 'local' ? 'selected' : '' }}>⚪ Disimpan di Lokal</option>
                    </select>
                </div>
            </div>

            <!-- Tier 2: Date Range & Action Buttons (Spacious Layout) -->
            <div class="pt-3 border-t border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3.5">
                <!-- Date Range with Clean Inputs & Presets -->
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mr-1 flex items-center gap-1">
                        <i data-lucide="calendar" class="w-3.5 h-3.5 text-indigo-500"></i>
                        Rentang Waktu:
                    </span>
                    <input type="date" 
                           id="filterStartDate"
                           name="start_date" 
                           value="{{ request('start_date') }}" 
                           class="py-1.5 px-3 text-xs text-slate-800 bg-white border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 shadow-2xs">
                    <span class="text-xs text-slate-400 font-semibold">s/d</span>
                    <input type="date" 
                           id="filterEndDate"
                           name="end_date" 
                           value="{{ request('end_date') }}" 
                           class="py-1.5 px-3 text-xs text-slate-800 bg-white border border-slate-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 shadow-2xs">
                </div>

                <!-- Right Action Buttons -->
                <div class="flex items-center gap-2.5 self-end md:self-auto">
                    <span class="text-xs text-slate-500 font-medium mr-1 hidden sm:inline">
                        Menampilkan <strong>{{ $articles->total() }}</strong> konten
                    </span>

                    @if(request()->hasAny(['search', 'author', 'user_id', 'site', 'site_id', 'status', 'start_date', 'end_date']))
                        <a href="{{ route('admin.content-tracking.index') }}" 
                           class="px-3 py-2 rounded-xl border border-slate-200 text-slate-600 hover:text-slate-900 hover:bg-slate-50 text-xs font-semibold transition">
                            Reset Filter
                        </a>
                    @endif

                    <button type="submit" 
                            class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition shadow-xs flex items-center gap-1.5 cursor-pointer">
                        <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                        <span>Terapkan Filter</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Data Table Container -->
    <div id="contentTableWrapper" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="text-[11px] font-bold text-slate-500 uppercase bg-slate-50/80 border-b border-slate-100">
                    <tr>
                        <!-- Checkbox Select All Column -->
                        <th scope="col" class="px-4 py-3.5 text-center w-10">
                            <input type="checkbox" 
                                   id="selectAllArticles" 
                                   onchange="toggleSelectAllArticles(this.checked)"
                                   class="w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500 cursor-pointer">
                        </th>
                        <th scope="col" class="px-3 py-3.5 text-center w-12">No</th>
                        <th scope="col" class="px-5 py-3.5 min-w-[160px]">Domain Web</th>
                        <th scope="col" class="px-5 py-3.5 min-w-[280px]">Judul Artikel</th>
                        <th scope="col" class="px-5 py-3.5 min-w-[140px]">Waktu Terbit</th>
                        <th scope="col" class="px-5 py-3.5 min-w-[160px]">Author</th>
                        <th scope="col" class="px-4 py-3.5 text-center min-w-[130px]">Status</th>
                        <th scope="col" class="px-4 py-3.5 text-center w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    <!-- Client-Side Instant Empty Row -->
                    <tr id="clientEmptyRow" style="display: none;">
                        <td colspan="8" class="px-6 py-12 text-center text-slate-500">
                            <div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-2">
                                <i data-lucide="inbox" class="w-6 h-6"></i>
                            </div>
                            <h4 class="text-sm font-bold text-slate-800">Tidak Ada Konten Ditemukan</h4>
                            <p class="text-xs text-slate-400 mt-0.5">Tidak ada konten yang cocok dengan author atau filter yang Anda ketik.</p>
                        </td>
                    </tr>

                    @forelse($articles as $index => $article)
                        @php
                            $statusInfo = \App\Http\Controllers\AdminController::resolveArticlePublicationStatus($article);
                            $site = $article->wordpressSite;
                            $author = $article->user;
                        @endphp
                        <tr class="content-row-item hover:bg-slate-50/70 transition-colors group" 
                            data-author="{{ strtolower($author->name ?? '') }} {{ strtolower($author->email ?? '') }}"
                            data-site="{{ strtolower($site->name ?? '') }} {{ strtolower($site->url ?? '') }}"
                            data-search="{{ strtolower($article->title ?? '') }} {{ strtolower($article->focus_keyword ?? '') }}">
                            <!-- Checkbox per Baris -->
                            <td class="px-4 py-3.5 text-center">
                                <input type="checkbox" 
                                       value="{{ $article->id }}" 
                                       onchange="handleRowCheckboxChange()"
                                       class="article-row-checkbox w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500 cursor-pointer">
                            </td>

                            <!-- 1. No -->
                            <td class="px-3 py-3.5 text-center font-bold text-slate-400">
                                {{ $articles->firstItem() + $index }}
                            </td>

                            <!-- 2. Domain Web -->
                            <td class="px-5 py-3.5">
                                @if($site)
                                    <div>
                                        <p class="font-bold text-slate-900 text-xs truncate max-w-[170px]">
                                            {{ $site->name }}
                                        </p>
                                        <a href="{{ $site->url }}" target="_blank" class="text-[11px] text-slate-400 hover:text-indigo-600 transition inline-flex items-center gap-1 truncate max-w-[170px] mt-0.5">
                                            <span>{{ preg_replace('#^https?://#', '', rtrim($site->url, '/')) }}</span>
                                            <i data-lucide="external-link" class="w-2.5 h-2.5"></i>
                                        </a>
                                    </div>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-medium bg-slate-100 text-slate-500 italic">
                                        Draf Mandiri
                                    </span>
                                @endif
                            </td>

                            <!-- 3. Judul Artikel (Neatly aligned, no awkward wrapping) -->
                            <td class="px-5 py-3.5">
                                <div class="flex items-start gap-3">
                                    @if(!empty($article->featured_image_url))
                                        <img src="{{ $article->featured_image_url }}" alt="Thumb" class="w-10 h-10 rounded-xl object-cover border border-slate-200 shadow-2xs shrink-0 mt-0.5">
                                    @else
                                        <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 shrink-0 mt-0.5">
                                            <i data-lucide="file-text" class="w-4 h-4"></i>
                                        </div>
                                    @endif
                                    <div class="min-w-0 flex-1"><!--  -->
                                        <h4 class="font-bold text-slate-900 text-xs leading-snug line-clamp-2" title="{{ $article->title }}">
                                            {{ $article->title }}
                                        </h4>
                                        <div class="flex items-center gap-2 mt-1.5 flex-wrap">
                                            @if($article->focus_keyword)
                                                <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-indigo-700 bg-indigo-50 border border-indigo-100 px-2 py-0.5 rounded-md whitespace-nowrap max-w-[200px] truncate" title="Focus Keyword: {{ $article->focus_keyword }}">
                                                    <i data-lucide="key" class="w-2.5 h-2.5 shrink-0 text-indigo-500"></i>
                                                    <span class="truncate">{{ $article->focus_keyword }}</span>
                                                </span>
                                            @endif
                                            <span class="text-[10px] text-slate-400 whitespace-nowrap">
                                                Dibuat {{ $article->created_at->format('d M Y') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- 4. Waktu Terbit -->
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if(!empty($statusInfo['published_at']))
                                    <div class="flex items-center gap-1.5 font-medium text-slate-800">
                                        <i data-lucide="calendar" class="w-3.5 h-3.5 text-emerald-600 shrink-0"></i>
                                        <span>{{ $statusInfo['published_at'] }}</span>
                                    </div>
                                @else
                                    <span class="text-slate-300 font-bold ml-3">-</span>
                                @endif
                            </td>

                            <!-- 5. Author -->
                            <td class="px-5 py-3.5">
                                @if($author)
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-[11px] shrink-0">
                                            {{ strtoupper(substr($author->name, 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-900 text-xs truncate">{{ $author->name }}</p>
                                            <p class="text-[10px] text-slate-400 truncate">{{ $author->email }}</p>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-slate-400 italic">User Terhapus</span>
                                @endif
                            </td>

                            <!-- 6. Status -->
                            <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold {{ $statusInfo['badge_class'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $statusInfo['dot_class'] }}"></span>
                                    {{ $statusInfo['label'] }}
                                </span>
                            </td>

                            <!-- 7. Aksi -->
                            <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    @if($statusInfo['live_url'])
                                        <a href="{{ $site ? route('seo.tracker.visit_link', ['site_id' => $site->id, 'url' => $statusInfo['live_url']]) : $statusInfo['live_url'] }}" 
                                           target="_blank" 
                                           class="p-1.5 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 transition shadow-2xs" 
                                           title="Buka Post Live di WordPress (Merekam +1 Tayangan)">
                                            <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                        </a>
                                    @endif

                                    <!-- Quick Preview Modal Button -->
                                    <button type="button" 
                                            onclick="openArticlePreviewModal({{ json_encode([
                                                'title' => $article->title,
                                                'focus_keyword' => $article->focus_keyword,
                                                'author' => $author->name ?? 'User',
                                                'site' => $site->name ?? 'Draf Mandiri',
                                                'created_at' => $article->created_at->format('d M Y, H:i'),
                                                'status' => $statusInfo['label'],
                                                'content_snippet' => Str::limit(strip_tags($article->content), 400),
                                            ]) }})"
                                            class="p-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 transition shadow-2xs cursor-pointer" 
                                            title="Pratinjau Cuplikan Artikel">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-slate-500">
                                <div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-2">
                                    <i data-lucide="inbox" class="w-6 h-6"></i>
                                </div>
                                <h4 class="text-sm font-bold text-slate-800">Tidak Ada Konten Ditemukan</h4>
                                <p class="text-xs text-slate-400 mt-0.5">Coba sesuaikan filter atau rentang tanggal pencarian Anda.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Links -->
        @if($articles->hasPages())
            <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $articles->links() }}
            </div>
        @endif
    </div>

    <!-- Floating Bulk Export Bar (Slides in when checkboxes are checked) -->
    <div id="bulkExportBar" class="fixed bottom-6 inset-x-0 mx-auto w-fit max-w-xl z-40 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none">
        <div class="bg-slate-900/95 backdrop-blur-md text-white px-5 py-3 rounded-2xl shadow-2xl border border-slate-700 flex items-center gap-3.5 pointer-events-auto">
            <div class="flex items-center gap-2 pr-3 border-r border-slate-700">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="text-xs font-semibold text-slate-200">
                    <strong id="selectedExportCount" class="text-white font-bold text-sm">0</strong> konten dipilih
                </span>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" 
                        onclick="deselectAllArticles()" 
                        class="px-2.5 py-1.5 text-xs text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition font-medium cursor-pointer">
                    Batal
                </button>
                <button type="button" 
                        onclick="submitSelectedExport('xlsx')" 
                        class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-md hover:shadow-lg cursor-pointer">
                    <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i>
                    <span>Unduh Tabel Excel (.XLSX)</span>
                </button>
                <button type="button" 
                        onclick="submitSelectedExport('csv')" 
                        class="px-3 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white rounded-xl text-xs font-medium transition flex items-center gap-1.5 cursor-pointer">
                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                    <span>CSV</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Hidden Form for Selective Export (Supports both XLSX & CSV) -->
    <form id="selectiveExportForm" action="{{ route('admin.content-tracking.export-xlsx') }}" method="POST" class="hidden">
        @csrf
        <div id="selectiveExportInputs"></div>
    </form>

    <!-- Article Preview Modal -->
    <div id="articlePreviewModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-modal="true">
        <div onclick="closeArticlePreviewModal()" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-xl bg-white rounded-2xl shadow-2xl p-6 border border-slate-100">
                <button type="button" onclick="closeArticlePreviewModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>

                <div class="flex items-center gap-2 mb-3">
                    <span id="modalArticleStatus" class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700"></span>
                    <span id="modalArticleSite" class="text-xs text-slate-500 font-medium"></span>
                </div>

                <h3 id="modalArticleTitle" class="text-base font-bold text-slate-900 leading-snug"></h3>
                <p id="modalArticleMeta" class="text-xs text-slate-400 mt-1 mb-4"></p>

                <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 text-xs text-slate-600 leading-relaxed max-h-60 overflow-y-auto" id="modalArticleSnippet"></div>

                <div class="mt-5 text-right">
                    <button type="button" onclick="closeArticlePreviewModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Engines for Dropdown, Checkbox & Bulk Actions -->
    <script>
        // 1. Export Dropdown Menu Toggle
        function toggleExportDropdown() {
            const menu = document.getElementById('exportMenu');
            const chevron = document.getElementById('exportChevron');
            if (menu) {
                const isHidden = menu.classList.toggle('hidden');
                if (chevron) {
                    chevron.style.transform = isHidden ? 'rotate(0deg)' : 'rotate(180deg)';
                }
            }
        }

        // Close dropdown when clicked outside
        document.addEventListener('click', function(e) {
            const wrapper = document.getElementById('exportDropdownWrapper');
            const menu = document.getElementById('exportMenu');
            const chevron = document.getElementById('exportChevron');
            if (wrapper && !wrapper.contains(e.target) && menu && !menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
                if (chevron) chevron.style.transform = 'rotate(0deg)';
            }
        });

        // 2. Checkbox List & Floating Action Bar Logic
        function handleRowCheckboxChange() {
            const allCheckboxes = document.querySelectorAll('.article-row-checkbox');
            const checkedBoxes = document.querySelectorAll('.article-row-checkbox:checked');
            const selectAll = document.getElementById('selectAllArticles');
            const bulkBar = document.getElementById('bulkExportBar');
            const countText = document.getElementById('selectedExportCount');
            const btnXlsx = document.getElementById('btnDropdownExportSelectedXlsx');
            const btnCsv = document.getElementById('btnDropdownExportSelectedCsv');

            const count = checkedBoxes.length;

            if (countText) countText.textContent = count;

            if (selectAll) {
                selectAll.checked = (allCheckboxes.length > 0 && count === allCheckboxes.length);
                selectAll.indeterminate = (count > 0 && count < allCheckboxes.length);
            }

            // Sync with Floating Action Bar
            if (bulkBar) {
                if (count > 0) {
                    bulkBar.classList.remove('translate-y-24', 'opacity-0', 'pointer-events-none');
                    bulkBar.classList.add('translate-y-0', 'opacity-100');
                } else {
                    bulkBar.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none');
                    bulkBar.classList.remove('translate-y-0', 'opacity-100');
                }
            }

            // Sync with Dropdown option buttons
            if (btnXlsx) {
                btnXlsx.disabled = (count === 0);
                if (count > 0) {
                    btnXlsx.className = "w-full text-center px-2 py-2 text-xs text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl font-bold transition flex items-center justify-center gap-1.5 cursor-pointer shadow-xs";
                    btnXlsx.innerHTML = `<i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i> <span>XLSX (${count})</span>`;
                } else {
                    btnXlsx.className = "w-full text-center px-2 py-2 text-xs text-slate-400 bg-slate-50 rounded-xl font-bold cursor-not-allowed transition flex items-center justify-center gap-1.5";
                    btnXlsx.innerHTML = `<i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i> <span>Pilihan (.XLSX)</span>`;
                }
            }

            if (btnCsv) {
                btnCsv.disabled = (count === 0);
                if (count > 0) {
                    btnCsv.className = "w-full text-center px-2 py-2 text-xs text-slate-700 hover:bg-slate-200 bg-slate-100 rounded-xl font-semibold transition flex items-center justify-center gap-1.5 cursor-pointer";
                    btnCsv.innerHTML = `<i data-lucide="file-text" class="w-3.5 h-3.5"></i> <span>CSV (${count})</span>`;
                } else {
                    btnCsv.className = "w-full text-center px-2 py-2 text-xs text-slate-400 bg-slate-50 rounded-xl font-semibold cursor-not-allowed transition flex items-center justify-center gap-1.5";
                    btnCsv.innerHTML = `<i data-lucide="file-text" class="w-3.5 h-3.5"></i> <span>Pilihan (.CSV)</span>`;
                }
            }

            if (window.lucide) {
                lucide.createIcons();
            }
        }

        function toggleSelectAllArticles(checked) {
            document.querySelectorAll('.article-row-checkbox').forEach(cb => {
                cb.checked = checked;
            });
            handleRowCheckboxChange();
        }

        function deselectAllArticles() {
            toggleSelectAllArticles(false);
        }

        // 3. Submit Selected Checkboxes for Export (Supports XLSX and CSV)
        function submitSelectedExport(format = 'xlsx') {
            const checkedBoxes = document.querySelectorAll('.article-row-checkbox:checked');
            if (checkedBoxes.length === 0) {
                alert('Silakan centang minimal satu artikel untuk diekspor.');
                return;
            }

            const form = document.getElementById('selectiveExportForm');
            const container = document.getElementById('selectiveExportInputs');
            if (!form || !container) return;

            // Direct to correct endpoint
            if (format === 'csv') {
                form.action = "{{ route('admin.content-tracking.export') }}";
            } else {
                form.action = "{{ route('admin.content-tracking.export-xlsx') }}";
            }

            container.innerHTML = '';
            checkedBoxes.forEach(cb => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'article_ids[]';
                input.value = cb.value;
                container.appendChild(input);
            });

            form.submit();
        }

        // 4. Article Preview Modal
        function openArticlePreviewModal(data) {
            document.getElementById('modalArticleTitle').textContent = data.title;
            document.getElementById('modalArticleStatus').textContent = data.status;
            document.getElementById('modalArticleSite').textContent = 'Target: ' + data.site;
            document.getElementById('modalArticleMeta').textContent = 'Author: ' + data.author + ' • Dibuat: ' + data.created_at;
            document.getElementById('modalArticleSnippet').textContent = data.content_snippet;

            const modal = document.getElementById('articlePreviewModal');
            if (modal) modal.classList.remove('hidden');
        }

        function closeArticlePreviewModal() {
            const modal = document.getElementById('articlePreviewModal');
            if (modal) modal.classList.add('hidden');
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeArticlePreviewModal();
        });

        // 6. Simple Export Download Function (Follows active filters / displayed data)
        function downloadFilteredReport(format) {
            const filterForm = document.getElementById('contentTrackingFilterForm');
            const checkedBoxes = document.querySelectorAll('.article-row-checkbox:checked');
            
            const params = new URLSearchParams();

            if (filterForm) {
                const formData = new FormData(filterForm);
                for (const [key, value] of formData.entries()) {
                    if (value && value.trim() !== '') {
                        params.append(key, value.trim());
                    }
                }
            }

            params.set('scope', 'filtered');

            // If specific articles are checked, pass their IDs
            if (checkedBoxes.length > 0) {
                checkedBoxes.forEach(cb => {
                    params.append('article_ids[]', cb.value);
                });
            }

            const endpoint = format === 'xlsx' 
                ? "{{ route('admin.content-tracking.export-xlsx') }}" 
                : "{{ route('admin.content-tracking.export') }}";

            window.location.href = `${endpoint}?${params.toString()}`;
            
            // Close dropdown
            const menu = document.getElementById('exportMenu');
            const chevron = document.getElementById('exportChevron');
            if (menu) menu.classList.add('hidden');
            if (chevron) chevron.style.transform = 'rotate(0deg)';
        }

        // 7. Author & Domain Web Live Search & Realtime Filtering
        const authorInput = document.getElementById('authorLiveSearchInput');
        const siteInput = document.getElementById('siteLiveSearchInput');
        const titleSearchInput = document.getElementById('titleLiveSearchInput');
        const clearAuthorBtn = document.getElementById('clearAuthorBtn');
        const clearSiteBtn = document.getElementById('clearSiteBtn');
        const authorSpinner = document.getElementById('authorSearchSpinner');
        const siteSpinner = document.getElementById('siteSearchSpinner');
        let contentSearchDebounce = null;

        if (authorInput) {
            authorInput.addEventListener('input', function(e) {
                const keyword = this.value.trim();

                if (clearAuthorBtn) {
                    if (keyword.length > 0) {
                        clearAuthorBtn.classList.remove('hidden');
                    } else {
                        clearAuthorBtn.classList.add('hidden');
                    }
                }

                filterContentRowsInstant();

                clearTimeout(contentSearchDebounce);
                contentSearchDebounce = setTimeout(() => {
                    fetchFilteredContent();
                }, 350);
            });
        }

        if (siteInput) {
            siteInput.addEventListener('input', function(e) {
                const keyword = this.value.trim();

                if (clearSiteBtn) {
                    if (keyword.length > 0) {
                        clearSiteBtn.classList.remove('hidden');
                    } else {
                        clearSiteBtn.classList.add('hidden');
                    }
                }

                filterContentRowsInstant();

                clearTimeout(contentSearchDebounce);
                contentSearchDebounce = setTimeout(() => {
                    fetchFilteredContent();
                }, 350);
            });
        }

        if (titleSearchInput) {
            titleSearchInput.addEventListener('input', function(e) {
                clearTimeout(contentSearchDebounce);
                contentSearchDebounce = setTimeout(() => {
                    fetchFilteredContent();
                }, 350);
            });
        }

        // Auto-refresh when dropdown filters change
        document.querySelectorAll('#contentTrackingFilterForm select, #contentTrackingFilterForm input[type="date"]').forEach(el => {
            el.addEventListener('change', () => {
                fetchFilteredContent();
            });
        });

        function filterContentRowsInstant() {
            const authorKeyword = (authorInput ? authorInput.value.trim().toLowerCase() : '');
            const siteKeyword = (siteInput ? siteInput.value.trim().toLowerCase() : '');
            const rows = document.querySelectorAll('.content-row-item');
            let hasVisible = false;

            rows.forEach(row => {
                const authorData = (row.getAttribute('data-author') || '').toLowerCase();
                const siteData = (row.getAttribute('data-site') || '').toLowerCase();

                const matchesAuthor = !authorKeyword || authorData.includes(authorKeyword);
                const matchesSite = !siteKeyword || siteData.includes(siteKeyword);

                if (matchesAuthor && matchesSite) {
                    row.style.display = '';
                    hasVisible = true;
                } else {
                    row.style.display = 'none';
                }
            });

            const emptyRow = document.getElementById('clientEmptyRow');
            if (emptyRow) {
                emptyRow.style.display = (!hasVisible && (authorKeyword !== '' || siteKeyword !== '')) ? '' : 'none';
            }
        }

        async function fetchFilteredContent() {
            if (authorSpinner) authorSpinner.classList.remove('hidden');
            if (siteSpinner) siteSpinner.classList.remove('hidden');
            if (clearAuthorBtn) clearAuthorBtn.classList.add('hidden');
            if (clearSiteBtn) clearSiteBtn.classList.add('hidden');

            const filterForm = document.getElementById('contentTrackingFilterForm');
            if (!filterForm) return;

            const formData = new FormData(filterForm);
            const params = new URLSearchParams();

            for (const [key, value] of formData.entries()) {
                if (value && value.trim() !== '') {
                    params.append(key, value.trim());
                }
            }

            const url = new URL("{{ route('admin.content-tracking.index') }}", window.location.origin);
            url.search = params.toString();

            try {
                const response = await fetch(url.toString(), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    }
                });

                if (response.ok) {
                    const htmlText = await response.text();
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(htmlText, 'text/html');
                    const newTableWrapper = doc.getElementById('contentTableWrapper');

                    if (newTableWrapper) {
                        const currentWrapper = document.getElementById('contentTableWrapper');
                        if (currentWrapper) {
                            currentWrapper.innerHTML = newTableWrapper.innerHTML;
                            if (window.lucide) lucide.createIcons();
                            if (typeof updateExportSelectionBar === 'function') {
                                updateExportSelectionBar();
                            }
                        }
                    }

                    // Update browser address bar without page reload
                    window.history.replaceState({}, '', url.toString());
                }
            } catch (err) {
                console.error('Failed to live search content tracking:', err);
            } finally {
                if (authorSpinner) authorSpinner.classList.add('hidden');
                if (siteSpinner) siteSpinner.classList.add('hidden');
                if (clearAuthorBtn && authorInput && authorInput.value.length > 0) {
                    clearAuthorBtn.classList.remove('hidden');
                }
                if (clearSiteBtn && siteInput && siteInput.value.length > 0) {
                    clearSiteBtn.classList.remove('hidden');
                }
            }
        }

        function clearAuthorLiveSearch() {
            if (authorInput) {
                authorInput.value = '';
                authorInput.focus();
                if (clearAuthorBtn) clearAuthorBtn.classList.add('hidden');
                filterContentRowsInstant();
                fetchFilteredContent();
            }
        }

        function clearSiteLiveSearch() {
            if (siteInput) {
                siteInput.value = '';
                siteInput.focus();
                if (clearSiteBtn) clearSiteBtn.classList.add('hidden');
                filterContentRowsInstant();
                fetchFilteredContent();
            }
        }
    </script>
</x-app-layout>
