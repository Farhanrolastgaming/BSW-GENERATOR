<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <a href="{{ route('articles.index') }}" class="text-gray-500 hover:text-indigo-600 mr-3">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                </a>
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ __('Generate Artikel AI') }}
                    </h2>
                    <p class="text-xs text-gray-500 mt-0.5">Buat konten otomatis dan sinkronkan langsung ke akun WordPress & Blogger tertaut</p>
                </div>
            </div>
            @php
                $totalConnectedAccounts = (isset($sites) ? $sites->count() : 0) + (isset($bloggerSites) ? $bloggerSites->count() : 0);
            @endphp
            @if($totalConnectedAccounts > 1)
                <!-- Mode Switcher Tabs -->
                <div class="flex items-center bg-slate-100 p-1 rounded-xl text-xs font-semibold border border-slate-200 shadow-2xs">
                    <button type="button" 
                            id="tabBtnMulti" 
                            onclick="switchCreateMode('multi')" 
                            class="px-3.5 py-1.5 rounded-lg transition shadow-xs bg-white text-indigo-600 font-bold flex items-center gap-1.5 cursor-pointer">
                        <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                        <span>Mode Multi-Website ({{ $totalConnectedAccounts }} Akun)</span>
                    </button>
                    <button type="button" 
                            id="tabBtnSingle" 
                            onclick="switchCreateMode('single')" 
                            class="px-3.5 py-1.5 rounded-lg transition text-slate-600 hover:text-slate-900 font-medium flex items-center gap-1.5 cursor-pointer">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                        <span>Mode Single (1 Artikel)</span>
                    </button>
                </div>
            @endif
        </div>
    </x-slot>

    @if(session('error'))
        <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl flex items-center shadow-sm">
            <i data-lucide="x-circle" class="w-5 h-5 mr-3 text-rose-500 shrink-0"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    @if(session('warning'))
        <div class="mb-6 p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl flex items-center shadow-sm">
            <i data-lucide="alert-triangle" class="w-5 h-5 mr-3 text-amber-600 shrink-0"></i>
            <div>{{ session('warning') }}</div>
        </div>
    @endif

    @if($totalConnectedAccounts > 1)
        {{-- ======================================================== --}}
        {{-- TAMPILAN KHUSUS JIKA TERTAUT LEBIH DARI 1 AKUN           --}}
        {{-- ======================================================== --}}
        <div id="multiModeContainer" class="max-w-6xl mx-auto space-y-6">
            <!-- Header Guidance Card -->
            <div class="bg-gradient-to-r from-indigo-900 via-indigo-800 to-slate-900 rounded-2xl p-6 text-white shadow-lg">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-500/30 text-indigo-200 border border-indigo-400/30 mb-2">
                            <i data-lucide="sparkles" class="w-3.5 h-3.5 mr-1.5 text-amber-300"></i> Auto-Generate & Sync Multi-Website
                        </div>
                        <h3 class="text-xl font-bold">Generate Otomatis per Akun Website & Blog</h3>
                        <p class="text-sm text-indigo-200 mt-1 max-w-2xl">
                            Akun Anda tertaut dengan <strong>{{ $totalConnectedAccounts }} website & blog</strong>. Masukkan topik berbeda untuk masing-masing website atau blog. Sistem akan men-generate artikel sesuai topik dan aturan SEO Yoast, lalu menampilkan <strong>pratinjau</strong> untuk konfirmasi posting Anda.
                        </p>
                    </div>
                    <div class="shrink-0 flex items-center bg-white/10 backdrop-blur px-4 py-3 rounded-xl border border-white/10 text-xs text-indigo-100">
                        <i data-lucide="shield-check" class="w-5 h-5 text-emerald-400 mr-2 shrink-0"></i>
                        <span>Dilengkapi konfirmasi sebelum publish</span>
                    </div>
                </div>
            </div>

            <form action="{{ route('articles.multi-generate') }}" method="POST" id="multiGenerateForm" class="space-y-6">
                @csrf

                <!-- List of Connected Sites with Inputs -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-5 border-b border-gray-100 bg-gray-50/70 flex items-center justify-between">
                        <div>
                            <h4 class="font-bold text-gray-900 text-base flex items-center">
                                <i data-lucide="globe-2" class="w-4 h-4 mr-2 text-indigo-600"></i>
                                Daftar Akun Website WordPress Anda
                            </h4>
                            <p class="text-xs text-gray-500 mt-0.5">Tentukan topik dan opsi publikasi untuk masing-masing website di bawah.</p>
                        </div>
                        <div class="flex items-center space-x-2 text-xs">
                            <button type="button" onclick="selectAllSites(true)" class="text-indigo-600 hover:text-indigo-800 font-medium">Pilih Semua</button>
                            <span class="text-gray-300">|</span>
                            <button type="button" onclick="selectAllSites(false)" class="text-gray-500 hover:text-gray-700">Batal Pilih</button>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @foreach($sites as $index => $site)
                            <div class="p-6 transition hover:bg-slate-50/60 site-row" id="site_row_{{ $site->id }}" data-site-id="{{ $site->id }}" data-site-name="{{ $site->name }}">
                                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                                    <!-- Column 1: Checkbox & Site Info (col-span-4) -->
                                    <div class="lg:col-span-4 flex items-start space-x-3.5">
                                        <div class="pt-1.5">
                                            <input type="checkbox" 
                                                   name="sites[{{ $site->id }}][selected]" 
                                                   value="1" 
                                                   id="site_check_{{ $site->id }}"
                                                   onchange="updateSiteRowState({{ $site->id }}); updateSubmitButtonState();"
                                                   {{ old() ? (old("sites.{$site->id}.selected") ? 'checked' : '') : 'checked' }}
                                                   class="site-checkbox w-5 h-5 text-indigo-600 rounded-md border-gray-300 focus:ring-indigo-500 cursor-pointer">
                                        </div>
                                        <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 p-1.5 flex items-center justify-center shrink-0 shadow-xs">
                                            <img src="{{ $site->favicon_url }}" 
                                                 alt="{{ $site->name }}" 
                                                 class="w-6 h-6 object-contain rounded"
                                                 onerror="this.onerror=null; this.src='https://s.w.org/favicon.ico?2';">
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center flex-wrap gap-1">
                                                <label for="site_check_{{ $site->id }}" class="font-bold text-gray-900 text-sm block cursor-pointer hover:text-indigo-600 truncate">
                                                    {{ $site->name }}
                                                </label>
                                                <span id="site_skip_badge_{{ $site->id }}" class="hidden text-[10px] font-medium text-amber-700 bg-amber-50 border border-amber-200 px-1.5 py-0.2 rounded">
                                                    Dilewati
                                                </span>
                                            </div>
                                            <a href="{{ $site->url }}" target="_blank" class="text-xs text-indigo-600 hover:underline flex items-center mt-0.5 truncate">
                                                <span class="truncate">{{ $site->url }}</span>
                                                <i data-lucide="external-link" class="w-3 h-3 ml-1 shrink-0"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Column 2: Topic Input (col-span-4) -->
                                    <div id="topic_col_{{ $site->id }}" class="lg:col-span-4 transition-opacity duration-200">
                                        <div class="flex items-center justify-between gap-2 mb-1.5 flex-wrap">
                                            <label for="topic_{{ $site->id }}" class="block text-xs font-semibold uppercase tracking-wider text-gray-600">
                                                Focus Keyphrase <span id="topic_star_{{ $site->id }}" class="text-rose-500">*</span>
                                            </label>
                                            <div class="flex items-center gap-1.5">
                                                <div class="inline-flex items-center bg-slate-100 p-0.5 rounded-lg border border-slate-200/80 text-[10px] font-semibold">
                                                    <label class="cursor-pointer">
                                                        <input type="radio" name="sites[{{ $site->id }}][seo_plugin]" value="yoast" class="sr-only peer" {{ old("sites.{$site->id}.seo_plugin", 'yoast') === 'yoast' ? 'checked' : '' }} onchange="onMultiSeoPluginChange({{ $site->id }})">
                                                        <span class="px-2 py-0.5 rounded-md block transition peer-checked:bg-white peer-checked:text-indigo-700 peer-checked:shadow-2xs text-slate-500">Yoast</span>
                                                    </label>
                                                    <label class="cursor-pointer">
                                                        <input type="radio" name="sites[{{ $site->id }}][seo_plugin]" value="aioseo" class="sr-only peer" {{ old("sites.{$site->id}.seo_plugin") === 'aioseo' ? 'checked' : '' }} onchange="onMultiSeoPluginChange({{ $site->id }})">
                                                        <span class="px-2 py-0.5 rounded-md block transition peer-checked:bg-white peer-checked:text-emerald-700 peer-checked:shadow-2xs text-slate-500">AIOSEO</span>
                                                    </label>
                                                </div>
                                                <span id="yoast_badge_{{ $site->id }}" class="hidden text-[10px] font-medium px-1.5 py-0.5 rounded transition-all bg-gray-100 text-gray-500">
                                                </span>
                                            </div>
                                        </div>
                                        <div class="relative rounded-lg shadow-sm">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                                <i data-lucide="hash" class="w-4 h-4"></i>
                                            </div>
                                            <input type="text" 
                                                   name="sites[{{ $site->id }}][topic]" 
                                                   id="topic_{{ $site->id }}" 
                                                   class="pl-9 block w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 placeholder-gray-400 transition" 
                                                   placeholder="Contoh: Tips Digital Marketing 2026"
                                                   value="{{ old("sites.{$site->id}.topic") }}"
                                                   oninput="handleMultiTopicInput({{ $site->id }}, this.value)"
                                                   onchange="checkMultiKeyphrase({{ $site->id }}, this.value)"
                                                   onblur="checkMultiKeyphrase({{ $site->id }}, this.value)"
                                                   required>
                                        </div>

                                        <!-- Keyphrase Status Alert (Live Check) -->
                                        <div id="keyphrase_alert_{{ $site->id }}" class="hidden mt-1.5 text-[11px] rounded-lg p-2 flex items-center justify-between transition-all">
                                            <div class="flex items-center gap-1.5">
                                                <span id="keyphrase_icon_{{ $site->id }}" class="shrink-0"></span>
                                                <span id="keyphrase_text_{{ $site->id }}" class="font-medium"></span>
                                            </div>
                                            <span id="keyphrase_detail_{{ $site->id }}" class="text-[10px] opacity-80 truncate max-w-[150px]"></span>
                                        </div>
                                        
                                        <div class="flex items-center justify-between mt-1">
                                            <p id="topic_helper_{{ $site->id }}" class="text-[11px] text-gray-400 truncate">Topik ini khusus untuk website {{ $site->name }}</p>
                                            <button type="button" 
                                                    onclick="toggleContextBox({{ $site->id }})" 
                                                    id="btn_toggle_context_{{ $site->id }}"
                                                    class="text-[11px] font-semibold text-indigo-600 hover:text-indigo-800 flex items-center shrink-0 ml-1 hover:underline transition">
                                                <i data-lucide="sliders-horizontal" class="w-3 h-3 mr-1"></i>
                                                <span id="toggle_context_text_{{ $site->id }}">{{ old("sites.{$site->id}.context") ? '- Sembunyikan' : '+ Sudut Pandang' }}</span>
                                            </button>
                                        </div>

                                        <!-- Yoast Guidance Hint (muncul jika > 4 kata) -->
                                        <div id="yoast_hint_{{ $site->id }}" class="hidden mt-1.5 text-[11px] text-amber-800 bg-amber-50 border border-amber-200/80 rounded-md p-2 leading-relaxed">
                                            <span class="font-bold">💡 Tips Yoast:</span> Rekomendasi keyphrase ideal 1-4 kata. Jika nama tokoh panjang (misal <em>"Gibran Rakabuming Raka"</em>), tetap gunakan 4 kata untuk keyphrase lalu gunakan <strong>+ Sudut Pandang</strong> di bawah agar AI fokus ke isu yang Anda maksud!
                                        </div>

                                        <!-- Expandable Context / Angle Box -->
                                        <div id="context_box_{{ $site->id }}" class="{{ old("sites.{$site->id}.context") ? '' : 'hidden' }} mt-2 p-2.5 bg-slate-50 border border-slate-200 rounded-lg space-y-2">
                                            <div class="flex items-center justify-between">
                                                <label class="block text-[11px] font-bold text-slate-700 flex items-center">
                                                    <i data-lucide="sparkles" class="w-3 h-3 text-indigo-500 mr-1"></i>
                                                    Sudut Pandang / Konteks Khusus (Opsional)
                                                </label>
                                                <span class="text-[10px] text-slate-400">Arahkan fokus AI</span>
                                            </div>
                                            <textarea name="sites[{{ $site->id }}][context]" 
                                                      id="context_{{ $site->id }}" 
                                                      rows="2" 
                                                      class="block w-full rounded-md border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500 placeholder-gray-400 leading-relaxed" 
                                                      placeholder="Contoh: Bahas isu dan desakan mundur dari posisi Wapres RI 2024-2029, bukan saat mundur dari Walikota Solo.">{{ old("sites.{$site->id}.context") }}</textarea>
                                            
                                            <!-- Quick Preset Chips -->
                                            <div class="flex flex-wrap items-center gap-1.5 pt-0.5">
                                                <span class="text-[10px] text-slate-400 font-medium">Preset cepat:</span>
                                                <button type="button" 
                                                        onclick="insertPresetContext({{ $site->id }}, 'Bahas isu dan rumor terkini yang sedang hangat diperbincangkan publik saat ini')"
                                                        class="text-[10px] bg-white border border-slate-200 hover:border-indigo-300 hover:text-indigo-600 px-2 py-0.5 rounded-full text-slate-600 transition shadow-2xs">
                                                    🔥 Isu Terkini
                                                </button>
                                                <button type="button" 
                                                        onclick="insertPresetContext({{ $site->id }}, 'Fokus pada analisis dampak kebijakan dan implikasinya bagi masyarakat')"
                                                        class="text-[10px] bg-white border border-slate-200 hover:border-indigo-300 hover:text-indigo-600 px-2 py-0.5 rounded-full text-slate-600 transition shadow-2xs">
                                                    📊 Analisis & Dampak
                                                </button>
                                                <button type="button" 
                                                        onclick="insertPresetContext({{ $site->id }}, 'Klarifikasi fakta resmi, cek fakta, dan kronologi sebenarnya')"
                                                        class="text-[10px] bg-white border border-slate-200 hover:border-indigo-300 hover:text-indigo-600 px-2 py-0.5 rounded-full text-slate-600 transition shadow-2xs">
                                                    📖 Fakta & Klarifikasi
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Column 3: Kategori & Sub Kategori dari WordPress (col-span-4) -->
                                    <div id="category_col_{{ $site->id }}" class="lg:col-span-4 space-y-1.5 transition-opacity duration-200">
                                        <div class="flex items-center justify-between">
                                            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600">
                                                Kategori & Sub Kategori
                                            </label>
                                        </div>

                                        <!-- Multi-select Dropdown Trigger -->
                                        <div class="relative" id="cat_container_{{ $site->id }}">
                                            <button type="button" 
                                                    onclick="toggleCatDropdown({{ $site->id }})" 
                                                    id="cat_btn_{{ $site->id }}"
                                                    class="w-full bg-white border border-gray-300 rounded-lg py-2 px-3 text-xs flex items-center justify-between shadow-2xs hover:border-indigo-400 focus:outline-hidden focus:ring-2 focus:ring-indigo-500/20 transition">
                                                <span id="cat_label_{{ $site->id }}" class="truncate text-gray-700 font-medium">
                                                    Pilih Kategori...
                                                </span>
                                                <div class="flex items-center space-x-1 shrink-0 ml-2">
                                                    <span id="cat_count_{{ $site->id }}" class="hidden bg-indigo-100 text-indigo-700 text-[10px] font-bold px-1.5 py-0.2 rounded-full">0</span>
                                                    <i data-lucide="chevron-down" id="cat_arrow_{{ $site->id }}" class="w-3.5 h-3.5 text-gray-400 transition-transform duration-200"></i>
                                                </div>
                                            </button>

                                            <!-- Dropdown Box -->
                                            <div id="cat_dropdown_{{ $site->id }}" 
                                                 class="hidden absolute z-30 right-0 mt-1 w-full sm:w-80 bg-white border border-gray-200 rounded-xl shadow-xl p-3 max-h-72 flex flex-col space-y-2">
                                                
                                                <!-- Search Filter -->
                                                <div class="relative">
                                                    <i data-lucide="search" class="w-3.5 h-3.5 absolute left-2.5 top-2.5 text-gray-400 pointer-events-none"></i>
                                                    <input type="text" 
                                                           placeholder="Cari kategori..." 
                                                           oninput="filterCategories({{ $site->id }}, this.value)"
                                                           class="w-full pl-8 py-1 text-xs rounded-md border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
                                                </div>

                                                <!-- Categories Tree List -->
                                                <div class="overflow-y-auto space-y-1 pr-1 max-h-48 divide-y divide-gray-50" id="cat_list_{{ $site->id }}">
                                                    @if(!empty($site->categories_tree))
                                                        @foreach($site->categories_tree as $parent)
                                                            <div class="pt-1.5 first:pt-0 cat-item-group" data-name="{{ strtolower($parent['name']) }}">
                                                                <!-- Parent Category -->
                                                                <label class="flex items-center space-x-2 py-1 px-1.5 rounded-md hover:bg-slate-50 cursor-pointer text-xs font-semibold text-gray-800">
                                                                    <input type="checkbox" 
                                                                           name="sites[{{ $site->id }}][categories][]" 
                                                                           value="{{ $parent['id'] }}" 
                                                                           data-site-id="{{ $site->id }}"
                                                                           data-name="{{ $parent['name'] }}"
                                                                           onchange="updateCategorySelection({{ $site->id }})"
                                                                           class="cat-checkbox-{{ $site->id }} w-3.5 h-3.5 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                                                                    <span class="truncate">{{ $parent['name'] }}</span>
                                                                    <span class="text-[10px] text-gray-400 font-normal ml-auto">({{ $parent['count'] ?? 0 }})</span>
                                                                </label>

                                                                <!-- Child Categories -->
                                                                @if(!empty($parent['children']))
                                                                    <div class="pl-4 space-y-0.5 border-l-2 border-indigo-100 ml-2 my-0.5">
                                                                        @foreach($parent['children'] as $child)
                                                                            <label class="flex items-center space-x-2 py-0.5 px-1.5 rounded-md hover:bg-slate-50 cursor-pointer text-xs text-gray-600 cat-item-child" data-name="{{ strtolower($child['name']) }}">
                                                                                <input type="checkbox" 
                                                                                       name="sites[{{ $site->id }}][categories][]" 
                                                                                       value="{{ $child['id'] }}" 
                                                                                       data-site-id="{{ $site->id }}"
                                                                                       data-name="{{ $child['name'] }}"
                                                                                       onchange="updateCategorySelection({{ $site->id }})"
                                                                                       class="cat-checkbox-{{ $site->id }} w-3.5 h-3.5 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                                                                                <span class="truncate">↳ {{ $child['name'] }}</span>
                                                                                <span class="text-[10px] text-gray-400 ml-auto">({{ $child['count'] ?? 0 }})</span>
                                                                            </label>
                                                                        @endforeach
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <p class="text-[11px] text-gray-400 italic py-2 text-center">Tidak ada kategori ditemukan di WordPress.</p>
                                                    @endif
                                                </div>

                                                <div class="pt-2 border-t border-gray-100 flex items-center justify-between text-[11px]">
                                                    <button type="button" onclick="clearCategories({{ $site->id }})" class="text-gray-500 hover:text-rose-600 font-medium">Reset</button>
                                                    <button type="button" onclick="closeCatDropdown({{ $site->id }})" class="px-2.5 py-1 bg-indigo-600 text-white rounded-md font-semibold hover:bg-indigo-700">Selesai</button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Selected Badges Preview -->
                                        <div id="cat_badges_{{ $site->id }}" class="flex flex-wrap gap-1 pt-0.5 min-h-[22px]">
                                            <span class="text-[10px] text-gray-400 italic">Belum ada kategori dipilih</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Section: Google Blogger / Blogspot -->
                    @if(isset($bloggerSites) && $bloggerSites->count() > 0)
                        <div class="p-5 border-t border-b border-gray-100 bg-orange-50/60 flex items-center justify-between">
                            <div>
                                <h4 class="font-bold text-gray-900 text-base flex items-center">
                                    <img src="{{ asset('image/blogger.png') }}" alt="Blogger" class="w-5 h-5 mr-2 object-contain shrink-0">
                                    Daftar Blog Google Blogger Anda ({{ $bloggerSites->count() }})
                                </h4>
                                <p class="text-xs text-gray-500 mt-0.5">Tentukan topik artikel SEO untuk blog Blogger / Blogspot Anda di bawah.</p>
                            </div>
                        </div>

                        <div class="divide-y divide-gray-100">
                            @foreach($bloggerSites as $bSite)
                                <div class="p-6 transition hover:bg-orange-50/20 site-row blogger-row" id="site_row_blogger_{{ $bSite->id }}" data-site-id="blogger_{{ $bSite->id }}" data-site-name="{{ $bSite->name }}">
                                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                                        <!-- Column 1: Checkbox & Site Info (col-span-4) -->
                                        <div class="lg:col-span-4 flex items-start space-x-3.5">
                                            <div class="pt-1.5">
                                                <input type="checkbox" 
                                                       name="blogger_sites[{{ $bSite->id }}][selected]" 
                                                       value="1" 
                                                       id="site_check_blogger_{{ $bSite->id }}"
                                                       onchange="updateSiteRowState('blogger_{{ $bSite->id }}'); updateSubmitButtonState();"
                                                       {{ old() ? (old("blogger_sites.{$bSite->id}.selected") ? 'checked' : '') : 'checked' }}
                                                       class="site-checkbox w-5 h-5 text-orange-600 rounded-md border-gray-300 focus:ring-orange-500 cursor-pointer">
                                            </div>
                                            <div class="w-10 h-10 rounded-xl bg-orange-50 border border-orange-200 p-1.5 flex items-center justify-center shrink-0 shadow-xs">
                                                <img src="{{ $bSite->favicon_url }}" 
                                                     alt="{{ $bSite->name }}" 
                                                     class="w-6 h-6 object-contain rounded"
                                                     onerror="this.onerror=null; this.src='{{ asset('image/blogger.png') }}';">
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center flex-wrap gap-1">
                                                    <label for="site_check_blogger_{{ $bSite->id }}" class="font-bold text-gray-900 text-sm block cursor-pointer hover:text-orange-600 truncate">
                                                        {{ $bSite->name }}
                                                    </label>
                                                    <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-orange-100 text-orange-700 border border-orange-200 uppercase">
                                                        Blogger
                                                    </span>
                                                    <span id="site_skip_badge_blogger_{{ $bSite->id }}" class="hidden text-[10px] font-medium text-amber-700 bg-amber-50 border border-amber-200 px-1.5 py-0.2 rounded">
                                                        Dilewati
                                                    </span>
                                                </div>
                                                <a href="{{ $bSite->url }}" target="_blank" class="text-xs text-orange-600 hover:underline flex items-center mt-0.5 truncate">
                                                    <span class="truncate">{{ $bSite->clean_host }}</span>
                                                    <i data-lucide="external-link" class="w-3 h-3 ml-1 shrink-0"></i>
                                                </a>
                                            </div>
                                        </div>

                                        <!-- Column 2: Topic Input (col-span-4) -->
                                        <div id="topic_col_blogger_{{ $bSite->id }}" class="lg:col-span-4 transition-opacity duration-200">
                                            <div class="flex items-center justify-between gap-2 mb-1.5 flex-wrap">
                                                <label for="topic_blogger_{{ $bSite->id }}" class="block text-xs font-semibold uppercase tracking-wider text-gray-600">
                                                    Focus Keyphrase <span id="topic_star_blogger_{{ $bSite->id }}" class="text-rose-500">*</span>
                                                </label>
                                                <div class="flex items-center gap-1.5">
                                                    <div class="inline-flex items-center bg-slate-100 p-0.5 rounded-lg border border-slate-200/80 text-[10px] font-semibold">
                                                        <label class="cursor-pointer">
                                                            <input type="radio" name="blogger_sites[{{ $bSite->id }}][seo_plugin]" value="yoast" class="sr-only peer" {{ old("blogger_sites.{$bSite->id}.seo_plugin", 'yoast') === 'yoast' ? 'checked' : '' }} onchange="onMultiSeoPluginChange('blogger_{{ $bSite->id }}')">
                                                            <span class="px-2 py-0.5 rounded-md block transition peer-checked:bg-white peer-checked:text-indigo-700 peer-checked:shadow-2xs text-slate-500">Yoast</span>
                                                        </label>
                                                        <label class="cursor-pointer">
                                                            <input type="radio" name="blogger_sites[{{ $bSite->id }}][seo_plugin]" value="aioseo" class="sr-only peer" {{ old("blogger_sites.{$bSite->id}.seo_plugin") === 'aioseo' ? 'checked' : '' }} onchange="onMultiSeoPluginChange('blogger_{{ $bSite->id }}')">
                                                            <span class="px-2 py-0.5 rounded-md block transition peer-checked:bg-white peer-checked:text-emerald-700 peer-checked:shadow-2xs text-slate-500">AIOSEO</span>
                                                        </label>
                                                    </div>
                                                    <span id="yoast_badge_blogger_{{ $bSite->id }}" class="hidden text-[10px] font-medium px-1.5 py-0.5 rounded transition-all bg-gray-100 text-gray-500">
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="relative rounded-lg shadow-sm">
                                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                                    <i data-lucide="hash" class="w-4 h-4"></i>
                                                </div>
                                                <input type="text" 
                                                       name="blogger_sites[{{ $bSite->id }}][topic]" 
                                                       id="topic_blogger_{{ $bSite->id }}" 
                                                       class="pl-9 block w-full rounded-lg border-gray-300 text-sm focus:border-orange-500 focus:ring-orange-500 placeholder-gray-400 transition" 
                                                       placeholder="Contoh: Resep Masakan Tradisional Solo"
                                                       value="{{ old("blogger_sites.{$bSite->id}.topic") }}"
                                                       oninput="handleMultiTopicInput('blogger_{{ $bSite->id }}', this.value)"
                                                       onchange="checkMultiKeyphrase('blogger_{{ $bSite->id }}', this.value)"
                                                       onblur="checkMultiKeyphrase('blogger_{{ $bSite->id }}', this.value)"
                                                       required>
                                            </div>

                                            <!-- Keyphrase Status Alert (Live Check) -->
                                            <div id="keyphrase_alert_blogger_{{ $bSite->id }}" class="hidden mt-1.5 text-[11px] rounded-lg p-2 flex items-center justify-between transition-all">
                                                <div class="flex items-center gap-1.5">
                                                    <span id="keyphrase_icon_blogger_{{ $bSite->id }}" class="shrink-0"></span>
                                                    <span id="keyphrase_text_blogger_{{ $bSite->id }}" class="font-medium"></span>
                                                </div>
                                                <span id="keyphrase_detail_blogger_{{ $bSite->id }}" class="opacity-80 truncate max-w-[140px]"></span>
                                            </div>

                                            <p id="topic_helper_blogger_{{ $bSite->id }}" class="text-[11px] text-gray-400 mt-1">
                                                Topik ini khusus untuk blog {{ $bSite->name }}
                                            </p>

                                            <!-- Toggle Sudut Pandang -->
                                            <div class="mt-2 flex items-center justify-between text-xs">
                                                <button type="button" 
                                                        id="btn_toggle_context_blogger_{{ $bSite->id }}" 
                                                        onclick="toggleContextBox('blogger_{{ $bSite->id }}')" 
                                                        class="text-orange-600 hover:text-orange-700 font-semibold inline-flex items-center gap-1 hover:underline cursor-pointer">
                                                    <i data-lucide="sliders-horizontal" class="w-3 h-3"></i>
                                                    <span id="toggle_context_text_blogger_{{ $bSite->id }}">+ Sudut Pandang</span>
                                                </button>
                                            </div>

                                            <!-- Collapsible Sudut Pandang Box -->
                                            <div id="context_box_blogger_{{ $bSite->id }}" class="hidden mt-2 p-3 bg-orange-50/50 rounded-xl border border-orange-100 space-y-2">
                                                <div class="flex items-center justify-between">
                                                    <label for="context_blogger_{{ $bSite->id }}" class="block text-[11px] font-bold text-gray-700">
                                                        Instruksi Tambahan / Angle Artikel:
                                                    </label>
                                                </div>
                                                <textarea name="blogger_sites[{{ $bSite->id }}][context]" 
                                                          id="context_blogger_{{ $bSite->id }}" 
                                                          rows="2" 
                                                          class="w-full text-xs rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500 placeholder-gray-400" 
                                                          placeholder="Contoh: Fokus pada rekomendasi tempat kuliner malam hari di Solo">{{ old("blogger_sites.{$bSite->id}.context") }}</textarea>
                                            </div>
                                        </div>

                                        <!-- Column 3: Label / Tag Artikel Blogger (col-span-4) -->
                                        <div id="category_col_blogger_{{ $bSite->id }}" class="lg:col-span-4 space-y-1.5 transition-opacity duration-200">
                                            <div class="flex items-center justify-between">
                                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600">
                                                    Label / Tag Blogger
                                                </label>
                                                <span class="text-[10px] text-indigo-600 font-medium bg-indigo-50 px-1.5 py-0.2 rounded border border-indigo-200">Pisahkan dengan koma</span>
                                            </div>
                                            <input type="text" 
                                                   name="blogger_sites[{{ $bSite->id }}][labels]" 
                                                   id="cat_btn_blogger_{{ $bSite->id }}"
                                                   value="{{ old("blogger_sites.{$bSite->id}.labels") }}"
                                                   placeholder="Contoh: Kuliner, Wisata, Tips"
                                                   class="w-full bg-white border border-gray-300 rounded-lg py-2 px-3 text-xs text-gray-700 placeholder-gray-400 shadow-2xs hover:border-indigo-400 focus:border-indigo-500 focus:ring-indigo-500 transition">
                                            @if(!empty($bSite->existing_labels))
                                                <div class="flex flex-wrap gap-1.5 pt-1">
                                                    @foreach($bSite->existing_labels as $bLabel)
                                                        <button type="button"
                                                                data-target-input="cat_btn_blogger_{{ $bSite->id }}"
                                                                data-label="{{ $bLabel }}"
                                                                onclick="toggleBloggerLabel(this.dataset.targetInput, this.dataset.label)"
                                                                class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-orange-50 hover:bg-orange-100 text-orange-800 border border-orange-200 transition cursor-pointer">
                                                            + {{ $bLabel }}
                                                        </button>
                                                    @endforeach
                                                </div>
                                            @endif
                                            <p class="text-[11px] text-gray-400">Klik label yang ada di atas atau ketik manual (pisahkan dengan koma).</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Bottom Bar Action -->
                    <div class="p-6 bg-gray-50/70 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="text-xs text-gray-500 flex items-center">
                            <i data-lucide="info" class="w-4 h-4 text-indigo-500 mr-2 shrink-0"></i>
                            <span>Klik tombol di sebelah kanan untuk men-generate artikel untuk website terpilih sekaligus.</span>
                        </div>
                        <div class="flex items-center space-x-3 w-full sm:w-auto justify-end">
                            <a href="{{ route('articles.index') }}" class="px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-900 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition shadow-sm">
                                Batal
                            </a>
                            <button type="submit" id="btnSubmitMulti" class="inline-flex items-center justify-center px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-xl shadow-md transition-all hover:shadow-lg focus:ring-4 focus:ring-indigo-500/20">
                                <i data-lucide="sparkles" class="w-4 h-4 mr-2"></i>
                                <span id="btnSubmitText">Generate Semua & Lihat Preview</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <script>
            // Category Dropdown Handlers
            function toggleCatDropdown(siteId) {
                const dropdown = document.getElementById('cat_dropdown_' + siteId);
                const arrow = document.getElementById('cat_arrow_' + siteId);
                if (!dropdown) return;

                const isHidden = dropdown.classList.contains('hidden');

                // Close all other category dropdowns first
                document.querySelectorAll('[id^="cat_dropdown_"]').forEach(el => el.classList.add('hidden'));
                document.querySelectorAll('[id^="cat_arrow_"]').forEach(el => el.classList.remove('rotate-180'));

                if (isHidden) {
                    dropdown.classList.remove('hidden');
                    if (arrow) arrow.classList.add('rotate-180');
                    const searchInput = dropdown.querySelector('input[type="text"]');
                    if (searchInput) searchInput.focus();
                }
            }

            function closeCatDropdown(siteId) {
                const dropdown = document.getElementById('cat_dropdown_' + siteId);
                const arrow = document.getElementById('cat_arrow_' + siteId);
                if (dropdown) dropdown.classList.add('hidden');
                if (arrow) arrow.classList.remove('rotate-180');
            }

            // Close dropdowns on click outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('[id^="cat_container_"]')) {
                    document.querySelectorAll('[id^="cat_dropdown_"]').forEach(el => el.classList.add('hidden'));
                    document.querySelectorAll('[id^="cat_arrow_"]').forEach(el => el.classList.remove('rotate-180'));
                }
            });

            // Filter category list with search query
            function filterCategories(siteId, query) {
                const term = (query || '').toLowerCase().trim();
                const list = document.getElementById('cat_list_' + siteId);
                if (!list) return;

                const groups = list.querySelectorAll('.cat-item-group');
                groups.forEach(group => {
                    const parentName = group.getAttribute('data-name') || '';
                    const children = group.querySelectorAll('.cat-item-child');
                    let childMatches = false;

                    children.forEach(child => {
                        const childName = child.getAttribute('data-name') || '';
                        if (!term || childName.includes(term)) {
                            child.classList.remove('hidden');
                            childMatches = true;
                        } else {
                            child.classList.add('hidden');
                        }
                    });

                    if (!term || parentName.includes(term) || childMatches) {
                        group.classList.remove('hidden');
                    } else {
                        group.classList.add('hidden');
                    }
                });
            }

            // Update category badges, labels and count tag
            function updateCategorySelection(siteId) {
                const checked = Array.from(document.querySelectorAll('.cat-checkbox-' + siteId + ':checked'));
                const label = document.getElementById('cat_label_' + siteId);
                const countTag = document.getElementById('cat_count_' + siteId);
                const badgesContainer = document.getElementById('cat_badges_' + siteId);

                const names = checked.map(cb => cb.dataset.name).filter(Boolean);

                if (names.length === 0) {
                    if (label) {
                        label.textContent = 'Pilih Kategori...';
                        label.className = 'truncate text-gray-500 font-normal';
                    }
                    if (countTag) {
                        countTag.classList.add('hidden');
                        countTag.textContent = '0';
                    }
                    if (badgesContainer) {
                        badgesContainer.innerHTML = '<span class="text-[10px] text-gray-400 italic">Belum ada kategori dipilih</span>';
                    }
                } else {
                    if (label) {
                        label.textContent = names.join(', ');
                        label.className = 'truncate text-gray-800 font-medium';
                    }
                    if (countTag) {
                        countTag.classList.remove('hidden');
                        countTag.textContent = names.length;
                    }
                    if (badgesContainer) {
                        badgesContainer.innerHTML = names.map(n => 
                            `<span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-indigo-50 text-indigo-700 border border-indigo-200">
                                <span class="truncate max-w-[130px]">${n}</span>
                            </span>`
                        ).join('');
                    }
                }
            }

            // Reset all checked categories for a site
            function clearCategories(siteId) {
                document.querySelectorAll('.cat-checkbox-' + siteId).forEach(cb => {
                    cb.checked = false;
                });
                updateCategorySelection(siteId);
            }

            // Yoast Focus Keyphrase Word Counter & Guidance
            function countWords(str) {
                if (!str || !str.trim()) return 0;
                return str.trim().split(/\s+/).filter(Boolean).length;
            }

            function getMultiSeoPlugin(siteId) {
                const key = String(siteId);
                const name = key.startsWith('blogger_')
                    ? `blogger_sites[${key.replace('blogger_', '')}][seo_plugin]`
                    : `sites[${key}][seo_plugin]`;
                const checked = document.querySelector(`input[name="${name}"]:checked`);
                return checked ? checked.value : 'yoast';
            }

            function onMultiSeoPluginChange(siteId) {
                const key = String(siteId);
                const topicEl = document.getElementById('topic_' + key);
                updateYoastCounter(siteId, topicEl ? topicEl.value : '');
            }

            function updateYoastCounter(siteId, text) {
                const count = countWords(text);
                const badge = document.getElementById('yoast_badge_' + siteId);
                const hint = document.getElementById('yoast_hint_' + siteId);
                const plugin = getMultiSeoPlugin(siteId);
                const pluginLabel = plugin === 'aioseo' ? 'Ideal AIOSEO' : 'Ideal Yoast';
                if (!badge) return;

                if (count === 0) {
                    badge.className = 'hidden text-[10px] font-medium px-1.5 py-0.5 rounded transition-all bg-gray-100 text-gray-500';
                    badge.innerHTML = '';
                    if (hint) hint.classList.add('hidden');
                } else if (count <= 4) {
                    badge.className = 'text-[10px] font-semibold px-2 py-0.5 rounded transition-all bg-emerald-50 text-emerald-700 border border-emerald-200';
                    badge.innerHTML = `<span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1"></span> ${count} kata (${pluginLabel})`;
                    if (hint) hint.classList.add('hidden');
                } else {
                    badge.className = 'text-[10px] font-semibold px-2 py-0.5 rounded transition-all bg-amber-50 text-amber-700 border border-amber-200';
                    badge.innerHTML = `<span class="inline-block w-1.5 h-1.5 rounded-full bg-amber-500 mr-1"></span> ${count} kata`;
                    if (hint) hint.classList.remove('hidden');
                }
            }

            const multiKeyphraseTimers = {};

            function handleMultiTopicInput(siteId, val) {
                updateYoastCounter(siteId, val);
                clearTimeout(multiKeyphraseTimers[siteId]);
                multiKeyphraseTimers[siteId] = setTimeout(() => {
                    checkMultiKeyphrase(siteId, val);
                }, 300);
            }

            function checkMultiKeyphrase(siteId, topic) {
                const alertBox = document.getElementById('keyphrase_alert_' + siteId);
                const alertText = document.getElementById('keyphrase_text_' + siteId);
                const alertIcon = document.getElementById('keyphrase_icon_' + siteId);
                const alertDetail = document.getElementById('keyphrase_detail_' + siteId);

                if (!alertBox || !alertText) return;

                const trimmed = (topic || '').trim();
                if (!trimmed || !siteId) {
                    alertBox.classList.add('hidden');
                    return;
                }

                fetch(`{{ route('articles.check-keyphrase') }}?site_id=${encodeURIComponent(siteId)}&keyword=${encodeURIComponent(trimmed)}`, {
                    headers: { 'Accept': 'application/json' }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'used') {
                        alertBox.className = 'mt-1.5 text-[11px] rounded-lg p-2 flex items-center justify-between transition-all bg-amber-50 border border-amber-200 text-amber-800 shadow-2xs';
                        alertIcon.innerHTML = `<svg class="w-3.5 h-3.5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>`;
                        alertText.textContent = 'Keyphrase ini sudah pernah digunakan.';
                        if (alertDetail && data.article) {
                            const sourceTag = data.article.source_label ? `[${data.article.source_label}] ` : '';
                            if (data.article.url) {
                                alertDetail.innerHTML = `<a href="${data.article.url}" target="_blank" class="underline hover:text-amber-950 font-semibold">${sourceTag}${data.article.title} ↗</a>`;
                            } else {
                                alertDetail.textContent = `${sourceTag}(${data.article.title})`;
                            }
                            alertDetail.classList.remove('hidden');
                        }
                        alertBox.classList.remove('hidden');
                    } else if (data.status === 'available') {
                        alertBox.className = 'mt-1.5 text-[11px] rounded-lg p-2 flex items-center justify-between transition-all bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-2xs';
                        alertIcon.innerHTML = `<svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`;
                        alertText.textContent = 'Keyphrase bisa digunakan.';
                        if (alertDetail) alertDetail.classList.add('hidden');
                        alertBox.classList.remove('hidden');
                    } else {
                        alertBox.classList.add('hidden');
                    }
                })
                .catch(() => {
                    alertBox.classList.add('hidden');
                });
            }

            function toggleContextBox(siteId) {
                const box = document.getElementById('context_box_' + siteId);
                const text = document.getElementById('toggle_context_text_' + siteId);
                if (!box) return;

                if (box.classList.contains('hidden')) {
                    box.classList.remove('hidden');
                    if (text) text.textContent = '- Sembunyikan';
                    const txtArea = document.getElementById('context_' + siteId);
                    if (txtArea) txtArea.focus();
                } else {
                    box.classList.add('hidden');
                    if (text) text.textContent = '+ Sudut Pandang';
                }
                if (window.lucide) lucide.createIcons();
            }

            function insertPresetContext(siteId, presetText) {
                const textarea = document.getElementById('context_' + siteId);
                if (!textarea) return;

                if (!textarea.value.trim()) {
                    textarea.value = presetText;
                } else {
                    textarea.value = textarea.value.trim() + '. ' + presetText;
                }
                textarea.focus();
            }

            // Update row active/inactive state when site checkbox is toggled
            function updateSiteRowState(siteId) {
                const cb = document.getElementById('site_check_' + siteId);
                const row = document.getElementById('site_row_' + siteId);
                const topicCol = document.getElementById('topic_col_' + siteId);
                const catCol = document.getElementById('category_col_' + siteId);
                const topicInput = document.getElementById('topic_' + siteId);
                const contextInput = document.getElementById('context_' + siteId);
                const btnToggleContext = document.getElementById('btn_toggle_context_' + siteId);
                const catBtn = document.getElementById('cat_btn_' + siteId);
                const catCheckboxes = document.querySelectorAll('.cat-checkbox-' + siteId);
                const star = document.getElementById('topic_star_' + siteId);
                const helper = document.getElementById('topic_helper_' + siteId);
                const skipBadge = document.getElementById('site_skip_badge_' + siteId);

                if (!cb) return;

                const siteName = row ? row.dataset.siteName : '';

                if (cb.checked) {
                    // Active / Selected state
                    row?.classList.remove('bg-gray-50/50');
                    topicCol?.classList.remove('opacity-40', 'pointer-events-none', 'select-none');
                    catCol?.classList.remove('opacity-40', 'pointer-events-none', 'select-none');
                    if (topicInput) {
                        topicInput.disabled = false;
                        topicInput.required = true;
                    }
                    if (contextInput) {
                        contextInput.disabled = false;
                    }
                    if (btnToggleContext) {
                        btnToggleContext.disabled = false;
                    }
                    if (catBtn) {
                        catBtn.disabled = false;
                    }
                    catCheckboxes.forEach(c => c.disabled = false);
                    if (star) star.classList.remove('hidden');
                    if (skipBadge) skipBadge.classList.add('hidden');
                    if (helper) helper.textContent = 'Topik ini khusus untuk website ' + siteName;
                } else {
                    // Inactive / Unselected state
                    row?.classList.add('bg-gray-50/50');
                    topicCol?.classList.add('opacity-40', 'pointer-events-none', 'select-none');
                    catCol?.classList.add('opacity-40', 'pointer-events-none', 'select-none');
                    if (topicInput) {
                        topicInput.disabled = true;
                        topicInput.required = false;
                    }
                    if (contextInput) {
                        contextInput.disabled = true;
                    }
                    if (btnToggleContext) {
                        btnToggleContext.disabled = true;
                    }
                    if (catBtn) {
                        catBtn.disabled = true;
                    }
                    catCheckboxes.forEach(c => c.disabled = true);
                    closeCatDropdown(siteId);
                    if (star) star.classList.add('hidden');
                    if (skipBadge) skipBadge.classList.remove('hidden');
                    if (helper) helper.textContent = 'Website ini tidak dipilih (tidak perlu diisi & tidak akan di-generate).';
                }
            }

            function updateSubmitButtonState() {
                const totalSites = document.querySelectorAll('.site-checkbox').length;
                const checkedSites = document.querySelectorAll('.site-checkbox:checked').length;
                const btnText = document.getElementById('btnSubmitText');
                const btn = document.getElementById('btnSubmitMulti');

                if (btnText && btn) {
                    if (checkedSites === 0) {
                        btnText.textContent = 'Pilih Minimal 1 Website';
                        btn.classList.add('opacity-50', 'cursor-not-allowed');
                    } else if (checkedSites === totalSites) {
                        btnText.textContent = `Generate Semua (${totalSites}) & Lihat Preview`;
                        btn.classList.remove('opacity-50', 'cursor-not-allowed');
                    } else {
                        btnText.textContent = `Generate ${checkedSites} Website Terpilih & Lihat Preview`;
                        btn.classList.remove('opacity-50', 'cursor-not-allowed');
                    }
                }
            }

            function selectAllSites(checked) {
                document.querySelectorAll('.site-checkbox').forEach(cb => {
                    cb.checked = checked;
                    const siteId = cb.id.replace('site_check_', '');
                    updateSiteRowState(siteId);
                });
                updateSubmitButtonState();
            }

            // Sync on initial DOM load
            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('.site-checkbox').forEach(cb => {
                    const siteId = cb.id.replace('site_check_', '');
                    updateSiteRowState(siteId);
                    updateCategorySelection(siteId);
                    const topicInput = document.getElementById('topic_' + siteId);
                    if (topicInput) {
                        updateYoastCounter(siteId, topicInput.value);
                        if (topicInput.value.trim()) {
                            checkMultiKeyphrase(siteId, topicInput.value);
                        }
                    }
                });
                updateSubmitButtonState();
                if (window.lucide) lucide.createIcons();
            });

            // Form submit validation & loading state
            document.getElementById('multiGenerateForm').addEventListener('submit', function(e) {
                const selectedCheckboxes = document.querySelectorAll('.site-checkbox:checked');
                if (selectedCheckboxes.length === 0) {
                    e.preventDefault();
                    alert('Silakan centang minimal 1 website untuk di-generate.');
                    return false;
                }

                let hasEmptySelectedTopic = false;
                let firstEmptyInput = null;
                selectedCheckboxes.forEach(cb => {
                    const siteId = cb.id.replace('site_check_', '');
                    const topicInput = document.getElementById('topic_' + siteId);
                    if (!topicInput || !topicInput.value.trim()) {
                        hasEmptySelectedTopic = true;
                        if (!firstEmptyInput) firstEmptyInput = topicInput;
                    }
                });

                if (hasEmptySelectedTopic) {
                    e.preventDefault();
                    alert('Mohon isi Topik Artikel (Focus Keyword) untuk semua website yang dicentang.');
                    if (firstEmptyInput) {
                        firstEmptyInput.focus();
                    }
                    return false;
                }

                const btn = document.getElementById('btnSubmitMulti');
                btn.disabled = true;
                btn.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> Sedang Men-generate Artikel AI...';
            });
        </script>
        </div>
    @endif

    {{-- ======================================================== --}}
    {{-- TAMPILAN SINGLE WEBSITE / STANDAR                        --}}
    {{-- ======================================================== --}}
    <div id="singleModeContainer" class="{{ $totalConnectedAccounts > 1 ? 'hidden' : '' }} max-w-3xl mx-auto space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-indigo-50 to-purple-50">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-indigo-600 rounded-lg flex items-center justify-center mr-4">
                            <i data-lucide="sparkles" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">AI Content Generator</h3>
                            <p class="text-sm text-gray-500">Isi form berikut, dan AI akan membuat artikel SEO untuk Anda.</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('articles.generate') }}" method="POST" class="p-6 space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @php
                            $hasAnySite = (isset($sites) && $sites->count() > 0) || (isset($bloggerSites) && $bloggerSites->count() > 0);
                        @endphp
                        @if($hasAnySite)
                            <div class="md:col-span-2">
                                <label for="target_site" class="block text-sm font-medium text-gray-700">Target Website / Blog</label>
                                <select name="target_site" id="target_site" onchange="checkSingleKeyphrase(document.getElementById('keyword').value)" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @if(isset($sites) && $sites->count() > 0)
                                        <optgroup label="WordPress">
                                            @foreach($sites as $s)
                                                <option value="wp_{{ $s->id }}" {{ (old('target_site', request('site_id')) == 'wp_' . $s->id || old('target_site', request('site_id')) == $s->id || old('wordpress_site_id') == $s->id) ? 'selected' : '' }}>
                                                    {{ $s->name }} ({{ parse_url($s->url, PHP_URL_HOST) ?: $s->url }})
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                    @if(isset($bloggerSites) && $bloggerSites->count() > 0)
                                        <optgroup label="Google Blogger / Blogspot">
                                            @foreach($bloggerSites as $b)
                                                <option value="blogger_{{ $b->id }}" {{ (old('target_site', request('site_id')) == 'blogger_' . $b->id || old('blogger_site_id') == $b->id) ? 'selected' : '' }}>
                                                    {{ $b->name }} ({{ $b->clean_host }})
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                </select>
                                <p class="text-[11px] text-gray-400 mt-1">Artikel akan ditautkan ke akun website WordPress atau Google Blogger yang dipilih.</p>
                            </div>
                        @endif

                        <div class="md:col-span-2">
                            <div class="flex items-center justify-between gap-2 mb-1 flex-wrap">
                                <label for="keyword" class="block text-sm font-medium text-gray-700">Fokus Keyword / Topik <span class="text-rose-500">*</span></label>
                                <div class="flex items-center gap-2">
                                    <div class="inline-flex items-center bg-slate-100 p-0.5 rounded-lg border border-slate-200 text-xs font-semibold">
                                        <label class="cursor-pointer">
                                            <input type="radio" name="seo_plugin" value="yoast" class="sr-only peer" {{ old('seo_plugin', 'yoast') === 'yoast' ? 'checked' : '' }} onchange="onSingleSeoPluginChange()">
                                            <span class="px-2.5 py-1 rounded-md block transition peer-checked:bg-white peer-checked:text-indigo-700 peer-checked:shadow-2xs text-slate-500">Yoast SEO</span>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="seo_plugin" value="aioseo" class="sr-only peer" {{ old('seo_plugin') === 'aioseo' ? 'checked' : '' }} onchange="onSingleSeoPluginChange()">
                                            <span class="px-2.5 py-1 rounded-md block transition peer-checked:bg-white peer-checked:text-emerald-700 peer-checked:shadow-2xs text-slate-500">AIOSEO</span>
                                        </label>
                                    </div>
                                    <span id="single_yoast_badge" class="hidden text-[10px] font-medium px-2 py-0.5 rounded bg-gray-100 text-gray-500"></span>
                                </div>
                            </div>
                            <input type="text" name="keyword" id="keyword" value="{{ old('keyword') }}" 
                                   oninput="handleSingleKeywordInput(this.value)"
                                   class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" 
                                   placeholder="Contoh: cara membuat website wordpress" required>

                            <!-- Keyphrase Status Alert (Live Check) -->
                            <div id="single_keyphrase_alert" class="hidden mt-1.5 text-xs rounded-lg p-2.5 flex items-center justify-between transition-all">
                                <div class="flex items-center gap-2">
                                    <span id="single_keyphrase_icon" class="shrink-0"></span>
                                    <span id="single_keyphrase_text" class="font-medium"></span>
                                </div>
                                <span id="single_keyphrase_detail" class="text-[11px] opacity-80 truncate max-w-xs"></span>
                            </div>

                            <div id="single_yoast_hint" class="hidden mt-1.5 text-[11px] text-amber-800 bg-amber-50 border border-amber-200/80 rounded-md p-2">
                                <span class="font-bold">💡 Tips Yoast:</span> Rekomendasi keyphrase ideal 1-4 kata. Jika nama tokoh/istilah panjang, biarkan 4 kata untuk keyphrase lalu manfaatkan kolom <strong>Instruksi Tambahan / Sudut Pandang</strong> di bawah untuk memperjelas konteks!
                            </div>
                            @error('keyword') <p class="mt-1 text-sm text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="title" class="block text-sm font-medium text-gray-700">Judul Artikel (Opsional)</label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Biarkan kosong agar AI yang membuatkan judul">
                            @error('title') <p class="mt-1 text-sm text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="style" class="block text-sm font-medium text-gray-700">Gaya Penulisan</label>
                            <select name="style" id="style" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="informatif">Informatif</option>
                                <option value="persuasif">Persuasif</option>
                                <option value="tutorial">Tutorial / How-To</option>
                                <option value="listicle">Listicle</option>
                            </select>
                            @error('style') <p class="mt-1 text-sm text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <div class="flex items-center justify-between mb-1">
                                <label for="instructions" class="block text-sm font-medium text-gray-700">Instruksi Tambahan / Sudut Pandang (Opsional)</label>
                                <span class="text-xs text-gray-400">Arahkan fokus AI</span>
                            </div>
                            <textarea name="instructions" id="instructions" rows="3" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Contoh: Bahas isu dan desakan mundur dari posisi Wapres RI 2024-2029, bukan saat mundur dari Walikota Solo.">{{ old('instructions') }}</textarea>
                            
                            <!-- Quick Preset Chips -->
                            <div class="flex flex-wrap items-center gap-1.5 mt-2">
                                <span class="text-xs text-gray-400 font-medium">Preset cepat:</span>
                                <button type="button" 
                                        onclick="insertSinglePreset('Bahas isu dan rumor terkini yang sedang hangat diperbincangkan publik saat ini')"
                                        class="text-xs bg-gray-100 hover:bg-indigo-50 hover:text-indigo-600 px-2.5 py-1 rounded-md text-gray-600 transition shadow-2xs">
                                    🔥 Isu Terkini
                                </button>
                                <button type="button" 
                                        onclick="insertSinglePreset('Fokus pada analisis dampak kebijakan dan implikasinya bagi masyarakat')"
                                        class="text-xs bg-gray-100 hover:bg-indigo-50 hover:text-indigo-600 px-2.5 py-1 rounded-md text-gray-600 transition shadow-2xs">
                                    📊 Analisis & Dampak
                                </button>
                                <button type="button" 
                                        onclick="insertSinglePreset('Klarifikasi fakta resmi, cek fakta, dan kronologi sebenarnya')"
                                        class="text-xs bg-gray-100 hover:bg-indigo-50 hover:text-indigo-600 px-2.5 py-1 rounded-md text-gray-600 transition shadow-2xs">
                                    📖 Fakta & Klarifikasi
                                </button>
                            </div>
                            @error('instructions') <p class="mt-1 text-sm text-rose-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end pt-4 border-t border-gray-100">
                        <a href="{{ route('articles.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 mr-3">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex justify-center items-center py-2.5 px-6 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 transition-colors">
                            <i data-lucide="sparkles" class="w-4 h-4 mr-2"></i>
                            Generate Artikel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            let singleKeyphraseTimer = null;

            function handleSingleKeywordInput(text) {
                updateSingleYoastCounter(text);
                clearTimeout(singleKeyphraseTimer);
                singleKeyphraseTimer = setTimeout(() => {
                    checkSingleKeyphrase(text);
                }, 300);
            }

            function checkSingleKeyphrase(keyword) {
                const siteSelect = document.getElementById('target_site') || document.getElementById('wordpress_site_id');
                const siteId = siteSelect ? siteSelect.value : null;
                const alertBox = document.getElementById('single_keyphrase_alert');
                const alertText = document.getElementById('single_keyphrase_text');
                const alertIcon = document.getElementById('single_keyphrase_icon');
                const alertDetail = document.getElementById('single_keyphrase_detail');

                if (!alertBox || !alertText) return;

                const trimmed = (keyword || '').trim();
                if (!trimmed || !siteId) {
                    alertBox.classList.add('hidden');
                    return;
                }

                fetch(`{{ route('articles.check-keyphrase') }}?site_id=${encodeURIComponent(siteId)}&keyword=${encodeURIComponent(trimmed)}`, {
                    headers: { 'Accept': 'application/json' }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'used') {
                        alertBox.className = 'mt-1.5 text-xs rounded-lg p-2.5 flex items-center justify-between transition-all bg-amber-50 border border-amber-200 text-amber-800 shadow-2xs';
                        alertIcon.innerHTML = `<svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>`;
                        alertText.textContent = 'Keyphrase ini sudah pernah digunakan.';
                        if (alertDetail && data.article) {
                            const sourceTag = data.article.source_label ? `[${data.article.source_label}] ` : '';
                            if (data.article.url) {
                                alertDetail.innerHTML = `<a href="${data.article.url}" target="_blank" class="underline hover:text-amber-950 font-semibold">${sourceTag}${data.article.title} ↗</a>`;
                            } else {
                                alertDetail.textContent = `${sourceTag}(${data.article.title})`;
                            }
                            alertDetail.classList.remove('hidden');
                        }
                        alertBox.classList.remove('hidden');
                    } else if (data.status === 'available') {
                        alertBox.className = 'mt-1.5 text-xs rounded-lg p-2.5 flex items-center justify-between transition-all bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-2xs';
                        alertIcon.innerHTML = `<svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`;
                        alertText.textContent = 'Keyphrase bisa digunakan.';
                        if (alertDetail) alertDetail.classList.add('hidden');
                        alertBox.classList.remove('hidden');
                    } else {
                        alertBox.classList.add('hidden');
                    }
                })
                .catch(() => {
                    alertBox.classList.add('hidden');
                });
            }

            function getSingleSeoPlugin() {
                const checked = document.querySelector('input[name="seo_plugin"]:checked');
                return checked ? checked.value : 'yoast';
            }

            function onSingleSeoPluginChange() {
                const singleKeyword = document.getElementById('keyword');
                updateSingleYoastCounter(singleKeyword ? singleKeyword.value : '');
            }

            function updateSingleYoastCounter(text) {
                const count = (text || '').trim() ? text.trim().split(/\s+/).filter(Boolean).length : 0;
                const badge = document.getElementById('single_yoast_badge');
                const hint = document.getElementById('single_yoast_hint');
                const pluginLabel = getSingleSeoPlugin() === 'aioseo' ? 'Ideal AIOSEO' : 'Ideal Yoast';
                if (!badge) return;

                if (count === 0) {
                    badge.className = 'hidden text-[10px] font-medium px-2 py-0.5 rounded bg-gray-100 text-gray-500';
                    badge.innerHTML = '';
                    if (hint) hint.classList.add('hidden');
                } else if (count <= 4) {
                    badge.className = 'text-[10px] font-semibold px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200';
                    badge.innerHTML = `<span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1"></span> ${count} kata (${pluginLabel})`;
                    if (hint) hint.classList.add('hidden');
                } else {
                    badge.className = 'text-[10px] font-semibold px-2 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-200';
                    badge.innerHTML = `<span class="inline-block w-1.5 h-1.5 rounded-full bg-amber-500 mr-1"></span> ${count} kata`;
                    if (hint) hint.classList.remove('hidden');
                }
            }

            function insertSinglePreset(presetText) {
                const textarea = document.getElementById('instructions');
                if (!textarea) return;

                if (!textarea.value.trim()) {
                    textarea.value = presetText;
                } else {
                    textarea.value = textarea.value.trim() + '. ' + presetText;
                }
                textarea.focus();
            }

            document.addEventListener('DOMContentLoaded', function() {
                const singleKeyword = document.getElementById('keyword');
                if (singleKeyword) {
                    updateSingleYoastCounter(singleKeyword.value);
                    if (singleKeyword.value.trim()) {
                        checkSingleKeyphrase(singleKeyword.value);
                    }
                }
            });
        </script>
    </div>

    @if($totalConnectedAccounts > 1)
        <script>
            function switchCreateMode(mode) {
                const multiBox = document.getElementById('multiModeContainer');
                const singleBox = document.getElementById('singleModeContainer');
                const btnMulti = document.getElementById('tabBtnMulti');
                const btnSingle = document.getElementById('tabBtnSingle');

                if (mode === 'single') {
                    if (multiBox) multiBox.classList.add('hidden');
                    if (singleBox) singleBox.classList.remove('hidden');
                    if (btnSingle) {
                        btnSingle.className = 'px-3.5 py-1.5 rounded-lg transition shadow-xs bg-white text-indigo-600 font-bold flex items-center gap-1.5 cursor-pointer';
                    }
                    if (btnMulti) {
                        btnMulti.className = 'px-3.5 py-1.5 rounded-lg transition text-slate-600 hover:text-slate-900 font-medium flex items-center gap-1.5 cursor-pointer';
                    }
                } else {
                    if (multiBox) multiBox.classList.remove('hidden');
                    if (singleBox) singleBox.classList.add('hidden');
                    if (btnMulti) {
                        btnMulti.className = 'px-3.5 py-1.5 rounded-lg transition shadow-xs bg-white text-indigo-600 font-bold flex items-center gap-1.5 cursor-pointer';
                    }
                    if (btnSingle) {
                        btnSingle.className = 'px-3.5 py-1.5 rounded-lg transition text-slate-600 hover:text-slate-900 font-medium flex items-center gap-1.5 cursor-pointer';
                    }
                }
                if (window.lucide) lucide.createIcons();
            }

            function toggleBloggerLabel(inputId, label) {
                const input = document.getElementById(inputId);
                if (!input) return;

                const current = input.value
                    .split(',')
                    .map(s => s.trim())
                    .filter(Boolean);

                const idx = current.findIndex(s => s.toLowerCase() === label.toLowerCase());
                if (idx >= 0) {
                    current.splice(idx, 1);
                } else {
                    current.push(label);
                }
                input.value = current.join(', ');
            }
        </script>
    @endif
</x-app-layout>
