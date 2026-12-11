<div>
    <!-- CSS Khusus Cetak Surat Jalan agar bersih di kertas -->
    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            #printableArea,
            #printableArea * {
                visibility: visible;
            }

            #printableArea {
                position: fixed;
                left: 0;
                top: 0;
                width: 100%;
                padding: 20px;
                background: #ffffff !important;
                color: #000000 !important;
            }
        }
    </style>

    <div class="min-h-screen">
        <!-- Unified Top Section (Seamless under transparent navbar) -->
        <div class="relative overflow-hidden border-b border-[#E5B567]/20 px-3.5 sm:px-6 pt-1 pb-4">
            <div class="max-w-7xl mx-auto space-y-3 relative z-10">
                <!-- Hero Banner Card -->
                <div class="rounded-2xl p-3.5 sm:p-4 bg-[#2D2019]/35 backdrop-blur-md border border-[#E5B567]/25 shadow-[inset_0_1px_0_rgba(255,244,224,0.08)] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-400/35 text-[9px] font-bold uppercase tracking-widest text-emerald-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            PRODUKSI &amp; GUDANG PUSAT
                        </span>
                        <h1 class="font-heading text-lg sm:text-2xl font-bold text-[#F8F4EE] tracking-tight mt-1">
                            Monitoring Restock &amp; Dispatch Gudang
                        </h1>
                        <p class="text-[11px] sm:text-xs text-[#F8F4EE]/75 mt-0.5">
                            Pantau stok siap jual Gudang Pusat, verifikasi barang, dan cetak surat jalan armada Lapak.
                        </p>
                    </div>
                    <a href="{{ route('produksi.racik-kopi') }}"
                        class="px-4 py-2 espresso-btn-crimson text-white font-heading font-bold rounded-xl text-xs transition flex items-center gap-1.5 w-fit shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Racik Kopi Baru
                    </a>
                </div>

                <!-- Compact 4-Column Stats Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3">
                    <div class="espresso-card p-2.5 sm:p-3 rounded-xl">
                        <p class="text-[9px] sm:text-[10px] text-stone-500 dark:text-[#F8F4EE]/70 font-medium uppercase truncate">Total Stok Siap Jual</p>
                        <p class="font-heading text-sm sm:text-lg font-bold text-[#B91C1C] dark:text-[#E5B567] tabular-nums mt-0.5">
                            {{ number_format($totalStokPusat, 0, ',', '.') }}
                            <span class="text-[11px] font-medium text-stone-500 dark:text-stone-400">cup</span>
                        </p>
                    </div>

                    <div wire:click="$set('onlyKritis', false)"
                        class="espresso-card p-2.5 sm:p-3 rounded-xl cursor-pointer transition {{ !$onlyKritis ? '!border-[#E5B567]/50' : '' }}">
                        <p class="text-[9px] sm:text-[10px] text-stone-500 dark:text-[#F8F4EE]/70 font-medium uppercase truncate">Total Varian Menu</p>
                        <p class="font-heading text-sm sm:text-lg font-bold text-stone-900 dark:text-[#F8F4EE] tabular-nums mt-0.5">
                            {{ $totalVarian }}
                            <span class="text-[11px] font-medium text-stone-500 dark:text-stone-400">varian</span>
                        </p>
                    </div>

                    <div wire:click="toggleFilterKritis"
                        class="espresso-card p-2.5 sm:p-3 rounded-xl cursor-pointer transition {{ $onlyKritis ? '!border-[#EF4444] ring-1 ring-[#EF4444]/40' : '' }}">
                        <div class="flex justify-between items-center gap-1">
                            <p class="text-[9px] sm:text-[10px] text-stone-500 dark:text-[#F8F4EE]/70 font-medium uppercase truncate">Perlu Diracik (&lt; 10)</p>
                            @if ($onlyKritis)
                                <span class="text-[8px] bg-rose-500/20 text-rose-300 px-1.5 py-0.5 rounded font-bold shrink-0">Aktif</span>
                            @endif
                        </div>
                        <p class="font-heading text-sm sm:text-lg font-bold tabular-nums mt-0.5 {{ $stokKritisCount > 0 ? 'text-[#EF4444]' : 'text-emerald-500 dark:text-emerald-400' }}">
                            {{ $stokKritisCount }}
                            <span class="text-[11px] font-medium text-stone-500 dark:text-stone-400">menu</span>
                        </p>
                    </div>

                    <div class="espresso-card p-2.5 sm:p-3 rounded-xl">
                        <p class="text-[9px] sm:text-[10px] text-stone-500 dark:text-[#F8F4EE]/70 font-medium uppercase truncate">Distribusi Hari Ini</p>
                        <p class="font-heading text-sm sm:text-lg font-bold text-blue-600 dark:text-blue-400 tabular-nums mt-0.5">
                            {{ number_format($distribusiHariIni, 0, ',', '.') }}
                            <span class="text-[11px] font-medium text-stone-500 dark:text-stone-400">cup</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-3.5 sm:p-6 max-w-7xl mx-auto space-y-5 w-full">

            <!-- Toast Notification Bridge -->
            <x-flash-toast />

            <!-- Section 2: Rincian Stok Varian (Gudang Pusat) -->
            <div class="espresso-card p-4 sm:p-5 rounded-2xl space-y-4">
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-stone-200 dark:border-[#E5B567]/20 pb-3">
                    <div>
                        <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-[#B91C1C] dark:text-[#E5B567]">
                            Rincian Stok Varian Siap Jual (Gudang Pusat)
                        </h2>
                        <p class="text-[11px] text-stone-500 dark:text-stone-400">
                            Pantau ketersediaan fisik produk per varian sebelum disiapkan untuk pengiriman lapak.
                        </p>
                    </div>

                    <!-- Filter Kategori Varian -->
                    <div class="flex flex-wrap items-center gap-1.5 text-xs">
                        @foreach (['' => 'Semua', 'Kopi' => 'Kopi', 'Non-Kopi' => 'Non-Kopi', 'Snack' => 'Snack'] as $kVal => $kLabel)
                            <button wire:click="$set('kategoriFilter', '{{ $kVal }}')"
                                class="px-3 py-1 rounded-full font-bold transition {{ $kategoriFilter === $kVal ? 'espresso-btn-crimson text-white' : 'espresso-subcard text-stone-600 dark:text-stone-300 hover:border-[#E5B567]/50' }}">
                                {{ $kLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Grid Card Varian -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-2.5 sm:gap-3 text-xs">
                    @forelse ($varians as $v)
                        <div
                            class="espresso-subcard p-3 rounded-xl flex flex-col justify-between space-y-2.5 {{ $v->stok_pusat < 10 ? '!border-[#EF4444]/40' : '' }}">
                            <div>
                                <span class="text-[9px] text-stone-400 dark:text-[#E5B567]/80 uppercase font-bold tracking-wider block">{{ $v->kategori }}</span>
                                <p class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] truncate mt-0.5" title="{{ $v->nama_produk }}">
                                    {{ $v->nama_produk }}
                                </p>
                            </div>

                            <div class="space-y-2 pt-2 border-t border-stone-200 dark:border-[#E5B567]/15">
                                <div class="flex justify-between items-center">
                                    <span
                                        class="font-heading font-bold text-sm tabular-nums {{ $v->stok_pusat < 10 ? 'text-[#EF4444]' : 'text-[#B91C1C] dark:text-[#E5B567]' }}">
                                        {{ number_format($v->stok_pusat, 0, ',', '.') }}
                                        <span class="text-[10px] font-normal text-stone-400">cup</span>
                                    </span>
                                    @if ($v->stok_pusat < 10)
                                        <span class="px-1.5 py-0.5 bg-rose-500/20 text-rose-700 dark:text-rose-300 font-bold rounded-full text-[9px]">Menipis</span>
                                    @else
                                        <span class="px-1.5 py-0.5 bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 font-bold rounded-full text-[9px]">Aman</span>
                                    @endif
                                </div>

                                <a href="{{ route('produksi.racik-kopi', ['produk_id' => $v->id]) }}"
                                    class="w-full block text-center py-1.5 rounded-lg text-[10px] font-bold border border-[#E5B567]/35 bg-[#E5B567]/15 text-stone-800 dark:text-[#E5B567] hover:bg-[#E5B567]/25 transition">
                                    + Racik Batch
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-6 text-center text-stone-400 italic">
                            Tidak ada varian produk pada kategori/filter ini.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Section 3: Filter Tab Workflow & Daftar Pengiriman -->
            <div class="space-y-3">
                <div
                    class="espresso-card p-3.5 sm:p-4 rounded-2xl flex flex-col sm:flex-row gap-3 items-center justify-between">
                    <!-- Workflow Tabs Gudang -->
                    <div class="flex flex-wrap items-center gap-1.5 text-xs w-full sm:w-auto">
                        <button wire:click="setTabFilter('semua')"
                            class="px-3 py-1.5 rounded-xl font-bold transition {{ $tabFilter === 'semua' ? 'espresso-btn-crimson text-white' : 'espresso-subcard text-stone-600 dark:text-stone-300' }}">
                            Semua Riwayat
                        </button>
                        <button wire:click="setTabFilter('pending')"
                            class="px-3 py-1.5 rounded-xl font-bold transition flex items-center gap-1.5 {{ $tabFilter === 'pending' ? 'espresso-btn-crimson text-white' : 'espresso-subcard text-stone-600 dark:text-stone-300' }}">
                            <span>Perlu Disiapkan</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] tabular-nums {{ $tabFilter === 'pending' ? 'bg-white/20 text-white' : 'bg-amber-500/20 text-amber-700 dark:text-[#E5B567]' }}">
                                {{ $countPending }}
                            </span>
                        </button>
                        <button wire:click="setTabFilter('dalam_transit')"
                            class="px-3 py-1.5 rounded-xl font-bold transition flex items-center gap-1.5 {{ $tabFilter === 'dalam_transit' ? 'bg-blue-600 text-white' : 'espresso-subcard text-stone-600 dark:text-stone-300' }}">
                            <span>Dalam Transit</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] tabular-nums {{ $tabFilter === 'dalam_transit' ? 'bg-white/20 text-white' : 'bg-blue-500/20 text-blue-700 dark:text-blue-300' }}">
                                {{ $countTransit }}
                            </span>
                        </button>
                        <button wire:click="setTabFilter('selesai')"
                            class="px-3 py-1.5 rounded-xl font-bold transition flex items-center gap-1.5 {{ $tabFilter === 'selesai' ? 'bg-emerald-600 text-white' : 'espresso-subcard text-stone-600 dark:text-stone-300' }}">
                            <span>Selesai</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] tabular-nums {{ $tabFilter === 'selesai' ? 'bg-white/20 text-white' : 'bg-emerald-500/20 text-emerald-700 dark:text-emerald-300' }}">
                                {{ $countSelesai }}
                            </span>
                        </button>
                    </div>

                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <input type="text" wire:model.live.debounce.300ms="search"
                            placeholder="Cari Kode Distribusi / Lapak..."
                            class="w-full sm:w-64 px-3.5 py-2 border border-stone-200 dark:!border-[#E5B567]/25 rounded-xl text-xs focus:ring-2 focus:ring-[#B91C1C] bg-white dark:!bg-[#140E0B] text-stone-900 dark:text-[#F8F4EE]">
                    </div>
                </div>

                <div class="espresso-card rounded-2xl overflow-hidden w-full">
                    <div class="p-4 border-b border-stone-200 dark:border-[#E5B567]/20">
                        <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-stone-800 dark:text-[#F8F4EE]">Daftar Pengiriman Stok Lapak</h2>
                    </div>

                    <!-- Mobile Stacked Card List (Expand Detail + Ramah Jempol) -->
                    <div class="md:hidden divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-xs">
                        @forelse ($requests as $req)
                            <div x-data="{ open: false }" class="p-4 space-y-2.5">
                                <button type="button" @click="open = !open" class="w-full text-left flex items-center justify-between gap-2">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] text-sm">#{{ $req->kode_distribusi }}</span>
                                            <span class="text-[11px] text-stone-400">{{ \Carbon\Carbon::parse($req->tanggal)->format('d M Y') }}</span>
                                        </div>
                                        <p class="font-semibold text-stone-700 dark:text-stone-200 mt-0.5 truncate">
                                            {{ $req->lapak->nama_lapak ?? '-' }}
                                            <span class="text-[#B91C1C] dark:text-[#E5B567] font-bold tabular-nums ml-1">
                                                • {{ $req->details->sum(fn($d) => $d->jumlah_cup ?? ($d->jumlah ?? 0)) }} cup
                                            </span>
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        @if ($req->status === 'diterima')
                                            <span class="px-2.5 py-0.5 bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 font-bold rounded-full text-[10px]">Diterima</span>
                                        @elseif ($req->status === 'ditolak')
                                            <span class="px-2.5 py-0.5 bg-rose-500/15 text-rose-700 dark:text-rose-300 border border-rose-500/30 font-bold rounded-full text-[10px]">Ditolak</span>
                                        @elseif ($req->status === 'dalam_transit')
                                            <span class="px-2.5 py-0.5 bg-blue-500/15 text-blue-700 dark:text-blue-300 border border-blue-500/30 font-bold rounded-full text-[10px]">Transit</span>
                                        @else
                                            <span class="px-2.5 py-0.5 bg-amber-500/15 text-amber-700 dark:text-[#E5B567] border border-amber-500/30 font-bold rounded-full text-[10px]">Siapkan</span>
                                        @endif
                                        <svg class="w-4 h-4 text-stone-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                        </svg>
                                    </div>
                                </button>

                                <div x-show="open" x-transition.duration.150ms style="display: none;"
                                    class="pt-2.5 border-t border-dashed border-stone-200 dark:border-[#E5B567]/20 space-y-2.5">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ($req->details as $d)
                                            <span class="inline-flex items-center px-2 py-0.5 espresso-subcard rounded text-[11px] text-stone-700 dark:text-stone-200">
                                                {{ $d->produk->nama_produk ?? 'Produk' }}: <b class="ml-1 text-[#B91C1C] dark:text-[#E5B567] tabular-nums">{{ $d->jumlah_cup ?? ($d->jumlah ?? 0) }} cup</b>
                                            </span>
                                        @endforeach
                                    </div>

                                    @if ($req->catatan)
                                        <p class="text-[11px] text-stone-500 dark:text-stone-300 italic"><b>Catatan:</b> {{ $req->catatan }}</p>
                                    @endif

                                    <div class="grid grid-cols-2 gap-2">
                                        <button wire:click="openModalDetail({{ $req->id }})"
                                            class="py-2.5 px-3 espresso-subcard text-stone-800 dark:text-[#F8F4EE] font-bold rounded-xl text-xs text-center">
                                            Detail &amp; Dispatch
                                        </button>
                                        <button wire:click="openSuratJalan({{ $req->id }})"
                                            class="py-2.5 px-3 rounded-xl border border-[#E5B567]/35 bg-[#E5B567]/15 text-stone-800 dark:text-[#E5B567] font-bold text-xs text-center">
                                            Surat Jalan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="py-8 text-center text-stone-400 italic">
                                Belum ada data pengiriman stok yang sesuai.
                            </div>
                        @endforelse
                    </div>

                    <!-- Desktop Table -->
                    <div class="hidden md:block overflow-x-auto w-full">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr
                                    class="border-b border-stone-200 dark:border-[#E5B567]/20 text-stone-500 dark:text-[#E5B567]/80 font-semibold uppercase whitespace-nowrap">
                                    <th class="py-3 px-4">Tanggal</th>
                                    <th class="py-3 px-4">Kode Distribusi</th>
                                    <th class="py-3 px-4">Outlet / Lapak</th>
                                    <th class="py-3 px-4">Total Item</th>
                                    <th class="py-3 px-4">Status Pengiriman</th>
                                    <th class="py-3 px-4 text-center">Aksi Gudang</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-stone-700 dark:text-stone-200">
                                @forelse ($requests as $req)
                                    <tr class="hover:bg-black/5 dark:hover:bg-white/5">
                                        <td class="py-3.5 px-4 whitespace-nowrap text-stone-500 dark:text-stone-400">
                                            {{ \Carbon\Carbon::parse($req->tanggal)->format('d M Y') }}
                                        </td>
                                        <td class="py-3.5 px-4 font-bold text-stone-900 dark:text-[#F8F4EE] whitespace-nowrap">
                                            #{{ $req->kode_distribusi }}
                                        </td>
                                        <td class="py-3.5 px-4 font-semibold text-stone-800 dark:text-stone-200 whitespace-nowrap">
                                            {{ $req->lapak->nama_lapak ?? '-' }}
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap font-bold text-[#B91C1C] dark:text-[#E5B567] tabular-nums">
                                            {{ $req->details->sum(fn($d) => $d->jumlah_cup ?? ($d->jumlah ?? 0)) }} cup
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            @if ($req->status === 'diterima')
                                                <span
                                                    class="px-2.5 py-1 bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 font-bold rounded-full text-[10px]">Diterima
                                                    Lapak</span>
                                            @elseif ($req->status === 'ditolak')
                                                <span
                                                    class="px-2.5 py-1 bg-rose-500/15 text-rose-700 dark:text-rose-300 border border-rose-500/30 font-bold rounded-full text-[10px]">Ditolak
                                                    / Selisih</span>
                                            @elseif ($req->status === 'dalam_transit')
                                                <span
                                                    class="px-2.5 py-1 bg-blue-500/15 text-blue-700 dark:text-blue-300 border border-blue-500/30 font-bold rounded-full text-[10px]">Dalam
                                                    Transit</span>
                                            @else
                                                <span
                                                    class="px-2.5 py-1 bg-amber-500/15 text-amber-700 dark:text-[#E5B567] border border-amber-500/30 font-bold rounded-full text-[10px]">Perlu
                                                    Disiapkan</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <button wire:click="openModalDetail({{ $req->id }})"
                                                    class="px-2.5 py-1 espresso-subcard text-stone-700 dark:text-[#F8F4EE] font-bold rounded-lg text-[11px] transition">
                                                    Detail &amp; Dispatch
                                                </button>
                                                <button wire:click="openSuratJalan({{ $req->id }})"
                                                    class="px-2.5 py-1 border border-[#E5B567]/35 bg-[#E5B567]/15 text-stone-800 dark:text-[#E5B567] font-bold rounded-lg text-[11px] transition">
                                                    Surat Jalan
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-stone-400 italic">
                                            Belum ada data pengiriman stok yang sesuai.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 border-t border-stone-200 dark:border-[#E5B567]/15">
                        {{ $requests->links() }}
                    </div>
                </div>
            </div>

            <!-- MODAL DETAIL & KONFIRMASI DISPATCH GUDANG -->
            @if ($showModalDetail && $selectedRequest)
                <div class="fixed inset-0 bg-black/75 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                    <div
                        class="espresso-card rounded-2xl shadow-2xl w-full max-w-xl p-5 sm:p-6 space-y-4 max-h-[90vh] overflow-y-auto text-xs">
                        <div class="flex justify-between items-start gap-3 border-b border-stone-200 dark:border-[#E5B567]/20 pb-3.5">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-amber-700 dark:text-[#E5B567]">
                                    Konfirmasi Dispatch Gudang
                                </p>
                                <h3 class="font-heading text-base sm:text-lg font-bold text-stone-900 dark:text-[#F8F4EE] tabular-nums mt-0.5">
                                    Verifikasi Pengiriman Stok #{{ $selectedRequest->kode_distribusi }}
                                </h3>
                                <p class="text-stone-500 dark:text-[#C8B9A6] text-[11px] mt-0.5">
                                    Lapak Tujuan: <strong class="text-stone-800 dark:text-[#E5B567]">{{ $selectedRequest->lapak->nama_lapak ?? '-' }}</strong>
                                </p>
                            </div>
                            <button type="button" wire:click="$set('showModalDetail', false)"
                                class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 dark:text-[#C8B9A6] dark:hover:text-[#F8F4EE] transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div class="grid grid-cols-2 gap-3 espresso-subcard p-3.5 rounded-xl text-[11px]">
                            <div>
                                <span class="text-stone-500 dark:text-[#C8B9A6] block text-[10px] uppercase font-semibold">Petugas Terkait</span>
                                <span class="font-bold text-stone-800 dark:text-[#F8F4EE] mt-0.5 block">
                                    {{ $selectedRequest->pengirim->name ?? 'Management / Gudang' }}
                                </span>
                            </div>
                            <div>
                                <span class="text-stone-500 dark:text-[#C8B9A6] block text-[10px] uppercase font-semibold">Tanggal Instruksi</span>
                                <span class="font-bold text-stone-800 dark:text-[#F8F4EE] tabular-nums mt-0.5 block">
                                    {{ \Carbon\Carbon::parse($selectedRequest->tanggal)->format('d M Y') }}
                                </span>
                            </div>
                        </div>

                        <!-- Table Rincian Item + Check Ketersediaan Stok Gudang -->
                        <div class="space-y-2">
                            <h4 class="font-heading font-bold text-amber-700 dark:text-[#E5B567] uppercase tracking-wider text-[11px]">
                                Pengecekan Fisik Stok Gudang Pusat
                            </h4>
                            <div class="divide-y divide-stone-200 dark:divide-[#E5B567]/15 border border-stone-200 dark:border-[#E5B567]/20 rounded-xl overflow-hidden">
                                @php $isAllStockReady = true; @endphp
                                @foreach ($selectedRequest->details as $detail)
                                    @php
                                        $qty = $detail->jumlah_cup ?? ($detail->jumlah ?? 0);
                                        $stokPusatSekarang = $detail->produk->stok_pusat ?? 0;
                                        $isReady = $stokPusatSekarang >= $qty;
                                        if (!$isReady) {
                                            $isAllStockReady = false;
                                        }
                                    @endphp
                                    <div class="p-3.5 flex justify-between items-center gap-3 bg-white/80 dark:bg-[#1C1410]/70">
                                        <div class="min-w-0">
                                            <p class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] truncate">
                                                {{ $detail->produk->nama_produk ?? 'Produk' }}
                                            </p>
                                            <p class="text-[11px] text-stone-500 dark:text-[#C8B9A6] tabular-nums mt-0.5">
                                                Stok Pusat Tersedia: <strong class="text-stone-800 dark:text-[#F8F4EE]">{{ $stokPusatSekarang }} cup</strong>
                                            </p>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <span class="font-heading font-extrabold text-amber-700 dark:text-[#E5B567] text-sm tabular-nums block">
                                                {{ $qty }} cup
                                            </span>
                                            @if ($selectedRequest->status === 'pending')
                                                @if ($isReady)
                                                    <span class="inline-flex px-2 py-0.5 mt-0.5 rounded-full text-[10px] bg-emerald-100 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300 font-bold">
                                                        Stok Cukup
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-2 py-0.5 mt-0.5 rounded-full text-[10px] bg-red-100 text-red-700 dark:bg-red-950/70 dark:text-red-300 font-bold">
                                                        Defisit (-{{ $qty - $stokPusatSekarang }} Cup)
                                                    </span>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        @if ($selectedRequest->catatan)
                            <div class="p-3.5 bg-amber-50/80 dark:bg-[#E5B567]/10 border border-amber-200 dark:border-[#E5B567]/25 rounded-xl text-stone-700 dark:text-[#F8F4EE]">
                                <span class="font-bold text-amber-800 dark:text-[#E5B567] block mb-0.5">Catatan Instruksi Management:</span>
                                <p>{{ $selectedRequest->catatan }}</p>
                            </div>
                        @endif

                        @if ($selectedRequest->status === 'pending')
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-600 dark:text-[#C8B9A6] mb-1.5">
                                    Catatan Pengiriman Gudang / Kurir (Opsional)
                                </label>
                                <input type="text" wire:model="catatan_gudang"
                                    placeholder="Contoh: Dikirim via Kurir Ahmad / Box Pendingin #1"
                                    class="w-full px-3.5 py-2.5 text-xs sm:text-sm border border-stone-300 dark:border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] focus:border-transparent bg-white dark:bg-[#1C1410]/90 text-stone-900 dark:text-[#F8F4EE] placeholder-stone-400 dark:placeholder-[#C8B9A6]/50">
                            </div>
                        @elseif ($selectedRequest->catatan_gudang)
                            <div class="p-3.5 bg-blue-50/80 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-500/30 rounded-xl text-stone-700 dark:text-blue-200">
                                <span class="font-bold text-blue-800 dark:text-blue-300 block mb-0.5">Catatan Pengiriman Gudang:</span>
                                <p>{{ $selectedRequest->catatan_gudang }}</p>
                            </div>
                        @endif

                        @if ($selectedRequest->catatan_sales)
                            <div class="p-3.5 bg-emerald-50/80 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-500/30 rounded-xl text-stone-700 dark:text-emerald-200">
                                <span class="font-bold text-emerald-800 dark:text-emerald-300 block mb-0.5">Catatan Konfirmasi Sales Lapak:</span>
                                <p>{{ $selectedRequest->catatan_sales }}</p>
                            </div>
                        @endif

                        <!-- Action Buttons Gudang -->
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2.5 pt-3 border-t border-stone-200 dark:border-[#E5B567]/20">
                            <button type="button" wire:click="openSuratJalan({{ $selectedRequest->id }})"
                                class="w-full sm:w-auto px-4 py-2.5 bg-stone-100 hover:bg-stone-200 dark:bg-[#1C1410] dark:hover:bg-[#2D2019] text-stone-800 dark:text-[#E5B567] border border-stone-200 dark:border-[#E5B567]/30 font-bold rounded-xl transition inline-flex items-center justify-center gap-1.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span>Cetak Surat Jalan</span>
                            </button>

                            <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                                <button type="button" wire:click="$set('showModalDetail', false)"
                                    class="w-full sm:w-auto px-4 py-2.5 bg-stone-200 hover:bg-stone-300 dark:bg-[#2D2019] dark:hover:bg-[#3B2A21] text-stone-800 dark:text-[#F8F4EE] rounded-xl font-bold transition">
                                    Tutup
                                </button>

                                @if ($selectedRequest->status === 'pending')
                                    <button type="button" wire:click="konfirmasiSiapKirim({{ $selectedRequest->id }})"
                                        wire:loading.attr="disabled" @if (!$isAllStockReady) disabled @endif
                                        class="espresso-btn-crimson w-full sm:w-auto px-4 py-2.5 disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold rounded-xl transition shadow-sm">
                                        <span wire:loading.remove wire:target="konfirmasiSiapKirim">
                                            Konfirmasi Barang Siap &amp; Dispatch
                                        </span>
                                        <span wire:loading wire:target="konfirmasiSiapKirim">Memproses...</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- MODAL SURAT JALAN (PRINTABLE DELIVERY MANIFEST) -->
            @if ($showSuratJalan && $selectedRequest)
                <div class="fixed inset-0 bg-black/75 backdrop-blur-sm z-50 flex items-center justify-center p-4 print:p-0 print:bg-white print:fixed print:inset-0">
                    <div
                        class="espresso-card rounded-2xl shadow-2xl w-full max-w-2xl p-5 sm:p-6 space-y-5 max-h-[95vh] overflow-y-auto print:shadow-none print:max-w-none print:max-h-none print:bg-white print:text-black print:border-0">
                        <div class="flex justify-between items-center border-b border-stone-200 dark:border-[#E5B567]/20 pb-3 print:border-gray-300">
                            <div>
                                <h2 class="font-heading text-lg font-black text-stone-900 dark:text-[#F8F4EE] uppercase tracking-wide print:text-black">
                                    Surat Jalan Pengiriman Stok
                                </h2>
                                <p class="text-xs text-stone-500 dark:text-[#C8B9A6] print:text-gray-600">
                                    Bee Kopi Management &amp; Distribution System
                                </p>
                            </div>
                            <button type="button" wire:click="$set('showSuratJalan', false)"
                                class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 dark:text-[#C8B9A6] dark:hover:text-[#F8F4EE] print:hidden">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Print Container -->
                        <div id="printableArea" class="space-y-4 text-xs text-stone-800 dark:text-[#F8F4EE] print:text-black">
                            <div class="border-b-2 border-gray-800 pb-2 mb-2 hidden print:block">
                                <h1 class="text-base font-black uppercase">BEE KOPI - SURAT JALAN DISTRIBUSI GUDANG PUSAT</h1>
                            </div>

                            <div class="grid grid-cols-2 gap-4 border-b border-stone-200 dark:border-[#E5B567]/15 pb-3 print:border-gray-200">
                                <div>
                                    <p class="text-stone-400 dark:text-[#C8B9A6] text-[10px] uppercase font-bold print:text-gray-500">Kode Pengiriman:</p>
                                    <p class="font-heading font-extrabold text-sm text-amber-700 dark:text-[#E5B567] tabular-nums print:text-black">
                                        #{{ $selectedRequest->kode_distribusi }}
                                    </p>
                                    <p class="text-stone-400 dark:text-[#C8B9A6] text-[10px] uppercase font-bold mt-2 print:text-gray-500">Tanggal Kirim:</p>
                                    <p class="font-bold tabular-nums">
                                        {{ \Carbon\Carbon::parse($selectedRequest->tanggal)->format('d F Y') }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-stone-400 dark:text-[#C8B9A6] text-[10px] uppercase font-bold print:text-gray-500">Lapak Tujuan:</p>
                                    <p class="font-heading font-extrabold text-sm text-stone-900 dark:text-[#F8F4EE] print:text-black">
                                        {{ $selectedRequest->lapak->nama_lapak ?? '-' }}
                                    </p>
                                    <p class="text-stone-500 dark:text-[#C8B9A6] print:text-gray-600">
                                        {{ $selectedRequest->lapak->lokasi ?? 'Outlet Bee Kopi' }}
                                    </p>
                                </div>
                            </div>

                            <div class="overflow-x-auto rounded-xl border border-stone-200 dark:border-[#E5B567]/20 print:rounded-none print:border-gray-300">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-stone-100 dark:bg-[#1C1410] text-stone-700 dark:text-[#E5B567] font-bold uppercase text-[10px] border-b border-stone-200 dark:border-[#E5B567]/20 print:bg-gray-100 print:text-black print:border-gray-300">
                                            <th class="p-2.5 text-center w-10">No</th>
                                            <th class="p-2.5">Nama Varian Produk</th>
                                            <th class="p-2.5">Kategori</th>
                                            <th class="p-2.5 text-right">Jumlah (Cup)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/10 print:divide-gray-300">
                                        @php $grandTotalCup = 0; @endphp
                                        @foreach ($selectedRequest->details as $index => $detail)
                                            @php
                                                $qty = $detail->jumlah_cup ?? ($detail->jumlah ?? 0);
                                                $grandTotalCup += $qty;
                                            @endphp
                                            <tr>
                                                <td class="p-2.5 text-center tabular-nums">{{ $index + 1 }}</td>
                                                <td class="p-2.5 font-bold">{{ $detail->produk->nama_produk ?? '-' }}</td>
                                                <td class="p-2.5 text-stone-500 dark:text-[#C8B9A6] print:text-gray-700">{{ $detail->produk->kategori ?? '-' }}</td>
                                                <td class="p-2.5 text-right font-black tabular-nums">{{ $qty }} cup</td>
                                            </tr>
                                        @endforeach
                                        <tr class="bg-stone-50 dark:bg-[#1C1410]/70 font-black border-t border-stone-200 dark:border-[#E5B567]/20 print:bg-gray-50 print:border-gray-300">
                                            <td colspan="3" class="p-2.5 text-right uppercase">Total Keseluruhan Muatan:</td>
                                            <td class="p-2.5 text-right text-amber-700 dark:text-[#E5B567] tabular-nums print:text-black">
                                                {{ $grandTotalCup }} cup
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            @if ($selectedRequest->catatan_gudang || $selectedRequest->catatan)
                                <div class="p-3 espresso-subcard rounded-xl text-[11px] print:bg-white print:border print:border-gray-300">
                                    <strong>Catatan:</strong>
                                    {{ $selectedRequest->catatan_gudang ?? $selectedRequest->catatan }}
                                </div>
                            @endif

                            <!-- Signatures Field -->
                            <div class="grid grid-cols-3 gap-4 pt-8 text-center text-[11px]">
                                <div>
                                    <p class="text-stone-400 dark:text-[#C8B9A6] mb-12 print:text-gray-600">Petugas Gudang,</p>
                                    <p class="font-bold border-t border-stone-300 dark:border-[#E5B567]/30 pt-1 print:border-gray-400">{{ auth()->user()->name }}</p>
                                </div>
                                <div>
                                    <p class="text-stone-400 dark:text-[#C8B9A6] mb-12 print:text-gray-600">Kurir / Pengirim,</p>
                                    <p class="font-bold border-t border-stone-300 dark:border-[#E5B567]/30 pt-1 print:border-gray-400">( ............................ )</p>
                                </div>
                                <div>
                                    <p class="text-stone-400 dark:text-[#C8B9A6] mb-12 print:text-gray-600">Penerima Lapak,</p>
                                    <p class="font-bold border-t border-stone-300 dark:border-[#E5B567]/30 pt-1 print:border-gray-400">
                                        {{ $selectedRequest->penerima->name ?? '( ............................ )' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end gap-2.5 pt-3 border-t border-stone-200 dark:border-[#E5B567]/20 print:hidden">
                            <button type="button" wire:click="$set('showSuratJalan', false)"
                                class="px-4 py-2.5 bg-stone-200 hover:bg-stone-300 dark:bg-[#2D2019] dark:hover:bg-[#3B2A21] text-stone-800 dark:text-[#F8F4EE] rounded-xl font-bold transition">
                                Batal
                            </button>
                            <button type="button" onclick="window.print()"
                                class="espresso-btn-crimson px-4 py-2.5 text-white font-bold rounded-xl transition shadow-sm inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                <span>Cetak Dokumen</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
