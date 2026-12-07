<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center text-white shadow-xs">
                        <i data-lucide="activity" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="font-extrabold text-xl sm:text-2xl text-slate-900 tracking-tight">
                            Log Sistem & Audit Trail
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500">
                            Riwayat operasional pengguna, audit keamanan, dan diagnostik teknis error WordPress REST API
                        </p>
                    </div>
                </div>
            </div>

            <!-- Clear Logs Modal Trigger -->
            <div class="flex items-center gap-3">
                <button type="button" 
                        onclick="openClearLogsModal()" 
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-white hover:bg-rose-50 text-slate-700 hover:text-rose-700 text-xs sm:text-sm font-bold rounded-xl border border-slate-200 hover:border-rose-200 shadow-xs transition cursor-pointer">
                    <i data-lucide="trash-2" class="w-4 h-4 text-rose-500"></i>
                    <span>Bersihkan Log</span>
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

    <!-- 4 Summary KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Total Activity Logs -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Log Aktivitas</p>
                    <p class="text-2xl font-black text-slate-900 mt-1.5 leading-none">{{ number_format($totalActivityLogs) }}</p>
                    <p class="text-[11px] font-medium text-purple-600 mt-2 flex items-center gap-1">
                        <i data-lucide="activity" class="w-3.5 h-3.5"></i>
                        <span>Audit jejak operasional</span>
                    </p>
                </div>
                <div class="w-11 h-11 bg-purple-50 border border-purple-100 text-purple-600 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- Card 2: Today Activity Logs -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Aktivitas Hari Ini</p>
                    <p class="text-2xl font-black text-indigo-600 mt-1.5 leading-none">{{ number_format($todayActivityLogs) }}</p>
                    <p class="text-[11px] font-medium text-indigo-600 mt-2 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 animate-pulse"></span>
                        <span>Sejak 00:00 WIB</span>
                    </p>
                </div>
                <div class="w-11 h-11 bg-indigo-50 border border-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- Card 3: Total REST API Errors -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Error REST API</p>
                    <p class="text-2xl font-black text-amber-600 mt-1.5 leading-none">{{ number_format($totalErrorLogs) }}</p>
                    <p class="text-[11px] font-medium text-amber-600 mt-2 flex items-center gap-1">
                        <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i>
                        <span>Log kegagalan WordPress</span>
                    </p>
                </div>
                <div class="w-11 h-11 bg-amber-50 border border-amber-100 text-amber-600 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="alert-octagon" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- Card 4: Today Errors -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition-all">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Error Hari Ini</p>
                    <p class="text-2xl font-black text-rose-600 mt-1.5 leading-none">{{ number_format($todayErrorLogs) }}</p>
                    <p class="text-[11px] font-medium text-rose-600 mt-2 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                        <span>Perlu perhatian admin</span>
                    </p>
                </div>
                <div class="w-11 h-11 bg-rose-50 border border-rose-100 text-rose-600 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="shield-alert" class="w-5 h-5"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab Switcher Navigation -->
    <div class="flex items-center gap-2 mb-6 border-b border-slate-200">
        <a href="{{ route('admin.logs.index', ['tab' => 'activity']) }}" 
           class="px-5 py-3 text-xs sm:text-sm font-bold border-b-2 transition flex items-center gap-2 {{ $tab === 'activity' ? 'border-indigo-600 text-indigo-600 bg-white rounded-t-xl' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
            <i data-lucide="activity" class="w-4 h-4"></i>
            <span>Log Aktivitas Pengguna</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $tab === 'activity' ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-100 text-slate-600' }}">
                {{ $totalActivityLogs }}
            </span>
        </a>

        <a href="{{ route('admin.logs.index', ['tab' => 'error']) }}" 
           class="px-5 py-3 text-xs sm:text-sm font-bold border-b-2 transition flex items-center gap-2 {{ $tab === 'error' ? 'border-amber-600 text-amber-700 bg-white rounded-t-xl' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
            <i data-lucide="alert-triangle" class="w-4 h-4"></i>
            <span>Log Error WordPress REST API</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $tab === 'error' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' }}">
                {{ $totalErrorLogs }}
            </span>
        </a>
    </div>

    <!-- TAB 1: LOG AKTIVITAS PENGGUNA -->
    @if($tab === 'activity')
        <!-- Filter Bar Activity -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs mb-6">
            <form method="GET" action="{{ route('admin.logs.index') }}">
                <input type="hidden" name="tab" value="activity">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5">
                    <!-- Search Input (4 cols) -->
                    <div class="lg:col-span-4">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">
                            Cari Deskripsi / Alamat IP
                        </label>
                        <div class="relative">
                            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="Ketik kata kunci atau IP..." 
                                   class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                        </div>
                    </div>

                    <!-- Action Type Filter (3 cols) -->
                    <div class="lg:col-span-3">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">
                            Jenis Aksi
                        </label>
                        <select name="action" class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                            <option value="">Semua Jenis Aksi</option>
                            @foreach($actionTypes as $type)
                                <option value="{{ $type }}" {{ request('action') === $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- User Filter (2 cols) -->
                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">
                            Pengguna
                        </label>
                        <select name="user_id" class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                            <option value="">Semua Pengguna</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Action Buttons (3 cols) -->
                    <div class="lg:col-span-3 flex items-end gap-2">
                        <button type="submit" class="flex-1 py-2 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs sm:text-sm rounded-xl transition shadow-xs cursor-pointer">
                            Terapkan Filter
                        </button>
                        @if(request()->hasAny(['search', 'action', 'user_id', 'start_date', 'end_date']))
                            <a href="{{ route('admin.logs.index', ['tab' => 'activity']) }}" class="py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs sm:text-sm rounded-xl transition text-center" title="Reset Filter">
                                <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- Activity Table -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs sm:text-sm">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-200/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-4 w-12 text-center">No</th>
                            <th class="py-3.5 px-4">Waktu & IP Address</th>
                            <th class="py-3.5 px-4">Pengguna</th>
                            <th class="py-3.5 px-4 text-center">Jenis Aksi</th>
                            <th class="py-3.5 px-4">Deskripsi Aktivitas</th>
                            <th class="py-3.5 px-4">Perangkat / User Agent</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($activityLogs as $index => $log)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="py-3.5 px-4 text-center font-mono text-slate-400 text-xs">
                                    {{ $activityLogs->firstItem() + $index }}
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="font-bold text-slate-800 block">{{ $log->created_at->format('d M Y, H:i:s') }}</span>
                                    <span class="text-[11px] font-mono text-slate-400">IP: {{ $log->ip_address ?? '-' }}</span>
                                </td>

                                <td class="py-3.5 px-4">
                                    @if($log->user)
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-md bg-purple-50 text-purple-700 text-[10px] font-bold flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($log->user->name, 0, 1)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-slate-900 text-xs truncate">{{ $log->user->name }}</p>
                                                <p class="text-[11px] text-slate-400 truncate">{{ $log->user->email }}</p>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Sistem / Guest</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @php
                                        $badgeColor = match($log->action) {
                                            'user_login' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'user_register' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'user_logout' => 'bg-slate-100 text-slate-600 border-slate-200',
                                            'site_create' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                            'site_delete' => 'bg-rose-50 text-rose-700 border-rose-200',
                                            'article_generate' => 'bg-purple-50 text-purple-700 border-purple-200',
                                            'mass_publish' => 'bg-teal-50 text-teal-700 border-teal-200',
                                            'admin_action' => 'bg-amber-50 text-amber-800 border-amber-200',
                                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $badgeColor }}">
                                        {{ $log->action }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 font-medium text-slate-800 text-xs leading-relaxed max-w-md">
                                    {{ $log->description }}
                                </td>

                                <td class="py-3.5 px-4 text-xs text-slate-600 leading-relaxed max-w-xs break-words">
                                    {{ $log->user_agent ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-400">
                                    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                        <i data-lucide="inbox" class="w-6 h-6"></i>
                                    </div>
                                    <h4 class="text-sm font-bold text-slate-800">Tidak Ada Log Aktivitas</h4>
                                    <p class="text-xs text-slate-400 mt-0.5">Belum ada aktivitas yang sesuai dengan kriteria filter.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($activityLogs->hasPages())
                <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $activityLogs->links() }}
                </div>
            @endif
        </div>

    <!-- TAB 2: LOG ERROR WORDPRESS REST API -->
    @else
        <!-- Filter Bar Error -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs mb-6">
            <form method="GET" action="{{ route('admin.logs.index') }}">
                <input type="hidden" name="tab" value="error">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5">
                    <!-- Search Input (4 cols) -->
                    <div class="lg:col-span-4">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">
                            Cari Endpoint / Pesan Error
                        </label>
                        <div class="relative">
                            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="Ketik URL endpoint atau error..." 
                                   class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">
                        </div>
                    </div>

                    <!-- Status Filter (3 cols) -->
                    <div class="lg:col-span-3">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">
                            HTTP Status Code
                        </label>
                        <select name="http_status" class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">
                            <option value="">Semua Kode Status</option>
                            <option value="401" {{ request('http_status') == '401' ? 'selected' : '' }}>401 Unauthorized (Kredensial)</option>
                            <option value="403" {{ request('http_status') == '403' ? 'selected' : '' }}>403 Forbidden (Izin/Security)</option>
                            <option value="404" {{ request('http_status') == '404' ? 'selected' : '' }}>404 Not Found</option>
                            <option value="500" {{ request('http_status') == '500' ? 'selected' : '' }}>500 Internal Server Error</option>
                            <option value="0" {{ request('http_status') === '0' ? 'selected' : '' }}>0 Timeout / Host Unreachable</option>
                        </select>
                    </div>

                    <!-- Website Filter (2 cols) -->
                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">
                            Target Website
                        </label>
                        <select name="site_id" class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition">
                            <option value="">Semua Website</option>
                            @foreach($sites as $site)
                                <option value="{{ $site->id }}" {{ request('site_id') == $site->id ? 'selected' : '' }}>
                                    {{ $site->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Action Buttons (3 cols) -->
                    <div class="lg:col-span-3 flex items-end gap-2">
                        <button type="submit" class="flex-1 py-2 px-4 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs sm:text-sm rounded-xl transition shadow-xs cursor-pointer">
                            Filter Error
                        </button>
                        @if(request()->hasAny(['search', 'http_status', 'site_id', 'start_date', 'end_date']))
                            <a href="{{ route('admin.logs.index', ['tab' => 'error']) }}" class="py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs sm:text-sm rounded-xl transition text-center" title="Reset Filter">
                                <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- Error Logs Table -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs sm:text-sm">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-200/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-4 w-12 text-center">No</th>
                            <th class="py-3.5 px-4">Waktu Kejadian</th>
                            <th class="py-3.5 px-4">Target Website</th>
                            <th class="py-3.5 px-4">Pengguna</th>
                            <th class="py-3.5 px-4 text-center">HTTP Status</th>
                            <th class="py-3.5 px-4">Endpoint & Pesan Error</th>
                            <th class="py-3.5 px-4 text-right">Detail Payload</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($errorLogs as $index => $err)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="py-3.5 px-4 text-center font-mono text-slate-400 text-xs">
                                    {{ $errorLogs->firstItem() + $index }}
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="font-bold text-slate-800 block">{{ $err->created_at->format('d M Y, H:i') }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $err->created_at->diffForHumans() }}</span>
                                </td>

                                <td class="py-3.5 px-4">
                                    @if($err->wordpressSite)
                                        <p class="font-bold text-slate-900 text-xs truncate">{{ $err->wordpressSite->name }}</p>
                                        <p class="text-[11px] text-slate-400 truncate">{{ $err->wordpressSite->url }}</p>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Website Dihapus</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4">
                                    @if($err->user)
                                        <p class="font-semibold text-slate-800 text-xs">{{ $err->user->name }}</p>
                                        <p class="text-[10px] text-slate-400">{{ $err->user->email }}</p>
                                    @else
                                        <span class="text-xs text-slate-400 italic">User Terhapus</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if($err->http_status === 401 || $err->http_status === 403)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            HTTP {{ $err->http_status }}
                                        </span>
                                    @elseif($err->http_status === 500)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            HTTP 500 Server Error
                                        </span>
                                    @elseif($err->http_status === 0 || empty($err->http_status))
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            Timeout / Host Down
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                            HTTP {{ $err->http_status }}
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 max-w-sm">
                                    <p class="font-mono text-[11px] text-indigo-600 truncate" title="{{ $err->endpoint }}">{{ $err->endpoint }}</p>
                                    <p class="text-xs text-rose-600 font-medium truncate" title="{{ $err->error_message }}">{{ $err->error_message }}</p>
                                </td>

                                <td class="py-3.5 px-4 text-right">
                                    <button type="button" 
                                            onclick="openPayloadModal({{ json_encode([
                                                'id' => $err->id,
                                                'endpoint' => $err->endpoint,
                                                'status' => $err->http_status,
                                                'message' => $err->error_message,
                                                'payload' => $err->response_payload,
                                                'site' => $err->wordpressSite ? $err->wordpressSite->name : 'N/A',
                                                'created_at' => $err->created_at->format('d M Y, H:i:s'),
                                            ]) }})"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-bold transition cursor-pointer">
                                        <i data-lucide="code" class="w-3.5 h-3.5 text-slate-500"></i>
                                        <span>Raw JSON</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-slate-400">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3">
                                        <i data-lucide="check-circle" class="w-6 h-6"></i>
                                    </div>
                                    <h4 class="text-sm font-bold text-slate-800">Tidak Ada Error REST API</h4>
                                    <p class="text-xs text-slate-400 mt-0.5">Seluruh koneksi dan pengiriman REST API berjalan lancar tanpa error.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($errorLogs->hasPages())
                <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $errorLogs->links() }}
                </div>
            @endif
        </div>
    @endif

    <!-- Modal 1: Raw JSON Payload Inspector -->
    <div id="payloadModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-modal="true">
        <div onclick="closePayloadModal()" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl p-6 border border-slate-100">
                <button type="button" onclick="closePayloadModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>

                <div class="flex items-center gap-2 mb-3">
                    <span id="modalErrStatus" class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200"></span>
                    <span id="modalErrSite" class="text-xs font-semibold text-slate-500"></span>
                </div>

                <h3 class="text-sm font-mono font-bold text-slate-900 break-all mb-1" id="modalErrEndpoint"></h3>
                <p class="text-xs text-rose-600 font-semibold mb-4" id="modalErrMessage"></p>

                <div>
                    <div class="flex items-center justify-between pb-1.5">
                        <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Response Payload Mentah dari Server WordPress:</label>
                        <button type="button" onclick="copyPayloadToClipboard()" class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold flex items-center gap-1">
                            <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                            <span id="copyBtnText">Salin JSON</span>
                        </button>
                    </div>
                    <pre id="modalErrPayload" class="p-4 bg-slate-950 text-emerald-400 rounded-2xl font-mono text-xs overflow-x-auto max-h-80 leading-relaxed"></pre>
                </div>

                <div class="mt-5 text-right">
                    <button type="button" onclick="closePayloadModal()" class="px-5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 2: Clear Logs Modal -->
    <div id="clearLogsModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-modal="true">
        <div onclick="closeClearLogsModal()" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl p-6 border border-slate-100">
                <button type="button" onclick="closeClearLogsModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>

                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mb-4">
                    <i data-lucide="trash-2" class="w-6 h-6"></i>
                </div>

                <h3 class="text-lg font-bold text-slate-900 mb-1">Bersihkan Catatan Log</h3>
                <p class="text-xs text-slate-500 mb-5 leading-relaxed">
                    Hapus catatan log aktivitas atau log error lama untuk menghemat penyimpanan database.
                </p>

                <form method="POST" action="{{ route('admin.logs.clear') }}">
                    @csrf
                    @method('DELETE')

                    <div class="space-y-4 mb-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Log yang Dibersihkan:</label>
                            <select name="type" class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800">
                                <option value="all">Semua Log (Aktivitas & Error REST API)</option>
                                <option value="activity">Khusus Log Aktivitas Pengguna</option>
                                <option value="error">Khusus Log Error REST API</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Rentang Pembersihan:</label>
                            <select name="scope" class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800">
                                <option value="older_30_days">Hanya yang Lebih Lama dari 30 Hari (Disarankan)</option>
                                <option value="all">Bersihkan Seluruh Riwayat Tanpa Sisa</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <button type="button" onclick="closeClearLogsModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-md transition cursor-pointer">
                            Ya, Bersihkan Log
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript for Modals & JSON Inspector -->
    <script>
        let currentRawPayload = '';

        function openPayloadModal(data) {
            document.getElementById('modalErrStatus').textContent = 'HTTP ' + (data.status || '0 (Timeout)');
            document.getElementById('modalErrSite').textContent = 'Website: ' + data.site + ' • ' + data.created_at;
            document.getElementById('modalErrEndpoint').textContent = data.endpoint;
            document.getElementById('modalErrMessage').textContent = data.message;

            let formatted = data.payload || 'Tidak ada respon payload tersimpan.';
            try {
                const parsed = JSON.parse(data.payload);
                formatted = JSON.stringify(parsed, null, 2);
            } catch (e) {}

            currentRawPayload = formatted;
            document.getElementById('modalErrPayload').textContent = formatted;

            const modal = document.getElementById('payloadModal');
            if (modal) modal.classList.remove('hidden');
        }

        function closePayloadModal() {
            const modal = document.getElementById('payloadModal');
            if (modal) modal.classList.add('hidden');
        }

        function copyPayloadToClipboard() {
            if (!currentRawPayload) return;
            navigator.clipboard.writeText(currentRawPayload).then(() => {
                const textEl = document.getElementById('copyBtnText');
                if (textEl) {
                    textEl.textContent = 'Tersalin!';
                    setTimeout(() => textEl.textContent = 'Salin JSON', 2000);
                }
            });
        }

        function openClearLogsModal() {
            const modal = document.getElementById('clearLogsModal');
            if (modal) modal.classList.remove('hidden');
        }

        function closeClearLogsModal() {
            const modal = document.getElementById('clearLogsModal');
            if (modal) modal.classList.add('hidden');
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closePayloadModal();
                closeClearLogsModal();
            }
        });
    </script>
</x-app-layout>
