<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white shadow-sm"
                     style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
                    <i data-lucide="user-cog" class="w-5 h-5 text-white"></i>
                </div>
                <div>
                    <h2 class="font-bold text-xl text-slate-900 leading-tight">
                        Pengaturan Profil & Akun
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Kelola data identitas, preferensi keamanan, dan tinjau status keanggotaan Anda.
                    </p>
                </div>
            </div>
        </div>
    </x-slot>

    <!-- Main Content: Robust Flexbox Two-Column Layout -->
    <div class="flex flex-col lg:flex-row gap-6 items-start w-full">
        
        <!-- ======================================================== -->
        <!-- KOLOM KIRI: RINGKASAN PROFIL & STATUS (340px - 384px)    -->
        <!-- ======================================================== -->
        <div class="w-full lg:w-80 xl:w-96 shrink-0 space-y-6">
            
            <!-- User Overview Card -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <!-- Top Decorative Banner -->
                <div class="h-24 w-full relative" style="background: linear-gradient(135deg, #4338ca 0%, #6366f1 50%, #9333ea 100%);">
                    <div class="absolute inset-0" style="background-image: radial-gradient(circle at 80% 20%, rgba(255,255,255,0.2) 0%, transparent 60%);"></div>
                </div>

                <!-- User Details -->
                <div class="px-6 pb-6 pt-0 text-center relative">
                    <!-- Big Initial Avatar -->
                    <div class="mx-auto rounded-2xl text-white text-2xl font-black flex items-center justify-center shadow-lg ring-4 ring-white"
                         style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); width: 72px; height: 72px; margin-top: -36px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <!-- Name & Email -->
                    <h3 class="text-lg font-bold text-slate-900 mt-3 leading-snug">
                        {{ $user->name }}
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5 flex items-center justify-center gap-1.5 break-all">
                        <i data-lucide="mail" class="w-3.5 h-3.5 text-slate-400 shrink-0"></i>
                        <span>{{ $user->email }}</span>
                    </p>

                    <!-- Role Badge -->
                    <div class="mt-3 flex items-center justify-center">
                        @if($user->hasRole('admin'))
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/80 shadow-2xs">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-indigo-600"></i>
                                Administrator
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200/80 shadow-2xs">
                                <i data-lucide="feather" class="w-3.5 h-3.5 text-slate-600"></i>
                                Penulis Konten
                            </span>
                        @endif
                    </div>

                    <!-- Divider -->
                    <div class="my-4 border-t border-slate-100"></div>

                    <!-- Metadata Rows -->
                    <div class="space-y-2.5 text-left">
                        <div class="flex items-center justify-between text-xs p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-slate-500 flex items-center gap-1.5 font-medium">
                                <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i>
                                Bergabung Sejak
                            </span>
                            <span class="font-bold text-slate-800">
                                {{ $user->created_at ? $user->created_at->translatedFormat('d F Y') : '-' }}
                            </span>
                        </div>

                        @if($user->activationCode)
                            <div class="p-2.5 rounded-xl bg-indigo-50/50 border border-indigo-100/70 space-y-1.5">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-slate-600 flex items-center gap-1.5 font-medium">
                                        <i data-lucide="key" class="w-3.5 h-3.5 text-indigo-500"></i>
                                        Kode Lisensi
                                    </span>
                                    <span class="font-mono font-bold text-indigo-700 bg-white px-2 py-0.5 rounded border border-indigo-200/70 text-[11px] shadow-2xs">
                                        {{ $user->activationCode->code }}
                                    </span>
                                </div>
                                @if($user->activationCode->expires_at)
                                    <div class="flex items-center justify-between text-[11px] pt-1 border-t border-indigo-100/60">
                                        <span class="text-slate-500">Berlaku s/d</span>
                                        <span class="font-semibold {{ $user->activationCode->isExpired() ? 'text-rose-600' : 'text-slate-700' }}">
                                            {{ $user->activationCode->expires_at->translatedFormat('d M Y') }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Asset & Activity Quick Summary Card -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                <div class="flex items-center justify-between mb-3.5">
                    <h4 class="text-xs font-bold text-slate-600 uppercase tracking-wider flex items-center gap-1.5">
                        <i data-lucide="activity" class="w-3.5 h-3.5 text-indigo-600"></i>
                        Aset & Aktivitas
                    </h4>
                    <span class="text-[10px] font-bold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">Akun</span>
                </div>

                <div class="space-y-2.5">
                    <!-- WordPress -->
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100 hover:border-indigo-100 transition">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0">
                                <i data-lucide="globe" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">Website WordPress</p>
                                <p class="text-[11px] text-slate-400">Tersambung aktif</p>
                            </div>
                        </div>
                        <span class="text-xs font-black text-slate-900 bg-white px-2.5 py-1 rounded-lg border border-slate-200 shadow-2xs">
                            {{ $wpSitesCount ?? 0 }}
                        </span>
                    </div>

                    <!-- Blogger -->
                    <div class="flex items-center justify-between p-3 rounded-xl bg-orange-50/40 border border-orange-100/60 hover:border-orange-200 transition">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-orange-100 text-orange-700 flex items-center justify-center shrink-0">
                                <i data-lucide="layout-grid" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">Blog Blogger</p>
                                <p class="text-[11px] text-slate-400">Blogspot aktif</p>
                            </div>
                        </div>
                        <span class="text-xs font-black text-orange-700 bg-white px-2.5 py-1 rounded-lg border border-orange-200/60 shadow-2xs">
                            {{ $bloggerSitesCount ?? 0 }}
                        </span>
                    </div>

                    <!-- Generated Articles -->
                    <div class="flex items-center justify-between p-3 rounded-xl bg-purple-50/40 border border-purple-100/60 hover:border-purple-200 transition">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center shrink-0">
                                <i data-lucide="sparkles" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">Artikel Dihasilkan</p>
                                <p class="text-[11px] text-slate-400">Total riwayat AI</p>
                            </div>
                        </div>
                        <span class="text-xs font-black text-purple-700 bg-white px-2.5 py-1 rounded-lg border border-purple-200/60 shadow-2xs">
                            {{ $articlesCount ?? 0 }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- KOLOM KANAN: FORMULIR PENGATURAN (LEBIH LEBAR & LEGA)    -->
        <!-- ======================================================== -->
        <div class="w-full lg:flex-1 min-w-0 space-y-6">
            <!-- Kartu 1: Informasi Identitas -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-xs">
                @include('profile.partials.update-profile-information-form')
            </div>

            <!-- Kartu 2: Keamanan & Kata Sandi -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-xs">
                @include('profile.partials.update-password-form')
            </div>
        </div>

    </div>
</x-app-layout>
