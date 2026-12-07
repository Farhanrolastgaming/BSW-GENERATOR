<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-rose-500 to-indigo-600 flex items-center justify-center text-white shadow-sm shrink-0">
                    <i data-lucide="shield-alert" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="font-extrabold text-xl sm:text-2xl text-slate-900 tracking-tight">
                        Security Guard & Domain Blacklist
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500">Kelola WordPress & Blog yang dikaitkan pengguna serta blokir domain terlarang</p>
                </div>
            </div>

            <button type="button"
                    onclick="window.dispatchEvent(new CustomEvent('open-modal', { detail: 'add-blacklist-modal' }))"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-rose-600 to-indigo-600 hover:from-rose-500 hover:to-indigo-500 text-white text-xs sm:text-sm font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200 cursor-pointer">
                <i data-lucide="shield-plus" class="w-4 h-4"></i>
                <span>+ Blokir Manual</span>
            </button>
        </div>
    </x-slot>

    <!-- Session Alerts -->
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

    @if($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-3">
                <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                <span class="font-medium">{{ $errors->first() }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    @endif

    <!-- 3 Bento KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-7">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Website & Blog Terkait</p>
                    <p class="text-2xl font-black text-indigo-600 mt-1">{{ number_format($totalConnectedSites) }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">WordPress & Blogger terhubung</p>
                </div>
                <div class="w-11 h-11 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="globe" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Domain / IP Diblokir</p>
                    <p class="text-2xl font-black text-rose-600 mt-1">{{ number_format($totalBlacklisted) }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Terdaftar di Blacklist</p>
                </div>
                <div class="w-11 h-11 bg-rose-50 text-rose-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="ban" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Percobaan Diblokir</p>
                    <p class="text-2xl font-black text-slate-900 mt-1">{{ number_format($blockedAttemptsCount) }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Koneksi terlarang digagalkan</p>
                </div>
                <div class="w-11 h-11 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Tabbed Container -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <!-- Tabs + Search Header -->
        <div class="p-5 border-b border-slate-200/80 bg-slate-50/50 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="inline-flex items-center p-1 bg-slate-200/70 rounded-xl w-fit">
                <a href="{{ route('admin.security-guard.index', array_filter(['tab' => 'sites', 'search' => request('search')])) }}"
                   class="px-4 py-2 rounded-lg text-xs font-bold transition-all flex items-center gap-2 {{ $tab !== 'blacklist' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    <i data-lucide="link-2" class="w-3.5 h-3.5"></i>
                    <span>Web & Blog Terkait</span>
                    <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold {{ $tab !== 'blacklist' ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-300/70 text-slate-700' }}">
                        {{ $totalConnectedSites }}
                    </span>
                </a>
                <a href="{{ route('admin.security-guard.index', array_filter(['tab' => 'blacklist', 'search' => request('search')])) }}"
                   class="px-4 py-2 rounded-lg text-xs font-bold transition-all flex items-center gap-2 {{ $tab === 'blacklist' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    <i data-lucide="ban" class="w-3.5 h-3.5"></i>
                    <span>Daftar Blacklist</span>
                    <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold {{ $tab === 'blacklist' ? 'bg-rose-100 text-rose-700' : 'bg-slate-300/70 text-slate-700' }}">
                        {{ $totalBlacklisted }}
                    </span>
                </a>
            </div>

            <form method="GET" action="{{ route('admin.security-guard.index') }}" class="flex-1 max-w-md flex items-center gap-2">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400"></i>
                    </div>
                    <input type="text"
                           id="security-guard-search"
                           name="search"
                           value="{{ request('search') }}"
                           oninput="filterSecurityGuardRows(this.value)"
                           autocomplete="off"
                           placeholder="{{ $tab === 'blacklist' ? 'Cari domain, IP, atau alasan...' : 'Cari nama web, URL, atau pemilik...' }}"
                           class="w-full pl-9 pr-8 py-2 text-xs bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    <button type="button"
                            id="security-guard-clear"
                            onclick="clearSecurityGuardSearch()"
                            class="{{ request('search') ? '' : 'hidden' }} absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                            title="Bersihkan pencarian">
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
                @if(request('search'))
                    <a href="{{ route('admin.security-guard.index', ['tab' => $tab]) }}"
                       class="px-3 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white border border-slate-200 rounded-xl">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        @if($tab !== 'blacklist')
            <!-- Tab 1: Connected WordPress & Blogger Sites -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-5">Website / Blog</th>
                            <th class="py-3.5 px-5">Platform</th>
                            <th class="py-3.5 px-5">Pemilik</th>
                            <th class="py-3.5 px-5">Status</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($connectedSites as $site)
                            <tr data-search-row
                                data-search-text="{{ strtolower($site->name . ' ' . $site->url . ' ' . ($site->user->name ?? '') . ' ' . ($site->user->email ?? '') . ' ' . $site->platform) }}"
                                class="hover:bg-slate-50/70 transition-colors">
                                <td class="py-3.5 px-5">
                                    <div class="font-bold text-slate-900">{{ $site->name }}</div>
                                    <a href="{{ $site->url }}" target="_blank" rel="noopener noreferrer"
                                       class="text-[11px] text-indigo-600 hover:underline font-mono break-all">
                                        {{ $site->url }}
                                    </a>
                                </td>
                                <td class="py-3.5 px-5">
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
                                <td class="py-3.5 px-5">
                                    <div class="font-semibold text-slate-800">{{ $site->user->name ?? 'Unknown' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $site->user->email ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-5">
                                    @php
                                        $isOnline = in_array(strtolower((string) $site->status), ['connected', 'online', 'active'], true);
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $isOnline ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/70' : 'bg-amber-50 text-amber-700 border border-amber-200/70' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $isOnline ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                        {{ ucfirst($site->status ?? 'unknown') }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 text-right">
                                    <button type="button"
                                            onclick='openBlacklistSiteModal(@json($site->platform), {{ $site->id }}, @json($site->name), @json($site->url))'
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-rose-600 rounded-lg font-semibold text-[11px] transition-colors cursor-pointer">
                                        <i data-lucide="ban" class="w-3.5 h-3.5"></i>
                                        <span>Blacklist</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 px-5 text-center text-slate-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                                            <i data-lucide="globe" class="w-6 h-6"></i>
                                        </div>
                                        <p class="font-semibold text-slate-700">Belum ada Website atau Blog terkait</p>
                                        <p class="text-[11px] text-slate-400 mt-1">Situs WordPress dan Google Blogger yang dikaitkan pengguna akan muncul di sini.</p>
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
                                        <p class="text-[11px] text-slate-400 mt-1">Gunakan tombol Blacklist pada web terkait atau "+ Blokir Manual" untuk menambahkan.</p>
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
                <div class="p-4 border-t border-slate-100">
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

    <script>
        function openBlacklistSiteModal(platform, siteId, name, url) {
            document.getElementById('blacklist_site_platform').value = platform;
            document.getElementById('blacklist_site_id').value = siteId;
            document.getElementById('blacklist_site_name').textContent = name;
            document.getElementById('blacklist_site_url').textContent = url;
            document.getElementById('blacklist_site_reason').value = '';
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'blacklist-site-modal' }));
        }

        function filterSecurityGuardRows(rawQuery) {
            const query = (rawQuery || '').trim().toLowerCase();
            const clearBtn = document.getElementById('security-guard-clear');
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

        function clearSecurityGuardSearch() {
            const input = document.getElementById('security-guard-search');
            if (input) {
                input.value = '';
                input.focus();
            }
            filterSecurityGuardRows('');
        }
    </script>
</x-app-layout>
