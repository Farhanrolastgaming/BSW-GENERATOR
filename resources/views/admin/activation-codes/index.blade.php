<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-amber-500 to-indigo-600 flex items-center justify-center text-white shadow-sm">
                        <i data-lucide="key" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="font-extrabold text-xl sm:text-2xl text-slate-900 tracking-tight">
                            Kode Aktivasi Tim Internal
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500">Kelola Kode Aktivasi pengguna, pantau pemakaian, dan kontrol hak akses saat pengguna masuk/keluar</p>
                    </div>
                </div>
            </div>

            <!-- Tombol Buat Kode Baru -->
            <button type="button" 
                    onclick="window.dispatchEvent(new CustomEvent('open-modal', { detail: 'create-code-modal' }))"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white text-xs sm:text-sm font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200 transform hover:-translate-y-0.5 cursor-pointer">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Buat Kode Baru</span>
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

    <!-- 4 Bento Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-7">
        <!-- Card 1: Total Codes -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Kode</p>
                    <p class="text-2xl font-black text-slate-900 mt-1">{{ number_format($totalCodes) }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Semua Kode Aktivasi tercatat</p>
                </div>
                <div class="w-11 h-11 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="key" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- Card 2: Pengguna Aktif -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pengguna Aktif</p>
                    <p class="text-2xl font-black text-emerald-600 mt-1">{{ number_format($activeClaimedCount) }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Memiliki akses penuh</p>
                </div>
                <div class="w-11 h-11 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="user-check" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- Card 3: Belum Digunakan / Standby -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Siap Pakai</p>
                    <p class="text-2xl font-black text-sky-600 mt-1">{{ number_format($unclaimedCount) }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Belum diklaim staf</p>
                </div>
                <div class="w-11 h-11 bg-sky-50 text-sky-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="sparkles" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- Card 4: Akses Dicabut (Revoked) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Akses Dicabut</p>
                    <p class="text-2xl font-black text-rose-600 mt-1">{{ number_format($revokedCount) }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Pengguna dinonaktifkan</p>
                </div>
                <div class="w-11 h-11 bg-rose-50 text-rose-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="shield-x" class="w-5 h-5"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table Container -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <!-- Filter & Search Toolbar -->
        <div class="p-5 border-b border-slate-200/80 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <!-- Search Form -->
            <form method="GET" action="{{ route('admin.activation-codes.index') }}" class="flex-1 max-w-md">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400"></i>
                    </div>
                    <input type="text" 
                           name="q" 
                           value="{{ request('q') }}" 
                           placeholder="Cari kode, nama pengguna, email, atau catatan..." 
                           class="w-full pl-9 pr-8 py-2 text-xs border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                    @if(request('q'))
                        <a href="{{ route('admin.activation-codes.index', request()->except('q')) }}" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </a>
                    @endif
                </div>
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
            </form>

            <!-- Filter Status Tabs -->
            <div class="flex items-center gap-1.5 p-1 bg-slate-100 rounded-xl text-xs font-semibold">
                <a href="{{ route('admin.activation-codes.index', request()->except('status', 'page')) }}" 
                   class="px-3 py-1.5 rounded-lg transition-all {{ !request('status') ? 'bg-white text-indigo-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    Semua ({{ $totalCodes }})
                </a>
                <a href="{{ route('admin.activation-codes.index', array_merge(request()->except('page'), ['status' => 'active'])) }}" 
                   class="px-3 py-1.5 rounded-lg transition-all {{ request('status') === 'active' ? 'bg-white text-emerald-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    Aktif ({{ $activeClaimedCount }})
                </a>
                <a href="{{ route('admin.activation-codes.index', array_merge(request()->except('page'), ['status' => 'unclaimed'])) }}" 
                   class="px-3 py-1.5 rounded-lg transition-all {{ request('status') === 'unclaimed' ? 'bg-white text-sky-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    Siap Pakai ({{ $unclaimedCount }})
                </a>
                <a href="{{ route('admin.activation-codes.index', array_merge(request()->except('page'), ['status' => 'revoked'])) }}" 
                   class="px-3 py-1.5 rounded-lg transition-all {{ request('status') === 'revoked' ? 'bg-white text-rose-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    Dicabut ({{ $revokedCount }})
                </a>
                <a href="{{ route('admin.activation-codes.index', array_merge(request()->except('page'), ['status' => 'expired'])) }}" 
                   class="px-3 py-1.5 rounded-lg transition-all {{ request('status') === 'expired' ? 'bg-white text-amber-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    Kedaluwarsa ({{ $expiredCount }})
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/75 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-5">Kode Aktivasi</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Pengguna Terkait</th>
                        <th class="py-3.5 px-4">Catatan Internal</th>
                        <th class="py-3.5 px-4">Masa Berlaku</th>
                        <th class="py-3.5 px-4">Tanggal Diaktifkan</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($activationCodes as $item)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <!-- Kode Aktivasi & Copy Button -->
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <span class="font-mono font-bold text-[13px] tracking-wider {{ ($item->is_active && !$item->isExpired()) ? 'text-indigo-900' : 'text-slate-400 line-through' }}">
                                        {{ $item->code }}
                                    </span>
                                    <button type="button" 
                                            onclick="copyCodeToClipboard('{{ $item->code }}', this)" 
                                            class="p-1 rounded text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 transition cursor-pointer" 
                                            title="Salin Kode">
                                        <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>
                            </td>

                            <!-- Status Badge -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if(!$item->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Akses Dicabut
                                    </span>
                                @elseif($item->isExpired())
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Kedaluwarsa
                                    </span>
                                @elseif($item->user)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif Digunakan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                        Belum Diklaim
                                    </span>
                                @endif
                            </td>

                            <!-- Pengguna / User -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if($item->user)
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($item->user->name, 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-900 truncate">{{ $item->user->name }}</p>
                                            <p class="text-[10px] text-slate-400 truncate">{{ $item->user->email }}</p>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-slate-400 italic text-[11px]">Siap diberikan ke staf baru</span>
                                @endif
                            </td>

                            <!-- Catatan Internal -->
                            <td class="py-3.5 px-4">
                                <span class="text-slate-700 text-xs font-medium">
                                    {{ $item->note ?: '-' }}
                                </span>
                            </td>

                            <!-- Masa Berlaku (Expired Date) -->
                            <td class="py-3.5 px-4 whitespace-nowrap text-[11px]">
                                @if($item->expires_at)
                                    <div class="font-semibold {{ $item->isExpired() ? 'text-rose-600' : 'text-slate-700' }}">
                                        {{ $item->expires_at->format('d M Y') }}
                                    </div>
                                    <div class="text-[10px] {{ $item->isExpired() ? 'text-rose-500 font-medium' : 'text-slate-400' }}">
                                        {{ $item->isExpired() ? 'Sudah lewat' : $item->expires_at->diffForHumans() }}
                                    </div>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-600">
                                        Permanen
                                    </span>
                                @endif
                            </td>

                            <!-- Tanggal Aktivasi -->
                            <td class="py-3.5 px-4 whitespace-nowrap text-[11px] text-slate-500">
                                @if($item->activated_at)
                                    <div>{{ $item->activated_at->format('d M Y, H:i') }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $item->activated_at->diffForHumans() }}</div>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="py-3.5 px-5 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    @if($item->is_active)
                                        {{-- Tombol Cabut Akses (Kill Switch) --}}
                                        <button type="button" 
                                                onclick="confirmRevokeCode('{{ $item->id }}', '{{ $item->code }}', '{{ $item->user ? $item->user->name : 'Belum Ada' }}')"
                                                class="px-2.5 py-1 text-[11px] font-semibold text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-lg transition cursor-pointer"
                                                title="Cabut Akses Pengguna">
                                            <span class="inline-flex items-center gap-1">
                                                <i data-lucide="shield-alert" class="w-3.5 h-3.5"></i>
                                                Cabut Akses
                                            </span>
                                        </button>
                                    @else
                                        {{-- Tombol Aktifkan Kembali (Restore) --}}
                                        <form method="POST" action="{{ route('admin.activation-codes.restore', $item) }}" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="px-2.5 py-1 text-[11px] font-semibold text-emerald-600 hover:text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-lg transition cursor-pointer"
                                                    title="Aktifkan Kembali">
                                                <span class="inline-flex items-center gap-1">
                                                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                                                    Aktifkan Lagi
                                                </span>
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Tombol Hapus --}}
                                    <button type="button" 
                                            onclick="confirmDeleteCode('{{ $item->id }}', '{{ $item->code }}')"
                                            class="p-1 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer" 
                                            title="Hapus Kode">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <i data-lucide="key" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                                <p class="text-sm font-semibold text-slate-600">Belum ada kode aktivasi yang cocok.</p>
                                <p class="text-xs text-slate-400 mt-1">Klik tombol "Buat Kode Baru" untuk membuat Kode Aktivasi pengguna.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($activationCodes->hasPages())
            <div class="p-4 border-t border-slate-200/80 bg-slate-50/50">
                {{ $activationCodes->links() }}
            </div>
        @endif
    </div>

    <!-- Modal 1: Buat Kode Aktivasi Baru -->
    <x-modal name="create-code-modal" focusable>
        <form method="POST" action="{{ route('admin.activation-codes.store') }}" class="p-6">
            @csrf

            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                    <i data-lucide="key" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-base">Buat Kode Aktivasi Tim Internal</h3>
                    <p class="text-xs text-slate-500">Generate kode Aktivasi baru untuk diberikan kepada pengguna</p>
                </div>
            </div>

            <div class="space-y-4">
                <!-- Custom Kode (Opsional) -->
                <div>
                    <label for="custom_code" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Kode Kustom (Opsional)
                    </label>
                    <input type="text" 
                           id="custom_code" 
                           name="custom_code" 
                           placeholder="GAP-XXXX-XXXX (Kosongkan untuk otomatis)"
                           oninput="this.value = this.value.toUpperCase()"
                           class="w-full text-xs font-mono uppercase tracking-wider px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    <p class="text-[11px] text-slate-400 mt-1">Jika dikosongkan, kode unik acak akan dibuatkan otomatis oleh sistem.</p>
                </div>

                <!-- Catatan Pengguna -->
                <div>
                    <label for="note" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Catatan Internal Pengguna
                    </label>
                    <input type="text" 
                           id="note" 
                           name="note" 
                           placeholder="Contoh: Farhan - Tim Penulis Artikel"
                           class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    <p class="text-[11px] text-slate-400 mt-1">Kode akan berstatus <strong>Siap Pakai</strong>. Salin kodenya dan berikan kepada pengguna agar dimasukkan sendiri saat login.</p>
                </div>

                <!-- Expired Date (Opsional) -->
                <div>
                    <label for="expires_at" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Tanggal Kedaluwarsa / Expired Date (Opsional)
                    </label>
                    <input type="date" 
                           id="expires_at" 
                           name="expires_at" 
                           min="{{ now()->format('Y-m-d') }}"
                           class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    <p class="text-[11px] text-slate-400 mt-1">Atur tanggal berakhirnya masa aktif kode (berlaku s/d pukul 23:59). Kosongkan jika kode berlaku permanen.</p>
                </div>

                <!-- Batch Count -->
                <div class="pt-2 border-t border-slate-100">
                    <label for="batch_count" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Jumlah Kode yang Dibuat Sekaligus (Batch)
                    </label>
                    <input type="number" 
                           id="batch_count" 
                           name="batch_count" 
                           value="1" 
                           min="1" 
                           max="20"
                           class="w-24 text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    <span class="text-[11px] text-slate-400 ml-2">Maksimal 20 kode sekali jalan (hanya berlaku jika kode kustom kosong).</span>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-2.5 pt-4 border-t border-slate-100">
                <button type="button" 
                        onclick="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'create-code-modal' }))"
                        class="px-4 py-2 border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-semibold rounded-xl transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" 
                        class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-md transition-colors flex items-center gap-1.5 cursor-pointer">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Buat Kode</span>
                </button>
            </div>
        </form>
    </x-modal>

    <!-- Modal 2: Konfirmasi Cabut Akses (Kill Switch) -->
    <x-modal name="revoke-code-confirm-modal" focusable>
        <form id="revokeCodeForm" method="POST" action="" class="p-6">
            @csrf

            <div class="flex items-center gap-3 mb-4 pb-4 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                    <i data-lucide="shield-alert" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-base">Cabut Akses Pengguna (Kill Switch)</h3>
                    <p class="text-xs text-slate-500">Nonaktifkan izin akses fitur untuk kode Aktivasi ini</p>
                </div>
            </div>

            <div class="p-4 bg-rose-50/70 border border-rose-200/80 rounded-xl mb-4">
                <p class="text-xs text-rose-900 leading-relaxed font-medium">
                    Apakah Anda yakin ingin mencabut akses kode: <strong id="revokeCodeLabel" class="font-mono text-rose-950 font-bold"></strong>?
                </p>
                <p class="text-[11px] text-rose-700 mt-1.5 leading-relaxed">
                    Pengguna (<strong id="revokeUserLabel"></strong>) tidak akan dapat mengakses dashboard dan fitur-fitur otomasi platform ini secara seketika pada permintaan berikutnya.
                </p>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                <button type="button" 
                        onclick="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'revoke-code-confirm-modal' }))"
                        class="px-4 py-2 border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-semibold rounded-xl transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" 
                        class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-md transition-colors flex items-center gap-1.5 cursor-pointer">
                    <i data-lucide="shield-x" class="w-4 h-4"></i>
                    <span>Ya, Cabut Akses Sekarang</span>
                </button>
            </div>
        </form>
    </x-modal>

    <!-- Modal 3: Konfirmasi Hapus Kode -->
    <x-modal name="delete-code-confirm-modal" focusable>
        <form id="deleteCodeForm" method="POST" action="" class="p-6">
            @csrf
            @method('DELETE')

            <div class="flex items-center gap-3 mb-4 pb-4 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-base">Hapus Kode Aktivasi</h3>
                    <p class="text-xs text-slate-500">Hapus data kode aktivasi ini secara permanen dari sistem</p>
                </div>
            </div>

            <p class="text-xs text-slate-600 mb-4 leading-relaxed">
                Apakah Anda yakin ingin menghapus kode <strong id="deleteCodeLabel" class="font-mono text-slate-900"></strong> secara permanen? Tindakan ini tidak dapat dibatalkan.
            </p>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                <button type="button" 
                        onclick="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'delete-code-confirm-modal' }))"
                        class="px-4 py-2 border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-semibold rounded-xl transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" 
                        class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-md transition-colors flex items-center gap-1.5 cursor-pointer">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                    <span>Ya, Hapus</span>
                </button>
            </div>
        </form>
    </x-modal>

    <!-- Script Clipboard & Modal Handlers -->
    <script>
        function copyCodeToClipboard(code, btnElement) {
            navigator.clipboard.writeText(code).then(() => {
                const originalHtml = btnElement.innerHTML;
                btnElement.innerHTML = '<i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i>';
                lucide.createIcons();
                setTimeout(() => {
                    btnElement.innerHTML = originalHtml;
                    lucide.createIcons();
                }, 2000);
            }).catch(err => {
                alert('Gagal menyalin: ' + err);
            });
        }

        function confirmRevokeCode(codeId, code, userName) {
            const form = document.getElementById('revokeCodeForm');
            form.action = `/admin/activation-codes/${codeId}/revoke`;
            document.getElementById('revokeCodeLabel').textContent = code;
            document.getElementById('revokeUserLabel').textContent = userName;
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'revoke-code-confirm-modal' }));
        }

        function confirmDeleteCode(codeId, code) {
            const form = document.getElementById('deleteCodeForm');
            form.action = `/admin/activation-codes/${codeId}`;
            document.getElementById('deleteCodeLabel').textContent = code;
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'delete-code-confirm-modal' }));
        }
    </script>
</x-app-layout>
