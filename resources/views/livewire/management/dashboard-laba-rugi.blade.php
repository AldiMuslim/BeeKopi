<div>
    <div class="min-h-screen">
        <!-- Unified Top Section (Seamless under transparent navbar) -->
        <div class="relative overflow-hidden border-b border-[#E5B567]/20 px-3.5 sm:px-6 pt-1 pb-4">
            <div class="max-w-7xl mx-auto space-y-3 relative z-10">
                <!-- Hero & Export Controls -->
                <div class="rounded-2xl p-3.5 sm:p-4 bg-[#2D2019]/35 backdrop-blur-md border border-[#E5B567]/25 shadow-[inset_0_1px_0_rgba(255,244,224,0.08)] flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-400/35 text-[9px] font-bold uppercase tracking-widest text-emerald-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            LAPORAN KEUANGAN
                        </span>
                        <h1 class="font-heading text-lg sm:text-2xl font-bold text-[#F8F4EE] tracking-tight mt-1">
                            Laporan Laba &amp; Rugi (Bee Kopi)
                        </h1>
                        <p class="text-[11px] sm:text-xs text-[#F8F4EE]/75 mt-0.5">
                            Ringkasan pendapatan kotor, belanja bahan baku, operasional lapak, dan laba bersih.
                        </p>
                    </div>

                    <!-- Control Filter Tanggal & Tombol Export -->
                    <div class="flex flex-wrap items-center gap-2">
                        <div class="flex flex-wrap items-center gap-2 espresso-subcard p-1.5 rounded-xl text-xs">
                            <select wire:model.live="periode"
                                class="px-3 py-1.5 border border-stone-200 dark:!border-[#E5B567]/25 rounded-lg focus:ring-2 focus:ring-[#B91C1C] bg-white dark:!bg-[#140E0B] font-semibold text-stone-800 dark:text-[#F8F4EE]">
                                <option value="hari_ini">Hari Ini</option>
                                <option value="bulan_ini">Bulan Ini</option>
                                <option value="tahun_ini">Tahun Ini</option>
                                <option value="custom">Rentang Custom</option>
                            </select>

                            @if ($periode === 'custom')
                                <input type="date" wire:model.live="tanggal_mulai"
                                    class="px-2.5 py-1.5 border border-stone-200 dark:!border-[#E5B567]/25 rounded-lg focus:ring-2 focus:ring-[#B91C1C] bg-white dark:!bg-[#140E0B] text-stone-800 dark:text-[#F8F4EE] text-xs font-semibold">
                                <span class="text-stone-400 font-bold">s/d</span>
                                <input type="date" wire:model.live="tanggal_selesai"
                                    class="px-2.5 py-1.5 border border-stone-200 dark:!border-[#E5B567]/25 rounded-lg focus:ring-2 focus:ring-[#B91C1C] bg-white dark:!bg-[#140E0B] text-stone-800 dark:text-[#F8F4EE] text-xs font-semibold">
                            @endif
                        </div>

                        <!-- Tombol Export Excel -->
                        <button wire:click="exportExcel" wire:loading.attr="disabled"
                            class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl transition text-xs flex items-center gap-1.5 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span wire:loading.remove wire:target="exportExcel">Excel</span>
                            <span wire:loading wire:target="exportExcel">...</span>
                        </button>

                        <!-- Tombol Export PDF -->
                        <button wire:click="exportPdf" wire:loading.attr="disabled"
                            class="px-3.5 py-2 espresso-btn-crimson text-white font-bold rounded-xl transition text-xs flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span wire:loading.remove wire:target="exportPdf">PDF</span>
                            <span wire:loading wire:target="exportPdf">...</span>
                        </button>
                    </div>
                </div>

                <!-- Card Summary Utama Laba Rugi (Clickable Drill-Down) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3">
                    <!-- 1. Total Omzet Penjualan -->
                    <div wire:click="openModal('omzet')"
                        class="espresso-card p-3.5 sm:p-4 rounded-xl hover:!border-emerald-400/60 transition cursor-pointer space-y-2 group">
                        <div class="flex justify-between items-center">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-500 dark:text-[#F8F4EE]/70">Total Omzet</span>
                            <span class="text-[10px] bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 font-bold px-2 py-0.5 rounded-full border border-emerald-500/30">Detail</span>
                        </div>
                        <span class="font-heading text-lg sm:text-xl font-bold text-emerald-600 dark:text-emerald-400 block tabular-nums">
                            Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                        </span>
                        <div class="flex justify-between items-center text-[10px] pt-1.5 border-t border-stone-200 dark:border-[#E5B567]/15 text-stone-500 dark:text-stone-400 tabular-nums">
                            <span>Tunai: <b>Rp {{ number_format($omzetTunai, 0, ',', '.') }}</b></span>
                            <span>QRIS: <b>Rp {{ number_format($omzetQris, 0, ',', '.') }}</b></span>
                        </div>
                    </div>

                    <!-- 2. Belanja Bahan Baku -->
                    <div wire:click="openModal('bahan')"
                        class="espresso-card p-3.5 sm:p-4 rounded-xl hover:!border-rose-400/60 transition cursor-pointer space-y-2 group">
                        <div class="flex justify-between items-center">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-500 dark:text-[#F8F4EE]/70">Belanja Bahan Baku</span>
                            <span class="text-[10px] bg-rose-500/15 text-rose-700 dark:text-rose-300 font-bold px-2 py-0.5 rounded-full border border-rose-500/30">Detail</span>
                        </div>
                        <span class="font-heading text-lg sm:text-xl font-bold text-[#EF4444] block tabular-nums">
                            Rp {{ number_format($totalBiayaBahan, 0, ',', '.') }}
                        </span>
                        <p class="text-[10px] text-stone-400 pt-1.5 border-t border-stone-200 dark:border-[#E5B567]/15">Restok Gudang Pusat</p>
                    </div>

                    <!-- 3. Operasional Lapak -->
                    <div wire:click="openModal('operasional')"
                        class="espresso-card p-3.5 sm:p-4 rounded-xl hover:!border-[#E5B567]/60 transition cursor-pointer space-y-2 group">
                        <div class="flex justify-between items-center">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-500 dark:text-[#F8F4EE]/70">Operasional Lapak</span>
                            <span class="text-[10px] bg-[#E5B567]/15 text-stone-800 dark:text-[#E5B567] font-bold px-2 py-0.5 rounded-full border border-[#E5B567]/35">Detail</span>
                        </div>
                        <span class="font-heading text-lg sm:text-xl font-bold text-[#B91C1C] dark:text-[#E5B567] block tabular-nums">
                            Rp {{ number_format($totalBiayaOperasional, 0, ',', '.') }}
                        </span>
                        <div class="flex justify-between items-center text-[10px] pt-1.5 border-t border-stone-200 dark:border-[#E5B567]/15 text-stone-500 dark:text-stone-400 tabular-nums">
                            <span>Makan: <b>Rp {{ number_format($totalUangMakan, 0, ',', '.') }}</b></span>
                            <span>Lain: <b>Rp {{ number_format($totalPengeluaranLain, 0, ',', '.') }}</b></span>
                        </div>
                    </div>

                    <!-- 4. Estimasi Laba Bersih -->
                    <div wire:click="openModal('laba')"
                        class="espresso-gold-card p-3.5 sm:p-4 rounded-xl transition cursor-pointer space-y-2 group">
                        <div class="flex justify-between items-center gap-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-stone-800 dark:text-[#E5B567]">Estimasi Laba Bersih</span>
                            <span class="text-[10px] espresso-btn-crimson text-white font-bold px-2 py-0.5 rounded-full tabular-nums shrink-0">
                                Margin {{ $profitMargin }}%
                            </span>
                        </div>
                        <span class="font-heading text-xl sm:text-2xl font-bold text-stone-900 dark:text-[#F8F4EE] block tabular-nums">
                            Rp {{ number_format($labaBersih, 0, ',', '.') }}
                        </span>
                        <p class="text-[10px] text-stone-600 dark:text-[#E5B567]/80 pt-1.5 border-t border-[#E5B567]/25">Omzet - Total Pengeluaran (Klik Detail)</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-3.5 sm:p-6 max-w-7xl mx-auto space-y-5">

            <!-- Breakdown Kontribusi Omzet Per Lapak (Mobile Cards + Desktop Table) -->
            <div class="espresso-card rounded-2xl overflow-hidden">
                <div class="p-4 border-b border-stone-200 dark:border-[#E5B567]/20">
                    <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-stone-800 dark:text-[#F8F4EE]">Kontribusi Penjualan Per Lapak Cabang</h2>
                    <p class="text-[11px] text-stone-500 dark:text-stone-400">Peringkat kontribusi pendapatan dari setiap armada cabang lapak.</p>
                </div>

                <!-- Mobile Stacked Cards -->
                <div class="md:hidden divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-xs">
                    @forelse ($performaLapaks as $lapak)
                        @php
                            $omzetLapak = $lapak->total_omzet ?? 0;
                            $persentase = $totalOmzet > 0 ? round(($omzetLapak / $totalOmzet) * 100, 1) : 0;
                        @endphp
                        <div class="p-4 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] text-sm">{{ $lapak->nama_lapak }}</span>
                                <span class="px-2 py-0.5 rounded-full border border-[#E5B567]/35 bg-[#E5B567]/15 text-stone-800 dark:text-[#E5B567] font-bold text-[10px] tabular-nums">
                                    {{ $persentase }}%
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-stone-500 dark:text-stone-400 tabular-nums">
                                <span>{{ number_format($lapak->total_transaksi, 0, ',', '.') }} Transaksi</span>
                                <span class="font-heading font-bold text-[#B91C1C] dark:text-[#E5B567] text-sm">
                                    Rp {{ number_format($omzetLapak, 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="w-full bg-stone-200 dark:bg-black/40 rounded-full h-1.5 overflow-hidden">
                                <div class="espresso-btn-crimson h-1.5 rounded-full" style="width: {{ $persentase }}%"></div>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-stone-400">Belum ada data penjualan lapak.</div>
                    @endforelse
                </div>

                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto text-xs">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-stone-200 dark:border-[#E5B567]/20 text-stone-500 dark:text-[#E5B567]/80 font-semibold uppercase whitespace-nowrap">
                                <th class="py-3 px-4">Nama Lapak Cabang</th>
                                <th class="py-3 px-4">Total Transaksi</th>
                                <th class="py-3 px-4">Kontribusi Omzet</th>
                                <th class="py-3 px-4">Persentase (%)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-stone-700 dark:text-stone-200">
                            @forelse ($performaLapaks as $lapak)
                                @php
                                    $omzetLapak = $lapak->total_omzet ?? 0;
                                    $persentase = $totalOmzet > 0 ? round(($omzetLapak / $totalOmzet) * 100, 1) : 0;
                                @endphp
                                <tr class="hover:bg-black/5 dark:hover:bg-white/5">
                                    <td class="py-3 px-4 font-bold text-stone-900 dark:text-[#F8F4EE] whitespace-nowrap">{{ $lapak->nama_lapak }}</td>
                                    <td class="py-3 px-4 font-semibold text-stone-600 dark:text-stone-300 whitespace-nowrap tabular-nums">
                                        {{ number_format($lapak->total_transaksi, 0, ',', '.') }} Transaksi
                                    </td>
                                    <td class="py-3 px-4 font-extrabold text-[#B91C1C] dark:text-[#E5B567] whitespace-nowrap tabular-nums">
                                        Rp {{ number_format($omzetLapak, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <div class="w-24 bg-stone-200 dark:bg-black/40 rounded-full h-2 overflow-hidden">
                                                <div class="espresso-btn-crimson h-2 rounded-full" style="width: {{ $persentase }}%"></div>
                                            </div>
                                            <span class="font-bold text-stone-800 dark:text-[#F8F4EE] tabular-nums">{{ $persentase }}%</span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-stone-400">Belum ada data penjualan lapak.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- MODAL DRILL-DOWN DETAIL FINANSIAL -->
            @if ($showModalDetail)
                <div class="fixed inset-0 z-50 overflow-y-auto bg-black/75 backdrop-blur-sm flex items-center justify-center p-4">
                    <div class="espresso-card rounded-2xl max-w-4xl w-full max-h-[90vh] flex flex-col overflow-hidden">

                        <!-- Modal Header -->
                        <div class="p-4 sm:p-5 border-b border-stone-200 dark:border-[#E5B567]/20 flex justify-between items-center">
                            <div>
                                <h3 class="font-heading font-bold text-sm sm:text-base text-stone-900 dark:text-[#F8F4EE]">{{ $modalTitle }}</h3>
                                <p class="text-[11px] text-stone-500 dark:text-stone-400">
                                    Data auditabel periode {{ \Carbon\Carbon::parse($tanggal_mulai)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($tanggal_selesai)->format('d M Y') }}
                                </p>
                            </div>
                            <button wire:click="closeModal" class="p-2 text-stone-400 hover:text-stone-200 rounded-xl transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Modal Body -->
                        <div class="p-4 sm:p-6 overflow-y-auto space-y-4 text-xs">
                            @if ($modalType === 'omzet')
                                <div class="grid grid-cols-2 gap-3 mb-4">
                                    <div class="p-3 bg-emerald-500/10 border border-emerald-500/30 rounded-xl">
                                        <span class="text-emerald-700 dark:text-emerald-300 font-semibold block text-[11px]">Total Penerimaan Tunai</span>
                                        <span class="text-base font-black text-emerald-700 dark:text-emerald-300 tabular-nums">Rp {{ number_format($omzetTunai, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="p-3 bg-blue-500/10 border border-blue-500/30 rounded-xl">
                                        <span class="text-blue-700 dark:text-blue-300 font-semibold block text-[11px]">Total Penerimaan QRIS</span>
                                        <span class="text-base font-black text-blue-700 dark:text-blue-300 tabular-nums">Rp {{ number_format($omzetQris, 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                <div class="espresso-subcard rounded-xl overflow-x-auto">
                                    <table class="w-full text-left">
                                        <thead class="border-b border-stone-200 dark:border-[#E5B567]/20 text-stone-500 dark:text-[#E5B567]/80 uppercase font-semibold">
                                            <tr>
                                                <th class="py-2.5 px-3">No. Struk</th>
                                                <th class="py-2.5 px-3">Lapak</th>
                                                <th class="py-2.5 px-3">Kasir</th>
                                                <th class="py-2.5 px-3">Metode</th>
                                                <th class="py-2.5 px-3 text-right">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-stone-700 dark:text-stone-200">
                                            @forelse ($transaksis as $tx)
                                                <tr>
                                                    <td class="py-2 px-3 font-bold text-stone-900 dark:text-[#F8F4EE]">{{ $tx->nomor_transaksi }}</td>
                                                    <td class="py-2 px-3">{{ $tx->lapak->nama_lapak ?? '-' }}</td>
                                                    <td class="py-2 px-3">{{ $tx->user->name ?? 'Kasir' }}</td>
                                                    <td class="py-2 px-3 uppercase font-semibold text-[10px]">
                                                        <span class="px-2 py-0.5 rounded {{ $tx->metode_pembayaran === 'tunai' ? 'bg-emerald-500/20 text-emerald-700 dark:text-emerald-300' : ($tx->metode_pembayaran === 'qris' ? 'bg-blue-500/20 text-blue-700 dark:text-blue-300' : 'bg-amber-500/20 text-amber-700 dark:text-[#E5B567]') }}">
                                                            {{ $tx->metode_pembayaran }}
                                                        </span>
                                                    </td>
                                                    <td class="py-2 px-3 text-right font-black text-emerald-600 dark:text-emerald-400 tabular-nums">Rp {{ number_format($tx->total_harga, 0, ',', '.') }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="py-6 text-center text-stone-400 italic">Tidak ada transaksi pada periode ini.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            @if ($modalType === 'bahan')
                                <div class="p-3 bg-rose-500/15 border border-rose-500/30 rounded-xl mb-3 flex justify-between items-center">
                                    <span class="text-rose-800 dark:text-rose-200 font-bold">Total Akumulasi Pembelian Bahan Baku:</span>
                                    <span class="text-base font-black text-[#EF4444] tabular-nums">Rp {{ number_format($totalBiayaBahan, 0, ',', '.') }}</span>
                                </div>

                                <div class="espresso-subcard rounded-xl overflow-x-auto">
                                    <table class="w-full text-left">
                                        <thead class="border-b border-stone-200 dark:border-[#E5B567]/20 text-stone-500 dark:text-[#E5B567]/80 uppercase font-semibold">
                                            <tr>
                                                <th class="py-2.5 px-3">Waktu Restok</th>
                                                <th class="py-2.5 px-3">Nama Bahan Baku</th>
                                                <th class="py-2.5 px-3">Jumlah (Qty)</th>
                                                <th class="py-2.5 px-3 text-right">Total Biaya</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-stone-700 dark:text-stone-200">
                                            @forelse ($riwayatBahan as $rb)
                                                <tr>
                                                    <td class="py-2 px-3 text-stone-400">{{ \Carbon\Carbon::parse($rb->created_at)->format('d/m/Y H:i') }}</td>
                                                    <td class="py-2 px-3 font-bold text-stone-900 dark:text-[#F8F4EE]">{{ $rb->bahanBaku->nama_bahan ?? 'Bahan Baku' }}</td>
                                                    <td class="py-2 px-3 font-semibold tabular-nums">{{ $rb->jumlah }} {{ $rb->bahanBaku->satuan ?? 'unit' }}</td>
                                                    <td class="py-2 px-3 text-right font-black text-[#EF4444] tabular-nums">Rp {{ number_format($rb->total_biaya, 0, ',', '.') }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="py-6 text-center text-stone-400 italic">Tidak ada catatan belanja bahan baku pada periode ini.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            @if ($modalType === 'operasional')
                                <div class="grid grid-cols-2 gap-3 mb-3">
                                    <div class="p-3 espresso-gold-card rounded-xl">
                                        <span class="text-stone-700 dark:text-[#E5B567] font-semibold block text-[11px]">Total Uang Makan Staff</span>
                                        <span class="text-base font-black text-stone-900 dark:text-[#F8F4EE] tabular-nums">Rp {{ number_format($totalUangMakan, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="p-3 espresso-gold-card rounded-xl">
                                        <span class="text-stone-700 dark:text-[#E5B567] font-semibold block text-[11px]">Total Pengeluaran Lain-lain</span>
                                        <span class="text-base font-black text-stone-900 dark:text-[#F8F4EE] tabular-nums">Rp {{ number_format($totalPengeluaranLain, 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                <div class="espresso-subcard rounded-xl overflow-x-auto">
                                    <table class="w-full text-left">
                                        <thead class="border-b border-stone-200 dark:border-[#E5B567]/20 text-stone-500 dark:text-[#E5B567]/80 uppercase font-semibold">
                                            <tr>
                                                <th class="py-2.5 px-3">Tanggal Shift</th>
                                                <th class="py-2.5 px-3">Lapak Cabang</th>
                                                <th class="py-2.5 px-3">Uang Makan</th>
                                                <th class="py-2.5 px-3">Pengeluaran Lain</th>
                                                <th class="py-2.5 px-3 text-right">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-stone-700 dark:text-stone-200">
                                            @forelse ($laporansApproved as $lap)
                                                <tr>
                                                    <td class="py-2 px-3 text-stone-400">{{ \Carbon\Carbon::parse($lap->tanggal)->format('d M Y') }}</td>
                                                    <td class="py-2 px-3 font-bold text-stone-900 dark:text-[#F8F4EE]">{{ $lap->lapak->nama_lapak ?? '-' }}</td>
                                                    <td class="py-2 px-3 tabular-nums">Rp {{ number_format($lap->uang_makan, 0, ',', '.') }}</td>
                                                    <td class="py-2 px-3 tabular-nums">Rp {{ number_format($lap->pengeluaran_lain, 0, ',', '.') }}</td>
                                                    <td class="py-2 px-3 text-right font-black text-[#B91C1C] dark:text-[#E5B567] tabular-nums">Rp {{ number_format($lap->uang_makan + $lap->pengeluaran_lain, 0, ',', '.') }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="py-6 text-center text-stone-400 italic">Belum ada laporan operasional lapak disetujui (Approved) pada periode ini.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            @if ($modalType === 'laba')
                                <div class="p-4 espresso-subcard rounded-2xl space-y-3">
                                    <h4 class="font-heading font-bold text-stone-800 dark:text-[#F8F4EE] text-xs uppercase tracking-wider border-b border-stone-200 dark:border-[#E5B567]/20 pb-2">
                                        Matriks Perhitungan Laba Bersih
                                    </h4>
                                    <div class="space-y-2 text-xs tabular-nums">
                                        <div class="flex justify-between items-center">
                                            <span class="text-stone-600 dark:text-stone-300 font-semibold">(+) Total Omzet Penjualan Kotor</span>
                                            <span class="font-extrabold text-emerald-600 dark:text-emerald-400">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-stone-600 dark:text-stone-300 font-semibold">(-) Total Belanja Bahan Baku (Gudang)</span>
                                            <span class="font-extrabold text-[#EF4444]">Rp {{ number_format($totalBiayaBahan, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-stone-600 dark:text-stone-300 font-semibold">(-) Total Biaya Operasional Lapak</span>
                                            <span class="font-extrabold text-[#B91C1C] dark:text-[#E5B567]">Rp {{ number_format($totalBiayaOperasional, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="border-t border-stone-200 dark:border-[#E5B567]/20 pt-2 flex justify-between items-center text-sm">
                                            <span class="font-black text-stone-900 dark:text-[#F8F4EE]">(=) Estimasi Laba Bersih (Net Profit)</span>
                                            <span class="font-black text-[#B91C1C] dark:text-[#E5B567] text-base">Rp {{ number_format($labaBersih, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-4 espresso-gold-card rounded-2xl flex justify-between items-center">
                                    <div>
                                        <span class="font-bold text-stone-900 dark:text-[#F8F4EE] block text-xs">Rasio Margin Keuntungan (Net Profit Margin)</span>
                                        <span class="text-[11px] text-stone-600 dark:text-[#E5B567]/80">Persentase laba bersih terhadap omzet kotor</span>
                                    </div>
                                    <span class="font-heading text-2xl font-black text-[#B91C1C] dark:text-[#E5B567] tabular-nums">{{ $profitMargin }}%</span>
                                </div>
                            @endif
                        </div>

                        <!-- Modal Footer -->
                        <div class="p-3 border-t border-stone-200 dark:border-[#E5B567]/20 flex justify-end">
                            <button wire:click="closeModal" class="px-4 py-2 espresso-subcard text-stone-800 dark:text-[#F8F4EE] font-bold text-xs rounded-xl transition">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
