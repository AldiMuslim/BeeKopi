<div>
    <div class="min-h-screen">
        <!-- Unified Top Section (Seamless under transparent navbar) -->
        <div class="relative overflow-hidden border-b border-[#E5B567]/20 px-3.5 sm:px-6 pt-1 pb-4">
            <div class="max-w-7xl mx-auto space-y-3 relative z-10">
                <!-- Hero & Filter Control -->
                <div class="rounded-2xl p-3.5 sm:p-4 bg-[#2D2019]/35 backdrop-blur-md border border-[#E5B567]/25 shadow-[inset_0_1px_0_rgba(255,244,224,0.08)] flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-400/35 text-[9px] font-bold uppercase tracking-widest text-emerald-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            ANALYTICS &amp; TREND
                        </span>
                        <h1 class="font-heading text-lg sm:text-2xl font-bold text-[#F8F4EE] tracking-tight mt-1">
                            Analisis Trend Penjualan
                        </h1>
                        <p class="text-[11px] sm:text-xs text-[#F8F4EE]/75 mt-0.5">
                            Evaluasi produk terlaris, jam sibuk transaksi, rasio pembayaran, dan performa lapak.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 espresso-subcard p-2 rounded-xl text-xs">
                        <!-- Dropdown Filter Lapak -->
                        <select wire:model.live="lapak_id"
                            class="px-3 py-1.5 border border-stone-200 dark:!border-[#E5B567]/25 rounded-lg focus:ring-2 focus:ring-[#B91C1C] bg-white dark:!bg-[#140E0B] font-semibold text-stone-800 dark:text-[#F8F4EE]">
                            <option value="">Semua Lapak (Keseluruhan)</option>
                            @foreach ($lapaks as $lpk)
                                <option value="{{ $lpk->id }}">{{ $lpk->nama_lapak }}</option>
                            @endforeach
                        </select>

                        <!-- Dropdown Filter Periode Waktu -->
                        <select wire:model.live="periode"
                            class="px-3 py-1.5 border border-stone-200 dark:!border-[#E5B567]/25 rounded-lg focus:ring-2 focus:ring-[#B91C1C] bg-white dark:!bg-[#140E0B] font-semibold text-stone-800 dark:text-[#F8F4EE]">
                            <option value="hari_ini">Hari Ini</option>
                            <option value="7_hari">7 Hari Terakhir</option>
                            <option value="15_hari">15 Hari Terakhir</option>
                            <option value="30_hari">30 Hari Terakhir</option>
                            <option value="bulan_ini">Bulan Ini</option>
                            <option value="custom">-- Rentang Tanggal Kustom --</option>
                        </select>

                        <!-- Form Date Picker jika Periode Custom -->
                        @if ($periode === 'custom')
                            <div class="flex items-center gap-1.5 pt-1 sm:pt-0 border-t sm:border-t-0 sm:border-l border-stone-200 dark:border-[#E5B567]/20 sm:pl-2">
                                <input type="date" wire:model.live="tanggal_mulai"
                                    class="px-2 py-1 border border-stone-200 dark:!border-[#E5B567]/25 rounded-lg text-xs font-semibold text-stone-800 dark:text-[#F8F4EE] bg-white dark:!bg-[#140E0B] focus:ring-2 focus:ring-[#B91C1C]">
                                <span class="text-stone-400 font-bold">s/d</span>
                                <input type="date" wire:model.live="tanggal_selesai"
                                    class="px-2 py-1 border border-stone-200 dark:!border-[#E5B567]/25 rounded-lg text-xs font-semibold text-stone-800 dark:text-[#F8F4EE] bg-white dark:!bg-[#140E0B] focus:ring-2 focus:ring-[#B91C1C]">
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Row 1: KPI Summary Cards -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3 text-xs">
                    <div class="espresso-card p-3 sm:p-3.5 rounded-xl space-y-1">
                        <span class="text-stone-500 dark:text-[#F8F4EE]/70 text-[10px] font-semibold block uppercase tracking-wider">Total Omzet</span>
                        <span class="font-heading text-base sm:text-xl font-bold text-[#B91C1C] dark:text-[#E5B567] block tabular-nums">
                            Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                        </span>
                        <span class="text-[10px] text-stone-400 block">
                            {{ \Carbon\Carbon::parse($tanggal_mulai)->format('d M') }} - {{ \Carbon\Carbon::parse($tanggal_selesai)->format('d M Y') }}
                        </span>
                    </div>

                    <div class="espresso-card p-3 sm:p-3.5 rounded-xl space-y-1">
                        <span class="text-stone-500 dark:text-[#F8F4EE]/70 text-[10px] font-semibold block uppercase tracking-wider">Volume Terjual</span>
                        <span class="font-heading text-base sm:text-xl font-bold text-emerald-600 dark:text-emerald-400 block tabular-nums">
                            {{ number_format($totalCup, 0, ',', '.') }} <span class="text-xs font-medium text-stone-400">Cup</span>
                        </span>
                        <span class="text-[10px] text-stone-400 block">Total porsi semua varian</span>
                    </div>

                    <div class="espresso-card p-3 sm:p-3.5 rounded-xl space-y-1">
                        <span class="text-stone-500 dark:text-[#F8F4EE]/70 text-[10px] font-semibold block uppercase tracking-wider">Total Transaksi</span>
                        <span class="font-heading text-base sm:text-xl font-bold text-blue-600 dark:text-blue-400 block tabular-nums">
                            {{ number_format($totalTx, 0, ',', '.') }} <span class="text-xs font-medium text-stone-400">Struk</span>
                        </span>
                        <span class="text-[10px] text-stone-400 block">Pesanan terselesaikan</span>
                    </div>

                    <div class="espresso-card p-3 sm:p-3.5 rounded-xl space-y-1">
                        <span class="text-stone-500 dark:text-[#F8F4EE]/70 text-[10px] font-semibold block uppercase tracking-wider">Rata-Rata (AOV)</span>
                        <span class="font-heading text-base sm:text-xl font-bold text-stone-900 dark:text-[#F8F4EE] block tabular-nums">
                            Rp {{ number_format($aov, 0, ',', '.') }}
                        </span>
                        <span class="text-[10px] text-stone-400 block">Nilai rata-rata per pembeli</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-3.5 sm:p-6 max-w-7xl mx-auto space-y-5">

            <!-- Row 2: Top 5 Produk & Jam Sibuk -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5 text-xs">

                <!-- Card Top 5 Menu Terlaris -->
                <div class="espresso-card p-4 sm:p-5 rounded-2xl space-y-4">
                    <div class="flex justify-between items-center border-b border-stone-200 dark:border-[#E5B567]/20 pb-3">
                        <div>
                            <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-[#B91C1C] dark:text-[#E5B567]">Top 5 Menu Terlaris</h2>
                            <p class="text-[11px] text-stone-500 dark:text-stone-400">Peringkat varian kopi berdasarkan volume porsi cup.</p>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full border border-[#E5B567]/35 bg-[#E5B567]/15 text-stone-800 dark:text-[#E5B567] font-bold text-[10px]">
                            {{ $lapak_id ? $lapaks->find($lapak_id)->nama_lapak ?? 'Lapak' : 'Seluruh Lapak' }}
                        </span>
                    </div>

                    <div class="space-y-3">
                        @forelse ($topProduk as $index => $item)
                            @php
                                $maxCup = $topProduk->first()->total_cup ?? 1;
                                $percentage = round(($item->total_cup / $maxCup) * 100);
                            @endphp
                            <div class="space-y-1.5">
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="w-5 h-5 rounded-full border border-[#E5B567]/40 bg-[#E5B567]/15 text-stone-800 dark:text-[#E5B567] font-black text-[10px] flex items-center justify-center shrink-0 tabular-nums">
                                            {{ $index + 1 }}
                                        </span>
                                        <span class="font-bold text-stone-900 dark:text-[#F8F4EE] text-xs truncate">{{ $item->produk->nama_produk ?? 'Produk' }}</span>
                                    </div>
                                    <div class="text-right shrink-0 ml-2">
                                        <span class="font-black text-[#B91C1C] dark:text-[#E5B567] tabular-nums">{{ number_format($item->total_cup, 0, ',', '.') }} Cup</span>
                                        <span class="text-stone-400 text-[10px] block tabular-nums">Rp {{ number_format($item->total_omzet, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                                <div class="w-full bg-stone-200 dark:bg-black/40 h-2 rounded-full overflow-hidden">
                                    <div class="espresso-btn-crimson h-2 rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        @empty
                            <div class="py-8 text-center text-stone-400 italic">Belum ada data penjualan pada periode dan lapak ini.</div>
                        @endforelse
                    </div>
                </div>

                <!-- Card Jam Sibuk Transaksi -->
                <div class="espresso-card p-4 sm:p-5 rounded-2xl space-y-4">
                    <div class="border-b border-stone-200 dark:border-[#E5B567]/20 pb-3">
                        <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-[#B91C1C] dark:text-[#E5B567]">Jam Sibuk Transaksi (Peak Hours)</h2>
                        <p class="text-[11px] text-stone-500 dark:text-stone-400">Sebaran kepadatan pembeli berdasarkan jam transaksi.</p>
                    </div>

                    <div class="space-y-2 max-h-72 overflow-y-auto pr-1">
                        @forelse ($jamSibuk as $js)
                            <div class="p-2.5 espresso-subcard rounded-xl flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="px-2 py-1 rounded-lg border border-[#E5B567]/35 bg-[#E5B567]/15 text-stone-800 dark:text-[#E5B567] font-bold text-[11px] tabular-nums shrink-0">
                                        {{ sprintf('%02d:00 - %02d:59', $js->jam, $js->jam) }} WIB
                                    </span>
                                    <span class="text-stone-600 dark:text-stone-300 font-medium truncate tabular-nums">{{ $js->total_transaksi }} Transaksi</span>
                                </div>
                                <span class="font-extrabold text-emerald-600 dark:text-emerald-400 tabular-nums shrink-0">
                                    Rp {{ number_format($js->total_omzet, 0, ',', '.') }}
                                </span>
                            </div>
                        @empty
                            <div class="py-8 text-center text-stone-400 italic">Belum ada aktivitas transaksi terdaftar.</div>
                        @endforelse
                    </div>
                </div>

            </div>

            <!-- Row 3: Visualisasi Tren Harian & Distribusi Pembayaran & Performa Lapak -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-5 text-xs">

                <!-- Grafik Tren Omzet Harian -->
                <div class="lg:col-span-2 espresso-card p-4 sm:p-5 rounded-2xl space-y-4">
                    <div class="border-b border-stone-200 dark:border-[#E5B567]/20 pb-3">
                        <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-[#B91C1C] dark:text-[#E5B567]">Grafik Tren Omzet Harian</h2>
                        <p class="text-[11px] text-stone-500 dark:text-stone-400">Pertumbuhan nilai penjualan dari hari ke hari.</p>
                    </div>

                    <div class="space-y-2.5 max-h-80 overflow-y-auto pr-1">
                        @forelse ($trenHarian as $th)
                            @php
                                $maxOmzet = $trenHarian->max('omzet') ?: 1;
                                $width = round(($th->omzet / $maxOmzet) * 100);
                            @endphp
                            <div class="flex items-center gap-2.5 sm:gap-3">
                                <span class="w-20 sm:w-24 text-stone-500 dark:text-stone-400 text-[11px] font-medium shrink-0 tabular-nums">
                                    {{ \Carbon\Carbon::parse($th->tanggal)->format('d M Y') }}
                                </span>
                                <div class="flex-1 bg-stone-200 dark:bg-black/40 h-3.5 rounded-full overflow-hidden relative flex items-center">
                                    <div class="espresso-btn-crimson h-3.5 rounded-full transition-all duration-500" style="width: {{ $width }}%"></div>
                                </div>
                                <span class="w-24 sm:w-28 text-right font-bold text-stone-900 dark:text-[#F8F4EE] shrink-0 tabular-nums">
                                    Rp {{ number_format($th->omzet, 0, ',', '.') }}
                                </span>
                            </div>
                        @empty
                            <div class="py-8 text-center text-stone-400 italic">Belum ada data tren harian.</div>
                        @endforelse
                    </div>
                </div>

                <!-- Distribusi Metode Pembayaran & Performa Lapak -->
                <div class="space-y-4 sm:space-y-5">

                    <!-- Card Analisis Metode Pembayaran (Tunai vs QRIS) -->
                    <div class="espresso-card p-4 sm:p-5 rounded-2xl space-y-4">
                        <div class="border-b border-stone-200 dark:border-[#E5B567]/20 pb-3">
                            <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-[#B91C1C] dark:text-[#E5B567]">Metode Pembayaran</h2>
                            <p class="text-[11px] text-stone-500 dark:text-stone-400">Rasio transaksi Tunai vs Pembayaran Digital QRIS.</p>
                        </div>

                        @php
                            $totalNominalPay = $omzetTunai + $omzetQris ?: 1;
                            $pctTunai = round(($omzetTunai / $totalNominalPay) * 100, 1);
                            $pctQris = round(($omzetQris / $totalNominalPay) * 100, 1);
                        @endphp

                        <div class="space-y-3">
                            <!-- Progress Bar Rasio -->
                            <div class="w-full bg-stone-200 dark:bg-black/40 h-3 rounded-full overflow-hidden flex">
                                <div class="bg-emerald-500 h-full transition-all" style="width: {{ $pctTunai }}%"></div>
                                <div class="bg-blue-500 h-full transition-all" style="width: {{ $pctQris }}%"></div>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <div class="p-3 bg-emerald-500/10 rounded-xl border border-emerald-500/30 space-y-0.5">
                                    <div class="flex items-center gap-1 text-emerald-700 dark:text-emerald-300 font-bold">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        Tunai ({{ $pctTunai }}%)
                                    </div>
                                    <span class="font-heading font-bold text-emerald-700 dark:text-emerald-300 block text-sm tabular-nums">
                                        Rp {{ number_format($omzetTunai, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[10px] text-emerald-600 dark:text-emerald-400 block">{{ $countTunai }} Struk Murni</span>
                                </div>

                                <div class="p-3 bg-blue-500/10 rounded-xl border border-blue-500/30 space-y-0.5">
                                    <div class="flex items-center gap-1 text-blue-700 dark:text-blue-300 font-bold">
                                        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                        QRIS ({{ $pctQris }}%)
                                    </div>
                                    <span class="font-heading font-bold text-blue-700 dark:text-blue-300 block text-sm tabular-nums">
                                        Rp {{ number_format($omzetQris, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[10px] text-blue-600 dark:text-blue-400 block">{{ $countQris }} Struk Murni</span>
                                </div>
                            </div>

                            @if ($countSplit > 0)
                                <div class="p-2.5 espresso-gold-card rounded-xl text-[11px] text-stone-800 dark:text-[#E5B567] flex justify-between items-center">
                                    <span>Transaksi Split Payment:</span>
                                    <b class="font-black tabular-nums">{{ $countSplit }} Transaksi</b>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Performa Lapak Cabang -->
                    <div class="espresso-card p-4 sm:p-5 rounded-2xl space-y-4">
                        <div class="border-b border-stone-200 dark:border-[#E5B567]/20 pb-3">
                            <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-[#B91C1C] dark:text-[#E5B567]">Performa Armada Lapak</h2>
                            <p class="text-[11px] text-stone-500 dark:text-stone-400">Perbandingan omzet antar lokasi cabang lapak.</p>
                        </div>

                        <div class="space-y-2.5 max-h-60 overflow-y-auto pr-1">
                            @forelse ($performaLapak as $lpk)
                                @php
                                    $omzetLpk = $lpk->total_omzet ?? 0;
                                    $pct = $totalOmzetAll > 0 ? round(($omzetLpk / $totalOmzetAll) * 100, 1) : 0;
                                @endphp
                                <div class="p-3 espresso-subcard rounded-xl space-y-1.5">
                                    <div class="flex justify-between items-center">
                                        <span class="font-bold text-stone-900 dark:text-[#F8F4EE]">{{ $lpk->nama_lapak }}</span>
                                        <span class="px-2 py-0.5 rounded-full border border-[#E5B567]/35 bg-[#E5B567]/15 text-stone-800 dark:text-[#E5B567] font-extrabold text-[10px] tabular-nums">
                                            {{ $pct }}%
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center text-[11px] text-stone-500 dark:text-stone-400">
                                        <span class="tabular-nums">{{ $lpk->total_tx }} Transaksi</span>
                                        <span class="font-extrabold text-[#B91C1C] dark:text-[#E5B567] tabular-nums">Rp {{ number_format($omzetLpk, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="py-6 text-center text-stone-400 italic">Belum ada data lapak.</div>
                            @endforelse
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</div>
