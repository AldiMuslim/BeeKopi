<div>
    <div class="min-h-screen">
        <!-- Unified Top Section (Seamless under transparent navbar) -->
        <div class="relative overflow-hidden border-b border-[#E5B567]/20 px-3.5 sm:px-6 pt-1 pb-4">
            <div class="max-w-7xl mx-auto relative z-10">
                <div class="rounded-2xl p-3.5 sm:p-4 bg-[#2D2019]/35 backdrop-blur-md border border-[#E5B567]/25 shadow-[inset_0_1px_0_rgba(255,244,224,0.08)]">
                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-400/35 text-[9px] font-bold uppercase tracking-widest text-emerald-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        VERIFIKASI SHIFT
                    </span>
                    <h1 class="font-heading text-lg sm:text-2xl font-bold text-[#F8F4EE] tracking-tight mt-1">
                        Verifikasi Laporan Shift Sales
                    </h1>
                    <p class="text-[11px] sm:text-xs text-[#F8F4EE]/75 mt-0.5">
                        Persetujuan rekap omzet, setoran tunai, opname fisik cup, dan bukti QRIS dari armada lapak.
                    </p>
                </div>
            </div>
        </div>

        <div class="p-3.5 sm:p-6 max-w-7xl mx-auto space-y-5">

            <!-- Toast Notification Bridge -->
            <x-flash-toast />

            <!-- Tab Status & Filter Bar -->
            <div class="espresso-card rounded-2xl overflow-hidden">
                <div class="p-4 border-b border-stone-200 dark:border-[#E5B567]/20 flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <!-- Tab Filter Status + Badge Counter -->
                    <div class="flex flex-wrap gap-2 text-xs">
                        <button wire:click="filterTab('pending')"
                            class="px-3 py-2 rounded-xl font-bold transition flex items-center gap-2 {{ $filterStatus === 'pending' ? 'espresso-btn-crimson text-white' : 'espresso-subcard text-stone-600 dark:text-stone-300' }}">
                            <span>Pending</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] tabular-nums {{ $filterStatus === 'pending' ? 'bg-white/20 text-white' : 'bg-amber-500/20 text-amber-700 dark:text-[#E5B567]' }}">
                                {{ $countPending }}
                            </span>
                        </button>

                        <button wire:click="filterTab('approved')"
                            class="px-3 py-2 rounded-xl font-bold transition flex items-center gap-2 {{ $filterStatus === 'approved' ? 'bg-emerald-600 text-white' : 'espresso-subcard text-stone-600 dark:text-stone-300' }}">
                            <span>Disetujui</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] tabular-nums {{ $filterStatus === 'approved' ? 'bg-white/20 text-white' : 'bg-emerald-500/20 text-emerald-700 dark:text-emerald-300' }}">
                                {{ $countApproved }}
                            </span>
                        </button>

                        <button wire:click="filterTab('rejected')"
                            class="px-3 py-2 rounded-xl font-bold transition flex items-center gap-2 {{ $filterStatus === 'rejected' ? 'bg-rose-600 text-white' : 'espresso-subcard text-stone-600 dark:text-stone-300' }}">
                            <span>Ditolak</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] tabular-nums {{ $filterStatus === 'rejected' ? 'bg-white/20 text-white' : 'bg-rose-500/20 text-rose-700 dark:text-rose-300' }}">
                                {{ $countRejected }}
                            </span>
                        </button>
                    </div>

                    <!-- Filter Lapak & Tanggal Shift -->
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <select wire:model.live="filterLapak"
                            class="px-3 py-1.5 border border-stone-200 dark:!border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-[#B91C1C] bg-white dark:!bg-[#140E0B] font-semibold text-stone-800 dark:text-[#F8F4EE]">
                            <option value="">Semua Lapak</option>
                            @foreach ($lapaks as $lpk)
                                <option value="{{ $lpk->id }}">{{ $lpk->nama_lapak }}</option>
                            @endforeach
                        </select>

                        <input type="date" wire:model.live="tanggal_mulai" class="px-2.5 py-1.5 border border-stone-200 dark:!border-[#E5B567]/25 rounded-xl bg-white dark:!bg-[#140E0B] font-semibold text-stone-800 dark:text-[#F8F4EE]">
                        <span class="text-stone-400 font-bold">s/d</span>
                        <input type="date" wire:model.live="tanggal_selesai" class="px-2.5 py-1.5 border border-stone-200 dark:!border-[#E5B567]/25 rounded-xl bg-white dark:!bg-[#140E0B] font-semibold text-stone-800 dark:text-[#F8F4EE]">

                        @if ($filterLapak || $tanggal_mulai || $tanggal_selesai)
                            <button wire:click="resetFilter" class="px-2.5 py-1.5 espresso-subcard text-stone-700 dark:text-[#F8F4EE] font-bold rounded-xl transition">
                                Reset
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Mobile Stacked Cards (Expand Detail + Ramah Jempol) -->
                <div class="md:hidden divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-xs">
                    @forelse ($laporans as $lap)
                        <div x-data="{ open: false }" class="p-4 space-y-2.5">
                            <button type="button" @click="open = !open" class="w-full text-left flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] text-sm">
                                            {{ $lap->lapak->nama_lapak ?? '-' }}
                                        </span>
                                        <span class="text-[11px] text-stone-400">
                                            {{ \Carbon\Carbon::parse($lap->tanggal)->format('d M Y') }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-stone-500 dark:text-stone-400 mt-0.5 tabular-nums">
                                        Setoran: <b class="text-emerald-600 dark:text-emerald-400">Rp {{ number_format($lap->setoran_bersih, 0, ',', '.') }}</b>
                                        • {{ number_format($lap->total_terjual_sistem, 0, ',', '.') }} Cup
                                    </p>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    @if ($lap->status === 'approved')
                                        <span class="px-2.5 py-0.5 bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 font-bold rounded-full text-[10px]">Disetujui</span>
                                    @elseif ($lap->status === 'rejected')
                                        <span class="px-2.5 py-0.5 bg-rose-500/15 text-rose-700 dark:text-rose-300 border border-rose-500/30 font-bold rounded-full text-[10px]">Ditolak</span>
                                    @else
                                        <span class="px-2.5 py-0.5 bg-amber-500/15 text-amber-700 dark:text-[#E5B567] border border-amber-500/30 font-bold rounded-full text-[10px]">Pending</span>
                                    @endif
                                    <svg class="w-4 h-4 text-stone-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                    </svg>
                                </div>
                            </button>

                            <div x-show="open" x-transition.duration.150ms style="display: none;"
                                class="pt-2.5 border-t border-dashed border-stone-200 dark:border-[#E5B567]/20 space-y-2.5">
                                <div class="grid grid-cols-2 gap-2 espresso-subcard p-2.5 rounded-xl text-[11px] tabular-nums">
                                    <div>
                                        <span class="text-stone-400 block text-[10px]">Omzet Tunai</span>
                                        <b class="text-emerald-600 dark:text-emerald-400">Rp {{ number_format($lap->omzet_tunai, 0, ',', '.') }}</b>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-stone-400 block text-[10px]">Omzet QRIS</span>
                                        <b class="text-blue-600 dark:text-blue-400">Rp {{ number_format($lap->omzet_qris, 0, ',', '.') }}</b>
                                    </div>
                                </div>
                                <p class="text-[11px] text-stone-400">Sales Operator: <b class="text-stone-700 dark:text-stone-200">{{ $lap->user->name ?? 'Sales' }}</b></p>

                                <button wire:click="lihatDetail({{ $lap->id }})"
                                    class="w-full py-2.5 espresso-btn-crimson text-white font-bold rounded-xl text-xs transition">
                                    Periksa Laporan
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-stone-400 italic">
                            Tidak ada laporan shift dengan status <b class="uppercase">{{ $filterStatus }}</b>.
                        </div>
                    @endforelse
                </div>

                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto text-xs">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-stone-200 dark:border-[#E5B567]/20 text-stone-500 dark:text-[#E5B567]/80 font-semibold uppercase whitespace-nowrap">
                                <th class="py-3 px-4">Tanggal Shift</th>
                                <th class="py-3 px-4">Lapak</th>
                                <th class="py-3 px-4">Sales Operator</th>
                                <th class="py-3 px-4">Terjual Sistem</th>
                                <th class="py-3 px-4">Omzet Tunai / QRIS</th>
                                <th class="py-3 px-4">Setoran Bersih</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-stone-700 dark:text-stone-200">
                            @forelse ($laporans as $lap)
                                <tr class="hover:bg-black/5 dark:hover:bg-white/5">
                                    <td class="py-3 px-4 font-bold text-stone-900 dark:text-[#F8F4EE] whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($lap->tanggal)->format('d M Y') }}
                                    </td>
                                    <td class="py-3 px-4 font-semibold text-stone-800 dark:text-stone-200 whitespace-nowrap">
                                        {{ $lap->lapak->nama_lapak ?? '-' }}
                                    </td>
                                    <td class="py-3 px-4 text-stone-500 dark:text-stone-400 whitespace-nowrap">
                                        {{ $lap->user->name ?? 'Sales' }}
                                    </td>
                                    <td class="py-3 px-4 font-extrabold text-[#B91C1C] dark:text-[#E5B567] whitespace-nowrap tabular-nums">
                                        {{ number_format($lap->total_terjual_sistem, 0, ',', '.') }} Cup
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap tabular-nums">
                                        <div class="text-[11px]">
                                            <span class="text-emerald-600 dark:text-emerald-400 font-bold">Tunai: Rp {{ number_format($lap->omzet_tunai, 0, ',', '.') }}</span><br>
                                            <span class="text-blue-600 dark:text-blue-400 font-bold">QRIS: Rp {{ number_format($lap->omzet_qris, 0, ',', '.') }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 font-black text-emerald-600 dark:text-emerald-400 text-sm whitespace-nowrap tabular-nums">
                                        Rp {{ number_format($lap->setoran_bersih, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        @if ($lap->status === 'approved')
                                            <span class="px-2.5 py-0.5 bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 font-bold rounded-full text-[10px]">Disetujui</span>
                                        @elseif ($lap->status === 'rejected')
                                            <span class="px-2.5 py-0.5 bg-rose-500/15 text-rose-700 dark:text-rose-300 border border-rose-500/30 font-bold rounded-full text-[10px]">Ditolak</span>
                                        @else
                                            <span class="px-2.5 py-0.5 bg-amber-500/15 text-amber-700 dark:text-[#E5B567] border border-amber-500/30 font-bold rounded-full text-[10px]">Pending</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-center whitespace-nowrap">
                                        <button wire:click="lihatDetail({{ $lap->id }})"
                                            class="px-3 py-1.5 border border-[#E5B567]/35 bg-[#E5B567]/15 text-stone-800 dark:text-[#E5B567] font-bold rounded-xl transition">
                                            Periksa Laporan
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-8 text-center text-stone-400 italic">
                                        Tidak ada laporan shift dengan status <b class="uppercase">{{ $filterStatus }}</b>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-stone-200 dark:border-[#E5B567]/15">
                    {{ $laporans->links() }}
                </div>
            </div>

            <!-- MODAL DETAIL & VERIFIKASI LAPORAN -->
            @if ($showModalDetail && $selectedLaporan)
                @php
                    $stokAwal = (int) $selectedLaporan->stok_awal;
                    $terjualSistem = (int) $selectedLaporan->total_terjual_sistem;
                    $sisaFisik = (int) $selectedLaporan->sisa_stok_fisik;
                    $stokRusak = (int) $selectedLaporan->stok_rusak_cup;
                    $minumGratisItems = json_decode($selectedLaporan->minum_gratis_items ?? '[]', true) ?: [];
                    $minumGratis = !empty($minumGratisItems) ? (int) $selectedLaporan->jatah_minum_cup : 0;

                    $stokSeharusnyaSisa = $stokAwal - $terjualSistem - $stokRusak - $minumGratis;
                    $selisihUnaccounted = $sisaFisik - $stokSeharusnyaSisa;
                @endphp

                <div class="fixed inset-0 bg-black/75 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                    <div class="espresso-card rounded-2xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">

                        <!-- Modal Header -->
                        <div class="p-4 sm:p-5 border-b border-stone-200 dark:border-[#E5B567]/20 flex justify-between items-center">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="font-heading text-base font-bold text-stone-900 dark:text-[#F8F4EE]">Detail Laporan - {{ $selectedLaporan->lapak->nama_lapak ?? '-' }}</h3>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                        {{ $selectedLaporan->status === 'approved' ? 'bg-emerald-500/20 text-emerald-700 dark:text-emerald-300' : ($selectedLaporan->status === 'rejected' ? 'bg-rose-500/20 text-rose-700 dark:text-rose-300' : 'bg-amber-500/20 text-amber-700 dark:text-[#E5B567]') }}">
                                        {{ $selectedLaporan->status }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-stone-500 dark:text-stone-400">Tanggal Shift: {{ \Carbon\Carbon::parse($selectedLaporan->tanggal)->format('d F Y') }} | Kasir: {{ $selectedLaporan->user->name ?? '-' }}</p>
                            </div>
                            <button wire:click="closeModal" class="p-1.5 text-stone-400 hover:text-stone-200 rounded-xl transition text-lg">&times;</button>
                        </div>

                        <!-- Modal Body -->
                        <div class="p-4 sm:p-6 overflow-y-auto space-y-4 text-xs">

                            <!-- Omzet Tunai & QRIS -->
                            <div class="grid grid-cols-2 gap-3">
                                <div class="p-3 bg-emerald-500/10 rounded-xl border border-emerald-500/30">
                                    <span class="text-emerald-700 dark:text-emerald-300 font-semibold block text-[11px]">Total Omzet Tunai</span>
                                    <span class="font-heading text-base font-black text-emerald-700 dark:text-emerald-300 tabular-nums">Rp {{ number_format($selectedLaporan->omzet_tunai, 0, ',', '.') }}</span>
                                </div>
                                <div class="p-3 bg-blue-500/10 rounded-xl border border-blue-500/30">
                                    <span class="text-blue-700 dark:text-blue-300 font-semibold block text-[11px]">Total Omzet QRIS</span>
                                    <span class="font-heading text-base font-black text-blue-700 dark:text-blue-300 tabular-nums">Rp {{ number_format($selectedLaporan->omzet_qris, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Opname Stok Fisik & Warning Indikator Selisih -->
                            <div class="p-3.5 espresso-subcard rounded-xl space-y-2.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-bold text-stone-900 dark:text-[#F8F4EE] text-xs">Rekonsiliasi Fisik Cup (Saat Tutup Shift):</span>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold espresso-card text-stone-700 dark:text-[#E5B567] tabular-nums">
                                        Stok Lapak Saat Ini (Live): {{ $stokLapakSaatIni }} Cup
                                    </span>
                                </div>

                                <div class="grid {{ $minumGratis > 0 ? 'grid-cols-2 sm:grid-cols-5' : 'grid-cols-2 sm:grid-cols-4' }} gap-2 text-center tabular-nums">
                                    <div class="espresso-card p-2 rounded-lg">
                                        <span class="text-stone-400 block text-[10px]">Terjual Sistem</span>
                                        <span class="font-bold text-[#B91C1C] dark:text-[#E5B567]">{{ $terjualSistem }} Cup</span>
                                    </div>
                                    <div class="espresso-card p-2 rounded-lg">
                                        <span class="text-stone-400 block text-[10px]">Sisa Fisik Lapak</span>
                                        <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ $sisaFisik }} Cup</span>
                                    </div>
                                    <div class="espresso-card p-2 rounded-lg">
                                        <span class="text-stone-400 block text-[10px]">Cup Rusak/Afkir</span>
                                        <span class="font-bold text-[#EF4444]">{{ $stokRusak }} Cup</span>
                                    </div>
                                    @if ($minumGratis > 0)
                                        <div class="espresso-card p-2 rounded-lg">
                                            <span class="text-stone-400 block text-[10px]">Minum Gratis</span>
                                            <span class="font-bold text-blue-600 dark:text-blue-400">{{ $minumGratis }} Cup</span>
                                        </div>
                                    @endif
                                    <div class="espresso-card p-2 rounded-lg">
                                        <span class="text-stone-400 block text-[10px]">Stok Awal</span>
                                        <span class="font-bold text-stone-800 dark:text-[#F8F4EE]">{{ $stokAwal }} Cup</span>
                                    </div>
                                </div>

                                @if ($selisihUnaccounted < 0)
                                    <div class="p-2.5 bg-rose-500/15 border border-rose-500/30 rounded-lg text-rose-800 dark:text-rose-200 flex items-center justify-between font-bold text-[11px]">
                                        <span>Terdeteksi Selisih Cup Hilang:</span>
                                        <span class="text-[#EF4444] font-black text-xs tabular-nums">{{ abs($selisihUnaccounted) }} Cup Tidak Cocok</span>
                                    </div>
                                @elseif ($selisihUnaccounted > 0)
                                    <div class="p-2.5 bg-blue-500/15 border border-blue-500/30 rounded-lg text-blue-800 dark:text-blue-200 flex items-center justify-between font-bold text-[11px]">
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Surplus Stok Fisik (Kelebihan):
                                        </span>
                                        <span class="text-blue-600 dark:text-blue-300 font-black text-xs tabular-nums">+{{ $selisihUnaccounted }} Cup</span>
                                    </div>
                                @else
                                    <div class="p-2 bg-emerald-500/15 border border-emerald-500/30 rounded-lg text-emerald-700 dark:text-emerald-300 text-[11px] font-bold text-center">
                                        Stok Fisik Sinkron Tepat Sesuai Hitungan Sistem
                                    </div>
                                @endif

                                @if ($selectedLaporan->alasan_stok_rusak)
                                    <p class="text-[11px] text-stone-600 dark:text-stone-300 pt-1 border-t border-stone-200 dark:border-[#E5B567]/15">
                                        <b>Keterangan Cup Rusak:</b> {{ $selectedLaporan->alasan_stok_rusak }}
                                    </p>
                                @endif
                            </div>

                            <!-- Audit Minum Gratis -->
                            @if ($minumGratis > 0)
                                <div class="p-3.5 bg-blue-500/10 rounded-xl border border-blue-500/30 space-y-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-bold text-blue-700 dark:text-blue-300 text-xs">Minum Gratis (Staff &amp; Tamu)</span>
                                        <span class="px-2 py-0.5 bg-blue-500/20 text-blue-700 dark:text-blue-200 font-bold rounded text-[10px]">
                                            Potong Stok Saja &bull; {{ $minumGratis }} Cup ({{ $selectedLaporan->minum_gratis_orang ?? 0 }} Orang)
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-stone-700 dark:text-stone-300">
                                        <b>Penerima / Tamu:</b> {{ $selectedLaporan->minum_gratis_penerima ?: '-' }}
                                    </p>
                                    <div class="espresso-card rounded-lg overflow-x-auto">
                                        <table class="w-full text-left">
                                            <thead class="border-b border-stone-200 dark:border-[#E5B567]/20 text-stone-500 dark:text-[#E5B567]/80 font-semibold text-[10px]">
                                                <tr>
                                                    <th class="p-2">Nama</th>
                                                    <th class="p-2">Alasan / Status</th>
                                                    <th class="p-2">Minuman</th>
                                                    <th class="p-2 text-right">Cup</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/15">
                                                @foreach ($minumGratisItems as $mg)
                                                    <tr>
                                                        <td class="p-2 font-semibold text-stone-900 dark:text-[#F8F4EE]">{{ $mg['nama'] ?? '-' }}</td>
                                                        <td class="p-2 text-stone-500 dark:text-stone-300">{{ $mg['alasan'] ?? '-' }}</td>
                                                        <td class="p-2">{{ $mg['nama_produk'] ?? '-' }}</td>
                                                        <td class="p-2 text-right font-bold text-blue-600 dark:text-blue-300 tabular-nums">{{ $mg['jumlah_cup'] ?? 0 }} Cup</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif

                            <!-- Pengeluaran Operasional Shift -->
                            <div class="p-3.5 espresso-subcard rounded-xl space-y-2">
                                <span class="font-bold text-stone-900 dark:text-[#F8F4EE] block text-xs">Pengeluaran Operasional Shift:</span>
                                <div class="flex justify-between text-stone-700 dark:text-stone-300">
                                    <span>Uang Makan Staff:</span>
                                    <span class="font-bold tabular-nums">Rp {{ number_format($selectedLaporan->uang_makan, 0, ',', '.') }}</span>
                                </div>

                                @php
                                    $items = json_decode($selectedLaporan->keterangan_pengeluaran, true) ?? [];
                                @endphp
                                @if (!empty($items))
                                    <div class="espresso-card rounded-lg overflow-hidden mt-1">
                                        <table class="w-full text-left">
                                            <thead class="border-b border-stone-200 dark:border-[#E5B567]/20 text-stone-500 dark:text-[#E5B567]/80 font-semibold text-[10px]">
                                                <tr>
                                                    <th class="p-2">Pengeluaran Lain</th>
                                                    <th class="p-2 text-right">Nominal</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/15">
                                                @foreach ($items as $it)
                                                    <tr>
                                                        <td class="p-2">{{ $it['nama'] ?? '-' }}</td>
                                                        <td class="p-2 text-right font-bold text-[#B91C1C] dark:text-[#E5B567] tabular-nums">Rp {{ number_format($it['nominal'] ?? 0, 0, ',', '.') }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>

                            <!-- Bukti QRIS -->
                            @if ($selectedLaporan->foto_qris)
                                <div class="space-y-1">
                                    <span class="font-bold text-stone-800 dark:text-[#F8F4EE] block text-xs">Bukti Screenshot Transfer QRIS:</span>
                                    <a href="{{ asset('storage/' . $selectedLaporan->foto_qris) }}" target="_blank" class="inline-block">
                                        <img src="{{ asset('storage/' . $selectedLaporan->foto_qris) }}" class="h-32 rounded-xl border border-[#E5B567]/30 object-cover hover:opacity-90 transition shadow-sm">
                                    </a>
                                </div>
                            @endif

                            <!-- Target Uang Setoran Bersih -->
                            <div class="p-3.5 espresso-gold-card rounded-xl flex justify-between items-center font-bold">
                                <span class="text-stone-900 dark:text-[#F8F4EE]">Total Setoran Wajib Diterima:</span>
                                <span class="font-heading text-base text-[#B91C1C] dark:text-[#E5B567] font-black tabular-nums">Rp {{ number_format($selectedLaporan->setoran_bersih, 0, ',', '.') }}</span>
                            </div>

                            <!-- SECTION VERIFIKASI AKSI ATAU READ-ONLY STATUS -->
                            @if ($selectedLaporan->status === 'pending')
                                <div class="space-y-2 pt-2 border-t border-stone-200 dark:border-[#E5B567]/20">
                                    <label class="block font-bold text-stone-700 dark:text-stone-300">Catatan Management / Alasan Penolakan:</label>
                                    <textarea wire:model="catatan_management" rows="2"
                                        placeholder="Tuliskan catatan verifikasi atau alasan jika menolak laporan ini..."
                                        class="w-full p-2.5 border border-stone-200 dark:!border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-[#B91C1C] bg-white dark:!bg-[#140E0B] text-stone-900 dark:text-[#F8F4EE] text-xs"></textarea>
                                    @error('catatan_management')
                                        <span class="text-rose-500 text-[11px] block font-semibold">{{ $message }}</span>
                                    @enderror
                                </div>
                            @else
                                <div class="p-3 espresso-subcard rounded-xl space-y-1">
                                    <span class="font-bold text-stone-700 dark:text-[#E5B567] block text-[11px]">Catatan Management Tersimpan:</span>
                                    <p class="text-stone-600 dark:text-stone-300 italic">{{ $selectedLaporan->catatan_management ?: 'Tidak ada catatan.' }}</p>
                                </div>
                            @endif

                        </div>

                        <!-- Modal Footer -->
                        <div class="p-3.5 border-t border-stone-200 dark:border-[#E5B567]/20 flex flex-wrap justify-end gap-2">
                            <button wire:click="closeModal" class="px-4 py-2 espresso-subcard text-stone-800 dark:text-[#F8F4EE] font-bold rounded-xl transition text-xs">
                                Tutup
                            </button>

                            @if ($selectedLaporan->status === 'pending')
                                <button wire:click="reject({{ $selectedLaporan->id }})"
                                    class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl transition text-xs shadow-sm">
                                    Tolak Laporan
                                </button>
                                <button wire:click="approve({{ $selectedLaporan->id }})"
                                    class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl transition text-xs shadow-sm">
                                    Approve &amp; Setujui Setoran
                                </button>
                            @endif
                        </div>

                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
