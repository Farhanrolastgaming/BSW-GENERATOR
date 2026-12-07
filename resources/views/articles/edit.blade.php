<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <a href="{{ route('articles.index') }}" class="text-gray-500 hover:text-indigo-600 mr-3">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Edit Artikel') }}
                </h2>
            </div>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg flex items-center">
            <i data-lucide="check-circle" class="w-5 h-5 mr-3 text-emerald-500"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Editor -->
        <div class="lg:col-span-2">
            <form action="{{ route('articles.update', $article) }}" method="POST" id="articleForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 space-y-5">
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700">Judul</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $article->title) }}" oninput="updateYoastSeoAudit()" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-lg font-medium" required>
                            @error('title') <p class="mt-1 text-sm text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="slug" class="block text-sm font-medium text-gray-700">Slug</label>
                            <input type="text" name="slug" id="slug" value="{{ old('slug', $article->slug) }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                            @error('slug') <p class="mt-1 text-sm text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Custom Classic WordPress-style Rich Editor (Visual & Code) -->
                        <div id="wpEditorContainer" class="space-y-1.5 transition-all">
                            <!-- Header with Label & Tabs (Visual vs Teks) -->
                            <div class="flex items-center justify-between">
                                <label class="block text-sm font-semibold text-gray-700 flex items-center gap-1.5">
                                    <i data-lucide="file-text" class="w-4 h-4 text-indigo-600"></i> Konten Artikel
                                </label>
                                
                                <!-- Tab Switcher: Visual vs Teks -->
                                <div class="flex items-center bg-slate-100 p-0.5 rounded-lg text-xs font-medium border border-slate-200">
                                    <button type="button" 
                                            id="tabVisual" 
                                            onclick="switchEditorTab('visual')"
                                            class="px-3 py-1 rounded-md text-xs font-bold transition shadow-xs bg-white text-indigo-600 flex items-center gap-1">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        Visual
                                    </button>
                                    <button type="button" 
                                            id="tabCode" 
                                            onclick="switchEditorTab('code')"
                                            class="px-3 py-1 rounded-md text-xs font-medium transition text-slate-600 hover:text-slate-900 flex items-center gap-1">
                                        <i data-lucide="code" class="w-3.5 h-3.5"></i>
                                        Teks / HTML
                                    </button>
                                </div>
                            </div>

                            <!-- Main Editor Box (Toolbar + Canvas) -->
                            <div id="editorBox" class="border border-slate-300 rounded-xl bg-white shadow-2xs overflow-hidden flex flex-col transition-all">
                                <!-- Floating Fullscreen Header (hidden by default) -->
                                <div id="fullscreenHeader" class="hidden px-5 py-2.5 bg-slate-900 text-white flex items-center justify-between text-xs border-b border-slate-800">
                                    <span class="font-medium flex items-center gap-2">
                                        <i data-lucide="edit-3" class="w-4 h-4 text-indigo-400"></i>
                                        Mode Layar Penuh (Distraction-Free) &bull; <span class="text-slate-300">{{ $article->title }}</span>
                                    </span>
                                    <button type="button" onclick="toggleFullscreen()" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-white rounded-lg flex items-center gap-1.5 transition font-medium border border-slate-700 shadow-sm">
                                        <i data-lucide="minimize" class="w-3.5 h-3.5"></i> Keluar Layar Penuh (ESC)
                                    </button>
                                </div>

                                <!-- Classic Toolbar Bar 1 (WordPress Classic Editor style) -->
                                <div class="bg-slate-100/95 border-b border-slate-200 px-3 py-1.5 flex flex-wrap items-center gap-1 text-slate-700 select-none">
                                    <!-- Format Dropdown -->
                                    <div class="relative inline-block">
                                        <select id="formatBlockSelect" onchange="applyFormatBlock(this.value)" class="text-xs font-medium py-1 px-2.5 pr-7 bg-white border border-slate-300 rounded hover:border-slate-400 focus:outline-none focus:ring-1 focus:ring-indigo-500 cursor-pointer shadow-2xs text-slate-700">
                                            <option value="p">Paragraph</option>
                                            <option value="h1">Heading 1</option>
                                            <option value="h2">Heading 2</option>
                                            <option value="h3">Heading 3</option>
                                            <option value="h4">Heading 4</option>
                                            <option value="h5">Heading 5</option>
                                            <option value="h6">Heading 6</option>
                                            <option value="pre">Preformatted</option>
                                        </select>
                                    </div>

                                    <div class="h-5 w-px bg-slate-300 mx-0.5"></div>

                                    <!-- Bold & Italic -->
                                    <button type="button" onclick="execCmd('bold')" title="Tebal (Ctrl+B)" class="wp-tool-btn font-bold font-serif px-2.5 py-1 rounded hover:bg-slate-200 active:bg-slate-300 text-sm text-slate-800">
                                        B
                                    </button>
                                    <button type="button" onclick="execCmd('italic')" title="Miring (Ctrl+I)" class="wp-tool-btn italic font-serif px-2.5 py-1 rounded hover:bg-slate-200 active:bg-slate-300 text-sm text-slate-800">
                                        I
                                    </button>

                                    <div class="h-5 w-px bg-slate-300 mx-0.5"></div>

                                    <!-- Bulleted & Numbered List -->
                                    <button type="button" onclick="execCmd('insertUnorderedList')" title="Daftar Berpoin" class="wp-tool-btn p-1.5 rounded hover:bg-slate-200 active:bg-slate-300 text-slate-700">
                                        <i data-lucide="list" class="w-4 h-4"></i>
                                    </button>
                                    <button type="button" onclick="execCmd('insertOrderedList')" title="Daftar Bernomor" class="wp-tool-btn p-1.5 rounded hover:bg-slate-200 active:bg-slate-300 text-slate-700">
                                        <i data-lucide="list-ordered" class="w-4 h-4"></i>
                                    </button>

                                    <!-- Blockquote -->
                                    <button type="button" onclick="applyBlockquote()" title="Kutipan (Blockquote)" class="wp-tool-btn px-2 py-1 rounded hover:bg-slate-200 active:bg-slate-300 font-serif font-black text-sm text-slate-700">
                                        “
                                    </button>

                                    <div class="h-5 w-px bg-slate-300 mx-0.5"></div>

                                    <!-- Alignment -->
                                    <button type="button" onclick="execCmd('justifyLeft')" title="Rata Kiri" class="wp-tool-btn p-1.5 rounded hover:bg-slate-200 active:bg-slate-300 text-slate-700">
                                        <i data-lucide="align-left" class="w-4 h-4"></i>
                                    </button>
                                    <button type="button" onclick="execCmd('justifyCenter')" title="Rata Tengah" class="wp-tool-btn p-1.5 rounded hover:bg-slate-200 active:bg-slate-300 text-slate-700">
                                        <i data-lucide="align-center" class="w-4 h-4"></i>
                                    </button>
                                    <button type="button" onclick="execCmd('justifyRight')" title="Rata Kanan" class="wp-tool-btn p-1.5 rounded hover:bg-slate-200 active:bg-slate-300 text-slate-700">
                                        <i data-lucide="align-right" class="w-4 h-4"></i>
                                    </button>

                                    <div class="h-5 w-px bg-slate-300 mx-0.5"></div>

                                    <!-- Link -->
                                    <button type="button" onclick="openLinkModal()" title="Sisipkan / Edit Tautan" class="wp-tool-btn p-1.5 rounded hover:bg-slate-200 active:bg-slate-300 text-slate-700">
                                        <i data-lucide="link" class="w-4 h-4"></i>
                                    </button>

                                    <!-- Read More Tag -->
                                    <button type="button" onclick="insertMoreTag()" title="Sisipkan Tag Read More (<!--more-->)" class="wp-tool-btn px-2 py-1 rounded hover:bg-slate-200 active:bg-slate-300 text-slate-700 flex items-center gap-0.5 border border-dashed border-slate-300 bg-white shadow-2xs">
                                        <span class="text-[10px] font-mono font-bold tracking-tight text-slate-600">---MORE---</span>
                                    </button>

                                    <!-- Kitchen Sink / Toolbar Toggle -->
                                    <button type="button" id="btnKitchenSink" onclick="toggleKitchenSink()" title="Buka/Tutup Baris Tambahan (Kitchen Sink)" class="wp-tool-btn p-1.5 rounded hover:bg-slate-200 active:bg-slate-300 text-slate-700">
                                        <i data-lucide="layout-grid" class="w-4 h-4"></i>
                                    </button>

                                    <div class="h-5 w-px bg-slate-300 mx-0.5"></div>

                                    <!-- Shortcodes Dropdown -->
                                    <div class="relative inline-block">
                                        <select id="shortcodeSelect" onchange="insertShortcode(this.value); this.selectedIndex=0;" class="text-xs font-medium py-1 px-2.5 pr-7 bg-white border border-slate-300 rounded hover:border-slate-400 focus:outline-none focus:ring-1 focus:ring-indigo-500 cursor-pointer shadow-2xs text-slate-700">
                                            <option value="" disabled selected>Shortcodes ▾</option>
                                            <option value="[toc]">[toc] Table of Contents</option>
                                            <option value="[box type=&quot;info&quot;]Teks informasi penting disini...[/box]">[box] Catatan Info</option>
                                            <option value="[box type=&quot;warning&quot;]Peringatan atau catatan penting...[/box]">[box] Peringatan</option>
                                            <option value="[button url=&quot;#&quot; target=&quot;_blank&quot;]Klik Disini[/button]">[button] Tombol CTA</option>
                                            <option value="[embed]https://www.youtube.com/watch?v=...[/embed]">[embed] Video YouTube</option>
                                            <option value="[gallery columns=&quot;3&quot;]">[gallery] Galeri Foto</option>
                                        </select>
                                    </div>

                                    <!-- Spacer -->
                                    <div class="flex-1"></div>

                                    <!-- Fullscreen Button -->
                                    <button type="button" id="btnFullscreen" onclick="toggleFullscreen()" title="Layar Penuh (Distraction-Free)" class="wp-tool-btn p-1.5 rounded hover:bg-slate-200 active:bg-slate-300 text-slate-700">
                                        <i data-lucide="maximize" class="w-4 h-4" id="fullscreenIcon"></i>
                                    </button>
                                </div>

                                <!-- Row 2: Kitchen Sink (Hidden by default, toggled via btnKitchenSink) -->
                                <div id="kitchenSinkRow" class="hidden bg-slate-50 border-b border-slate-200 px-3 py-1.5 flex flex-wrap items-center gap-1.5 text-slate-700 select-none">
                                    <!-- Strikethrough -->
                                    <button type="button" onclick="execCmd('strikeThrough')" title="Coret Teks (Strikethrough)" class="wp-tool-btn px-2.5 py-1 rounded hover:bg-slate-200 text-sm font-semibold text-slate-700 line-through">
                                        S
                                    </button>
                                    <!-- Underline -->
                                    <button type="button" onclick="execCmd('underline')" title="Garis Bawah (Ctrl+U)" class="wp-tool-btn px-2.5 py-1 rounded hover:bg-slate-200 text-sm font-semibold text-slate-700 underline">
                                        U
                                    </button>
                                    <!-- Horizontal Rule -->
                                    <button type="button" onclick="execCmd('insertHorizontalRule')" title="Garis Pemisah Horisontal (<hr>)" class="wp-tool-btn p-1.5 rounded hover:bg-slate-200 text-slate-700">
                                        <i data-lucide="minus" class="w-4 h-4"></i>
                                    </button>

                                    <div class="h-5 w-px bg-slate-300 mx-0.5"></div>

                                    <!-- Text Color Picker -->
                                    <label title="Pilih Warna Teks" class="wp-tool-btn px-2 py-1 rounded hover:bg-slate-200 text-slate-700 flex items-center gap-1.5 cursor-pointer text-xs font-semibold">
                                        <span>Warna</span>
                                        <input type="color" onchange="execCmd('foreColor', this.value)" class="w-4 h-4 p-0 border-0 rounded cursor-pointer">
                                    </label>

                                    <!-- Clear Formatting -->
                                    <button type="button" onclick="execCmd('removeFormat')" title="Hapus Pemformatan" class="wp-tool-btn p-1.5 rounded hover:bg-slate-200 text-slate-700">
                                        <i data-lucide="remove-formatting" class="w-4 h-4"></i>
                                    </button>

                                    <div class="h-5 w-px bg-slate-300 mx-0.5"></div>

                                    <!-- Undo / Redo -->
                                    <button type="button" onclick="execCmd('undo')" title="Batalkan (Undo)" class="wp-tool-btn p-1.5 rounded hover:bg-slate-200 text-slate-700">
                                        <i data-lucide="undo" class="w-4 h-4"></i>
                                    </button>
                                    <button type="button" onclick="execCmd('redo')" title="Ulangi (Redo)" class="wp-tool-btn p-1.5 rounded hover:bg-slate-200 text-slate-700">
                                        <i data-lucide="redo" class="w-4 h-4"></i>
                                    </button>
                                </div>

                                <!-- Canvas Body: Visual (contenteditable) vs Textarea (Code) -->
                                <div class="relative flex-1 bg-white">
                                    <!-- Visual Editor Area -->
                                    <div id="editorVisual" 
                                         contenteditable="true" 
                                         class="w-full min-h-[520px] p-6 focus:outline-none overflow-y-auto leading-relaxed text-slate-800"
                                         spellcheck="false">
                                    </div>

                                    <!-- Raw HTML Code Editor Area -->
                                    <textarea name="content" 
                                              id="content" 
                                              rows="25" 
                                              class="hidden w-full min-h-[520px] p-6 font-mono text-xs sm:text-sm border-0 focus:ring-0 focus:outline-none resize-y leading-relaxed text-slate-800 bg-slate-50/50" 
                                              required>{{ old('content', $article->content) }}</textarea>
                                </div>

                                <!-- Editor Status Footer -->
                                <div class="bg-slate-50 border-t border-slate-200 px-4 py-2 flex flex-wrap items-center justify-between text-xs text-slate-500 gap-2">
                                    <div class="flex items-center gap-3">
                                        <span id="liveWordCount" class="font-medium text-slate-700 flex items-center gap-1">
                                            <i data-lucide="file-text" class="w-3.5 h-3.5 text-slate-400"></i>
                                            <strong id="wordNum">0</strong> kata
                                        </span>
                                        <span class="text-slate-300">|</span>
                                        <span id="liveCharCount" class="text-slate-500">
                                            <span id="charNum">0</span> karakter
                                        </span>
                                        <span class="text-slate-300">|</span>
                                        <span id="readMoreStatus" class="inline-flex items-center gap-1 text-[11px] font-medium text-slate-500">
                                            Tag Read More: <span id="moreBadge" class="text-slate-400">Tidak ada</span>
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-[11px] text-slate-400">Pintasan: <strong>Ctrl+B</strong> (Tebal), <strong>Ctrl+I</strong> (Miring), <strong>Ctrl+Z</strong> (Undo)</span>
                                    </div>
                                </div>
                            </div>
                            @error('content') <p class="mt-1 text-sm text-rose-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-between">
                        <a href="{{ route('mass-publish.create', $article) }}" class="inline-flex items-center py-2.5 px-5 border border-indigo-200 text-sm font-medium rounded-lg text-indigo-700 bg-indigo-50 hover:bg-indigo-100 transition-colors">
                            <i data-lucide="send" class="w-4 h-4 mr-2"></i>
                            Publikasi
                        </a>
                        <button type="submit" class="inline-flex justify-center items-center py-2.5 px-6 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 transition-colors">
                            <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Sidebar Right Widgets -->
        <div class="space-y-6">
            <!-- 1. Yoast SEO Realtime Audit Widget -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center justify-between mb-3 gap-2 flex-wrap">
                    <h3 class="text-sm font-bold text-gray-900 flex items-center">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 mr-2 animate-pulse" id="seoStatusDot"></span>
                        <span id="seoAuditTitle">{{ ($article->seo_plugin ?? 'yoast') === 'aioseo' ? 'AIOSEO TruSEO Audit' : 'Yoast SEO Audit' }}</span>
                    </h3>
                    <div class="flex items-center gap-1.5">
                        <input type="hidden" name="seo_plugin" id="seo_plugin_input" value="{{ $article->seo_plugin ?? 'yoast' }}">
                        <div class="inline-flex items-center bg-slate-100 p-0.5 rounded-lg border border-slate-200 text-[10px] font-semibold">
                            <button type="button" onclick="switchAuditPlugin('yoast')" id="auditBtnYoast"
                                    class="px-2 py-0.5 rounded-md transition cursor-pointer {{ ($article->seo_plugin ?? 'yoast') === 'yoast' ? 'bg-white text-indigo-700 shadow-2xs' : 'text-slate-500' }}">
                                Yoast
                            </button>
                            <button type="button" onclick="switchAuditPlugin('aioseo')" id="auditBtnAioseo"
                                    class="px-2 py-0.5 rounded-md transition cursor-pointer {{ ($article->seo_plugin ?? 'yoast') === 'aioseo' ? 'bg-white text-emerald-700 shadow-2xs' : 'text-slate-500' }}">
                                AIOSEO
                            </button>
                        </div>
                        <span id="seoBadge" class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                            100% Siap Terbit
                        </span>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="mb-4">
                    <div class="flex justify-between items-center text-xs mb-1">
                        <span class="text-gray-500 font-medium">Skor Kepatuhan SEO</span>
                        <span id="seoPercentageText" class="font-extrabold text-emerald-600 text-sm">100%</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                        <div id="seoProgressBar" class="bg-emerald-500 h-2.5 rounded-full transition-all duration-300" style="width: 100%"></div>
                    </div>
                </div>

                <!-- Audit Checklist Items -->
                <div class="space-y-2 pt-2 border-t border-gray-100 text-xs text-gray-600" id="seoChecklist">
                    <!-- Item 1: Focus Keyphrase Input -->
                    <div class="flex items-start gap-2" id="check_keyphrase_set">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5 check-icon"></i>
                        <div>
                            <span class="font-semibold text-gray-800">Focus Keyphrase:</span>
                            <span class="check-msg text-gray-500 block text-[11px]">Terisi (1-4 kata ideal)</span>
                        </div>
                    </div>

                    <!-- Item 2: Keyphrase in Introduction (Paragraf Pertama) -->
                    <div class="flex items-start gap-2" id="check_intro">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5 check-icon"></i>
                        <div>
                            <span class="font-semibold text-gray-800">Paragraf Pertama:</span>
                            <span class="check-msg text-gray-500 block text-[11px]">Memuat keyphrase di awal kalimat</span>
                        </div>
                    </div>

                    <!-- Item 3: Keyphrase in Title & Length (Max 60 chars) -->
                    <div class="flex items-start gap-2" id="check_title">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5 check-icon"></i>
                        <div>
                            <span class="font-semibold text-gray-800">Judul Artikel:</span>
                            <span class="check-msg text-gray-500 block text-[11px]">Memuat keyphrase (maks 60 karakter)</span>
                        </div>
                    </div>

                    <!-- Item 4: Keyphrase in Meta Description & Length (Max 139-160) -->
                    <div class="flex items-start gap-2" id="check_meta">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5 check-icon"></i>
                        <div>
                            <span class="font-semibold text-gray-800">Meta Description:</span>
                            <span class="check-msg text-gray-500 block text-[11px]">Memuat keyphrase & ringkas</span>
                        </div>
                    </div>

                    <!-- Item 5: Content Word Count (>= 600 words) -->
                    <div class="flex items-start gap-2" id="check_length">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5 check-icon"></i>
                        <div>
                            <span class="font-semibold text-gray-800">Panjang Artikel:</span>
                            <span class="check-msg text-gray-500 block text-[11px]">Minimal 600 kata</span>
                        </div>
                    </div>

                    <!-- Item 6: Keyphrase in Subheading (H2/H3/H4) -->
                    <div class="flex items-start gap-2" id="check_subheading">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5 check-icon"></i>
                        <div>
                            <span class="font-semibold text-gray-800">Sub-Judul (H4/H2):</span>
                            <span class="check-msg text-gray-500 block text-[11px]">Memuat variasi keyphrase</span>
                        </div>
                    </div>

                    <!-- Item 7: Featured Image -->
                    <div class="flex items-start gap-2" id="check_image">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5 check-icon"></i>
                        <div>
                            <span class="font-semibold text-gray-800">Featured Image:</span>
                            <span class="check-msg text-gray-500 block text-[11px]">Thumbnail terpasang</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Informasi SEO (Focus Keyphrase & Meta Description) -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-4 flex items-center">
                    <i data-lucide="search" class="w-4 h-4 mr-2 text-indigo-500"></i>
                    Informasi SEO
                </h3>

                <div class="space-y-4">
                    <div>
                        <label for="focus_keyword" class="block text-sm font-medium text-gray-700">Fokus Keyword</label>
                        <input type="text" 
                               name="focus_keyword" 
                               id="focus_keyword" 
                               form="articleForm" 
                               value="{{ old('focus_keyword', $article->focus_keyword) }}" 
                               oninput="updateYoastSeoAudit()"
                               class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>

                    <div>
                        <label for="meta_description" class="block text-sm font-medium text-gray-700">Meta Description</label>
                        <textarea name="meta_description" 
                                  id="meta_description" 
                                  form="articleForm" 
                                  rows="3" 
                                  oninput="document.getElementById('metaCount').textContent = this.value.length; updateYoastSeoAudit();"
                                  class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" 
                                  maxlength="160">{{ old('meta_description', $article->meta_description) }}</textarea>
                        <p class="mt-1 text-xs text-gray-500"><span id="metaCount">{{ Str::length($article->meta_description ?? '') }}</span>/160 karakter</p>
                    </div>
                </div>
            </div>

            <!-- 3. Kategori Berita (Hierarki Induk & Anak WordPress) -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-semibold text-gray-900 flex items-center">
                        <i data-lucide="folder-tree" class="w-4 h-4 mr-2 text-indigo-500"></i>
                        Kategori Berita
                    </h3>
                    <span class="text-[10px] text-indigo-600 bg-indigo-50 border border-indigo-100 px-2 py-0.5 rounded-full font-medium">
                        {{ $site ? $site->name : ($bloggerSite ? $bloggerSite->name . ' (Blogger)' : 'Draft') }}
                    </span>
                </div>

                @if(!empty($categoriesTree) && count($categoriesTree) > 0)
                    <!-- Search Category -->
                    <div class="relative mb-2.5">
                        <i data-lucide="search" class="w-3.5 h-3.5 absolute left-2.5 top-2.5 text-gray-400 pointer-events-none"></i>
                        <input type="text" 
                               id="catSearchInput" 
                               placeholder="Cari kategori..." 
                               oninput="filterEditCategories(this.value)"
                               class="w-full pl-8 py-1.5 text-xs rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <!-- Categories Tree Scrollable Box -->
                    <div class="max-h-56 overflow-y-auto space-y-1 pr-1 border border-gray-200 rounded-lg p-2.5 bg-gray-50/50" id="editCatList">
                        @php
                            $currentCats = (array) ($article->categories ?? []);
                        @endphp
                        @foreach($categoriesTree as $parent)
                            @php
                                $isParentChecked = in_array($parent['name'], $currentCats) || in_array((string)$parent['id'], $currentCats);
                            @endphp
                            <div class="pt-1 first:pt-0 edit-cat-group" data-name="{{ strtolower($parent['name']) }}">
                                <!-- Parent Category (Induk) -->
                                <label class="flex items-center space-x-2 py-1 px-1.5 rounded-md hover:bg-white cursor-pointer text-xs font-semibold text-gray-800">
                                    <input type="checkbox" 
                                           name="categories[]" 
                                           form="articleForm"
                                           value="{{ $parent['name'] }}" 
                                           {{ $isParentChecked ? 'checked' : '' }}
                                           class="w-3.5 h-3.5 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                                    <span class="truncate">{{ $parent['name'] }}</span>
                                    <span class="text-[10px] text-gray-400 font-normal ml-auto">({{ $parent['count'] ?? 0 }})</span>
                                </label>

                                <!-- Child Categories (Anak) -->
                                @if(!empty($parent['children']))
                                    <div class="pl-4 space-y-0.5 border-l-2 border-indigo-100 ml-2 my-0.5">
                                        @foreach($parent['children'] as $child)
                                            @php
                                                $isChildChecked = in_array($child['name'], $currentCats) || in_array((string)$child['id'], $currentCats);
                                            @endphp
                                            <label class="flex items-center space-x-2 py-0.5 px-1.5 rounded-md hover:bg-white cursor-pointer text-xs text-gray-600 edit-cat-child" data-name="{{ strtolower($child['name']) }}">
                                                <input type="checkbox" 
                                                       name="categories[]" 
                                                       form="articleForm"
                                                       value="{{ $child['name'] }}" 
                                                       {{ $isChildChecked ? 'checked' : '' }}
                                                       class="w-3.5 h-3.5 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                                                <span class="truncate">↳ {{ $child['name'] }}</span>
                                                <span class="text-[10px] text-gray-400 ml-auto">({{ $child['count'] ?? 0 }})</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <p class="text-[11px] text-gray-400 mt-1.5">Pilih kategori induk & anak yang sesuai untuk artikel ini.</p>
                @else
                    <div class="text-xs text-gray-400 italic py-3 text-center bg-gray-50 rounded-lg border border-gray-200">
                        @if($site)
                            Tidak ada kategori ditemukan di situs WordPress {{ $site->name }}.
                        @elseif($bloggerSite)
                            Label untuk Google Blogger dapat dikelola melalui Fokus Keyword dan Tag Artikel di bawah.
                        @else
                            Artikel ini belum ditautkan ke situs WordPress atau Google Blogger.
                        @endif
                    </div>
                @endif
            </div>

            <!-- 4. Tag Artikel (Interactive Add/Remove Tag Chips) -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-semibold text-gray-900 flex items-center">
                        <i data-lucide="tag" class="w-4 h-4 mr-2 text-indigo-500"></i>
                        Tag Artikel
                    </h3>
                    <span class="text-[10px] text-gray-400 font-medium">Bisa tambah & hapus</span>
                </div>

                <div class="space-y-2.5">
                    <!-- Interactive Tags Pill Container -->
                    <div id="tagsListContainer" class="flex flex-wrap gap-1.5 min-h-[36px] p-2 bg-gray-50/70 border border-gray-200 rounded-lg">
                        <!-- Populated by JS -->
                    </div>

                    <!-- Input for Adding New Tag -->
                    <div class="flex items-center gap-1.5 mt-2">
                        <input type="text" 
                               id="newTagInput" 
                               placeholder="Ketik tag baru lalu Enter..." 
                               onkeydown="handleTagKeydown(event)"
                               class="block w-full rounded-lg border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500 placeholder-gray-400">
                        <button type="button" 
                                onclick="addTagFromInput()" 
                                class="px-3 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 rounded-lg text-xs font-semibold shrink-0 transition cursor-pointer">
                            + Tambah
                        </button>
                    </div>
                    <p class="text-[11px] text-gray-400">Tekan <kbd class="px-1 py-0.5 bg-gray-100 border border-gray-200 rounded text-[10px]">Enter</kbd> atau tanda koma <kbd class="px-1 py-0.5 bg-gray-100 border border-gray-200 rounded text-[10px]">,</kbd> untuk menambahkan tag.</p>

                    <!-- Hidden input to submit with the main form -->
                    <input type="hidden" name="tags" id="tagsHiddenInput" form="articleForm" value="{{ $article->tags }}">
                </div>
            </div>

            <!-- Thumbnail / Featured Image Section -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-3 flex items-center justify-between">
                    <span class="flex items-center">
                        <i data-lucide="image" class="w-4 h-4 mr-2 text-indigo-500"></i>
                        Thumbnail / Featured Image
                    </span>
                    <span class="text-[11px] font-normal text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full border border-indigo-100">Drag & Drop</span>
                </h3>

                <!-- Drag & Drop Dropzone Container -->
                <div class="mb-4 relative">
                    <!-- Dropzone Loading Overlay -->
                    <div id="dropzoneLoading" class="hidden absolute inset-0 bg-white/90 backdrop-blur-2xs rounded-xl flex flex-col items-center justify-center gap-2 z-20 border border-indigo-100 shadow-sm">
                        <div class="w-7 h-7 border-3 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
                        <span class="text-xs font-semibold text-indigo-700">Menyinkronkan gambar ke artikel...</span>
                    </div>

                    <!-- Image Preview (if image exists) -->
                    <div id="imagePreviewContainer" 
                         onclick="triggerFileInput()"
                         class="{{ $article->featured_image_url ? '' : 'hidden' }} relative rounded-xl overflow-hidden border-2 border-slate-200 bg-slate-50 group aspect-video cursor-pointer shadow-xs transition hover:border-indigo-500">
                        <img id="imagePreview" src="{{ $article->featured_image_url ?? '' }}" alt="Preview Thumbnail" class="w-full h-full object-cover">
                        
                        <!-- Hover Overlay -->
                        <div class="absolute inset-0 bg-slate-900/50 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center text-white text-xs font-medium gap-1.5 backdrop-blur-[1px]">
                            <i data-lucide="upload-cloud" class="w-6 h-6 text-white animate-bounce"></i>
                            <span>Klik atau Drop Gambar Baru untuk Mengganti</span>
                        </div>

                        <!-- Top-Right Remove Button -->
                        <div class="absolute top-2 right-2 z-10" onclick="event.stopPropagation()">
                            <button type="button" onclick="removeImage()" class="bg-rose-600 hover:bg-rose-700 text-white px-2.5 py-1 rounded-lg text-xs font-medium shadow-md transition flex items-center gap-1">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Hapus
                            </button>
                        </div>
                    </div>

                    <!-- Dropzone Area (when no image) -->
                    <div id="dropZone" 
                         onclick="triggerFileInput()"
                         class="{{ $article->featured_image_url ? 'hidden' : '' }} border-2 border-dashed border-slate-300 hover:border-indigo-500 rounded-xl p-6 text-center bg-slate-50/60 hover:bg-indigo-50/30 transition-all cursor-pointer group">
                        <div class="w-12 h-12 rounded-full bg-indigo-50 group-hover:bg-indigo-100 text-indigo-600 flex items-center justify-center mx-auto mb-2.5 transition group-hover:scale-105">
                            <i data-lucide="upload-cloud" class="w-6 h-6"></i>
                        </div>
                        <p class="text-xs font-semibold text-gray-800">
                            <span class="text-indigo-600 underline">Pilih file foto</span> atau tarik (drag & drop) ke sini
                        </p>
                        <p class="text-[11px] text-gray-400 mt-1">Mendukung JPG, PNG, atau WebP (Maks. 5 MB)</p>
                    </div>

                    <!-- Selected File Info Badge -->
                    <div id="fileInfoBadge" class="hidden mt-2 p-2.5 bg-indigo-50 border border-indigo-100 rounded-lg flex items-center justify-between text-xs text-indigo-900">
                        <div class="flex items-center gap-2 truncate">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                            <span id="fileNameDisplay" class="font-medium truncate"></span>
                            <span id="fileSizeDisplay" class="text-[10px] text-indigo-500 shrink-0"></span>
                        </div>
                        <button type="button" onclick="removeImage()" class="text-rose-500 hover:text-rose-700 ml-2 shrink-0">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <!-- Hidden Actual File Input -->
                <input type="file" 
                       name="featured_image_file" 
                       id="featured_image_file" 
                       form="articleForm" 
                       accept="image/jpeg,image/png,image/webp,image/gif"
                       class="hidden"
                       onchange="handleFileSelect(this.files)">

                <!-- Hidden Input for Removing Image -->
                <input type="hidden" name="remove_featured_image" id="remove_featured_image" form="articleForm" value="0">

                <!-- Alternative: URL Input -->
                <div class="pt-2 border-t border-gray-100 space-y-2">
                    <label for="featured_image_url" class="block text-xs font-semibold text-gray-600 flex items-center justify-between">
                        <span>Atau Gunakan Link / URL Gambar</span>
                        <span class="text-[10px] text-gray-400 font-normal">Opsional</span>
                    </label>
                    <div class="relative">
                        <input type="url" 
                               name="featured_image_url" 
                               id="featured_image_url" 
                               form="articleForm" 
                               value="{{ old('featured_image_url', $article->featured_image_url) }}" 
                               oninput="previewUrlImage(this.value)"
                               class="block w-full rounded-lg border-gray-300 text-xs shadow-sm focus:border-indigo-500 focus:ring-indigo-500 pr-8" 
                               placeholder="https://example.com/foto.jpg">
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-gray-400">
                            <i data-lucide="link" class="w-3.5 h-3.5"></i>
                        </div>
                    </div>
                    @error('featured_image_file') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                    @error('featured_image_url') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-4 flex items-center">
                    <i data-lucide="info" class="w-4 h-4 mr-2 text-indigo-500"></i>
                    Detail Artikel
                </h3>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Dibuat</dt>
                        <dd class="font-medium text-gray-900">{{ $article->created_at->format('d M Y, H:i') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Diperbarui</dt>
                        <dd class="font-medium text-gray-900">{{ $article->updated_at->format('d M Y, H:i') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Jumlah Kata</dt>
                        <dd class="font-medium text-gray-900" id="detailWordCount">{{ str_word_count(strip_tags($article->content)) }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>

    <!-- Modal Link / Tautan -->
    <div id="linkModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 text-center">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs transition-opacity" onclick="closeLinkModal()"></div>
            <div class="relative bg-white rounded-2xl max-w-md w-full p-6 text-left shadow-2xl border border-slate-100 z-10 animate-in fade-in zoom-in-95 duration-150">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                        <i data-lucide="link" class="w-4 h-4 text-indigo-600"></i>
                        Sisipkan / Edit Tautan
                    </h3>
                    <button type="button" onclick="closeLinkModal()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
                <div class="space-y-3.5 text-xs">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">URL / Alamat Tautan</label>
                        <input type="url" id="linkModalUrl" placeholder="https://example.com" class="w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 py-2">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Teks Tautan</label>
                        <input type="text" id="linkModalText" placeholder="Teks yang ditampilkan" class="w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 py-2">
                    </div>
                    <div class="flex items-center gap-2 pt-1">
                        <input type="checkbox" id="linkModalTarget" checked class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <label for="linkModalTarget" class="text-slate-600 select-none cursor-pointer">Buka tautan di tab baru (<code>target="_blank"</code>)</label>
                    </div>
                </div>
                <div class="mt-5 flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closeLinkModal()" class="px-3.5 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 font-medium text-xs transition">
                        Batal
                    </button>
                    <button type="button" onclick="applyLinkFromModal()" class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-xs shadow-xs transition">
                        Terapkan Tautan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Classic WordPress-style Visual Editor Content Styles */
        #editorVisual {
            min-height: 520px;
            font-size: 15px;
            line-height: 1.8;
            color: #1e293b;
            outline: none;
        }
        #editorVisual p {
            margin-bottom: 1.15em;
        }
        #editorVisual h1 {
            font-size: 1.85rem;
            font-weight: 800;
            margin-top: 1.5em;
            margin-bottom: 0.6em;
            color: #0f172a;
            line-height: 1.3;
        }
        #editorVisual h2 {
            font-size: 1.45rem;
            font-weight: 700;
            margin-top: 1.4em;
            margin-bottom: 0.55em;
            color: #1e293b;
            line-height: 1.35;
        }
        #editorVisual h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-top: 1.25em;
            margin-bottom: 0.45em;
            color: #334155;
        }
        #editorVisual h4 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-top: 1.15em;
            margin-bottom: 0.4em;
            color: #475569;
        }
        #editorVisual h5, #editorVisual h6 {
            font-weight: 600;
            margin-top: 1em;
            margin-bottom: 0.35em;
            color: #475569;
        }
        #editorVisual ul {
            list-style-type: disc;
            margin-left: 1.75rem;
            margin-bottom: 1.15em;
        }
        #editorVisual ol {
            list-style-type: decimal;
            margin-left: 1.75rem;
            margin-bottom: 1.15em;
        }
        #editorVisual li {
            margin-bottom: 0.35em;
        }
        #editorVisual blockquote {
            border-left: 4px solid #6366f1;
            padding: 0.75rem 1.25rem;
            margin: 1.3em 0;
            color: #475569;
            font-style: italic;
            background: #f8fafc;
            border-radius: 0 0.5rem 0.5rem 0;
        }
        #editorVisual a {
            color: #4f46e5;
            text-decoration: underline;
            font-weight: 500;
        }
        #editorVisual a:hover {
            color: #3730a3;
        }
        #editorVisual img {
            max-width: 100%;
            height: auto;
            border-radius: 0.5rem;
            margin: 1.25em auto;
            display: block;
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
        }
        #editorVisual hr {
            border: 0;
            border-top: 1px solid #cbd5e1;
            margin: 1.5em 0;
        }
        #editorVisual pre {
            background: #0f172a;
            color: #e2e8f0;
            padding: 1rem;
            border-radius: 0.5rem;
            overflow-x: auto;
            font-family: monospace;
            font-size: 0.85rem;
            margin-bottom: 1.15em;
        }
        /* WordPress More Tag badge */
        #editorVisual .wp-more-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 1.5rem 0;
            padding: 0.5rem;
            background: #f1f5f9;
            border-top: 2px dashed #94a3b8;
            border-bottom: 2px dashed #94a3b8;
            color: #64748b;
            font-family: monospace;
            font-weight: 700;
            font-size: 11px;
            letter-spacing: 0.05em;
            user-select: none;
            cursor: default;
        }
        /* Fullscreen mode styling */
        .wp-editor-fullscreen {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            z-index: 99999 !important;
            border-radius: 0 !important;
            margin: 0 !important;
            background: white !important;
        }
        .wp-editor-fullscreen #editorVisual,
        .wp-editor-fullscreen #content {
            min-height: calc(100vh - 150px) !important;
            max-height: calc(100vh - 150px) !important;
            height: calc(100vh - 150px) !important;
        }
    </style>

    <script>
        // =========================================================================
        // CLASSIC WORDPRESS-STYLE RICH EDITOR ENGINE (Visual & Code Modes)
        // =========================================================================
        let currentEditorMode = 'visual';
        let savedVisualRange = null;

        const editorVisual = document.getElementById('editorVisual');
        const contentEl = document.getElementById('content');
        const wordNumEl = document.getElementById('wordNum');
        const charNumEl = document.getElementById('charNum');
        const moreBadgeEl = document.getElementById('moreBadge');
        const detailWordCount = document.getElementById('detailWordCount');
        const formatBlockSelect = document.getElementById('formatBlockSelect');

        // Format raw HTML to Visual Editor HTML (converts <!--more--> to visual divider)
        function formatToVisual(html) {
            if (!html || !html.trim()) return '<p><br></p>';
            return html.replace(/<!--more-->/gi, '<div class="wp-more-badge" contenteditable="false" data-wp-more="true">--- LEBIH BANYAK / READ MORE ---</div>');
        }

        // Convert Visual Editor HTML back to clean raw HTML (converts visual divider back to <!--more-->)
        function parseVisualToHtml() {
            if (!editorVisual) return '';
            const clone = editorVisual.cloneNode(true);
            const badges = clone.querySelectorAll('.wp-more-badge, [data-wp-more="true"]');
            badges.forEach(b => {
                b.replaceWith(document.createTextNode('\n<!--more-->\n'));
            });
            return clone.innerHTML;
        }

        // Synchronize Visual content into Textarea
        function syncVisualToTextarea() {
            if (!editorVisual || !contentEl) return;
            const cleanHtml = parseVisualToHtml();
            contentEl.value = cleanHtml;
            updateCounts(cleanHtml);
        }

        // Real-time Word & Character Counter
        function updateCounts(html = null) {
            const raw = html !== null ? html : (currentEditorMode === 'visual' ? parseVisualToHtml() : contentEl.value);
            const textOnly = raw.replace(/<[^>]*>/g, ' ').replace(/&nbsp;/gi, ' ').replace(/\s+/g, ' ').trim();
            const words = textOnly ? textOnly.split(/\s+/).length : 0;
            const chars = textOnly.length;

            if (wordNumEl) wordNumEl.textContent = words;
            if (charNumEl) charNumEl.textContent = chars;
            if (detailWordCount) detailWordCount.textContent = words;

            if (moreBadgeEl) {
                if (raw.includes('<!--more-->') || (editorVisual && editorVisual.querySelector('[data-wp-more="true"]'))) {
                    moreBadgeEl.textContent = 'Terpasang';
                    moreBadgeEl.className = 'text-emerald-600 font-bold';
                } else {
                    moreBadgeEl.textContent = 'Tidak ada';
                    moreBadgeEl.className = 'text-slate-400';
                }
            }
        }

        // Switch Tab: Visual <-> Teks / HTML
        function switchEditorTab(mode) {
            if (mode === currentEditorMode) return;

            const tabVisual = document.getElementById('tabVisual');
            const tabCode = document.getElementById('tabCode');

            if (mode === 'code') {
                contentEl.value = parseVisualToHtml();
                editorVisual.classList.add('hidden');
                contentEl.classList.remove('hidden');

                tabVisual.className = 'px-3 py-1 rounded-md text-xs font-medium transition text-slate-600 hover:text-slate-900 flex items-center gap-1';
                tabCode.className = 'px-3 py-1 rounded-md text-xs font-bold transition shadow-xs bg-white text-indigo-600 flex items-center gap-1';
                currentEditorMode = 'code';
            } else {
                editorVisual.innerHTML = formatToVisual(contentEl.value);
                contentEl.classList.add('hidden');
                editorVisual.classList.remove('hidden');

                tabCode.className = 'px-3 py-1 rounded-md text-xs font-medium transition text-slate-600 hover:text-slate-900 flex items-center gap-1';
                tabVisual.className = 'px-3 py-1 rounded-md text-xs font-bold transition shadow-xs bg-white text-indigo-600 flex items-center gap-1';
                currentEditorMode = 'visual';
            }
            updateCounts();
            if (window.lucide) lucide.createIcons();
        }

        // Execute Formatting Commands
        function execCmd(command, value = null) {
            if (currentEditorMode === 'visual') {
                editorVisual.focus();
                document.execCommand(command, false, value);
                syncVisualToTextarea();
            } else {
                wrapTextareaSelection(command, value);
            }
        }

        // Helper to format selection in Raw Code / Textarea mode
        function wrapTextareaSelection(command, value = null) {
            const start = contentEl.selectionStart;
            const end = contentEl.selectionEnd;
            const selected = contentEl.value.substring(start, end);
            let replacement = selected;

            switch(command) {
                case 'bold':
                    replacement = `<strong>${selected || 'teks tebal'}</strong>`;
                    break;
                case 'italic':
                    replacement = `<em>${selected || 'teks miring'}</em>`;
                    break;
                case 'underline':
                    replacement = `<u>${selected || 'teks bergaris'}</u>`;
                    break;
                case 'strikeThrough':
                    replacement = `<s>${selected || 'teks coret'}</s>`;
                    break;
                case 'insertUnorderedList':
                    replacement = `\n<ul>\n  <li>${selected || 'Poin list'}</li>\n</ul>\n`;
                    break;
                case 'insertOrderedList':
                    replacement = `\n<ol>\n  <li>${selected || 'Poin bernomor'}</li>\n</ol>\n`;
                    break;
                case 'justifyLeft':
                    replacement = `<p style="text-align: left;">${selected}</p>`;
                    break;
                case 'justifyCenter':
                    replacement = `<p style="text-align: center;">${selected}</p>`;
                    break;
                case 'justifyRight':
                    replacement = `<p style="text-align: right;">${selected}</p>`;
                    break;
                case 'insertHorizontalRule':
                    replacement = `\n<hr>\n`;
                    break;
                case 'foreColor':
                    replacement = `<span style="color: ${value};">${selected || 'teks berwarna'}</span>`;
                    break;
                case 'removeFormat':
                    replacement = selected.replace(/<[^>]*>/g, '');
                    break;
                case 'undo':
                    document.execCommand('undo');
                    return;
                case 'redo':
                    document.execCommand('redo');
                    return;
            }

            contentEl.setRangeText(replacement, start, end, 'select');
            updateCounts();
        }

        // Heading & Block Formatting
        function applyFormatBlock(tag) {
            if (currentEditorMode === 'visual') {
                editorVisual.focus();
                if (tag === 'p') {
                    document.execCommand('formatBlock', false, '<p>');
                } else if (tag === 'pre') {
                    document.execCommand('formatBlock', false, '<pre>');
                } else {
                    document.execCommand('formatBlock', false, '<' + tag + '>');
                }
                syncVisualToTextarea();
            } else {
                const start = contentEl.selectionStart;
                const end = contentEl.selectionEnd;
                const selected = contentEl.value.substring(start, end);
                const replacement = `<${tag}>${selected || 'Judul'}</${tag}>`;
                contentEl.setRangeText(replacement, start, end, 'select');
                updateCounts();
            }
        }

        // Blockquote Formatting
        function applyBlockquote() {
            if (currentEditorMode === 'visual') {
                editorVisual.focus();
                document.execCommand('formatBlock', false, '<blockquote>');
                syncVisualToTextarea();
            } else {
                const start = contentEl.selectionStart;
                const end = contentEl.selectionEnd;
                const selected = contentEl.value.substring(start, end);
                const replacement = `\n<blockquote><p>${selected || 'Kutipan teks...'}</p></blockquote>\n`;
                contentEl.setRangeText(replacement, start, end, 'select');
                updateCounts();
            }
        }

        // Insert WordPress <!--more--> tag
        function insertMoreTag() {
            if (currentEditorMode === 'visual') {
                editorVisual.focus();
                const moreHtml = '<div class="wp-more-badge" contenteditable="false" data-wp-more="true">--- LEBIH BANYAK / READ MORE ---</div><p><br></p>';
                document.execCommand('insertHTML', false, moreHtml);
                syncVisualToTextarea();
            } else {
                const start = contentEl.selectionStart;
                const end = contentEl.selectionEnd;
                contentEl.setRangeText('\n<!--more-->\n', start, end, 'end');
                updateCounts();
            }
        }

        // Insert Shortcode
        function insertShortcode(code) {
            if (!code) return;
            if (currentEditorMode === 'visual') {
                editorVisual.focus();
                document.execCommand('insertHTML', false, code + '&nbsp;');
                syncVisualToTextarea();
            } else {
                const start = contentEl.selectionStart;
                const end = contentEl.selectionEnd;
                contentEl.setRangeText(code, start, end, 'end');
                updateCounts();
            }
        }

        // Toggle Kitchen Sink (Row 2 Toolbar)
        function toggleKitchenSink() {
            const row = document.getElementById('kitchenSinkRow');
            const btn = document.getElementById('btnKitchenSink');
            row.classList.toggle('hidden');
            if (!row.classList.contains('hidden')) {
                btn.classList.add('bg-slate-200', 'text-indigo-600');
            } else {
                btn.classList.remove('bg-slate-200', 'text-indigo-600');
            }
            if (window.lucide) lucide.createIcons();
        }

        // Fullscreen Mode Toggle
        function toggleFullscreen() {
            const box = document.getElementById('editorBox');
            const header = document.getElementById('fullscreenHeader');
            const icon = document.getElementById('fullscreenIcon');
            const isFull = box.classList.toggle('wp-editor-fullscreen');

            if (isFull) {
                header.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
                if (icon) icon.setAttribute('data-lucide', 'minimize');
            } else {
                header.classList.add('hidden');
                document.body.style.overflow = '';
                if (icon) icon.setAttribute('data-lucide', 'maximize');
            }
            if (window.lucide) lucide.createIcons();
        }

        // Link Modal Handlers
        function saveVisualSelection() {
            const sel = window.getSelection();
            if (sel.getRangeAt && sel.rangeCount) {
                savedVisualRange = sel.getRangeAt(0);
            }
        }

        function openLinkModal() {
            const modal = document.getElementById('linkModal');
            const urlInput = document.getElementById('linkModalUrl');
            const textInput = document.getElementById('linkModalText');

            let selectedText = '';
            if (currentEditorMode === 'visual') {
                saveVisualSelection();
                const sel = window.getSelection();
                selectedText = sel.toString().trim();
            } else {
                const start = contentEl.selectionStart;
                const end = contentEl.selectionEnd;
                selectedText = contentEl.value.substring(start, end).trim();
            }

            textInput.value = selectedText;
            urlInput.value = '';
            modal.classList.remove('hidden');
            setTimeout(() => urlInput.focus(), 60);
            if (window.lucide) lucide.createIcons();
        }

        function closeLinkModal() {
            document.getElementById('linkModal').classList.add('hidden');
        }

        function applyLinkFromModal() {
            const url = document.getElementById('linkModalUrl').value.trim();
            const text = document.getElementById('linkModalText').value.trim() || url;
            const isNewTab = document.getElementById('linkModalTarget').checked;

            if (!url) {
                alert('Harap masukkan URL tautan.');
                return;
            }

            const targetAttr = isNewTab ? ' target="_blank" rel="noopener noreferrer"' : '';
            const linkHtml = `<a href="${url}"${targetAttr}>${text}</a>`;

            if (currentEditorMode === 'visual') {
                editorVisual.focus();
                if (savedVisualRange) {
                    const sel = window.getSelection();
                    sel.removeAllRanges();
                    sel.addRange(savedVisualRange);
                }
                document.execCommand('insertHTML', false, linkHtml);
                syncVisualToTextarea();
            } else {
                const start = contentEl.selectionStart;
                const end = contentEl.selectionEnd;
                contentEl.setRangeText(linkHtml, start, end, 'end');
                updateCounts();
            }

            closeLinkModal();
        }

        // Initialize Editor on page load
        document.addEventListener('DOMContentLoaded', function() {
            if (editorVisual && contentEl) {
                editorVisual.innerHTML = formatToVisual(contentEl.value);
                updateCounts();

                // Live input listeners for Visual mode
                editorVisual.addEventListener('input', function() {
                    syncVisualToTextarea();
                    updateYoastSeoAudit();
                });
                editorVisual.addEventListener('keyup', function() {
                    syncVisualToTextarea();
                    updateYoastSeoAudit();
                });
                editorVisual.addEventListener('paste', function() {
                    setTimeout(() => {
                        syncVisualToTextarea();
                        updateYoastSeoAudit();
                    }, 10);
                });

                // Live input listener for Code mode
                contentEl.addEventListener('input', function() {
                    updateCounts();
                    updateYoastSeoAudit();
                });
            }

            // Keyboard shortcut ESC to exit fullscreen or close modal
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    const box = document.getElementById('editorBox');
                    if (box && box.classList.contains('wp-editor-fullscreen')) {
                        toggleFullscreen();
                    }
                    const linkModal = document.getElementById('linkModal');
                    if (linkModal && !linkModal.classList.contains('hidden')) {
                        closeLinkModal();
                    }
                }
            });

            // Ensure Visual HTML is converted to clean HTML into Textarea on Form Submit
            const articleForm = document.getElementById('articleForm');
            if (articleForm) {
                articleForm.addEventListener('submit', function() {
                    if (currentEditorMode === 'visual') {
                        contentEl.value = parseVisualToHtml();
                    }
                });
            }

            // Initialize Tags and Yoast SEO Audit
            initTags();
            updateYoastSeoAudit();
            if (window.lucide) lucide.createIcons();
        });

        // =========================================================================
        // META & THUMBNAIL HANDLERS
        // =========================================================================
        document.getElementById('meta_description').addEventListener('input', function() {
            document.getElementById('metaCount').textContent = this.value.length;
        });

        const dropZone = document.getElementById('dropZone');
        const imagePreviewContainer = document.getElementById('imagePreviewContainer');
        const fileInput = document.getElementById('featured_image_file');

        function triggerFileInput() {
            fileInput.click();
        }

        // Prevent browser default open-file behavior on drag
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
            imagePreviewContainer.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        // Visual highlight when dragging over
        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => {
                dropZone.classList.add('border-indigo-600', 'bg-indigo-50', 'ring-2', 'ring-indigo-300');
            }, false);
            imagePreviewContainer.addEventListener(eventName, () => {
                imagePreviewContainer.classList.add('border-indigo-600', 'ring-2', 'ring-indigo-300');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => {
                dropZone.classList.remove('border-indigo-600', 'bg-indigo-50', 'ring-2', 'ring-indigo-300');
            }, false);
            imagePreviewContainer.addEventListener(eventName, () => {
                imagePreviewContainer.classList.remove('border-indigo-600', 'ring-2', 'ring-indigo-300');
            }, false);
        });

        // Drop event handlers
        dropZone.addEventListener('drop', handleDrop, false);
        imagePreviewContainer.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            if (files && files.length > 0) {
                fileInput.files = files;
                handleFileSelect(files);
            }
        }

        function handleFileSelect(files) {
            if (!files || files.length === 0) return;
            const file = files[0];
            if (!file.type.match('image.*')) {
                alert('Silakan pilih file gambar (JPG, PNG, atau WebP).');
                return;
            }

            const dropzoneLoading = document.getElementById('dropzoneLoading');
            if (dropzoneLoading) dropzoneLoading.classList.remove('hidden');

            // Display file name & size immediately
            const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
            document.getElementById('fileNameDisplay').textContent = file.name;
            document.getElementById('fileSizeDisplay').textContent = '(' + sizeInMB + ' MB)';
            document.getElementById('fileInfoBadge').classList.remove('hidden');

            // Gather current editor content & title to preserve any unsaved typing
            const currentContent = (currentEditorMode === 'visual') ? parseVisualToHtml() : contentEl.value;
            const currentTitle = document.getElementById('title') ? document.getElementById('title').value : '';

            const formData = new FormData();
            formData.append('image', file);
            formData.append('current_content', currentContent);
            formData.append('current_title', currentTitle);
            formData.append('_token', '{{ csrf_token() }}');

            fetch(`/articles/{{ $article->id }}/upload-image`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (dropzoneLoading) dropzoneLoading.classList.add('hidden');

                if (data.status === 'success') {
                    // Update preview container
                    document.getElementById('imagePreview').src = data.image_url;
                    document.getElementById('imagePreviewContainer').classList.remove('hidden');
                    document.getElementById('dropZone').classList.add('hidden');
                    document.getElementById('featured_image_url').value = data.image_url;
                    document.getElementById('remove_featured_image').value = '0';
                    fileInput.value = '';

                    // Synchronize updated content into both Visual & Code editor
                    if (data.content) {
                        contentEl.value = data.content;
                        editorVisual.innerHTML = formatToVisual(data.content);
                        updateCounts(data.content);
                    }
                    if (window.lucide) lucide.createIcons();
                } else {
                    alert(data.message || 'Gagal mengunggah gambar.');
                }
            })
            .catch(err => {
                if (dropzoneLoading) dropzoneLoading.classList.add('hidden');
                alert('Terjadi kesalahan saat mengunggah gambar: ' + err.message);
            });
        }

        let urlDebounceTimer = null;
        function previewUrlImage(url) {
            clearTimeout(urlDebounceTimer);
            if (!url || url.trim().length <= 5) {
                return;
            }

            urlDebounceTimer = setTimeout(() => {
                const trimmedUrl = url.trim();
                document.getElementById('imagePreview').src = trimmedUrl;
                document.getElementById('imagePreviewContainer').classList.remove('hidden');
                document.getElementById('dropZone').classList.add('hidden');
                document.getElementById('fileInfoBadge').classList.add('hidden');
                document.getElementById('remove_featured_image').value = '0';
                fileInput.value = '';

                // Synchronize image into active editor content right below H2
                syncImageIntoEditorContent(trimmedUrl);
                if (window.lucide) lucide.createIcons();
            }, 350);
        }

        function removeImage() {
            if (!confirm('Hapus thumbnail dan gambar dari konten artikel ini?')) return;

            const dropzoneLoading = document.getElementById('dropzoneLoading');
            if (dropzoneLoading) dropzoneLoading.classList.remove('hidden');

            const currentContent = (currentEditorMode === 'visual') ? parseVisualToHtml() : contentEl.value;
            const currentTitle = document.getElementById('title') ? document.getElementById('title').value : '';

            const formData = new FormData();
            formData.append('current_content', currentContent);
            formData.append('current_title', currentTitle);
            formData.append('_token', '{{ csrf_token() }}');

            fetch(`/articles/{{ $article->id }}/remove-image`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (dropzoneLoading) dropzoneLoading.classList.add('hidden');

                if (data.status === 'success') {
                    document.getElementById('imagePreview').src = '';
                    document.getElementById('imagePreviewContainer').classList.add('hidden');
                    document.getElementById('dropZone').classList.remove('hidden');
                    document.getElementById('fileInfoBadge').classList.add('hidden');
                    fileInput.value = '';
                    document.getElementById('featured_image_url').value = '';
                    document.getElementById('remove_featured_image').value = '1';

                    // Synchronize updated content (image removed) in both Visual & Code editor
                    if (data.content) {
                        contentEl.value = data.content;
                        editorVisual.innerHTML = formatToVisual(data.content);
                        updateCounts(data.content);
                    }
                    updateYoastSeoAudit();
                    if (window.lucide) lucide.createIcons();
                } else {
                    alert(data.message || 'Gagal menghapus gambar.');
                }
            })
            .catch(err => {
                if (dropzoneLoading) dropzoneLoading.classList.add('hidden');
                alert('Terjadi kesalahan saat menghapus gambar: ' + err.message);
            });
        }

        // Helper to dynamically insert/update or remove featured image in active editor content
        function syncImageIntoEditorContent(imageUrl) {
            const currentContent = (currentEditorMode === 'visual') ? parseVisualToHtml() : contentEl.value;
            const title = (document.getElementById('title') ? document.getElementById('title').value : '') || '{{ addslashes($article->title) }}';

            // Strip existing featured image wrappers
            const pattern1 = /\s*<p[^>]*class="[^"]*featured-img-wrapper[^"]*"[^>]*>[\s\S]*?<\/p>\s*/gi;
            const pattern2 = /\s*<p[^>]*>\s*<img[^>]*class="[^"]*featured-content-img[^"]*"[^>]*>\s*<\/p>\s*/gi;
            let cleanHtml = currentContent.replace(pattern1, "\n\n").replace(pattern2, "\n\n").trim();

            if (imageUrl) {
                const escapedTitle = title.replace(/"/g, '&quot;');
                const imgHtml = `<p class="featured-img-wrapper" style="text-align: center; margin: 1.5rem 0;"><img src="${imageUrl}" alt="${escapedTitle}" title="${escapedTitle}" class="aligncenter featured-content-img" style="max-width: 100%; height: auto; border-radius: 8px;" /></p>`;

                if (/(<\/h2>)/i.test(cleanHtml)) {
                    cleanHtml = cleanHtml.replace(/(<\/h2>)/i, `$1\n\n${imgHtml}`);
                } else {
                    cleanHtml = imgHtml + "\n\n" + cleanHtml;
                }
            }

            contentEl.value = cleanHtml;
            editorVisual.innerHTML = formatToVisual(cleanHtml);
            updateCounts(cleanHtml);
            updateYoastSeoAudit();
        }

        // =========================================================================
        // CATEGORY FILTER HELPER
        // =========================================================================
        function filterEditCategories(query) {
            const term = (query || '').toLowerCase().trim();
            const groups = document.querySelectorAll('.edit-cat-group');
            groups.forEach(group => {
                const parentName = group.getAttribute('data-name') || '';
                const children = group.querySelectorAll('.edit-cat-child');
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

        // =========================================================================
        // INTERACTIVE TAG MANAGER (Add / Remove)
        // =========================================================================
        let currentTags = [];
        const initialTagsRaw = @json($article->tags ?? '');

        function initTags() {
            if (typeof initialTagsRaw === 'string' && initialTagsRaw.trim()) {
                currentTags = initialTagsRaw.split(',').map(t => t.trim()).filter(Boolean);
            } else if (Array.isArray(initialTagsRaw)) {
                currentTags = initialTagsRaw.map(t => typeof t === 'string' ? t.trim() : '').filter(Boolean);
            } else {
                currentTags = [];
            }
            renderTags();
        }

        function renderTags() {
            const container = document.getElementById('tagsListContainer');
            const hiddenInput = document.getElementById('tagsHiddenInput');
            if (!container) return;

            if (currentTags.length === 0) {
                container.innerHTML = '<span class="text-xs text-gray-400 italic py-1">Belum ada tag yang ditambahkan</span>';
            } else {
                container.innerHTML = currentTags.map((tag, idx) => `
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                        <span>${escapeHtml(tag)}</span>
                        <button type="button" onclick="removeTag(${idx})" class="text-indigo-400 hover:text-rose-600 transition ml-0.5 p-0.5 rounded cursor-pointer" title="Hapus tag">
                            <i data-lucide="x" class="w-3 h-3"></i>
                        </button>
                    </span>
                `).join('');
            }

            if (hiddenInput) {
                hiddenInput.value = currentTags.join(', ');
            }
            if (window.lucide) lucide.createIcons();
        }

        function addTag(tagStr) {
            const trimmed = (tagStr || '').trim();
            if (!trimmed) return;
            if (currentTags.some(t => t.toLowerCase() === trimmed.toLowerCase())) {
                return;
            }
            currentTags.push(trimmed);
            renderTags();
        }

        function removeTag(index) {
            if (index >= 0 && index < currentTags.length) {
                currentTags.splice(index, 1);
                renderTags();
            }
        }

        function handleTagKeydown(e) {
            if (e.key === 'Enter' || e.key === ',') {
                e.preventDefault();
                addTagFromInput();
            }
        }

        function addTagFromInput() {
            const input = document.getElementById('newTagInput');
            if (!input) return;
            const raw = input.value;
            const splitTags = raw.split(',').map(t => t.trim()).filter(Boolean);
            splitTags.forEach(t => addTag(t));
            input.value = '';
            input.focus();
        }

        function escapeHtml(str) {
            const div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }

        // =========================================================================
        // YOAST SEO REALTIME AUDIT & PERCENTAGE ENGINE
        // =========================================================================
        function updateYoastSeoAudit() {
            const keyword = (document.getElementById('focus_keyword')?.value || '').trim();
            const title = (document.getElementById('title')?.value || '').trim();
            const metaDesc = (document.getElementById('meta_description')?.value || '').trim();
            const content = (currentEditorMode === 'visual' ? parseVisualToHtml() : (contentEl?.value || '')) || '';
            const imagePreview = document.getElementById('imagePreview');
            const imageContainer = document.getElementById('imagePreviewContainer');
            const hasImage = imageContainer && !imageContainer.classList.contains('hidden') && imagePreview && imagePreview.src && imagePreview.src !== '';

            let totalScore = 0;

            const cleanWords = (str) => (str || '').replace(/<[^>]*>/g, ' ').trim().split(/\s+/).filter(Boolean);
            const kwWords = cleanWords(keyword);
            const kwCount = kwWords.length;
            const lowerKw = keyword.toLowerCase();

            // 1. Focus Keyphrase Length (Target: 1-4 words) - Max 15 pts
            const checkKw = document.getElementById('check_keyphrase_set');
            if (kwCount >= 1 && kwCount <= 4) {
                totalScore += 15;
                updateCheckItem(checkKw, true, `Ideal (${kwCount} kata)`);
            } else if (kwCount > 4) {
                totalScore += 10;
                updateCheckItem(checkKw, 'warn', `${kwCount} kata (disarankan 1-4 kata)`);
            } else {
                updateCheckItem(checkKw, false, 'Belum diisi');
            }

            // 2. Keyphrase in Title & Length (Yoast <= 60 chars | AIOSEO Headline Analyzer ~55 chars & ~6 words) - Max 15 pts
            const checkTitle = document.getElementById('check_title');
            const titleLower = title.toLowerCase();
            const hasKwInTitle = lowerKw && titleLower.includes(lowerKw);
            const titleLen = title.length;
            const titleWords = cleanWords(title).length;
            const activePlugin = (document.getElementById('seo_plugin_input')?.value || 'yoast') === 'aioseo' ? 'aioseo' : 'yoast';

            if (activePlugin === 'aioseo') {
                if (hasKwInTitle && titleLen > 0 && titleLen <= 48 && titleWords <= 6) {
                    totalScore += 15;
                    updateCheckItem(checkTitle, true, `Ideal AIOSEO (${titleLen}/48 kar, ${titleWords} kata)`);
                } else if (hasKwInTitle && titleLen <= 55 && titleWords <= 7) {
                    totalScore += 12;
                    updateCheckItem(checkTitle, 'warn', `Hampir batas lebar AIOSEO (${titleLen}/48 kar, ${titleWords}/6 kata)`);
                } else if (hasKwInTitle) {
                    totalScore += 8;
                    updateCheckItem(checkTitle, 'warn', `Terlalu panjang untuk AIOSEO (${titleLen}/48 kar, ${titleWords} kata)`);
                } else if (titleLen > 0 && titleLen <= 48) {
                    totalScore += 5;
                    updateCheckItem(checkTitle, 'warn', 'Belum memuat focus keyphrase');
                } else {
                    updateCheckItem(checkTitle, false, 'Judul terlalu panjang & belum memuat keyphrase');
                }
            } else {
                if (hasKwInTitle && titleLen <= 60 && titleLen > 0) {
                    totalScore += 15;
                    updateCheckItem(checkTitle, true, `Sempurna (${titleLen}/60 karakter)`);
                } else if (hasKwInTitle && titleLen > 60) {
                    totalScore += 10;
                    updateCheckItem(checkTitle, 'warn', `Memuat keyphrase tapi melebihi 60 (${titleLen}/60)`);
                } else if (titleLen > 0 && titleLen <= 60) {
                    totalScore += 5;
                    updateCheckItem(checkTitle, 'warn', 'Belum memuat focus keyphrase');
                } else {
                    updateCheckItem(checkTitle, false, 'Judul belum memenuhi syarat');
                }
            }

            // 3. Keyphrase in First Paragraph (Intro) - Max 20 pts
            const checkIntro = document.getElementById('check_intro');
            let firstP = '';
            const pMatch = content.match(/<p[^>]*>([\s\S]*?)<\/p>/i);
            if (pMatch) {
                firstP = pMatch[1].replace(/<[^>]*>/g, '').trim().toLowerCase();
            }
            const hasKwInIntro = lowerKw && firstP.includes(lowerKw);
            if (hasKwInIntro) {
                totalScore += 20;
                updateCheckItem(checkIntro, true, 'Muncul di awal paragraf pembuka');
            } else {
                updateCheckItem(checkIntro, false, 'Belum muncul di paragraf pertama');
            }

            // 4. Keyphrase in Meta Description & Length (Max 139-160) - Max 15 pts
            const checkMeta = document.getElementById('check_meta');
            const metaLower = metaDesc.toLowerCase();
            const hasKwInMeta = lowerKw && metaLower.includes(lowerKw);
            const metaLen = metaDesc.length;
            if (hasKwInMeta && metaLen >= 100 && metaLen <= 160) {
                totalScore += 15;
                updateCheckItem(checkMeta, true, `Ideal (${metaLen}/160 karakter)`);
            } else if (hasKwInMeta && (metaLen > 0 && metaLen < 100)) {
                totalScore += 12;
                updateCheckItem(checkMeta, 'warn', `Memuat keyphrase tapi agak pendek (${metaLen}/160)`);
            } else if (hasKwInMeta && metaLen > 160) {
                totalScore += 8;
                updateCheckItem(checkMeta, 'warn', `Terlalu panjang (${metaLen}/160 karakter)`);
            } else {
                updateCheckItem(checkMeta, false, 'Belum memuat keyphrase');
            }

            // 5. Word Count (>= 600 words) - Max 15 pts
            const checkLength = document.getElementById('check_length');
            const wordCount = cleanWords(content).length;
            if (wordCount >= 600) {
                totalScore += 15;
                updateCheckItem(checkLength, true, `Komprehensif (${wordCount} kata)`);
            } else if (wordCount >= 300) {
                totalScore += 10;
                updateCheckItem(checkLength, 'warn', `Cukup (${wordCount}/600 kata)`);
            } else {
                totalScore += 5;
                updateCheckItem(checkLength, false, `Kurang (${wordCount}/600 kata)`);
            }

            // 6. Keyphrase in Subheading (H2/H3/H4) - Max 10 pts
            const checkSub = document.getElementById('check_subheading');
            const subMatches = content.match(/<h[2-4][^>]*>([\s\S]*?)<\/h[2-4]>/gi) || [];
            let hasKwInSub = false;
            for (let sub of subMatches) {
                const subText = sub.replace(/<[^>]*>/g, '').toLowerCase();
                if (lowerKw && subText.includes(lowerKw)) {
                    hasKwInSub = true;
                    break;
                }
            }
            if (hasKwInSub) {
                totalScore += 10;
                updateCheckItem(checkSub, true, 'Ditemukan di sub-judul');
            } else {
                updateCheckItem(checkSub, false, 'Gunakan keyphrase di minimal 1 sub-judul');
            }

            // 7. Featured Image / Thumbnail - Max 10 pts
            const checkImage = document.getElementById('check_image');
            if (hasImage) {
                totalScore += 10;
                updateCheckItem(checkImage, true, 'Thumbnail sudah terpasang');
            } else {
                updateCheckItem(checkImage, false, 'Belum ada featured image');
            }

            // Update Percentage UI
            totalScore = Math.min(100, Math.max(0, totalScore));
            const percentText = document.getElementById('seoPercentageText');
            const progressBar = document.getElementById('seoProgressBar');
            const badge = document.getElementById('seoBadge');
            const dot = document.getElementById('seoStatusDot');

            if (percentText) percentText.textContent = totalScore + '%';
            if (progressBar) progressBar.style.width = totalScore + '%';

            if (totalScore >= 90) {
                if (percentText) percentText.className = 'font-extrabold text-emerald-600 text-sm';
                if (progressBar) progressBar.className = 'bg-emerald-500 h-2.5 rounded-full transition-all duration-300';
                if (badge) {
                    badge.className = 'text-xs font-bold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200';
                    badge.textContent = totalScore === 100 ? '100% Siap Terbit' : totalScore + '% Sangat Baik';
                }
                if (dot) dot.className = 'w-2.5 h-2.5 rounded-full bg-emerald-500 mr-2 animate-pulse';
            } else if (totalScore >= 60) {
                if (percentText) percentText.className = 'font-extrabold text-amber-600 text-sm';
                if (progressBar) progressBar.className = 'bg-amber-500 h-2.5 rounded-full transition-all duration-300';
                if (badge) {
                    badge.className = 'text-xs font-bold px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200';
                    badge.textContent = totalScore + '% Cukup Baik';
                }
                if (dot) dot.className = 'w-2.5 h-2.5 rounded-full bg-amber-500 mr-2';
            } else {
                if (percentText) percentText.className = 'font-extrabold text-rose-600 text-sm';
                if (progressBar) progressBar.className = 'bg-rose-500 h-2.5 rounded-full transition-all duration-300';
                if (badge) {
                    badge.className = 'text-xs font-bold px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200';
                    badge.textContent = totalScore + '% Perlu Optimasi';
                }
                if (dot) dot.className = 'w-2.5 h-2.5 rounded-full bg-rose-500 mr-2';
            }
        }

        function updateCheckItem(element, status, message) {
            if (!element) return;
            const icon = element.querySelector('.check-icon');
            const msg = element.querySelector('.check-msg');

            if (msg && message) msg.textContent = message;

            if (icon) {
                if (status === true) {
                    icon.className = 'w-4 h-4 text-emerald-500 shrink-0 mt-0.5 check-icon';
                    icon.setAttribute('data-lucide', 'check-circle-2');
                } else if (status === 'warn') {
                    icon.className = 'w-4 h-4 text-amber-500 shrink-0 mt-0.5 check-icon';
                    icon.setAttribute('data-lucide', 'alert-circle');
                } else {
                    icon.className = 'w-4 h-4 text-rose-400 shrink-0 mt-0.5 check-icon';
                    icon.setAttribute('data-lucide', 'x-circle');
                }
            }
            if (window.lucide) lucide.createIcons();
        }

        function switchAuditPlugin(plugin) {
            const input = document.getElementById('seo_plugin_input');
            const titleEl = document.getElementById('seoAuditTitle');
            const btnYoast = document.getElementById('auditBtnYoast');
            const btnAioseo = document.getElementById('auditBtnAioseo');
            if (input) input.value = plugin;
            if (titleEl) titleEl.textContent = plugin === 'aioseo' ? 'AIOSEO TruSEO Audit' : 'Yoast SEO Audit';
            if (btnYoast) {
                btnYoast.className = 'px-2 py-0.5 rounded-md transition cursor-pointer ' + (plugin === 'yoast' ? 'bg-white text-indigo-700 shadow-2xs' : 'text-slate-500');
            }
            if (btnAioseo) {
                btnAioseo.className = 'px-2 py-0.5 rounded-md transition cursor-pointer ' + (plugin === 'aioseo' ? 'bg-white text-emerald-700 shadow-2xs' : 'text-slate-500');
            }
            calculateSeoScore();
        }
    </script>
</x-app-layout>
