@extends('layouts.app')

@section('title', 'Prediksi Koneksi & Analisis Lalu Lintas')

@section('content')
<div class="space-y-6 sm:space-y-8" x-data="{ activeTab: 'manual', presetToast: '' }">
    
    <!-- Header Card -->
    <div class="mac-card">
        <div class="tools justify-between">
            <div class="flex items-center">
                <div class="circle"><span class="red box"></span></div>
                <div class="circle"><span class="yellow box"></span></div>
                <div class="circle"><span class="green box"></span></div>
                <span class="ml-2 text-[11px] font-mono text-slate-500 dark:text-slate-400">engine://inference-controller</span>
            </div>
            <!-- Tab Switcher -->
            <div class="flex items-center p-1 rounded-xl bg-slate-200/60 dark:bg-soc-950 border border-slate-300 dark:border-slate-800">
                <button @click="activeTab = 'manual'" :class="activeTab === 'manual' ? 'bg-sky-500 text-white shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'" class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                    Manual
                </button>
                <button @click="activeTab = 'batch'" :class="activeTab === 'batch' ? 'bg-sky-500 text-white shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'" class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                    Batch CSV
                </button>
            </div>
        </div>

        <div class="card__content p-6 sm:p-8">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-600 dark:text-indigo-400 text-xs font-semibold mb-2">
                <span class="w-2 h-2 rounded-full bg-indigo-500"></span> Random Forest Engine NSL-KDD
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight">Analisis & Prediksi Koneksi</h1>
            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1 max-w-2xl">
                Lakukan inferensi keamanan jaringan menggunakan model Random Forest. Pilih pengujian manual interaktif atau unggah file CSV batch.
            </p>
        </div>
    </div>

    <!-- Prediction Result Alert (If Just Submitted) -->
    @if(session('prediction_result'))
        @php $res = session('prediction_result'); @endphp
        <div class="card p-6 sm:p-8 border-2 {{ $res['is_attack'] ? 'border-rose-500/60' : 'border-emerald-500/60' }}">
            <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-200 dark:border-slate-800">
                <span class="text-xs font-mono font-bold uppercase tracking-wider {{ $res['is_attack'] ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                    {{ $res['is_attack'] ? 'Hasil Inferensi: Anomali Intrusi' : 'Hasil Inferensi: Trafik Bersih' }}
                </span>
                <span class="text-[10px] font-mono font-bold px-2.5 py-1 rounded-full {{ $res['is_attack'] ? 'bg-rose-500/20 text-rose-400' : 'bg-emerald-500/20 text-emerald-400' }}">
                    {{ round($res['attack_probability'] * 100, 1) }}% ATTACK RISK
                </span>
            </div>

            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="flex items-start gap-4">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center shadow-lg shrink-0 {{ $res['is_attack'] ? 'bg-rose-500/20 text-rose-500 border border-rose-500/30' : 'bg-emerald-500/20 text-emerald-500 border border-emerald-500/30' }}">
                        @if($res['is_attack'])
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        @else
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        @endif
                    </div>
                    <div>
                        <span class="text-xs font-extrabold uppercase tracking-wider {{ $res['is_attack'] ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                            {{ $res['is_attack'] ? 'INTRUSION DETECTED (ALERT GENERATED)' : 'CLEAN TRAFFIC VERIFIED' }}
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white mt-1">
                            {{ $res['is_attack'] ? 'Serangan: ' . $res['category'] : 'Koneksi Normal (Aman)' }}
                        </h2>
                        <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">
                            {{ $res['is_attack'] ? 'Model mendeteksi anomali mencurigakan di atas batas ambang keputusan.' : 'Pola lalu lintas jaringan terverifikasi sebagai koneksi normal.' }}
                        </p>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-white dark:bg-soc-950 border border-slate-200 dark:border-slate-800 flex items-center gap-4 shrink-0 shadow-sm">
                    <div class="text-right">
                        <span class="text-[11px] font-bold uppercase text-slate-500 dark:text-slate-400 block">Tingkat Keyakinan</span>
                        <span class="text-2xl font-black font-mono {{ $res['is_attack'] ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                            {{ round($res['attack_probability'] * 100, 2) }}%
                        </span>
                        <span class="text-[10px] text-slate-400 block">Threshold: {{ $res['threshold'] }}</span>
                    </div>
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center font-bold text-lg {{ $res['is_attack'] ? 'bg-rose-500/10 text-rose-500' : 'bg-emerald-500/10 text-emerald-500' }}">
                        @if($res['is_attack'])
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        @else
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        @endif
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6 pt-6 border-t border-slate-200 dark:border-slate-800 text-xs">
                <div>
                    <span class="text-slate-500 block">Tipe Spesifik:</span>
                    <span class="font-bold text-slate-900 dark:text-white text-sm">{{ $res['specific_type'] }}</span>
                </div>
                <div>
                    <span class="text-slate-500 block">Tingkat Keparahan:</span>
                    <span class="font-bold text-sm {{ $res['severity'] == 'Critical' ? 'text-rose-600 dark:text-rose-400' : ($res['severity'] == 'High' ? 'text-amber-600 dark:text-amber-400' : 'text-sky-600 dark:text-sky-400') }}">
                        {{ $res['severity'] }}
                    </span>
                </div>
                <div>
                    <span class="text-slate-500 block">Waktu Analisis:</span>
                    <span class="font-mono text-slate-700 dark:text-slate-300">{{ $res['timestamp'] }}</span>
                </div>
                <div>
                    <span class="text-slate-500 block">Aksi Sistem:</span>
                    <span class="font-semibold {{ $res['is_attack'] ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                        {{ $res['is_attack'] ? 'Tercatat di Riwayat Alert' : 'Tidak Dibuatkan Tiket' }}
                    </span>
                </div>
            </div>

            @if(!empty($res['top_factors']))
                <div class="mt-4 p-4 rounded-2xl bg-white dark:bg-soc-950 border border-slate-200 dark:border-slate-800">
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider block mb-2">
                        Faktor Utama Pemicu Deteksi (Root Cause):
                    </span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                        @foreach($res['top_factors'] as $factor)
                            <div class="flex items-center gap-2 text-rose-800 dark:text-rose-300 bg-rose-50 dark:bg-rose-950/30 px-3 py-1.5 rounded-lg border border-rose-200 dark:border-rose-500/20">
                                <span>•</span>
                                <span>{{ $factor }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- Batch Results Summary -->
    @if(session('batch_result'))
        @php $batch = session('batch_result'); @endphp
        <div class="card p-6 sm:p-8 border border-sky-500/40 space-y-4">
            <div class="flex items-center justify-between pb-4 border-b border-slate-200 dark:border-slate-800">
                <span class="text-xs font-mono font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider">
                    Ringkasan Hasil Batch CSV
                </span>
                <a href="{{ route('alerts.index') }}" class="text-xs font-semibold text-sky-600 dark:text-sky-400 hover:underline">
                    Buka Riwayat Alert →
                </a>
            </div>
            
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-sky-500/10 text-sky-600 dark:text-sky-400 flex items-center justify-center border border-sky-500/20">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">Hasil Analisis Batch CSV</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Seluruh paket telah diproses dan disimpan ke database.</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-soc-950 border border-slate-200 dark:border-slate-800 text-center">
                    <span class="text-xs text-slate-500 dark:text-slate-400 font-semibold block mb-1">Total Dianalisis</span>
                    <span class="text-3xl font-black text-slate-900 dark:text-white font-mono">{{ number_format($batch['total']) }}</span>
                </div>
                <div class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-500/30 text-center">
                    <span class="text-xs text-rose-600 dark:text-rose-400 font-semibold block mb-1">Serangan Terdeteksi</span>
                    <span class="text-3xl font-black text-rose-600 dark:text-rose-400 font-mono">{{ number_format($batch['attacks']) }}</span>
                </div>
                <div class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-500/30 text-center">
                    <span class="text-xs text-emerald-600 dark:text-emerald-400 font-semibold block mb-1">Trafik Normal</span>
                    <span class="text-3xl font-black text-emerald-600 dark:text-emerald-400 font-mono">{{ number_format($batch['normals']) }}</span>
                </div>
            </div>
        </div>
    @endif

    <!-- Tab 1: Manual Input Form -->
    <div x-show="activeTab === 'manual'" x-transition class="space-y-6">
        
        <!-- Quick Preset Chips Bar Card -->
        <div class="card p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider">Preset Cepat:</span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" @click="fillNormal(); presetToast = 'Preset Normal dimuat'" class="px-3 py-1.5 rounded-xl bg-emerald-50 dark:bg-emerald-500/15 hover:bg-emerald-100 dark:hover:bg-emerald-500/25 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-500/30 text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Normal HTTP
                </button>
                <button type="button" @click="fillDosNeptune(); presetToast = 'Preset DoS (Neptune) dimuat'" class="px-3 py-1.5 rounded-xl bg-rose-50 dark:bg-rose-500/15 hover:bg-rose-100 dark:hover:bg-rose-500/25 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-500/30 text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> DoS (Neptune)
                </button>
                <button type="button" @click="fillProbe(); presetToast = 'Preset Probe dimuat'" class="px-3 py-1.5 rounded-xl bg-amber-50 dark:bg-amber-500/15 hover:bg-amber-100 dark:hover:bg-amber-500/25 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-500/30 text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Probe / Portscan
                </button>
                <button type="button" @click="fillR2L(); presetToast = 'Preset R2L (Brute Force) dimuat'" class="px-3 py-1.5 rounded-xl bg-purple-50 dark:bg-purple-500/15 hover:bg-purple-100 dark:hover:bg-purple-500/25 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-500/30 text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span> R2L (Brute Force)
                </button>
                <button type="button" @click="fillU2R(); presetToast = 'Preset U2R (Rootkit) dimuat'" class="px-3 py-1.5 rounded-xl bg-red-50 dark:bg-red-500/15 hover:bg-red-100 dark:hover:bg-red-500/25 text-red-700 dark:text-red-300 border border-red-200 dark:border-red-500/30 text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> U2R (Buffer Overflow)
                </button>
            </div>
        </div>

        <!-- Form Card -->
        <div class="card p-6 sm:p-8">
            <form action="{{ route('predictions.predict') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Section 1: Basic Identifiers -->
                    <div>
                        <h2 class="text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <span class="w-5 h-5 rounded-lg bg-sky-500/10 text-sky-600 dark:text-sky-400 flex items-center justify-center font-mono text-[11px] font-bold border border-sky-500/20">1</span> Parameter Dasar Koneksi
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Duration (detik)</label>
                                <input type="number" step="any" name="duration" id="duration" value="0" required class="soc-input w-full border rounded-xl px-3.5 py-2.5 text-xs sm:text-sm font-mono focus:border-sky-500 focus:outline-none transition">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Protocol Type</label>
                                <select name="protocol_type" id="protocol_type" class="soc-input w-full border rounded-xl px-3.5 py-2.5 text-xs sm:text-sm font-mono focus:border-sky-500 focus:outline-none transition">
                                    <option value="tcp">tcp</option>
                                    <option value="udp">udp</option>
                                    <option value="icmp">icmp</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Service</label>
                                <input type="text" name="service" id="service" value="http" required class="soc-input w-full border rounded-xl px-3.5 py-2.5 text-xs sm:text-sm font-mono focus:border-sky-500 focus:outline-none transition">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">TCP Flag</label>
                                <select name="flag" id="flag" class="soc-input w-full border rounded-xl px-3.5 py-2.5 text-xs sm:text-sm font-mono focus:border-sky-500 focus:outline-none transition">
                                    <option value="SF">SF (Normal Established)</option>
                                    <option value="S0">S0 (SYN Error / DoS)</option>
                                    <option value="REJ">REJ (Rejected Connection)</option>
                                    <option value="RSTO">RSTO (Reset Origin)</option>
                                    <option value="RSTR">RSTR (Reset Responsive)</option>
                                    <option value="S1">S1</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Data Volume -->
                    <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
                        <h2 class="text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <span class="w-5 h-5 rounded-lg bg-sky-500/10 text-sky-600 dark:text-sky-400 flex items-center justify-center font-mono text-[11px] font-bold border border-sky-500/20">2</span> Volume Transfer Data (Bytes)
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Source Bytes (src_bytes)</label>
                                <input type="number" step="any" name="src_bytes" id="src_bytes" value="250" required class="soc-input w-full border rounded-xl px-3.5 py-2.5 text-xs sm:text-sm font-mono focus:border-sky-500 focus:outline-none transition">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Destination Bytes (dst_bytes)</label>
                                <input type="number" step="any" name="dst_bytes" id="dst_bytes" value="4500" required class="soc-input w-full border rounded-xl px-3.5 py-2.5 text-xs sm:text-sm font-mono focus:border-sky-500 focus:outline-none transition">
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Traffic & Host Metrics -->
                    <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
                        <h2 class="text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <span class="w-5 h-5 rounded-lg bg-sky-500/10 text-sky-600 dark:text-sky-400 flex items-center justify-center font-mono text-[11px] font-bold border border-sky-500/20">3</span> Statistik Traffic & Keamanan Host
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Count (Koneksi ke Host)</label>
                                <input type="number" step="any" name="count" id="count" value="2" required class="soc-input w-full border rounded-xl px-3.5 py-2.5 text-xs sm:text-sm font-mono focus:border-sky-500 focus:outline-none transition">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">serror_rate (SYN Error %)</label>
                                <input type="number" step="any" name="serror_rate" id="serror_rate" value="0.0" min="0" max="1" required class="soc-input w-full border rounded-xl px-3.5 py-2.5 text-xs sm:text-sm font-mono focus:border-sky-500 focus:outline-none transition">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">logged_in (1 / 0)</label>
                                <select name="logged_in" id="logged_in" class="soc-input w-full border rounded-xl px-3.5 py-2.5 text-xs sm:text-sm font-mono focus:border-sky-500 focus:outline-none transition">
                                    <option value="1">1 (Login Berhasil)</option>
                                    <option value="0">0 (Tidak Login)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Login Gagal (num_failed_logins)</label>
                                <input type="number" step="any" name="num_failed_logins" id="num_failed_logins" value="0" class="soc-input w-full border rounded-xl px-3.5 py-2.5 text-xs sm:text-sm font-mono focus:border-sky-500 focus:outline-none transition">
                            </div>
                        </div>
                    </div>

                    <!-- Action Button -->
                    <div class="pt-6 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end">
                        <button type="submit" class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-gradient-to-r from-sky-500 via-indigo-600 to-purple-600 hover:from-sky-400 hover:to-purple-500 text-white font-bold text-sm shadow-xl shadow-sky-500/25 transition-all flex items-center justify-center gap-2">
                            Analisis Koneksi Sekarang
                        </button>
                    </div>
                </form>
        </div>
    </div>

    <!-- Tab 2: Batch CSV Upload -->
    <div x-show="activeTab === 'batch'" x-cloak x-transition class="space-y-6">
        <div class="card max-w-3xl mx-auto p-6 sm:p-10">
            <div class="text-center space-y-2 mb-8">
                <div class="w-16 h-16 rounded-2xl bg-sky-500/10 text-sky-600 dark:text-sky-400 flex items-center justify-center mx-auto shadow-inner border border-sky-500/20">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">Upload File CSV Dataset</h2>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-md mx-auto">
                    Kirim file CSV berisi puluhan hingga ribuan baris data fitur NSL-KDD untuk dianalisis secara simultan oleh microservice.
                </p>
            </div>

            <form action="{{ route('predictions.csv') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <div class="border-2 border-dashed border-slate-300 dark:border-slate-700 hover:border-sky-500 rounded-3xl p-8 text-center bg-slate-50/50 dark:bg-soc-950/60 hover:bg-white dark:hover:bg-soc-950 transition cursor-pointer">
                        <input type="file" name="csv_file" accept=".csv" required class="block w-full text-xs sm:text-sm text-slate-600 dark:text-slate-400 file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-500 file:text-white hover:file:bg-sky-400 file:cursor-pointer cursor-pointer">
                        <span class="text-xs text-slate-500 block mt-3">Format didukung: <strong>.csv</strong> (Maksimal 20MB)</span>
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-sm shadow-xl shadow-sky-500/20 transition flex items-center justify-center gap-2">
                        Proses Analisis Batch Sekarang
                    </button>
                </form>

                <div class="mt-8 p-4 rounded-2xl bg-slate-50 dark:bg-soc-950 border border-slate-200 dark:border-slate-800 text-xs text-slate-600 dark:text-slate-400">
                    <span class="font-bold text-slate-900 dark:text-white block mb-1">Lokasi Sampel CSV Tersedia:</span>
                    File dataset sampel telah disediakan di folder <code>ml-service/data/</code>:
                    <ul class="list-disc list-inside mt-1 text-sky-600 dark:text-sky-400 font-mono">
                        <li><code>sample_kdd_test.csv</code> (17 baris uji coba cepat)</li>
                        <li><code>KDDTest_sample_100_rows.csv</code> (100 baris uji coba akurasi)</li>
                    </ul>
                </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    window.fillNormal = function() {
        document.getElementById('duration').value = '0';
        document.getElementById('protocol_type').value = 'tcp';
        document.getElementById('service').value = 'http';
        document.getElementById('flag').value = 'SF';
        document.getElementById('src_bytes').value = '235';
        document.getElementById('dst_bytes').value = '4500';
        document.getElementById('count').value = '2';
        document.getElementById('serror_rate').value = '0.0';
        document.getElementById('logged_in').value = '1';
        document.getElementById('num_failed_logins').value = '0';
    };

    window.fillDosNeptune = function() {
        document.getElementById('duration').value = '0';
        document.getElementById('protocol_type').value = 'tcp';
        document.getElementById('service').value = 'private';
        document.getElementById('flag').value = 'S0';
        document.getElementById('src_bytes').value = '0';
        document.getElementById('dst_bytes').value = '0';
        document.getElementById('count').value = '240';
        document.getElementById('serror_rate').value = '1.0';
        document.getElementById('logged_in').value = '0';
        document.getElementById('num_failed_logins').value = '0';
    };

    window.fillProbe = function() {
        document.getElementById('duration').value = '0';
        document.getElementById('protocol_type').value = 'icmp';
        document.getElementById('service').value = 'eco_i';
        document.getElementById('flag').value = 'SF';
        document.getElementById('src_bytes').value = '18';
        document.getElementById('dst_bytes').value = '0';
        document.getElementById('count').value = '150';
        document.getElementById('serror_rate').value = '0.0';
        document.getElementById('logged_in').value = '0';
        document.getElementById('num_failed_logins').value = '0';
    };

    window.fillR2L = function() {
        document.getElementById('duration').value = '1';
        document.getElementById('protocol_type').value = 'tcp';
        document.getElementById('service').value = 'telnet';
        document.getElementById('flag').value = 'SF';
        document.getElementById('src_bytes').value = '145';
        document.getElementById('dst_bytes').value = '320';
        document.getElementById('count').value = '1';
        document.getElementById('serror_rate').value = '0.0';
        document.getElementById('logged_in').value = '0';
        document.getElementById('num_failed_logins').value = '3';
    };

    window.fillU2R = function() {
        document.getElementById('duration').value = '2';
        document.getElementById('protocol_type').value = 'tcp';
        document.getElementById('service').value = 'telnet';
        document.getElementById('flag').value = 'SF';
        document.getElementById('src_bytes').value = '520';
        document.getElementById('dst_bytes').value = '1200';
        document.getElementById('count').value = '1';
        document.getElementById('serror_rate').value = '0.0';
        document.getElementById('logged_in').value = '1';
        document.getElementById('num_failed_logins').value = '0';
    };
</script>
@endsection
