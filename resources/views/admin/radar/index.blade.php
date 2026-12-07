<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white shadow-xs shrink-0">
                    <i data-lucide="globe" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="font-extrabold text-xl sm:text-2xl text-slate-900 tracking-tight">
                        Daftar Website
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500">
                        Pusat pemantauan koneksi WordPress & Google Blogger, uji radar, dan Domain Blacklist
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button"
                        onclick="window.dispatchEvent(new CustomEvent('open-modal', { detail: 'add-blacklist-modal' }))"
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-bold rounded-xl shadow-sm hover:shadow-md transition-all cursor-pointer">
                    <i data-lucide="shield-plus" class="w-4 h-4"></i>
                    <span>+ Blokir Manual</span>
                </button>
                <button type="button"
                        onclick="triggerBulkPing()"
                        id="btnBulkPingAll"
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-bold rounded-xl shadow-sm hover:shadow-md transition-all cursor-pointer">
                    <i data-lucide="zap" class="w-4 h-4 text-amber-300" id="bulkPingIcon"></i>
                    <span id="bulkPingText">Pindai Semua WP</span>
                </button>
            </div>
        </div>
    </x-slot>

    <!-- Session Feedback -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-3">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-3">
                <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                <span class="font-medium">{{ $errors->first() }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    @endif

    <!-- Global Progress Bar for Bulk Ping (Hidden by default) -->
    <div id="bulkPingProgressWrapper" class="hidden mb-6 bg-white p-4 rounded-2xl border border-indigo-200 shadow-md">
        <div class="flex items-center justify-between text-xs font-bold text-slate-700 mb-2">
            <span class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-indigo-600 animate-ping"></span>
                <span id="bulkPingProgressLabel">Sedang memindai koneksi seluruh website WordPress...</span>
            </span>
            <span id="bulkPingProgressPercent" class="text-indigo-600">0%</span>
        </div>
        <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
            <div id="bulkPingProgressBar" class="bg-gradient-to-r from-indigo-500 to-purple-600 h-2.5 rounded-full transition-all duration-300" style="width: 0%"></div>
        </div>
    </div>

    <!-- 4 KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Website Terkait</p>
                    <p class="text-2xl font-black text-slate-900 mt-1.5 leading-none" id="kpiTotalSites">{{ number_format($totalSites) }}</p>
                    <p class="text-[11px] font-medium text-slate-500 mt-2">WordPress & Google Blogger</p>
                </div>
                <div class="w-11 h-11 bg-blue-50 border border-blue-100 text-blue-600 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="globe" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Website Aktif</p>
                    <p class="text-2xl font-black text-emerald-600 mt-1.5 leading-none" id="kpiActiveCount">{{ number_format($activeCount) }}</p>
                    <p class="text-[11px] font-medium text-emerald-600 mt-2 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span id="kpiHealthPercentage">{{ $healthPercentage }}% kesehatan sistem</span>
                    </p>
                </div>
                <div class="w-11 h-11 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Bermasalah / Timeout</p>
                    <p class="text-2xl font-black text-amber-600 mt-1.5 leading-none" id="kpiErrorCount">{{ number_format($errorCount + $unreachableCount) }}</p>
                    <p class="text-[11px] font-medium text-amber-600 mt-2">
                        Error: <span id="kpiErrorOnly">{{ $errorCount }}</span> • Timeout: <span id="kpiUnreachableCount">{{ $unreachableCount }}</span>
                    </p>
                </div>
                <div class="w-11 h-11 bg-amber-50 border border-amber-100 text-amber-600 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="wifi-off" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Domain / IP Blacklist</p>
                    <p class="text-2xl font-black text-rose-600 mt-1.5 leading-none">{{ number_format($totalBlacklisted) }}</p>
                    <p class="text-[11px] font-medium text-rose-600 mt-2">
                        {{ number_format($blockedAttemptsCount) }} percobaan diblokir
                    </p>
                </div>
                <div class="w-11 h-11 bg-rose-50 border border-rose-100 text-rose-600 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="ban" class="w-5 h-5"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Tabbed Container -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
        <!-- Tabs + Live Search & Filters -->
        <div class="p-4 sm:p-5 border-b border-slate-200/80 bg-slate-50/50 space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <!-- Tabs -->
                <div class="inline-flex items-center p-1 bg-slate-200/70 rounded-xl w-fit">
                    <a href="{{ route('admin.radar.index', array_filter(['tab' => 'sites', 'search' => request('search')])) }}"
                       class="px-4 py-2 rounded-lg text-xs font-bold transition-all flex items-center gap-2 {{ $tab !== 'blacklist' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        <i data-lucide="globe" class="w-3.5 h-3.5"></i>
                        <span>Website & Blog Terkait</span>
                        <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold {{ $tab !== 'blacklist' ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-300/70 text-slate-700' }}">
                            {{ $totalSites }}
                        </span>
                    </a>
                    <a href="{{ route('admin.radar.index', array_filter(['tab' => 'blacklist', 'search' => request('search')])) }}"
                       class="px-4 py-2 rounded-lg text-xs font-bold transition-all flex items-center gap-2 {{ $tab === 'blacklist' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        <i data-lucide="ban" class="w-3.5 h-3.5"></i>
                        <span>Daftar Blacklist</span>
                        <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold {{ $tab === 'blacklist' ? 'bg-rose-100 text-rose-700' : 'bg-slate-300/70 text-slate-700' }}">
                            {{ $totalBlacklisted }}
                        </span>
                    </a>
                </div>

                <!-- Live Search -->
                <form method="GET" action="{{ route('admin.radar.index') }}" class="flex-1 max-w-md flex items-center gap-2">
                    <input type="hidden" name="tab" value="{{ $tab }}">
                    @if(request('platform')) <input type="hidden" name="platform" value="{{ request('platform') }}"> @endif
                    @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
                    @if(request('user_id')) <input type="hidden" name="user_id" value="{{ request('user_id') }}"> @endif

                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="search" class="w-4 h-4 text-slate-400"></i>
                        </div>
                        <input type="text"
                               id="daftar-website-search"
                               name="search"
                               value="{{ request('search') }}"
                               oninput="filterDaftarWebsiteRows(this.value)"
                               autocomplete="off"
                               placeholder="{{ $tab === 'blacklist' ? 'Live search domain, IP, atau alasan...' : 'Live search nama web, URL, platform, atau pemilik...' }}"
                               class="w-full pl-9 pr-8 py-2 text-xs bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                        <button type="button"
                                id="daftar-website-clear"
                                onclick="clearDaftarWebsiteSearch()"
                                class="{{ request('search') ? '' : 'hidden' }} absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                                title="Bersihkan pencarian">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>

                    @if(request()->hasAny(['search', 'platform', 'status', 'user_id']))
                        <a href="{{ route('admin.radar.index', ['tab' => $tab]) }}"
                           class="px-3 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white border border-slate-200 rounded-xl">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            @if($tab !== 'blacklist')
                <!-- Additional Filters for Connected Sites -->
                <form method="GET" action="{{ route('admin.radar.index') }}" class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-10 gap-3 pt-2 border-t border-slate-200/70">
                    <input type="hidden" name="tab" value="sites">
                    @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif

                    <div class="lg:col-span-3">
                        <select name="platform" onchange="this.form.submit()" class="w-full py-2 px-3 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                            <option value="">Semua Platform</option>
                            <option value="wordpress" {{ request('platform') === 'wordpress' ? 'selected' : '' }}>WordPress</option>
                            <option value="blogger" {{ request('platform') === 'blogger' ? 'selected' : '' }}>Google Blogger</option>
                        </select>
                    </div>

                    <div class="lg:col-span-3">
                        <select name="status" onchange="this.form.submit()" class="w-full py-2 px-3 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                            <option value="">Semua Status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active / Terhubung</option>
                            <option value="error" {{ request('status') === 'error' ? 'selected' : '' }}>Kredensial Error</option>
                            <option value="unreachable" {{ request('status') === 'unreachable' ? 'selected' : '' }}>Unreachable / Timeout</option>
                        </select>
                    </div>

                    <div class="lg:col-span-4">
                        <select name="user_id" onchange="this.form.submit()" class="w-full py-2 px-3 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                            <option value="">Semua Pemilik</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>
            @endif
        </div>

        @if($tab !== 'blacklist')
            <!-- Tab 1: Unified WordPress & Blogger Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs sm:text-sm">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-200/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-4 w-10 text-center">
                                <input type="checkbox" id="selectAllSites" onchange="toggleSelectAllSites(this.checked)" class="rounded-md border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                            </th>
                            <th class="py-3.5 px-4">Website & URL</th>
                            <th class="py-3.5 px-4">Platform</th>
                            <th class="py-3.5 px-4">Pemilik</th>
                            <th class="py-3.5 px-4 text-center">Status</th>
                            <th class="py-3.5 px-4 text-center">Cek Terakhir</th>
                            <th class="py-3.5 px-4 text-center">Publikasi</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($connectedSites as $site)
                            <tr data-search-row
                                data-search-text="{{ strtolower($site->name . ' ' . $site->url . ' ' . ($site->user->name ?? '') . ' ' . ($site->user->email ?? '') . ' ' . $site->platform) }}"
                                class="hover:bg-slate-50/60 transition-colors site-row"
                                id="site-row-{{ $site->platform }}-{{ $site->id }}">
                                <!-- Checkbox (WordPress only for bulk ping) -->
                                <td class="py-3.5 px-4 text-center">
                                    @if($site->platform === 'wordpress')
                                        <input type="checkbox"
                                               value="{{ $site->id }}"
                                               class="site-checkbox rounded-md border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer"
                                               onchange="handleSiteCheckboxChange()">
                                    @else
                                        <span class="text-slate-300" title="Bulk ping hanya untuk WordPress">-</span>
                                    @endif
                                </td>

                                <!-- Website & URL -->
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        @if($site->favicon_url)
                                            <img src="{{ $site->favicon_url }}" alt="Favicon" class="w-7 h-7 rounded-lg p-0.5 bg-white border border-slate-200 shrink-0 object-contain">
                                        @else
                                            <div class="w-7 h-7 rounded-lg bg-orange-50 border border-orange-200 text-orange-600 flex items-center justify-center shrink-0">
                                                <i data-lucide="book-open" class="w-3.5 h-3.5"></i>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-900 leading-snug truncate">{{ $site->name }}</p>
                                            <a href="{{ $site->url }}" target="_blank" rel="noopener noreferrer" class="text-xs text-indigo-600 hover:text-indigo-800 flex items-center gap-1 truncate font-mono">
                                                <span class="truncate">{{ $site->url }}</span>
                                                <i data-lucide="external-link" class="w-3 h-3 shrink-0"></i>
                                            </a>
                                        </div>
                                    </div>
                                </td>

                                <!-- Platform -->
                                <td class="py-3.5 px-4">
                                    @if($site->platform === 'wordpress')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 border border-sky-200/70 font-semibold text-[11px]">
                                            <i data-lucide="globe" class="w-3 h-3"></i>
                                            WordPress
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-orange-50 text-orange-700 border border-orange-200/70 font-semibold text-[11px]">
                                            <i data-lucide="book-open" class="w-3 h-3"></i>
                                            Blogger
                                        </span>
                                    @endif
                                </td>

                                <!-- Pemilik -->
                                <td class="py-3.5 px-4">
                                    @if($site->user)
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-md bg-indigo-50 text-indigo-700 text-[10px] font-bold flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($site->user->name, 0, 1)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-slate-900 text-xs truncate">{{ $site->user->name }}</p>
                                                <p class="text-[11px] text-slate-400 truncate">{{ $site->user->email }}</p>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400 italic">User Terhapus</span>
                                    @endif
                                </td>

                                <!-- Status -->
                                <td class="py-3.5 px-4 text-center" id="{{ $site->platform === 'wordpress' ? 'status-cell-' . $site->id : 'blogger-status-' . $site->id }}">
                                    @if(in_array($site->status, ['active', 'connected'], true))
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <span>Terhubung</span>
                                        </span>
                                    @elseif($site->status === 'error')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            <span>Kredensial Error</span>
                                        </span>
                                    @elseif($site->status === 'unreachable')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            <span>Unreachable</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            <span>{{ ucfirst($site->status ?? 'unknown') }}</span>
                                        </span>
                                    @endif
                                </td>

                                <!-- Cek Terakhir -->
                                <td class="py-3.5 px-4 text-center text-xs text-slate-500" id="{{ $site->platform === 'wordpress' ? 'checked-cell-' . $site->id : 'blogger-checked-' . $site->id }}">
                                    @if($site->last_checked_at)
                                        <span class="font-medium text-slate-700">{{ $site->last_checked_at->format('d M Y, H:i') }}</span>
                                        <span class="block text-[10px] text-slate-400">{{ $site->last_checked_at->diffForHumans() }}</span>
                                    @else
                                        <span class="text-slate-400 italic">{{ $site->platform === 'wordpress' ? 'Belum pernah di-ping' : 'OAuth Google' }}</span>
                                    @endif
                                </td>

                                <!-- Total Publikasi -->
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-bold text-xs">
                                        {{ $site->publishes_count }} post
                                    </span>
                                </td>

                                <!-- Aksi: Ping + Blacklist -->
                                <td class="py-3.5 px-4 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        @if($site->platform === 'wordpress')
                                            <button type="button"
                                                    onclick="pingSingleSite({{ $site->id }}, this)"
                                                    id="btn-ping-{{ $site->id }}"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-white hover:bg-indigo-50 text-indigo-700 hover:text-indigo-800 border border-indigo-200 hover:border-indigo-300 rounded-lg text-[11px] font-bold shadow-2xs transition cursor-pointer">
                                                <i data-lucide="zap" class="w-3.5 h-3.5 text-indigo-600"></i>
                                                <span>Ping</span>
                                            </button>
                                        @endif

                                        <button type="button"
                                                onclick='openBlacklistSiteModal(@json($site->platform), {{ $site->id }}, @json($site->name), @json($site->url))'
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-rose-600 rounded-lg text-[11px] font-bold transition-colors cursor-pointer">
                                            <i data-lucide="ban" class="w-3.5 h-3.5"></i>
                                            <span>Blacklist</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 text-center text-slate-400">
                                    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                        <i data-lucide="globe" class="w-6 h-6"></i>
                                    </div>
                                    <h4 class="text-sm font-bold text-slate-800">Tidak Ada Website Ditemukan</h4>
                                    <p class="text-xs text-slate-400 mt-0.5">Website WordPress dan Google Blogger yang dikaitkan user akan tampil di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                        <tr id="live-search-empty" class="hidden">
                            <td colspan="8" class="py-10 px-5 text-center text-slate-500">
                                <p class="font-semibold text-slate-700">Tidak ada hasil yang cocok</p>
                                <p class="text-[11px] text-slate-400 mt-1">Coba ubah kata kunci pencarian Anda.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @else
            <!-- Tab 2: Blacklisted Domains / IPs -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-5">Domain / IP</th>
                            <th class="py-3.5 px-5">Alasan</th>
                            <th class="py-3.5 px-5">Diblokir Oleh</th>
                            <th class="py-3.5 px-5">Waktu</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($blacklists as $item)
                            <tr data-search-row
                                data-search-text="{{ strtolower($item->domain_or_ip . ' ' . ($item->reason ?? '') . ' ' . ($item->blockedByUser->name ?? 'System')) }}"
                                class="hover:bg-slate-50/70 transition-colors">
                                <td class="py-3.5 px-5 font-mono font-bold text-rose-700">
                                    {{ $item->domain_or_ip }}
                                </td>
                                <td class="py-3.5 px-5 text-slate-600">
                                    {{ $item->reason ?? '-' }}
                                </td>
                                <td class="py-3.5 px-5 text-slate-700 font-medium">
                                    {{ $item->blockedByUser->name ?? 'System' }}
                                </td>
                                <td class="py-3.5 px-5 text-slate-500">
                                    {{ $item->created_at?->diffForHumans() ?? '-' }}
                                </td>
                                <td class="py-3.5 px-5 text-right">
                                    <form method="POST" action="{{ route('admin.security-guard.destroy', $item) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('Buka blokir untuk {{ $item->domain_or_ip }}?')"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200 hover:border-emerald-600 rounded-lg font-semibold text-[11px] transition-colors cursor-pointer">
                                            <i data-lucide="unlock" class="w-3.5 h-3.5"></i>
                                            <span>Buka Blokir</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 px-5 text-center text-slate-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                                            <i data-lucide="shield-check" class="w-6 h-6"></i>
                                        </div>
                                        <p class="font-semibold text-slate-700">Belum ada domain atau IP yang diblokir</p>
                                        <p class="text-[11px] text-slate-400 mt-1">Gunakan tombol Blacklist pada website terkait atau "+ Blokir Manual" untuk menambahkan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        <tr id="live-search-empty" class="hidden">
                            <td colspan="5" class="py-10 px-5 text-center text-slate-500">
                                <p class="font-semibold text-slate-700">Tidak ada hasil yang cocok</p>
                                <p class="text-[11px] text-slate-400 mt-1">Coba ubah kata kunci pencarian Anda.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            @if($blacklists->hasPages())
                <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $blacklists->links() }}
                </div>
            @endif
        @endif
    </div>

    <!-- Modal: Blacklist & Unbind Connected Site -->
    <x-modal name="blacklist-site-modal" focusable>
        <form method="POST" action="{{ route('admin.security-guard.blacklist-site') }}" class="p-6">
            @csrf
            <input type="hidden" name="platform" id="blacklist_site_platform">
            <input type="hidden" name="site_id" id="blacklist_site_id">

            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                    <i data-lucide="ban" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-base">Blacklist & Unbind Website</h3>
                    <p class="text-xs text-slate-500">Tindakan ini akan memutus tautan website dari akun pengguna dan memblokir domainnya.</p>
                </div>
            </div>

            <div class="mb-4 p-3.5 rounded-xl bg-rose-50/70 border border-rose-200/80">
                <div class="text-xs font-bold text-slate-900" id="blacklist_site_name">-</div>
                <div class="text-[11px] font-mono text-rose-700 break-all mt-0.5" id="blacklist_site_url">-</div>
            </div>

            <div>
                <label for="blacklist_site_reason" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Alasan Blacklist (Opsional)
                </label>
                <input type="text"
                       id="blacklist_site_reason"
                       name="reason"
                       placeholder="Contoh: Konten spam / pelanggaran kebijakan platform"
                       class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500">
            </div>

            <div class="mt-6 flex items-center justify-end gap-2.5 pt-4 border-t border-slate-100">
                <button type="button"
                        onclick="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'blacklist-site-modal' }))"
                        class="px-4 py-2 border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-semibold rounded-xl transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-md transition-colors flex items-center gap-1.5 cursor-pointer">
                    <i data-lucide="ban" class="w-4 h-4"></i>
                    <span>Blacklist & Unbind</span>
                </button>
            </div>
        </form>
    </x-modal>

    <!-- Modal: Tambah Domain / IP ke Blacklist Manual -->
    <x-modal name="add-blacklist-modal" focusable>
        <form method="POST" action="{{ route('admin.security-guard.store') }}" class="p-6">
            @csrf

            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                    <i data-lucide="shield-alert" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-base">Blokir Domain atau IP</h3>
                    <p class="text-xs text-slate-500">Pengguna tidak akan bisa menghubungkan domain/IP ini ke platform</p>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label for="domain_or_ip" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Domain atau Alamat IP <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           id="domain_or_ip"
                           name="domain_or_ip"
                           value="{{ old('domain_or_ip') }}"
                           placeholder="Contoh: spamdomain.com atau 192.168.1.1"
                           required
                           class="w-full text-xs font-mono px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500">
                </div>

                <div>
                    <label for="reason" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Alasan Blokir (Opsional)
                    </label>
                    <input type="text"
                           id="reason"
                           name="reason"
                           value="{{ old('reason') }}"
                           placeholder="Contoh: Domain spam / percobaan SSRF"
                           class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-2.5 pt-4 border-t border-slate-100">
                <button type="button"
                        onclick="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'add-blacklist-modal' }))"
                        class="px-4 py-2 border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-semibold rounded-xl transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-md transition-colors flex items-center gap-1.5 cursor-pointer">
                    <i data-lucide="ban" class="w-4 h-4"></i>
                    <span>Blokir Sekarang</span>
                </button>
            </div>
        </form>
    </x-modal>

    <!-- Floating Bulk Action Bar for Selected WP Sites -->
    <div id="bulkPingBar" class="fixed bottom-6 inset-x-0 mx-auto w-fit max-w-xl z-40 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none">
        <div class="bg-slate-900/95 backdrop-blur-md text-white px-5 py-3 rounded-2xl shadow-2xl border border-slate-700 flex items-center gap-4 pointer-events-auto">
            <div class="flex items-center gap-2 pr-3 border-r border-slate-700">
                <span class="w-2.5 h-2.5 rounded-full bg-indigo-400 animate-pulse"></span>
                <span class="text-xs font-semibold text-slate-200">
                    <strong id="selectedPingCount" class="text-white font-bold text-sm">0</strong> website dipilih
                </span>
            </div>

            <div class="flex items-center gap-2">
                <button type="button"
                        onclick="toggleSelectAllSites(false)"
                        class="px-3 py-1.5 text-xs text-slate-300 hover:text-white hover:bg-slate-800 rounded-lg transition font-medium cursor-pointer">
                    Batal
                </button>
                <button type="button"
                        onclick="triggerSelectedPing()"
                        id="btnPingSelected"
                        class="px-4 py-1.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-md hover:shadow-lg cursor-pointer">
                    <i data-lucide="zap" class="w-3.5 h-3.5 text-amber-300"></i>
                    <span>Ping Website Terpilih</span>
                </button>
            </div>
        </div>
    </div>

    <script>
        function openBlacklistSiteModal(platform, siteId, name, url) {
            document.getElementById('blacklist_site_platform').value = platform;
            document.getElementById('blacklist_site_id').value = siteId;
            document.getElementById('blacklist_site_name').textContent = name;
            document.getElementById('blacklist_site_url').textContent = url;
            document.getElementById('blacklist_site_reason').value = '';
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'blacklist-site-modal' }));
        }

        function filterDaftarWebsiteRows(rawQuery) {
            const query = (rawQuery || '').trim().toLowerCase();
            const clearBtn = document.getElementById('daftar-website-clear');
            if (clearBtn) {
                clearBtn.classList.toggle('hidden', query.length === 0);
            }

            const rows = document.querySelectorAll('tr[data-search-row]');
            let visibleCount = 0;

            rows.forEach((row) => {
                const haystack = row.getAttribute('data-search-text') || '';
                const matched = query === '' || haystack.includes(query);
                row.classList.toggle('hidden', !matched);
                if (matched) {
                    visibleCount++;
                }
            });

            const emptyRow = document.getElementById('live-search-empty');
            if (emptyRow) {
                emptyRow.classList.toggle('hidden', !(rows.length > 0 && visibleCount === 0));
            }
        }

        function clearDaftarWebsiteSearch() {
            const input = document.getElementById('daftar-website-search');
            if (input) {
                input.value = '';
                input.focus();
            }
            filterDaftarWebsiteRows('');
        }

        async function pingSingleSite(siteId, buttonEl) {
            const originalHtml = buttonEl.innerHTML;
            buttonEl.disabled = true;
            buttonEl.innerHTML = `<span class="animate-spin inline-block w-3.5 h-3.5 border-2 border-indigo-600 border-t-transparent rounded-full mr-1"></span> Menguji...`;

            try {
                const response = await fetch(`/admin/sites/${siteId}/ping`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    }
                });

                const data = await response.json();
                updateSiteRowUI(siteId, data.status, data.last_checked_at || 'Baru saja', data.latency_ms);
            } catch (error) {
                console.error('Ping error:', error);
                alert('Gagal menghubungi server untuk melakukan ping.');
            } finally {
                buttonEl.disabled = false;
                buttonEl.innerHTML = originalHtml;
                if (window.lucide) lucide.createIcons();
            }
        }

        function updateSiteRowUI(siteId, status, lastChecked, latency) {
            const statusCell = document.getElementById(`status-cell-${siteId}`);
            const checkedCell = document.getElementById(`checked-cell-${siteId}`);

            if (statusCell) {
                let badge = '';
                if (status === 'active') {
                    badge = `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                <span>Terhubung</span>
                                ${latency ? `<span class="text-[10px] text-emerald-600 font-mono">(${latency}ms)</span>` : ''}
                             </span>`;
                } else if (status === 'error') {
                    badge = `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                <span>Kredensial Error</span>
                             </span>`;
                } else {
                    badge = `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                <span>Unreachable</span>
                             </span>`;
                }
                statusCell.innerHTML = badge;
            }

            if (checkedCell) {
                checkedCell.innerHTML = `<span class="font-medium text-slate-700">${lastChecked}</span><span class="block text-[10px] text-emerald-600 font-bold">Baru saja diperiksa</span>`;
            }
        }

        function handleSiteCheckboxChange() {
            const allCheckboxes = document.querySelectorAll('.site-checkbox');
            const checkedBoxes = document.querySelectorAll('.site-checkbox:checked');
            const selectAll = document.getElementById('selectAllSites');
            const bulkBar = document.getElementById('bulkPingBar');
            const countText = document.getElementById('selectedPingCount');

            const count = checkedBoxes.length;
            if (countText) countText.textContent = count;

            if (selectAll) {
                selectAll.checked = (allCheckboxes.length > 0 && count === allCheckboxes.length);
                selectAll.indeterminate = (count > 0 && count < allCheckboxes.length);
            }

            if (bulkBar) {
                if (count > 0) {
                    bulkBar.classList.remove('translate-y-24', 'opacity-0', 'pointer-events-none');
                    bulkBar.classList.add('translate-y-0', 'opacity-100');
                } else {
                    bulkBar.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none');
                    bulkBar.classList.remove('translate-y-0', 'opacity-100');
                }
            }
        }

        function toggleSelectAllSites(checked) {
            document.querySelectorAll('.site-checkbox').forEach(cb => {
                cb.checked = checked;
            });
            handleSiteCheckboxChange();
        }

        function triggerSelectedPing() {
            const checkedBoxes = document.querySelectorAll('.site-checkbox:checked');
            if (checkedBoxes.length === 0) return;

            const siteIds = Array.from(checkedBoxes).map(cb => parseInt(cb.value));
            runBulkPingApi(siteIds);
        }

        function triggerBulkPing() {
            if (!confirm('Apakah Anda yakin ingin memindai seluruh koneksi website WordPress di platform?')) {
                return;
            }
            runBulkPingApi([]);
        }

        async function runBulkPingApi(siteIds = []) {
            const progressWrapper = document.getElementById('bulkPingProgressWrapper');
            const progressBar = document.getElementById('bulkPingProgressBar');
            const progressPercent = document.getElementById('bulkPingProgressPercent');
            const progressLabel = document.getElementById('bulkPingProgressLabel');
            const btnBulkAll = document.getElementById('btnBulkPingAll');

            if (progressWrapper) progressWrapper.classList.remove('hidden');
            if (progressBar) progressBar.style.width = '30%';
            if (progressPercent) progressPercent.textContent = '30%';
            if (btnBulkAll) btnBulkAll.disabled = true;

            try {
                const response = await fetch("{{ route('admin.radar.ping-all') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ site_ids: siteIds })
                });

                if (progressBar) progressBar.style.width = '80%';
                if (progressPercent) progressPercent.textContent = '80%';

                const data = await response.json();

                if (progressBar) progressBar.style.width = '100%';
                if (progressPercent) progressPercent.textContent = '100%';

                if (data.results) {
                    for (const [sId, res] of Object.entries(data.results)) {
                        updateSiteRowUI(sId, res.status, res.last_checked_at, res.latency_ms);
                    }
                }

                if (document.getElementById('kpiActiveCount')) document.getElementById('kpiActiveCount').textContent = data.active;
                if (document.getElementById('kpiErrorCount')) document.getElementById('kpiErrorCount').textContent = (data.error || 0) + (data.unreachable || 0);
                if (document.getElementById('kpiErrorOnly')) document.getElementById('kpiErrorOnly').textContent = data.error;
                if (document.getElementById('kpiUnreachableCount')) document.getElementById('kpiUnreachableCount').textContent = data.unreachable;

                if (progressLabel) progressLabel.textContent = data.message || 'Pemindaian selesai!';

                setTimeout(() => {
                    if (progressWrapper) progressWrapper.classList.add('hidden');
                    if (btnBulkAll) btnBulkAll.disabled = false;
                }, 3000);

            } catch (err) {
                console.error('Bulk ping error:', err);
                alert('Terjadi kesalahan saat menjalankan bulk radar ping.');
                if (progressWrapper) progressWrapper.classList.add('hidden');
                if (btnBulkAll) btnBulkAll.disabled = false;
            }
        }
    </script>
</x-app-layout>
