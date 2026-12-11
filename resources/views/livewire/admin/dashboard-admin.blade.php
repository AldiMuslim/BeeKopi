<div>
    <div class="min-h-screen pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-2 sm:pt-4 space-y-6">

            <!-- Unified Hero Header & Filter Controls -->
            <div class="rounded-2xl p-5 sm:p-6 bg-white/80 dark:bg-transparent border border-stone-200/80 dark:border-[#E5B567]/20 shadow-sm dark:shadow-none transition-colors">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-2.5">
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-amber-100 text-amber-800 dark:bg-[#E5B567]/15 dark:text-[#E5B567] border border-amber-200 dark:border-[#E5B567]/30">
                                <span class="w-2 h-2 rounded-full bg-amber-500 dark:bg-[#E5B567] animate-pulse"></span>
                                Control Center
                            </span>
                            <span class="text-xs text-stone-500 dark:text-[#C8B9A6] font-medium">
                                {{ now()->translatedFormat('l, d F Y') }}
                            </span>
                        </div>
                        <h1 class="font-heading text-2xl sm:text-3xl font-bold text-stone-900 dark:text-[#F8F4EE] tracking-tight">
                            Dashboard Eksekutif Bee Kopi
                        </h1>
                        <p class="mt-1 text-sm text-stone-600 dark:text-[#C8B9A6]">
                            Ringkasan performa finansial, kesehatan inventori pusat, dan aktivitas armada lapak.
                        </p>
                    </div>

                    <!-- Filter Controls -->
                    <div class="flex flex-wrap items-center gap-2.5 text-xs shrink-0">
                        <select wire:model.live="filterLapak"
                            class="pl-3.5 pr-9 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl bg-white dark:bg-[#1C1410]/90 focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] font-semibold text-stone-800 dark:text-[#F8F4EE] transition cursor-pointer">
                            <option value="">Semua Armada Lapak</option>
                            @foreach ($allLapaks as $lpk)
                                <option value="{{ $lpk->id }}">{{ $lpk->nama_lapak }}</option>
                            @endforeach
                        </select>

                        <select wire:model.live="filterRange"
                            class="pl-3.5 pr-9 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl bg-white dark:bg-[#1C1410]/90 focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] font-bold text-amber-700 dark:text-[#E5B567] transition cursor-pointer">
                            <option value="1">Hari Ini</option>
                            <option value="7">7 Hari Terakhir</option>
                            <option value="30">30 Hari Terakhir</option>
                            <option value="90">3 Bulan Terakhir</option>
                            <option value="365">1 Tahun Terakhir</option>
                        </select>

                        @if ($filterRange != 30 || $filterLapak !== '')
                            <button type="button" wire:click="resetFilter"
                                class="px-4 py-2.5 bg-stone-200 hover:bg-stone-300 dark:bg-[#2D2019] dark:hover:bg-[#3B2A21] text-stone-700 dark:text-[#F8F4EE] font-bold rounded-xl transition">
                                Reset
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Section 1: 4 Kartu KPI Keuangan Utama -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- KPI 1: Total Omzet -->
                <div class="espresso-card p-5 rounded-2xl border-t-4 border-t-emerald-500 flex items-start justify-between gap-3">
                    <div class="space-y-1 min-w-0">
                        <span class="text-[11px] font-bold text-stone-500 dark:text-[#C8B9A6] uppercase tracking-wider block">
                            Total Omzet Penjualan
                        </span>
                        <h2 class="font-heading text-xl sm:text-2xl font-black text-emerald-600 dark:text-emerald-400 tabular-nums truncate">
                            Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                        </h2>
                        <p class="text-[11px] text-stone-500 dark:text-[#C8B9A6] font-medium tabular-nums">
                            Dari <strong class="text-stone-800 dark:text-[#F8F4EE]">{{ number_format($totalTransaksiCount, 0, ',', '.') }}</strong> transaksi selesai
                        </p>
                    </div>
                    <div class="p-3 bg-emerald-100 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-500/30 rounded-xl text-emerald-600 dark:text-emerald-400 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>

                <!-- KPI 2: Total Pengeluaran Operasional -->
                <div class="espresso-card p-5 rounded-2xl border-t-4 border-t-rose-500 flex items-start justify-between gap-3">
                    <div class="space-y-1 min-w-0">
                        <span class="text-[11px] font-bold text-stone-500 dark:text-[#C8B9A6] uppercase tracking-wider block">
                            Pengeluaran Operasional
                        </span>
                        <h2 class="font-heading text-xl sm:text-2xl font-black text-rose-600 dark:text-rose-400 tabular-nums truncate">
                            Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                        </h2>
                        <p class="text-[11px] text-stone-500 dark:text-[#C8B9A6] font-medium">
                            Rekap laporan harian disetujui
                        </p>
                    </div>
                    <div class="p-3 bg-rose-100 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-500/30 rounded-xl text-rose-600 dark:text-rose-400 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>

                <!-- KPI 3: Estimasi Laba Bersih -->
                <div class="espresso-card p-5 rounded-2xl border-t-4 border-t-amber-500 flex items-start justify-between gap-3">
                    <div class="space-y-1 min-w-0">
                        <span class="text-[11px] font-bold text-stone-500 dark:text-[#C8B9A6] uppercase tracking-wider block">
                            Estimasi Laba Bersih
                        </span>
                        <h2 class="font-heading text-xl sm:text-2xl font-black {{ $estimasiLabaBersih >= 0 ? 'text-amber-600 dark:text-[#E5B567]' : 'text-rose-600 dark:text-rose-400' }} tabular-nums truncate">
                            Rp {{ number_format($estimasiLabaBersih, 0, ',', '.') }}
                        </h2>
                        <p class="text-[11px] font-semibold tabular-nums {{ $persentaseMargin >= 30 ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-[#E5B567]' }}">
                            Rasio Margin Kas: {{ $persentaseMargin }}%
                        </p>
                    </div>
                    <div class="p-3 bg-amber-100 dark:bg-[#E5B567]/15 border border-amber-200 dark:border-[#E5B567]/30 rounded-xl text-amber-600 dark:text-[#E5B567] shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                </div>

                <!-- KPI 4: Total Cup Terjual -->
                <div class="espresso-card p-5 rounded-2xl border-t-4 border-t-blue-500 flex items-start justify-between gap-3">
                    <div class="space-y-1 min-w-0">
                        <span class="text-[11px] font-bold text-stone-500 dark:text-[#C8B9A6] uppercase tracking-wider block">
                            Volume Produk Terjual
                        </span>
                        <h2 class="font-heading text-xl sm:text-2xl font-black text-blue-600 dark:text-blue-400 tabular-nums truncate">
                            {{ number_format($totalCupTerjual, 0, ',', '.') }}
                            <span class="text-xs font-bold text-stone-500 dark:text-[#C8B9A6]">Cup</span>
                        </h2>
                        <p class="text-[11px] text-stone-500 dark:text-[#C8B9A6] font-medium tabular-nums">
                            Rata-rata ~{{ number_format(ceil($totalCupTerjual / max((int) $filterRange, 1)), 0, ',', '.') }} cup / hari
                        </p>
                    </div>
                    <div class="p-3 bg-blue-100 dark:bg-blue-950/60 border border-blue-200 dark:border-blue-500/30 rounded-xl text-blue-600 dark:text-blue-400 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Section 2: Bar Indikator Kesehatan Sistem & Peringatan Stok -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                <!-- Status 1 -->
                <div class="espresso-subcard px-4 py-3.5 rounded-xl flex items-center justify-between gap-3">
                    <div class="space-y-0.5 min-w-0">
                        <span class="text-[10px] text-stone-500 dark:text-[#C8B9A6] font-bold uppercase tracking-wide block truncate">
                            Status Armada Lapak
                        </span>
                        <span class="font-heading font-extrabold text-stone-900 dark:text-[#F8F4EE] text-xs sm:text-[13px] tabular-nums block truncate">
                            {{ $lapakAktifCount }} / {{ $totalLapakCount }} Cabang Aktif
                        </span>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg font-bold text-[10px] shrink-0 {{ $lapakAktifCount > 0 ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300' : 'bg-rose-100 text-rose-700 dark:bg-rose-950/70 dark:text-rose-300' }}">
                        Operasional
                    </span>
                </div>

                <!-- Status 2 -->
                <div class="espresso-subcard px-4 py-3.5 rounded-xl flex items-center justify-between gap-3 {{ $bahanKritisCount > 0 ? 'ring-1 ring-rose-500/40' : '' }}">
                    <div class="space-y-0.5 min-w-0">
                        <span class="text-[10px] text-stone-500 dark:text-[#C8B9A6] font-bold uppercase tracking-wide block truncate">
                            Bahan Baku Kritis
                        </span>
                        <span class="font-heading font-extrabold {{ $bahanKritisCount > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-600 dark:text-emerald-400' }} text-xs sm:text-[13px] tabular-nums block truncate">
                            {{ $bahanKritisCount }} Bahan Menipis
                        </span>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg font-bold text-[10px] shrink-0 {{ $bahanKritisCount > 0 ? 'bg-rose-100 text-rose-800 dark:bg-rose-950/70 dark:text-rose-300' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300' }}">
                        {{ $bahanKritisCount > 0 ? 'Perlu Restock' : 'Stok Aman' }}
                    </span>
                </div>

                <!-- Status 3 -->
                <div class="espresso-subcard px-4 py-3.5 rounded-xl flex items-center justify-between gap-3 {{ $produkMenipisCount > 0 ? 'ring-1 ring-amber-500/40' : '' }}">
                    <div class="space-y-0.5 min-w-0">
                        <span class="text-[10px] text-stone-500 dark:text-[#C8B9A6] font-bold uppercase tracking-wide block truncate">
                            Stok Cup Gudang Pusat
                        </span>
                        <span class="font-heading font-extrabold {{ $produkMenipisCount > 0 ? 'text-amber-700 dark:text-[#E5B567]' : 'text-emerald-600 dark:text-emerald-400' }} text-xs sm:text-[13px] tabular-nums block truncate">
                            {{ $produkMenipisCount }} Varian &le; 10 Cup
                        </span>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg font-bold text-[10px] shrink-0 {{ $produkMenipisCount > 0 ? 'bg-amber-100 text-amber-800 dark:bg-[#E5B567]/20 dark:text-[#E5B567]' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300' }}">
                        {{ $produkMenipisCount > 0 ? 'Siap Racik' : 'Tersedia' }}
                    </span>
                </div>

                <!-- Status 4 -->
                <div class="espresso-subcard px-4 py-3.5 rounded-xl flex items-center justify-between gap-3">
                    <div class="space-y-0.5 min-w-0">
                        <span class="text-[10px] text-stone-500 dark:text-[#C8B9A6] font-bold uppercase tracking-wide block truncate">
                            Laporan Harian Lapak
                        </span>
                        <span class="font-heading font-extrabold text-stone-900 dark:text-[#F8F4EE] text-xs sm:text-[13px] tabular-nums block truncate">
                            {{ $laporanPendingCount }} Menunggu Verifikasi
                        </span>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg font-bold text-[10px] shrink-0 {{ $laporanPendingCount > 0 ? 'bg-amber-100 text-amber-800 dark:bg-[#E5B567]/20 dark:text-[#E5B567]' : 'bg-stone-200 text-stone-600 dark:bg-[#1C1410] dark:text-[#C8B9A6]' }}">
                        {{ $laporanPendingCount > 0 ? 'Pending' : 'Selesai' }}
                    </span>
                </div>
            </div>

            <!-- Section 3: Grid Grafik Reaktif (2x2) dengan wire:key Dinamis -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6"
                wire:key="dashboard-charts-{{ $filterRange }}-{{ $filterLapak }}">

                <!-- Grafik 1: Omzet Penjualan Harian -->
                <div class="espresso-card p-5 rounded-2xl space-y-3">
                    <div class="flex justify-between items-center">
                        <h3 class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] text-sm">Tren Omzet Penjualan Harian</h3>
                        <span class="text-[10px] font-bold text-emerald-700 dark:text-emerald-300 bg-emerald-100 dark:bg-emerald-950/70 px-2.5 py-0.5 rounded-full">Line Chart</span>
                    </div>
                    <div class="h-64 relative" data-labels="{{ json_encode($chartOmzetLabels) }}"
                        data-values="{{ json_encode($chartOmzetValues) }}" x-data="{
                            chart: null,
                            init() {
                                let labels = JSON.parse(this.$el.dataset.labels || '[]');
                                let values = JSON.parse(this.$el.dataset.values || '[]');
                                let isDark = document.documentElement.classList.contains('dark');
                                let tickColor = isDark ? '#C8B9A6' : '#57534E';
                                let gridColor = isDark ? 'rgba(229, 181, 103, 0.1)' : 'rgba(0,0,0,0.06)';
                                if (this.chart) this.chart.destroy();
                                this.chart = new Chart(this.$refs.canvas, {
                                    type: 'line',
                                    data: {
                                        labels: labels.length ? labels : ['Belum Ada Data'],
                                        datasets: [{
                                            label: 'Omzet (Rp)',
                                            data: values.length ? values : [0],
                                            borderColor: '#10b981',
                                            backgroundColor: 'rgba(16, 185, 129, 0.14)',
                                            fill: true,
                                            tension: 0.35,
                                            pointRadius: 3
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        plugins: { legend: { display: false } },
                                        scales: {
                                            x: { ticks: { color: tickColor }, grid: { color: gridColor } },
                                            y: { ticks: { color: tickColor }, grid: { color: gridColor } }
                                        }
                                    }
                                });
                            }
                        }">
                        <canvas x-ref="canvas"></canvas>
                    </div>
                </div>

                <!-- Grafik 2: Penjualan Per Armada Lapak -->
                <div class="espresso-card p-5 rounded-2xl space-y-3">
                    <div class="flex justify-between items-center">
                        <h3 class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] text-sm">Perbandingan Omzet per Armada Lapak</h3>
                        <span class="text-[10px] font-bold text-amber-800 dark:text-[#E5B567] bg-amber-100 dark:bg-[#E5B567]/15 px-2.5 py-0.5 rounded-full">Bar Chart</span>
                    </div>
                    <div class="h-64 relative" data-labels="{{ json_encode($chartLapakLabels) }}"
                        data-values="{{ json_encode($chartLapakValues) }}" x-data="{
                            chart: null,
                            init() {
                                let labels = JSON.parse(this.$el.dataset.labels || '[]');
                                let values = JSON.parse(this.$el.dataset.values || '[]');
                                let isDark = document.documentElement.classList.contains('dark');
                                let tickColor = isDark ? '#C8B9A6' : '#57534E';
                                let gridColor = isDark ? 'rgba(229, 181, 103, 0.1)' : 'rgba(0,0,0,0.06)';
                                if (this.chart) this.chart.destroy();
                                this.chart = new Chart(this.$refs.canvas, {
                                    type: 'bar',
                                    data: {
                                        labels: labels.length ? labels : ['Belum Ada Lapak'],
                                        datasets: [{
                                            label: 'Total Penjualan (Rp)',
                                            data: values.length ? values : [0],
                                            backgroundColor: '#E5B567',
                                            borderRadius: 6
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        plugins: { legend: { display: false } },
                                        scales: {
                                            x: { ticks: { color: tickColor }, grid: { color: gridColor } },
                                            y: { ticks: { color: tickColor }, grid: { color: gridColor } }
                                        }
                                    }
                                });
                            }
                        }">
                        <canvas x-ref="canvas"></canvas>
                    </div>
                </div>

                <!-- Grafik 3: Top 10 Produk Terlaris (Cup) -->
                <div class="espresso-card p-5 rounded-2xl space-y-3">
                    <div class="flex justify-between items-center">
                        <h3 class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] text-sm">Top 10 Menu Terlaris (Cup)</h3>
                        <span class="text-[10px] font-bold text-blue-700 dark:text-blue-300 bg-blue-100 dark:bg-blue-950/70 px-2.5 py-0.5 rounded-full">Horizontal Bar</span>
                    </div>
                    <div class="h-64 relative" data-labels="{{ json_encode($chartProdukLabels) }}"
                        data-values="{{ json_encode($chartProdukValues) }}" x-data="{
                            chart: null,
                            init() {
                                let labels = JSON.parse(this.$el.dataset.labels || '[]');
                                let values = JSON.parse(this.$el.dataset.values || '[]');
                                let isDark = document.documentElement.classList.contains('dark');
                                let tickColor = isDark ? '#C8B9A6' : '#57534E';
                                let gridColor = isDark ? 'rgba(229, 181, 103, 0.1)' : 'rgba(0,0,0,0.06)';
                                if (this.chart) this.chart.destroy();
                                this.chart = new Chart(this.$refs.canvas, {
                                    type: 'bar',
                                    data: {
                                        labels: labels.length ? labels : ['Belum Ada Transaksi'],
                                        datasets: [{
                                            label: 'Terjual (Cup)',
                                            data: values.length ? values : [0],
                                            backgroundColor: '#3b82f6',
                                            borderRadius: 6
                                        }]
                                    },
                                    options: {
                                        indexAxis: 'y',
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        plugins: { legend: { display: false } },
                                        scales: {
                                            x: { ticks: { color: tickColor }, grid: { color: gridColor } },
                                            y: { ticks: { color: tickColor }, grid: { color: gridColor } }
                                        }
                                    }
                                });
                            }
                        }">
                        <canvas x-ref="canvas"></canvas>
                    </div>
                </div>

                <!-- Grafik 4: Tren Pengeluaran Operasional -->
                <div class="espresso-card p-5 rounded-2xl space-y-3">
                    <div class="flex justify-between items-center">
                        <h3 class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] text-sm">Tren Pengeluaran Operasional Harian</h3>
                        <span class="text-[10px] font-bold text-rose-700 dark:text-rose-300 bg-rose-100 dark:bg-rose-950/70 px-2.5 py-0.5 rounded-full">Expense Trend</span>
                    </div>
                    <div class="h-64 relative" data-labels="{{ json_encode($chartPengeluaranLabels) }}"
                        data-values="{{ json_encode($chartPengeluaranValues) }}" x-data="{
                            chart: null,
                            init() {
                                let labels = JSON.parse(this.$el.dataset.labels || '[]');
                                let values = JSON.parse(this.$el.dataset.values || '[]');
                                let isDark = document.documentElement.classList.contains('dark');
                                let tickColor = isDark ? '#C8B9A6' : '#57534E';
                                let gridColor = isDark ? 'rgba(229, 181, 103, 0.1)' : 'rgba(0,0,0,0.06)';
                                if (this.chart) this.chart.destroy();
                                this.chart = new Chart(this.$refs.canvas, {
                                    type: 'line',
                                    data: {
                                        labels: labels.length ? labels : ['Belum Ada Pengeluaran'],
                                        datasets: [{
                                            label: 'Pengeluaran (Rp)',
                                            data: values.length ? values : [0],
                                            borderColor: '#f43f5e',
                                            backgroundColor: 'rgba(244, 63, 94, 0.14)',
                                            fill: true,
                                            tension: 0.35,
                                            pointRadius: 3
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        plugins: { legend: { display: false } },
                                        scales: {
                                            x: { ticks: { color: tickColor }, grid: { color: gridColor } },
                                            y: { ticks: { color: tickColor }, grid: { color: gridColor } }
                                        }
                                    }
                                });
                            }
                        }">
                        <canvas x-ref="canvas"></canvas>
                    </div>
                </div>

            </div>

            <!-- Section 4: Peringkat Performa Lapak & Jejak Audit Log Terbaru -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 text-xs">

                <!-- Kolom Kiri (5 Kolom): Peringkat Performa Armada Lapak -->
                <div class="lg:col-span-5 espresso-card p-5 rounded-2xl space-y-4">
                    <div class="flex justify-between items-center border-b border-stone-200 dark:border-[#E5B567]/15 pb-3">
                        <div>
                            <h3 class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] text-sm">Peringkat Performa Armada Lapak</h3>
                            <p class="text-[11px] text-stone-500 dark:text-[#C8B9A6]">
                                Berdasarkan kontribusi omzet ({{ $filterRange }} hari terakhir)
                            </p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @forelse ($penjualanPerLapak as $idx => $lpk)
                            @php
                                $omzetLapak = (float) ($lpk->transaksis_sum_total_harga ?? 0);
                                $persenKontribusi = $totalOmzet > 0 ? round(($omzetLapak / $totalOmzet) * 100, 1) : 0;
                            @endphp
                            <div class="espresso-subcard p-3.5 rounded-xl space-y-2">
                                <div class="flex justify-between items-center gap-2">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <span class="w-6 h-6 shrink-0 rounded-full {{ $idx === 0 ? 'bg-amber-500 text-white dark:bg-[#E5B567] dark:text-[#140E0B]' : 'bg-stone-200 text-stone-700 dark:bg-[#1C1410] dark:text-[#C8B9A6]' }} font-black text-[11px] flex items-center justify-center tabular-nums">
                                            {{ $idx + 1 }}
                                        </span>
                                        <div class="min-w-0">
                                            <span class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] block truncate">{{ $lpk->nama_lapak }}</span>
                                            <span class="text-[10px] text-stone-500 dark:text-[#C8B9A6] tabular-nums">
                                                {{ $lpk->total_transaksi_selesai ?? 0 }} transaksi • {{ $lpk->users_count ?? 0 }} staf
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <span class="font-heading font-black text-emerald-600 dark:text-emerald-400 tabular-nums block">
                                            Rp {{ number_format($omzetLapak, 0, ',', '.') }}
                                        </span>
                                        <span class="text-[10px] font-bold text-stone-500 dark:text-[#E5B567] tabular-nums">
                                            {{ $persenKontribusi }}% omzet
                                        </span>
                                    </div>
                                </div>
                                <div class="w-full bg-stone-200 dark:bg-[#140E0B] h-1.5 rounded-full overflow-hidden">
                                    <div class="bg-amber-500 dark:bg-[#E5B567] h-1.5 rounded-full"
                                        style="width: {{ min($persenKontribusi, 100) }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-stone-400 dark:text-[#C8B9A6] italic py-6">Belum ada armada lapak terdaftar.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Kolom Kanan (7 Kolom): Aktivitas Sistem & Audit Log Terbaru -->
                <div class="lg:col-span-7 espresso-card p-5 rounded-2xl space-y-4">
                    <div class="flex justify-between items-center border-b border-stone-200 dark:border-[#E5B567]/15 pb-3">
                        <div>
                            <h3 class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] text-sm">
                                Jejak Aktivitas Sistem Terbaru (Live Audit Feed)
                            </h3>
                            <p class="text-[11px] text-stone-500 dark:text-[#C8B9A6]">
                                6 operasi terakhir yang tercatat di seluruh modul Bee Kopi
                            </p>
                        </div>
                    </div>

                    <div class="divide-y divide-stone-200 dark:divide-[#E5B567]/15">
                        @forelse ($recentLogs as $log)
                            <div class="py-3 flex items-start justify-between gap-3">
                                <div class="space-y-0.5 min-w-0">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="font-bold text-stone-900 dark:text-[#F8F4EE]">
                                            {{ $log->user->name ?? 'Sistem' }}
                                        </span>
                                        <span class="px-2 py-0.5 bg-amber-100 text-amber-800 dark:bg-[#E5B567]/15 dark:text-[#E5B567] border border-amber-200 dark:border-[#E5B567]/30 rounded-full text-[9px] font-bold">
                                            {{ $log->user->role->label ?? ($log->user->role->name ?? 'Sistem') }}
                                        </span>
                                    </div>
                                    <p class="text-stone-700 dark:text-[#F8F4EE]/90 font-semibold text-xs">{{ $log->aktivitas }}</p>
                                    @if (!empty($log->keterangan))
                                        <p class="text-[11px] text-stone-500 dark:text-[#C8B9A6]">{{ $log->keterangan }}</p>
                                    @endif
                                </div>
                                <span class="text-[10px] text-stone-400 dark:text-[#C8B9A6] whitespace-nowrap font-medium shrink-0">
                                    {{ $log->created_at ? $log->created_at->diffForHumans() : '-' }}
                                </span>
                            </div>
                        @empty
                            <p class="text-center text-stone-400 dark:text-[#C8B9A6] italic py-8">
                                Belum ada rekaman aktivitas di Audit Log.
                            </p>
                        @endforelse
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>
