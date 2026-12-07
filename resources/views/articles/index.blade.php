<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight flex items-center">
                    <i data-lucide="pen-tool" class="w-6 h-6 mr-2.5 text-indigo-600"></i>
                    {{ __('AI Content') }}
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Kelola, tinjau, dan kelompokkan artikel hasil generate AI berdasarkan website WordPress target Anda.
                </p>
            </div>
            <a href="{{ route('articles.create') }}" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 border border-transparent rounded-xl font-medium text-sm text-white shadow-sm hover:shadow transition-all">
                <i data-lucide="sparkles" class="w-4 h-4 mr-2"></i> Generate Artikel Baru
            </a>
        </div>
    </x-slot>

    @if(session('success'))
        <div id="flashSuccess" class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl flex items-center shadow-sm">
            <i data-lucide="check-circle" class="w-5 h-5 mr-3 text-emerald-600 shrink-0"></i>
            <span class="text-sm font-medium">{!! session('success') !!}</span>
        </div>
    @endif
    @if(session('warning'))
        <div class="mb-6 p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl flex items-center shadow-sm">
            <i data-lucide="alert-triangle" class="w-5 h-5 mr-3 text-amber-600 shrink-0"></i>
            <span class="text-sm font-medium">{!! session('warning') !!}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl flex items-center shadow-sm">
            <i data-lucide="x-circle" class="w-5 h-5 mr-3 text-rose-600 shrink-0"></i>
            <span class="text-sm font-medium">{!! session('error') !!}</span>
        </div>
    @endif

    <!-- Dynamic Website Filter Tabs (Seamless AJAX Switching) -->
    <div class="mb-6" id="siteTabsContainer">
        <div class="flex items-center space-x-2 border-b border-gray-200 pb-3 overflow-x-auto no-scrollbar">
            <!-- All Sites Tab -->
            <a href="{{ route('articles.index', ['site_id' => 'all']) }}" 
               class="site-tab-link inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold transition-all whitespace-nowrap {{ empty($siteFilter) || $siteFilter === 'all' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200' }}">
                <i data-lucide="layers" class="w-3.5 h-3.5 mr-2 {{ empty($siteFilter) || $siteFilter === 'all' ? 'text-white' : 'text-gray-400' }}"></i>
                <span>Semua Website</span>
                <span class="ml-2 px-1.5 py-0.5 rounded-full text-[10px] {{ empty($siteFilter) || $siteFilter === 'all' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600' }}">
                    {{ $totalArticlesCount }}
                </span>
            </a>

            <!-- Dynamic Site Tabs (from connected WordPress Sites) -->
            @foreach($sites as $site)
                @php
                    $isActive = ($siteFilter == $site->id);
                @endphp
                <a href="{{ route('articles.index', ['site_id' => $site->id]) }}" 
                   class="site-tab-link inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold transition-all whitespace-nowrap {{ $isActive ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200' }}">
                    <img src="{{ $site->favicon_url }}" 
                         alt="{{ $site->name }}" 
                         class="w-4 h-4 rounded object-contain mr-2 shrink-0 {{ $isActive ? 'brightness-110' : '' }}"
                         onerror="this.onerror=null; this.src='https://s.w.org/favicon.ico?2';">
                    <span class="truncate max-w-[150px]">{{ $site->name }}</span>
                    <span class="ml-2 px-1.5 py-0.5 rounded-full text-[10px] {{ $isActive ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600' }}">
                        {{ $site->articles_count }}
                    </span>
                </a>
            @endforeach

            <!-- Dynamic Blogger Tabs -->
            @if(isset($bloggerSites))
                @foreach($bloggerSites as $bSite)
                    @php
                        $isBloggerActive = ($siteFilter === 'blogger_' . $bSite->id);
                    @endphp
                    <a href="{{ route('articles.index', ['site_id' => 'blogger_' . $bSite->id]) }}" 
                       class="site-tab-link inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold transition-all whitespace-nowrap {{ $isBloggerActive ? 'bg-orange-600 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-orange-50/50 border border-gray-200' }}">
                        <img src="{{ $bSite->favicon_url }}" 
                             alt="{{ $bSite->name }}" 
                             class="w-4 h-4 rounded object-contain mr-2 shrink-0 {{ $isBloggerActive ? 'brightness-110' : '' }}"
                             onerror="this.onerror=null; this.src='{{ asset('image/blogger.png') }}';">
                        <span class="truncate max-w-[150px]">{{ $bSite->name }}</span>
                        <span class="ml-2 px-1.5 py-0.5 rounded-full text-[10px] {{ $isBloggerActive ? 'bg-white/20 text-white' : 'bg-orange-100 text-orange-700' }}">
                            {{ $bSite->articles_count ?? 0 }}
                        </span>
                    </a>
                @endforeach
            @endif

            <!-- Unassigned / Free Drafts Tab (if any exists) -->
            @if($unassignedCount > 0)
                @php
                    $isUnassignedActive = ($siteFilter === 'unassigned');
                @endphp
                <a href="{{ route('articles.index', ['site_id' => 'unassigned']) }}" 
                   class="site-tab-link inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold transition-all whitespace-nowrap {{ $isUnassignedActive ? 'bg-slate-700 text-white shadow-sm' : 'bg-white text-gray-500 hover:bg-gray-50 border border-dashed border-gray-300' }}">
                    <i data-lucide="help-circle" class="w-3.5 h-3.5 mr-1.5 text-gray-400"></i>
                    <span>Belum Ditautkan</span>
                    <span class="ml-1.5 px-1.5 py-0.5 rounded-full text-[10px] {{ $isUnassignedActive ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600' }}">
                        {{ $unassignedCount }}
                    </span>
                </a>
            @endif
        </div>
    </div>

    <!-- Articles Table Container -->
    <div id="articlesTableContainer" class="relative bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden transition-all duration-200">
        <!-- Sleek Loading Shimmer Overlay -->
        <div id="tableLoadingOverlay" class="hidden absolute inset-0 bg-white/75 backdrop-blur-[1px] z-20 flex flex-col items-center justify-center gap-2.5 transition-opacity">
            <div class="w-8 h-8 border-3 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
            <span class="text-xs font-semibold text-indigo-700">Memuat artikel...</span>
        </div>

        @if($articles->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-600">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50/80 border-b border-gray-200">
                        <tr>
                            <!-- Checkbox Column -->
                            <th scope="col" class="w-4 p-4 pl-6">
                                <div class="flex items-center">
                                    <input type="checkbox" 
                                           id="selectAllArticles" 
                                           onchange="toggleSelectAllArticles(this.checked)" 
                                           class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500 cursor-pointer" 
                                           title="Pilih Semua di Halaman Ini">
                                </div>
                            </th>
                            <th scope="col" class="px-6 py-4 font-semibold">Artikel</th>
                            <th scope="col" class="px-6 py-4 font-semibold">Website</th>
                            <th scope="col" class="px-6 py-4 font-semibold">Kategori Berita</th>
                            <th scope="col" class="px-6 py-4 font-semibold">Status Publikasi</th>
                            <th scope="col" class="px-6 py-4 font-semibold">Dibuat</th>
                            <th scope="col" class="px-6 py-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($articles as $article)
                            @php
                                $targetSite = $article->wordpressSite;
                                $latestPublish = $article->publishes->sortByDesc('created_at')->first();
                            @endphp
                            <tr class="hover:bg-slate-50/60 transition-colors" id="article_row_{{ $article->id }}">
                                <!-- Checkbox Column -->
                                <td class="w-4 p-4 pl-6">
                                    <div class="flex items-center">
                                        <input type="checkbox" 
                                               name="article_ids[]" 
                                               value="{{ $article->id }}" 
                                               onchange="handleArticleCheck()" 
                                               class="article-checkbox w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500 cursor-pointer">
                                    </div>
                                </td>

                                <!-- Column 1: Title -->
                                <td class="px-6 py-4">
                                    <div class="max-w-md">
                                        <a href="{{ route('articles.edit', $article) }}" class="font-bold text-gray-900 hover:text-indigo-600 transition block text-sm line-clamp-1" title="{{ $article->title }}">
                                            {{ $article->title }}
                                        </a>
                                    </div>
                                </td>

                                <!-- Column 2: Target Website -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($targetSite)
                                        <div class="flex items-center space-x-2.5">
                                            <div class="w-8 h-8 rounded-lg bg-white border border-slate-200 p-1 flex items-center justify-center shrink-0 shadow-xs">
                                                <img src="{{ $targetSite->favicon_url }}" 
                                                     alt="{{ $targetSite->name }}" 
                                                     class="w-5 h-5 object-contain rounded"
                                                     onerror="this.onerror=null; this.src='https://s.w.org/favicon.ico?2';">
                                            </div>
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-1.5">
                                                    <span class="font-bold text-gray-900 text-xs block truncate max-w-[150px]" title="{{ $targetSite->name }}">
                                                        {{ $targetSite->name }}
                                                    </span>
                                                    @if(($siteFilter ?? 'all') === 'all')
                                                        <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100 uppercase">WP</span>
                                                    @endif
                                                </div>
                                                <a href="{{ $targetSite->url }}" target="_blank" class="text-[11px] text-gray-400 hover:text-indigo-600 flex items-center truncate max-w-[170px]" title="{{ $targetSite->url }}">
                                                    <span class="truncate">{{ parse_url($targetSite->url, PHP_URL_HOST) ?: $targetSite->url }}</span>
                                                    <i data-lucide="external-link" class="w-2.5 h-2.5 ml-1 shrink-0"></i>
                                                </a>
                                            </div>
                                        </div>
                                    @elseif($article->bloggerSite)
                                        @php $bSite = $article->bloggerSite; @endphp
                                        <div class="flex items-center space-x-2.5">
                                            <div class="w-8 h-8 rounded-lg bg-orange-50 border border-orange-200 p-1 flex items-center justify-center shrink-0 shadow-xs">
                                                <img src="{{ $bSite->favicon_url }}" 
                                                     alt="{{ $bSite->name }}" 
                                                     class="w-5 h-5 object-contain rounded"
                                                     onerror="this.onerror=null; this.src='{{ asset('image/blogger.png') }}';">
                                            </div>
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-1.5">
                                                    <span class="font-bold text-gray-900 text-xs block truncate max-w-[150px]" title="{{ $bSite->name }}">
                                                        {{ $bSite->name }}
                                                    </span>
                                                    @if(($siteFilter ?? 'all') === 'all')
                                                        <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-orange-100 text-orange-700 border border-orange-200 uppercase">Blogger</span>
                                                    @endif
                                                </div>
                                                <a href="{{ $bSite->url }}" target="_blank" class="text-[11px] text-gray-400 hover:text-orange-600 flex items-center truncate max-w-[170px]" title="{{ $bSite->url }}">
                                                    <span class="truncate">{{ $bSite->clean_host }}</span>
                                                    <i data-lucide="external-link" class="w-2.5 h-2.5 ml-1 shrink-0"></i>
                                                </a>
                                            </div>
                                        </div>
                                    @else
                                        <span class="inline-flex items-center text-[11px] text-gray-400 bg-gray-50 border border-dashed border-gray-200 px-2 py-1 rounded-md">
                                            <i data-lucide="help-circle" class="w-3 h-3 mr-1 text-gray-400"></i> Belum ditautkan
                                        </span>
                                    @endif
                                </td>

                                <!-- Column 3: Kategori Berita -->
                                <td class="px-6 py-4">
                                    @if(!empty($article->categories) && is_array($article->categories) && count($article->categories) > 0)
                                        <div class="flex flex-wrap gap-1 max-w-[200px]">
                                            @foreach($article->categories as $category)
                                                @php
                                                    $catName = is_array($category) ? ($category['name'] ?? '') : $category;
                                                @endphp
                                                @if(!empty($catName))
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-indigo-50 text-indigo-700 border border-indigo-100">
                                                        <i data-lucide="tag" class="w-2.5 h-2.5 mr-1 text-indigo-400 shrink-0"></i>
                                                        <span class="truncate max-w-[120px]">{{ $catName }}</span>
                                                    </span>
                                                @endif
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="inline-flex items-center text-[11px] text-gray-400 bg-gray-50 border border-dashed border-gray-200 px-2 py-0.5 rounded">
                                            Tanpa Kategori
                                        </span>
                                    @endif
                                </td>

                                <!-- Column 4: Publish Status -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($latestPublish && $latestPublish->status === 'success')
                                        @php
                                            $pubMode = $latestPublish->publish_mode ?? 'publish';
                                            $isBlogger = $latestPublish->platform === 'blogger';
                                            $platformLabel = $isBlogger ? 'Blogger' : 'WP';
                                        @endphp
                                        @if($pubMode === 'draft')
                                            <div>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span> Draf di {{ $platformLabel }}
                                                </span>
                                                <a href="{{ route('mass-publish.create', $article) }}"
                                                   class="text-[11px] text-amber-600 hover:text-amber-800 flex items-center font-medium mt-1 hover:underline"
                                                   title="Publikasikan artikel ini">
                                                    Publikasikan <i data-lucide="send" class="w-3 h-3 ml-1"></i>
                                                </a>
                                            </div>
                                        @elseif($pubMode === 'future')
                                            <div>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500 mr-1.5"></span> Terjadwal di {{ $platformLabel }}
                                                </span>
                                            </div>
                                        @elseif($isBlogger)
                                            <div>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-orange-50 text-orange-700 border border-orange-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-orange-500 mr-1.5"></span> Terbit di Blogger
                                                </span>
                                                @if(!empty($latestPublish->blogger_url))
                                                    <a href="{{ $latestPublish->blogger_url }}" 
                                                       target="_blank" 
                                                       class="text-[11px] text-orange-600 hover:text-orange-800 flex items-center font-medium mt-1 hover:underline"
                                                       title="Buka Post Live di Google Blogger">
                                                        Lihat Post Live <i data-lucide="external-link" class="w-3 h-3 ml-1"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        @else
                                            <div>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span> Terbit di WP
                                                </span>
                                                @if($targetSite && $latestPublish->wp_post_id)
                                                    <a href="{{ route('seo.tracker.visit_link', ['site_id' => $targetSite->id, 'url' => rtrim($targetSite->url, '/') . '/?p=' . $latestPublish->wp_post_id]) }}" 
                                                       target="_blank" 
                                                       class="text-[11px] text-indigo-600 hover:text-indigo-800 flex items-center font-medium mt-1 hover:underline"
                                                       title="Buka Post Live di WordPress (Merekam +1 Tayangan)">
                                                        Lihat Post Live <i data-lucide="external-link" class="w-3 h-3 ml-1"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        @endif
                                    @elseif($latestPublish && $latestPublish->status === 'processing')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                            <svg class="animate-spin -ml-0.5 mr-1.5 h-3 w-3 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                            Sedang Diposting
                                        </span>
                                    @elseif($latestPublish && $latestPublish->status === 'failed')
                                        <div>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200" title="{{ $latestPublish->error_message }}">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 mr-1.5"></span> Gagal Publish
                                            </span>
                                            <a href="{{ route('mass-publish.create', $article) }}" class="text-[11px] text-rose-600 hover:underline block mt-1">Coba lagi</a>
                                        </div>
                                    @else
                                        <div>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400 mr-1.5"></span> Draf Lokal
                                            </span>
                                            <a href="{{ route('mass-publish.create', $article) }}" class="text-[11px] text-emerald-600 hover:text-emerald-700 font-medium flex items-center mt-1 hover:underline">
                                                <i data-lucide="send" class="w-3 h-3 mr-1"></i> Publikasikan
                                            </a>
                                        </div>
                                    @endif
                                </td>

                                <!-- Column 5: Date -->
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500">
                                    <span class="font-medium text-gray-700">{{ $article->created_at->format('d M Y') }}</span>
                                    <span class="block text-[11px] text-gray-400">{{ $article->created_at->format('H:i') }}</span>
                                </td>

                                <!-- Column 6: Actions -->
                                <td class="px-6 py-4 text-right whitespace-nowrap space-x-1.5">
                                    <!-- Edit -->
                                    <a href="{{ route('articles.edit', $article) }}" class="inline-flex items-center justify-center w-8 h-8 text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition" title="Edit Artikel">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>
                                    <!-- Publish -->
                                    <a href="{{ route('mass-publish.create', $article) }}" class="inline-flex items-center justify-center w-8 h-8 text-emerald-600 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 rounded-lg transition" title="Publikasikan Artikel">
                                        <i data-lucide="send" class="w-4 h-4"></i>
                                    </a>
                                    <!-- Custom Delete Modal Trigger -->
                                    <button type="button" 
                                            onclick="openSingleDeleteModal({{ $article->id }}, '{{ addslashes($article->title) }}')" 
                                            class="inline-flex items-center justify-center w-8 h-8 text-rose-600 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 rounded-lg transition" 
                                            title="Hapus Artikel">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                {{ $articles->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16 px-4">
                <div class="mx-auto w-16 h-16 bg-indigo-50 rounded-2xl flex items-center justify-center mb-4 text-indigo-600">
                    <i data-lucide="file-question" class="w-8 h-8"></i>
                </div>
                @if(!empty($siteFilter) && $siteFilter !== 'all')
                    @php
                        $filteredSite = $sites->firstWhere('id', $siteFilter);
                    @endphp
                    <h3 class="text-base font-bold text-gray-900 mb-1">
                        Belum Ada Artikel untuk Website {{ $filteredSite ? $filteredSite->name : '' }}
                    </h3>
                    <p class="text-xs text-gray-500 max-w-md mx-auto mb-5">
                        Anda belum memiliki artikel yang dikhususkan atau dipublikasikan untuk website ini.
                    </p>
                    <div class="flex items-center justify-center space-x-3">
                        <a href="{{ route('articles.index', ['site_id' => 'all']) }}" class="site-tab-link px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-xl text-xs font-medium hover:bg-gray-50 transition shadow-xs">
                            Lihat Semua Artikel
                        </a>
                        <a href="{{ route('articles.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-medium hover:bg-indigo-700 transition shadow-sm">
                            <i data-lucide="sparkles" class="w-3.5 h-3.5 inline mr-1"></i> Generate Artikel Sekarang
                        </a>
                    </div>
                @else
                    <h3 class="text-base font-bold text-gray-900 mb-1">Belum Ada Artikel</h3>
                    <p class="text-xs text-gray-500 max-w-md mx-auto mb-5">
                        Mulai buat konten otomatis pertama Anda dengan kecerdasan buatan (AI) untuk WordPress.
                    </p>
                    <a href="{{ route('articles.create') }}" class="inline-flex items-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-medium text-xs shadow-sm transition">
                        <i data-lucide="sparkles" class="w-4 h-4 mr-2"></i> Generate Artikel Pertama
                    </a>
                @endif
            </div>
        @endif
    </div>

    <!-- Floating Bulk Action Bar (muncul otomatis saat ada artikel dicentang) -->
    <div id="bulkActionBar" class="fixed bottom-6 inset-x-0 mx-auto w-fit max-w-xl z-40 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none">
        <div class="bg-gray-900/95 backdrop-blur-md text-white px-5 py-3 rounded-2xl shadow-2xl border border-gray-700 flex items-center gap-4 pointer-events-auto">
            <div class="flex items-center gap-2 pr-3 border-r border-gray-700">
                <span class="w-2.5 h-2.5 rounded-full bg-indigo-400 animate-pulse"></span>
                <span class="text-xs font-semibold text-gray-200">
                    <strong id="selectedCount" class="text-white font-bold text-sm">0</strong> artikel dipilih
                </span>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" 
                        onclick="deselectAllArticles()" 
                        class="px-3 py-1.5 text-xs text-gray-300 hover:text-white hover:bg-gray-800 rounded-lg transition font-medium cursor-pointer">
                    Batal Pilih
                </button>
                <button type="button" 
                        onclick="openBulkDeleteModal()" 
                        id="btnBulkDelete" 
                        class="px-4 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-semibold transition flex items-center gap-1.5 shadow-md hover:shadow-lg focus:ring-2 focus:ring-rose-500/50 cursor-pointer">
                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                    <span>Hapus Terpilih</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Hidden Form for Bulk Delete -->
    <form id="bulkDeleteForm" action="{{ route('articles.bulk-destroy') }}" method="POST" class="hidden">
        @csrf
        <div id="bulkDeleteInputs"></div>
    </form>

    <!-- Hidden Form for Single Delete -->
    <form id="singleDeleteForm" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <!-- ======================================================== -->
    <!-- CUSTOM CONFIRMATION MODAL (TAILWIND UI MODERN)           -->
    <!-- ======================================================== -->
    <div id="deleteConfirmModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modalTitle" role="dialog" aria-modal="true">
        <!-- Backdrop Blur -->
        <div id="modalBackdrop" 
             onclick="closeDeleteModal()" 
             class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs transition-opacity duration-200 opacity-0"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <!-- Modal Card -->
            <div id="modalCard" 
                 class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all duration-200 sm:my-8 sm:w-full sm:max-w-md p-6 scale-95 opacity-0 border border-slate-100">
                
                <!-- Close Button -->
                <button type="button" 
                        onclick="closeDeleteModal()" 
                        class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-1.5 rounded-lg transition hover:bg-slate-100 cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>

                <!-- Warning Icon & Title -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-14 h-14 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center mb-3.5 text-rose-600 shadow-2xs">
                        <i data-lucide="trash-2" class="w-7 h-7"></i>
                    </div>
                    <h3 id="modalTitle" class="text-base font-bold text-slate-900 leading-snug">
                        Konfirmasi Hapus Artikel
                    </h3>
                    <p id="modalDescription" class="text-xs text-slate-500 mt-2 leading-relaxed px-2">
                        Apakah Anda yakin ingin menghapus artikel yang dipilih? Tindakan ini bersifat permanen dan tidak dapat dibatalkan.
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="mt-6 flex flex-col sm:flex-row-reverse items-center gap-2.5">
                    <button type="button" 
                            id="modalConfirmBtn" 
                            onclick="submitDeleteAction()" 
                            class="w-full sm:w-auto flex-1 inline-flex items-center justify-center px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-semibold transition-all shadow-sm hover:shadow-md focus:ring-4 focus:ring-rose-500/20 cursor-pointer">
                        <i data-lucide="trash-2" class="w-4 h-4 mr-1.5"></i>
                        <span id="modalConfirmBtnText">Ya, Hapus Sekarang</span>
                    </button>
                    <button type="button" 
                            onclick="closeDeleteModal()" 
                            class="w-full sm:w-auto px-5 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 hover:text-slate-900 rounded-xl text-xs font-semibold transition-all shadow-2xs cursor-pointer">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // ========================================================
        // 1. CHECKBOX & BULK ACTION BAR LOGIC
        // ========================================================
        function handleArticleCheck() {
            const checkboxes = document.querySelectorAll('.article-checkbox');
            const checkedBoxes = document.querySelectorAll('.article-checkbox:checked');
            const selectAll = document.getElementById('selectAllArticles');
            const bulkBar = document.getElementById('bulkActionBar');
            const countText = document.getElementById('selectedCount');

            const count = checkedBoxes.length;

            if (countText) countText.textContent = count;

            if (selectAll) {
                selectAll.checked = (checkboxes.length > 0 && count === checkboxes.length);
                selectAll.indeterminate = (count > 0 && count < checkboxes.length);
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

        function toggleSelectAllArticles(checked) {
            document.querySelectorAll('.article-checkbox').forEach(cb => {
                cb.checked = checked;
            });
            handleArticleCheck();
        }

        function deselectAllArticles() {
            toggleSelectAllArticles(false);
        }

        function resetBulkSelection() {
            const selectAll = document.getElementById('selectAllArticles');
            if (selectAll) {
                selectAll.checked = false;
                selectAll.indeterminate = false;
            }
            deselectAllArticles();
        }

        // ========================================================
        // 2. CUSTOM DELETE CONFIRMATION MODAL LOGIC
        // ========================================================
        let pendingDeleteType = null; // 'bulk' or 'single'
        let pendingSingleArticleId = null;

        function openBulkDeleteModal() {
            const checkedBoxes = document.querySelectorAll('.article-checkbox:checked');
            const count = checkedBoxes.length;

            if (count === 0) {
                alert('Silakan pilih minimal satu artikel untuk dihapus.');
                return;
            }

            pendingDeleteType = 'bulk';
            pendingSingleArticleId = null;

            const titleEl = document.getElementById('modalTitle');
            const descEl = document.getElementById('modalDescription');
            const btnTextEl = document.getElementById('modalConfirmBtnText');

            if (titleEl) titleEl.textContent = 'Hapus Artikel Terpilih?';
            if (descEl) {
                descEl.innerHTML = `Apakah Anda yakin ingin menghapus <strong class="text-slate-900 font-bold">${count} artikel</strong> yang dipilih?<br>Tindakan ini bersifat permanen dan artikel yang telah dihapus tidak dapat dipulihkan.`;
            }
            if (btnTextEl) btnTextEl.textContent = `Ya, Hapus (${count} Artikel)`;

            showModal();
        }

        function openSingleDeleteModal(articleId, articleTitle) {
            pendingDeleteType = 'single';
            pendingSingleArticleId = articleId;

            const titleEl = document.getElementById('modalTitle');
            const descEl = document.getElementById('modalDescription');
            const btnTextEl = document.getElementById('modalConfirmBtnText');

            if (titleEl) titleEl.textContent = 'Hapus Artikel Ini?';
            if (descEl) {
                descEl.innerHTML = `Apakah Anda yakin ingin menghapus artikel:<br><strong class="text-slate-900 font-bold block mt-1 line-clamp-2">"${articleTitle}"</strong><br><span class="text-slate-400">Tindakan ini bersifat permanen dan tidak dapat dipulihkan.</span>`;
            }
            if (btnTextEl) btnTextEl.textContent = 'Ya, Hapus Artikel';

            showModal();
        }

        function showModal() {
            const modal = document.getElementById('deleteConfirmModal');
            const backdrop = document.getElementById('modalBackdrop');
            const card = document.getElementById('modalCard');
            const btn = document.getElementById('modalConfirmBtn');

            if (btn) {
                btn.disabled = false;
            }

            if (!modal) return;

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');

            requestAnimationFrame(() => {
                if (backdrop) {
                    backdrop.classList.remove('opacity-0');
                    backdrop.classList.add('opacity-100');
                }
                if (card) {
                    card.classList.remove('scale-95', 'opacity-0');
                    card.classList.add('scale-100', 'opacity-100');
                }
            });

            if (window.lucide) lucide.createIcons();
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteConfirmModal');
            const backdrop = document.getElementById('modalBackdrop');
            const card = document.getElementById('modalCard');

            if (backdrop) {
                backdrop.classList.remove('opacity-100');
                backdrop.classList.add('opacity-0');
            }
            if (card) {
                card.classList.remove('scale-100', 'opacity-100');
                card.classList.add('scale-95', 'opacity-0');
            }

            setTimeout(() => {
                if (modal) modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
                pendingDeleteType = null;
                pendingSingleArticleId = null;
            }, 200);
        }

        function submitDeleteAction() {
            const btn = document.getElementById('modalConfirmBtn');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = `<svg class="animate-spin -ml-0.5 mr-1.5 h-3.5 w-3.5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> Menghapus...`;
            }

            if (pendingDeleteType === 'bulk') {
                const checkedBoxes = document.querySelectorAll('.article-checkbox:checked');
                const container = document.getElementById('bulkDeleteInputs');
                if (container) {
                    container.innerHTML = '';
                    checkedBoxes.forEach(cb => {
                        const hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.name = 'article_ids[]';
                        hiddenInput.value = cb.value;
                        container.appendChild(hiddenInput);
                    });
                }
                document.getElementById('bulkDeleteForm').submit();
            } else if (pendingDeleteType === 'single' && pendingSingleArticleId) {
                const singleForm = document.getElementById('singleDeleteForm');
                if (singleForm) {
                    singleForm.action = `/articles/${pendingSingleArticleId}`;
                    singleForm.submit();
                }
            }
        }

        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('deleteConfirmModal');
                if (modal && !modal.classList.contains('hidden')) {
                    closeDeleteModal();
                }
            }
        });

        // ========================================================
        // 3. INSTANT AJAX TAB SWITCHING & PAGINATION (NO FULL RELOAD)
        // ========================================================
        function showTableLoading() {
            const overlay = document.getElementById('tableLoadingOverlay');
            if (overlay) {
                overlay.classList.remove('hidden');
            }
        }

        function hideTableLoading() {
            const overlay = document.getElementById('tableLoadingOverlay');
            if (overlay) {
                overlay.classList.add('hidden');
            }
        }

        async function navigateArticles(url, pushToHistory = true) {
            const tableContainer = document.getElementById('articlesTableContainer');
            const tabsContainer = document.getElementById('siteTabsContainer');
            if (!tableContainer) return;

            showTableLoading();

            try {
                const response = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) {
                    throw new Error(`Server status: ${response.status}`);
                }

                const html = await response.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                // 1. Replace table content seamlessly
                const newTable = doc.getElementById('articlesTableContainer');
                if (newTable) {
                    tableContainer.innerHTML = newTable.innerHTML;
                }

                // 2. Replace site tabs to update active styling and counts
                const newTabs = doc.getElementById('siteTabsContainer');
                if (newTabs && tabsContainer) {
                    tabsContainer.innerHTML = newTabs.innerHTML;
                }

                // 3. Update browser URL history without page reload
                if (pushToHistory) {
                    window.history.pushState({ url: url }, '', url);
                }

                // 4. Reinitialize icons and selection handlers
                if (window.lucide) {
                    lucide.createIcons();
                }
                resetBulkSelection();

            } catch (err) {
                console.error('Seamless navigation error, fallback to full page load:', err);
                window.location.href = url;
            } finally {
                hideTableLoading();
            }
        }

        // Intercept Tab Clicks & Pagination Clicks via event delegation
        document.addEventListener('click', function(e) {
            // Site tab clicks
            const tabLink = e.target.closest('.site-tab-link');
            if (tabLink && tabLink.href) {
                e.preventDefault();
                navigateArticles(tabLink.href);
                return;
            }

            // Pagination link clicks inside table container
            const pageLink = e.target.closest('#articlesTableContainer .pagination a, #articlesTableContainer nav[role="navigation"] a');
            if (pageLink && pageLink.href) {
                e.preventDefault();
                navigateArticles(pageLink.href);
                return;
            }
        });

        // Handle Browser Back / Forward buttons without full reload
        window.addEventListener('popstate', function(e) {
            navigateArticles(window.location.href, false);
        });

        // Initial setup
        document.addEventListener('DOMContentLoaded', function() {
            handleArticleCheck();
            if (window.lucide) lucide.createIcons();
        });
    </script>
</x-app-layout>