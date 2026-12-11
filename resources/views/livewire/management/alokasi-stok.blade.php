<div class="min-h-screen pb-12 print:bg-white print:p-0">
    {{-- KONTEN UTAMA (HIDDEN SAAT PRINT) --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-2 sm:pt-4 space-y-6 print:hidden">

        {{-- UNIFIED HERO HEADER --}}
        <div class="rounded-2xl p-5 sm:p-6 bg-white/80 dark:bg-transparent border border-stone-200/80 dark:border-[#E5B567]/20 shadow-sm dark:shadow-none transition-colors">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-amber-100 text-amber-800 dark:bg-[#E5B567]/15 dark:text-[#E5B567] border border-amber-200 dark:border-[#E5B567]/30 mb-2.5">
                        <span class="w-2 h-2 rounded-full bg-amber-500 dark:bg-[#E5B567] animate-pulse"></span>
                        DISTRIBUSI GUDANG PUSAT
                    </div>
                    <h1 class="font-heading text-2xl sm:text-3xl font-bold text-stone-900 dark:text-[#F8F4EE] tracking-tight">
                        Alokasi &amp; Distribusi Stok
                    </h1>
                    <p class="mt-1 text-sm text-stone-600 dark:text-[#C8B9A6]">
                        Kirim stok cup jadi dari Gudang Pusat ke Lapak tujuan dan pantau status penerimaan di lapangan.
                    </p>
                </div>

                <div class="flex items-center gap-2.5 self-start sm:self-center">
                    <div class="px-3.5 py-2 rounded-xl bg-stone-100 dark:bg-[#1C1410]/80 border border-stone-200 dark:border-[#E5B567]/25 text-xs font-semibold text-stone-700 dark:text-[#F8F4EE] tabular-nums">
                        <span class="text-stone-500 dark:text-[#C8B9A6] font-normal">Dalam Transit:</span>
                        <span class="ml-1 text-amber-600 dark:text-[#E5B567] font-bold">{{ $countTransit ?? 0 }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- FLASH MESSAGE --}}
        @if (session()->has('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                 class="rounded-2xl p-4 bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-500/40 text-emerald-800 dark:text-emerald-200 flex items-center justify-between gap-3 shadow-sm">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
                <button type="button" @click="show = false" class="text-emerald-600 dark:text-emerald-400 hover:opacity-75 p-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        @if (session()->has('error'))
            <div x-data="{ show: true }" x-show="show"
                 class="rounded-2xl p-4 bg-red-50 dark:bg-red-950/60 border border-red-200 dark:border-red-500/40 text-red-800 dark:text-red-200 flex items-center justify-between gap-3 shadow-sm">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
                <button type="button" @click="show = false" class="text-red-600 dark:text-red-400 hover:opacity-75 p-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        {{-- SECTION 1: FORM ALOKASI PENGIRIMAN STOK --}}
        <div class="espresso-card rounded-2xl p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 mb-5 border-b border-stone-200 dark:border-[#E5B567]/15">
                <div>
                    <h2 class="font-heading text-lg font-bold text-stone-900 dark:text-[#F8F4EE] flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-700 dark:text-[#E5B567]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        Form Alokasi Pengiriman Stok
                    </h2>
                    <p class="text-xs text-stone-500 dark:text-[#C8B9A6] mt-0.5">
                        Pilih lapak tujuan dan masukkan jumlah cup yang dikirim dari stok pusat.
                    </p>
                </div>

                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-50 dark:bg-[#E5B567]/15 border border-amber-200 dark:border-[#E5B567]/30 self-start sm:self-center">
                    <span class="text-xs text-stone-600 dark:text-[#C8B9A6]">Total Dikirim:</span>
                    <span class="font-heading text-sm font-bold text-amber-700 dark:text-[#E5B567] tabular-nums">
                        {{ number_format($this->totalCupDikirim) }} Cup
                    </span>
                </div>
            </div>

            <form wire:submit.prevent="kirimStok" class="space-y-5">
                {{-- PILIH LAPAK & CARI MENU --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 dark:text-[#C8B9A6] mb-2">
                            Lapak Tujuan <span class="text-red-500">*</span>
                        </label>
                        <select wire:model.live="lapak_id"
                                class="w-full rounded-xl bg-white dark:bg-[#1C1410]/90 border border-stone-300 dark:border-[#E5B567]/25 text-sm text-stone-900 dark:text-[#F8F4EE] px-4 py-3 focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] focus:border-transparent transition">
                            <option value="">-- Pilih Lapak Tujuan --</option>
                            @foreach ($lapaks as $lapak)
                                <option value="{{ $lapak->id }}">{{ $lapak->nama_lapak }} @if(!empty($lapak->lokasi))({{ $lapak->lokasi }})@endif</option>
                            @endforeach
                        </select>
                        @error('lapak_id')
                            <p class="mt-1.5 text-xs text-red-600 dark:text-red-400 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 dark:text-[#C8B9A6] mb-2">
                            Cari Menu Kopi / Produk
                        </label>
                        <div class="relative">
                            <input type="text"
                                   wire:model.live.debounce.250ms="search_produk"
                                   placeholder="Ketik nama menu..."
                                   class="w-full rounded-xl bg-white dark:bg-[#1C1410]/90 border border-stone-300 dark:border-[#E5B567]/25 text-sm text-stone-900 dark:text-[#F8F4EE] placeholder-stone-400 dark:placeholder-[#C8B9A6]/50 pl-10 pr-10 py-3 focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] focus:border-transparent transition">
                            <svg class="w-4 h-4 text-stone-400 dark:text-[#C8B9A6] absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            @if ($search_produk)
                                <button type="button"
                                        wire:click="$set('search_produk', '')"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600 dark:text-[#C8B9A6] dark:hover:text-[#F8F4EE] p-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- GRID PRODUK ALOKASI --}}
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-stone-600 dark:text-[#C8B9A6]">
                            Daftar Menu &amp; Jumlah Kirim (Cup)
                        </span>
                        <span class="text-xs text-stone-500 dark:text-[#C8B9A6]">
                            {{ count($produks) }} menu tersedia
                        </span>
                    </div>

                    @if (count($produks) > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            @foreach ($produks as $p)
                                @php
                                    $sisaDiLapak = $stokLapakMap[$p->id] ?? null;
                                    $isInputFilled = isset($jumlah_cup[$p->id]) && (int)$jumlah_cup[$p->id] > 0;
                                @endphp
                                <div class="espresso-subcard rounded-xl p-4 flex flex-col justify-between gap-3 transition {{ $isInputFilled ? 'ring-2 ring-red-600/60 dark:ring-[#E5B567]/60' : '' }}">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <h3 class="font-heading text-sm font-bold text-stone-900 dark:text-[#F8F4EE] truncate">
                                                {{ $p->nama_produk }}
                                            </h3>
                                            <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold tabular-nums {{ $p->stok_pusat <= 10 ? 'bg-red-100 text-red-700 dark:bg-red-950/60 dark:text-red-300' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' }}">
                                                    Pusat: {{ number_format($p->stok_pusat) }} cup
                                                </span>
                                                @if (!is_null($sisaDiLapak))
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold tabular-nums bg-amber-100 text-amber-800 dark:bg-[#E5B567]/15 dark:text-[#E5B567]">
                                                        Di Lapak: {{ number_format($sisaDiLapak) }} cup
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-medium text-stone-500 dark:text-[#C8B9A6] mb-1">
                                            Jumlah Kirim
                                        </label>
                                        <div class="relative">
                                            <input type="number"
                                                   min="0"
                                                   max="{{ max(0, $p->stok_pusat) }}"
                                                   wire:model.live.debounce.350ms="jumlah_cup.{{ $p->id }}"
                                                   placeholder="0"
                                                   class="w-full rounded-xl bg-white dark:bg-[#140E0B] border border-stone-300 dark:border-[#E5B567]/25 text-sm font-bold text-stone-900 dark:text-[#F8F4EE] tabular-nums px-3.5 py-2.5 pr-12 focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] focus:border-transparent">
                                            <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-stone-400 dark:text-[#C8B9A6]">
                                                cup
                                            </span>
                                        </div>
                                        @error("jumlah_cup.{$p->id}")
                                            <p class="mt-1 text-[11px] text-red-600 dark:text-red-400 font-medium">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="espresso-subcard rounded-xl p-8 text-center">
                            <p class="text-sm font-medium text-stone-600 dark:text-[#C8B9A6]">
                                Tidak ada produk yang cocok dengan pencarian "{{ $search_produk }}".
                            </p>
                        </div>
                    @endif
                </div>

                {{-- CATATAN & SUBMIT --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-end pt-2">
                    <div class="lg:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 dark:text-[#C8B9A6] mb-2">
                            Catatan Pengiriman (Opsional)
                        </label>
                        <input type="text"
                               wire:model="catatan"
                               placeholder="Contoh: Kiriman shift pagi via kurir internal..."
                               class="w-full rounded-xl bg-white dark:bg-[#1C1410]/90 border border-stone-300 dark:border-[#E5B567]/25 text-sm text-stone-900 dark:text-[#F8F4EE] placeholder-stone-400 dark:placeholder-[#C8B9A6]/50 px-4 py-3 focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] focus:border-transparent transition">
                    </div>

                    <button type="submit"
                            wire:loading.attr="disabled"
                            class="espresso-btn-crimson w-full rounded-xl px-5 py-3.5 text-sm font-bold text-white flex items-center justify-center gap-2 disabled:opacity-60">
                        <svg wire:loading.remove wire:target="kirimStok" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <svg wire:loading wire:target="kirimStok" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        <span>Kirim Stok ({{ number_format($this->totalCupDikirim) }} Cup)</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- SECTION 2: HISTORI PENGIRIMAN STOK PUSAT --}}
        <div class="espresso-card rounded-2xl p-5 sm:p-6 space-y-5">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <h2 class="font-heading text-lg font-bold text-stone-900 dark:text-[#F8F4EE]">
                        Histori Pengiriman Stok Pusat
                    </h2>
                    <p class="text-xs text-stone-500 dark:text-[#C8B9A6] mt-0.5">
                        Pantau pengiriman dalam transit, riwayat diterima lapak, dan retur stok ditolak.
                    </p>
                </div>

                {{-- STATUS TABS --}}
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button"
                            wire:click="filterStatusTab('pending')"
                            class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 {{ ($statusTab ?? 'pending') === 'pending' ? 'bg-red-700 text-white shadow-sm dark:bg-gradient-to-r dark:from-[#B91C1C] dark:to-[#9E221B]' : 'bg-stone-100 text-stone-700 dark:bg-[#1C1410]/80 dark:text-[#C8B9A6] border border-stone-200 dark:border-[#E5B567]/20 hover:border-[#E5B567]/40' }}">
                        <span>Dalam Transit</span>
                        <span class="px-1.5 py-0.5 rounded-md text-[10px] tabular-nums {{ ($statusTab ?? 'pending') === 'pending' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800 dark:bg-[#E5B567]/20 dark:text-[#E5B567]' }}">
                            {{ $countTransit ?? 0 }}
                        </span>
                    </button>

                    <button type="button"
                            wire:click="filterStatusTab('diterima')"
                            class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 {{ ($statusTab ?? '') === 'diterima' ? 'bg-red-700 text-white shadow-sm dark:bg-gradient-to-r dark:from-[#B91C1C] dark:to-[#9E221B]' : 'bg-stone-100 text-stone-700 dark:bg-[#1C1410]/80 dark:text-[#C8B9A6] border border-stone-200 dark:border-[#E5B567]/20 hover:border-[#E5B567]/40' }}">
                        <span>Diterima</span>
                        <span class="px-1.5 py-0.5 rounded-md text-[10px] tabular-nums {{ ($statusTab ?? '') === 'diterima' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300' }}">
                            {{ $countDiterima ?? 0 }}
                        </span>
                    </button>

                    <button type="button"
                            wire:click="filterStatusTab('ditolak')"
                            class="px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 {{ ($statusTab ?? '') === 'ditolak' ? 'bg-red-700 text-white shadow-sm dark:bg-gradient-to-r dark:from-[#B91C1C] dark:to-[#9E221B]' : 'bg-stone-100 text-stone-700 dark:bg-[#1C1410]/80 dark:text-[#C8B9A6] border border-stone-200 dark:border-[#E5B567]/20 hover:border-[#E5B567]/40' }}">
                        <span>Ditolak</span>
                        <span class="px-1.5 py-0.5 rounded-md text-[10px] tabular-nums {{ ($statusTab ?? '') === 'ditolak' ? 'bg-white/20 text-white' : 'bg-red-100 text-red-800 dark:bg-red-950/70 dark:text-red-300' }}">
                            {{ $countDitolak ?? 0 }}
                        </span>
                    </button>
                </div>
            </div>

            {{-- FILTER BAR --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <select wire:model.live="filter_lapak"
                            class="w-full rounded-xl bg-white dark:bg-[#1C1410]/90 border border-stone-300 dark:border-[#E5B567]/25 text-xs sm:text-sm text-stone-900 dark:text-[#F8F4EE] px-3.5 py-2.5 focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] focus:border-transparent">
                        <option value="">Semua Lapak</option>
                        @foreach ($lapaks as $lapak)
                            <option value="{{ $lapak->id }}">{{ $lapak->nama_lapak }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <input type="text"
                           wire:model.live.debounce.300ms="search_distribusi"
                           placeholder="Cari kode distribusi / catatan..."
                           class="w-full rounded-xl bg-white dark:bg-[#1C1410]/90 border border-stone-300 dark:border-[#E5B567]/25 text-xs sm:text-sm text-stone-900 dark:text-[#F8F4EE] placeholder-stone-400 dark:placeholder-[#C8B9A6]/50 px-3.5 py-2.5 focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] focus:border-transparent">
                </div>

                <div class="flex items-center">
                    <button type="button"
                            wire:click="resetFilterTable"
                            class="w-full sm:w-auto px-4 py-2.5 rounded-xl text-xs font-semibold bg-stone-100 hover:bg-stone-200 dark:bg-[#1C1410]/90 dark:hover:bg-[#2D2019] text-stone-700 dark:text-[#C8B9A6] border border-stone-200 dark:border-[#E5B567]/20 transition">
                        Reset Filter
                    </button>
                </div>
            </div>

            {{-- MOBILE CARD LIST (EXPAND DETAIL + THUMB-FRIENDLY) --}}
            <div class="md:hidden space-y-3">
                @forelse ($distribusis as $dst)
                    <div x-data="{ open: false }" class="espresso-subcard rounded-xl p-4 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-heading text-sm font-bold text-stone-900 dark:text-[#F8F4EE] tabular-nums">
                                        {{ $dst->kode_distribusi }}
                                    </span>
                                    @if ($dst->status === 'dalam_transit')
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-100 text-amber-800 dark:bg-[#E5B567]/15 dark:text-[#E5B567] border border-amber-200 dark:border-[#E5B567]/30">
                                            Dalam Transit
                                        </span>
                                    @elseif ($dst->status === 'diterima')
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-500/30">
                                            Diterima
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-red-100 text-red-800 dark:bg-red-950/70 dark:text-red-300 border border-red-200 dark:border-red-500/30">
                                            Ditolak
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs font-semibold text-stone-700 dark:text-[#E5B567] mt-1">
                                    {{ $dst->lapak->nama_lapak ?? '-' }}
                                </p>
                                <p class="text-[11px] text-stone-500 dark:text-[#C8B9A6] tabular-nums">
                                    {{ $dst->created_at?->format('d M Y, H:i') }}
                                </p>
                            </div>

                            <div class="text-right shrink-0">
                                <span class="font-heading text-base font-bold text-stone-900 dark:text-[#F8F4EE] tabular-nums">
                                    {{ number_format($dst->total_cup) }}
                                </span>
                                <span class="block text-[10px] text-stone-500 dark:text-[#C8B9A6]">Cup</span>
                            </div>
                        </div>

                        <button type="button"
                                @click="open = !open"
                                class="w-full py-2 px-3 rounded-lg bg-stone-100 dark:bg-[#140E0B]/70 border border-stone-200 dark:border-[#E5B567]/15 text-xs font-semibold text-stone-700 dark:text-[#C8B9A6] flex items-center justify-between">
                            <span x-text="open ? 'Sembunyikan Rincian' : 'Lihat Rincian ({{ $dst->details->count() }} Item)'"></span>
                            <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="open" x-collapse class="space-y-2.5 pt-1 border-t border-stone-200 dark:border-[#E5B567]/15">
                            <div class="space-y-1.5">
                                @foreach ($dst->details as $det)
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="text-stone-700 dark:text-[#F8F4EE]">{{ $det->produk->nama_produk ?? '-' }}</span>
                                        <span class="font-bold text-stone-900 dark:text-[#E5B567] tabular-nums">{{ number_format($det->jumlah_cup) }} cup</span>
                                    </div>
                                @endforeach
                            </div>

                            @if (!empty($dst->catatan))
                                <div class="text-xs text-stone-600 dark:text-[#C8B9A6] bg-stone-50 dark:bg-[#140E0B]/50 rounded-lg p-2.5">
                                    <span class="font-semibold">Catatan:</span> {{ $dst->catatan }}
                                </div>
                            @endif

                            @if (!empty($dst->catatan_penolakan))
                                <div class="text-xs text-red-700 dark:text-red-300 bg-red-50 dark:bg-red-950/40 rounded-lg p-2.5">
                                    <span class="font-semibold">Alasan Ditolak:</span> {{ $dst->catatan_penolakan }}
                                </div>
                            @endif
                        </div>

                        {{-- THUMB-FRIENDLY ACTIONS --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1">
                            <button type="button"
                                    wire:click="bukaDetail({{ $dst->id }})"
                                    class="w-full py-2.5 px-3 rounded-xl text-xs font-bold bg-stone-800 hover:bg-stone-900 dark:bg-[#1C1410] dark:hover:bg-[#2D2019] text-white dark:text-[#E5B567] border border-transparent dark:border-[#E5B567]/30 transition">
                                Detail &amp; Surat Jalan
                            </button>

                            @if ($dst->status === 'dalam_transit')
                                <button type="button"
                                        wire:click="batalkanPengiriman({{ $dst->id }})"
                                        wire:confirm="Batalkan pengiriman {{ $dst->kode_distribusi }} dan kembalikan stok ke Gudang Pusat?"
                                        class="w-full py-2.5 px-3 rounded-xl text-xs font-bold bg-red-600 hover:bg-red-700 text-white transition">
                                    Batal Kirim
                                </button>
                            @elseif ($dst->status === 'ditolak' && empty($dst->status_retur))
                                <button type="button"
                                        wire:click="prosesReturStokDitolak({{ $dst->id }})"
                                        wire:confirm="Kembalikan stok dari pengiriman ditolak {{ $dst->kode_distribusi }} ke stok Gudang Pusat?"
                                        class="w-full py-2.5 px-3 rounded-xl text-xs font-bold bg-amber-600 hover:bg-amber-700 text-white transition">
                                    Restok Retur
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="espresso-subcard rounded-xl p-8 text-center">
                        <p class="text-sm text-stone-500 dark:text-[#C8B9A6]">
                            Belum ada data pengiriman pada tab ini.
                        </p>
                    </div>
                @endforelse
            </div>

            {{-- DESKTOP TABLE --}}
            <div class="hidden md:block overflow-x-auto rounded-xl border border-stone-200 dark:border-[#E5B567]/15">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-stone-100/90 dark:bg-[#1C1410]/90 border-b border-stone-200 dark:border-[#E5B567]/20 text-[11px] font-bold uppercase tracking-wider text-stone-600 dark:text-[#E5B567]">
                            <th class="py-3.5 px-4">Kode &amp; Tanggal</th>
                            <th class="py-3.5 px-4">Lapak Tujuan</th>
                            <th class="py-3.5 px-4">Rincian Item</th>
                            <th class="py-3.5 px-4 text-right">Total Cup</th>
                            <th class="py-3.5 px-4 text-center">Status</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/10 text-sm">
                        @forelse ($distribusis as $dst)
                            <tr class="hover:bg-stone-50/80 dark:hover:bg-[#2D2019]/40 transition">
                                <td class="py-3.5 px-4 align-top">
                                    <div class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] tabular-nums">
                                        {{ $dst->kode_distribusi }}
                                    </div>
                                    <div class="text-xs text-stone-500 dark:text-[#C8B9A6] tabular-nums mt-0.5">
                                        {{ $dst->created_at?->format('d M Y, H:i') }}
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 align-top">
                                    <div class="font-semibold text-stone-800 dark:text-[#F8F4EE]">
                                        {{ $dst->lapak->nama_lapak ?? '-' }}
                                    </div>
                                    @if (!empty($dst->catatan))
                                        <div class="text-xs text-stone-500 dark:text-[#C8B9A6] mt-0.5 max-w-xs truncate" title="{{ $dst->catatan }}">
                                            {{ $dst->catatan }}
                                        </div>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 align-top">
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($dst->details as $det)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs bg-stone-100 dark:bg-[#1C1410] text-stone-700 dark:text-[#F8F4EE] border border-stone-200 dark:border-[#E5B567]/15 tabular-nums">
                                                {{ $det->produk->nama_produk ?? '-' }}: <strong class="ml-1 dark:text-[#E5B567]">{{ $det->jumlah_cup }}</strong>
                                            </span>
                                        @endforeach
                                    </div>
                                    @if (!empty($dst->catatan_penolakan))
                                        <div class="text-xs text-red-600 dark:text-red-400 mt-1">
                                            Alasan ditolak: {{ $dst->catatan_penolakan }}
                                        </div>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 align-top text-right font-heading font-bold text-stone-900 dark:text-[#F8F4EE] tabular-nums">
                                    {{ number_format($dst->total_cup) }} Cup
                                </td>

                                <td class="py-3.5 px-4 align-top text-center">
                                    @if ($dst->status === 'dalam_transit')
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold uppercase bg-amber-100 text-amber-800 dark:bg-[#E5B567]/15 dark:text-[#E5B567] border border-amber-200 dark:border-[#E5B567]/30">
                                            Dalam Transit
                                        </span>
                                    @elseif ($dst->status === 'diterima')
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold uppercase bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-500/30">
                                            Diterima
                                        </span>
                                    @else
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold uppercase bg-red-100 text-red-800 dark:bg-red-950/70 dark:text-red-300 border border-red-200 dark:border-red-500/30">
                                            Ditolak
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 align-top text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <button type="button"
                                                wire:click="bukaDetail({{ $dst->id }})"
                                                class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-stone-800 hover:bg-stone-900 dark:bg-[#1C1410] dark:hover:bg-[#2D2019] text-white dark:text-[#E5B567] border border-transparent dark:border-[#E5B567]/30 transition">
                                            Detail
                                        </button>

                                        @if ($dst->status === 'dalam_transit')
                                            <button type="button"
                                                    wire:click="batalkanPengiriman({{ $dst->id }})"
                                                    wire:confirm="Batalkan pengiriman {{ $dst->kode_distribusi }} dan kembalikan stok ke Gudang Pusat?"
                                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-600 hover:bg-red-700 text-white transition">
                                                Batal Kirim
                                            </button>
                                        @elseif ($dst->status === 'ditolak' && empty($dst->status_retur))
                                            <button type="button"
                                                    wire:click="prosesReturStokDitolak({{ $dst->id }})"
                                                    wire:confirm="Kembalikan stok dari pengiriman ditolak {{ $dst->kode_distribusi }} ke stok Gudang Pusat?"
                                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-amber-600 hover:bg-amber-700 text-white transition">
                                                Restok Retur
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-sm text-stone-500 dark:text-[#C8B9A6]">
                                    Belum ada data pengiriman pada tab ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($distribusis->hasPages())
                <div class="pt-2">
                    {{ $distribusis->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- MODAL DETAIL & SURAT JALAN (PRINT READY) --}}
    @if ($selectedDistribusi)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm overflow-y-auto print:p-0 print:bg-white print:fixed print:inset-0">
            <div class="espresso-card w-full max-w-2xl rounded-2xl overflow-hidden shadow-2xl print:shadow-none print:w-full print:max-w-none print:bg-white print:text-black print:border-0">
                {{-- HEADER MODAL --}}
                <div class="px-6 py-4 bg-stone-100 dark:bg-[#1C1410] border-b border-stone-200 dark:border-[#E5B567]/20 flex items-center justify-between print:bg-white print:border-b-2 print:border-black">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700 dark:text-[#E5B567] print:text-black">
                            SURAT JALAN DISTRIBUSI STOK
                        </p>
                        <h3 class="font-heading text-lg font-bold text-stone-900 dark:text-[#F8F4EE] tabular-nums print:text-black">
                            {{ $selectedDistribusi->kode_distribusi }}
                        </h3>
                    </div>

                    <button type="button"
                            wire:click="tutupDetail"
                            class="p-2 rounded-lg text-stone-500 hover:text-stone-800 dark:text-[#C8B9A6] dark:hover:text-[#F8F4EE] print:hidden">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- BODY MODAL --}}
                <div class="p-6 space-y-5 print:text-black">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm print:grid print:grid-cols-2">
                        <div class="espresso-subcard rounded-xl p-3.5 print:bg-white print:border print:border-gray-300">
                            <p class="text-[11px] font-bold uppercase text-stone-500 dark:text-[#C8B9A6] print:text-gray-600">Lapak Tujuan</p>
                            <p class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] mt-0.5 print:text-black">
                                {{ $selectedDistribusi->lapak->nama_lapak ?? '-' }}
                            </p>
                        </div>

                        <div class="espresso-subcard rounded-xl p-3.5 print:bg-white print:border print:border-gray-300">
                            <p class="text-[11px] font-bold uppercase text-stone-500 dark:text-[#C8B9A6] print:text-gray-600">Tanggal &amp; Status</p>
                            <p class="font-semibold text-stone-900 dark:text-[#F8F4EE] mt-0.5 tabular-nums print:text-black">
                                {{ $selectedDistribusi->created_at?->format('d M Y, H:i') }} •
                                <span class="uppercase">{{ str_replace('_', ' ', $selectedDistribusi->status) }}</span>
                            </p>
                        </div>
                    </div>

                    {{-- TABEL ITEM --}}
                    <div class="overflow-x-auto rounded-xl border border-stone-200 dark:border-[#E5B567]/20 print:border-gray-300">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="bg-stone-100 dark:bg-[#1C1410] border-b border-stone-200 dark:border-[#E5B567]/20 text-xs font-bold uppercase text-stone-600 dark:text-[#E5B567] print:bg-gray-100 print:text-black print:border-gray-300">
                                    <th class="py-3 px-4">Produk / Menu</th>
                                    <th class="py-3 px-4 text-right">Jumlah Kirim</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/10 print:divide-gray-300">
                                @foreach ($selectedDistribusi->details as $item)
                                    <tr>
                                        <td class="py-3 px-4 text-stone-800 dark:text-[#F8F4EE] print:text-black">
                                            {{ $item->produk->nama_produk ?? '-' }}
                                        </td>
                                        <td class="py-3 px-4 text-right font-bold text-stone-900 dark:text-[#E5B567] tabular-nums print:text-black">
                                            {{ number_format($item->jumlah_cup) }} Cup
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-stone-50 dark:bg-[#1C1410]/70 border-t border-stone-200 dark:border-[#E5B567]/20 font-heading font-bold print:bg-gray-50 print:border-gray-300">
                                    <td class="py-3 px-4 text-stone-900 dark:text-[#F8F4EE] print:text-black">Total Keseluruhan</td>
                                    <td class="py-3 px-4 text-right text-red-700 dark:text-[#E5B567] tabular-nums print:text-black">
                                        {{ number_format($selectedDistribusi->total_cup) }} Cup
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    @if (!empty($selectedDistribusi->catatan))
                        <div class="text-xs text-stone-600 dark:text-[#C8B9A6] bg-stone-50 dark:bg-[#1C1410]/70 rounded-xl p-3.5 border border-stone-200 dark:border-[#E5B567]/15 print:bg-white print:text-black print:border-gray-300">
                            <span class="font-bold">Catatan:</span> {{ $selectedDistribusi->catatan }}
                        </div>
                    @endif

                    @if (!empty($selectedDistribusi->catatan_penolakan))
                        <div class="text-xs text-red-700 dark:text-red-300 bg-red-50 dark:bg-red-950/40 rounded-xl p-3.5 border border-red-200 dark:border-red-500/30 print:bg-white print:text-black print:border-gray-300">
                            <span class="font-bold">Alasan Penolakan:</span> {{ $selectedDistribusi->catatan_penolakan }}
                        </div>
                    @endif
                </div>

                {{-- FOOTER MODAL --}}
                <div class="px-6 py-4 bg-stone-50 dark:bg-[#1C1410]/80 border-t border-stone-200 dark:border-[#E5B567]/15 flex items-center justify-end gap-3 print:hidden">
                    <button type="button"
                            onclick="window.print()"
                            class="espresso-btn-crimson px-4 py-2.5 rounded-xl text-xs font-bold text-white flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Cetak Surat Jalan
                    </button>

                    <button type="button"
                            wire:click="tutupDetail"
                            class="px-4 py-2.5 rounded-xl text-xs font-bold bg-stone-200 hover:bg-stone-300 dark:bg-[#2D2019] dark:hover:bg-[#3A2920] text-stone-800 dark:text-[#F8F4EE] transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
