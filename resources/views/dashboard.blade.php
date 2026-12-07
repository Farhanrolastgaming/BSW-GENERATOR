<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900 tracking-tight">Dashboard</h2>
                <p class="text-sm text-gray-500 mt-0.5">Ringkasan aktivitas dan performa platform Anda</p>
            </div>
            <div class="hidden sm:flex items-center gap-2 text-xs text-gray-400">
                <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>
        </div>
    </x-slot>

    <!-- Welcome Banner -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-600 via-violet-600 to-purple-600 p-6 sm:p-8 mb-8 shadow-lg shadow-indigo-500/15">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/3"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/4"></div>
        <div class="relative z-10">
            <h3 class="text-xl sm:text-2xl font-bold text-white mb-2">
                Selamat datang, {{ Auth::user()->name }}! 👋
            </h3>
            <p class="text-indigo-100/80 text-sm sm:text-base max-w-xl">
                Kelola website WordPress Anda dengan mudah. Buat artikel AI, pantau performa, dan publikasi otomatis dari satu tempat.
            </p>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 mb-8">
        <!-- Website Terhubung -->
        <div class="premium-card p-5 sm:p-6 group cursor-default">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Website Terhubung</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-2 tracking-tight">{{ $totalWebsites }}</p>
                </div>
                <div class="w-11 h-11 bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 shadow-sm group-hover:shadow-md group-hover:scale-105 transition-all duration-300">
                    <i data-lucide="globe" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1.5">
                <span class="inline-flex items-center gap-0.5 text-xs font-medium text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded-md">
                    <i data-lucide="trending-up" class="w-3 h-3"></i> Aktif
                </span>
            </div>
        </div>

        <!-- Total Artikel -->
        <div class="premium-card p-5 sm:p-6 group cursor-default">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Artikel</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-2 tracking-tight">{{ $totalArticles }}</p>
                </div>
                <div class="w-11 h-11 bg-gradient-to-br from-violet-50 to-violet-100 rounded-xl flex items-center justify-center text-violet-600 shadow-sm group-hover:shadow-md group-hover:scale-105 transition-all duration-300">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1.5">
                <span class="text-xs text-gray-400">Semua format</span>
            </div>
        </div>

        <!-- Publikasi Berhasil -->
        <div class="premium-card p-5 sm:p-6 group cursor-default">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Berhasil Publish</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-2 tracking-tight">{{ $successfulPublishes }}</p>
                </div>
                <div class="w-11 h-11 bg-gradient-to-br from-emerald-50 to-emerald-100 rounded-xl flex items-center justify-center text-emerald-600 shadow-sm group-hover:shadow-md group-hover:scale-105 transition-all duration-300">
                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1.5">
                <span class="inline-flex items-center gap-0.5 text-xs font-medium text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded-md">
                    <i data-lucide="check" class="w-3 h-3"></i> Sukses
                </span>
            </div>
        </div>

        <!-- Publikasi Gagal -->
        <div class="premium-card p-5 sm:p-6 group cursor-default">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Gagal Publish</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-2 tracking-tight">{{ $failedPublishes }}</p>
                </div>
                <div class="w-11 h-11 bg-gradient-to-br from-rose-50 to-rose-100 rounded-xl flex items-center justify-center text-rose-600 shadow-sm group-hover:shadow-md group-hover:scale-105 transition-all duration-300">
                    <i data-lucide="x-circle" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1.5">
                @if($failedPublishes > 0)
                    <span class="inline-flex items-center gap-0.5 text-xs font-medium text-rose-600 bg-rose-50 px-1.5 py-0.5 rounded-md">
                        <i data-lucide="alert-triangle" class="w-3 h-3"></i> Perlu dicek
                    </span>
                @else
                    <span class="text-xs text-gray-400">Tidak ada error</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Websites Table -->
    <div class="premium-card overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-bold text-gray-900">Website Terbaru</h3>
                <p class="text-xs text-gray-400 mt-0.5">Daftar website WordPress yang baru ditambahkan</p>
            </div>
            <a href="{{ route('wordpress-sites.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-600 hover:text-indigo-700 transition-colors group">
                Kelola Website 
                <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-0.5 transition-transform"></i>
            </a>
        </div>
        <div class="p-5 sm:p-6">
            @if($recentWebsites->count() > 0)
                <div class="overflow-x-auto -mx-5 sm:-mx-6">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100">
                                <th class="px-5 sm:px-6 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-gray-400">Website</th>
                                <th class="px-5 sm:px-6 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-gray-400">URL</th>
                                <th class="px-5 sm:px-6 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-gray-400">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($recentWebsites as $site)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-5 sm:px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-white border border-slate-200 p-1 flex items-center justify-center shrink-0 shadow-xs">
                                                <img src="{{ $site->favicon_url }}" 
                                                     alt="{{ $site->name }}" 
                                                     class="w-5 h-5 object-contain rounded"
                                                     onerror="this.onerror=null; this.src='https://s.w.org/favicon.ico?2';">
                                            </div>
                                            <span class="font-semibold text-gray-900">{{ $site->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 sm:px-6 py-4">
                                        <a href="{{ $site->url }}" target="_blank" class="text-indigo-600 hover:text-indigo-700 hover:underline font-medium text-xs sm:text-sm truncate block max-w-[200px] sm:max-w-none">{{ $site->url }}</a>
                                    </td>
                                    <td class="px-5 sm:px-6 py-4">
                                        @if($site->status === 'active')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 text-emerald-700 text-xs font-semibold rounded-lg ring-1 ring-emerald-200/60">
                                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                                Active
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-rose-50 text-rose-700 text-xs font-semibold rounded-lg ring-1 ring-rose-200/60">
                                                <span class="w-1.5 h-1.5 bg-rose-500 rounded-full"></span>
                                                Invalid
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <div class="mx-auto w-16 h-16 bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl flex items-center justify-center mb-4 text-gray-300 shadow-inner">
                        <i data-lucide="globe" class="w-8 h-8"></i>
                    </div>
                    <h4 class="text-gray-900 font-semibold mb-1">Belum ada website</h4>
                    <p class="text-gray-500 text-sm mb-6 max-w-xs mx-auto">Mulai dengan menghubungkan website WordPress pertama Anda untuk menggunakan semua fitur.</p>
                    <a href="{{ route('wordpress-sites.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-violet-600 text-white rounded-xl font-semibold text-sm hover:shadow-lg hover:shadow-indigo-500/25 transition-all duration-300 hover:-translate-y-0.5">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        Hubungkan Website
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
