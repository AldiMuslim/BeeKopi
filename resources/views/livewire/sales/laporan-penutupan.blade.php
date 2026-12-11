<div>
    <div class="min-h-screen pb-8">
        <!-- Top Curved Header (Light: Warm Cream-Gold | Dark: Deep Espresso) -->
        <div class="relative overflow-hidden bg-gradient-to-br from-[#FFFDF9] via-[#FDF5E9] to-[#F5E6D0] dark:from-[#231611] dark:via-[#1A110D] dark:to-[#120C09] rounded-b-[28px] border-b border-amber-900/15 dark:border-[#E5B567]/25 px-3.5 sm:px-6 pt-3 pb-10 shadow-md">
            <svg class="pointer-events-none absolute right-0 top-0 h-full w-48 text-amber-900/10 dark:text-[#E5B567]/10" viewBox="0 0 180 180" fill="none">
                <path d="M90 15l26 15v30L90 75 64 60V30l26-15zm52 30l26 15v30l-26 15-26-15V60l26-15zm-52 60l26 15v30l-26 15-26-15v-30l26-15z" stroke="currentColor" stroke-width="1.2"/>
            </svg>

            <div class="max-w-3xl mx-auto relative z-10 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h1 class="font-heading text-xl sm:text-2xl font-bold text-stone-900 dark:text-[#F8F4EE] tracking-tight">
                            Penutupan Shift Sales
                        </h1>
                        <p class="text-xs text-stone-600 dark:text-[#C8B9A6] mt-0.5 tabular-nums">
                            Rekonsiliasi stok fisik, omzet &amp; setoran bersih ({{ number_format($total_cup_sistem, 0, ',', '.') }} Cup)
                        </p>
                    </div>
                    @if ($isLocked)
                        <div class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-100 dark:bg-rose-500/20 text-rose-700 dark:text-rose-200 rounded-xl text-xs font-bold shrink-0 border border-rose-300 dark:border-rose-400/40 self-start sm:self-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <span>Laporan Terkunci</span>
                        </div>
                    @endif
                </div>

                <!-- 2 Tile Omzet: Honey Gold (Tunai) + Adaptive Card (QRIS) -->
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="rounded-2xl p-3.5 sm:p-4 bg-gradient-to-br from-[#F2C36B] to-[#D99B38] text-[#1C120B] shadow-md space-y-1">
                        <span class="text-[11px] font-bold text-[#3B2614] block tabular-nums">
                            Omzet Tunai • {{ $total_cup_tunai }} Cup
                        </span>
                        <span class="font-heading font-extrabold text-lg sm:text-2xl block tabular-nums">
                            Rp {{ number_format($omzet_tunai, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="rounded-2xl p-3.5 sm:p-4 bg-white/85 dark:bg-white/[0.08] border border-amber-900/15 dark:border-[#E5B567]/25 text-stone-900 dark:text-[#F8F4EE] space-y-1">
                        <span class="text-[11px] font-semibold text-stone-500 dark:text-[#C8B9A6] block tabular-nums">
                            Omzet QRIS • {{ $total_cup_qris }} Cup
                        </span>
                        <span class="font-heading font-extrabold text-lg sm:text-2xl block tabular-nums">
                            Rp {{ number_format($omzet_qris, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-3.5 sm:px-6 max-w-3xl mx-auto space-y-5 -mt-5 relative z-20">

            <!-- Floating Status Pill (Sisa Fisik, Rusak, Stok Pas) -->
            <div class="flex justify-center">
                <div class="inline-flex flex-wrap items-center justify-center gap-1.5 px-3 py-2 rounded-full bg-white dark:bg-[#221611] border border-stone-200 dark:border-[#E5B567]/25 shadow-[0_8px_24px_rgba(0,0,0,0.12)]">
                    <span class="px-2.5 py-0.5 bg-stone-100 dark:bg-white/10 text-stone-700 dark:text-[#F8F4EE] font-bold rounded-full text-[11px] tabular-nums">
                        Sisa Fisik: {{ $this->sisaStokFisikTotal }} Cup
                    </span>
                    <span class="px-2.5 py-0.5 bg-rose-100 dark:bg-rose-500/20 text-rose-700 dark:text-rose-300 font-bold rounded-full text-[11px] tabular-nums">
                        Rusak: {{ $this->stokRusakTotal }} Cup
                    </span>
                    @if ($this->minumGratisTotalCup > 0)
                        <span class="px-2.5 py-0.5 bg-blue-100 dark:bg-blue-500/20 text-blue-700 dark:text-blue-300 font-bold rounded-full text-[11px] tabular-nums">
                            Gratis: {{ $this->minumGratisTotalCup }} Cup
                        </span>
                    @endif
                    @if ($this->selisihCup === 0)
                        <span class="px-2.5 py-0.5 bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 font-bold rounded-full text-[11px]">
                            ✓ Stok Pas
                        </span>
                    @elseif ($this->selisihCup > 0)
                        <span class="px-2.5 py-0.5 bg-rose-100 dark:bg-rose-500/20 text-rose-700 dark:text-rose-300 font-bold rounded-full text-[11px] tabular-nums">
                            Selisih {{ $this->selisihCup }} Cup
                        </span>
                    @else
                        <span class="px-2.5 py-0.5 bg-amber-100 dark:bg-amber-500/20 text-amber-800 dark:text-amber-300 font-bold rounded-full text-[11px] tabular-nums">
                            Lebih {{ abs($this->selisihCup) }} Cup
                        </span>
                    @endif
                </div>
            </div>

            <!-- Toast Notification Bridge -->
            <x-flash-toast />

            <!-- Lock / Rejection Banner Warning -->
            @if ($isRejected && !$isLocked)
                <div
                    class="p-4 bg-rose-500/15 border border-rose-500/35 rounded-2xl flex items-start gap-3 text-rose-900 dark:text-rose-200 text-xs">
                    <svg class="w-5 h-5 text-rose-600 dark:text-rose-400 shrink-0 mt-0.5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div class="space-y-1">
                        <div class="font-bold">Laporan Ditolak Management — Silakan Revisi &amp; Kirim Ulang</div>
                        <div>Alasan penolakan: <b>{{ $catatanPenolakan ?: 'Tidak ada catatan.' }}</b></div>
                    </div>
                </div>
            @elseif ($isLocked)
                <div
                    class="p-4 bg-amber-500/15 border border-[#E5B567]/40 rounded-2xl flex items-center gap-3 text-amber-900 dark:text-[#F8F4EE] text-xs">
                    <svg class="w-5 h-5 text-[#E5B567] shrink-0" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <b>Perhatian:</b> Laporan shift tanggal {{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }}
                        telah dikirim dan berada dalam status <b>Read-Only</b>. Anda tidak dapat mengubah angka opname
                        atau mengirim ulang laporan ini.
                    </div>
                </div>
            @endif

            <form wire:submit.prevent="kirimLaporan" class="space-y-5">

                <!-- Section 1: Ringkasan Omzet Sistem & Detail Cup Terjual -->
                <div id="step-omzet" class="espresso-card p-4 sm:p-5 rounded-2xl space-y-4">
                    <div
                        class="flex items-center justify-between gap-2 border-b border-stone-200 dark:border-[#E5B567]/20 pb-3">
                        <div>
                            <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-[#B91C1C] dark:text-[#E5B567]">
                                1. Omzet Terdaftar Sistem
                            </h2>
                            <p class="text-[11px] text-stone-500 dark:text-stone-400">Rekap transaksi otomatis dari sistem kasir hari ini.</p>
                        </div>
                        <span
                            class="px-2.5 py-1 rounded-full border border-[#E5B567]/40 bg-[#E5B567]/15 text-stone-800 dark:text-[#E5B567] font-bold text-xs tabular-nums shrink-0">
                            Total {{ number_format($total_cup_sistem, 0, ',', '.') }} Cup
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="p-3.5 rounded-xl bg-emerald-500/10 border border-emerald-500/30 space-y-1">
                            <div class="flex justify-between items-center gap-1">
                                <span class="text-emerald-800 dark:text-emerald-300 font-semibold">Omzet Tunai</span>
                                <span
                                    class="px-1.5 py-0.5 bg-emerald-500/20 text-emerald-800 dark:text-emerald-200 font-bold rounded-full text-[10px] tabular-nums">
                                    {{ $total_cup_tunai }} Cup
                                </span>
                            </div>
                            <span class="font-heading font-bold text-emerald-700 dark:text-emerald-300 text-base sm:text-lg block tabular-nums">
                                Rp {{ number_format($omzet_tunai, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="p-3.5 rounded-xl bg-blue-500/10 border border-blue-500/30 space-y-1">
                            <div class="flex justify-between items-center gap-1">
                                <span class="text-blue-800 dark:text-blue-300 font-semibold">Omzet QRIS</span>
                                <span class="px-1.5 py-0.5 bg-blue-500/20 text-blue-800 dark:text-blue-200 font-bold rounded-full text-[10px] tabular-nums">
                                    {{ $total_cup_qris }} Cup
                                </span>
                            </div>
                            <span class="font-heading font-bold text-blue-700 dark:text-blue-300 text-base sm:text-lg block tabular-nums">
                                Rp {{ number_format($omzet_qris, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-2 pt-1">
                        <div class="flex justify-between items-center">
                            <p class="text-xs font-bold text-stone-800 dark:text-[#F8F4EE]">Rincian Varian Menu Terjual</p>
                            <span class="text-[10px] text-stone-400 tabular-nums">{{ count($rincian_produk) }} Jenis Varian</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @forelse ($rincian_produk as $item)
                                <div
                                    class="flex justify-between items-center text-xs py-2 px-3 espresso-subcard rounded-xl">
                                    <div class="flex items-center gap-2 overflow-hidden">
                                        <span
                                            class="px-2 py-0.5 espresso-btn-crimson text-white font-bold text-[11px] rounded-md shrink-0 tabular-nums">
                                            {{ $item->total_cup }} cup
                                        </span>
                                        <span class="font-bold text-stone-800 dark:text-[#F8F4EE] truncate">
                                            {{ $item->produk->nama_produk ?? 'Produk' }}
                                        </span>
                                    </div>
                                    <span class="font-bold text-stone-700 dark:text-[#E5B567] shrink-0 ml-2 tabular-nums">
                                        Rp {{ number_format($item->total_nominal, 0, ',', '.') }}
                                    </span>
                                </div>
                            @empty
                                <div
                                    class="col-span-full py-3.5 px-3 text-center text-stone-400 text-xs italic espresso-subcard rounded-xl">
                                    Belum ada transaksi terdaftar untuk shift ini.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Section 2: Opname Fisik Cup Per Varian Menu -->
                <div id="step-opname" class="espresso-card p-4 sm:p-5 rounded-2xl space-y-4">
                    <div
                        class="flex flex-col gap-2.5 border-b border-stone-200 dark:border-[#E5B567]/20 pb-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-[#B91C1C] dark:text-[#E5B567]">
                                2. Opname Fisik Cup Per Menu
                            </h2>
                            <div class="flex gap-1.5 flex-wrap items-center">
                                <span
                                    class="px-2 py-0.5 bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 font-bold rounded-full text-[10px] border border-emerald-500/30 tabular-nums">
                                    Sisa Fisik: {{ $this->sisaStokFisikTotal }} Cup
                                </span>
                                <span
                                    class="px-2 py-0.5 bg-rose-500/15 text-rose-700 dark:text-rose-300 font-bold rounded-full text-[10px] border border-rose-500/30 tabular-nums">
                                    Rusak/Tumpah: {{ $this->stokRusakTotal }} Cup
                                </span>
                                @if ($this->minumGratisTotalCup > 0)
                                    <span
                                        class="px-2 py-0.5 bg-blue-500/15 text-blue-700 dark:text-blue-300 font-bold rounded-full text-[10px] border border-blue-500/30 tabular-nums">
                                        Minum Gratis: {{ $this->minumGratisTotalCup }} Cup
                                    </span>
                                @endif

                                <!-- Discrepancy Badge -->
                                @if ($this->selisihCup === 0)
                                    <span class="px-2 py-0.5 bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 font-bold rounded-full text-[10px] border border-emerald-500/35">
                                        Stok Pas (0 Selisih)
                                    </span>
                                @elseif ($this->selisihCup > 0)
                                    <span
                                        class="px-2 py-0.5 bg-rose-500/20 text-rose-700 dark:text-rose-300 font-bold rounded-full text-[10px] border border-rose-500/35">
                                        Ada Selisih {{ $this->selisihCup }} Cup
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 bg-amber-500/20 text-amber-700 dark:text-amber-300 font-bold rounded-full text-[10px] border border-amber-500/35">
                                        Fisik Lebih {{ abs($this->selisihCup) }} Cup
                                    </span>
                                @endif
                            </div>
                        </div>

                        <p class="text-[11px] text-stone-500 dark:text-stone-400">
                            Nilai Sisa Stok Sekarang bersifat permanen (otomatis mengikuti stok sistem lapak). Isi kolom Rusak/Tumpah jika ada cup rusak atau tumpah:
                        </p>
                    </div>

                    <div class="space-y-2.5">
                        @forelse ($stokLapaks as $stok)
                            @php
                                $pId = $stok->produk_id;
                                $terjualMenu = $terjual_per_produk[$pId] ?? 0;
                                $stokSebelumTerjual = $stok->jumlah_stok + $terjualMenu;
                                $sisaTampil = $this->getSisaTampilPerProduk($stok->produk_id, (int) $stok->jumlah_stok);
                                $gambarProduk = !empty($stok->produk?->gambar) ? asset('storage/' . $stok->produk->gambar) : null;
                            @endphp
                            <div
                                class="espresso-subcard p-3 rounded-xl flex items-center justify-between gap-2.5 text-xs">
                                <div class="flex items-center gap-2.5 min-w-0 flex-1">
                                    <!-- Mini Drink Thumbnail -->
                                    @if ($gambarProduk)
                                        <div class="w-10 h-11 rounded-lg shrink-0 flex items-center justify-center bg-stone-100 dark:bg-black/30 p-1">
                                            <img src="{{ $gambarProduk }}" alt="{{ $stok->produk->nama_produk ?? 'Produk' }}"
                                                class="h-full w-auto object-contain drop-shadow-sm">
                                        </div>
                                    @else
                                        <div class="w-9 h-9 rounded-lg shrink-0 flex items-center justify-center border border-[#E5B567]/20 bg-gradient-to-b from-[#3d261c] to-[#1c1410] text-[#E5B567]">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 8h12l-1.2 11a2 2 0 0 1-2 1.8H9.2a2 2 0 0 1-2-1.8L6 8Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14" />
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <span class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] block text-xs sm:text-sm truncate">
                                            {{ $stok->produk->nama_produk ?? 'Produk' }}
                                        </span>
                                        <p class="text-[10px] sm:text-[11px] text-stone-500 dark:text-stone-400 tabular-nums mt-0.5">
                                            Stok Sebelum Terjual: <b class="text-stone-700 dark:text-stone-200">{{ $stokSebelumTerjual }} cup</b>
                                            • Terjual (Sistem): <b class="text-[#B91C1C] dark:text-[#E5B567]">{{ $terjualMenu }} cup</b>
                                            • Sisa: <b class="text-emerald-600 dark:text-emerald-400">{{ $sisaTampil }} cup</b>
                                        </p>
                                    </div>
                                </div>

                                <!-- Tactile Rusak/Tumpah Stepper -->
                                <div class="flex items-center gap-1.5 shrink-0" x-data>
                                    <span class="text-[10px] font-semibold text-stone-400 hidden sm:inline">Rusak:</span>
                                    <div class="inline-flex items-center rounded-lg border border-stone-300 dark:border-[#E5B567]/30 bg-white dark:!bg-[#140E0B] overflow-hidden">
                                        <button type="button" @disabled($isLocked)
                                            @click="const el = $refs.rusak{{ $pId }}; const v = Math.max(0, (parseInt(el.value) || 0) - 1); el.value = v; el.dispatchEvent(new Event('input', { bubbles: true }));"
                                            class="w-7 h-7 flex items-center justify-center font-bold text-stone-600 dark:text-stone-300 hover:bg-black/5 dark:hover:bg-white/10 disabled:opacity-40">-</button>
                                        <input type="number" min="0" x-ref="rusak{{ $pId }}"
                                            wire:model.live.debounce.400ms="rusak_per_produk.{{ $stok->produk_id }}" placeholder="0"
                                            onfocus="this.select()" @disabled($isLocked)
                                            class="w-10 h-7 px-1 border-0 text-center text-xs font-bold text-rose-700 dark:text-rose-400 bg-transparent focus:ring-0 tabular-nums [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                        <button type="button" @disabled($isLocked)
                                            @click="const el = $refs.rusak{{ $pId }}; const v = (parseInt(el.value) || 0) + 1; el.value = v; el.dispatchEvent(new Event('input', { bubbles: true }));"
                                            class="w-7 h-7 flex items-center justify-center font-bold text-[#B91C1C] dark:text-[#E5B567] hover:bg-black/5 dark:hover:bg-white/10 disabled:opacity-40">+</button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="py-4 text-center text-stone-400 text-xs italic">
                                Belum ada menu terdaftar pada stok lapak ini.
                            </div>
                        @endforelse
                    </div>

                    <div>
                        <label class="block font-medium text-stone-700 dark:text-stone-300 mb-1 text-xs">
                            Keterangan Cup Rusak / Tumpah
                            @if ($this->stokRusakTotal > 0)
                                <span class="text-rose-500 font-bold">(Wajib Diisi) *</span>
                            @else
                                (Opsional)
                            @endif
                        </label>
                        <input type="text" wire:model="alasan_stok_rusak"
                            placeholder="Contoh: 2 cup rusak di jalan saat pengantaran dari produksi / 1 cup tumpah"
                            @disabled($isLocked)
                            class="w-full px-3 py-2 border border-stone-200 dark:!border-[#E5B567]/25 rounded-xl text-xs focus:ring-2 focus:ring-[#B91C1C] bg-white dark:!bg-[#140E0B] text-stone-900 dark:text-[#F8F4EE] disabled:opacity-50">
                        @error('alasan_stok_rusak')
                            <span class="text-rose-500 text-[11px] block mt-1 font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Section 3: Pengeluaran Operasional Lapak -->
                <div id="step-biaya" class="espresso-card p-4 sm:p-5 rounded-2xl space-y-4">
                    <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-[#B91C1C] dark:text-[#E5B567] border-b border-stone-200 dark:border-[#E5B567]/20 pb-2">
                        3. Pengeluaran Operasional Lapak
                    </h2>

                    <div
                        class="espresso-gold-card p-3.5 rounded-xl flex justify-between items-center text-xs">
                        <div>
                            <span class="text-stone-900 dark:text-[#F8F4EE] font-bold block">Uang Makan Staff (Potongan Wajib Harian)</span>
                            <span class="text-[10px] text-stone-600 dark:text-[#E5B567]/80 italic">Ditentukan Management</span>
                        </div>
                        <span class="font-heading font-bold text-stone-900 dark:text-[#E5B567] text-sm tabular-nums">
                            Rp {{ number_format($uang_makan, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="space-y-3 pt-1">
                        <label class="block font-bold text-stone-800 dark:text-[#F8F4EE] text-xs">
                            Pengeluaran Lainnya (Beli Es Batu, Parkir, dll):
                        </label>

                        @if (!$isLocked)
                            <div class="flex flex-col sm:flex-row gap-2">
                                <input type="text" wire:model="nama_item_input"
                                    placeholder="Nama pengeluaran (misal: Beli Es Batu)"
                                    class="flex-1 px-3 py-2 border border-stone-200 dark:!border-[#E5B567]/25 rounded-xl text-xs focus:ring-2 focus:ring-[#B91C1C] bg-white dark:!bg-[#140E0B] text-stone-900 dark:text-[#F8F4EE]">
                                <div class="flex gap-2">
                                    <input type="number" wire:model="nominal_item_input" placeholder="Nominal (Rp)"
                                        onfocus="this.select()"
                                        class="flex-1 sm:w-36 px-3 py-2 border border-stone-200 dark:!border-[#E5B567]/25 rounded-xl text-xs focus:ring-2 focus:ring-[#B91C1C] bg-white dark:!bg-[#140E0B] text-stone-900 dark:text-[#F8F4EE] tabular-nums">
                                    <button type="button" wire:click="tambahPengeluaran"
                                        class="px-4 py-2 espresso-btn-crimson text-white font-bold text-xs rounded-xl transition whitespace-nowrap">
                                        + Tambah
                                    </button>
                                </div>
                            </div>
                            @error('nama_item_input')
                                <span class="text-rose-500 text-[11px] block">{{ $message }}</span>
                            @enderror
                            @error('nominal_item_input')
                                <span class="text-rose-500 text-[11px] block">{{ $message }}</span>
                            @enderror
                        @endif

                        <div class="espresso-subcard rounded-xl overflow-hidden mt-3">
                            <!-- Mobile Stacked Cards -->
                            <div class="md:hidden divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-xs">
                                @forelse ($item_pengeluaran as $index => $item)
                                    <div class="p-3.5 flex items-center justify-between gap-2">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-stone-800 dark:text-[#F8F4EE] truncate">{{ $item['nama'] }}</p>
                                            <p class="font-bold text-[#B91C1C] dark:text-[#E5B567] tabular-nums mt-0.5">
                                                Rp {{ number_format($item['nominal'], 0, ',', '.') }}
                                            </p>
                                        </div>
                                        @if (!$isLocked)
                                            <button type="button" wire:click="hapusPengeluaran({{ $index }})"
                                                class="px-3 py-2 rounded-xl bg-rose-500/15 text-rose-600 dark:text-rose-300 border border-rose-500/30 font-bold text-[11px] shrink-0">
                                                Hapus
                                            </button>
                                        @endif
                                    </div>
                                @empty
                                    <div class="py-4 text-center text-stone-400 italic">
                                        Belum ada pengeluaran lain yang ditambahkan.
                                    </div>
                                @endforelse
                                @if (count($item_pengeluaran) > 0)
                                    <div class="p-3.5 bg-amber-500/10 flex items-center justify-between font-bold border-t border-[#E5B567]/25">
                                        <span class="text-stone-800 dark:text-[#F8F4EE]">Total Pengeluaran Lain:</span>
                                        <span class="text-[#B91C1C] dark:text-[#E5B567] font-black tabular-nums">
                                            Rp {{ number_format($this->pengeluaranLainTotal, 0, ',', '.') }}
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <!-- Desktop Table -->
                            <table class="hidden md:table w-full text-left text-xs">
                                <thead>
                                    <tr
                                        class="border-b border-stone-200 dark:border-[#E5B567]/15 text-stone-500 dark:text-[#E5B567]/80 font-semibold uppercase text-[10px]">
                                        <th class="py-2.5 px-3">Detail Pengeluaran</th>
                                        <th class="py-2.5 px-3">Nominal</th>
                                        @if (!$isLocked)
                                            <th class="py-2.5 px-3 text-center">Aksi</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-stone-700 dark:text-stone-200">
                                    @forelse ($item_pengeluaran as $index => $item)
                                        <tr>
                                            <td class="py-2.5 px-3 font-semibold text-stone-800 dark:text-[#F8F4EE]">{{ $item['nama'] }}</td>
                                            <td class="py-2.5 px-3 font-bold text-[#B91C1C] dark:text-[#E5B567] tabular-nums">
                                                Rp {{ number_format($item['nominal'], 0, ',', '.') }}
                                            </td>
                                            @if (!$isLocked)
                                                <td class="py-2.5 px-3 text-center">
                                                    <button type="button"
                                                        wire:click="hapusPengeluaran({{ $index }})"
                                                        class="text-rose-600 dark:text-rose-400 hover:underline font-bold text-[11px]">
                                                        Hapus
                                                    </button>
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ $isLocked ? '2' : '3' }}"
                                                class="py-4 text-center text-stone-400 italic">
                                                Belum ada pengeluaran lain yang ditambahkan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                @if (count($item_pengeluaran) > 0)
                                    <tfoot>
                                        <tr class="bg-amber-500/10 font-bold text-stone-800 dark:text-[#F8F4EE] border-t border-[#E5B567]/25">
                                            <td class="py-2.5 px-3">Total Pengeluaran Lain:</td>
                                            <td colspan="{{ $isLocked ? '1' : '2' }}"
                                                class="py-2.5 px-3 text-[#B91C1C] dark:text-[#E5B567] font-black tabular-nums">
                                                Rp {{ number_format($this->pengeluaranLainTotal, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Minum Gratis (Staff & Tamu) - Potong Stok Saja -->
                <div id="step-gratis" class="espresso-card p-4 sm:p-5 rounded-2xl space-y-4">
                    <div
                        class="flex items-start justify-between gap-2 border-b border-stone-200 dark:border-[#E5B567]/20 pb-3">
                        <div>
                            <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-[#B91C1C] dark:text-[#E5B567]">
                                4. Minum Gratis (Staff &amp; Tamu)
                            </h2>
                            <p class="text-[11px] text-stone-500 dark:text-stone-400 mt-0.5">
                                Isi jumlah orang terlebih dahulu, lalu lengkapi nama, alasan, dan minuman per orang.
                                <b class="text-stone-700 dark:text-[#F8F4EE]">Hanya memotong stok lapak, tidak memotong setoran bersih.</b>
                            </p>
                        </div>
                        <span
                            class="px-2.5 py-1 rounded-full border border-[#E5B567]/40 bg-[#E5B567]/15 text-stone-800 dark:text-[#E5B567] font-bold text-xs tabular-nums shrink-0">
                            Total: {{ $this->minumGratisTotalCup }} Cup
                        </span>
                    </div>

                    <!-- Step 1: Input Jumlah Orang -->
                    <div class="espresso-subcard flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs p-3.5 rounded-xl">
                        <div class="space-y-0.5">
                            <label class="block font-bold text-stone-800 dark:text-[#F8F4EE]">Berapa Orang yang Minum Gratis / Datang?</label>
                            <span class="text-[11px] text-stone-500 dark:text-stone-400 block">Isi <b>0</b> jika tidak ada, atau tambah jumlah orang untuk mengisi detailnya.</span>
                        </div>
                        <div class="flex items-center gap-2 shrink-0" x-data>
                            <div class="inline-flex items-center rounded-lg border border-stone-300 dark:border-[#E5B567]/30 bg-white dark:!bg-[#140E0B] overflow-hidden">
                                <button type="button" @disabled($isLocked)
                                    @click="const el = $refs.minumGratisInput; const v = Math.max(0, (parseInt(el.value) || 0) - 1); el.value = v; el.dispatchEvent(new Event('input', { bubbles: true }));"
                                    class="w-8 h-8 flex items-center justify-center font-bold text-stone-600 dark:text-stone-300 hover:bg-black/5 dark:hover:bg-white/10 disabled:opacity-40">-</button>
                                <input type="number" min="0" max="50" x-ref="minumGratisInput"
                                    wire:model.live.debounce.400ms="minum_gratis_orang"
                                    @disabled($isLocked) onfocus="this.select()" placeholder="0"
                                    class="w-12 h-8 px-1 border-0 text-center text-sm font-bold text-stone-900 dark:text-[#F8F4EE] bg-transparent focus:ring-0 tabular-nums [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                <button type="button" @disabled($isLocked)
                                    @click="const el = $refs.minumGratisInput; const v = Math.min(50, (parseInt(el.value) || 0) + 1); el.value = v; el.dispatchEvent(new Event('input', { bubbles: true }));"
                                    class="w-8 h-8 flex items-center justify-center font-bold text-[#B91C1C] dark:text-[#E5B567] hover:bg-black/5 dark:hover:bg-white/10 disabled:opacity-40">+</button>
                            </div>
                            <span class="text-xs font-semibold text-stone-600 dark:text-stone-300">Orang</span>
                        </div>
                    </div>
                    @error('minum_gratis_orang')
                        <span class="text-rose-500 text-[11px] block font-semibold">{{ $message }}</span>
                    @enderror

                    <!-- Step 2: Detail Per Orang (Nama, Alasan, Minum Apa, Jumlah Cup) -->
                    @if (count($minum_gratis_items) > 0)
                        <div class="space-y-3">
                            @foreach ($minum_gratis_items as $index => $item)
                                <div wire:key="minum-gratis-{{ $index }}"
                                    class="p-3.5 espresso-subcard rounded-xl space-y-3 text-xs">
                                    <div class="flex items-center justify-between border-b border-stone-200 dark:border-[#E5B567]/15 pb-2">
                                        <span class="px-2.5 py-0.5 bg-[#E5B567]/20 text-stone-800 dark:text-[#E5B567] border border-[#E5B567]/30 font-bold rounded-full text-[11px]">
                                            Orang #{{ $index + 1 }}
                                        </span>
                                        @if (!$isLocked)
                                            <button type="button" wire:click="hapusBarisMinumGratis({{ $index }})"
                                                class="px-2 py-0.5 text-rose-600 dark:text-rose-400 hover:underline rounded font-bold text-[11px] transition">
                                                Hapus
                                            </button>
                                        @endif
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-[11px] font-bold text-stone-700 dark:text-stone-300 mb-1">
                                                Nama <span class="text-rose-500">*</span>
                                            </label>
                                            <input type="text" wire:model="minum_gratis_items.{{ $index }}.nama"
                                                @disabled($isLocked) placeholder="Misal: Budi"
                                                class="w-full px-3 py-2 border border-stone-200 dark:!border-[#E5B567]/25 rounded-lg text-xs focus:ring-2 focus:ring-[#B91C1C] bg-white dark:!bg-[#140E0B] text-stone-900 dark:text-[#F8F4EE] disabled:opacity-50">
                                            @error("minum_gratis_items.{$index}.nama")
                                                <span class="text-rose-500 text-[10px] block mt-1 font-semibold">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div>
                                            <label class="block text-[11px] font-bold text-stone-700 dark:text-stone-300 mb-1">
                                                Alasan / Status <span class="text-rose-500">*</span>
                                            </label>
                                            <input type="text" wire:model="minum_gratis_items.{{ $index }}.alasan"
                                                @disabled($isLocked) placeholder="Misal: Brand Ambassador / Staff / Teman"
                                                class="w-full px-3 py-2 border border-stone-200 dark:!border-[#E5B567]/25 rounded-lg text-xs focus:ring-2 focus:ring-[#B91C1C] bg-white dark:!bg-[#140E0B] text-stone-900 dark:text-[#F8F4EE] disabled:opacity-50">
                                            @error("minum_gratis_items.{$index}.alasan")
                                                <span class="text-rose-500 text-[10px] block mt-1 font-semibold">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div>
                                            <label class="block text-[11px] font-bold text-stone-700 dark:text-stone-300 mb-1">
                                                Minum Apa <span class="text-rose-500">*</span>
                                            </label>
                                            <select wire:model.live="minum_gratis_items.{{ $index }}.produk_id"
                                                @disabled($isLocked)
                                                class="w-full pl-3.5 pr-9 py-2 border border-stone-200 dark:!border-[#E5B567]/25 rounded-lg text-xs focus:ring-2 focus:ring-[#B91C1C] bg-white dark:!bg-[#140E0B] text-stone-900 dark:text-[#F8F4EE] disabled:opacity-50">
                                                <option value="">-- Pilih Menu --</option>
                                                @foreach ($stokLapaks as $stok)
                                                    <option value="{{ $stok->produk_id }}">
                                                        {{ $stok->produk->nama_produk ?? 'Produk' }} (Sisa: {{ $stok->jumlah_stok }} cup)
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error("minum_gratis_items.{$index}.produk_id")
                                                <span class="text-rose-500 text-[10px] block mt-1 font-semibold">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div>
                                            <label class="block text-[11px] font-bold text-stone-700 dark:text-stone-300 mb-1">
                                                Jumlah Cup <span class="text-rose-500">*</span>
                                            </label>
                                            <input type="number" min="1" max="50"
                                                wire:model.live.debounce.400ms="minum_gratis_items.{{ $index }}.jumlah_cup"
                                                @disabled($isLocked) onfocus="this.select()"
                                                class="w-full px-3 py-2 border border-stone-200 dark:!border-[#E5B567]/25 rounded-lg text-xs font-bold focus:ring-2 focus:ring-[#B91C1C] bg-white dark:!bg-[#140E0B] text-stone-900 dark:text-[#F8F4EE] disabled:opacity-50 tabular-nums">
                                            @error("minum_gratis_items.{$index}.jumlah_cup")
                                                <span class="text-rose-500 text-[10px] block mt-1 font-semibold">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Section 5: Dark Summary Bar Setoran Tunai Bersih & Submit -->
                <div id="step-setoran" class="rounded-2xl p-4 sm:p-5 bg-[#1A120E] border border-[#E5B567]/30 shadow-xl text-[#F8F4EE] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#E5B567] block">
                            SETORAN TUNAI BERSIH
                        </span>
                        <span class="text-[11px] text-[#C8B9A6] block mt-0.5">
                            Tunai &minus; Uang Makan &amp; Pengeluaran Lain
                        </span>
                        <span class="font-heading text-2xl sm:text-3xl font-extrabold text-[#F8F4EE] tabular-nums block mt-1">
                            Rp {{ number_format($this->setoranBersih, 0, ',', '.') }}
                        </span>
                    </div>

                    @if (!$isLocked)
                        <button type="submit" wire:loading.attr="disabled"
                            wire:confirm="Yakin ingin mengirim laporan penutupan shift ini? Setelah dikirim data akan dikunci dan stok rusak/minum gratis akan dipotong."
                            class="w-full sm:w-auto px-6 py-3.5 rounded-full espresso-btn-crimson text-white font-heading font-bold transition text-xs sm:text-sm flex items-center justify-center gap-2 disabled:opacity-50 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span wire:loading.remove wire:target="kirimLaporan">{{ $isRejected ? 'Kirim Ulang Laporan' : 'Kirim Laporan' }}</span>
                            <span wire:loading wire:target="kirimLaporan">Menyimpan...</span>
                        </button>
                    @else
                        <button type="button" disabled
                            class="w-full sm:w-auto px-5 py-3 bg-stone-800 text-stone-400 font-bold rounded-full cursor-not-allowed text-xs flex items-center justify-center gap-2 border border-stone-700 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <span>Terkunci</span>
                        </button>
                    @endif
                </div>
            </form>

        </div>
    </div>
</div>
