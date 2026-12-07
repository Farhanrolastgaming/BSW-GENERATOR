<header class="sticky top-0 z-30 bg-white/80 backdrop-blur-xl border-b border-gray-200/60">
    <div class="flex items-center justify-between px-4 sm:px-6 py-3">
        <!-- Left: Mobile Nav Button + Page Title -->
        <div class="flex items-center gap-3">
            <!-- Mobile Navigation Toggle Button (< lg) -->
            <button type="button" 
                    onclick="toggleMobileSidebar()" 
                    class="lg:hidden w-10 h-10 flex items-center justify-center rounded-xl text-slate-600 hover:text-slate-900 bg-slate-100/80 hover:bg-slate-200/80 border border-slate-200/60 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20" 
                    title="Buka / Tutup Navigasi">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>

            <h1 class="text-base sm:text-lg font-bold text-slate-800 tracking-tight">
                @if(request()->routeIs('dashboard')) Dashboard
                @elseif(request()->routeIs('seo.traffic')) Performa Trafik SEO
                @elseif(request()->routeIs('seo.keywords')) Pelacak Keyword Google
                @elseif(request()->routeIs('seo.reports*')) Laporan Bulanan SEO
                @elseif(request()->routeIs('seo.*')) Portal SEO Klien
                @elseif(request()->routeIs('wordpress-sites.analytics.*')) Analisis Artikel WP
                @elseif(request()->routeIs('wordpress-sites.*')) WP Manager
                @elseif(request()->routeIs('articles.*') || request()->routeIs('mass-publish.*')) AI Content
                @elseif(request()->routeIs('admin.users.*')) Manajemen User
                @elseif(request()->routeIs('admin.dashboard')) Dashboard Admin
                @elseif(request()->routeIs('admin.*')) Admin
                @elseif(request()->routeIs('profile.*')) Profil Pengguna
                @else Portal SEO
                @endif
            </h1>
        </div>

        <!-- Right: User Actions -->
        <div class="flex items-center gap-2">
            <!-- User dropdown -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-xl hover:bg-gray-100 transition-all duration-200 focus:outline-none">
                    <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center text-white text-xs font-bold shadow-sm">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="hidden sm:block text-left">
                        <p class="text-sm font-semibold text-gray-800 leading-tight">{{ Auth::user()->name }}</p>
                    </div>
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-gray-400 hidden sm:block transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                </button>

                <!-- Dropdown menu -->
                <div x-show="open" @click.away="open = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                     class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl shadow-gray-200/50 border border-gray-100 py-2 z-50">
                    
                    <div class="px-4 py-2.5 border-b border-gray-100">
                        <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ Auth::user()->email }}</p>
                    </div>

                    <div class="py-1">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                            <i data-lucide="user-circle" class="w-4 h-4 text-gray-400"></i>
                            Profil Saya
                        </a>
                    </div>

                    <div class="border-t border-gray-100 pt-1">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center gap-2.5 w-full px-4 py-2.5 text-sm text-rose-600 hover:bg-rose-50 transition-colors">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
