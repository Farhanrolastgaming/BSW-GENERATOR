<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title . ' - ' : '' }}BSW GENERATOR | Platform Otomatisasi Artikel Wordpress</title>

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('image/Logo Bsw.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            * { font-family: 'Inter', sans-serif; }

            /* ===== Sidebar & Main Content Transitions ===== */
            .sidebar {
                transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                will-change: width;
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                z-index: 40;
                overflow-x: hidden;
            }
            .sidebar.collapsed { width: 76px; }
            .sidebar.expanded { width: 280px; }

            .main-content {
                transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                will-change: margin-left;
            }

            /* Nav Item Text Animation */
            .sidebar .nav-text {
                transition: opacity 0.2s ease, transform 0.2s ease, margin 0.2s ease;
                white-space: nowrap;
                overflow: hidden;
                display: inline-block;
            }
            .sidebar.collapsed .nav-text {
                opacity: 0 !important;
                transform: translateX(-10px);
                width: 0 !important;
                margin: 0 !important;
                pointer-events: none;
                display: none !important;
            }
            .sidebar.expanded .nav-text {
                opacity: 1;
                transform: translateX(0);
            }

            /* Brand Header & Brand Text */
            .sidebar .brand-text {
                transition: opacity 0.2s ease, transform 0.2s ease;
                overflow: hidden;
                white-space: nowrap;
                text-overflow: ellipsis;
            }
            .sidebar.collapsed .brand-header {
                justify-content: center !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
            .sidebar.collapsed .brand-wrapper {
                gap: 0 !important;
                justify-content: center !important;
                margin: 0 auto !important;
            }
            .sidebar.collapsed .brand-text {
                opacity: 0 !important;
                width: 0 !important;
                max-width: 0 !important;
                transform: translateX(-10px) !important;
                margin: 0 !important;
                padding: 0 !important;
                pointer-events: none !important;
                visibility: hidden !important;
                display: none !important;
            }
            .sidebar.collapsed .sidebar-toggle-btn {
                display: none !important;
            }

            /* Logo hover behavior in collapsed state */
            .sidebar.collapsed .brand-logo-btn {
                cursor: pointer;
            }
            .sidebar .open-nav-icon {
                display: none;
            }
            .sidebar.collapsed .brand-logo-btn:hover .brand-icon-zap {
                display: none;
            }
            .sidebar.collapsed .brand-logo-btn:hover .open-nav-icon {
                display: block;
            }
            .sidebar.collapsed .brand-logo-btn:hover {
                transform: scale(1.06);
                box-shadow: 0 0 16px rgba(99, 102, 241, 0.6);
            }

            /* Section Divider Animation */
            .sidebar .section-divider-text {
                transition: opacity 0.2s ease, height 0.2s ease, margin 0.2s ease, padding 0.2s ease;
                white-space: nowrap;
                overflow: hidden;
            }
            .sidebar.collapsed .section-divider-text {
                opacity: 0 !important;
                height: 0 !important;
                max-height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                pointer-events: none !important;
                visibility: hidden !important;
                display: none !important;
            }

            /* ===== Nav Link Items ===== */
            .sidebar .nav-link {
                display: flex;
                align-items: center;
                padding: 10px 14px;
                border-radius: 12px;
                text-decoration: none;
                color: #94a3b8;
                font-size: 13.5px;
                font-weight: 500;
                transition: all 0.2s ease;
                border: 1px solid transparent;
            }
            .sidebar .nav-link:hover {
                background: rgba(30, 41, 59, 0.7);
                color: #ffffff;
            }
            .sidebar .nav-link.active {
                background: linear-gradient(135deg, rgba(99, 102, 241, 0.18), rgba(139, 92, 246, 0.12));
                color: #c7d2fe;
                border: 1px solid rgba(99, 102, 241, 0.35);
                font-weight: 600;
            }

            .sidebar .nav-icon-wrapper {
                width: 36px;
                height: 36px;
                border-radius: 9px;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                transition: all 0.2s ease;
            }
            .sidebar .nav-link:hover .nav-icon-wrapper {
                transform: scale(1.05);
            }

            .sidebar .nav-text {
                margin-left: 14px !important;
                font-size: 13.5px;
                letter-spacing: 0.01em;
            }

            .sidebar.collapsed .nav-link {
                justify-content: center !important;
                padding: 10px 0 !important;
            }
            .sidebar.collapsed .nav-icon-wrapper {
                margin: 0 auto !important;
            }
            .sidebar.collapsed .user-section {
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
            .sidebar.collapsed .user-profile-card {
                justify-content: center !important;
                padding: 8px 0 !important;
                background: transparent !important;
                border: none !important;
            }
            .sidebar.collapsed .user-profile-card .nav-icon-wrapper {
                margin: 0 auto !important;
            }
            .sidebar.collapsed .logout-btn {
                justify-content: center !important;
                padding: 10px 0 !important;
            }

            .sidebar .user-profile-card:hover {
                background: rgba(30, 41, 59, 0.8) !important;
                border-color: rgba(99, 102, 241, 0.4) !important;
            }
            .sidebar .logout-btn:hover {
                background: rgba(244, 63, 94, 0.12) !important;
            }

            /* Hide elements on collapsed sidebar */
            .sidebar.collapsed .sidebar-hide-on-collapsed {
                display: none !important;
            }

            /* Sub-Menu Hierarchical Tree (Model B) */
            .sidebar .nav-sub-tree {
                display: flex;
                flex-direction: column;
                gap: 2px;
                margin-left: 24px;
                padding-left: 14px;
                border-left: 2px solid rgba(51, 65, 85, 0.45);
                margin-top: 3px;
                margin-bottom: 6px;
                transition: all 0.2s ease;
            }
            .sidebar.collapsed .nav-sub-tree {
                display: none !important;
            }
            .sidebar .nav-sub-link {
                display: flex;
                align-items: center;
                padding: 7px 10px;
                border-radius: 9px;
                text-decoration: none;
                color: #94a3b8;
                font-size: 12.5px;
                font-weight: 500;
                transition: all 0.15s ease;
            }
            .sidebar .nav-sub-link:hover {
                background: rgba(30, 41, 59, 0.7);
                color: #ffffff;
            }
            .sidebar .nav-sub-link.active {
                background: rgba(99, 102, 241, 0.18);
                color: #a5b4fc;
                font-weight: 600;
            }
            .sidebar .nav-sub-dot {
                width: 6px;
                height: 6px;
                border-radius: 9999px;
                background: #475569;
                margin-right: 10px;
                flex-shrink: 0;
                transition: all 0.15s ease;
            }
            .sidebar .nav-sub-link:hover .nav-sub-dot {
                background: #818cf8;
                transform: scale(1.25);
            }
            .sidebar .nav-sub-link.active .nav-sub-dot {
                background: #6366f1;
                box-shadow: 0 0 6px rgba(99, 102, 241, 0.9);
                transform: scale(1.35);
            }

            /* Quick Action CTA Button */
            .sidebar .quick-action-cta {
                display: flex;
                align-items: center;
                padding: 10px 14px;
                border-radius: 12px;
                background: linear-gradient(135deg, #4f46e5, #7c3aed);
                color: #ffffff;
                text-decoration: none;
                font-size: 13.5px;
                font-weight: 700;
                box-shadow: 0 4px 14px rgba(79, 70, 229, 0.35);
                transition: all 0.2s ease;
                margin-bottom: 14px;
            }
            .sidebar .quick-action-cta:hover {
                background: linear-gradient(135deg, #4338ca, #6d28d9);
                transform: translateY(-1px);
                box-shadow: 0 6px 18px rgba(79, 70, 229, 0.45);
                color: #ffffff;
            }
            .sidebar.collapsed .quick-action-cta {
                justify-content: center !important;
                padding: 10px 0 !important;
                width: 44px;
                height: 44px;
                margin: 0 auto 14px auto;
                border-radius: 12px;
            }
            .sidebar.collapsed .quick-action-cta .cta-icon-wrapper {
                margin: 0 !important;
            }

            /* Sleek floating tooltip when collapsed */
            .sidebar.collapsed [data-tooltip] {
                position: relative;
            }
            .sidebar.collapsed [data-tooltip]::after {
                content: attr(data-tooltip);
                position: absolute;
                left: calc(100% + 14px);
                top: 50%;
                transform: translateY(-50%) scale(0.92);
                background: #0f172a;
                color: #f8fafc;
                padding: 6px 12px;
                border-radius: 8px;
                font-size: 12px;
                font-weight: 600;
                white-space: nowrap;
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.18s ease, transform 0.18s ease;
                border: 1px solid #334155;
                box-shadow: 0 4px 14px rgba(0, 0, 0, 0.45);
                z-index: 100;
            }
            .sidebar.collapsed [data-tooltip]::before {
                content: '';
                position: absolute;
                left: calc(100% + 8px);
                top: 50%;
                transform: translateY(-50%);
                border-width: 5px;
                border-style: solid;
                border-color: transparent #334155 transparent transparent;
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.18s ease;
                z-index: 100;
            }
            .sidebar.collapsed [data-tooltip]:hover::after {
                opacity: 1;
                transform: translateY(-50%) scale(1);
            }
            .sidebar.collapsed [data-tooltip]:hover::before {
                opacity: 1;
            }

            /* ===== Mobile Overlay ===== */
            .sidebar-overlay {
                transition: opacity 0.3s ease;
            }

            /* ===== Premium Card Styles ===== */
            .premium-card {
                background: rgba(255, 255, 255, 0.85);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border: 1px solid rgba(226, 232, 240, 0.8);
                border-radius: 16px;
                box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 12px rgba(0,0,0,0.03);
                transition: box-shadow 0.3s ease, transform 0.2s ease;
            }
            .premium-card:hover {
                box-shadow: 0 4px 20px rgba(0,0,0,0.08);
                transform: translateY(-1px);
            }

            /* ===== Scrollbar Styling ===== */
            .sidebar::-webkit-scrollbar { width: 4px; }
            .sidebar::-webkit-scrollbar-track { background: transparent; }
            .sidebar::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.3); border-radius: 4px; }
            .sidebar::-webkit-scrollbar-thumb:hover { background: rgba(148, 163, 184, 0.5); }

            .main-scroll::-webkit-scrollbar { width: 6px; }
            .main-scroll::-webkit-scrollbar-track { background: transparent; }
            .main-scroll::-webkit-scrollbar-thumb { background: rgba(203, 213, 225, 0.5); border-radius: 6px; }
            .main-scroll::-webkit-scrollbar-thumb:hover { background: rgba(148, 163, 184, 0.6); }

            /* ===== Active nav indicator ===== */
            .nav-link.active {
                background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(139, 92, 246, 0.1));
                color: #818cf8;
                border-left: 3px solid #818cf8;
            }
            .sidebar.collapsed .nav-link.active {
                border-left: none;
                border-bottom: 3px solid #818cf8;
            }

            /* ===== Body background ===== */
            body {
                background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 50%, #e8edf5 100%);
                min-height: 100vh;
            }

            /* ===== Responsive ===== */
            @media (max-width: 1023px) {
                .sidebar {
                    position: fixed;
                    z-index: 50;
                    transform: translateX(-100%);
                    width: 260px !important;
                }
                .sidebar.mobile-open {
                    transform: translateX(0);
                }
                .sidebar.mobile-open .nav-text {
                    opacity: 1;
                    transform: translateX(0);
                    width: auto;
                    margin-left: 1rem;
                }
                .sidebar.mobile-open .brand-text {
                    opacity: 1;
                    width: auto;
                }
                .main-content {
                    margin-left: 0 !important;
                }
            }

            /* ===== Centered Modal Offset for Sidebar ===== */
            :root {
                --sidebar-width: 280px;
            }
            .modal-flex-box {
                transition: padding 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            @media (min-width: 1024px) {
                .modal-flex-box {
                    padding-left: calc(var(--sidebar-width) + 1.5rem) !important;
                    padding-right: 1.5rem !important;
                }
            }
        </style>
    </head>
    <body class="antialiased">
        <!-- Mobile Overlay -->
        <div id="sidebarOverlay" class="sidebar-overlay fixed inset-0 bg-black/40 backdrop-blur-sm z-40 hidden lg:hidden" onclick="toggleMobileSidebar()"></div>

        <div class="flex h-screen overflow-hidden">
            <!-- Sidebar -->
            @include('layouts.sidebar')

            <!-- Main Content Area -->
            <div id="mainContent" class="main-content relative flex flex-col flex-1 overflow-hidden" style="margin-left: 280px;">
                <!-- Topbar -->
                @include('layouts.topbar')

                <!-- Page Heading -->
                @isset($header)
                    <header class="border-b border-gray-200/60 bg-white/60 backdrop-blur-md">
                        <div class="px-5 py-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="main-scroll flex-1 overflow-y-auto overflow-x-hidden p-4 sm:p-6 lg:p-8">
                    {{ $slot }}
                </main>
            </div>
        </div>
        
        <!-- Lucide Icons Script -->
        <script src="https://unpkg.com/lucide@latest"></script>
        <script>
            lucide.createIcons();

            // ===== Sidebar Toggle Logic =====
            const sidebar = document.getElementById('appSidebar');
            const mainContent = document.getElementById('mainContent');
            const overlay = document.getElementById('sidebarOverlay');

            // Restore saved state
            const savedState = localStorage.getItem('sidebarState');
            if (savedState === 'collapsed' && window.innerWidth >= 1024) {
                sidebar.classList.remove('expanded');
                sidebar.classList.add('collapsed');
                mainContent.style.marginLeft = '76px';
                document.documentElement.style.setProperty('--sidebar-width', '76px');
            } else {
                document.documentElement.style.setProperty('--sidebar-width', '280px');
            }

            function openSidebar() {
                sidebar.classList.remove('collapsed');
                sidebar.classList.add('expanded');
                mainContent.style.marginLeft = '280px';
                document.documentElement.style.setProperty('--sidebar-width', '280px');
                localStorage.setItem('sidebarState', 'expanded');
                setTimeout(() => lucide.createIcons(), 50);
            }

            function closeSidebar() {
                sidebar.classList.remove('expanded');
                sidebar.classList.add('collapsed');
                mainContent.style.marginLeft = '76px';
                document.documentElement.style.setProperty('--sidebar-width', '76px');
                localStorage.setItem('sidebarState', 'collapsed');
                setTimeout(() => lucide.createIcons(), 50);
            }

            function toggleSidebar() {
                if (window.innerWidth < 1024) {
                    toggleMobileSidebar();
                    return;
                }

                if (sidebar.classList.contains('collapsed')) {
                    openSidebar();
                } else {
                    closeSidebar();
                }
            }

            function handleBrandClick(event) {
                if (sidebar.classList.contains('collapsed')) {
                    event.preventDefault();
                    event.stopPropagation();
                    openSidebar();
                } else {
                    window.location.href = "{{ route('dashboard') }}";
                }
            }

            function toggleMobileSidebar() {
                const isOpen = sidebar.classList.contains('mobile-open');
                
                if (isOpen) {
                    sidebar.classList.remove('mobile-open');
                    overlay.classList.add('hidden');
                    document.body.style.overflow = '';
                } else {
                    sidebar.classList.add('mobile-open');
                    overlay.classList.remove('hidden');
                    document.body.style.overflow = 'hidden';
                }
                setTimeout(() => lucide.createIcons(), 50);
            }

            // Handle resize
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1024) {
                    sidebar.classList.remove('mobile-open');
                    overlay.classList.add('hidden');
                    document.body.style.overflow = '';
                }
            });
        </script>

        @stack('scripts')
    </body>
</html>
