@extends('layouts.app')

@section('title', 'Manajemen Model & Pengaturan Ambang')

@section('content')
<div class="space-y-6 sm:space-y-8" x-data="{ thresholdVal: {{ $threshold }} }">
    
    <!-- Top Header -->
    <div class="mac-card relative overflow-hidden">
        <div class="tools justify-between">
            <div class="flex items-center">
                <div class="circle"><span class="red box"></span></div>
                <div class="circle"><span class="yellow box"></span></div>
                <div class="circle"><span class="green box"></span></div>
                <span class="ml-2 text-[11px] font-mono text-slate-500 dark:text-slate-400">settings://operational-config.sh</span>
            </div>
            <span class="text-[10px] font-mono px-2.5 py-0.5 rounded-full bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20">CONFIG CONTROL</span>
        </div>
        <div class="card__content p-6 sm:p-8">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-600 dark:text-amber-400 text-xs font-semibold mb-2">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span> Operational Configuration
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight">Manajemen Model & Ambang Batas (Threshold)</h1>
            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1 max-w-2xl leading-relaxed">
                Sesuaikan sensitivitas pendeteksian serangan (*false alarm vs missed detection*) dan pantau status kesehatan seluruh container microservices.
            </p>
        </div>
    </div>

    <!-- Interactive Threshold Configuration Card -->
    <div class="card p-6 sm:p-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-black/5 dark:border-white/10 pb-6">
            <div>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    Ambang Batas Keputusan Deteksi (Decision Threshold)
                </h2>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 max-w-xl">
                    Koneksi dengan probabilitas serangan <strong>≥ Ambang Batas</strong> akan otomatis diklasifikasikan sebagai <strong>Serangan/Anomali</strong> dan memicu pembuatan tiket Alert.
                </p>
            </div>
            <div class="p-4 rounded-2xl bg-black/5 dark:bg-soc-950 border border-black/5 dark:border-white/10 flex items-center gap-3 shrink-0 self-start sm:self-auto shadow-sm">
                <span class="text-xs text-slate-500 dark:text-slate-400 font-semibold uppercase">Ambang Aktif:</span>
                <span class="text-3xl font-black font-mono text-amber-600 dark:text-amber-400" x-text="thresholdVal"></span>
            </div>
        </div>

        <form action="{{ route('settings.threshold') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Slider Container -->
            <div class="space-y-3">
                <div class="flex items-center justify-between text-xs font-semibold">
                    <span class="text-rose-600 dark:text-rose-400">Sangat Sensitif (0.10)</span>
                    <span class="text-slate-600 dark:text-slate-400">Seimbang (0.50 Rekomendasi)</span>
                    <span class="text-sky-600 dark:text-sky-400">Sangat Konservatif (0.90)</span>
                </div>

                <input type="range" name="threshold" min="0.1" max="0.9" step="0.05" x-model="thresholdVal"
                    {{ auth()->user()->isAdmin() ? '' : 'disabled' }}
                    class="w-full h-3 bg-slate-200 dark:bg-soc-950 rounded-2xl appearance-none {{ auth()->user()->isAdmin() ? 'cursor-pointer' : 'cursor-not-allowed opacity-60' }} accent-amber-500 transition border border-slate-300 dark:border-slate-800">

                <div class="flex items-center justify-between text-[11px] text-slate-500">
                    <span>Banyak alert alarm (menangkap serangan samar)</span>
                    <span>Hanya membunyikan alarm pada serangan pasti</span>
                </div>
            </div>

            <!-- Submit Button & Audit Info -->
            <div class="pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-black/5 dark:border-white/10">
                <div class="text-xs text-slate-600 dark:text-slate-400 space-y-1">
                    <div>
                        <span class="font-semibold text-slate-900 dark:text-white">Audit Terakhir:</span>
                        @if(isset($thresholdSetting) && $thresholdSetting->updater)
                            Diubah oleh <strong class="text-amber-600 dark:text-amber-400">{{ $thresholdSetting->updater->name }}</strong> ({{ $thresholdSetting->updated_at->format('d M Y H:i') }})
                        @else
                            Konfigurasi default sistem
                        @endif
                    </div>
                </div>
                @if(auth()->user()->isAdmin())
                    <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-2xl bg-amber-500 hover:bg-amber-400 text-slate-900 font-black text-sm shadow-xl shadow-amber-500/25 transition">
                        Simpan Perubahan Threshold
                    </button>
                @else
                    <div class="px-4 py-2.5 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-700 dark:text-amber-300 text-xs font-mono font-semibold">
                        Terkunci: Hanya Lead SOC (Admin) yang dapat mengubah threshold
                    </div>
                @endif
            </div>
        </form>
    </div>

    <!-- System Architecture & Pipeline Info Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Containers Architecture Status -->
        <div class="card p-6 sm:p-8 space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-black/5 dark:border-white/10">
                <h2 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Status Topologi Docker Microservices
                </h2>
                <span class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">COMPOSE UP</span>
            </div>
                
                <div class="space-y-3 text-xs">
                    <!-- Nginx -->
                    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-soc-950 border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-bold font-mono text-[11px]">
                                NGX
                            </div>
                            <div>
                                <span class="font-bold text-slate-900 dark:text-white block">Nginx Web Reverse Proxy</span>
                                <span class="text-slate-500 text-[11px]">Port: 8080 • security_nginx</span>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/30">Up / Healthy</span>
                    </div>

                    <!-- Laravel App -->
                    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-soc-950 border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center font-bold font-mono text-[11px]">
                                APP
                            </div>
                            <div>
                                <span class="font-bold text-slate-900 dark:text-white block">Laravel 11 Application</span>
                                <span class="text-slate-500 text-[11px]">PHP 8.3 FPM • security_laravel_app</span>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/30">Up / Healthy</span>
                    </div>

                    <!-- ML Engine -->
                    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-soc-950 border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-sky-500/10 text-sky-600 dark:text-sky-400 flex items-center justify-center font-bold font-mono text-[11px]">
                                ML
                            </div>
                            <div>
                                <span class="font-bold text-slate-900 dark:text-white block">Python ML Inference Engine</span>
                                <span class="text-slate-500 text-[11px]">Port: 5001 • security_ml_service</span>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ ($health['status'] ?? '') == 'healthy' ? 'bg-emerald-100 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/30' : 'bg-rose-100 dark:bg-rose-500/15 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-rose-500/30' }}">
                            {{ ($health['status'] ?? '') == 'healthy' ? 'Up / Online' : 'Offline' }}
                        </span>
                    </div>

                    <!-- MySQL -->
                    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-soc-950 border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center font-bold font-mono text-[11px]">
                                SQL
                            </div>
                            <div>
                                <span class="font-bold text-slate-900 dark:text-white block">MySQL 8.0 Database</span>
                                <span class="text-slate-500 text-[11px]">Host Port: 3307 • security_mysql</span>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/30">Up / Healthy</span>
                    </div>

                    <!-- phpMyAdmin Web GUI -->
                    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-soc-950 border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-orange-500/10 text-orange-600 dark:text-orange-400 flex items-center justify-center font-bold font-mono text-[11px]">
                                PMA
                            </div>
                            <div>
                                <span class="font-bold text-slate-900 dark:text-white block">phpMyAdmin Database GUI</span>
                                <span class="text-slate-500 text-[11px]">Port: 8081 • security_phpmyadmin</span>
                            </div>
                        </div>
                        <a href="http://localhost:8081" target="_blank" class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-orange-100 dark:bg-orange-500/15 text-orange-700 dark:text-orange-400 border border-orange-200 dark:border-orange-500/30 hover:underline">Buka Web GUI →</a>
                    </div>
                </div>
        </div>

        <!-- ML Model Metadata -->
        <div class="card p-6 sm:p-8 space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-black/5 dark:border-white/10">
                <h2 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-sky-500"></span> Metadata Pipeline Machine Learning
                </h2>
                <span class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-sky-500/10 text-sky-600 dark:text-sky-400 border border-sky-500/20">INFO</span>
            </div>

                <div class="divide-y divide-slate-200 dark:divide-slate-800 text-xs">
                    <div class="py-3 flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">File Serialisasi Pipeline:</span>
                        <span class="font-mono text-sky-600 dark:text-sky-400 font-bold">rf_pipeline.pkl (221 KB)</span>
                    </div>
                    <div class="py-3 flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Nama Model:</span>
                        <span class="font-mono text-slate-900 dark:text-white">{{ $modelInfo['model_name'] ?? 'RandomForest_NSL_KDD' }}</span>
                    </div>
                    <div class="py-3 flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Waktu Training Selesai:</span>
                        <span class="font-mono text-slate-600 dark:text-slate-300">{{ $modelInfo['trained_at'] ?? '2026-11-01' }}</span>
                    </div>
                    <div class="py-3 flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Ukuran Sampel Latih:</span>
                        <span class="font-mono text-emerald-600 dark:text-emerald-400 font-bold">{{ number_format($modelInfo['train_samples'] ?? 25192) }} baris data</span>
                    </div>
                    <div class="py-3 flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Engine Inferensi:</span>
                        <span class="font-mono text-purple-600 dark:text-purple-400">scikit-learn 1.3+ & Flask</span>
                    </div>
                </div>
        </div>
    </div>

    <!-- SOC Personnel & Role-Based Access Control (RBAC) Card -->
    <div class="card p-6 sm:p-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-black/5 dark:border-white/10">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span> Kontrol Akses & Personel SOC (RBAC)
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                    Daftar akun yang berwenang mengakses console SOC. <strong>Lead SOC (Admin)</strong> berhak mengelola ambang batas &amp; log alert, sementara <strong>SOC Analyst</strong> bertugas memantau &amp; menyelidiki insiden.
                </p>
            </div>
            <span class="text-[10px] font-mono px-2.5 py-1 rounded-full bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-500/20 self-start sm:self-auto">
                {{ $socUsers->count() }} PERSONEL AKTIF
            </span>
        </div>

        <div class="grid grid-cols-1 {{ auth()->user()->isAdmin() ? 'lg:grid-cols-12' : '' }} gap-6">
            <!-- Users Table -->
            <div class="{{ auth()->user()->isAdmin() ? 'lg:col-span-7' : '' }} overflow-x-auto rounded-2xl border border-black/5 dark:border-white/10">
                <table class="w-full text-left text-xs text-slate-700 dark:text-slate-300">
                    <thead class="bg-slate-100/90 dark:bg-soc-950/80 text-[11px] uppercase text-slate-600 dark:text-slate-400 border-b border-slate-200 dark:border-slate-800 font-bold">
                        <tr>
                            <th class="px-4 py-3">Nama Personel</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Peran (Role)</th>
                            @if(auth()->user()->isAdmin())
                                <th class="px-4 py-3 text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800/60">
                        @foreach($socUsers as $socUser)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30">
                                <td class="px-4 py-3 font-bold text-slate-900 dark:text-white">
                                    {{ $socUser->name }}
                                    @if($socUser->id === auth()->id())
                                        <span class="ml-1 text-[10px] font-mono text-emerald-600 dark:text-emerald-400">(Anda)</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-mono text-slate-500 dark:text-slate-400">{{ $socUser->email }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $socUser->isAdmin() ? 'bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/30' : 'bg-sky-500/15 text-sky-700 dark:text-sky-300 border border-sky-500/30' }}">
                                        {{ $socUser->roleLabel() }}
                                    </span>
                                </td>
                                @if(auth()->user()->isAdmin())
                                    <td class="px-4 py-3 text-right">
                                        @if($socUser->id !== auth()->id())
                                            <form action="{{ route('users.destroy', $socUser) }}" method="POST" class="inline" onsubmit="return confirm('Cabut akses akun {{ $socUser->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 dark:bg-rose-500/15 hover:bg-rose-100 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-500/30 text-[11px] font-semibold transition">
                                                    Cabut Akses
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-[11px] font-mono text-slate-400">Aktif</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(auth()->user()->isAdmin())
            <!-- Add New SOC Account Form (Lead SOC Only) -->
            <div class="lg:col-span-5 p-5 rounded-2xl bg-slate-50 dark:bg-soc-950/70 border border-slate-200 dark:border-slate-800 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800 dark:text-slate-200">
                    Tambah Personel SOC Baru
                </h3>
                <form action="{{ route('users.store') }}" method="POST" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-semibold text-slate-600 dark:text-slate-400 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" required placeholder="Misal: Markus Edison Silalahi"
                            class="soc-input w-full border rounded-xl px-3 py-2 focus:outline-none focus:border-sky-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-600 dark:text-slate-400 mb-1">Email SOC</label>
                        <input type="email" name="email" required placeholder="markus@soc.local"
                            class="soc-input w-full border rounded-xl px-3 py-2 font-mono focus:outline-none focus:border-sky-500">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-600 dark:text-slate-400 mb-1">Kata Sandi</label>
                            <input type="password" name="password" required minlength="6" placeholder="Min. 6 karakter"
                                class="soc-input w-full border rounded-xl px-3 py-2 font-mono focus:outline-none focus:border-sky-500">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-600 dark:text-slate-400 mb-1">Role Akses</label>
                            <select name="role" class="soc-input w-full border rounded-xl px-3 py-2 focus:outline-none focus:border-sky-500">
                                <option value="soc_analyst">SOC Analyst</option>
                                <option value="admin">Lead SOC (Admin)</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold shadow-md transition">
                        + Daftarkan Akun Personel
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
