<aside id="appSidebar" class="sidebar expanded" style="background-color: #0f172a; border-right: 1px solid #1e293b; display: flex; flex-direction: column; height: 100vh; overflow-y: auto;">
    <!-- Brand Header -->
    <div class="brand-header" style="display: flex; align-items: center; justify-content: space-between; padding: 18px 16px; border-bottom: 1px solid #1e293b;">
        <div class="brand-wrapper" style="display: flex; align-items: center; gap: 12px; min-width: 0;">
            <!-- Brand Logo / Open Trigger Button -->
            <button type="button" 
                    id="brandLogoBtn"
                    onclick="handleBrandClick(event)" 
                    class="brand-logo-btn"
                    style="width: 44px; height: 44px; background: transparent; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: none; cursor: pointer; transition: all 0.2s ease; padding: 0;" 
                    title="Buka / Tutup Navigasi">
                <img src="{{ asset('image/Logo Bsw.png') }}?v={{ filemtime(public_path('image/Logo Bsw.png')) }}" alt="BSW Logo" class="brand-icon-zap" style="width: 100%; height: 100%; object-fit: contain;">
                <i data-lucide="panel-left-open" class="open-nav-icon" style="width: 20px; height: 20px; color: #ffffff;"></i>
            </button>
            <a href="{{ auth()->user() && auth()->user()->hasRole('admin') ? route('admin.dashboard') : route('dashboard') }}" class="brand-text" style="font-size: 15.5px; font-weight: 800; color: #ffffff; letter-spacing: -0.01em; text-decoration: none; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                BSW GENERATOR
            </a>
        </div>

        <!-- Close Sidebar Toggle Button -->
        <button id="sidebarToggle" onclick="toggleSidebar()" class="sidebar-toggle-btn" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 8px; color: #94a3b8; background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(51, 65, 85, 0.6); cursor: pointer; transition: all 0.2s; flex-shrink: 0;" title="Tutup Navigasi">
            <i data-lucide="panel-left-close" style="width: 16px; height: 16px;"></i>
        </button>
    </div>

    <!-- Navigation Area -->
    <div style="display: flex; flex-direction: column; justify-content: space-between; flex: 1; padding: 18px 14px;">
        <div style="display: flex; flex-direction: column;">
            {{-- ========================================== --}}
            {{-- ROLE: USER BIASA (PENULIS / KONTEN KREATOR) --}}
            {{-- ========================================== --}}
            @unlessrole('admin')
                @php
                    $userSitesCount = Auth::user() ? Auth::user()->wordpressSites()->count() : 0;
                    $maxSites = 10;
                    $percentSites = min(100, round(($userSitesCount / $maxSites) * 100));
                @endphp

                <!-- Quick Action CTA: Buat Artikel Baru -->
                <a href="{{ route('articles.create') }}" 
                   data-tooltip="Buat Artikel AI"
                   class="quick-action-cta">
                    <div class="cta-icon-wrapper" style="width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i data-lucide="sparkles" style="width: 18px; height: 18px;"></i>
                    </div>
                    <span class="nav-text" style="font-weight: 700; font-size: 13px; margin-left: 10px !important;">Buat Artikel AI</span>
                    <i data-lucide="arrow-right" class="nav-text" style="width: 14px; height: 14px; margin-left: auto !important; opacity: 0.7;"></i>
                </a>

                <nav style="display: flex; flex-direction: column; gap: 4px;">
                    <p class="section-divider-text" style="padding: 6px 12px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.16em; color: #64748b; margin: 4px 0 2px 0;">
                        Menu Utama
                    </p>
                    
                    <!-- 1. Dashboard -->
                    <a href="{{ route('dashboard') }}" 
                       data-tooltip="Dashboard"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <div class="nav-icon-wrapper" style="{{ request()->routeIs('dashboard') ? 'background: rgba(99, 102, 241, 0.2); color: #818cf8;' : 'background: rgba(30, 41, 59, 0.8); color: #94a3b8;' }}">
                            <i data-lucide="layout-dashboard" style="width: 18px; height: 18px;"></i>
                        </div>
                        <span class="nav-text">Dashboard</span>
                    </a>

                    <!-- 2. Studio Konten AI (Model B: Hierarchical Sub-Menu) -->
                    <div class="nav-tree-group">
                        <a href="{{ route('articles.index') }}" 
                           data-tooltip="Studio Konten AI"
                           class="nav-link {{ request()->routeIs('articles.*') || request()->routeIs('mass-publish.*') ? 'active' : '' }}">
                            <div class="nav-icon-wrapper" style="{{ request()->routeIs('articles.*') || request()->routeIs('mass-publish.*') ? 'background: rgba(168, 85, 247, 0.2); color: #c084fc;' : 'background: rgba(30, 41, 59, 0.8); color: #94a3b8;' }}">
                                <i data-lucide="pen-tool" style="width: 18px; height: 18px;"></i>
                            </div>
                            <span class="nav-text" style="font-weight: 600;">Studio Konten AI</span>
                        </a>
                        <div class="nav-sub-tree">
                            <a href="{{ route('articles.create') }}" class="nav-sub-link {{ request()->routeIs('articles.create') ? 'active' : '' }}">
                                <span class="nav-sub-dot"></span>
                                <span class="nav-text">Buat Artikel Baru</span>
                            </a>
                            <a href="{{ route('articles.index') }}" class="nav-sub-link {{ request()->routeIs('articles.index') || request()->routeIs('articles.edit') || request()->routeIs('mass-publish.*') ? 'active' : '' }}">
                                <span class="nav-sub-dot"></span>
                                <span class="nav-text">Riwayat & Publikasi</span>
                            </a>
                        </div>
                    </div>

                    <!-- 3. Website WordPress -->
                    <div class="nav-tree-group">
                        <a href="{{ route('wordpress-sites.index') }}" 
                           data-tooltip="Website WordPress"
                           class="nav-link {{ request()->routeIs('wordpress-sites.index') || request()->routeIs('wordpress-sites.create') || request()->routeIs('wordpress-sites.edit') ? 'active' : '' }}">
                            <div class="nav-icon-wrapper" style="{{ request()->routeIs('wordpress-sites.index') || request()->routeIs('wordpress-sites.create') || request()->routeIs('wordpress-sites.edit') ? 'background: rgba(6, 182, 212, 0.2); color: #22d3ee;' : 'background: rgba(30, 41, 59, 0.8); color: #94a3b8;' }}">
                                <i data-lucide="globe" style="width: 18px; height: 18px;"></i>
                            </div>
                            <span class="nav-text" style="font-weight: 600; font-size: 13px;">Website WP</span>
                        </a>
                        <div class="nav-sub-tree">
                            <a href="{{ route('wordpress-sites.index') }}" class="nav-sub-link {{ request()->routeIs('wordpress-sites.index') || request()->routeIs('wordpress-sites.create') || request()->routeIs('wordpress-sites.edit') ? 'active' : '' }}">
                                <span class="nav-sub-dot"></span>
                                <span class="nav-text">Daftar Website</span>
                            </a>
                        </div>
                    </div>

                    <!-- 4. Portal SEO Klien (Model B: Hierarchical Sub-Menu) -->
                    <div class="nav-tree-group">
                        <a href="{{ route('seo.traffic') }}" 
                           data-tooltip="Portal SEO Klien"
                           class="nav-link {{ request()->routeIs('seo.*') || request()->routeIs('wordpress-sites.analytics.*') || request()->routeIs('blogger.analytics') ? 'active' : '' }}">
                            <div class="nav-icon-wrapper" style="{{ request()->routeIs('seo.*') || request()->routeIs('wordpress-sites.analytics.*') || request()->routeIs('blogger.analytics') ? 'background: rgba(16, 185, 129, 0.2); color: #34d399;' : 'background: rgba(30, 41, 59, 0.8); color: #94a3b8;' }}">
                                <i data-lucide="trending-up" style="width: 18px; height: 18px;"></i>
                            </div>
                            <span class="nav-text" style="font-weight: 600; font-size: 13px;">Analisis & Insight</span>
                        </a>
                        <div class="nav-sub-tree">
                            <a href="{{ route('wordpress-sites.analytics.index') }}" class="nav-sub-link {{ request()->routeIs('wordpress-sites.analytics.*') || request()->routeIs('blogger.analytics') ? 'active' : '' }}">
                                <span class="nav-sub-dot"></span>
                                <span class="nav-text">Analisis Artikel</span>
                            </a>
                            <a href="{{ route('seo.traffic') }}" class="nav-sub-link {{ request()->routeIs('seo.traffic') ? 'active' : '' }}">
                                <span class="nav-sub-dot"></span>
                                <span class="nav-text">Performa Trafik</span>
                            </a>
                            <a href="{{ route('seo.keywords') }}" class="nav-sub-link {{ request()->routeIs('seo.keywords') ? 'active' : '' }}">
                                <span class="nav-sub-dot"></span>
                                <span class="nav-text">Top Trending Berita</span>
                            </a>
                            <a href="{{ route('seo.reports') }}" class="nav-sub-link {{ request()->routeIs('seo.reports*') ? 'active' : '' }}">
                                <span class="nav-sub-dot"></span>
                                <span class="nav-text">Laporan Analisis</span>
                            </a>
                        </div>
                    </div>
                </nav>
            @endunlessrole

            {{-- ========================================== --}}
            {{-- ROLE: ADMIN (PANEL KONTROL PLATFORM)       --}}
            {{-- ========================================== --}}
            @role('admin')
                @php
                    $totalSites = \Illuminate\Support\Facades\Cache::remember('sidebar_admin_total_sites', 60, fn () => \App\Models\WordpressSite::count());
                @endphp

                <!-- Quick Action CTA for Admin: Pindai Radar WP -->
                <a href="{{ route('admin.radar.index') }}" 
                   data-tooltip="Pindai Radar WP"
                   class="quick-action-cta"
                   style="background: linear-gradient(135deg, #0ea5e9, #6366f1); box-shadow: 0 4px 14px rgba(14, 165, 233, 0.35);">
                    <div class="cta-icon-wrapper" style="width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i data-lucide="radio" style="width: 18px; height: 18px;"></i>
                    </div>
                    <span class="nav-text" style="font-weight: 700; font-size: 13px; margin-left: 10px !important;">Pindai Radar WP</span>
                    <span class="nav-text" style="margin-left: auto !important; font-size: 9px; font-weight: 800; padding: 1.5px 6px; border-radius: 6px; background: rgba(255, 255, 255, 0.25); color: #ffffff; text-transform: uppercase;">
                        Live
                    </span>
                </a>

                <nav style="display: flex; flex-direction: column; gap: 6px;">
                    <p class="section-divider-text" style="padding: 6px 12px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.16em; color: #64748b; margin: 4px 0 2px 0;">
                        Panel Admin
                    </p>

                    <!-- Dashboard Admin -->
                    <a href="{{ route('admin.dashboard') }}" 
                       data-tooltip="Dashboard Admin"
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <div class="nav-icon-wrapper" style="{{ request()->routeIs('admin.dashboard') ? 'background: rgba(244, 63, 94, 0.2); color: #fb7185;' : 'background: rgba(30, 41, 59, 0.8); color: #94a3b8;' }}">
                            <i data-lucide="shield" style="width: 18px; height: 18px;"></i>
                        </div>
                        <span class="nav-text">Dashboard Admin</span>
                    </a>

                    <!-- Daftar Website (WP, Blogger & Security Guard) -->
                    <a href="{{ route('admin.radar.index') }}" 
                       data-tooltip="Daftar Website"
                       class="nav-link {{ request()->routeIs('admin.radar.*') || request()->routeIs('admin.security-guard.*') ? 'active' : '' }}">
                        <div class="nav-icon-wrapper" style="{{ request()->routeIs('admin.radar.*') || request()->routeIs('admin.security-guard.*') ? 'background: rgba(99, 102, 241, 0.2); color: #818cf8;' : 'background: rgba(30, 41, 59, 0.8); color: #94a3b8;' }}">
                            <i data-lucide="globe" style="width: 18px; height: 18px;"></i>
                        </div>
                        <span class="nav-text">Daftar Website</span>
                    </a>

                    <!-- Log Sistem -->
                    <a href="{{ route('admin.logs.index') }}" 
                       data-tooltip="Log Sistem"
                       class="nav-link {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
                        <div class="nav-icon-wrapper" style="{{ request()->routeIs('admin.logs.*') ? 'background: rgba(168, 85, 247, 0.2); color: #c084fc;' : 'background: rgba(30, 41, 59, 0.8); color: #94a3b8;' }}">
                            <i data-lucide="activity" style="width: 18px; height: 18px;"></i>
                        </div>
                        <span class="nav-text">Log Sistem</span>
                    </a>

                    <!-- Tracking Konten & CSV -->
                    <a href="{{ route('admin.content-tracking.index') }}" 
                       data-tooltip="Tracking Konten & CSV"
                       class="nav-link {{ request()->routeIs('admin.content-tracking.*') ? 'active' : '' }}">
                        <div class="nav-icon-wrapper" style="{{ request()->routeIs('admin.content-tracking.*') ? 'background: rgba(16, 185, 129, 0.2); color: #34d399;' : 'background: rgba(30, 41, 59, 0.8); color: #94a3b8;' }}">
                            <i data-lucide="file-spreadsheet" style="width: 18px; height: 18px;"></i>
                        </div>
                        <span class="nav-text">Tracking Konten & CSV</span>
                    </a>

                    <!-- Manajemen User -->
                    <a href="{{ route('admin.users.index') }}" 
                       data-tooltip="Manajemen User"
                       class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <div class="nav-icon-wrapper" style="{{ request()->routeIs('admin.users.*') ? 'background: rgba(99, 102, 241, 0.2); color: #818cf8;' : 'background: rgba(30, 41, 59, 0.8); color: #94a3b8;' }}">
                            <i data-lucide="users" style="width: 18px; height: 18px;"></i>
                        </div>
                        <span class="nav-text">Manajemen User</span>
                    </a>

                    <!-- Kode Aktivasi Tim Internal -->
                    <a href="{{ route('admin.activation-codes.index') }}" 
                       data-tooltip="Kode Aktivasi Tim"
                       class="nav-link {{ request()->routeIs('admin.activation-codes.*') ? 'active' : '' }}">
                        <div class="nav-icon-wrapper" style="{{ request()->routeIs('admin.activation-codes.*') ? 'background: rgba(245, 158, 11, 0.2); color: #fbbf24;' : 'background: rgba(30, 41, 59, 0.8); color: #94a3b8;' }}">
                            <i data-lucide="key" style="width: 18px; height: 18px;"></i>
                        </div>
                        <span class="nav-text">Kode Aktivasi Tim</span>
                    </a>
                </nav>
            @endrole
        </div>

        <!-- Bottom Widgets & Profile Section -->
        <div style="display: flex; flex-direction: column;">
            {{-- Widget Kuota Website untuk User Biasa --}}
            @unlessrole('admin')
                <div class="sidebar-hide-on-collapsed" style="background: rgba(30, 41, 59, 0.55); border: 1px solid rgba(51, 65, 85, 0.6); border-radius: 14px; padding: 12px 14px; margin-bottom: 12px; margin-top: 14px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 7px;">
                        <span style="font-size: 10px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.08em; display: flex; align-items: center; gap: 5px;">
                            <i data-lucide="hard-drive" style="width: 13px; height: 13px; color: #38bdf8;"></i>
                            Kuota Website WP
                        </span>
                        <span style="font-size: 11px; font-weight: 800; color: #38bdf8;">{{ $userSitesCount }} / {{ $maxSites }}</span>
                    </div>
                    <div style="width: 100%; height: 6px; background: rgba(15, 23, 42, 0.8); border-radius: 9999px; overflow: hidden; margin-bottom: 9px;">
                        <div style="width: {{ $percentSites }}%; height: 100%; background: linear-gradient(90deg, #06b6d4, #6366f1); border-radius: 9999px; transition: width 0.3s ease;"></div>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between; font-size: 10px; color: #64748b; border-top: 1px solid rgba(51, 65, 85, 0.4); padding-top: 7px;">
                        <span style="display: flex; align-items: center; gap: 4px;">
                            <span style="width: 5px; height: 5px; border-radius: 9999px; background: #10b981;"></span>
                            <span>AI Engine</span>
                        </span>
                        <span style="font-weight: 600; color: #94a3b8;">Gemini Pro Ready</span>
                    </div>
                </div>
            @endunlessrole

            {{-- Widget Status Sistem Platform untuk Admin --}}
            @role('admin')
                <div class="sidebar-hide-on-collapsed" style="background: rgba(30, 41, 59, 0.55); border: 1px solid rgba(51, 65, 85, 0.6); border-radius: 14px; padding: 12px 14px; margin-bottom: 12px; margin-top: 14px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 7px;">
                        <span style="font-size: 10px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.08em; display: flex; align-items: center; gap: 5px;">
                            <i data-lucide="shield-check" style="width: 13px; height: 13px; color: #10b981;"></i>
                            Platform Health
                        </span>
                        <span style="display: flex; align-items: center; gap: 4px; font-size: 10px; font-weight: 700; color: #10b981;">
                            <span style="width: 6px; height: 6px; border-radius: 9999px; background: #10b981; box-shadow: 0 0 6px #10b981;"></span>
                            Normal
                        </span>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 4px; font-size: 10px; color: #64748b; border-top: 1px solid rgba(51, 65, 85, 0.4); padding-top: 7px;">
                        <div style="display: flex; justify-content: space-between;">
                            <span>Koneksi WP Aktif</span>
                            <span style="font-weight: 700; color: #e2e8f0;">{{ $totalSites }} Website</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span>Versi Platform</span>
                            <span style="font-family: monospace; color: #94a3b8;">v2.4 Enterprise</span>
                        </div>
                    </div>
                </div>
            @endrole

            <!-- User Profile & Logout Section -->
            <div class="user-section" style="padding-top: 14px; border-top: 1px solid #1e293b; display: flex; flex-direction: column; gap: 8px;">
                <!-- Profile Card -->
                <a href="{{ route('profile.edit') }}" 
                   data-tooltip="{{ Auth::user()->name }}"
                   class="user-profile-card"
                   style="display: flex; align-items: center; padding: 10px 12px; border-radius: 12px; background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(51, 65, 85, 0.5); text-decoration: none; transition: all 0.2s;">
                    <div class="nav-icon-wrapper" style="width: 38px; height: 38px; border-radius: 10px; background: linear-gradient(135deg, #6366f1, #8b5cf6); display: flex; align-items: center; justify-content: center; color: #ffffff; font-weight: 700; font-size: 14px; flex-shrink: 0; box-shadow: 0 2px 8px rgba(99, 102, 241, 0.25);">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="nav-text" style="display: flex; flex-direction: column; min-width: 0; margin-left: 14px;">
                        <span style="font-size: 13px; font-weight: 600; color: #f1f5f9; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; line-height: 1.3;">
                            {{ Auth::user()->name }}
                        </span>
                        <span style="font-size: 11px; color: #94a3b8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; line-height: 1.3;">
                            {{ Auth::user()->email }}
                        </span>
                    </div>
                </a>

                <!-- Logout Button -->
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" 
                            data-tooltip="Logout"
                            class="nav-link logout-btn"
                            style="width: 100%; display: flex; align-items: center; padding: 10px 14px; border-radius: 12px; background: transparent; border: none; cursor: pointer; text-decoration: none; transition: all 0.2s;">
                        <div class="nav-icon-wrapper" style="width: 36px; height: 36px; border-radius: 9px; background: rgba(244, 63, 94, 0.1); color: #fb7185; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i data-lucide="log-out" style="width: 17px; height: 17px;"></i>
                        </div>
                        <span class="nav-text" style="margin-left: 14px; font-size: 13px; font-weight: 600; color: #fb7185;">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>
