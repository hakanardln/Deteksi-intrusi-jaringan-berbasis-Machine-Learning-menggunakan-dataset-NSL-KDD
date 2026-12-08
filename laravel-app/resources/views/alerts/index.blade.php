@extends('layouts.app')

@section('title', 'Riwayat Alert Keamanan')

@section('content')
<div class="space-y-6" x-data="{ selectedAlert: null, showModal: false }">
    
    <!-- Top Header Card -->
    <div class="mac-card">
        <div class="tools justify-between">
            <div class="flex items-center">
                <div class="circle"><span class="red box"></span></div>
                <div class="circle"><span class="yellow box"></span></div>
                <div class="circle"><span class="green box"></span></div>
                <span class="ml-2 text-[11px] font-mono text-slate-500 dark:text-slate-400">threats://intel-log-history</span>
            </div>
            @if(auth()->user()->isAdmin())
                <form action="{{ route('alerts.clear') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus SEMUA catatan alert?')">
                    @csrf
                    <button type="submit" class="px-3 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 dark:bg-rose-500/15 dark:hover:bg-rose-500/25 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-500/30 text-[11px] font-bold transition flex items-center gap-1.5 shadow-sm">
                        Bersihkan Semua
                    </button>
                </form>
            @else
                <span class="px-2.5 py-1 rounded-lg bg-slate-200/70 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-mono font-bold" title="Penghapusan log hanya diizinkan untuk Lead SOC (Admin)">
                    FORENSIC LOG PROTECTED
                </span>
            @endif
        </div>

        <div class="card__content p-6 sm:p-8">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-rose-500/10 border border-rose-500/20 text-rose-600 dark:text-rose-400 text-xs font-semibold mb-2">
                <span class="w-2 h-2 rounded-full bg-rose-500"></span> Threat Intelligence Logs
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight">Riwayat Alert Intrusi Jaringan</h1>
            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1 max-w-xl">
                Catatan komprehensif seluruh aktivitas anomali yang berhasil diidentifikasi oleh sistem beserta detail metrik investigasinya.
            </p>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="card p-5 sm:p-6">
        <form method="GET" action="{{ route('alerts.index') }}" class="flex flex-wrap items-center gap-3 sm:gap-4 text-xs">
            <div class="flex items-center gap-2 text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">
                Filter:
            </div>
            
            <!-- Severity -->
            <div class="grow sm:grow-0">
                <select name="severity" onchange="this.form.submit()" class="soc-input w-full border rounded-xl px-3.5 py-2 focus:outline-none focus:border-sky-500 transition">
                    <option value="">Semua Tingkat Keparahan</option>
                    <option value="Critical" {{ request('severity') == 'Critical' ? 'selected' : '' }}>Critical</option>
                    <option value="High" {{ request('severity') == 'High' ? 'selected' : '' }}>High</option>
                    <option value="Medium" {{ request('severity') == 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="Low" {{ request('severity') == 'Low' ? 'selected' : '' }}>Low</option>
                </select>
            </div>

            <!-- Category -->
            <div class="grow sm:grow-0">
                <select name="category" onchange="this.form.submit()" class="soc-input w-full border rounded-xl px-3.5 py-2 focus:outline-none focus:border-sky-500 transition">
                    <option value="">Semua Kategori</option>
                    <option value="DoS" {{ request('category') == 'DoS' ? 'selected' : '' }}>DoS (Denial of Service)</option>
                    <option value="Probe" {{ request('category') == 'Probe' ? 'selected' : '' }}>Probe (Scanning / Surveillance)</option>
                    <option value="R2L" {{ request('category') == 'R2L' ? 'selected' : '' }}>R2L (Remote to Local)</option>
                    <option value="U2R" {{ request('category') == 'U2R' ? 'selected' : '' }}>U2R (User to Root)</option>
                </select>
            </div>

            <!-- Status -->
            <div class="grow sm:grow-0">
                <select name="status" onchange="this.form.submit()" class="soc-input w-full border rounded-xl px-3.5 py-2 focus:outline-none focus:border-sky-500 transition">
                    <option value="">Semua Status Investigasi</option>
                    <option value="New" {{ request('status') == 'New' ? 'selected' : '' }}>New</option>
                    <option value="Investigating" {{ request('status') == 'Investigating' ? 'selected' : '' }}>Investigating</option>
                    <option value="Resolved" {{ request('status') == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                </select>
            </div>

            @if(request()->hasAny(['severity', 'category', 'status']))
                <a href="{{ route('alerts.index') }}" class="px-3 py-2 rounded-xl text-sky-600 dark:text-sky-400 hover:underline font-semibold transition">
                    Reset Filter
                </a>
            @endif
        </form>
    </div>

    <!-- Table Card -->
    <div class="card p-6 sm:p-7">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-base font-bold text-slate-900 dark:text-white">Daftar Log Insiden Keamanan</h2>
            <span class="text-xs font-mono text-slate-500 dark:text-slate-400">Total: {{ $alerts->total() }} alerts</span>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-black/5 dark:border-white/5">
            <table class="w-full text-left text-sm text-slate-700 dark:text-slate-300">
                <thead class="bg-black/5 dark:bg-soc-950/80 text-[11px] uppercase text-slate-600 dark:text-slate-400 border-b border-slate-200 dark:border-slate-800 font-bold tracking-wider">
                    <tr>
                        <th class="px-5 py-4">Kode Alert</th>
                        <th class="px-5 py-4">Waktu</th>
                        <th class="px-5 py-4">Kategori</th>
                        <th class="px-5 py-4">Tipe Serangan</th>
                        <th class="px-5 py-4">Severity</th>
                        <th class="px-5 py-4">Probabilitas</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Analis</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800/60 font-mono text-xs">
                    @forelse($alerts as $alert)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition">
                            <td class="px-5 py-4 font-bold text-slate-900 dark:text-white whitespace-nowrap">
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
                                <form action="{{ route('alerts.update', $alert) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="soc-input border rounded-lg px-2.5 py-1 text-xs focus:outline-none focus:border-sky-500 cursor-pointer">
                                        <option value="New" {{ $alert->status == 'New' ? 'selected' : '' }}>New</option>
                                        <option value="Investigating" {{ $alert->status == 'Investigating' ? 'selected' : '' }}>Investigating</option>
                                        <option value="Resolved" {{ $alert->status == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                                    </select>
                                </form>
                            </td>
                            <td class="px-5 py-4 font-sans text-xs whitespace-nowrap">
                                @if($alert->analyst)
                                    <span class="px-2 py-0.5 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-semibold border border-slate-200 dark:border-slate-700">
                                        {{ $alert->analyst->name }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic">Menunggu Analis</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right font-sans whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" @click="selectedAlert = {{ json_encode($alert) }}; showModal = true" class="px-2.5 py-1 rounded-lg bg-sky-50 dark:bg-sky-500/15 hover:bg-sky-100 dark:hover:bg-sky-500/25 text-sky-700 dark:text-sky-400 border border-sky-200 dark:border-sky-500/30 text-xs font-semibold transition">
                                        Detail
                                    </button>
                                    @if(auth()->user()->isAdmin())
                                        <form action="{{ route('alerts.destroy', $alert) }}" method="POST" class="inline" onsubmit="return confirm('Hapus alert ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 dark:bg-rose-500/15 hover:bg-rose-100 dark:hover:bg-rose-500/25 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-rose-500/30 text-xs font-semibold transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center text-slate-500 font-sans">
                                Tidak ada log alert yang cocok dengan kriteria filter saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($alerts->hasPages())
            <div class="p-4 border-t border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-soc-900/60">
                {{ $alerts->links() }}
            </div>
        @endif
    </div>

    <!-- Alert Detail Modal Card -->
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" @click.self="showModal = false">
        <div class="card max-w-2xl w-full max-h-[90vh] overflow-y-auto space-y-6 shadow-2xl p-6 sm:p-8" x-show="showModal" x-transition>
            
            <div class="flex items-center justify-between pb-4 border-b border-black/5 dark:border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center font-bold text-base">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Detail Alert Investigasi</h2>
                        <span class="text-xs font-mono text-sky-600 dark:text-sky-400" x-text="selectedAlert?.alert_code"></span>
                    </div>
                </div>
                <button @click="showModal = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-white text-base font-mono">✕</button>
            </div>

            <div class="space-y-6">

                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-soc-950 border border-slate-200 dark:border-slate-800">
                        <span class="text-slate-500 block mb-1">Kategori Serangan</span>
                        <span class="font-bold text-rose-600 dark:text-rose-400 text-sm" x-text="selectedAlert?.category"></span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-soc-950 border border-slate-200 dark:border-slate-800">
                        <span class="text-slate-500 block mb-1">Tingkat Keparahan (Severity)</span>
                        <span class="font-bold text-amber-600 dark:text-amber-400 text-sm" x-text="selectedAlert?.severity"></span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-soc-950 border border-slate-200 dark:border-slate-800">
                        <span class="text-slate-500 block mb-1">Protokol / Service</span>
                        <span class="font-mono text-slate-900 dark:text-white text-sm" x-text="(selectedAlert?.protocol_type || 'N/A') + ' / ' + (selectedAlert?.service || 'N/A')"></span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-soc-950 border border-slate-200 dark:border-slate-800">
                        <span class="text-slate-500 block mb-1">Probabilitas Serangan</span>
                        <span class="font-mono text-rose-600 dark:text-rose-400 text-sm" x-text="(Math.round(selectedAlert?.attack_prob * 1000) / 10) + '%'"></span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-soc-950 border border-slate-200 dark:border-slate-800">
                        <span class="text-slate-500 block mb-1">Dipindai / Diunggah Oleh</span>
                        <span class="font-semibold text-slate-900 dark:text-white text-sm" x-text="selectedAlert?.prediction_log?.user?.name || 'Sistem'"></span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-soc-950 border border-slate-200 dark:border-slate-800">
                        <span class="text-slate-500 block mb-1">Ditangani Oleh (PIC)</span>
                        <span class="font-semibold text-sky-600 dark:text-sky-400 text-sm" x-text="selectedAlert?.analyst?.name || 'Belum Ditugaskan'"></span>
                    </div>
                </div>

                <!-- Investigation Form with Analyst Audit Trail -->
                <form x-bind:action="'/alerts/' + selectedAlert?.id" method="POST" class="p-4 rounded-2xl bg-slate-50 dark:bg-soc-950 border border-slate-200 dark:border-slate-800 text-xs space-y-3">
                    @csrf
                    @method('PATCH')
                    <div class="flex items-center justify-between">
                        <span class="text-slate-700 dark:text-slate-300 font-bold uppercase">Tindak Lanjut & Catatan Analis ({{ auth()->user()->name }})</span>
                        <select name="status" class="soc-input border rounded-lg px-2.5 py-1 text-xs font-semibold focus:outline-none focus:border-sky-500"
                            x-bind:value="selectedAlert?.status">
                            <option value="New">New</option>
                            <option value="Investigating">Investigating</option>
                            <option value="Resolved">Resolved</option>
                        </select>
                    </div>
                    <textarea name="analyst_notes" rows="3" x-bind:value="selectedAlert?.analyst_notes || ''"
                        placeholder="Tuliskan hasil investigasi atau tindakan mitigasi atas insiden ini..."
                        class="soc-input w-full border rounded-xl p-3 text-xs focus:outline-none focus:border-sky-500"></textarea>
                    <div class="flex items-center justify-end gap-2 pt-1">
                        <button type="button" @click="showModal = false" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-900 dark:text-white text-xs font-bold transition">
                            Tutup
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-sky-500 hover:bg-sky-400 text-white text-xs font-bold shadow-md transition">
                            Simpan Investigasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
