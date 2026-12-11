<div>
    <div class="min-h-screen">
        <!-- Unified Top Section (Seamless under transparent navbar) -->
        <div class="relative overflow-hidden border-b border-[#E5B567]/20 px-3.5 sm:px-6 pt-1 pb-4">
            <div class="max-w-7xl mx-auto relative z-10">
                <div class="rounded-2xl p-3.5 sm:p-4 bg-[#2D2019]/35 backdrop-blur-md border border-[#E5B567]/25 shadow-[inset_0_1px_0_rgba(255,244,224,0.08)] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-400/35 text-[9px] font-bold uppercase tracking-widest text-emerald-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            PERACIKAN &amp; RESEP
                        </span>
                        <h1 class="font-heading text-lg sm:text-2xl font-bold text-[#F8F4EE] tracking-tight mt-1">
                            Modul Peracikan &amp; Resep Produk
                        </h1>
                        <p class="text-[11px] sm:text-xs text-[#F8F4EE]/75 mt-0.5">
                            Kelola komposisi resep per cup dan eksekusi peracikan batch kopi di Gudang Pusat.
                        </p>
                    </div>
                    <button wire:click="openModalTambah"
                        class="px-4 py-2 espresso-btn-crimson text-white font-heading font-bold rounded-xl text-xs transition flex items-center gap-1.5 w-fit shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Varian &amp; Resep
                    </button>
                </div>
            </div>
        </div>

        <div class="p-3.5 sm:p-6 max-w-7xl mx-auto space-y-5 w-full">

            <!-- Toast Notification Bridge -->
            <x-flash-toast />

            <!-- Section 1: Form Batch Racik Kopi & Preview (Grid 2 Kolom) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5 w-full">
                <!-- Form Eksekusi Racik -->
                <div class="espresso-card p-4 sm:p-5 rounded-2xl space-y-4">
                    <div class="flex flex-wrap justify-between items-center gap-2 border-b border-stone-200 dark:border-[#E5B567]/20 pb-2.5">
                        <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-[#B91C1C] dark:text-[#E5B567]">
                            Eksekusi Peracikan Batch
                        </h2>
                        @if ($produk_id)
                            <button type="button" wire:click="gunakanKapasitasMaks"
                                title="Klik untuk mengisi jumlah porsi sesuai kapasitas maksimal stok"
                                class="px-2.5 py-0.5 {{ $maxBatchCapacity > 0 ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border-emerald-500/30 hover:bg-emerald-500/25' : 'bg-rose-500/15 text-rose-700 dark:text-rose-300 border-rose-500/30' }} border rounded-full text-[10px] font-bold transition tabular-nums">
                                Kapasitas: Maks {{ $maxBatchCapacity }} Cup
                                {{ $maxBatchCapacity > 0 ? '(Pakai Maks)' : '' }}
                            </button>
                        @endif
                    </div>

                    <div class="space-y-3 text-xs">
                        <div>
                            <label class="block font-bold text-stone-700 dark:text-stone-300 mb-1">Pilih Varian Produk:</label>
                            <select wire:model.live="produk_id"
                                class="w-full pl-3.5 pr-9 py-2.5 border border-stone-200 dark:!border-[#E5B567]/25 rounded-xl text-xs focus:ring-2 focus:ring-[#B91C1C] bg-white dark:!bg-[#140E0B] font-bold text-stone-900 dark:text-[#F8F4EE] cursor-pointer">
                                <option value="">-- Pilih Varian Produk --</option>
                                @foreach ($produks as $p)
                                    <option value="{{ $p->id }}">
                                        {{ $p->nama_produk }} (Stok Ready: {{ $p->stok_pusat ?? 0 }} Cup)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-stone-700 dark:text-stone-300 mb-1">Jumlah Porsi / Batch (Cup):</label>
                            <input type="number" wire:model.live.debounce.350ms="jumlah_cup" min="1"
                                class="w-full px-3.5 py-2.5 border border-stone-200 dark:!border-[#E5B567]/25 rounded-xl text-xs focus:ring-2 focus:ring-[#B91C1C] bg-white dark:!bg-[#140E0B] font-black text-stone-900 dark:text-[#F8F4EE] tabular-nums">
                        </div>

                        <button wire:click="prosesRacik" wire:loading.attr="disabled"
                            @if (!$produk_id || !$stokCukup || (int) $jumlah_cup < 1) disabled @endif
                            class="w-full py-2.5 espresso-btn-crimson disabled:opacity-45 disabled:cursor-not-allowed text-white font-heading font-bold rounded-xl transition text-xs flex items-center justify-center gap-2">
                            <span wire:loading.remove wire:target="prosesRacik">Proses Peracikan &amp; Auto-Deduct Stok</span>
                            <span wire:loading wire:target="prosesRacik" class="flex items-center gap-1.5">
                                <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                Memproses Peracikan Batch...
                            </span>
                        </button>
                    </div>
                </div>

                <!-- Preview Kebutuhan Bahan -->
                <div class="espresso-card p-4 sm:p-5 rounded-2xl space-y-3">
                    <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-[#B91C1C] dark:text-[#E5B567] border-b border-stone-200 dark:border-[#E5B567]/20 pb-2.5">
                        Kebutuhan Bahan Baku Mentah
                    </h2>

                    @if (!empty($previewBahan))
                        <div
                            class="divide-y divide-stone-200 dark:divide-[#E5B567]/15 border-t border-b border-stone-200 dark:border-[#E5B567]/15 my-2 max-h-56 overflow-y-auto pr-1">
                            @foreach ($previewBahan as $item)
                                <div class="py-2 flex justify-between items-center text-xs">
                                    <div>
                                        <p class="font-bold text-stone-900 dark:text-[#F8F4EE]">{{ $item['nama_bahan'] }}</p>
                                        <p class="text-stone-400 text-[10px]">Stok Gudang: {{ $item['stok_text'] }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p
                                            class="font-black tabular-nums {{ $item['cukup'] ? 'text-[#B91C1C] dark:text-[#E5B567]' : 'text-[#EF4444]' }}">
                                            -{{ $item['kebutuhan_text'] }}
                                        </p>
                                        @if (!$item['cukup'])
                                            <span class="text-[9px] text-[#EF4444] font-bold block">Stok Tidak Cukup!</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="py-12 text-center text-stone-400 text-xs italic">
                            Pilih varian produk terlebih dahulu untuk kalkulasi otomatis kebutuhan bahan.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Section 2: Daftar Varian & Resep -->
            <div class="espresso-card rounded-2xl overflow-hidden w-full">
                <div
                    class="p-4 border-b border-stone-200 dark:border-[#E5B567]/20 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-stone-800 dark:text-[#F8F4EE]">
                            Daftar Varian Produk &amp; Komposisi Resep
                        </h2>
                        <p class="text-[11px] text-stone-500 dark:text-stone-400">Master formulasi takaran per 1 cup produk.</p>
                    </div>
                    <div class="w-full sm:w-64">
                        <input type="text" wire:model.live.debounce.300ms="searchVarian"
                            placeholder="Cari varian produk..."
                            class="w-full px-3.5 py-2 border border-stone-200 dark:!border-[#E5B567]/25 rounded-xl text-xs focus:ring-2 focus:ring-[#B91C1C] bg-white dark:!bg-[#140E0B] text-stone-900 dark:text-[#F8F4EE]">
                    </div>
                </div>

                <!-- Mobile Stacked Cards (Expand Detail + Ramah Jempol) -->
                <div class="md:hidden divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-xs">
                    @forelse ($produks as $p)
                        <div x-data="{ open: false }" class="p-4 space-y-2.5">
                            <button type="button" @click="open = !open" class="w-full text-left flex items-center justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <span class="text-[9px] uppercase font-bold tracking-wider text-stone-400 dark:text-[#E5B567]/80 block">
                                        {{ $p->kategori }}
                                    </span>
                                    <h3 class="font-heading font-bold text-sm text-stone-900 dark:text-[#F8F4EE] truncate">
                                        {{ $p->nama_produk }}
                                    </h3>
                                    <span class="text-[11px] font-bold text-[#B91C1C] dark:text-[#E5B567] tabular-nums">
                                        Rp {{ number_format($p->harga_jual ?? ($p->harga ?? 0), 0, ',', '.') }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="inline-block px-2.5 py-0.5 bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 font-bold rounded-full border border-emerald-500/30 text-[10px] tabular-nums">
                                        {{ number_format($p->stok_pusat ?? 0, 0, ',', '.') }} cup
                                    </span>
                                    <svg class="w-4 h-4 text-stone-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                    </svg>
                                </div>
                            </button>

                            <div x-show="open" x-transition.duration.150ms style="display: none;"
                                class="pt-2.5 border-t border-dashed border-stone-200 dark:border-[#E5B567]/20 space-y-2.5">
                                <div>
                                    <span class="text-[10px] text-stone-400 block mb-1">Komposisi Resep (per 1 Cup):</span>
                                    <div class="flex flex-wrap gap-1">
                                        @forelse ($p->reseps as $r)
                                            <span class="inline-flex items-center px-2 py-0.5 espresso-subcard rounded text-[10px] text-stone-700 dark:text-stone-200">
                                                {{ $r->bahanBaku->nama_bahan ?? '-' }}:
                                                &nbsp;<b>{{ $this->formatSatuan($r->takaran_per_cup ?? ($r->jumlah_takaran ?? 0), $r->satuan ?? 'gram') }}</b>
                                            </span>
                                        @empty
                                            <span class="text-rose-500 italic text-[10px] font-bold">Belum ada resep!</span>
                                        @endforelse
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-2">
                                    <button wire:click="pilihUntukRacik({{ $p->id }})"
                                        class="py-2.5 border border-[#E5B567]/35 bg-[#E5B567]/15 text-stone-800 dark:text-[#E5B567] rounded-xl font-bold text-xs">
                                        Pilih Racik
                                    </button>
                                    <button wire:click="openModalEdit({{ $p->id }})"
                                        class="py-2.5 espresso-subcard text-stone-700 dark:text-[#F8F4EE] rounded-xl font-bold text-xs">
                                        Edit Resep
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-stone-400 italic">
                            Belum ada varian produk yang cocok.
                        </div>
                    @endforelse
                </div>

                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto w-full text-xs">
                    <table class="w-full text-left border-collapse min-w-full">
                        <thead>
                            <tr
                                class="border-b border-stone-200 dark:border-[#E5B567]/20 text-stone-500 dark:text-[#E5B567]/80 font-semibold uppercase whitespace-nowrap">
                                <th class="py-3 px-4">Nama Varian</th>
                                <th class="py-3 px-4">Kategori</th>
                                <th class="py-3 px-4">Stok Ready</th>
                                <th class="py-3 px-4">Harga Jual</th>
                                <th class="py-3 px-4">Komposisi Resep (per 1 Cup)</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-stone-700 dark:text-stone-200">
                            @forelse ($produks as $p)
                                <tr class="hover:bg-black/5 dark:hover:bg-white/5">
                                    <td class="py-3.5 px-4 font-bold text-stone-900 dark:text-[#F8F4EE] whitespace-nowrap">
                                        {{ $p->nama_produk }}
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span
                                            class="px-2 py-0.5 espresso-subcard text-stone-600 dark:text-stone-300 rounded text-[10px] font-semibold">
                                            {{ $p->kategori }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span
                                            class="inline-block px-2.5 py-1 bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 font-extrabold rounded-lg border border-emerald-500/30 tabular-nums">
                                            {{ number_format($p->stok_pusat ?? 0, 0, ',', '.') }} cup
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 font-extrabold text-[#B91C1C] dark:text-[#E5B567] tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($p->harga_jual ?? ($p->harga ?? 0), 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex flex-wrap gap-1.5 max-w-md">
                                            @forelse ($p->reseps as $r)
                                                <span
                                                    class="inline-flex items-center px-2 py-1 espresso-subcard rounded text-[10px] whitespace-nowrap">
                                                    {{ $r->bahanBaku->nama_bahan ?? '-' }}:
                                                    &nbsp;<b>{{ $this->formatSatuan($r->takaran_per_cup ?? ($r->jumlah_takaran ?? 0), $r->satuan ?? 'gram') }}</b>
                                                </span>
                                            @empty
                                                <span class="text-rose-500 italic text-[10px] font-bold">Belum ada resep!</span>
                                            @endforelse
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <button wire:click="pilihUntukRacik({{ $p->id }})"
                                                class="px-2.5 py-1 border border-[#E5B567]/35 bg-[#E5B567]/15 text-stone-800 dark:text-[#E5B567] rounded-lg font-bold text-[11px] transition">
                                                Pilih Racik
                                            </button>
                                            <button wire:click="openModalEdit({{ $p->id }})"
                                                class="px-3 py-1 espresso-subcard text-stone-700 dark:text-[#F8F4EE] rounded-lg font-bold text-[11px] transition">
                                                Edit Resep
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-stone-400 italic">
                                        Belum ada varian produk yang cocok.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Section 3: Histori Batch Peracikan Gudang -->
            <div class="espresso-card rounded-2xl overflow-hidden w-full">
                <div class="p-4 border-b border-stone-200 dark:border-[#E5B567]/20">
                    <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-stone-800 dark:text-[#F8F4EE]">Histori Peracikan Batch Gudang</h2>
                    <p class="text-[11px] text-stone-500 dark:text-stone-400">Jejak pemotongan bahan baku mentah otomatis akibat eksekusi peracikan batch.</p>
                </div>
                <!-- Mobile Stacked Cards (Per Produk + Expand Rincian Bahan Terpotong) -->
                <div class="md:hidden divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-xs">
                    @forelse ($historiPeracikan as $batch)
                        <div x-data="{ open: false }" class="p-3.5 space-y-2">
                            <button type="button" @click="open = !open" class="w-full text-left flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] truncate">{{ $batch['produk_label'] }}</p>
                                    <p class="text-[10px] text-stone-400">{{ $batch['waktu']->format('d M Y, H:i') }} • {{ $batch['operator'] }}</p>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="px-2 py-0.5 rounded-full bg-rose-500/15 text-[#EF4444] border border-rose-500/30 text-[10px] font-bold tabular-nums">
                                        {{ count($batch['bahans']) }} Bahan
                                    </span>
                                    <svg class="w-4 h-4 text-stone-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                    </svg>
                                </div>
                            </button>
                            <div x-show="open" x-transition.duration.150ms style="display: none;"
                                class="pt-2.5 border-t border-dashed border-stone-200 dark:border-[#E5B567]/20 space-y-1.5">
                                <span class="text-[10px] font-semibold text-stone-400 block">Rincian Bahan Terpotong:</span>
                                <div class="space-y-1">
                                    @foreach ($batch['bahans'] as $b)
                                        <div class="flex items-center justify-between espresso-subcard px-2.5 py-1.5 rounded-lg text-[11px]">
                                            <span class="font-semibold text-stone-800 dark:text-[#F8F4EE]">{{ $b['nama'] }}</span>
                                            <span class="font-bold text-[#EF4444] tabular-nums">{{ $b['jumlah_text'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="py-6 text-center text-stone-400 italic">Belum ada riwayat peracikan batch.</div>
                    @endforelse
                </div>

                <!-- Desktop Table (Per Produk + Rincian Bahan Terpotong) -->
                <div class="hidden md:block overflow-x-auto text-xs">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="border-b border-stone-200 dark:border-[#E5B567]/20 text-stone-500 dark:text-[#E5B567]/80 font-semibold uppercase whitespace-nowrap">
                                <th class="py-3 px-4">Waktu Racik</th>
                                <th class="py-3 px-4">Produk / Batch Dibuat</th>
                                <th class="py-3 px-4">Rincian Bahan Terpotong</th>
                                <th class="py-3 px-4">Operator</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-stone-700 dark:text-stone-200">
                            @forelse ($historiPeracikan as $batch)
                                <tr class="hover:bg-black/5 dark:hover:bg-white/5 align-top">
                                    <td class="py-3 px-4 text-stone-500 dark:text-stone-400 whitespace-nowrap">
                                        {{ $batch['waktu']->format('d M Y, H:i') }}
                                    </td>
                                    <td class="py-3 px-4 font-bold text-stone-900 dark:text-[#F8F4EE] whitespace-nowrap">
                                        {{ $batch['produk_label'] }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach ($batch['bahans'] as $b)
                                                <span class="inline-flex items-center px-2 py-0.5 espresso-subcard rounded text-[11px]">
                                                    {{ $b['nama'] }}:
                                                    <b class="ml-1 text-[#EF4444] tabular-nums">{{ $b['jumlah_text'] }}</b>
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 font-semibold text-stone-800 dark:text-[#F8F4EE] whitespace-nowrap">
                                        {{ $batch['operator'] }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-stone-400 italic">
                                        Belum ada riwayat peracikan batch.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- MODAL FORM VARIAN & RESEP DINAMIS -->
            @if ($showModalVarian)
                <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                    <div
                        class="bg-white rounded-2xl shadow-xl w-full max-w-2xl p-6 space-y-4 max-h-[90vh] overflow-y-auto animate-in fade-in zoom-in duration-150">
                        <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                            <h3 class="text-base font-bold text-gray-800">
                                {{ $isEditMode ? 'Edit Varian & Resep Produk' : 'Tambah Varian Baru & Resep' }}
                            </h3>
                            <button wire:click="$set('showModalVarian', false)"
                                class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
                        </div>

                        <!-- Form Informasi Produk -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <div class="sm:col-span-2">
                                <label class="block font-bold text-gray-700 mb-1">Nama Varian Produk:</label>
                                <input type="text" wire:model="nama_produk"
                                    placeholder="Contoh: Kopi Susu Butterscotch"
                                    class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-amber-500 bg-white">
                                @error('nama_produk')
                                    <span
                                        class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block font-bold text-gray-700 mb-1">Kategori:</label>
                                <select wire:model="kategori"
                                    class="w-full pl-3 pr-8 py-2 border rounded-xl focus:ring-2 focus:ring-amber-500 bg-white font-semibold">
                                    <option value="Kopi">Kopi</option>
                                    <option value="Non-Kopi">Non-Kopi</option>
                                    <option value="Snack">Snack</option>
                                </select>
                                @error('kategori')
                                    <span
                                        class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block font-bold text-gray-700 mb-1">Harga Jual (Rp):</label>
                                <input type="number" wire:model.live.debounce.400ms="harga_jual" placeholder="15000"
                                    class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-amber-500 bg-white font-bold text-amber-700">
                                @error('harga_jual')
                                    <span
                                        class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Input Komposisi Resep Dinamis -->
                        <div class="pt-3 border-t border-gray-100 space-y-3">
                            <div class="flex justify-between items-center">
                                <label class="font-bold text-xs uppercase tracking-wider text-amber-600">
                                    Komposisi Takaran (per 1 Cup)
                                </label>
                                <button type="button" wire:click="tambahRowKomposisi"
                                    class="text-xs text-amber-600 font-bold hover:underline">+ Tambah Bahan</button>
                            </div>

                            @foreach ($komposisi as $index => $row)
                                <div class="flex items-start gap-2 text-xs">
                                    <div class="flex-1">
                                        <select wire:model.live="komposisi.{{ $index }}.bahan_baku_id"
                                            class="w-full pl-3 pr-8 py-2 border rounded-xl focus:ring-2 focus:ring-amber-500 bg-white font-medium">
                                            <option value="">-- Pilih Bahan Baku --</option>
                                            @foreach ($allBahanBaku as $bb)
                                                <option value="{{ $bb->id }}">
                                                    {{ $bb->nama_bahan }} (Stok:
                                                    {{ number_format($bb->stok_sekarang, 2, ',', '.') }}
                                                    {{ $bb->satuan }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error("komposisi.{$index}.bahan_baku_id")
                                            <span
                                                class="text-[10px] text-rose-500 block font-semibold mt-0.5">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="w-28">
                                        <input type="number" step="0.01"
                                            wire:model.live.debounce.400ms="komposisi.{{ $index }}.takaran_per_cup"
                                            placeholder="Takaran"
                                            class="w-full px-3 py-2 border rounded-xl focus:ring-2 focus:ring-amber-500 bg-white font-bold">
                                        @error("komposisi.{$index}.takaran_per_cup")
                                            <span
                                                class="text-[10px] text-rose-500 block font-semibold mt-0.5">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="w-28">
                                        <select wire:model.live="komposisi.{{ $index }}.satuan"
                                            class="w-full pl-3 pr-8 py-2 border rounded-xl focus:ring-2 focus:ring-amber-500 bg-white font-semibold">
                                            <option value="gram">gram</option>
                                            <option value="ml">ml</option>
                                            <option value="pcs">pcs</option>
                                            <option value="set">set</option>
                                        </select>
                                    </div>
                                    @if (count($komposisi) > 1)
                                        <button type="button" wire:click="hapusRowKomposisi({{ $index }})"
                                            class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg font-bold text-base">&times;</button>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex justify-end gap-2 pt-4 border-t border-gray-100 text-xs">
                            <button type="button" wire:click="$set('showModalVarian', false)"
                                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-xl font-bold hover:bg-gray-300 transition">Batal</button>
                            <button type="button" wire:click="simpanVarian" wire:loading.attr="disabled"
                                class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white font-bold rounded-xl transition shadow-sm disabled:opacity-50">
                                <span wire:loading.remove wire:target="simpanVarian">
                                    {{ $isEditMode ? 'Simpan Perubahan' : 'Tambah Varian' }}
                                </span>
                                <span wire:loading wire:target="simpanVarian">Kalkulasi & Menyimpan...</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
