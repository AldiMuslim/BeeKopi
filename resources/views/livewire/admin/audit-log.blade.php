<div>
    <div class="min-h-screen pb-12 print:bg-white print:p-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-2 sm:pt-4 space-y-6">

            <!-- Unified Hero Header & Tombol Ekspor / Pemeliharaan -->
            <div class="rounded-2xl p-5 sm:p-6 bg-white/80 dark:bg-transparent border border-stone-200/80 dark:border-[#E5B567]/20 shadow-sm dark:shadow-none transition-colors print:border-0 print:shadow-none">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-amber-100 text-amber-800 dark:bg-[#E5B567]/15 dark:text-[#E5B567] border border-amber-200 dark:border-[#E5B567]/30 mb-2.5 print:hidden">
                            <span class="w-2 h-2 rounded-full bg-amber-500 dark:bg-[#E5B567] animate-pulse"></span>
                            Keamanan &amp; Jejak Audit
                        </div>
                        <h1 class="font-heading text-2xl sm:text-3xl font-bold text-stone-900 dark:text-[#F8F4EE] tracking-tight print:text-black">
                            Audit Log &amp; Pengawasan Aktivitas Sistem
                        </h1>
                        <p class="mt-1 text-sm text-stone-600 dark:text-[#C8B9A6] print:text-gray-600">
                            Pantau jejak operasi pengguna, perubahan resep, distribusi stok, dan aksi sensitif secara real-time.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 text-xs shrink-0 print:hidden">
                        <button type="button" wire:click="exportCsv" wire:loading.attr="disabled"
                            class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-sm transition inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Unduh CSV / Excel</span>
                        </button>

                        <button type="button" onclick="window.print()"
                            class="px-4 py-2.5 bg-stone-100 hover:bg-stone-200 dark:bg-[#1C1410] dark:hover:bg-[#2D2019] text-stone-700 dark:text-[#E5B567] border border-stone-200 dark:border-[#E5B567]/30 font-bold rounded-xl shadow-sm transition inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            <span>Cetak</span>
                        </button>

                        <button type="button" wire:click="bersihkanLogLama"
                            wire:confirm="Hapus seluruh rekaman Audit Log yang berusia lebih dari 90 hari agar database tetap ringan?"
                            class="px-4 py-2.5 bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/60 dark:hover:bg-rose-950/80 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-500/30 font-bold rounded-xl transition inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span>Prune Log (&gt; 90 Hari)</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Toast Notification Bridge -->
            <x-flash-toast />

            <!-- Section 1: Top Metric Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 print:hidden">
                <div wire:click="$set('periodeFilter', 'hari_ini')"
                    class="espresso-card p-4 sm:p-5 rounded-2xl space-y-1 cursor-pointer hover:ring-1 hover:ring-[#E5B567]/50 transition">
                    <p class="text-[11px] text-stone-500 dark:text-[#C8B9A6] font-bold uppercase tracking-wider">Aktivitas Hari Ini</p>
                    <p class="font-heading text-xl font-black text-amber-600 dark:text-[#E5B567] tabular-nums">
                        {{ number_format($totalLogHariIni, 0, ',', '.') }}
                        <span class="text-xs font-medium text-stone-500 dark:text-[#C8B9A6]">operasi</span>
                    </p>
                </div>

                <div wire:click="toggleLevelKritis"
                    class="espresso-card p-4 sm:p-5 rounded-2xl space-y-1 cursor-pointer transition {{ $levelFilter === 'kritis' ? 'ring-2 ring-rose-500/70' : 'hover:ring-1 hover:ring-rose-500/40' }}">
                    <div class="flex justify-between items-center gap-1">
                        <p class="text-[11px] text-stone-500 dark:text-[#C8B9A6] font-bold uppercase tracking-wider truncate">Aksi Sensitif / Kritis</p>
                        @if ($levelFilter === 'kritis')
                            <span class="text-[9px] bg-rose-100 text-rose-700 dark:bg-rose-950/70 dark:text-rose-300 px-1.5 py-0.5 rounded font-bold shrink-0">
                                Aktif
                            </span>
                        @endif
                    </div>
                    <p class="font-heading text-xl font-black text-rose-600 dark:text-rose-400 tabular-nums">
                        {{ number_format($aksiKritisCount, 0, ',', '.') }}
                        <span class="text-xs font-medium text-stone-500 dark:text-[#C8B9A6]">kejadian</span>
                    </p>
                </div>

                <div class="espresso-card p-4 sm:p-5 rounded-2xl space-y-1">
                    <p class="text-[11px] text-stone-500 dark:text-[#C8B9A6] font-bold uppercase tracking-wider">Staf Aktif Hari Ini</p>
                    <p class="font-heading text-xl font-black text-blue-600 dark:text-blue-400 tabular-nums">
                        {{ $operatorAktifHariIni }}
                        <span class="text-xs font-medium text-stone-500 dark:text-[#C8B9A6]">pengguna</span>
                    </p>
                </div>

                <div class="espresso-card p-4 sm:p-5 rounded-2xl space-y-1">
                    <p class="text-[11px] text-stone-500 dark:text-[#C8B9A6] font-bold uppercase tracking-wider">Total Rekaman Audit</p>
                    <p class="font-heading text-xl font-black text-stone-900 dark:text-[#F8F4EE] tabular-nums">
                        {{ number_format($totalSemuaLog, 0, ',', '.') }}
                        <span class="text-xs font-medium text-stone-500 dark:text-[#C8B9A6]">baris</span>
                    </p>
                </div>
            </div>

            <!-- Section 2: Filter & Search Control Bar -->
            <div class="espresso-card p-4 rounded-2xl space-y-3 print:hidden">
                <div class="flex flex-col lg:flex-row gap-3 items-center justify-between">
                    <!-- Search Input -->
                    <div class="w-full lg:w-80 relative">
                        <input type="text" wire:model.live.debounce.300ms="search"
                            placeholder="Cari aktivitas, nama barang, atau staf..."
                            class="w-full pl-9 pr-3.5 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 text-stone-900 dark:text-[#F8F4EE] placeholder-stone-400 dark:placeholder-[#C8B9A6]/50">
                        <svg class="w-4 h-4 text-stone-400 dark:text-[#C8B9A6] absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>

                    <!-- Quick Periode Filter & Role Dropdown -->
                    <div class="flex flex-wrap items-center gap-2 w-full lg:w-auto text-xs">
                        <div class="flex items-center bg-stone-100 dark:bg-[#140E0B]/80 p-1 rounded-xl border border-stone-200 dark:border-[#E5B567]/15">
                            <button type="button" wire:click="$set('periodeFilter', 'semua')"
                                class="px-2.5 py-1.5 rounded-lg font-bold transition {{ $periodeFilter === 'semua' && !$tanggalSpesifik ? 'bg-red-700 text-white dark:bg-gradient-to-r dark:from-[#B91C1C] dark:to-[#9E221B]' : 'text-stone-600 dark:text-[#C8B9A6] hover:text-stone-900 dark:hover:text-[#F8F4EE]' }}">
                                Semua
                            </button>
                            <button type="button" wire:click="$set('periodeFilter', 'hari_ini')"
                                class="px-2.5 py-1.5 rounded-lg font-bold transition {{ $periodeFilter === 'hari_ini' ? 'bg-red-700 text-white dark:bg-gradient-to-r dark:from-[#B91C1C] dark:to-[#9E221B]' : 'text-stone-600 dark:text-[#C8B9A6] hover:text-stone-900 dark:hover:text-[#F8F4EE]' }}">
                                Hari Ini
                            </button>
                            <button type="button" wire:click="$set('periodeFilter', '7_hari')"
                                class="px-2.5 py-1.5 rounded-lg font-bold transition {{ $periodeFilter === '7_hari' ? 'bg-red-700 text-white dark:bg-gradient-to-r dark:from-[#B91C1C] dark:to-[#9E221B]' : 'text-stone-600 dark:text-[#C8B9A6] hover:text-stone-900 dark:hover:text-[#F8F4EE]' }}">
                                7 Hari
                            </button>
                            <button type="button" wire:click="$set('periodeFilter', 'bulan_ini')"
                                class="px-2.5 py-1.5 rounded-lg font-bold transition {{ $periodeFilter === 'bulan_ini' ? 'bg-red-700 text-white dark:bg-gradient-to-r dark:from-[#B91C1C] dark:to-[#9E221B]' : 'text-stone-600 dark:text-[#C8B9A6] hover:text-stone-900 dark:hover:text-[#F8F4EE]' }}">
                                Bulan Ini
                            </button>
                        </div>

                        <input type="date" wire:model.live="tanggalSpesifik"
                            class="px-3 py-2 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl text-xs focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 font-semibold text-stone-800 dark:text-[#F8F4EE]">

                        <select wire:model.live="roleFilter"
                            class="px-3 py-2 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl text-xs focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 font-semibold text-stone-800 dark:text-[#F8F4EE]">
                            <option value="">-- Semua Role --</option>
                            @foreach ($roles as $r)
                                <option value="{{ $r->id }}">{{ $r->label ?? $r->name }}</option>
                            @endforeach
                        </select>

                        @if ($search || $roleFilter || $userFilter || $periodeFilter !== 'semua' || $tanggalSpesifik || $levelFilter)
                            <button type="button" wire:click="resetFilters"
                                class="px-3 py-2 bg-stone-200 hover:bg-stone-300 dark:bg-[#2D2019] dark:hover:bg-[#3B2A21] text-stone-700 dark:text-[#F8F4EE] font-bold rounded-xl transition">
                                Reset Filter
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Indikator Filter Investigasi User / Kritis Aktif -->
                @if ($selectedUserObj || $levelFilter === 'kritis')
                    <div class="pt-2.5 border-t border-stone-200 dark:border-[#E5B567]/15 flex flex-wrap items-center gap-2 text-xs">
                        <span class="text-stone-500 dark:text-[#C8B9A6] font-semibold text-[11px]">Mode Investigasi Aktif:</span>
                        @if ($selectedUserObj)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-amber-50 dark:bg-[#E5B567]/15 text-amber-800 dark:text-[#E5B567] border border-amber-200 dark:border-[#E5B567]/30 rounded-full font-bold text-[11px]">
                                Pengguna: {{ $selectedUserObj->name }} ({{ $selectedUserObj->email }})
                                <button type="button" wire:click="$set('userFilter', '')"
                                    class="text-amber-900 dark:text-[#F8F4EE] hover:text-rose-500 font-black">&times;</button>
                            </span>
                        @endif
                        @if ($levelFilter === 'kritis')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-rose-50 dark:bg-rose-950/60 text-rose-800 dark:text-rose-300 border border-rose-200 dark:border-rose-500/30 rounded-full font-bold text-[11px]">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                Hanya Aksi Sensitif / Kritis
                                <button type="button" wire:click="$set('levelFilter', '')"
                                    class="text-rose-900 dark:text-rose-200 font-black">&times;</button>
                            </span>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Section 3: Daftar Audit Log (Mobile Cards + Desktop Table) -->
            <div class="espresso-card rounded-2xl overflow-hidden">

                <!-- Mobile Stacked Expandable Cards -->
                <div class="md:hidden p-4 space-y-3 print:hidden">
                    @forelse ($logs as $log)
                        @php
                            $parsed = $this->analisaLog($log);
                        @endphp
                        <div x-data="{ open: false }" class="espresso-subcard rounded-xl p-4 space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ $parsed['modul_color'] }}">
                                            {{ $parsed['modul'] }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold border {{ $parsed['badge_color'] }}">
                                            {{ $parsed['level'] }}
                                        </span>
                                    </div>
                                    <h3 class="font-heading text-sm font-bold text-stone-900 dark:text-[#F8F4EE]">
                                        {{ $parsed['judul'] }}
                                    </h3>
                                </div>
                                <span class="text-[10px] text-stone-400 dark:text-[#C8B9A6] shrink-0 tabular-nums">
                                    {{ $log->created_at ? $log->created_at->diffForHumans() : '-' }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between text-xs text-stone-600 dark:text-[#C8B9A6]">
                                <span class="font-semibold text-stone-800 dark:text-[#E5B567]">
                                    {{ $log->user->name ?? 'Sistem Otomatis' }}
                                </span>
                                <span class="text-[11px] tabular-nums">
                                    {{ $log->created_at ? $log->created_at->format('d M Y, H:i') : '-' }}
                                </span>
                            </div>

                            <button type="button" @click="open = !open"
                                class="w-full py-2 px-3 rounded-lg bg-stone-100 dark:bg-[#140E0B]/70 border border-stone-200 dark:border-[#E5B567]/15 text-xs font-semibold text-stone-700 dark:text-[#C8B9A6] flex items-center justify-between">
                                <span x-text="open ? 'Sembunyikan Rincian' : 'Lihat Rincian Operasi'"></span>
                                <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="open" x-collapse class="space-y-2 pt-1 border-t border-stone-200 dark:border-[#E5B567]/15 text-xs">
                                <p class="text-stone-700 dark:text-[#F8F4EE]/90 leading-relaxed">
                                    {{ $parsed['rincian'] }}
                                </p>
                                @if ($log->user)
                                    <div class="text-[11px] text-stone-500 dark:text-[#C8B9A6]">
                                        Role: <strong class="text-stone-800 dark:text-[#F8F4EE]">{{ $log->user->role->label ?? ($log->user->role->name ?? 'Sistem') }}</strong>
                                        @if ($log->user?->lapak)
                                            • {{ $log->user->lapak->nama_lapak }}
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <button type="button" wire:click="openDetail({{ $log->id }})"
                                class="w-full py-2.5 px-3 bg-stone-200 hover:bg-stone-300 dark:bg-[#1C1410] dark:hover:bg-[#2D2019] text-stone-800 dark:text-[#E5B567] border border-transparent dark:border-[#E5B567]/25 font-bold rounded-xl text-xs transition">
                                Inspeksi Detail
                            </button>
                        </div>
                    @empty
                        <div class="espresso-subcard rounded-xl p-8 text-center text-stone-400 dark:text-[#C8B9A6] italic text-xs">
                            Belum ada rekaman audit log yang sesuai dengan filter pencarian.
                        </div>
                    @endforelse
                </div>

                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto print:block">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-stone-100/90 dark:bg-[#1C1410]/90 border-b border-stone-200 dark:border-[#E5B567]/20 text-[11px] font-bold uppercase tracking-wider text-stone-600 dark:text-[#E5B567] whitespace-nowrap print:bg-gray-100 print:text-black">
                                <th class="py-3.5 px-4">Waktu Kejadian</th>
                                <th class="py-3.5 px-4">Pelaku / Staf</th>
                                <th class="py-3.5 px-4">Hak Akses &amp; Unit</th>
                                <th class="py-3.5 px-4">Modul &amp; Klasifikasi</th>
                                <th class="py-3.5 px-4">Rincian Operasi / Jejak Audit</th>
                                <th class="py-3.5 px-4 text-center print:hidden">Inspeksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/10 text-stone-700 dark:text-[#F8F4EE] print:text-black">
                            @forelse ($logs as $log)
                                @php
                                    $parsed = $this->analisaLog($log);
                                @endphp
                                <tr class="hover:bg-stone-50/80 dark:hover:bg-[#2D2019]/40 transition">
                                    <!-- Waktu -->
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="font-bold text-stone-900 dark:text-[#F8F4EE] tabular-nums block print:text-black">
                                            {{ $log->created_at ? $log->created_at->format('d M Y, H:i:s') : '-' }}
                                        </span>
                                        <span class="text-[10px] text-stone-400 dark:text-[#C8B9A6]">
                                            {{ $log->created_at ? $log->created_at->diffForHumans() : '' }}
                                        </span>
                                    </td>

                                    <!-- Pengguna (Click to Filter) -->
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        @if ($log->user)
                                            <button type="button" wire:click="filterByUser({{ $log->user_id }})"
                                                title="Klik untuk menyaring semua aktivitas {{ $log->user->name }}"
                                                class="text-left group">
                                                <span class="font-bold text-stone-900 dark:text-[#F8F4EE] group-hover:text-amber-600 dark:group-hover:text-[#E5B567] group-hover:underline block print:text-black">
                                                    {{ $log->user->name }}
                                                </span>
                                                <span class="text-[10px] text-stone-400 dark:text-[#C8B9A6] block">
                                                    {{ $log->user->email }}
                                                </span>
                                            </button>
                                        @else
                                            <span class="font-bold text-stone-500 dark:text-[#C8B9A6] italic">Sistem Otomatis</span>
                                        @endif
                                    </td>

                                    <!-- Role & Lapak -->
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="px-2 py-0.5 bg-stone-100 dark:bg-[#1C1410] text-stone-700 dark:text-[#F8F4EE] border border-stone-200 dark:border-[#E5B567]/20 rounded font-bold text-[10px] inline-block">
                                            {{ $log->user->role->label ?? ($log->user->role->name ?? 'Sistem') }}
                                        </span>
                                        @if ($log->user?->lapak)
                                            <span class="text-[10px] text-amber-700 dark:text-[#E5B567] font-semibold block mt-0.5">
                                                {{ $log->user->lapak->nama_lapak }}
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Modul & Klasifikasi Risiko -->
                                    <td class="py-3.5 px-4 whitespace-nowrap space-y-1">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ $parsed['modul_color'] }} block w-fit">
                                            {{ $parsed['modul'] }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold border {{ $parsed['badge_color'] }} block w-fit">
                                            {{ $parsed['level'] }}
                                        </span>
                                    </td>

                                    <!-- Rincian Aktivitas -->
                                    <td class="py-3.5 px-4 max-w-md">
                                        <p class="font-bold text-stone-900 dark:text-[#F8F4EE] text-xs print:text-black">{{ $parsed['judul'] }}</p>
                                        <p class="text-stone-600 dark:text-[#C8B9A6] text-[11px] leading-relaxed mt-0.5 print:text-gray-700">
                                            {{ $parsed['rincian'] }}
                                        </p>
                                    </td>

                                    <!-- Tombol Detail -->
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap print:hidden">
                                        <button type="button" wire:click="openDetail({{ $log->id }})"
                                            class="px-3 py-1.5 bg-stone-100 hover:bg-amber-50 dark:bg-[#1C1410] dark:hover:bg-[#2D2019] hover:text-amber-700 dark:text-[#E5B567] text-stone-700 font-bold rounded-lg text-[11px] border border-transparent hover:border-amber-200 dark:border-[#E5B567]/25 transition">
                                            Detail
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-stone-400 dark:text-[#C8B9A6] italic text-xs">
                                        Belum ada rekaman audit log yang sesuai dengan filter pencarian.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                @if ($logs->hasPages())
                    <div class="p-4 border-t border-stone-200 dark:border-[#E5B567]/15 print:hidden">
                        {{ $logs->links() }}
                    </div>
                @endif
            </div>

            <!-- MODAL INSPEKSI DETAIL LOG -->
            @if ($showModalDetail && $selectedLog)
                @php
                    $detailParsed = $this->analisaLog($selectedLog);
                @endphp
                <div class="fixed inset-0 bg-black/75 backdrop-blur-sm z-50 flex items-center justify-center p-4 print:hidden">
                    <div class="espresso-card rounded-2xl shadow-2xl w-full max-w-lg p-6 space-y-4 text-xs">
                        <div class="flex justify-between items-center border-b border-stone-200 dark:border-[#E5B567]/20 pb-3">
                            <div>
                                <h3 class="font-heading text-base font-bold text-stone-900 dark:text-[#F8F4EE] tabular-nums">
                                    Inspeksi Rekaman Audit #{{ $selectedLog->id }}
                                </h3>
                                <p class="text-[11px] text-stone-500 dark:text-[#C8B9A6]">
                                    Bukti jejak aktivitas sistem Bee Kopi (Immutable Record)
                                </p>
                            </div>
                            <button type="button" wire:click="$set('showModalDetail', false)"
                                class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 dark:text-[#C8B9A6] dark:hover:text-[#F8F4EE]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div class="espresso-subcard grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 rounded-xl">
                            <div>
                                <span class="text-[10px] text-stone-500 dark:text-[#C8B9A6] uppercase font-bold block">Stempel Waktu Presisi</span>
                                <span class="font-bold text-stone-900 dark:text-[#F8F4EE] tabular-nums">
                                    {{ $selectedLog->created_at ? $selectedLog->created_at->format('d F Y, H:i:s') : '-' }}
                                </span>
                                <span class="text-[10px] text-stone-500 dark:text-[#C8B9A6] block">
                                    {{ $selectedLog->created_at ? $selectedLog->created_at->diffForHumans() : '' }}
                                </span>
                            </div>
                            <div>
                                <span class="text-[10px] text-stone-500 dark:text-[#C8B9A6] uppercase font-bold block">Klasifikasi &amp; Modul</span>
                                <div class="flex flex-wrap gap-1 mt-1">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ $detailParsed['modul_color'] }}">
                                        {{ $detailParsed['modul'] }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-extrabold border {{ $detailParsed['badge_color'] }}">
                                        {{ $detailParsed['level'] }}
                                    </span>
                                </div>
                            </div>
                            <div>
                                <span class="text-[10px] text-stone-500 dark:text-[#C8B9A6] uppercase font-bold block">Nama Pelaku / Operator</span>
                                <span class="font-bold text-stone-900 dark:text-[#F8F4EE]">
                                    {{ $selectedLog->user->name ?? 'Sistem Otomatis' }}
                                </span>
                                <span class="text-[10px] text-stone-500 dark:text-[#C8B9A6] block">
                                    {{ $selectedLog->user->email ?? '-' }}
                                </span>
                            </div>
                            <div>
                                <span class="text-[10px] text-stone-500 dark:text-[#C8B9A6] uppercase font-bold block">Hak Akses &amp; Armada</span>
                                <span class="font-bold text-stone-900 dark:text-[#F8F4EE]">
                                    {{ $selectedLog->user->role->label ?? ($selectedLog->user->role->name ?? 'Sistem') }}
                                </span>
                                <span class="text-[10px] text-amber-700 dark:text-[#E5B567] font-semibold block">
                                    {{ $selectedLog->user?->lapak ? $selectedLog->user->lapak->nama_lapak : 'Pusat / Non-Lapak' }}
                                </span>
                            </div>
                        </div>

                        <div class="espresso-gold-card p-4 rounded-xl space-y-1.5">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-800 dark:text-[#E5B567] block">
                                Judul Operasi:
                            </span>
                            <p class="font-heading font-extrabold text-stone-900 dark:text-[#F8F4EE] text-sm">
                                {{ $detailParsed['judul'] }}
                            </p>

                            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-800 dark:text-[#E5B567] block pt-2">
                                Rincian Lengkap Jejak Audit:
                            </span>
                            <p class="text-stone-700 dark:text-[#F8F4EE]/90 leading-relaxed font-medium">
                                {{ $detailParsed['rincian'] }}
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row justify-between items-center gap-2.5 pt-3 border-t border-stone-200 dark:border-[#E5B567]/20">
                            @if ($selectedLog->user_id)
                                <button type="button"
                                    wire:click="filterByUser({{ $selectedLog->user_id }}); $set('showModalDetail', false)"
                                    class="w-full sm:w-auto px-3.5 py-2.5 bg-amber-50 hover:bg-amber-100 dark:bg-[#E5B567]/15 dark:hover:bg-[#E5B567]/25 text-amber-800 dark:text-[#E5B567] border border-amber-200 dark:border-[#E5B567]/30 font-bold rounded-xl transition">
                                    Lacak Semua Aktivitas {{ $selectedLog->user->name }}
                                </button>
                            @else
                                <div></div>
                            @endif

                            <button type="button" wire:click="$set('showModalDetail', false)"
                                class="w-full sm:w-auto px-5 py-2.5 bg-stone-800 hover:bg-stone-900 dark:bg-[#2D2019] dark:hover:bg-[#3B2A21] text-white dark:text-[#F8F4EE] font-bold rounded-xl transition">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
