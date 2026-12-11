<div>
    <div class="min-h-screen">
        <!-- Unified Top Section (Seamless under transparent navbar) -->
        <div class="relative overflow-hidden border-b border-[#E5B567]/20 px-3.5 sm:px-6 pt-1 pb-4">
            <div class="max-w-7xl mx-auto space-y-3 relative z-10">
                <!-- Hero Banner Card -->
                <div class="rounded-2xl p-3.5 sm:p-4 bg-[#2D2019]/35 backdrop-blur-md border border-[#E5B567]/25 shadow-[inset_0_1px_0_rgba(255,244,224,0.08)] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-400/35 text-[9px] font-bold uppercase tracking-widest text-emerald-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            GUDANG BAHAN BAKU
                        </span>
                        <h1 class="font-heading text-lg sm:text-2xl font-bold text-[#F8F4EE] tracking-tight mt-1">
                            Gudang Pusat &amp; Bahan Baku
                        </h1>
                        <p class="text-[11px] sm:text-xs text-[#F8F4EE]/75 mt-0.5">
                            Kelola stok bahan mentah, pemakaian produksi, belanja harian, dan pencatatan waste.
                        </p>
                    </div>
                    <button wire:click="openModalBahan"
                        class="inline-flex items-center justify-center px-4 py-2 espresso-btn-crimson text-white font-heading font-bold text-xs rounded-xl transition shrink-0 w-fit">
                        + Tambah Bahan Baku Baru
                    </button>
                </div>

                <!-- Compact 3-Column Summary Cards -->
                <div class="grid grid-cols-3 gap-2 sm:gap-3">
                    <div wire:click="filterStokTab('semua')"
                        class="espresso-card p-2.5 sm:p-3.5 rounded-xl cursor-pointer transition {{ $filter_stok === 'semua' ? '!border-[#E5B567]/60' : '' }} flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-stone-500 dark:text-[#F8F4EE]/70 text-[9px] sm:text-[10px] font-semibold block uppercase truncate">Total Varian</span>
                            <span class="font-heading text-sm sm:text-lg font-bold text-stone-900 dark:text-[#F8F4EE] tabular-nums">{{ $totalBahan }} Jenis</span>
                        </div>
                        <div class="hidden sm:flex w-8 h-8 espresso-subcard rounded-lg items-center justify-center text-[#E5B567] shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                    </div>

                    <div wire:click="filterStokTab('aman')"
                        class="espresso-card p-2.5 sm:p-3.5 rounded-xl cursor-pointer transition {{ $filter_stok === 'aman' ? '!border-emerald-400/60' : '' }} flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-emerald-600 dark:text-emerald-400 text-[9px] sm:text-[10px] font-semibold block uppercase truncate">Stok Aman</span>
                            <span class="font-heading text-sm sm:text-lg font-bold text-emerald-700 dark:text-emerald-300 tabular-nums">{{ $countAman }} Jenis</span>
                        </div>
                        <div class="hidden sm:flex w-8 h-8 bg-emerald-500/15 border border-emerald-500/30 rounded-lg items-center justify-center text-emerald-400 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    </div>

                    <div wire:click="filterStokTab('menipis')"
                        class="espresso-card p-2.5 sm:p-3.5 rounded-xl cursor-pointer transition {{ $filter_stok === 'menipis' ? '!border-[#EF4444]' : '' }} flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-amber-600 dark:text-[#E5B567] text-[9px] sm:text-[10px] font-semibold block uppercase truncate">Menipis</span>
                            <span class="font-heading text-sm sm:text-lg font-bold text-[#B91C1C] dark:text-[#EF4444] tabular-nums">{{ $countMenipis }} Jenis</span>
                        </div>
                        <div class="hidden sm:flex w-8 h-8 bg-rose-500/15 border border-rose-500/30 rounded-lg items-center justify-center text-rose-400 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-3.5 sm:p-6 max-w-7xl mx-auto space-y-5">

            <!-- Toast Notification Bridge -->
            <x-flash-toast />

            <!-- Filter & Search Bar -->
            <div
                class="espresso-card p-3.5 sm:p-4 rounded-2xl flex flex-col sm:flex-row gap-3 items-center justify-between text-xs">
                <div class="relative w-full sm:w-80">
                    <input type="text" wire:model.live.debounce.300ms="search"
                        placeholder="Cari nama bahan baku atau kategori..."
                        class="w-full px-3.5 py-2 border border-stone-200 dark:!border-[#E5B567]/25 rounded-xl text-xs focus:ring-2 focus:ring-[#B91C1C] bg-white dark:!bg-[#140E0B] text-stone-900 dark:text-[#F8F4EE]">
                    @if ($search)
                        <button wire:click="$set('search', '')"
                            class="absolute right-2.5 top-2 text-stone-400 hover:text-stone-200 font-bold">&times;</button>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-1.5 w-full sm:w-auto">
                    <button wire:click="filterStokTab('semua')"
                        class="px-3 py-1.5 rounded-xl font-bold transition {{ $filter_stok === 'semua' ? 'espresso-btn-crimson text-white' : 'espresso-subcard text-stone-600 dark:text-stone-300' }}">
                        Semua ({{ $totalBahan }})
                    </button>
                    <button wire:click="filterStokTab('aman')"
                        class="px-3 py-1.5 rounded-xl font-bold transition {{ $filter_stok === 'aman' ? 'bg-emerald-600 text-white' : 'espresso-subcard text-stone-600 dark:text-stone-300' }}">
                        Aman ({{ $countAman }})
                    </button>
                    <button wire:click="filterStokTab('menipis')"
                        class="px-3 py-1.5 rounded-xl font-bold transition flex items-center gap-1.5 {{ $filter_stok === 'menipis' ? 'bg-rose-600 text-white' : 'espresso-subcard text-stone-600 dark:text-stone-300' }}">
                        <span>Stok Menipis</span>
                        @if ($countMenipis > 0)
                            <span
                                class="px-1.5 py-0.5 bg-white/20 text-white rounded-full text-[10px] tabular-nums">{{ $countMenipis }}</span>
                        @endif
                    </button>
                </div>
            </div>

            <!-- Daftar Bahan Baku (Mobile Cards + Desktop Table) -->
            <div class="espresso-card rounded-2xl overflow-hidden">
                <!-- Mobile Stacked Cards (Expand Detail + Ramah Jempol) -->
                <div class="md:hidden divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-xs">
                    @forelse ($bahanBakus as $bahan)
                        @php
                            $isMenipis = $bahan->stok_sekarang <= $bahan->stok_minimum;
                            $decStok = $bahan->stok_sekarang == floor($bahan->stok_sekarang) ? 0 : 2;
                            $decMin = $bahan->stok_minimum == floor($bahan->stok_minimum) ? 0 : 2;
                        @endphp
                        <div x-data="{ open: false }" class="p-4 space-y-2.5">
                            <button type="button" @click="open = !open"
                                class="w-full text-left flex items-center justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <span class="text-[9px] uppercase font-bold tracking-wider text-stone-400 dark:text-[#E5B567]/80 block">
                                        {{ $bahan->kategori ?: 'Umum' }}
                                    </span>
                                    <h3 class="font-heading font-bold text-sm text-stone-900 dark:text-[#F8F4EE] truncate">
                                        {{ $bahan->nama_bahan }}
                                    </h3>
                                    <span class="text-[11px] tabular-nums text-stone-500 dark:text-stone-400">
                                        Sisa: <b class="{{ $isMenipis ? 'text-[#EF4444]' : 'text-stone-800 dark:text-[#F8F4EE]' }}">
                                            {{ number_format($bahan->stok_sekarang, $decStok, ',', '.') }} {{ $bahan->satuan }}
                                        </b>
                                    </span>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    @if ($bahan->stok_sekarang <= 0)
                                        <span class="px-2.5 py-0.5 bg-rose-500/20 text-rose-700 dark:text-rose-300 font-bold rounded-full text-[10px]">Habis</span>
                                    @elseif ($isMenipis)
                                        <span class="px-2.5 py-0.5 bg-amber-500/20 text-amber-700 dark:text-[#E5B567] font-bold rounded-full text-[10px]">Menipis</span>
                                    @else
                                        <span class="px-2.5 py-0.5 bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 font-bold rounded-full text-[10px]">Aman</span>
                                    @endif
                                    <svg class="w-4 h-4 text-stone-400 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                    </svg>
                                </div>
                            </button>

                            <!-- Expandable Detail + Thumb-Friendly Actions -->
                            <div x-show="open" x-transition.duration.150ms style="display: none;"
                                class="pt-2.5 border-t border-dashed border-stone-200 dark:border-[#E5B567]/20 space-y-2.5">
                                <div class="grid grid-cols-2 gap-2 text-[11px] tabular-nums espresso-subcard p-2.5 rounded-xl">
                                    <div>
                                        <span class="text-stone-400 block text-[10px]">Stok Minimum</span>
                                        <b class="text-stone-800 dark:text-[#F8F4EE]">{{ number_format($bahan->stok_minimum, $decMin, ',', '.') }} {{ $bahan->satuan }}</b>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-stone-400 block text-[10px]">Harga / Satuan</span>
                                        <b class="text-[#B91C1C] dark:text-[#E5B567]">Rp {{ number_format($bahan->harga_satuan, 0, ',', '.') }}/{{ $bahan->satuan }}</b>
                                    </div>
                                </div>

                                <div class="grid grid-cols-3 gap-2">
                                    <button wire:click="openModalStok({{ $bahan->id }})"
                                        class="col-span-1 py-2.5 px-2 bg-emerald-500/15 hover:bg-emerald-500/25 text-emerald-700 dark:text-emerald-300 rounded-xl font-bold border border-emerald-500/30 transition text-center">
                                        Update
                                    </button>
                                    <button wire:click="editBahan({{ $bahan->id }})"
                                        class="py-2.5 px-2 espresso-subcard text-stone-700 dark:text-[#F8F4EE] rounded-xl font-bold transition text-center">
                                        Edit
                                    </button>
                                    <button wire:click="hapusBahan({{ $bahan->id }})"
                                        wire:confirm="Yakin ingin menghapus master bahan '{{ $bahan->nama_bahan }}'?"
                                        class="py-2.5 px-2 bg-rose-500/15 text-rose-700 dark:text-rose-300 border border-rose-500/30 rounded-xl font-bold transition text-center">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-stone-400 italic">
                            Belum ada data bahan baku yang sesuai.
                        </div>
                    @endforelse
                </div>

                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto text-xs">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="border-b border-stone-200 dark:border-[#E5B567]/20 text-[11px] font-semibold uppercase text-stone-500 dark:text-[#E5B567]/80 whitespace-nowrap">
                                <th class="py-3 px-4">Nama Bahan</th>
                                <th class="py-3 px-4">Kategori</th>
                                <th class="py-3 px-4">Sisa Stok</th>
                                <th class="py-3 px-4">Stok Min.</th>
                                <th class="py-3 px-4">Harga / Satuan</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-stone-700 dark:text-stone-200">
                            @forelse ($bahanBakus as $bahan)
                                @php
                                    $isMenipis = $bahan->stok_sekarang <= $bahan->stok_minimum;
                                    $decStok = $bahan->stok_sekarang == floor($bahan->stok_sekarang) ? 0 : 2;
                                    $decMin = $bahan->stok_minimum == floor($bahan->stok_minimum) ? 0 : 2;
                                @endphp
                                <tr class="hover:bg-black/5 dark:hover:bg-white/5">
                                    <td class="py-3 px-4 font-bold text-stone-900 dark:text-[#F8F4EE] whitespace-nowrap">
                                        {{ $bahan->nama_bahan }}
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <span
                                            class="px-2 py-0.5 espresso-subcard text-stone-600 dark:text-stone-300 rounded-md text-[10px] font-semibold">
                                            {{ $bahan->kategori ?: 'Umum' }}
                                        </span>
                                    </td>
                                    <td
                                        class="py-3 px-4 font-black whitespace-nowrap tabular-nums {{ $isMenipis ? 'text-[#EF4444]' : 'text-stone-900 dark:text-[#F8F4EE]' }}">
                                        {{ number_format($bahan->stok_sekarang, $decStok, ',', '.') }}
                                        {{ $bahan->satuan }}
                                    </td>
                                    <td class="py-3 px-4 text-stone-500 dark:text-stone-400 whitespace-nowrap tabular-nums">
                                        {{ number_format($bahan->stok_minimum, $decMin, ',', '.') }}
                                        {{ $bahan->satuan }}
                                    </td>
                                    <td class="py-3 px-4 font-semibold whitespace-nowrap tabular-nums text-[#B91C1C] dark:text-[#E5B567]">
                                        Rp {{ number_format($bahan->harga_satuan, 0, ',', '.') }} /
                                        {{ $bahan->satuan }}
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        @if ($bahan->stok_sekarang <= 0)
                                            <span
                                                class="px-2.5 py-0.5 bg-rose-500/20 text-rose-700 dark:text-rose-300 font-bold rounded-full text-[10px]">Stok
                                                Habis</span>
                                        @elseif ($isMenipis)
                                            <span
                                                class="px-2.5 py-0.5 bg-amber-500/20 text-amber-700 dark:text-[#E5B567] font-bold rounded-full text-[10px]">Stok
                                                Menipis</span>
                                        @else
                                            <span
                                                class="px-2.5 py-0.5 bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 font-bold rounded-full text-[10px]">Aman</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <button wire:click="openModalStok({{ $bahan->id }})"
                                                class="px-2.5 py-1 bg-emerald-500/15 hover:bg-emerald-500/25 text-emerald-700 dark:text-emerald-300 rounded-lg font-bold border border-emerald-500/30 transition">
                                                Update Stok
                                            </button>
                                            <button wire:click="editBahan({{ $bahan->id }})"
                                                class="px-2.5 py-1 espresso-subcard text-stone-700 dark:text-[#F8F4EE] rounded-lg font-bold transition">
                                                Edit
                                            </button>
                                            <button wire:click="hapusBahan({{ $bahan->id }})"
                                                wire:confirm="Yakin ingin menghapus master bahan '{{ $bahan->nama_bahan }}'?"
                                                class="px-2 py-1 bg-rose-500/15 hover:bg-rose-500/25 text-rose-700 dark:text-rose-300 border border-rose-500/30 rounded-lg font-bold transition">
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-stone-400 italic">
                                        Belum ada data bahan baku yang sesuai.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-stone-200 dark:border-[#E5B567]/15">
                    {{ $bahanBakus->links() }}
                </div>
            </div>

            <!-- Tab Log Riwayat Pemakaian & Belanja -->
            <div x-data="{ tabLog: 'pemakaian' }" class="espresso-card rounded-2xl overflow-hidden">
                <!-- Header Tab Switcher -->
                <div
                    class="p-4 border-b border-stone-200 dark:border-[#E5B567]/20 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="font-heading font-bold text-xs text-stone-800 dark:text-[#F8F4EE] uppercase tracking-wider">Catatan &amp; Histori Log Stok Gudang</h2>
                        <p class="text-[11px] text-stone-500 dark:text-stone-400">Jejak audit masuk (belanja) dan keluar (pemakaian / waste) bahan baku.</p>
                    </div>
                    <div class="flex gap-2 text-xs">
                        <button @click="tabLog = 'pemakaian'"
                            :class="tabLog === 'pemakaian' ? 'espresso-btn-crimson text-white font-bold' :
                                'espresso-subcard text-stone-600 dark:text-stone-300'"
                            class="px-3 py-1.5 rounded-xl transition">
                            Log Pemakaian &amp; Waste (- Out)
                        </button>
                        <button @click="tabLog = 'belanja'"
                            :class="tabLog === 'belanja' ? 'bg-emerald-600 text-white font-bold' :
                                'espresso-subcard text-stone-600 dark:text-stone-300'"
                            class="px-3 py-1.5 rounded-xl transition">
                            Log Belanja Bahan (+ In)
                        </button>
                    </div>
                </div>

                <!-- Log Pemakaian Produksi (Mobile Cards + Desktop Table) -->
                <div x-show="tabLog === 'pemakaian'" class="text-xs">
                    <div class="md:hidden divide-y divide-stone-200 dark:divide-[#E5B567]/15">
                        @forelse ($logPemakaian as $log)
                            <div x-data="{ open: false }" class="p-3.5 space-y-2">
                                <button type="button" @click="open = !open" class="w-full text-left flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] truncate">{{ $log->bahanBaku->nama_bahan ?? '-' }}</p>
                                        <p class="text-[10px] text-stone-400">{{ $log->created_at->format('d M Y, H:i') }}</p>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <span class="font-black text-[#EF4444] tabular-nums">
                                            -{{ number_format($log->jumlah, $log->jumlah == floor($log->jumlah) ? 0 : 2, ',', '.') }} {{ $log->satuan }}
                                        </span>
                                        <svg class="w-4 h-4 text-stone-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                        </svg>
                                    </div>
                                </button>
                                <div x-show="open" x-transition.duration.150ms style="display: none;"
                                    class="pt-2 border-t border-dashed border-stone-200 dark:border-[#E5B567]/15 text-[11px] text-stone-500 dark:text-stone-300 space-y-1">
                                    <p><b>Keterangan:</b> {{ $log->keterangan ?? '-' }}</p>
                                    <p><b>Operator:</b> {{ $log->user->name ?? 'System' }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="py-6 text-center text-stone-400 italic">Belum ada riwayat pemakaian.</div>
                        @endforelse
                    </div>

                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="border-b border-stone-200 dark:border-[#E5B567]/20 text-stone-500 dark:text-[#E5B567]/80 font-semibold uppercase whitespace-nowrap">
                                    <th class="py-3 px-4">Waktu</th>
                                    <th class="py-3 px-4">Bahan Baku</th>
                                    <th class="py-3 px-4">Jumlah Terpakai</th>
                                    <th class="py-3 px-4">Keterangan</th>
                                    <th class="py-3 px-4">Operator</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-stone-700 dark:text-stone-200">
                                @forelse ($logPemakaian as $log)
                                    <tr class="hover:bg-black/5 dark:hover:bg-white/5">
                                        <td class="py-3 px-4 text-stone-500 dark:text-stone-400 whitespace-nowrap">
                                            {{ $log->created_at->format('d M Y, H:i') }}
                                        </td>
                                        <td class="py-3 px-4 font-bold text-stone-900 dark:text-[#F8F4EE] whitespace-nowrap">
                                            {{ $log->bahanBaku->nama_bahan ?? '-' }}
                                        </td>
                                        <td class="py-3 px-4 font-black text-[#EF4444] tabular-nums whitespace-nowrap">
                                            -{{ number_format($log->jumlah, $log->jumlah == floor($log->jumlah) ? 0 : 2, ',', '.') }}
                                            {{ $log->satuan }}
                                        </td>
                                        <td class="py-3 px-4 text-stone-600 dark:text-stone-300">{{ $log->keterangan ?? '-' }}</td>
                                        <td class="py-3 px-4 font-semibold text-stone-800 dark:text-[#F8F4EE] whitespace-nowrap">
                                            {{ $log->user->name ?? 'System' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-6 text-center text-stone-400 italic">Belum ada riwayat pemakaian.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Log Belanja Bahan Baku (Mobile Cards + Desktop Table) -->
                <div x-show="tabLog === 'belanja'" class="text-xs" style="display: none;">
                    <div class="md:hidden divide-y divide-stone-200 dark:divide-[#E5B567]/15">
                        @forelse ($logBelanja as $log)
                            <div x-data="{ open: false }" class="p-3.5 space-y-2">
                                <button type="button" @click="open = !open" class="w-full text-left flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] truncate">{{ $log->bahanBaku->nama_bahan ?? '-' }}</p>
                                        <p class="text-[10px] text-stone-400">{{ $log->created_at->format('d M Y, H:i') }}</p>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0 text-right">
                                        <div>
                                            <span class="font-black text-emerald-600 dark:text-emerald-400 tabular-nums block">
                                                +{{ number_format($log->jumlah, $log->jumlah == floor($log->jumlah) ? 0 : 2, ',', '.') }} {{ $log->satuan }}
                                            </span>
                                            <span class="text-[10px] font-bold text-[#B91C1C] dark:text-[#E5B567] tabular-nums">
                                                Rp {{ number_format($log->total_biaya, 0, ',', '.') }}
                                            </span>
                                        </div>
                                        <svg class="w-4 h-4 text-stone-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                        </svg>
                                    </div>
                                </button>
                                <div x-show="open" x-transition.duration.150ms style="display: none;"
                                    class="pt-2 border-t border-dashed border-stone-200 dark:border-[#E5B567]/15 text-[11px] text-stone-500 dark:text-stone-300 space-y-1">
                                    <p><b>Keterangan:</b> {{ $log->keterangan ?? '-' }}</p>
                                    <p><b>Operator:</b> {{ $log->user->name ?? 'System' }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="py-6 text-center text-stone-400 italic">Belum ada riwayat belanja.</div>
                        @endforelse
                    </div>

                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="border-b border-stone-200 dark:border-[#E5B567]/20 text-stone-500 dark:text-[#E5B567]/80 font-semibold uppercase whitespace-nowrap">
                                    <th class="py-3 px-4">Waktu</th>
                                    <th class="py-3 px-4">Bahan Baku</th>
                                    <th class="py-3 px-4">Jumlah Dibeli</th>
                                    <th class="py-3 px-4">Total Biaya</th>
                                    <th class="py-3 px-4">Keterangan</th>
                                    <th class="py-3 px-4">Operator</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-stone-700 dark:text-stone-200">
                                @forelse ($logBelanja as $log)
                                    <tr class="hover:bg-black/5 dark:hover:bg-white/5">
                                        <td class="py-3 px-4 text-stone-500 dark:text-stone-400 whitespace-nowrap">
                                            {{ $log->created_at->format('d M Y, H:i') }}
                                        </td>
                                        <td class="py-3 px-4 font-bold text-stone-900 dark:text-[#F8F4EE] whitespace-nowrap">
                                            {{ $log->bahanBaku->nama_bahan ?? '-' }}
                                        </td>
                                        <td class="py-3 px-4 font-black text-emerald-600 dark:text-emerald-400 tabular-nums whitespace-nowrap">
                                            +{{ number_format($log->jumlah, $log->jumlah == floor($log->jumlah) ? 0 : 2, ',', '.') }}
                                            {{ $log->satuan }}
                                        </td>
                                        <td class="py-3 px-4 font-bold text-[#B91C1C] dark:text-[#E5B567] tabular-nums whitespace-nowrap">
                                            Rp {{ number_format($log->total_biaya, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3 px-4 text-stone-600 dark:text-stone-300">{{ $log->keterangan ?? '-' }}</td>
                                        <td class="py-3 px-4 font-semibold text-stone-800 dark:text-[#F8F4EE] whitespace-nowrap">
                                            {{ $log->user->name ?? 'System' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-6 text-center text-stone-400 italic">Belum ada riwayat belanja.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- MODAL FORM MASTER BAHAN BAKU -->
            @if ($showModalBahan)
                <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                    <div
                        class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 space-y-4 animate-in fade-in zoom-in duration-150">
                        <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                            <h3 class="text-base font-bold text-gray-800">
                                {{ $bahan_id ? 'Edit Master Bahan Baku' : 'Tambah Bahan Baku Baru' }}
                            </h3>
                            <button wire:click="$set('showModalBahan', false)"
                                class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
                        </div>

                        <form wire:submit.prevent="simpanBahan" class="space-y-3 text-xs">
                            <div>
                                <label class="block font-bold text-gray-700 mb-1">Nama Bahan Baku:</label>
                                <input type="text" wire:model="nama_bahan"
                                    placeholder="Contoh: Susu UHT Diamond 1L"
                                    class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-amber-500 bg-white">
                                @error('nama_bahan')
                                    <span
                                        class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-bold text-gray-700 mb-1">Kategori:</label>
                                <input type="text" wire:model="kategori"
                                    placeholder="Bahan Basah / Biji Kopi / Syrup / Kemasan"
                                    class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-amber-500 bg-white">
                                @error('kategori')
                                    <span
                                        class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block font-bold text-gray-700 mb-1">
                                        {{ $bahan_id ? 'Stok Saat Ini (Terkunci):' : 'Stok Awal:' }}
                                    </label>
                                    <input type="number" step="0.01" wire:model="stok_sekarang"
                                        @if ($bahan_id) readonly title="Gunakan tombol Update Stok untuk mengubah jumlah stok" @endif
                                        class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-amber-500 {{ $bahan_id ? 'bg-gray-100 text-gray-500 cursor-not-allowed' : 'bg-white' }} font-bold">
                                    @error('stok_sekarang')
                                        <span
                                            class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block font-bold text-gray-700 mb-1">Batas Stok Minimum:</label>
                                    <input type="number" step="0.01" wire:model="stok_minimum"
                                        class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-amber-500 bg-white font-bold">
                                    @error('stok_minimum')
                                        <span
                                            class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block font-bold text-gray-700 mb-1">Satuan Takaran:</label>
                                    <select wire:model="satuan"
                                        class="w-full pl-3 pr-8 py-2 border rounded-xl focus:ring-2 focus:ring-amber-500 bg-white font-semibold">
                                        <option value="gram">gram</option>
                                        <option value="kg">kg</option>
                                        <option value="ml">ml</option>
                                        <option value="liter">liter</option>
                                        <option value="pcs">pcs</option>
                                        <option value="set">set</option>
                                        <option value="pack">pack</option>
                                    </select>
                                    @error('satuan')
                                        <span
                                            class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block font-bold text-gray-700 mb-1">Harga Standard / Satuan
                                        (Rp):</label>
                                    <input type="number" step="any" wire:model="harga_satuan"
                                        placeholder="18000"
                                        class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-amber-500 bg-white font-bold">
                                    @error('harga_satuan')
                                        <span
                                            class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                                <button type="button" wire:click="$set('showModalBahan', false)"
                                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-xl font-bold hover:bg-gray-300 transition">Batal</button>
                                <button type="submit" wire:loading.attr="disabled"
                                    class="px-4 py-2 bg-amber-600 text-white rounded-xl font-bold hover:bg-amber-700 transition disabled:opacity-50">
                                    <span wire:loading.remove wire:target="simpanBahan">Simpan Bahan</span>
                                    <span wire:loading wire:target="simpanBahan">Menyimpan...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            <!-- MODAL FORM UPDATE STOK (BELANJA / PEMAKAIAN / WASTE) -->
            @if ($showModalStok && $selectedBahan)
                <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                    <div
                        class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 space-y-4 animate-in fade-in zoom-in duration-150">

                        <div class="flex justify-between items-start border-b border-gray-100 pb-2">
                            <div>
                                <span
                                    class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 block">Pencatatan
                                    Stok Gudang</span>
                                <h3 class="text-base font-extrabold text-gray-800">{{ $selectedBahan->nama_bahan }}
                                </h3>
                                <p class="text-[11px] text-gray-500">
                                    Stok Saat Ini:
                                    <b class="text-emerald-700 font-bold">
                                        {{ number_format($selectedBahan->stok_sekarang, 2, ',', '.') }}
                                        {{ $selectedBahan->satuan }}
                                    </b>
                                </p>
                            </div>
                            <button wire:click="$set('showModalStok', false)"
                                class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
                        </div>

                        <form wire:submit.prevent="updateStok" class="space-y-3 text-xs">
                            <div>
                                <label class="block font-bold text-gray-700 mb-1">Jenis Pencatatan Transaksi:</label>
                                <select wire:model.live="jenis_penyesuaian"
                                    class="w-full pl-3.5 pr-9 py-2 border rounded-xl focus:ring-2 focus:ring-emerald-500 bg-white font-bold text-gray-800">
                                    <option value="belanja">+ Belanja Bahan Baru (Stok Masuk / Restok)</option>
                                    <option value="pemakaian">- Pemakaian Produksi Manual (Stok Keluar)</option>
                                    <option value="rusak">- Rusak / Tumpah / Kadaluarsa (Waste)</option>
                                </select>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="{{ $jenis_penyesuaian !== 'belanja' ? 'sm:col-span-2' : '' }}">
                                    <label class="block font-bold text-gray-700 mb-1">Jumlah
                                        ({{ $selectedBahan->satuan }}):</label>
                                    <input type="number" step="0.01" wire:model.live.debounce.400ms="jumlah_jumlah"
                                        placeholder="0.00"
                                        class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-emerald-500 bg-white font-black text-gray-900">
                                    @error('jumlah_jumlah')
                                        <span
                                            class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                    @enderror
                                </div>

                                @if ($jenis_penyesuaian === 'belanja')
                                    <div>
                                        <label class="block font-bold text-gray-700 mb-1">Harga Beli / Satuan
                                            (Rp):</label>
                                        <input type="number" step="any" wire:model.live.debounce.400ms="harga_beli_satuan"
                                            placeholder="0"
                                            class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-emerald-500 bg-white font-bold text-emerald-700">
                                        @error('harga_beli_satuan')
                                            <span
                                                class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @endif
                            </div>

                            @if ($jenis_penyesuaian === 'belanja' && (float) $jumlah_jumlah > 0)
                                <div
                                    class="p-2.5 bg-emerald-50 border border-emerald-200 rounded-xl flex justify-between items-center font-bold text-[11px]">
                                    <span class="text-emerald-900">Estimasi Total Biaya Belanja:</span>
                                    <span class="text-emerald-700 text-xs font-black">
                                        Rp
                                        {{ number_format((float) $jumlah_jumlah * (float) $harga_beli_satuan, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endif

                            <div>
                                <label class="block font-bold text-gray-700 mb-1">
                                    Keterangan / Catatan
                                    {{ $jenis_penyesuaian === 'rusak' ? '(Wajib Diisi)' : '(Opsional)' }}:
                                </label>
                                <input type="text" wire:model="keterangan"
                                    placeholder="{{ $jenis_penyesuaian === 'belanja' ? 'Misal: Belanja di Toko Supplier A' : ($jenis_penyesuaian === 'rusak' ? 'Misal: Kemasan bocor / basi' : 'Misal: Racik syrup botol') }}"
                                    class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-emerald-500 bg-white">
                                @error('keterangan')
                                    <span
                                        class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                                <button type="button" wire:click="$set('showModalStok', false)"
                                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-xl font-bold hover:bg-gray-300 transition">Batal</button>
                                <button type="submit" wire:loading.attr="disabled"
                                    class="px-4 py-2 bg-emerald-600 text-white rounded-xl font-bold hover:bg-emerald-700 transition disabled:opacity-50">
                                    <span wire:loading.remove wire:target="updateStok">Simpan Perubahan Stok</span>
                                    <span wire:loading wire:target="updateStok">Memproses...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
