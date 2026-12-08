<!DOCTYPE html>
<html lang="id" class="dark" x-data="{ 
    mobileMenu: false, 
    darkMode: localStorage.getItem('theme') !== 'light' 
}" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AI Security Analytics') - SOC Network IDS</title>
    
    <!-- Inline Theme Check -->
    <script>
        if (localStorage.theme === 'light') {
            document.documentElement.classList.remove('dark');
        } else {
            document.documentElement.classList.add('dark');
        }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        soc: {
                            950: '#090a0f',
                            900: '#1b2735',
                            850: '#172036',
                            800: '#1E293B',
                            700: '#334155',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Starry Animated Sky CSS (From Uiverse.io by jaykdoe) -->
    <link rel="stylesheet" href="/css/stars.css?v=2.0">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        
        body {
            transition: background-color 0.3s ease, color 0.3s ease;
            min-height: 100vh;
        }

        /* Dark Mode: Animated Cosmic Starry Sky */
        html.dark body {
            background-color: transparent;
            color: #E2E8F0;
        }

        html.dark .stars-bg-container {
            display: block;
            opacity: 1;
            transition: opacity 0.5s ease;
        }

        html.dark .soc-card {
            background: rgba(17, 24, 39, 0.70);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        html.dark .soc-input {
            background-color: rgba(9, 10, 15, 0.85);
            border-color: rgba(51, 65, 85, 0.8);
            color: #F8FAFC;
        }

        /* Light Mode */
        html:not(.dark) body {
            background-color: #F8FAFC;
            background-image: 
                radial-gradient(at 0% 0%, rgba(14, 165, 233, 0.08) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(99, 102, 241, 0.06) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(16, 185, 129, 0.05) 0px, transparent 50%);
            background-attachment: fixed;
            color: #1E293B;
        }

        html:not(.dark) .stars-bg-container {
            display: none;
            opacity: 0;
        }

        html:not(.dark) .soc-card {
            background: rgba(255, 255, 255, 0.90);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.04);
        }

        html:not(.dark) .soc-input {
            background-color: #FFFFFF;
            border-color: #CBD5E1;
            color: #0F172A;
        }

        .soc-card-hover {
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .soc-card-hover:hover {
            transform: translateY(-2px);
            border-color: rgba(56, 189, 248, 0.4);
            box-shadow: 0 12px 30px -10px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col font-sans antialiased relative">

    <!-- Uiverse.io Animated Stars Background (jaykdoe) -->
    <div class="stars-bg-container">
        <div id="stars"></div>
        <div id="stars2"></div>
        <div id="stars3"></div>
    </div>

    <!-- Top Navigation Bar -->
    <header class="border-b border-slate-200 dark:border-slate-800/80 bg-white/80 dark:bg-soc-950/80 sticky top-0 z-50 backdrop-blur-xl transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                
                <!-- Logo & Brand -->
                <div class="flex items-center gap-3">
                    <!-- Liquid Conic Spinner Logo -->
                    <div class="loader-liquid" aria-label="AI Security SOC" role="img"></div>
                    <div>
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 group">
                            <span class="font-extrabold text-base sm:text-lg text-slate-900 dark:text-white group-hover:text-sky-600 dark:group-hover:text-sky-400 transition tracking-tight">
                                AI Security <span class="text-sky-600 dark:text-sky-400">SOC</span>
                            </span>
                            <span class="hidden sm:inline-block text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded-full bg-sky-500/10 text-sky-600 dark:text-sky-400 border border-sky-500/30">
                                NSL-KDD
                            </span>
                        </a>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 hidden sm:block">Intrusion Detection System • Random Forest</p>
                    </div>
                </div>

                <!-- Desktop Navigation Menu -->
                <nav class="hidden lg:flex items-center space-x-2">
                    <a href="{{ route('dashboard') }}" class="button2 nav-btn-bubble {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('predictions.index') }}" class="button2 nav-btn-bubble {{ request()->routeIs('predictions.*') ? 'active' : '' }}">
                        Prediksi Koneksi
                    </a>
                    <a href="{{ route('alerts.index') }}" class="button2 nav-btn-bubble {{ request()->routeIs('alerts.*') ? 'active' : '' }}">
                        Riwayat Alert
                    </a>
                    <a href="{{ route('evaluation.index') }}" class="button2 nav-btn-bubble {{ request()->routeIs('evaluation.*') ? 'active' : '' }}">
                        Evaluasi Model
                    </a>
                    <a href="{{ route('models.index') }}" class="button2 nav-btn-bubble {{ request()->routeIs('models.*') ? 'active' : '' }}">
                        Model & Ambang
                    </a>
                </nav>

                <!-- Actions: Theme Toggle + Status Pill + Active SOC User + Mobile Button -->
                <div class="flex items-center gap-2 sm:gap-2.5">
                    
                    <!-- Solar-Lunar Modern Theme Toggle -->
                    <label class="solar-lunar-switch relative inline-flex items-center cursor-pointer select-none shrink-0" title="Ubah Mode (Gelap / Terang)">
                        <input class="switch-input sr-only peer" id="theme-toggle" name="theme-toggle" type="checkbox" 
                            :checked="darkMode"
                            @change="darkMode = $event.target.checked; localStorage.setItem('theme', darkMode ? 'dark' : 'light')" />
                        <div class="switch-track"></div>
                        <svg viewBox="0 0 24 24" class="sun-icon">
                            <path d="M12,17c-2.76,0-5-2.24-5-5s2.24-5,5-5,5,2.24,5,5-2.24,5-5,5ZM13,0h-2V5h2V0Zm0,19h-2v5h2v-5ZM5,11H0v2H5v-2Zm19,0h-5v2h5v-2Zm-2.81-6.78l-1.41-1.41-3.54,3.54,1.41,1.41,3.54-3.54ZM7.76,17.66l-1.41-1.41-3.54,3.54,1.41,1.41,3.54-3.54Zm0-11.31l-3.54-3.54-1.41,1.41,3.54,3.54,1.41-1.41Zm13.44,13.44l-3.54-3.54-1.41,1.41,3.54,3.54,1.41-1.41Z" />
                        </svg>
                        <svg viewBox="0 0 24 24" class="moon-icon">
                            <path d="M12.009,24A12.067,12.067,0,0,1,.075,10.725,12.121,12.121,0,0,1,10.1.152a13,13,0,0,1,5.03.206,2.5,2.5,0,0,1,1.8,1.8,2.47,2.47,0,0,1-.7,2.425c-4.559,4.168-4.165,10.645.807,14.412h0a2.5,2.5,0,0,1-.7,4.319A13.875,13.875,0,0,1,12.009,24Zm.074-22a10.776,10.776,0,0,0-1.675.127,10.1,10.1,0,0,0-8.344,8.8A9.928,9.928,0,0,0,4.581,18.7a10.473,10.473,0,0,0,11.093,2.734.5.5,0,0,0,.138-.856h0C9.883,16.1,9.417,8.087,14.865,3.124a.459.459,0,0,0,.127-.465.491.491,0,0,0-.356-.362A10.68,10.68,0,0,0,12.083,2ZM20.5,12a1,1,0,0,1-.97-.757l-.358-1.43L17.74,9.428a1,1,0,0,1,.035-1.94l1.4-.325.351-1.406a1,1,0,0,1,1.94,0l.355,1.418,1.418.355a1,1,0,0,1,0,1.94l-1.418.355-.355,1.418A1,1,0,0,1,20.5,12ZM16,14a1,1,0,0,0,2,0A1,1,0,0,0,16,14Zm6,4a1,1,0,0,0,2,0A1,1,0,0,0,22,18Z" />
                        </svg>
                    </label>

                    <!-- ML Microservice Status -->
                    <div class="hidden md:flex items-center gap-1.5 px-2.5 h-[34px] rounded-full bg-slate-100 dark:bg-soc-900 border border-slate-200 dark:border-slate-700 text-xs shadow-sm" title="ML Inference Engine (Port 5001)">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <span class="font-mono text-[11px] text-slate-700 dark:text-slate-300">ML :5001</span>
                    </div>

                    @auth
                    <!-- Active User Badge & Logout (Desktop/Tablet) -->
                    <div class="hidden sm:flex items-center gap-2 pl-2.5 pr-1.5 h-[34px] rounded-full bg-slate-100 dark:bg-soc-900 border border-slate-200 dark:border-slate-700 text-xs shadow-sm">
                        <span class="w-2 h-2 rounded-full {{ auth()->user()->isAdmin() ? 'bg-amber-500' : 'bg-sky-500' }}"></span>
                        <span class="font-semibold text-[11px] text-slate-800 dark:text-slate-200 max-w-[110px] truncate" title="{{ auth()->user()->name }} ({{ auth()->user()->email }})">
                            {{ auth()->user()->name }}
                        </span>
                        <span class="text-[9px] font-mono font-bold uppercase px-1.5 py-0.5 rounded-full {{ auth()->user()->isAdmin() ? 'bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/30' : 'bg-sky-500/15 text-sky-700 dark:text-sky-300 border border-sky-500/30' }}">
                            {{ auth()->user()->isAdmin() ? 'ADMIN' : 'ANALYST' }}
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="inline" data-no-loader="true">
                            @csrf
                            <button type="submit" title="Keluar dari SOC Console" class="ml-0.5 px-2 py-1 rounded-full bg-rose-500/10 hover:bg-rose-500 hover:text-white text-rose-600 dark:text-rose-400 text-[10px] font-bold transition">
                                Keluar
                            </button>
                        </form>
                    </div>
                    @endauth

                    <!-- Hamburger Button (Mobile) -->
                    <button @click="mobileMenu = !mobileMenu" class="lg:hidden p-2 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 focus:outline-none transition">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path x-show="!mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="mobileMenu" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Drawer -->
        <div x-show="mobileMenu" x-cloak x-transition class="lg:hidden border-b border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-soc-900/95 px-4 pt-3 pb-4 space-y-2">
            @auth
            <div class="p-3 rounded-2xl bg-slate-100 dark:bg-soc-950 border border-slate-200 dark:border-slate-800 flex items-center justify-between mb-2">
                <div class="text-xs">
                    <span class="font-bold text-slate-900 dark:text-white block">{{ auth()->user()->name }}</span>
                    <span class="text-[11px] font-mono {{ auth()->user()->isAdmin() ? 'text-amber-600 dark:text-amber-400' : 'text-sky-600 dark:text-sky-400' }}">{{ auth()->user()->roleLabel() }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST" data-no-loader="true">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-500/15 text-rose-600 dark:text-rose-400 text-xs font-bold border border-rose-500/30">
                        Keluar
                    </button>
                </form>
            </div>
            @endauth
            <a href="{{ route('dashboard') }}" class="w-full text-center button2 nav-btn-bubble {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('predictions.index') }}" class="w-full text-center button2 nav-btn-bubble {{ request()->routeIs('predictions.*') ? 'active' : '' }}">
                Prediksi Koneksi
            </a>
            <a href="{{ route('alerts.index') }}" class="w-full text-center button2 nav-btn-bubble {{ request()->routeIs('alerts.*') ? 'active' : '' }}">
                Riwayat Alert
            </a>
            <a href="{{ route('evaluation.index') }}" class="w-full text-center button2 nav-btn-bubble {{ request()->routeIs('evaluation.*') ? 'active' : '' }}">
                Evaluasi Model
            </a>
            <a href="{{ route('models.index') }}" class="w-full text-center button2 nav-btn-bubble {{ request()->routeIs('models.*') ? 'active' : '' }}">
                Model & Ambang Batas
            </a>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 relative z-10">
        
        <!-- Flash Notifications -->
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition class="mb-6 p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-500/40 text-emerald-800 dark:text-emerald-300 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-emerald-600 dark:text-emerald-400 hover:opacity-75 transition text-lg px-2">✕</button>
            </div>
        @endif

        @if($errors->any())
            <div x-data="{ show: true }" x-show="show" x-transition class="mb-6 p-4 rounded-2xl bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-500/40 text-rose-800 dark:text-rose-300 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-bold flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-rose-500 inline-block"></span> Terjadi Kesalahan Input:</span>
                    <button @click="show = false" class="text-rose-600 dark:text-rose-400 hover:opacity-75 text-lg px-2">✕</button>
                </div>
                <ul class="list-disc list-inside text-xs space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-200 dark:border-slate-800/80 bg-white/80 dark:bg-soc-950/80 py-6 text-center text-xs text-slate-500 transition-colors relative z-10">
        <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                <span class="font-medium text-slate-700 dark:text-slate-400">AI Security Analytics SOC Prototype</span>
            </div>
            <p>Dataset NSL-KDD • Random Forest • Laravel 11 + Docker Microservices</p>
        </div>
    </footer>

    <!-- Full-page Transition Warp Loader (From Uiverse.io by risabbir) -->
    <div id="page-warp-loader" class="warp-loader-overlay opacity-0 pointer-events-none">
        <!-- Dark Mode: Warp Loader (From Uiverse.io by risabbir) -->
        <div class="warp-loader dark-only-loader">
            <div class="ring"></div>
            <div class="ring"></div>
            <div class="ring"></div>
            <div class="ring"></div>
            <div class="core-glow"></div>
        </div>

        <!-- Light Mode: Morphing Breathing Points Loader (Uiverse / Styled Component) -->
        <div class="light-only-loader">
            <svg viewBox="0 0 100 100" class="morph-points-loader">
                <g class="points"> 
                    <circle fill="#ffffff" stroke="#bae6fd" stroke-width="1.5" r="50" cy="50" cx="50" class="ciw"></circle>
                    <circle r="4" cy="50" cx="5" class="ci2"></circle>
                    <circle r="4" cy="50" cx="95" class="ci1"></circle>
                </g>
            </svg>
        </div>
        <div class="mt-8 text-center">
            <p id="warp-loader-title" class="text-xs sm:text-sm font-mono font-bold tracking-widest uppercase text-sky-500 dark:text-sky-400 animate-pulse">
                Wait a moment
            </p>
            <p id="warp-loader-subtitle" class="text-[11px] font-mono text-slate-500 dark:text-slate-400 mt-1">Opening Page...</p>
        </div>
    </div>

    <!-- Sleek Top Progress Bar (Non-blocking instant feedback) -->
    <div id="top-nav-progress" class="fixed top-0 left-0 h-[3px] bg-gradient-to-r from-sky-400 via-indigo-500 to-purple-500 z-[9999] transition-all duration-200 ease-out opacity-0 pointer-events-none" style="width: 0%;"></div>

    <!-- Instant Page Navigation & Transition Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const pageLoader = document.getElementById('page-warp-loader');
            const pageSubtitle = document.getElementById('warp-loader-subtitle');
            const topBar = document.getElementById('top-nav-progress');
            let currentController = null;
            let barTimer = null;

            function startTopBar() {
                if (!topBar) return;
                clearTimeout(barTimer);
                topBar.style.transition = 'none';
                topBar.style.width = '0%';
                topBar.style.opacity = '1';
                requestAnimationFrame(() => {
                    topBar.style.transition = 'width 0.35s ease-out, opacity 0.2s ease';
                    topBar.style.width = '75%';
                });
            }

            function finishTopBar() {
                if (!topBar) return;
                topBar.style.width = '100%';
                barTimer = setTimeout(() => {
                    topBar.style.opacity = '0';
                    setTimeout(() => { topBar.style.width = '0%'; }, 200);
                }, 120);
            }

            function showLoader(message = 'Processing Request...') {
                if (pageLoader) {
                    if (pageSubtitle && message) {
                        pageSubtitle.textContent = message;
                    }
                    pageLoader.classList.remove('opacity-0', 'pointer-events-none');
                    pageLoader.classList.add('opacity-100');
                }
            }

            function hideLoader() {
                if (pageLoader) {
                    pageLoader.classList.add('opacity-0', 'pointer-events-none');
                    pageLoader.classList.remove('opacity-100');
                }
            }

            function getFormLabel(form) {
                const action = (form.getAttribute('action') || '').toLowerCase();
                if (action.includes('predict') || action.includes('prediction')) return 'Analyzing Network Connection...';
                if (action.includes('batch')) return 'Processing Batch Dataset...';
                if (action.includes('threshold') || action.includes('settings')) return 'Saving Decision Threshold...';
                if (action.includes('alert')) return 'Updating Security Alert...';
                return 'Processing Request...';
            }

            window.addEventListener('pageshow', () => {
                hideLoader();
                finishTopBar();
            });

            // Core Instant Navigator (Non-blocking, AbortController & Auth-Redirect Safe)
            window.socNavigate = async function (url, pushState = true) {
                const targetUrl = new URL(url, window.location.origin);

                if (currentController) {
                    currentController.abort();
                }
                currentController = new AbortController();

                startTopBar();

                const targetPath = targetUrl.pathname.replace(/\/+$/, '') || '/';
                document.querySelectorAll('nav a.nav-btn-bubble, div.space-y-2 a.nav-btn-bubble').forEach(btn => {
                    const btnUrl = new URL(btn.href, window.location.origin);
                    const btnPath = btnUrl.pathname.replace(/\/+$/, '') || '/';
                    const isMatch = (btnPath === targetPath) || (btnPath !== '/' && targetPath.startsWith(btnPath));
                    btn.classList.toggle('active', isMatch);
                });

                try {
                    const response = await fetch(url, {
                        signal: currentController.signal,
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });

                    // Handle session expiration or login redirects cleanly
                    if (response.redirected) {
                        const redirPath = new URL(response.url, window.location.origin).pathname;
                        if (redirPath === '/login') {
                            window.location.href = response.url;
                            return;
                        }
                    }

                    if (!response.ok) {
                        window.location.href = url;
                        return;
                    }

                    const html = await response.text();
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    // 1. Update Title
                    document.title = doc.title;

                    // 2. Destroy old Chart.js instances if any
                    if (window.Chart) {
                        document.querySelectorAll('canvas').forEach(canvas => {
                            const chart = Chart.getChart(canvas);
                            if (chart) chart.destroy();
                        });
                    }

                    // 3. Swap <main> content
                    const newMain = doc.querySelector('main');
                    const currentMain = document.querySelector('main');
                    if (newMain && currentMain) {
                        currentMain.innerHTML = newMain.innerHTML;
                    }

                    // 4. Execute page-specific inline scripts
                    doc.querySelectorAll('script').forEach(script => {
                        if (!script.src && (
                            script.textContent.includes('initDashboardCharts') ||
                            script.textContent.includes('fillNormal') ||
                            script.textContent.includes('Chart')
                        )) {
                            try {
                                const runnable = new Function(script.textContent);
                                runnable();
                            } catch (e) {
                                console.warn('Script execution notice:', e);
                            }
                        }
                    });

                    // 5. Initialize Alpine.js reactivity on new DOM nodes
                    if (window.Alpine && currentMain) {
                        Alpine.initTree(currentMain);
                    }

                    // 6. Update browser history
                    if (pushState) {
                        window.history.pushState({ url }, '', url);
                    }

                    // 7. Scroll to top
                    window.scrollTo({ top: 0, behavior: 'instant' });

                    // 8. Dispatch custom loaded event
                    window.dispatchEvent(new CustomEvent('soc:page-loaded', { detail: { url } }));

                } catch (err) {
                    if (err.name === 'AbortError') {
                        return;
                    }
                    console.error('Instant navigation error, falling back to standard load:', err);
                    window.location.href = url;
                } finally {
                    finishTopBar();
                    hideLoader();
                }
            };

            // Link click interceptor
            document.addEventListener('click', (e) => {
                const link = e.target.closest('a');
                if (!link) return;

                const href = link.getAttribute('href');
                if (!href || href.startsWith('#') || href.startsWith('javascript') || link.target === '_blank' || link.hasAttribute('download')) {
                    return;
                }

                try {
                    const targetUrl = new URL(link.href, window.location.origin);
                    if (targetUrl.origin === window.location.origin) {
                        if (targetUrl.pathname.includes('/export') || targetUrl.pathname.includes('/download') || targetUrl.pathname === '/login') {
                            return;
                        }
                        e.preventDefault();
                        window.socNavigate(link.href, true);
                    }
                } catch (err) {}
            });

            // Back / Forward Browser History handling
            window.addEventListener('popstate', () => {
                window.socNavigate(window.location.href, false);
            });

            // Form submissions (show full-screen loader only for heavy POST processing)
            document.addEventListener('submit', (e) => {
                const form = e.target;
                if (form && !form.target && !form.dataset.noLoader && (form.method || '').toLowerCase() === 'post') {
                    const label = getFormLabel(form);
                    showLoader(label);
                }
            });
        });
    </script>

    @yield('scripts')
</body>
</html>
