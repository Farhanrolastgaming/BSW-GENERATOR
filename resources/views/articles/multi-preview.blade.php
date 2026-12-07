<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div class="flex items-center">
                <a href="{{ route('articles.create') }}" class="text-gray-500 hover:text-indigo-600 mr-3">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                </a>
                <div>
                    <h2 class="font-bold text-xl text-gray-900 leading-tight">
                        {{ __('Review & Edit Artikel AI') }}
                    </h2>
                    <p class="text-xs text-gray-500 mt-0.5">Tinjau, edit teks konten, dan lengkapi thumbnail untuk setiap website sebelum dipublikasikan.</p>
                </div>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                <i data-lucide="layers" class="w-3.5 h-3.5 mr-1.5 text-indigo-500"></i> {{ count($previewItems) }} Website
            </span>
        </div>
    </x-slot>

    @if(session('warning'))
        <div class="mb-6 p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl flex items-center shadow-sm">
            <i data-lucide="alert-triangle" class="w-5 h-5 mr-3 text-amber-600 shrink-0"></i>
            <div>{{ session('warning') }}</div>
        </div>
    @endif

    <form action="{{ route('articles.multi-confirm-publish') }}" method="POST" id="confirmPublishForm">
        @csrf

        <div class="space-y-5 max-w-7xl mx-auto pb-6">
            @php
                $totalArticles = count($previewItems);
                $filledThumbnails = collect($previewItems)->filter(fn($i) => !empty($i['article']->featured_image_url))->count();
            @endphp

            <!-- Status Bar Ringkas & Quick Controls -->
            <div class="bg-white rounded-2xl p-4 sm:px-5 sm:py-3.5 border border-slate-200 shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-indigo-50 text-indigo-700 font-bold text-xs border border-indigo-100">
                            {{ $totalArticles }}
                        </span>
                        <div>
                            <h3 class="text-xs font-bold text-slate-800 leading-tight">Artikel Siap Direview</h3>
                            <p class="text-[11px] text-slate-400">Pilih website di sebelah kiri untuk melihat dan mengedit artikelnya.</p>
                        </div>
                    </div>

                    <span class="hidden sm:inline-block text-slate-200">|</span>

                    <!-- Thumbnail Status Badge -->
                    <div id="thumb-status-badge" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs {{ $filledThumbnails === $totalArticles && $totalArticles > 0 ? 'font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200' : 'font-medium bg-amber-50 text-amber-800 border border-amber-200' }}">
                        @if($filledThumbnails === $totalArticles && $totalArticles > 0)
                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-600"></i>
                            Semua Thumbnail Terpasang ({{ $filledThumbnails }}/{{ $totalArticles }})
                        @else
                            <i data-lucide="image" class="w-3.5 h-3.5 text-amber-600"></i>
                            <span id="thumb-filled-count">{{ $filledThumbnails }}</span>/{{ $totalArticles }} Thumbnail Terpasang
                        @endif
                    </div>
                </div>

                <!-- Quick Checkbox & Navigation Controls -->
                <div class="flex items-center gap-3 text-xs w-full md:w-auto justify-between md:justify-end pt-2 md:pt-0 border-t md:border-t-0 border-slate-100">
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="toggleSelectAllArticles(true)" class="font-medium text-indigo-600 hover:text-indigo-800 hover:underline">
                            Pilih Semua
                        </button>
                        <span class="text-slate-300">|</span>
                        <button type="button" onclick="toggleSelectAllArticles(false)" class="font-medium text-slate-500 hover:text-slate-700 hover:underline">
                            Batal Pilih
                        </button>
                    </div>

                    <a href="{{ route('articles.create') }}" class="px-3 py-1.5 border border-slate-200 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition flex items-center gap-1 font-medium shadow-2xs">
                        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Ubah Topik
                    </a>
                </div>
            </div>

            <!-- SPLIT-SCREEN CONTAINER (Master-Detail) -->
            <div class="flex flex-col lg:flex-row gap-5 items-start w-full">
                
                <!-- ============================================== -->
                <!-- LEFT PANEL: Compact Website List (~320px)      -->
                <!-- ============================================== -->
                <div class="w-full lg:w-80 shrink-0 lg:sticky lg:top-4 space-y-3">
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                        <div class="p-3.5 border-b border-gray-100 bg-gray-50/80 flex items-center justify-between">
                            <h4 class="font-bold text-gray-900 text-xs uppercase tracking-wider flex items-center">
                                <i data-lucide="globe" class="w-3.5 h-3.5 mr-1.5 text-indigo-600"></i>
                                Website Target ({{ $totalArticles }})
                            </h4>
                            <span class="text-[10px] text-gray-400">Klik untuk edit</span>
                        </div>

                        <div class="divide-y divide-gray-100 max-h-[calc(100vh-210px)] overflow-y-auto" id="siteNavList">
                            @foreach($previewItems as $index => $item)
                                @php
                                    $article = $item['article'];
                                    $parsedUrl = parse_url($item['site_url']);
                                    $domain = $parsedUrl['host'] ?? '';
                                    $faviconUrl = !empty($domain) ? "https://www.google.com/s2/favicons?domain={$domain}&sz=64" : 'https://s.w.org/favicon.ico?2';
                                    $isFirst = ($index === 0);
                                @endphp
                                <div id="site_nav_{{ $article->id }}" 
                                     onclick="switchArticle({{ $article->id }})" 
                                     class="site-nav-card p-3 cursor-pointer transition-all border-l-4 {{ $isFirst ? 'bg-indigo-50/80 border-indigo-600 shadow-2xs' : 'border-transparent hover:bg-slate-50/80' }}">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex items-start space-x-2.5 min-w-0">
                                            <div class="pt-0.5">
                                                <input type="checkbox" 
                                                       name="confirm_article_ids[]" 
                                                       value="{{ $article->id }}" 
                                                       id="cb_site_{{ $article->id }}"
                                                       checked 
                                                       onclick="event.stopPropagation(); updateSelectionCount();" 
                                                       class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500 cursor-pointer shrink-0">
                                            </div>
                                            <div class="w-7 h-7 rounded-lg bg-white border border-gray-200 p-1 flex items-center justify-center shrink-0 shadow-2xs">
                                                <img src="{{ $faviconUrl }}" 
                                                     alt="{{ $item['site_name'] }}" 
                                                     class="w-4 h-4 object-contain rounded"
                                                     onerror="this.onerror=null; this.src='https://s.w.org/favicon.ico?2';">
                                            </div>
                                            <div class="min-w-0">
                                                <h5 class="font-bold text-gray-900 text-xs truncate">{{ $item['site_name'] }}</h5>
                                                <p class="text-[11px] text-gray-500 truncate mt-0.5" title="{{ $article->title }}">
                                                    {{ $article->title }}
                                                </p>
                                                <div class="flex items-center gap-1.5 mt-1" id="nav_mode_badge_{{ $article->id }}">
                                                    @if(($item['publish_mode'] ?? 'draft') === 'publish')
                                                        <span class="text-[9px] font-semibold text-emerald-700 bg-emerald-50 px-1.5 py-0.2 rounded border border-emerald-200">Publish</span>
                                                    @elseif(($item['publish_mode'] ?? 'draft') === 'future')
                                                        <span class="text-[9px] font-semibold text-blue-700 bg-blue-50 px-1.5 py-0.2 rounded border border-blue-200">Jadwal</span>
                                                    @else
                                                        <span class="text-[9px] font-semibold text-amber-700 bg-amber-50 px-1.5 py-0.2 rounded border border-amber-200">Draft</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Thumbnail Indicator -->
                                        <div class="shrink-0 pt-0.5">
                                            <span id="nav_thumb_badge_{{ $article->id }}" 
                                                  class="inline-flex items-center justify-center w-6 h-6 rounded-lg text-xs {{ $article->featured_image_url ? 'bg-emerald-50 text-emerald-600 border border-emerald-200' : 'bg-gray-100 text-gray-400' }}" 
                                                  title="{{ $article->featured_image_url ? 'Thumbnail sudah terpasang' : 'Belum ada thumbnail' }}">
                                                <i data-lucide="{{ $article->featured_image_url ? 'image-check' : 'image' }}" class="w-3.5 h-3.5"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- ============================================== -->
                <!-- RIGHT PANEL: Focus Editor & Preview (flex-1)   -->
                <!-- ============================================== -->
                <div class="w-full flex-1 min-w-0 space-y-4">
                    @foreach($previewItems as $index => $item)
                        @php
                            $article = $item['article'];
                            $parsedUrl = parse_url($item['site_url']);
                            $domain = $parsedUrl['host'] ?? '';
                            $faviconUrl = !empty($domain) ? "https://www.google.com/s2/favicons?domain={$domain}&sz=64" : 'https://s.w.org/favicon.ico?2';
                            $isFirst = ($index === 0);
                        @endphp

                        <div id="editor_panel_{{ $article->id }}" 
                             class="article-editor-card {{ $isFirst ? '' : 'hidden' }} bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                            
                            <!-- Editor Header -->
                            <div class="px-5 py-3.5 bg-gradient-to-r from-gray-50 to-indigo-50/40 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center space-x-3 min-w-0">
                                    <div class="w-8 h-8 rounded-lg bg-white border border-gray-200 shadow-2xs flex items-center justify-center p-1 shrink-0">
                                        <img src="{{ $faviconUrl }}" 
                                             alt="{{ $item['site_name'] }}" 
                                             class="w-5 h-5 object-contain rounded"
                                             onerror="this.onerror=null; this.src='https://s.w.org/favicon.ico?2';">
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center space-x-2">
                                            <h4 class="font-bold text-gray-900 text-sm truncate">{{ $item['site_name'] }}</h4>
                                            <a href="{{ $item['site_url'] }}" target="_blank" class="text-[11px] text-indigo-600 hover:underline inline-flex items-center shrink-0">
                                                {{ parse_url($item['site_url'], PHP_URL_HOST) ?: $item['site_url'] }}
                                                <i data-lucide="external-link" class="w-2.5 h-2.5 ml-1"></i>
                                            </a>
                                        </div>
                                        <div class="text-[11px] text-gray-500 flex flex-wrap items-center gap-2 mt-0.5">
                                            <span>Topik: <strong class="text-gray-800">{{ $item['topic'] }}</strong></span>
                                            @if(!empty($item['context']))
                                                <span class="inline-flex items-center text-[10px] text-indigo-700 bg-indigo-50 border border-indigo-200 px-1.5 py-0.2 rounded max-w-[240px] truncate" title="Sudut Pandang: {{ $item['context'] }}">
                                                    <i data-lucide="sparkles" class="w-2.5 h-2.5 mr-1 shrink-0"></i>
                                                    <span class="truncate">{{ $item['context'] }}</span>
                                                </span>
                                            @endif
                                            <span>•</span>
                                            <span>Perkiraan: <strong class="text-gray-800">{{ str_word_count(strip_tags($article->content)) }} kata</strong></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('articles.edit', $article) }}" target="_blank" class="text-xs text-gray-600 hover:text-indigo-600 px-2.5 py-1 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 transition flex items-center shadow-2xs font-medium" title="Buka di tab baru untuk editor lengkap">
                                        <span>Tab Baru</span>
                                        <i data-lucide="arrow-up-right" class="w-3 h-3 ml-1"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- Editor Body: Side-by-Side 2 Sub-Columns Layout -->
                            <div class="p-5 space-y-4">
                                <!-- 1. Editable Title (Full Width) -->
                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <label for="title_{{ $article->id }}" class="text-xs font-bold uppercase tracking-wider text-gray-700 flex items-center">
                                            <i data-lucide="type" class="w-3.5 h-3.5 mr-1 text-indigo-600"></i> Judul Artikel
                                        </label>
                                        <span class="text-[11px] text-gray-400">
                                            <span id="title_chars_{{ $article->id }}">{{ strlen($article->title) }}</span> karakter
                                        </span>
                                    </div>
                                    <input type="text" 
                                           name="articles[{{ $article->id }}][title]" 
                                           id="title_{{ $article->id }}" 
                                           value="{{ $article->title }}" 
                                           oninput="document.getElementById('title_chars_{{ $article->id }}').textContent = this.value.length"
                                           class="w-full font-bold text-gray-900 text-sm rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3 shadow-2xs transition">
                                </div>

                                <!-- 2. Two Columns Layout: Left = Thumbnail, SEO & Options, Right = Content Editor -->
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                                    
                                    <!-- SUB-COL LEFT: Thumbnail, SEO & Options (col-span-5) -->
                                    <div class="md:col-span-5 space-y-3">
                                        <!-- Thumbnail Dropzone -->
                                        <div>
                                            <label class="text-xs font-bold uppercase tracking-wider text-gray-700 flex items-center mb-1">
                                                <i data-lucide="image" class="w-3.5 h-3.5 mr-1 text-indigo-600"></i> Thumbnail (Featured)
                                            </label>

                                            <div id="thumb-container-{{ $article->id }}" class="relative">
                                                <input type="file" 
                                                       id="file-input-{{ $article->id }}" 
                                                       accept="image/jpeg,image/png,image/webp,image/gif" 
                                                       class="hidden" 
                                                       onchange="handleAjaxUpload({{ $article->id }}, this.files[0])">

                                                <!-- Image Preview (when image exists) -->
                                                <div id="thumb-preview-{{ $article->id }}" 
                                                     class="{{ $article->featured_image_url ? '' : 'hidden' }} relative rounded-xl overflow-hidden border-2 border-slate-200 bg-slate-50 group h-36 shadow-xs transition hover:border-indigo-500">
                                                    <img id="thumb-img-{{ $article->id }}" src="{{ $article->featured_image_url ?? '' }}" alt="{{ $article->title }}" class="w-full h-full object-cover object-center">
                                                    
                                                    <div class="absolute inset-0 bg-slate-900/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-[11px] font-medium gap-2 backdrop-blur-[1px]">
                                                        <button type="button" 
                                                                onclick="document.getElementById('file-input-{{ $article->id }}').click()"
                                                                class="bg-white/20 hover:bg-white/30 text-white px-2.5 py-1.5 rounded-lg text-xs font-semibold backdrop-blur border border-white/20 transition flex items-center gap-1 cursor-pointer">
                                                            <i data-lucide="upload-cloud" class="w-3.5 h-3.5"></i>
                                                            <span>Upload</span>
                                                        </button>
                                                        <button type="button" 
                                                                onclick="openWpMediaModal({{ $article->id }}, {{ $item['site_id'] }})" 
                                                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-2.5 py-1.5 rounded-lg text-xs font-semibold shadow transition flex items-center gap-1 cursor-pointer">
                                                            <i data-lucide="images" class="w-3.5 h-3.5"></i>
                                                            <span>Dari WP</span>
                                                        </button>
                                                    </div>

                                                    <button type="button" 
                                                            onclick="event.stopPropagation(); handleAjaxRemove({{ $article->id }})" 
                                                            title="Hapus gambar"
                                                            class="absolute top-2 right-2 bg-rose-600 hover:bg-rose-700 text-white p-1 rounded-md text-xs shadow transition flex items-center z-10 cursor-pointer">
                                                        <i data-lucide="trash-2" class="w-3 h-3"></i>
                                                    </button>
                                                </div>

                                                <!-- Dropzone Area (when no image) -->
                                                <div id="thumb-dropzone-{{ $article->id }}" 
                                                     class="{{ $article->featured_image_url ? 'hidden' : '' }} border-2 border-dashed border-slate-300 hover:border-indigo-500 rounded-xl p-3 text-center bg-slate-50/60 hover:bg-indigo-50/40 transition-all group h-36 flex flex-col items-center justify-center">
                                                    <div id="dropzone-content-{{ $article->id }}" class="space-y-1.5">
                                                        <div class="flex items-center justify-center gap-1.5">
                                                            <button type="button" 
                                                                    onclick="document.getElementById('file-input-{{ $article->id }}').click()"
                                                                    class="inline-flex items-center gap-1 text-[11px] font-semibold text-indigo-700 bg-white hover:bg-indigo-50 border border-slate-200 hover:border-indigo-300 px-2.5 py-1 rounded-lg transition shadow-2xs cursor-pointer">
                                                                <i data-lucide="upload-cloud" class="w-3.5 h-3.5 text-indigo-600"></i>
                                                                <span>Upload Foto</span>
                                                            </button>
                                                            <span class="text-xs text-slate-300">|</span>
                                                            <button type="button" 
                                                                    onclick="openWpMediaModal({{ $article->id }}, {{ $item['site_id'] }})"
                                                                    class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-2.5 py-1 rounded-lg transition shadow-2xs cursor-pointer">
                                                                <i data-lucide="images" class="w-3.5 h-3.5 text-emerald-600"></i>
                                                                <span>Pilih dari WP</span>
                                                            </button>
                                                        </div>
                                                        <p class="text-[10px] text-gray-400">JPG, PNG, WebP atau ambil dari pustaka WordPress</p>
                                                    </div>
                                                    <div id="dropzone-loading-{{ $article->id }}" class="hidden py-2">
                                                        <svg class="animate-spin h-5 w-5 text-indigo-600 mx-auto mb-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                                        <p class="text-[10px] font-medium text-indigo-600">Mengunggah...</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Focus Keyphrase -->
                                        <div>
                                            <label for="keyword_{{ $article->id }}" class="text-[11px] font-semibold uppercase tracking-wider text-gray-600 block mb-1">
                                                Focus Keyphrase
                                            </label>
                                            <div class="relative">
                                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-gray-400">
                                                    <i data-lucide="hash" class="w-3.5 h-3.5"></i>
                                                </div>
                                                <input type="text" 
                                                       name="articles[{{ $article->id }}][focus_keyword]" 
                                                       id="keyword_{{ $article->id }}" 
                                                       value="{{ $article->focus_keyword ?? $item['topic'] }}" 
                                                       class="w-full pl-7 text-xs rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 py-1.5 font-medium text-gray-800">
                                            </div>
                                        </div>

                                        <!-- Meta Description -->
                                        <div>
                                            <div class="flex items-center justify-between mb-1">
                                                <label for="meta_{{ $article->id }}" class="text-[11px] font-semibold uppercase tracking-wider text-gray-600">
                                                    Meta Description
                                                </label>
                                                <span class="text-[10px] text-gray-400">
                                                    <span id="meta_chars_{{ $article->id }}">{{ strlen($article->meta_description ?? '') }}</span>/139
                                                </span>
                                            </div>
                                            <textarea name="articles[{{ $article->id }}][meta_description]" 
                                                      id="meta_{{ $article->id }}" 
                                                      rows="3" 
                                                      oninput="document.getElementById('meta_chars_{{ $article->id }}').textContent = this.value.length"
                                                      class="w-full text-xs rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 leading-relaxed text-gray-700">{{ $article->meta_description }}</textarea>
                                        </div>

                                        <!-- Kategori / Label Terpilih -->
                                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                                            <div class="flex items-center justify-between mb-1.5">
                                                <label class="text-[11px] font-bold uppercase tracking-wider text-gray-700 flex items-center">
                                                    <i data-lucide="folder-tree" class="w-3.5 h-3.5 mr-1 text-indigo-600"></i> Kategori / Label
                                                </label>
                                            </div>
                                            <div class="flex flex-wrap gap-1">
                                                @if(!empty($item['category_names']))
                                                    @foreach($item['category_names'] as $catName)
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                            <i data-lucide="check" class="w-2.5 h-2.5 mr-1 text-indigo-500"></i> {{ $catName }}
                                                        </span>
                                                    @endforeach
                                                @else
                                                    <span class="text-[11px] text-gray-400 italic">Tanpa Kategori (Uncategorized)</span>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Opsi Publikasi WordPress -->
                                        <div class="p-3.5 rounded-xl bg-indigo-50/40 border border-indigo-100 space-y-2.5">
                                            <div class="flex items-center justify-between">
                                                <label for="publish_mode_{{ $article->id }}" class="text-[11px] font-bold uppercase tracking-wider text-indigo-900 flex items-center">
                                                    <i data-lucide="send" class="w-3.5 h-3.5 mr-1 text-indigo-600"></i> Opsi Publikasi
                                                </label>
                                                <span class="text-[10px] text-indigo-600 font-semibold">Target di WP</span>
                                            </div>

                                            <div>
                                                <select name="articles[{{ $article->id }}][publish_mode]" 
                                                        id="publish_mode_{{ $article->id }}" 
                                                        onchange="updatePreviewPublishMode({{ $article->id }}, this.value)"
                                                        class="w-full text-xs rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 py-1.5 font-medium text-gray-800 bg-white shadow-2xs">
                                                    <option value="draft" {{ ($item['publish_mode'] ?? 'draft') === 'draft' ? 'selected' : '' }}>
                                                        📝 Simpan sebagai Draft
                                                    </option>
                                                    <option value="publish" {{ ($item['publish_mode'] ?? '') === 'publish' ? 'selected' : '' }}>
                                                        🚀 Langsung Terbit (Publish)
                                                    </option>
                                                    <option value="future" {{ ($item['publish_mode'] ?? '') === 'future' ? 'selected' : '' }}>
                                                        📅 Jadwalkan Tayang (Schedule)
                                                    </option>
                                                </select>
                                            </div>

                                            <!-- Conditional Schedule Datetime Input -->
                                            <div id="schedule_box_{{ $article->id }}" class="{{ ($item['publish_mode'] ?? 'draft') === 'future' ? '' : 'hidden' }} space-y-1 pt-1">
                                                <label for="scheduled_at_{{ $article->id }}" class="text-[10px] font-semibold text-gray-600 flex items-center">
                                                    <i data-lucide="calendar-clock" class="w-3 h-3 mr-1 text-indigo-500"></i> Tanggal & Waktu Tayang (WIB):
                                                </label>
                                                <input type="datetime-local" 
                                                       name="articles[{{ $article->id }}][scheduled_at]" 
                                                       id="scheduled_at_{{ $article->id }}" 
                                                       value="{{ $item['scheduled_at'] ?? '' }}"
                                                       min="{{ now()->format('Y-m-d\TH:i') }}"
                                                       onchange="updatePreviewScheduleBadge({{ $article->id }}, this.value)"
                                                       class="w-full text-xs rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 py-1.5 font-medium text-gray-800 bg-white">
                                                <p class="text-[10px] text-gray-400">Post akan otomatis diterbitkan oleh WordPress pada jadwal ini.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- SUB-COL RIGHT: Article Content (col-span-7) -->
                                    <div class="md:col-span-7 space-y-2 flex flex-col">
                                        <div class="flex items-center justify-between">
                                            <label class="text-xs font-bold uppercase tracking-wider text-gray-700 flex items-center">
                                                <i data-lucide="file-text" class="w-3.5 h-3.5 mr-1 text-indigo-600"></i> Konten Artikel
                                            </label>
                                            <!-- Mode Switcher -->
                                            <div class="flex items-center space-x-1 bg-slate-100 p-0.5 rounded-lg text-xs">
                                                <button type="button" 
                                                        id="btn_mode_visual_{{ $article->id }}"
                                                        onclick="switchContentMode({{ $article->id }}, 'visual')" 
                                                        class="px-2.5 py-0.5 rounded-md font-semibold text-gray-900 bg-white shadow-2xs transition">
                                                    Pratinjau Visual
                                                </button>
                                                <button type="button" 
                                                        id="btn_mode_edit_{{ $article->id }}"
                                                        onclick="switchContentMode({{ $article->id }}, 'edit')" 
                                                        class="px-2.5 py-0.5 rounded-md font-medium text-gray-500 hover:text-gray-900 transition">
                                                    Edit Konten / HTML
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Visual Preview View -->
                                        <div id="view_visual_{{ $article->id }}" 
                                             class="prose prose-sm max-w-none p-4 rounded-xl border border-gray-200 bg-slate-50/50 overflow-y-auto text-gray-700 leading-relaxed shadow-inner"
                                             style="height: 330px;">
                                            {!! $article->content !!}
                                        </div>

                                        <!-- Textarea Edit View -->
                                        <div id="view_edit_{{ $article->id }}" class="hidden" style="height: 330px;">
                                            <textarea name="articles[{{ $article->id }}][content]" 
                                                      id="textarea_content_{{ $article->id }}"
                                                      oninput="document.getElementById('view_visual_{{ $article->id }}').innerHTML = this.value"
                                                      class="w-full h-full text-xs font-mono rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 leading-relaxed resize-none p-3">{{ $article->content }}</textarea>
                                        </div>

                                        <!-- Tags Yoast SEO Pills -->
                                        @if($article->tags)
                                            <div class="pt-1.5 flex items-center flex-wrap gap-1">
                                                <span class="text-[10px] font-semibold text-gray-400 mr-1">Tags:</span>
                                                @foreach(explode(',', $article->tags) as $tag)
                                                    @if(trim($tag))
                                                        <span class="text-[10px] bg-slate-100 text-slate-700 px-1.5 py-0.2 rounded border border-slate-200">
                                                            #{{ trim($tag) }}
                                                        </span>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Panel Navigation Footer (Previous / Next) -->
                            <div class="px-5 py-3 bg-gray-50/80 border-t border-gray-100 flex items-center justify-between">
                                @if($index > 0)
                                    <button type="button" 
                                            onclick="switchArticle({{ $previewItems[$index - 1]['article']->id }})"
                                            class="inline-flex items-center text-xs font-semibold text-gray-700 hover:text-indigo-600 px-3 py-1.5 rounded-lg border border-gray-300 bg-white hover:bg-gray-50 transition shadow-2xs">
                                        <i data-lucide="chevron-left" class="w-3.5 h-3.5 mr-1"></i> Sebelumnya: {{ $previewItems[$index - 1]['site_name'] }}
                                    </button>
                                @else
                                    <div></div>
                                @endif

                                @if($index < count($previewItems) - 1)
                                    <button type="button" 
                                            onclick="switchArticle({{ $previewItems[$index + 1]['article']->id }})"
                                            class="inline-flex items-center text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 px-3.5 py-1.5 rounded-lg transition shadow-xs">
                                        Berikutnya: {{ $previewItems[$index + 1]['site_name'] }} <i data-lucide="chevron-right" class="w-3.5 h-3.5 ml-1"></i>
                                    </button>
                                @else
                                    <span class="text-xs text-emerald-600 font-semibold flex items-center">
                                        <i data-lucide="check-circle" class="w-3.5 h-3.5 mr-1"></i> Website Terakhir
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Bottom Floating Action Bar (Sticky inside content, no sidebar overlap) -->
            <div class="sticky bottom-3 z-20 bg-white/95 backdrop-blur border border-gray-200 rounded-2xl shadow-lg p-3.5 flex flex-col sm:flex-row items-center justify-between gap-3">
                <div class="flex items-center space-x-2 text-xs text-gray-600">
                    <i data-lucide="info" class="w-4 h-4 text-indigo-500 shrink-0"></i>
                    <span>
                        <strong id="selected-summary-count">{{ $totalArticles }}</strong> dari {{ $totalArticles }} website dicentang untuk dipublikasikan.
                    </span>
                </div>
                <div class="flex items-center space-x-3 w-full sm:w-auto justify-end">
                    <a href="{{ route('articles.create') }}" class="px-4 py-2 border border-gray-300 rounded-xl text-xs font-medium text-gray-700 hover:bg-gray-50 transition shadow-2xs">
                        Kembali ke Form
                    </a>
                    <button type="submit" id="btnSubmitPublish" class="inline-flex items-center justify-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-xs rounded-xl shadow-md transition-all hover:shadow-lg focus:ring-4 focus:ring-indigo-500/20">
                        <i data-lucide="send" class="w-3.5 h-3.5 mr-2"></i>
                        <span id="btnSubmitText">Konfirmasi & Posting ke WordPress</span>
                    </button>
                </div>
            </div>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setupMultiDropzones();
            updateSelectionCount();
        });

        // Switch active article in split-screen view
        function switchArticle(articleId) {
            document.querySelectorAll('.article-editor-card').forEach(el => el.classList.add('hidden'));
            
            const targetEditor = document.getElementById('editor_panel_' + articleId);
            if (targetEditor) {
                targetEditor.classList.remove('hidden');
            }

            document.querySelectorAll('.site-nav-card').forEach(el => {
                el.classList.remove('bg-indigo-50/80', 'border-indigo-600', 'shadow-2xs');
                el.classList.add('border-transparent');
            });

            const activeNav = document.getElementById('site_nav_' + articleId);
            if (activeNav) {
                activeNav.classList.remove('border-transparent');
                activeNav.classList.add('bg-indigo-50/80', 'border-indigo-600', 'shadow-2xs');
                activeNav.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }

            if (window.lucide) lucide.createIcons();
        }

        // Switch Content Mode (Visual Preview vs Edit HTML)
        function switchContentMode(articleId, mode) {
            const visualBox = document.getElementById('view_visual_' + articleId);
            const editBox = document.getElementById('view_edit_' + articleId);
            const btnVisual = document.getElementById('btn_mode_visual_' + articleId);
            const btnEdit = document.getElementById('btn_mode_edit_' + articleId);

            if (mode === 'edit') {
                visualBox.classList.add('hidden');
                editBox.classList.remove('hidden');
                if (btnEdit && btnVisual) {
                    btnEdit.className = "px-2.5 py-0.5 rounded-md font-semibold text-gray-900 bg-white shadow-2xs transition";
                    btnVisual.className = "px-2.5 py-0.5 rounded-md font-medium text-gray-500 hover:text-gray-900 transition";
                }
            } else {
                editBox.classList.add('hidden');
                visualBox.classList.remove('hidden');
                if (btnEdit && btnVisual) {
                    btnVisual.className = "px-2.5 py-0.5 rounded-md font-semibold text-gray-900 bg-white shadow-2xs transition";
                    btnEdit.className = "px-2.5 py-0.5 rounded-md font-medium text-gray-500 hover:text-gray-900 transition";
                }
            }
        }

        // Publication Mode Change (Draft / Publish / Schedule)
        function updatePreviewPublishMode(articleId, mode) {
            const scheduleBox = document.getElementById('schedule_box_' + articleId);
            const scheduledInput = document.getElementById('scheduled_at_' + articleId);
            const navBadge = document.getElementById('nav_mode_badge_' + articleId);
            const headerBadge = document.getElementById('header_mode_badge_' + articleId);

            if (mode === 'future') {
                scheduleBox?.classList.remove('hidden');
                if (scheduledInput) {
                    scheduledInput.required = true;
                    if (!scheduledInput.value) {
                        // Default to current time + 2 hours
                        const dt = new Date();
                        dt.setHours(dt.getHours() + 2);
                        const pad = n => String(n).padStart(2, '0');
                        const defaultDt = `${dt.getFullYear()}-${pad(dt.getMonth() + 1)}-${pad(dt.getDate())}T${pad(dt.getHours())}:${pad(dt.getMinutes())}`;
                        scheduledInput.value = defaultDt;
                    }
                }
                if (navBadge) {
                    navBadge.innerHTML = '<span class="text-[9px] font-semibold text-blue-700 bg-blue-50 px-1.5 py-0.2 rounded border border-blue-200">Jadwal</span>';
                }
            } else if (mode === 'publish') {
                scheduleBox?.classList.add('hidden');
                if (scheduledInput) scheduledInput.required = false;
                if (navBadge) {
                    navBadge.innerHTML = '<span class="text-[9px] font-semibold text-emerald-700 bg-emerald-50 px-1.5 py-0.2 rounded border border-emerald-200">Publish</span>';
                }
            } else {
                // Draft
                scheduleBox?.classList.add('hidden');
                if (scheduledInput) scheduledInput.required = false;
                if (navBadge) {
                    navBadge.innerHTML = '<span class="text-[9px] font-semibold text-amber-700 bg-amber-50 px-1.5 py-0.2 rounded border border-amber-200">Draft</span>';
                }
            }

            if (window.lucide) lucide.createIcons();
        }

        function updatePreviewScheduleBadge(articleId, value) {
            const headerBadge = document.getElementById('header_mode_badge_' + articleId);
            if (headerBadge && value) {
                headerBadge.innerHTML = '<span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-blue-50 text-blue-800 border border-blue-200"><i data-lucide="calendar" class="w-3 h-3 inline mr-1"></i> Jadwal: ' + value + '</span>';
                if (window.lucide) lucide.createIcons();
            }
        }

        // Selection counts & select all toggles
        function updateSelectionCount() {
            const total = document.querySelectorAll('input[name="confirm_article_ids[]"]').length;
            const checked = document.querySelectorAll('input[name="confirm_article_ids[]"]:checked').length;
            const summaryEl = document.getElementById('selected-summary-count');
            const submitBtn = document.getElementById('btnSubmitPublish');
            const submitText = document.getElementById('btnSubmitText');

            if (summaryEl) summaryEl.textContent = checked;

            if (submitBtn && submitText) {
                if (checked === 0) {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    submitText.textContent = 'Pilih Minimal 1 Website';
                } else {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    submitText.textContent = `Konfirmasi & Posting ke WordPress (${checked} Akun)`;
                }
            }
        }

        function toggleSelectAllArticles(checked) {
            document.querySelectorAll('input[name="confirm_article_ids[]"]').forEach(cb => {
                cb.checked = checked;
            });
            updateSelectionCount();
        }

        // Thumbnail Counter and Indicator Updates
        function updateThumbCounter() {
            const total = document.querySelectorAll('[id^="thumb-container-"]').length;
            const filled = document.querySelectorAll('[id^="thumb-preview-"]:not(.hidden)').length;
            const badgeEl = document.getElementById('thumb-status-badge');
            
            if (badgeEl) {
                if (filled === total && total > 0) {
                    badgeEl.className = "inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200";
                    badgeEl.innerHTML = '<i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-600"></i> Semua Thumbnail Terpasang (' + filled + '/' + total + ')';
                } else {
                    badgeEl.className = "inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200";
                    badgeEl.innerHTML = '<i data-lucide="image" class="w-3.5 h-3.5 text-amber-600"></i> <span id="thumb-filled-count">' + filled + '</span>/' + total + ' Thumbnail Terpasang';
                }
            }
            if (window.lucide) lucide.createIcons();
        }

        function updateNavThumbIndicator(articleId, hasImage) {
            const navBadge = document.getElementById('nav_thumb_badge_' + articleId);
            if (navBadge) {
                if (hasImage) {
                    navBadge.className = "inline-flex items-center justify-center w-6 h-6 rounded-lg text-xs bg-emerald-50 text-emerald-600 border border-emerald-200";
                    navBadge.innerHTML = '<i data-lucide="image-check" class="w-3.5 h-3.5"></i>';
                } else {
                    navBadge.className = "inline-flex items-center justify-center w-6 h-6 rounded-lg text-xs bg-gray-100 text-gray-400";
                    navBadge.innerHTML = '<i data-lucide="image" class="w-3.5 h-3.5"></i>';
                }
                if (window.lucide) lucide.createIcons();
            }
        }

        // Setup Drag & Drop zones
        function setupMultiDropzones() {
            document.querySelectorAll('[id^="thumb-container-"]').forEach(container => {
                const articleId = container.id.replace('thumb-container-', '');
                const dropZone = document.getElementById('thumb-dropzone-' + articleId);
                const preview = document.getElementById('thumb-preview-' + articleId);

                const targets = [dropZone, preview].filter(Boolean);

                targets.forEach(target => {
                    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                        target.addEventListener(eventName, e => {
                            e.preventDefault();
                            e.stopPropagation();
                        }, false);
                    });

                    ['dragenter', 'dragover'].forEach(eventName => {
                        target.addEventListener(eventName, () => {
                            target.classList.add('border-indigo-600', 'bg-indigo-50', 'ring-2', 'ring-indigo-300');
                        }, false);
                    });

                    ['dragleave', 'drop'].forEach(eventName => {
                        target.addEventListener(eventName, () => {
                            target.classList.remove('border-indigo-600', 'bg-indigo-50', 'ring-2', 'ring-indigo-300');
                        }, false);
                    });

                    target.addEventListener('drop', e => {
                        const dt = e.dataTransfer;
                        const files = dt.files;
                        if (files && files.length > 0) {
                            handleAjaxUpload(articleId, files[0]);
                        }
                    }, false);
                });
            });
        }

        // AJAX Upload Thumbnail
        function handleAjaxUpload(articleId, file) {
            if (!file) return;
            if (!file.type.match('image.*')) {
                alert('File harus berupa gambar (JPG, PNG, WebP).');
                return;
            }

            const dropZone = document.getElementById('thumb-dropzone-' + articleId);
            const dropzoneContent = document.getElementById('dropzone-content-' + articleId);
            const dropzoneLoading = document.getElementById('dropzone-loading-' + articleId);
            const preview = document.getElementById('thumb-preview-' + articleId);
            const previewImg = document.getElementById('thumb-img-' + articleId);

            dropzoneContent.classList.add('hidden');
            dropzoneLoading.classList.remove('hidden');

            const formData = new FormData();
            formData.append('image', file);
            formData.append('_token', '{{ csrf_token() }}');

            fetch(`/articles/${articleId}/upload-image`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                dropzoneLoading.classList.add('hidden');
                dropzoneContent.classList.remove('hidden');

                if (data.status === 'success') {
                    previewImg.src = data.image_url;
                    dropZone.classList.add('hidden');
                    preview.classList.remove('hidden');
                    updateThumbCounter();
                    updateNavThumbIndicator(articleId, true);
                    if (data.content) {
                        const txt = document.getElementById('textarea_content_' + articleId);
                        const vis = document.getElementById('view_visual_' + articleId);
                        if (txt) txt.value = data.content;
                        if (vis) vis.innerHTML = data.content;
                    }
                } else {
                    alert(data.message || 'Gagal mengunggah gambar.');
                }
            })
            .catch(err => {
                dropzoneLoading.classList.add('hidden');
                dropzoneContent.classList.remove('hidden');
                alert('Terjadi kesalahan saat mengunggah gambar: ' + err.message);
            });
        }

        // AJAX Remove Thumbnail
        function handleAjaxRemove(articleId) {
            if (!confirm('Hapus thumbnail untuk artikel ini?')) return;

            const dropZone = document.getElementById('thumb-dropzone-' + articleId);
            const preview = document.getElementById('thumb-preview-' + articleId);
            const previewImg = document.getElementById('thumb-img-' + articleId);
            const fileInput = document.getElementById('file-input-' + articleId);

            fetch(`/articles/${articleId}/remove-image`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    previewImg.src = '';
                    if (fileInput) fileInput.value = '';
                    preview.classList.add('hidden');
                    dropZone.classList.remove('hidden');
                    updateThumbCounter();
                    updateNavThumbIndicator(articleId, false);
                    if (data.content) {
                        const txt = document.getElementById('textarea_content_' + articleId);
                        const vis = document.getElementById('view_visual_' + articleId);
                        if (txt) txt.value = data.content;
                        if (vis) vis.innerHTML = data.content;
                    }
                } else {
                    alert(data.message || 'Gagal menghapus gambar.');
                }
            })
            .catch(err => {
                alert('Gagal menghapus gambar: ' + err.message);
            });
        }

        // Form Submit Loading
        document.getElementById('confirmPublishForm').addEventListener('submit', function() {
            const btn = document.getElementById('btnSubmitPublish');
            btn.disabled = true;
            btn.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> Memposting ke WordPress...';
        });

        // ==========================================
        // WordPress Media Library Modal Logic
        // ==========================================
        let wpMediaState = {
            articleId: null,
            siteId: null,
            page: 1,
            perPage: 30,
            totalPages: 1,
            totalItems: 0,
            search: '',
            selectedImage: null,
            searchTimeout: null
        };

        function openWpMediaModal(articleId, siteId) {
            wpMediaState.articleId = articleId;
            const siteSelect = document.getElementById('wpMediaSiteSelect');
            if (siteSelect) {
                if (siteId && siteSelect.querySelector(`option[value="${siteId}"]`)) {
                    siteSelect.value = siteId;
                }
                wpMediaState.siteId = siteSelect.value;
            } else {
                wpMediaState.siteId = siteId;
            }

            wpMediaState.page = 1;
            wpMediaState.search = '';
            wpMediaState.selectedImage = null;
            
            const searchInput = document.getElementById('wpMediaSearchInput');
            if (searchInput) searchInput.value = '';
            const clearBtn = document.getElementById('wpMediaClearSearch');
            if (clearBtn) clearBtn.classList.add('hidden');
            const confirmBtn = document.getElementById('btnConfirmWpMedia');
            if (confirmBtn) confirmBtn.disabled = true;

            const modal = document.getElementById('wpMediaModal');
            if (modal) modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');

            fetchWpMediaList();
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }

        function closeWpMediaModal() {
            const modal = document.getElementById('wpMediaModal');
            if (modal) modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            wpMediaState.selectedImage = null;
        }

        function handleWpMediaSiteChange(newSiteId) {
            wpMediaState.siteId = newSiteId;
            wpMediaState.page = 1;
            wpMediaState.selectedImage = null;
            const confirmBtn = document.getElementById('btnConfirmWpMedia');
            if (confirmBtn) confirmBtn.disabled = true;
            fetchWpMediaList();
        }

        function handleWpMediaSearch(query) {
            clearTimeout(wpMediaState.searchTimeout);
            const clearBtn = document.getElementById('wpMediaClearSearch');
            if (clearBtn) {
                if (query.trim()) {
                    clearBtn.classList.remove('hidden');
                } else {
                    clearBtn.classList.add('hidden');
                }
            }

            wpMediaState.searchTimeout = setTimeout(() => {
                wpMediaState.search = query.trim();
                wpMediaState.page = 1;
                fetchWpMediaList();
            }, 350);
        }

        function clearWpMediaSearch() {
            const searchInput = document.getElementById('wpMediaSearchInput');
            if (searchInput) searchInput.value = '';
            const clearBtn = document.getElementById('wpMediaClearSearch');
            if (clearBtn) clearBtn.classList.add('hidden');
            wpMediaState.search = '';
            wpMediaState.page = 1;
            fetchWpMediaList();
        }

        function changeWpMediaPage(delta) {
            const targetPage = wpMediaState.page + delta;
            if (targetPage >= 1 && targetPage <= wpMediaState.totalPages) {
                wpMediaState.page = targetPage;
                fetchWpMediaList();
            }
        }

        function fetchWpMediaList(forceRefresh = false) {
            if (!wpMediaState.siteId) {
                showWpMediaError('Pilih situs WordPress yang aktif terlebih dahulu.');
                return;
            }

            const loading = document.getElementById('wpMediaLoading');
            const empty = document.getElementById('wpMediaEmpty');
            const errorBox = document.getElementById('wpMediaError');
            const grid = document.getElementById('wpMediaGrid');

            if (loading) loading.classList.remove('hidden');
            if (empty) empty.classList.add('hidden');
            if (errorBox) errorBox.classList.add('hidden');

            const params = new URLSearchParams({
                page: wpMediaState.page,
                per_page: wpMediaState.perPage
            });
            if (wpMediaState.search) {
                params.append('search', wpMediaState.search);
            }
            if (forceRefresh) {
                params.append('refresh', '1');
            }

            fetch(`/wordpress-sites/${wpMediaState.siteId}/media-library?${params.toString()}`, {
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(res => {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.json();
            })
            .then(data => {
                if (loading) loading.classList.add('hidden');
                if (data.status === 'error') {
                    showWpMediaError(data.message || 'Gagal memuat pustaka media.');
                    return;
                }

                wpMediaState.totalPages = data.total_pages || 1;
                wpMediaState.totalItems = data.total || 0;

                renderWpMediaGrid(data.data || []);
                updateWpMediaPagination();
            })
            .catch(err => {
                if (loading) loading.classList.add('hidden');
                showWpMediaError('Gagal memuat media WordPress: ' + err.message);
            });
        }

        function showWpMediaError(msg) {
            const errorBox = document.getElementById('wpMediaError');
            const errorMsg = document.getElementById('wpMediaErrorMessage');
            const grid = document.getElementById('wpMediaGrid');
            if (grid) grid.innerHTML = '';
            if (errorMsg) errorMsg.textContent = msg;
            if (errorBox) errorBox.classList.remove('hidden');
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }

        function renderWpMediaGrid(items) {
            const grid = document.getElementById('wpMediaGrid');
            const empty = document.getElementById('wpMediaEmpty');
            if (!grid) return;
            grid.innerHTML = '';

            if (!items || items.length === 0) {
                if (empty) empty.classList.remove('hidden');
                return;
            }

            items.forEach(item => {
                const isSelected = wpMediaState.selectedImage && wpMediaState.selectedImage.id === item.id;
                const card = document.createElement('div');
                card.id = `wp-media-item-${item.id}`;
                card.className = `group relative rounded-lg overflow-hidden border bg-white cursor-pointer transition-all duration-150 flex flex-col shadow-2xs hover:shadow-xs ${isSelected ? 'border-indigo-600 ring-2 ring-indigo-500 shadow-md' : 'border-slate-200 hover:border-indigo-400'}`;
                
                const thumbUrl = item.thumbnail_url || item.url;
                // Prioritize alt text, then title, then fallback
                const displayTitle = item.alt || item.title || 'WordPress Media';

                card.title = displayTitle;
                card.innerHTML = `
                    <div class="relative w-full aspect-video bg-slate-100 overflow-hidden shrink-0 flex items-center justify-center">
                        <img src="${thumbUrl}" alt="${displayTitle.replace(/"/g, '&quot;')}" loading="lazy" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-200">
                        <div class="selected-badge ${isSelected ? '' : 'hidden'} absolute top-0.5 right-0.5 w-3.5 h-3.5 rounded-full bg-indigo-600 text-white flex items-center justify-center shadow">
                            <i data-lucide="check" class="w-2 h-2 stroke-[3]"></i>
                        </div>
                    </div>
                    <div class="p-1 bg-white flex-1 flex flex-col items-center justify-center text-center border-t border-slate-100 w-full">
                        <p class="text-[9px] font-semibold text-slate-700 text-center line-clamp-2 leading-tight group-hover:text-indigo-600 transition-colors w-full" title="${displayTitle.replace(/"/g, '&quot;')}">${displayTitle}</p>
                    </div>
                `;

                card.onclick = () => selectWpMediaItem({
                    id: item.id,
                    url: item.url,
                    thumbnail_url: thumbUrl,
                    title: displayTitle
                });
                grid.appendChild(card);
            });

            if (typeof lucide !== 'undefined') lucide.createIcons();
        }

        function selectWpMediaItem(item) {
            wpMediaState.selectedImage = item;

            document.querySelectorAll('#wpMediaGrid > div').forEach(el => {
                el.classList.remove('border-indigo-600', 'ring-2', 'ring-indigo-500', 'shadow-md');
                el.classList.add('border-slate-200');
                const badge = el.querySelector('.selected-badge');
                if (badge) badge.classList.add('hidden');
            });

            const activeCard = document.getElementById(`wp-media-item-${item.id}`);
            if (activeCard) {
                activeCard.classList.remove('border-slate-200');
                activeCard.classList.add('border-indigo-600', 'ring-2', 'ring-indigo-500', 'shadow-md');
                const badge = activeCard.querySelector('.selected-badge');
                if (badge) badge.classList.remove('hidden');
            }

            const confirmBtn = document.getElementById('btnConfirmWpMedia');
            if (confirmBtn) confirmBtn.disabled = false;
        }

        function updateWpMediaPagination() {
            const info = document.getElementById('wpMediaPaginationInfo');
            const prev = document.getElementById('wpMediaPrevBtn');
            const next = document.getElementById('wpMediaNextBtn');

            if (info) {
                info.textContent = `Halaman ${wpMediaState.page} dari ${wpMediaState.totalPages} (${wpMediaState.totalItems} media)`;
            }
            if (prev) prev.disabled = wpMediaState.page <= 1;
            if (next) next.disabled = wpMediaState.page >= wpMediaState.totalPages;
        }

        function confirmWpMediaSelection() {
            if (!wpMediaState.selectedImage || !wpMediaState.articleId) return;

            const articleId = wpMediaState.articleId;
            const imageUrl = wpMediaState.selectedImage.url;
            const btn = document.getElementById('btnConfirmWpMedia');
            const originalBtnHtml = btn.innerHTML;

            btn.disabled = true;
            btn.innerHTML = '<svg class="animate-spin h-3.5 w-3.5 text-white inline mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> Menerapkan...';

            const contentEl = document.getElementById('textarea_content_' + articleId);
            const titleEl = document.getElementById('title_' + articleId);
            const currentContent = contentEl ? contentEl.value : '';
            const currentTitle = titleEl ? titleEl.value : '';

            fetch(`/articles/${articleId}/set-image-url`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    image_url: imageUrl,
                    current_content: currentContent,
                    current_title: currentTitle
                })
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = originalBtnHtml;

                if (data.status === 'success') {
                    const dropZone = document.getElementById('thumb-dropzone-' + articleId);
                    const preview = document.getElementById('thumb-preview-' + articleId);
                    const previewImg = document.getElementById('thumb-img-' + articleId);

                    if (previewImg) previewImg.src = data.image_url;
                    if (dropZone) dropZone.classList.add('hidden');
                    if (preview) preview.classList.remove('hidden');

                    updateThumbCounter();
                    updateNavThumbIndicator(articleId, true);

                    if (data.content) {
                        const txt = document.getElementById('textarea_content_' + articleId);
                        const vis = document.getElementById('view_visual_' + articleId);
                        if (txt) txt.value = data.content;
                        if (vis) vis.innerHTML = data.content;
                    }

                    closeWpMediaModal();
                } else {
                    alert(data.message || 'Gagal menerapkan gambar.');
                }
            })
            .catch(err => {
                btn.disabled = false;
                btn.innerHTML = originalBtnHtml;
                alert('Terjadi kesalahan: ' + err.message);
            });
        }
    </script>

    <!-- WordPress Media Library Modal -->
    <div id="wpMediaModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5 lg:p-6 transition-all">
        <div class="relative bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-6xl xl:max-w-7xl flex flex-col max-h-[84vh] overflow-hidden my-auto animate-in fade-in zoom-in-95 duration-150">
            <!-- Modal Header -->
            <div class="py-2.5 px-4 sm:px-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 bg-gradient-to-r from-slate-50 to-indigo-50/30">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center shadow-xs shrink-0">
                        <i data-lucide="images" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800 leading-tight">WordPress Media Library</h3>
                        <p class="text-[11px] text-slate-500">Pilih gambar dari pustaka WordPress (judul sesuai alt text)</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-2">
                    <!-- Site Selector -->
                    @if(isset($connectedSites) && $connectedSites->count() > 1)
                        <div class="relative min-w-[190px]">
                            <select id="wpMediaSiteSelect" onchange="handleWpMediaSiteChange(this.value)" class="w-full text-xs font-semibold py-1.5 pl-3 pr-8 rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 bg-white shadow-2xs">
                                @foreach($connectedSites as $site)
                                    <option value="{{ $site->id }}">{{ $site->name }} ({{ parse_url($site->url, PHP_URL_HOST) ?: $site->url }})</option>
                                @endforeach
                            </select>
                        </div>
                    @elseif(isset($connectedSites) && $connectedSites->count() === 1)
                        <input type="hidden" id="wpMediaSiteSelect" value="{{ $connectedSites->first()->id }}">
                        <span class="text-xs font-semibold text-slate-700 bg-slate-100 px-2.5 py-1 rounded-lg border border-slate-200">
                            {{ $connectedSites->first()->name }}
                        </span>
                    @else
                        <input type="hidden" id="wpMediaSiteSelect" value="">
                    @endif

                    <button type="button" onclick="closeWpMediaModal()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <!-- Search and Filter Bar -->
            <div class="px-4 py-2 bg-slate-50 border-b border-slate-100 flex items-center gap-2.5">
                <div class="relative flex-1">
                    <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="text" id="wpMediaSearchInput" placeholder="Cari media di pustaka WordPress..." 
                           oninput="handleWpMediaSearch(this.value)" 
                           class="w-full pl-8.5 pr-8 py-1.5 text-xs rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 bg-white">
                    <button type="button" id="wpMediaClearSearch" onclick="clearWpMediaSearch()" class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                        <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
                <button type="button" onclick="fetchWpMediaList(true)" title="Segarkan Pustaka Media (Muat Ulang dari WordPress)" class="p-1.5 rounded-lg border border-slate-200 hover:bg-white text-slate-600 hover:text-indigo-600 transition shadow-2xs cursor-pointer">
                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                </button>
            </div>

            <!-- Modal Content / Grid -->
            <div class="flex-1 overflow-y-auto p-3 sm:p-4 min-h-[260px] max-h-[54vh] bg-slate-50/50 relative">
                <!-- Loading State -->
                <div id="wpMediaLoading" class="hidden absolute inset-0 bg-white/70 backdrop-blur-[1px] flex flex-col items-center justify-center z-10">
                    <div class="animate-spin rounded-full h-7 w-7 border-2 border-indigo-600 border-t-transparent mb-1.5"></div>
                    <p class="text-xs font-semibold text-slate-600">Memuat pustaka media WordPress...</p>
                </div>

                <!-- Empty State -->
                <div id="wpMediaEmpty" class="hidden py-12 flex flex-col items-center justify-center text-center">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 mb-2">
                        <i data-lucide="image-off" class="w-5 h-5"></i>
                    </div>
                    <p class="text-xs font-bold text-slate-700">Tidak ada gambar ditemukan</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Coba gunakan kata kunci pencarian lain atau pilih situs lain.</p>
                </div>

                <!-- Error State -->
                <div id="wpMediaError" class="hidden py-10 px-4 text-center">
                    <div class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-rose-50 text-rose-600 mb-2">
                        <i data-lucide="alert-circle" class="w-4 h-4"></i>
                    </div>
                    <p id="wpMediaErrorMessage" class="text-xs font-semibold text-rose-600">Gagal memuat media</p>
                    <button type="button" onclick="fetchWpMediaList()" class="mt-2 text-xs font-semibold text-indigo-600 hover:underline">Coba lagi</button>
                </div>

                <!-- Media Items Grid (9 - 10 columns on desktop, centered) -->
                <div id="wpMediaGrid" class="grid justify-center justify-items-center grid-cols-3 sm:grid-cols-5 md:grid-cols-7 lg:grid-cols-9 xl:grid-cols-10 gap-1.5 sm:gap-2" style="grid-template-columns: repeat(auto-fill, minmax(95px, 1fr));">
                    <!-- Populated dynamically via JS -->
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="py-2.5 px-4 border-t border-slate-100 bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                <div class="flex items-center gap-2 text-xs text-slate-500">
                    <span id="wpMediaPaginationInfo">Halaman 1</span>
                    <div class="inline-flex items-center gap-1 ml-2">
                        <button type="button" id="wpMediaPrevBtn" onclick="changeWpMediaPage(-1)" disabled class="p-1 rounded-md border border-slate-200 text-slate-500 hover:text-slate-800 disabled:opacity-30 disabled:cursor-not-allowed">
                            <i data-lucide="chevron-left" class="w-3.5 h-3.5"></i>
                        </button>
                        <button type="button" id="wpMediaNextBtn" onclick="changeWpMediaPage(1)" disabled class="p-1 rounded-md border border-slate-200 text-slate-500 hover:text-slate-800 disabled:opacity-30 disabled:cursor-not-allowed">
                            <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2">
                    <button type="button" onclick="closeWpMediaModal()" class="px-3 py-1.5 text-xs font-semibold text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-lg transition cursor-pointer">
                        Batal
                    </button>
                    <button type="button" id="btnConfirmWpMedia" onclick="confirmWpMediaSelection()" disabled class="px-3.5 py-1.5 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-40 disabled:cursor-not-allowed rounded-lg shadow-2xs transition flex items-center gap-1.5 cursor-pointer">
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                        <span>Gunakan Gambar Terpilih</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>