@extends('layouts.app')

@section('title', 'SOC Dashboard')

@section('content')
<div class="space-y-6 sm:space-y-8">
    
    <!-- Top Hero Banner Card -->
    <div class="mac-card relative overflow-hidden">
        <div class="tools justify-between">
            <div class="flex items-center">
                <div class="circle"><span class="red box"></span></div>
                <div class="circle"><span class="yellow box"></span></div>
                <div class="circle"><span class="green box"></span></div>
                <span class="ml-2 text-[11px] font-mono text-slate-500 dark:text-slate-400">terminal://soc-overview.sh</span>
            </div>
            <span class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">LIVE MONITORING</span>
        </div>
        
        <div class="card__content p-6 sm:p-8 relative">
            <div class="absolute -right-16 -top-16 w-64 h-64 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -left-16 -bottom-16 w-64 h-64 bg-purple-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-2">
                    <div class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-600 dark:text-sky-400 text-xs font-semibold">
                        <!-- Spinner Box Neon Circle Loader (Uiverse / Styled Component) -->
                        <div class="spinner-box">
                            <div class="circle-border">
                                <div class="circle-core"></div>
                            </div>
                        </div>
                        Active Intrusion Defense
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight">
                        <span class="btn-shine">Security Operations Center (SOC) Dashboard</span>
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-2xl leading-relaxed">
                        Sistem pemantauan anomali jaringan secara real-time berbasis pipeline Machine Learning <strong>Random Forest</strong> pada dataset <strong>NSL-KDD</strong>.
                    </p>
                    @auth
                    <div class="pt-1 flex flex-wrap items-center gap-2 text-[11px] font-mono">
                        <span class="px-2.5 py-1 rounded-full bg-slate-100 dark:bg-soc-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300">
                            Personel Aktif: <strong>{{ auth()->user()->name }}</strong>
                        </span>
                        <span class="px-2.5 py-1 rounded-full {{ auth()->user()->isAdmin() ? 'bg-amber-500/10 text-amber-700 dark:text-amber-300 border border-amber-500/30' : 'bg-sky-500/10 text-sky-700 dark:text-sky-300 border border-sky-500/30' }}">
                            Role: {{ auth()->user()->roleLabel() }}
                        </span>
                    </div>
                    @endauth
                </div>

                <!-- Quick Action Buttons -->
                <div class="flex flex-wrap items-center gap-3">
                    <!-- Glowing Box Action Button (Uiverse / Styled Component) -->
                    <a href="{{ route('predictions.index') }}" class="glowing-box glowing-box-active" style="--animation-speed: 2s;">
                        <div class="glowing-box-animations">
                            <div class="glowing-box-glow"></div>
                            <div class="glowing-box-stars-masker">
                                <div class="glowing-box-stars"></div>
                            </div>
                        </div>
                        <div class="glowing-box-borders-masker">
                            <div class="glowing-box-borders"></div>
                        </div>
                        <div class="glowing-box-button">
                            <span class="glowing-span">Uji Prediksi Koneksi</span>
                        </div>
                    </a>
                    <!-- Glowing Box Action Button for Kelola Alert -->
                    <a href="{{ route('alerts.index') }}" class="glowing-box glowing-box-active" style="--animation-speed: 2s;">
                        <div class="glowing-box-animations">
                            <div class="glowing-box-glow"></div>
                            <div class="glowing-box-stars-masker">
                                <div class="glowing-box-stars"></div>
                            </div>
                        </div>
                        <div class="glowing-box-borders-masker">
                            <div class="glowing-box-borders"></div>
                        </div>
                        <div class="glowing-box-button">
                            <span class="glowing-span">Kelola Alert</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 4 Main Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Total Dianalisis -->
        <div class="card p-6">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Koneksi</span>
                <div class="w-9 h-9 rounded-2xl bg-sky-500/15 text-sky-600 dark:text-sky-400 flex items-center justify-center font-bold text-base shadow-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-3xl sm:text-4xl font-black text-slate-900 dark:text-white font-mono">{{ number_format($totalAnalyzed) }}</span>
                <span class="text-xs text-slate-500 font-medium">paket</span>
            </div>
            <div class="mt-3 text-xs text-sky-600 dark:text-sky-400 font-medium flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                Tersimpan di MySQL
            </div>
        </div>

        <!-- Serangan Terdeteksi -->
        <div class="card p-6">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-rose-600 dark:text-rose-400 uppercase tracking-wider">Serangan Terdeteksi</span>
                <div class="w-9 h-9 rounded-2xl bg-rose-500/15 text-rose-600 dark:text-rose-400 flex items-center justify-center font-bold text-base shadow-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-3xl sm:text-4xl font-black text-rose-600 dark:text-rose-400 font-mono">{{ number_format($totalAttacks) }}</span>
                <span class="text-xs text-slate-500 font-medium">alert</span>
            </div>
            <div class="mt-3 text-xs text-rose-600 dark:text-rose-300 font-medium flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                {{ $totalAnalyzed > 0 ? round(($totalAttacks / $totalAnalyzed) * 100, 1) : 0 }}% lalu lintas
            </div>
        </div>

        <!-- Trafik Normal -->
        <div class="card p-6">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider">Trafik Normal</span>
                <div class="w-9 h-9 rounded-2xl bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-bold text-base shadow-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-3xl sm:text-4xl font-black text-emerald-600 dark:text-emerald-400 font-mono">{{ number_format($totalNormal) }}</span>
                <span class="text-xs text-slate-500 font-medium">koneksi</span>
            </div>
            <div class="mt-3 text-xs text-emerald-600 dark:text-emerald-400 font-medium flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                Lolos verifikasi
            </div>
        </div>

        <!-- Decision Threshold -->
        <div class="card p-6">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-amber-600 dark:text-amber-400 uppercase tracking-wider">Threshold Ambang</span>
                <div class="w-9 h-9 rounded-2xl bg-amber-500/15 text-amber-600 dark:text-amber-400 flex items-center justify-center font-bold text-base shadow-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" /></svg>
                </div>
            </div>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-3xl sm:text-4xl font-black text-amber-600 dark:text-amber-300 font-mono">{{ $threshold }}</span>
                <span class="text-xs text-slate-500 font-medium">confidence</span>
            </div>
            <div class="mt-3 text-xs text-slate-500 dark:text-slate-400 font-medium flex items-center justify-between">
                <span>
                    @if(isset($thresholdSetting) && $thresholdSetting->updater)
                        Oleh: <strong class="text-slate-700 dark:text-slate-300">{{ $thresholdSetting->updater->name }}</strong>
                    @else
                        Sensitivitas Model
                    @endif
                </span>
                <a href="{{ route('models.index') }}" class="text-sky-600 dark:text-sky-400 hover:underline transition font-semibold">
                    {{ auth()->user()?->isAdmin() ? 'Ubah →' : 'Lihat →' }}
                </a>
            </div>
        </div>
    </div>

    <!-- Visual Charts Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Severity Chart -->
        <div class="card p-6 sm:p-7">
            <div class="mb-4">
                <h2 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    Distribusi Tingkat Keparahan (Severity)
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Pembagian ancaman berdasarkan kategori Critical, High, Medium, Low.</p>
            </div>
            <div class="h-64 relative flex items-center justify-center">
                <canvas id="severityChart"></canvas>
            </div>
        </div>

        <!-- Alert Status Chart -->
        <div class="card p-6 sm:p-7">
            <div class="mb-4">
                <h2 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    Status Investigasi Alert
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Pemantauan progres investigasi tim keamanan (New, Investigating, Resolved).</p>
            </div>
            <div class="h-64 relative flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Alerts Table (Fully Responsive) -->
    <div class="card p-6 sm:p-7">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Riwayat Deteksi Ancaman Terbaru</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Catatan log real-time paket koneksi jaringan</p>
            </div>
            <a href="{{ route('alerts.index') }}" class="text-xs font-semibold text-sky-600 dark:text-sky-400 hover:underline">
                Lihat Semua Alert →
            </a>
        </div>

        <!-- Table Container -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-700 dark:text-slate-300">
                <thead class="bg-slate-100/90 dark:bg-soc-950/80 text-[11px] uppercase text-slate-600 dark:text-slate-400 border-b border-slate-200 dark:border-slate-800 font-bold tracking-wider">
                    <tr>
                        <th class="px-5 py-3.5">Kode Alert</th>
                        <th class="px-5 py-3.5">Waktu</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Tipe Serangan</th>
                        <th class="px-5 py-3.5">Severity</th>
                        <th class="px-5 py-3.5">Probabilitas</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Analis</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800/60 font-mono text-xs">
                    @forelse($recentAlerts as $alert)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition">
                            <td class="px-5 py-4 font-bold text-slate-900 dark:text-white">
                                <span class="text-sky-600 dark:text-sky-400">{{ $alert->alert_code }}</span>
                            </td>
                            <td class="px-5 py-4 text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                {{ $alert->created_at->format('Y-m-d H:i:s') }}
                            </td>
                            <td class="px-5 py-4 font-sans whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-100 dark:bg-rose-500/15 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-500/30">
                                    {{ $alert->category }}
                                </span>
                            </td>
                            <td class="px-5 py-4 font-sans text-slate-800 dark:text-slate-200 font-medium">
                                {{ $alert->specific_type }}
                            </td>
                            <td class="px-5 py-4 font-sans whitespace-nowrap">
                                @if($alert->severity == 'Critical')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 dark:bg-rose-600/20 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-rose-500/40">Critical</span>
                                @elseif($alert->severity == 'High')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 dark:bg-amber-600/20 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-500/40">High</span>
                                @elseif($alert->severity == 'Medium')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-yellow-100 dark:bg-yellow-600/20 text-yellow-700 dark:text-yellow-300 border border-yellow-200 dark:border-yellow-500/40">Medium</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-sky-100 dark:bg-sky-600/20 text-sky-700 dark:text-sky-400 border border-sky-200 dark:border-sky-500/40">Low</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 font-bold text-rose-600 dark:text-rose-400 whitespace-nowrap">
                                {{ round($alert->attack_prob * 100, 1) }}%
                            </td>
                            <td class="px-5 py-4 font-sans whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $alert->status == 'New' ? 'bg-rose-100 dark:bg-rose-500/20 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-500/30' : ($alert->status == 'Investigating' ? 'bg-amber-100 dark:bg-amber-500/20 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-500/30' : 'bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-500/30') }}">
                                    {{ $alert->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 font-sans text-xs whitespace-nowrap">
                                @if($alert->analyst)
                                    <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $alert->analyst->name }}</span>
                                @else
                                    <span class="text-slate-400 italic">Belum ditangani</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-slate-500 font-sans">
                                <div class="max-w-sm mx-auto space-y-3">
                                    <div class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center mx-auto text-slate-400">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                                    </div>
                                    <p class="text-sm font-semibold text-slate-700 dark:text-slate-400">Belum ada alert serangan yang tercatat.</p>
                                    <p class="text-xs text-slate-500">Kunjungi menu <strong>Prediksi Koneksi</strong> untuk mulai menguji paket data simulasi.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    window.initDashboardCharts = function () {
        const sevCanvas = document.getElementById('severityChart');
        const statCanvas = document.getElementById('statusChart');
        if (!sevCanvas || !statCanvas) return;

        // Clean up previous charts if already mounted
        if (window.Chart) {
            const oldSev = Chart.getChart(sevCanvas);
            if (oldSev) oldSev.destroy();
            const oldStat = Chart.getChart(statCanvas);
            if (oldStat) oldStat.destroy();
        }

        const isDark = document.documentElement.classList.contains('dark');
        const textColor = isDark ? '#94A3B8' : '#64748B';
        const borderColor = isDark ? '#0C1120' : '#FFFFFF';

        // Severity Doughnut Chart
        new Chart(sevCanvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Critical', 'High', 'Medium', 'Low'],
                datasets: [{
                    data: [
                        {{ $severityDistribution['Critical'] }},
                        {{ $severityDistribution['High'] }},
                        {{ $severityDistribution['Medium'] }},
                        {{ $severityDistribution['Low'] }}
                    ],
                    backgroundColor: ['#F43F5E', '#F97316', '#FBBF24', '#38BDF8'],
                    borderColor: borderColor,
                    borderWidth: 3,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: textColor,
                            font: { family: 'Inter', size: 12, weight: 600 },
                            padding: 16,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    }
                }
            }
        });

        // Status Bar Chart
        new Chart(statCanvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['New', 'Investigating', 'Resolved'],
                datasets: [{
                    label: 'Jumlah Alert',
                    data: [
                        {{ $statusDistribution['New'] }},
                        {{ $statusDistribution['Investigating'] }},
                        {{ $statusDistribution['Resolved'] }}
                    ],
                    backgroundColor: ['#F43F5E', '#FBBF24', '#10B981'],
                    borderRadius: 10,
                    barThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        ticks: { color: textColor, font: { family: 'JetBrains Mono', size: 11 } },
                        grid: { color: isDark ? 'rgba(34, 46, 78, 0.4)' : 'rgba(226, 232, 240, 0.8)' }
                    },
                    x: {
                        ticks: { color: textColor, font: { family: 'Inter', size: 12, weight: 600 } },
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', window.initDashboardCharts);
    } else {
        window.initDashboardCharts();
    }
    window.addEventListener('soc:page-loaded', window.initDashboardCharts);
</script>
@endsection
