<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div class="flex items-center">
                <a href="{{ route('articles.edit', $article) }}" 
                   class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-indigo-600 hover:border-indigo-200 hover:bg-indigo-50/50 shadow-2xs transition-all mr-3">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                </a>
                <div>
                    <h2 class="font-bold text-xl text-slate-900 leading-tight">
                        Status Publikasi Artikel
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Laporan dan riwayat pengiriman artikel ke website WordPress Anda.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('articles.edit', $article) }}" 
                   class="inline-flex items-center px-3.5 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-semibold shadow-2xs transition">
                    <i data-lucide="edit-3" class="w-3.5 h-3.5 mr-1.5 text-slate-500"></i>
                    Edit Artikel
                </a>
                <a href="{{ route('articles.index') }}" 
                   class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-700 hover:bg-indigo-100 text-xs font-semibold shadow-2xs transition">
                    <i data-lucide="list" class="w-3.5 h-3.5 mr-1.5 text-indigo-500"></i>
                    Daftar AI Content
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6 pb-12">
        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl flex items-center shadow-xs">
                <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center mr-3 shrink-0 text-emerald-600">
                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-emerald-900">Publikasi Berhasil</h4>
                    <p class="text-[11px] text-emerald-700 mt-0.5">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- Article Summary Card -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                @if(!empty($article->featured_image_url))
                    <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}" class="w-14 h-14 rounded-xl object-cover border border-slate-200 shadow-2xs shrink-0">
                @else
                    <div class="w-14 h-14 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shrink-0">
                        <i data-lucide="file-text" class="w-6 h-6"></i>
                    </div>
                @endif
                <div>
                    <span class="inline-flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-0.5">
                        <i data-lucide="calendar" class="w-3 h-3"></i>
                        Dibuat: {{ $article->created_at->format('d M Y, H:i') }}
                    </span>
                    <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-1">
                        {{ $article->title }}
                    </h3>
                    <p class="text-[11px] text-slate-500 mt-0.5 flex items-center gap-2">
                        <span>{{ str_word_count(strip_tags($article->content)) }} kata</span>
                        @if($article->focus_keyword)
                            <span>•</span>
                            <span class="text-indigo-600 font-medium">#{{ $article->focus_keyword }}</span>
                        @endif
                    </p>
                </div>
            </div>

            <a href="{{ route('mass-publish.create', $article) }}" 
               class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-xs hover:shadow-md transition shrink-0">
                <i data-lucide="send" class="w-3.5 h-3.5 mr-1.5"></i>
                Publikasi Ulang / Kirim Lagi
            </a>
        </div>

        <!-- Publish Results Cards -->
        <div class="space-y-4">
            <div class="flex items-center justify-between px-1">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                    <i data-lucide="activity" class="w-3.5 h-3.5 text-indigo-500"></i>
                    Laporan Eksekusi per Website
                </h3>

                @php
                    $successCount = $publishes->where('status', 'success')->count();
                    $failedCount = $publishes->where('status', 'failed')->count();
                @endphp
                <div class="flex items-center gap-2 text-xs">
                    <span class="px-2.5 py-0.5 rounded-full font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        ✓ {{ $successCount }} Berhasil
                    </span>
                    @if($failedCount > 0)
                        <span class="px-2.5 py-0.5 rounded-full font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                            ✕ {{ $failedCount }} Gagal
                        </span>
                    @endif
                </div>
            </div>

            @if($publishes->count() > 0)
                <div class="space-y-3">
                    @foreach($publishes as $publish)
                        @php
                            $isBlogger = $publish->platform === 'blogger';
                            $siteName = $isBlogger ? ($publish->bloggerSite->name ?? 'Blog Blogger') : ($publish->wordpressSite->name ?? 'Website WordPress');
                            $siteUrl = $isBlogger ? ($publish->bloggerSite->url ?? '-') : ($publish->wordpressSite->url ?? '-');
                            $livePostUrl = $isBlogger 
                                ? $publish->blogger_url 
                                : (($publish->wordpressSite && !empty($publish->wordpressSite->url) && $publish->wp_post_id) 
                                    ? rtrim($publish->wordpressSite->url, '/') . '/?p=' . $publish->wp_post_id 
                                    : null);
                        @endphp
                        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4 transition hover:border-slate-300">
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-xl {{ $publish->status === 'success' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-rose-50 text-rose-600 border border-rose-100' }} flex items-center justify-center shrink-0 mt-0.5">
                                    @if($publish->status === 'success')
                                        <i data-lucide="check" class="w-5 h-5"></i>
                                    @elseif($publish->status === 'failed')
                                        <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                                    @else
                                        <i data-lucide="loader" class="w-5 h-5 animate-spin"></i>
                                    @endif
                                </div>

                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        @if($isBlogger)
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase tracking-wider bg-orange-100 text-orange-700">
                                                Blogger
                                            </span>
                                        @else
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase tracking-wider bg-indigo-100 text-indigo-700">
                                                WordPress
                                            </span>
                                        @endif

                                        <h4 class="font-bold text-slate-900 text-sm">
                                            {{ $siteName }}
                                        </h4>

                                        @if($publish->status === 'success')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                                Sukses
                                            </span>
                                        @elseif($publish->status === 'failed')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-100 text-rose-800">
                                                Gagal
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-800">
                                                Diproses
                                            </span>
                                        @endif
                                    </div>

                                    <p class="text-xs text-slate-500 mt-0.5">
                                        {{ $siteUrl }}
                                    </p>

                                    <div class="flex flex-wrap items-center gap-3 mt-2 text-[11px] text-slate-500">
                                        @if($publish->wp_post_id)
                                            <span class="inline-flex items-center font-mono font-medium text-slate-700 bg-slate-100 px-2 py-0.5 rounded">
                                                WP Post ID: #{{ $publish->wp_post_id }}
                                            </span>
                                        @elseif($publish->blogger_post_id)
                                            <span class="inline-flex items-center font-mono font-medium text-slate-700 bg-slate-100 px-2 py-0.5 rounded">
                                                Blogger Post ID: #{{ $publish->blogger_post_id }}
                                            </span>
                                        @endif
                                        @if($publish->published_at)
                                            <span>•</span>
                                            <span>Waktu: {{ $publish->published_at->format('d M Y, H:i') }} WIB</span>
                                        @endif
                                    </div>

                                    @if($publish->error_message)
                                        <div class="mt-2.5 p-2.5 rounded-lg bg-rose-50 border border-rose-100 text-xs text-rose-700 leading-relaxed">
                                            <strong>Error:</strong> {{ $publish->error_message }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center gap-2 self-end md:self-auto shrink-0">
                                @if($publish->status === 'success' && $livePostUrl)
                                    <a href="{{ $livePostUrl }}" 
                                       target="_blank" 
                                       class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-xs transition cursor-pointer">
                                        <span>Buka Post Live</span>
                                        <i data-lucide="external-link" class="w-3.5 h-3.5 ml-1.5"></i>
                                    </a>
                                @elseif($publish->status === 'failed')
                                    <a href="{{ route('mass-publish.create', $article) }}" 
                                       class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-xs transition cursor-pointer">
                                        <span>Coba Lagi</span>
                                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 ml-1.5"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-2xl p-12 text-center border border-slate-200">
                    <div class="w-14 h-14 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="inbox" class="w-7 h-7"></i>
                    </div>
                    <h4 class="text-sm font-bold text-slate-800">Belum Ada Riwayat Publikasi</h4>
                    <p class="text-xs text-slate-500 mt-1">Artikel ini belum pernah dikirim ke website WordPress.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
