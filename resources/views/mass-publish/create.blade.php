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
                        Publikasi Artikel ke WordPress & Blogger
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Tinjau kesiapan artikel dan konfirmasi penerbitan langsung ke WordPress dan Google Blogger.
                    </p>
                </div>
            </div>

            @php
                $targetPublish = $targetSite ? $existingPublishes->get($targetSite->id) : null;
                $isAlreadyPublished = $targetPublish && $targetPublish->status === 'success';
            @endphp

            <div>
                @if($isAlreadyPublished)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                        Sudah Pernah Terbit (ID: #{{ $targetPublish->wp_post_id }})
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200 shadow-2xs">
                        <span class="w-2 h-2 rounded-full bg-indigo-500 mr-2"></span>
                        Draf Lokal Siap Terbit
                    </span>
                @endif
            </div>
        </div>
    </x-slot>

    @if(session('error'))
        <div class="max-w-4xl mx-auto mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl flex items-center shadow-xs">
            <i data-lucide="x-circle" class="w-5 h-5 mr-3 text-rose-500 shrink-0"></i>
            <span class="text-xs font-medium">{{ session('error') }}</span>
        </div>
    @endif

    <div class="max-w-4xl mx-auto space-y-6 pb-12">
        <form action="{{ route('mass-publish.publish', $article) }}" method="POST" id="publishExecutionForm" onsubmit="handlePublishSubmit(event)">
            @csrf

            <!-- ======================================================== -->
            <!-- 1. TARGET PUBLIKASI (WORDPRESS & BLOGGER TERPADU)        -->
            <!-- ======================================================== -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs mb-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shrink-0">
                            <i data-lucide="globe-2" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 leading-tight">Target Publikasi (WordPress &amp; Blogger)</h3>
                            <p class="text-[11px] text-slate-500">Centang satu atau beberapa website tujuan penerbitan artikel ini.</p>
                        </div>
                    </div>
                </div>

                @php
                    $hasWpSites = isset($sites) && $sites->count() > 0;
                    $hasBloggerSites = !empty($bloggerSites) && $bloggerSites->count() > 0;
                @endphp

                @if($hasWpSites || $hasBloggerSites)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        {{-- WordPress Sites --}}
                        @foreach($sites as $site)
                            @php
                                $wpPublish = $existingPublishes->get($site->id);
                                $isWpPublished = $wpPublish && $wpPublish->status === 'success';
                                $isWpChecked = old('site_ids')
                                    ? in_array($site->id, old('site_ids'))
                                    : ($article->wordpress_site_id == $site->id || (empty($article->wordpress_site_id) && empty($article->blogger_site_id) && $targetSite && $site->id === $targetSite->id));
                            @endphp
                            <label class="flex items-center justify-between p-3.5 rounded-xl border border-slate-200 hover:border-indigo-300 bg-slate-50/50 hover:bg-indigo-50/20 transition cursor-pointer">
                                <div class="flex items-center gap-3 min-w-0">
                                    <input type="checkbox"
                                           name="site_ids[]"
                                           value="{{ $site->id }}"
                                           data-site-name="{{ $site->name }}"
                                           {{ $isWpChecked ? 'checked' : '' }}
                                           onchange="updateSubmitButtonText()"
                                           class="w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500 cursor-pointer shrink-0">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="text-xs font-bold text-slate-900 truncate">{{ $site->name }}</span>
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-sky-100 text-sky-700 uppercase">WordPress</span>
                                        </div>
                                        <span class="text-[11px] text-slate-500 truncate block">{{ parse_url($site->url, PHP_URL_HOST) ?: $site->url }}</span>
                                    </div>
                                </div>

                                @if($isWpPublished)
                                    <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200 shrink-0 ml-2">
                                        Sudah Terbit
                                    </span>
                                @endif
                            </label>
                        @endforeach

                        {{-- Google Blogger Sites --}}
                        @if($hasBloggerSites)
                            @foreach($bloggerSites as $bSite)
                                @php
                                    $bPublish = !empty($existingBloggerPublishes) ? $existingBloggerPublishes->get($bSite->id) : null;
                                    $isBloggerPublished = $bPublish && $bPublish->status === 'success';
                                    $isBloggerChecked = old('blogger_site_ids')
                                        ? in_array($bSite->id, old('blogger_site_ids'))
                                        : (!old() && $article->blogger_site_id == $bSite->id);
                                @endphp
                                <label class="flex items-center justify-between p-3.5 rounded-xl border border-slate-200 hover:border-orange-300 bg-slate-50/50 hover:bg-orange-50/20 transition cursor-pointer">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <input type="checkbox"
                                               name="blogger_site_ids[]"
                                               value="{{ $bSite->id }}"
                                               data-site-name="{{ $bSite->name }}"
                                               {{ $isBloggerChecked ? 'checked' : '' }}
                                               onchange="updateSubmitButtonText()"
                                               class="w-4 h-4 text-orange-600 rounded border-slate-300 focus:ring-orange-500 cursor-pointer shrink-0">
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="text-xs font-bold text-slate-900 truncate">{{ $bSite->name }}</span>
                                                <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-orange-100 text-orange-700 uppercase">Blogger</span>
                                            </div>
                                            <span class="text-[11px] text-slate-500 truncate block">{{ $bSite->clean_host }}</span>
                                        </div>
                                    </div>

                                    @if($isBloggerPublished)
                                        <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200 shrink-0 ml-2">
                                            Sudah Terbit
                                        </span>
                                    @endif
                                </label>
                            @endforeach
                        @endif
                    </div>
                @else
                    <div class="p-4 rounded-xl border border-dashed border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <span class="text-xs text-slate-500">Belum ada website WordPress atau Google Blogger yang terhubung.</span>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('wordpress-sites.create') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 inline-flex items-center gap-1">
                                <span>+ WordPress</span>
                            </a>
                            <a href="{{ route('blogger.connect') }}" class="text-xs font-bold text-orange-600 hover:text-orange-700 inline-flex items-center gap-1">
                                <span>+ Blogger</span>
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- ======================================================== -->
            <!-- 2. ARTICLE PRE-FLIGHT SNAPSHOT CARD                      -->
            <!-- ======================================================== -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs mb-6">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600">
                        <i data-lucide="file-check-2" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 leading-tight">Ringkasan Kesiapan Konten</h3>
                        <p class="text-[11px] text-slate-500">Pratinjau visual artikel yang akan dipublikasikan ke tujuan terpilih.</p>
                    </div>
                </div>

                @php
                    $wordCount = str_word_count(strip_tags($article->content));
                    $readTime = max(1, ceil($wordCount / 200));

                    // Parse categories & tags
                    $categoriesList = is_array($article->categories) ? $article->categories : (!empty($article->categories) ? json_decode($article->categories, true) : []);
                    $tagsList = is_array($article->tags) 
                        ? $article->tags 
                        : array_filter(array_map('trim', explode(',', $article->tags ?? '')));

                    // Check Yoast SEO readiness
                    $hasKeyword = !empty($article->focus_keyword);
                    $inTitle = $hasKeyword && mb_stripos($article->title, $article->focus_keyword) !== false;
                    $isLengthOk = $wordCount >= 600;
                    $yoastReady = $hasKeyword && $inTitle && $isLengthOk;
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-12 gap-5 p-4 rounded-xl bg-slate-50/50 border border-slate-100">
                    <!-- Featured Image Thumbnail -->
                    <div class="md:col-span-4 flex flex-col justify-center">
                        @if(!empty($article->featured_image_url))
                            <div class="relative rounded-xl overflow-hidden border border-slate-200 shadow-2xs group">
                                <img src="{{ $article->featured_image_url }}" 
                                     alt="{{ $article->title }}" 
                                     class="w-full h-36 object-cover transition-transform duration-300 group-hover:scale-105">
                                <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded-md bg-slate-950/70 backdrop-blur-xs text-[10px] font-semibold text-white">
                                    Thumbnail Terpasang
                                </span>
                            </div>
                        @else
                            <div class="w-full h-36 rounded-xl bg-slate-100 border border-dashed border-slate-300 flex flex-col items-center justify-center text-slate-400 p-4 text-center">
                                <i data-lucide="image-off" class="w-8 h-8 mb-1.5 opacity-60"></i>
                                <span class="text-[11px] font-medium text-slate-500">Tanpa Gambar Thumbnail</span>
                            </div>
                        @endif
                    </div>

                    <!-- Article Meta Details -->
                    <div class="md:col-span-8 flex flex-col justify-between space-y-3">
                        <div>
                            <!-- Focus Keyword Badge -->
                            @if($hasKeyword)
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100 mb-2">
                                    <i data-lucide="key" class="w-3 h-3 text-indigo-500"></i>
                                    <span>Focus Keyphrase: <strong>{{ $article->focus_keyword }}</strong></span>
                                </div>
                            @endif

                            <!-- Title -->
                            <h4 class="text-base font-bold text-slate-900 leading-snug line-clamp-2">
                                {{ $article->title }}
                            </h4>

                            <!-- Meta Description -->
                            <p class="text-xs text-slate-500 mt-1.5 line-clamp-2 leading-relaxed">
                                {{ $article->meta_description ?? Str::limit(strip_tags($article->content), 130) }}
                            </p>
                        </div>

                        <!-- Taxonomy (Categories & Tags) -->
                        <div class="pt-2 border-t border-slate-200/60 flex flex-wrap items-center gap-2">
                            <!-- Categories -->
                            @if(!empty($categoriesList))
                                @foreach($categoriesList as $cat)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                        <i data-lucide="folder" class="w-3 h-3 mr-1 text-amber-600"></i>
                                        {{ $cat }}
                                    </span>
                                @endforeach
                            @else
                                <span class="text-[11px] text-slate-400 italic">Tanpa Kategori</span>
                            @endif

                            <!-- Tags -->
                            @if(!empty($tagsList))
                                <span class="text-slate-300">|</span>
                                @foreach(array_slice($tagsList, 0, 3) as $tag)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-medium bg-slate-200/70 text-slate-700">
                                        #{{ $tag }}
                                    </span>
                                @endforeach
                                @if(count($tagsList) > 3)
                                    <span class="text-[10px] text-slate-400 font-medium">+{{ count($tagsList) - 3 }} tag lainnya</span>
                                @endif
                            @endif
                        </div>

                        <!-- Content Stats & Yoast Indicator -->
                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 text-xs">
                            <div class="flex items-center gap-3 text-slate-600 font-medium">
                                <span class="inline-flex items-center gap-1">
                                    <i data-lucide="file-text" class="w-3.5 h-3.5 text-slate-400"></i>
                                    <strong>{{ $wordCount }}</strong> kata
                                </span>
                                <span class="text-slate-300">•</span>
                                <span class="inline-flex items-center gap-1">
                                    <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-400"></i>
                                    ±{{ $readTime }} menit baca
                                </span>
                            </div>

                            <div>
                                @if($yoastReady)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        <i data-lucide="check-circle-2" class="w-3 h-3 mr-1 text-emerald-600"></i>
                                        Yoast SEO Sempurna
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                        <i data-lucide="shield-check" class="w-3 h-3 mr-1 text-slate-500"></i>
                                        Kesiapan Standar
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- 3. PUBLISHING MODE SELECTOR (3 VISUAL CARDS)             -->
            <!-- ======================================================== -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs mb-6">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600">
                        <i data-lucide="sliders" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 leading-tight">Pilih Mode Publikasi</h3>
                        <p class="text-[11px] text-slate-500">Tentukan status tayang artikel saat dikirim ke WordPress.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
                    <!-- Option 1: Publish Now (Default) -->
                    <label class="relative flex flex-col p-4 rounded-xl border-2 cursor-pointer transition-all duration-200 mode-card selected-mode bg-indigo-50/40 border-indigo-600 ring-2 ring-indigo-500/20 shadow-xs" id="card-publish">
                        <div class="flex items-center justify-between mb-2.5">
                            <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                <i data-lucide="send" class="w-4 h-4"></i>
                            </div>
                            <span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase tracking-wider">
                                Rekomendasi
                            </span>
                        </div>
                        <input type="radio" 
                               name="publish_mode" 
                               value="publish" 
                               checked 
                               onchange="handleModeSelect(this)" 
                               class="sr-only">
                        <h4 class="text-sm font-bold text-slate-900 leading-tight">Publikasi Langsung</h4>
                        <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                            Artikel langsung tayang aktif (*Live*) di website WordPress dan dapat langsung dibaca pengunjung.
                        </p>
                    </label>

                    <!-- Option 2: Draft -->
                    <label class="relative flex flex-col p-4 rounded-xl border-2 border-slate-200 hover:border-slate-300 bg-white cursor-pointer transition-all duration-200 mode-card" id="card-draft">
                        <div class="flex items-center justify-between mb-2.5">
                            <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                                <i data-lucide="file-edit" class="w-4 h-4"></i>
                            </div>
                        </div>
                        <input type="radio" 
                               name="publish_mode" 
                               value="draft" 
                               onchange="handleModeSelect(this)" 
                               class="sr-only">
                        <h4 class="text-sm font-bold text-slate-900 leading-tight">Simpan sebagai Draf</h4>
                        <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                            Disimpan ke draft WordPress. Aman untuk ditinjau manual di WP Admin sebelum Anda terbitkan.
                        </p>
                    </label>

                    <!-- Option 3: Future / Schedule -->
                    <label class="relative flex flex-col p-4 rounded-xl border-2 border-slate-200 hover:border-slate-300 bg-white cursor-pointer transition-all duration-200 mode-card" id="card-future">
                        <div class="flex items-center justify-between mb-2.5">
                            <div class="w-9 h-9 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center">
                                <i data-lucide="calendar-clock" class="w-4 h-4"></i>
                            </div>
                        </div>
                        <input type="radio" 
                               name="publish_mode" 
                               value="future" 
                               onchange="handleModeSelect(this)" 
                               class="sr-only">
                        <h4 class="text-sm font-bold text-slate-900 leading-tight">Jadwalkan Penayangan</h4>
                        <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                            Atur tanggal & jam publikasi otomatis di masa mendatang sesuai kalender konten Anda.
                        </p>
                    </label>
                </div>

                <!-- Schedule Datetime Container (Hidden by default) -->
                <div id="scheduleField" class="hidden mt-4 pt-4 border-t border-slate-100">
                    <div class="p-4 rounded-xl bg-purple-50/50 border border-purple-100">
                        <label for="scheduled_at" class="block text-xs font-bold text-purple-900 mb-1 flex items-center gap-1.5">
                            <i data-lucide="clock" class="w-3.5 h-3.5 text-purple-600"></i>
                            Tentukan Tanggal & Jam Publikasi Otomatis (WIB):
                        </label>
                        <div class="mt-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <input type="datetime-local" 
                                   name="scheduled_at" 
                                   id="scheduled_at" 
                                   min="{{ now()->addMinutes(10)->format('Y-m-d\TH:i') }}"
                                   class="text-xs font-medium text-slate-900 bg-white border border-purple-200 rounded-xl px-3.5 py-2.5 focus:border-purple-600 focus:ring-2 focus:ring-purple-500/20 shadow-2xs">

                            <!-- Quick Preset Buttons -->
                            <div class="flex flex-wrap items-center gap-1.5">
                                <button type="button" 
                                        onclick="setQuickSchedule(1)" 
                                        class="px-2.5 py-1.5 text-[11px] font-semibold bg-white border border-purple-200 text-purple-700 hover:bg-purple-100/50 rounded-lg transition shadow-2xs cursor-pointer">
                                    +1 Jam Lagi
                                </button>
                                <button type="button" 
                                        onclick="setQuickScheduleTomorrow(8)" 
                                        class="px-2.5 py-1.5 text-[11px] font-semibold bg-white border border-purple-200 text-purple-700 hover:bg-purple-100/50 rounded-lg transition shadow-2xs cursor-pointer">
                                    Besok 08:00
                                </button>
                                <button type="button" 
                                        onclick="setQuickScheduleTomorrow(19)" 
                                        class="px-2.5 py-1.5 text-[11px] font-semibold bg-white border border-purple-200 text-purple-700 hover:bg-purple-100/50 rounded-lg transition shadow-2xs cursor-pointer">
                                    Besok 19:00
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- 4. FOOTER ACTION BAR                                     -->
            <!-- ======================================================== -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-3">
                <a href="{{ route('articles.edit', $article) }}" 
                   class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:text-slate-900 hover:bg-slate-50 text-xs font-semibold transition cursor-pointer">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5 mr-1.5"></i>
                    Batal & Kembali ke Editor
                </a>

                <button type="submit" 
                        id="btnSubmitPublish" 
                        class="w-full sm:w-auto inline-flex items-center justify-center px-7 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-md hover:shadow-lg transition-all focus:ring-4 focus:ring-indigo-500/20 cursor-pointer">
                    <i data-lucide="send" id="btnIcon" class="w-4 h-4 mr-2"></i>
                    <span id="btnSubmitText">
                        Terbitkan ke {{ $targetSite ? $targetSite->name : 'WordPress' }} Sekarang
                    </span>
                </button>
            </div>
        </form>
    </div>

    <!-- ======================================================== -->
    <!-- INTERACTIVE JAVASCRIPT LOGIC                             -->
    <!-- ======================================================== -->
    <script>
        let currentSiteName = @json($targetSite ? $targetSite->name : 'WordPress');
        let currentMode = 'publish';

        // 1. Handle Publishing Mode Selection
        function handleModeSelect(radioInput) {
            currentMode = radioInput.value;

            // Reset all card styles
            document.querySelectorAll('.mode-card').forEach(card => {
                card.classList.remove('selected-mode', 'bg-indigo-50/40', 'border-indigo-600', 'ring-2', 'ring-indigo-500/20', 'shadow-xs');
                card.classList.add('bg-white', 'border-slate-200');
            });

            // Highlight selected card
            const selectedCard = document.getElementById('card-' + currentMode);
            if (selectedCard) {
                selectedCard.classList.remove('bg-white', 'border-slate-200');
                selectedCard.classList.add('selected-mode', 'bg-indigo-50/40', 'border-indigo-600', 'ring-2', 'ring-indigo-500/20', 'shadow-xs');
            }

            // Toggle schedule field
            const scheduleField = document.getElementById('scheduleField');
            if (scheduleField) {
                scheduleField.classList.toggle('hidden', currentMode !== 'future');
            }

            updateSubmitButtonText();
        }

        // 2. Update Submit Button Label dynamically
        function updateSubmitButtonText() {
            const btnText = document.getElementById('btnSubmitText');
            const btnIcon = document.getElementById('btnIcon');

            if (!btnText) return;

            const wpCheckedEls = Array.from(document.querySelectorAll('input[name="site_ids[]"]:checked'));
            const bloggerCheckedEls = Array.from(document.querySelectorAll('input[name="blogger_site_ids[]"]:checked'));
            const totalChecked = wpCheckedEls.length + bloggerCheckedEls.length;

            let dest = 'Tujuan';
            if (totalChecked === 1) {
                const onlyEl = wpCheckedEls[0] || bloggerCheckedEls[0];
                dest = onlyEl?.dataset?.siteName || (wpCheckedEls.length ? 'WordPress' : 'Google Blogger');
            } else if (totalChecked > 1) {
                dest = `${totalChecked} Tujuan Terpilih`;
            }

            if (currentMode === 'publish') {
                btnText.textContent = `Terbitkan ke ${dest} Sekarang`;
                if (btnIcon) btnIcon.setAttribute('data-lucide', 'send');
            } else if (currentMode === 'draft') {
                btnText.textContent = `Simpan Draf ke ${dest}`;
                if (btnIcon) btnIcon.setAttribute('data-lucide', 'file-edit');
            } else if (currentMode === 'future') {
                btnText.textContent = `Jadwalkan Penayangan ke ${dest}`;
                if (btnIcon) btnIcon.setAttribute('data-lucide', 'calendar-clock');
            }

            if (window.lucide) {
                lucide.createIcons();
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            updateSubmitButtonText();
        });

        // 3. Toggle Site Selector Dropdown
        function toggleSiteDropdown() {
            const container = document.getElementById('siteSelectorContainer');
            const toggleText = document.getElementById('toggleSiteText');
            if (container) {
                const isHidden = container.classList.toggle('hidden');
                if (toggleText) {
                    toggleText.textContent = isHidden ? 'Ganti Website' : 'Tutup Pilihan';
                }
            }
        }

        // 4. Handle Site Change Dropdown
        function handleSiteChange(selectEl) {
            const selectedOpt = selectEl.options[selectEl.selectedIndex];
            const siteId = selectedOpt.value;
            const siteName = selectedOpt.getAttribute('data-name');
            const siteUrl = selectedOpt.getAttribute('data-url');

            // Update hidden form input
            const hiddenInput = document.getElementById('selectedSiteIdInput');
            if (hiddenInput) {
                hiddenInput.value = siteId;
            }

            // Update Display Card
            const displayName = document.getElementById('displaySiteName');
            const displayUrl = document.getElementById('displaySiteUrl');
            if (displayName) displayName.textContent = siteName;
            if (displayUrl) {
                displayUrl.href = siteUrl;
                displayUrl.querySelector('span').textContent = siteUrl;
            }

            currentSiteName = siteName;
            updateSubmitButtonText();
        }

        // 5. Preset Schedule Helpers
        function setQuickSchedule(hoursAhead) {
            const date = new Date();
            date.setHours(date.getHours() + hoursAhead);
            formatAndSetDatetime(date);
        }

        function setQuickScheduleTomorrow(hour) {
            const date = new Date();
            date.setDate(date.getDate() + 1);
            date.setHours(hour, 0, 0, 0);
            formatAndSetDatetime(date);
        }

        function formatAndSetDatetime(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            const hours = String(date.getHours()).padStart(2, '0');
            const minutes = String(date.getMinutes()).padStart(2, '0');

            const formatted = `${year}-${month}-${day}T${hours}:${minutes}`;
            const input = document.getElementById('scheduled_at');
            if (input) {
                input.value = formatted;
            }
        }

        // 6. Submit Loading Indicator
        function handlePublishSubmit(event) {
            const wpChecked = document.querySelectorAll('input[name="site_ids[]"]:checked').length > 0;
            const bloggerChecked = document.querySelectorAll('input[name="blogger_site_ids[]"]:checked').length > 0;

            if (!wpChecked && !bloggerChecked) {
                alert('Silakan pilih minimal satu website WordPress atau blog Google Blogger untuk diterbitkan.');
                if (event) event.preventDefault();
                return false;
            }

            const submitBtn = document.getElementById('btnSubmitPublish');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
                submitBtn.innerHTML = `
                    <svg class="animate-spin -ml-1 mr-2.5 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <span>Mempublikasikan artikel...</span>
                `;
            }
            return true;
        }

        // Initialize icons on load
        document.addEventListener('DOMContentLoaded', function() {
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>
</x-app-layout>
