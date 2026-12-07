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
            
            .auth-bg {
                background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 40%, #312e81 70%, #1e293b 100%);
                position: relative;
                overflow: hidden;
            }
            .auth-bg::before {
                content: '';
                position: absolute;
                top: -50%;
                left: -50%;
                width: 200%;
                height: 200%;
                background: radial-gradient(ellipse at 30% 20%, rgba(99, 102, 241, 0.15) 0%, transparent 50%),
                            radial-gradient(ellipse at 70% 80%, rgba(139, 92, 246, 0.12) 0%, transparent 50%),
                            radial-gradient(ellipse at 50% 50%, rgba(59, 130, 246, 0.08) 0%, transparent 60%);
                animation: floatGradient 15s ease-in-out infinite;
            }
            @keyframes floatGradient {
                0%, 100% { transform: translate(0, 0) rotate(0deg); }
                33% { transform: translate(2%, -3%) rotate(1deg); }
                66% { transform: translate(-1%, 2%) rotate(-1deg); }
            }

            .glass-card {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }

            .floating-orb {
                position: absolute;
                border-radius: 50%;
                filter: blur(60px);
                animation: floatOrb 20s ease-in-out infinite;
            }
            @keyframes floatOrb {
                0%, 100% { transform: translate(0, 0); }
                25% { transform: translate(30px, -40px); }
                50% { transform: translate(-20px, 20px); }
                75% { transform: translate(15px, -10px); }
            }

            .input-premium {
                transition: all 0.2s ease;
                border: 1.5px solid #e2e8f0;
            }
            .input-premium:focus {
                border-color: #818cf8;
                box-shadow: 0 0 0 3px rgba(129, 140, 248, 0.15);
            }
        </style>
    </head>
    <body class="antialiased">
        <div class="min-h-screen flex">
            <!-- Left Side: Premium Branding Panel -->
            <div class="hidden lg:flex lg:w-[45%] auth-bg justify-center items-center relative">
                <!-- Floating orbs -->
                <div class="floating-orb w-72 h-72 bg-indigo-500/20 top-10 left-10"></div>
                <div class="floating-orb w-96 h-96 bg-violet-500/15 bottom-20 right-10" style="animation-delay: -7s;"></div>
                <div class="floating-orb w-48 h-48 bg-blue-500/20 top-1/2 left-1/3" style="animation-delay: -3s;"></div>
                
                <div class="relative z-10 p-12 text-center max-w-lg">
                    <!-- Logo -->
                    <div class="inline-flex items-center justify-center mb-8 mx-auto" 
                         style="width: 220px; height: 110px;">
                        <img src="{{ asset('image/Logo Bsw.png') }}?v={{ filemtime(public_path('image/Logo Bsw.png')) }}" 
                             alt="BSW Logo" 
                             style="width: 100%; height: 100%; object-fit: contain;">
                    </div>
                    
                    <h1 class="text-4xl font-extrabold text-white mb-4 tracking-tight">BSW GENERATOR</h1>
                    <p class="text-lg text-indigo-100/80 leading-relaxed">
                        Platform Manajemen dan Otomasi WordPress Berbasis AI. Kelola banyak website, buat artikel SEO, dan publikasi massal dalam satu klik.
                    </p>

                    <!-- Feature badges -->
                    <div class="flex flex-wrap justify-center gap-3 mt-10">
                        <div class="flex items-center gap-2 px-3 py-1.5 bg-white/10 backdrop-blur-md rounded-full text-sm text-indigo-100/90 border border-white/10">
                            <i data-lucide="brain" class="w-3.5 h-3.5"></i> AI Powered
                        </div>
                        <div class="flex items-center gap-2 px-3 py-1.5 bg-white/10 backdrop-blur-md rounded-full text-sm text-indigo-100/90 border border-white/10">
                            <i data-lucide="globe" class="w-3.5 h-3.5"></i> Multi-Site
                        </div>
                        <div class="flex items-center gap-2 px-3 py-1.5 bg-white/10 backdrop-blur-md rounded-full text-sm text-indigo-100/90 border border-white/10">
                            <i data-lucide="rocket" class="w-3.5 h-3.5"></i> Auto Publish
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Form Panel -->
            <div class="flex-1 flex flex-col justify-center items-center p-6 sm:p-8 lg:p-16 bg-gradient-to-br from-gray-50 to-slate-100 relative">
                <!-- Mobile brand -->
                <div class="lg:hidden mb-8 text-center">
                    <div class="inline-flex items-center justify-center mb-4 mx-auto" 
                         style="width: 160px; height: 80px;">
                        <img src="{{ asset('image/Logo Bsw.png') }}?v={{ filemtime(public_path('image/Logo Bsw.png')) }}" 
                             alt="BSW Logo" 
                             style="width: 100%; height: 100%; object-fit: contain;">
                    </div>
                    <h1 class="text-2xl font-bold text-gray-900">BSW GENERATOR</h1>
                </div>

                <div class="w-full max-w-md glass-card rounded-2xl shadow-xl shadow-gray-200/40 p-8 sm:p-10">
                    {{ $slot }}
                </div>

                <!-- Footer -->
                <p class="mt-8 text-xs text-gray-400">&copy; {{ date('Y') }} BSW GENERATOR. All rights reserved.</p>
            </div>
        </div>
        <script src="https://unpkg.com/lucide@latest"></script>
        <script>
            lucide.createIcons();
        </script>
    </body>
</html>
