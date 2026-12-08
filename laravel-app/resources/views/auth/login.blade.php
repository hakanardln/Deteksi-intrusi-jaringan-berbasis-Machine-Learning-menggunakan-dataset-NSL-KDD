<!DOCTYPE html>
<html lang="id" class="dark" x-data="{
    darkMode: localStorage.getItem('theme') !== 'light',
    showPass: false,
    email: '{{ old('email', '') }}',
    password: '',
    fillCredentials(roleEmail) {
        this.email = roleEmail;
        this.password = 'password123';
    }
}" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Akses Personel - AI Security SOC</title>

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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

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

    <!-- Starry Animated Sky & SOC Components CSS -->
    <link rel="stylesheet" href="/css/stars.css?v=2.0">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body {
            transition: background-color 0.3s ease, color 0.3s ease;
            min-height: 100vh;
        }
        html.dark body {
            background-color: transparent;
            color: #E2E8F0;
        }
        html.dark .stars-bg-container {
            display: block;
            opacity: 1;
        }
        html.dark .soc-input {
            background-color: rgba(9, 10, 15, 0.85);
            border-color: rgba(51, 65, 85, 0.8);
            color: #F8FAFC;
        }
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
        html:not(.dark) .soc-input {
            background-color: #FFFFFF;
            border-color: #CBD5E1;
            color: #0F172A;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col font-sans antialiased relative">

    <!-- Animated Stars Background (Dark Mode) -->
    <div class="stars-bg-container">
        <div id="stars"></div>
        <div id="stars2"></div>
        <div id="stars3"></div>
    </div>

    <!-- Top Utility Bar -->
    <header class="relative z-10 max-w-6xl w-full mx-auto px-4 sm:px-6 pt-5 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="loader-liquid" aria-label="AI Security SOC" role="img"></div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="font-extrabold text-base sm:text-lg text-slate-900 dark:text-white tracking-tight">
                        AI Security <span class="text-sky-600 dark:text-sky-400">SOC</span>
                    </span>
                    <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded-full bg-sky-500/10 text-sky-600 dark:text-sky-400 border border-sky-500/30">
                        NSL-KDD
                    </span>
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 hidden sm:block">Intrusion Detection System • Random Forest</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <!-- Theme Toggle -->
            <label class="solar-lunar-switch relative inline-flex items-center cursor-pointer select-none shrink-0" title="Ubah Mode (Gelap / Terang)">
                <input class="switch-input sr-only peer" type="checkbox"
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

            <div class="hidden sm:flex items-center gap-2 px-3 h-[34px] rounded-full bg-slate-100 dark:bg-soc-900 border border-slate-200 dark:border-slate-700 text-xs shadow-sm">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                <span class="font-mono text-[11px] text-slate-700 dark:text-slate-300">Auth Gate Active</span>
            </div>
        </div>
    </header>

    <!-- Main Centered Login Grid -->
    <main class="flex-1 flex items-center justify-center px-4 sm:px-6 py-8 relative z-10">
        <div class="max-w-5xl w-full grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            <!-- Left Column: Purpose & Role Governance Explanation -->
            <div class="lg:col-span-6 card p-6 sm:p-8 flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-600 dark:text-sky-400 text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>
                        Role-Based Access Control (RBAC)
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight leading-tight">
                        <span class="btn-shine">Gerbang Akses Personel SOC</span>
                    </h1>

                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Sistem Deteksi Intrusi (NIDS) dilindungi autentikasi berbasis sesi terenkripsi dan pemisahan hak akses untuk menjaga integritas operasional keamanan jaringan.
                    </p>

                    <!-- 3 Key Security Functions -->
                    <div class="space-y-3 pt-2">
                        <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-soc-950/70 border border-slate-200/80 dark:border-slate-800 flex items-start gap-3">
                            <div class="w-8 h-8 rounded-xl bg-amber-500/15 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <div class="text-xs">
                                <span class="font-bold text-slate-900 dark:text-white block">Proteksi Ambang Batas AI & Log Forensik</span>
                                <span class="text-slate-500 dark:text-slate-400">Hanya <strong>Lead SOC (Admin)</strong> yang berhak mengubah <em>Decision Threshold</em> dan menghapus riwayat insiden.</span>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-soc-950/70 border border-slate-200/80 dark:border-slate-800 flex items-start gap-3">
                            <div class="w-8 h-8 rounded-xl bg-sky-500/15 text-sky-600 dark:text-sky-400 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div class="text-xs">
                                <span class="font-bold text-slate-900 dark:text-white block">Audit Trail & Akuntabilitas Analis</span>
                                <span class="text-slate-500 dark:text-slate-400">Setiap unggahan CSV, pemindaian trafik, dan investigasi alert tercatat otomatis atas nama akun yang login.</span>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-soc-950/70 border border-slate-200/80 dark:border-slate-800 flex items-start gap-3">
                            <div class="w-8 h-8 rounded-xl bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <div class="text-xs">
                                <span class="font-bold text-slate-900 dark:text-white block">Database Session Protection</span>
                                <span class="text-slate-500 dark:text-slate-400">Sesi aktif tersimpan aman pada tabel <code>sessions</code> MySQL dengan proteksi CSRF dan regenerasi ID sesi.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Demo Account Selector -->
                <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
                    <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 block mb-2.5">
                        Akun Simulasi Siap Pakai (Klik untuk Isi Otomatis):
                    </span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                        <button type="button" @click="fillCredentials('admin@soc.local')"
                            class="p-3 rounded-2xl text-left bg-amber-50/80 dark:bg-amber-500/10 hover:bg-amber-100 dark:hover:bg-amber-500/20 border border-amber-200 dark:border-amber-500/30 transition group">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-bold text-amber-700 dark:text-amber-300">Lead SOC (Admin)</span>
                                <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-amber-500/20 text-amber-700 dark:text-amber-300">FULL</span>
                            </div>
                            <span class="font-mono text-[11px] text-slate-600 dark:text-slate-400 block">admin@soc.local</span>
                            <span class="font-mono text-[10px] text-slate-400 dark:text-slate-500">pass: password123</span>
                        </button>

                        <button type="button" @click="fillCredentials('analyst@soc.local')"
                            class="p-3 rounded-2xl text-left bg-sky-50/80 dark:bg-sky-500/10 hover:bg-sky-100 dark:hover:bg-sky-500/20 border border-sky-200 dark:border-sky-500/30 transition group">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-bold text-sky-700 dark:text-sky-300">SOC Analyst</span>
                                <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-sky-500/20 text-sky-700 dark:text-sky-300">OPS</span>
                            </div>
                            <span class="font-mono text-[11px] text-slate-600 dark:text-slate-400 block">analyst@soc.local</span>
                            <span class="font-mono text-[10px] text-slate-400 dark:text-slate-500">pass: password123</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right Column: Terminal Style Mac-Card Login Form -->
            <div class="lg:col-span-6 mac-card flex flex-col justify-between">
                <div class="tools justify-between">
                    <div class="flex items-center">
                        <div class="circle"><span class="red box"></span></div>
                        <div class="circle"><span class="yellow box"></span></div>
                        <div class="circle"><span class="green box"></span></div>
                        <span class="ml-2 text-[11px] font-mono text-slate-500 dark:text-slate-400">auth://soc-access-gateway.sh</span>
                    </div>
                    <span class="text-[10px] font-mono px-2.5 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                        TLS / SESSION
                    </span>
                </div>

                <div class="card__content p-6 sm:p-8 flex-1 flex flex-col justify-center">
                    <div class="mb-6">
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white tracking-tight">
                            Autentikasi Console SOC
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                            Masuk menggunakan kredensial personel keamanan terdaftar untuk membuka dashboard analisis.
                        </p>
                    </div>

                    @if(session('status'))
                        <div class="mb-5 p-3.5 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-500/40 text-emerald-800 dark:text-emerald-300 text-xs font-medium flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-5 p-3.5 rounded-2xl bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-500/40 text-rose-800 dark:text-rose-300 text-xs">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login.attempt') }}" method="POST" class="space-y-5">
                        @csrf

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">
                                Email Personel SOC
                            </label>
                            <input type="email" id="email" name="email" x-model="email" required autofocus autocomplete="email"
                                placeholder="contoh: admin@soc.local"
                                class="soc-input w-full border rounded-xl px-4 py-3 text-xs sm:text-sm font-mono focus:border-sky-500 focus:outline-none transition">
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-2">
                                Kata Sandi
                            </label>
                            <div class="relative">
                                <input :type="showPass ? 'text' : 'password'" id="password" name="password" x-model="password" required autocomplete="current-password"
                                    placeholder="Masukkan kata sandi..."
                                    class="soc-input w-full border rounded-xl px-4 py-3 pr-16 text-xs sm:text-sm font-mono focus:border-sky-500 focus:outline-none transition">
                                <button type="button" @click="showPass = !showPass"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 px-2.5 py-1 rounded-lg text-[11px] font-mono font-bold text-slate-500 hover:text-sky-500 dark:text-slate-400 dark:hover:text-sky-400 transition">
                                    <span x-text="showPass ? 'HIDE' : 'SHOW'"></span>
                                </button>
                            </div>
                        </div>

                        <!-- Remember -->
                        <div class="flex items-center justify-between text-xs">
                            <label class="inline-flex items-center gap-2 cursor-pointer select-none text-slate-600 dark:text-slate-400">
                                <input type="checkbox" name="remember" class="rounded border-slate-300 dark:border-slate-700 text-sky-500 focus:ring-sky-500">
                                <span>Pertahankan sesi masuk (Remember Me)</span>
                            </label>
                        </div>

                        <!-- Submit -->
                        <button type="submit"
                            class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-sky-500 via-indigo-600 to-purple-600 hover:from-sky-400 hover:to-purple-500 text-white font-bold text-sm shadow-xl shadow-sky-500/25 transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            Masuk ke SOC Console
                        </button>
                    </form>

                    <div class="mt-6 pt-4 border-t border-slate-200 dark:border-slate-800/80 flex items-center justify-between text-[11px] font-mono text-slate-500">
                        <span>Laravel 11 Auth Guard</span>
                        <span>Dataset: NSL-KDD • RF Engine</span>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-200 dark:border-slate-800/80 bg-white/80 dark:bg-soc-950/80 py-4 text-center text-xs text-slate-500 transition-colors relative z-10">
        <div class="max-w-6xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
            <span>AI Security Analytics SOC Prototype • Keamanan Sistem Informasi</span>
            <span class="font-mono text-[11px]">Protected by Session & RBAC Middleware</span>
        </div>
    </footer>
</body>
</html>
