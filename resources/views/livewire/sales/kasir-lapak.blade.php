<div>
    <div class="min-h-screen">
        @php
            $targetHarian = 150;
            $persenGauge = min(100, max(6, round(($cupHariIni / $targetHarian) * 100)));
            $arcLength = 157; // setengah keliling lingkaran r=50
            $dashOffset = $arcLength - ($arcLength * ($persenGauge / 100));
        @endphp
        <!-- Top Espresso Curved Header (Semi-Circle Gauge + Ringkasan Penjualan) -->
        <div class="relative overflow-hidden bg-gradient-to-br from-[#231611] via-[#1A110D] to-[#120C09] dark:from-[#231611]/95 dark:via-[#1A110D]/95 dark:to-[#120C09]/95 rounded-b-[28px] border-b border-[#E5B567]/25 px-3.5 sm:px-6 pt-3 pb-10 shadow-lg">
            <!-- Motif Honeycomb Tipis -->
            <svg class="pointer-events-none absolute right-0 top-0 h-full w-48 text-[#E5B567]/10" viewBox="0 0 180 180" fill="none">
                <path d="M90 15l26 15v30L90 75 64 60V30l26-15zm52 30l26 15v30l-26 15-26-15V60l26-15zm-52 60l26 15v30l-26 15-26-15v-30l26-15z" stroke="currentColor" stroke-width="1.2"/>
            </svg>

            <div class="max-w-7xl mx-auto relative z-10">
                <div class="grid grid-cols-12 items-center gap-3 sm:gap-5">
                    <!-- Kiri: Semi-Circle Gold Arc Gauge (Cup Hari Ini) -->
                    <div class="col-span-5 sm:col-span-5 flex flex-col items-center justify-center text-center">
                        <div class="relative w-32 sm:w-40 h-20 sm:h-24 flex items-end justify-center">
                            <svg class="w-full h-full overflow-visible" viewBox="0 0 120 70">
                                <!-- Track Busur -->
                                <path d="M 10 60 A 50 50 0 0 1 110 60" fill="none" stroke="rgba(255,255,255,0.12)" stroke-width="10" stroke-linecap="round" />
                                <!-- Progress Busur Emas -->
                                <path d="M 10 60 A 50 50 0 0 1 110 60" fill="none" stroke="url(#goldArcGrad)" stroke-width="10" stroke-linecap="round"
                                    stroke-dasharray="{{ $arcLength }}" stroke-dashoffset="{{ $dashOffset }}" />
                                <defs>
                                    <linearGradient id="goldArcGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                        <stop offset="0%" stop-color="#E5B567" />
                                        <stop offset="100%" stop-color="#D97706" />
                                    </linearGradient>
                                </defs>
                            </svg>
                            <div class="absolute bottom-0 inset-x-0 flex flex-col items-center leading-none">
                                <span class="font-heading text-2xl sm:text-3xl font-extrabold text-[#F8F4EE] tabular-nums">
                                    {{ number_format($cupHariIni, 0, ',', '.') }}
                                </span>
                                <span class="text-[10px] text-[#C8B9A6] mt-0.5 tabular-nums">/ {{ $targetHarian }} Cup</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 mt-2">
                            <span class="text-[11px] font-medium text-[#C8B9A6]">Cup Hari Ini</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                {{ Auth::user()->lapak->nama_lapak ?? 'Lapak' }}
                            </span>
                        </div>
                    </div>

                    <!-- Kanan: Ringkasan Penjualan Card -->
                    <div class="col-span-7 sm:col-span-7">
                        <div class="rounded-2xl p-3 sm:p-4 bg-white/[0.06] backdrop-blur-md border border-[#E5B567]/20 space-y-2">
                            <div class="flex items-center justify-between border-b border-white/10 pb-1.5">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#C8B9A6]">
                                    Ringkasan Penjualan
                                </span>
                                <span class="text-[10px] font-semibold text-[#E5B567] hidden sm:inline">
                                    {{ now()->translatedFormat('d M Y') }}
                                </span>
                            </div>

                            <div class="space-y-1.5 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="text-[#C8B9A6] text-[11px]">7 Hari</span>
                                    <span class="font-heading font-bold text-[#F8F4EE] tabular-nums">
                                        {{ number_format($cup7Hari, 0, ',', '.') }} Cup
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[#C8B9A6] text-[11px]">15 Hari</span>
                                    <span class="font-heading font-bold text-[#F8F4EE] tabular-nums">
                                        {{ number_format($cup15Hari, 0, ',', '.') }} Cup
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[#C8B9A6] text-[11px]">30 Hari</span>
                                    <span class="font-heading font-bold text-[#F8F4EE] tabular-nums">
                                        {{ number_format($cup30Hari, 0, ',', '.') }} Cup
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-3.5 sm:px-6 pb-6 max-w-7xl mx-auto space-y-4 sm:space-y-5 -mt-6 relative z-20">

            <!-- Toast Notification Bridge -->
            <x-flash-toast />

            <!-- Section 1: Grid Menu Produk & Keranjang (Instan 0ms di Client, 1x Request saat Proses Transaksi) -->
            <div wire:key="kasir-pos-workspace" x-data="{
                stoks: @js($stokMenu),
                cart: {},
                search: '',
                kategori: '',
                metode: 'tunai',
                bayarTunai: '',
                bayarQris: '',
                activeSplitField: 'bayarTunai',
                isMobile: window.innerWidth < 1024,
                processing: false,
                notify(type, message) {
                    window.dispatchEvent(new CustomEvent('toast', { detail: { type, message } }));
                },
                formatRp(n) {
                    return new Intl.NumberFormat('id-ID').format(Number(n || 0));
                },
                get filteredStoks() {
                    const q = this.search.trim().toLowerCase();
                    return this.stoks.filter(s => {
                        const matchCat = !this.kategori || s.kategori === this.kategori;
                        const matchSearch = !q || s.nama_produk.toLowerCase().includes(q);
                        return matchCat && matchSearch;
                    });
                },
                get cartItems() {
                    return Object.values(this.cart);
                },
                get totalCup() {
                    return this.cartItems.reduce((sum, i) => sum + i.jumlah, 0);
                },
                get totalHarga() {
                    return this.cartItems.reduce((sum, i) => sum + i.subtotal, 0);
                },
                get nominalTunai() {
                    return Math.max(0, parseInt(this.bayarTunai || 0, 10) || 0);
                },
                get nominalQris() {
                    return Math.max(0, parseInt(this.bayarQris || 0, 10) || 0);
                },
                get totalSplitBayar() {
                    return this.nominalTunai + this.nominalQris;
                },
                appendZeros(field) {
                    const current = String(this[field] ?? '').replace(/\D/g, '');
                    if (!current || current === '0') return;
                    this[field] = current + '000';
                },
                keypadInput(val) {
                    const field = this.activeSplitField || 'bayarTunai';
                    const current = String(this[field] ?? '').replace(/\D/g, '');
                    if (val === 'backspace') {
                        this[field] = current.slice(0, -1);
                        return;
                    }
                    if (val === 'clear') {
                        this[field] = '';
                        return;
                    }
                    if (!current || current === '0') {
                        if (val === '0' || val === '00' || val === '000') {
                            this[field] = '';
                            return;
                        }
                        this[field] = val;
                        return;
                    }
                    this[field] = current + val;
                },
                isiSisa(target) {
                    const field = target || (this.activeSplitField === 'bayarQris' ? 'qris' : 'tunai');
                    if (field === 'tunai') {
                        this.bayarTunai = String(Math.max(0, this.totalHarga - this.nominalQris));
                    } else {
                        this.bayarQris = String(Math.max(0, this.totalHarga - this.nominalTunai));
                    }
                },
                tambah(produkId) {
                    const produk = this.stoks.find(s => s.produk_id === produkId);
                    if (!produk || produk.jumlah_stok <= 0) {
                        this.notify('error', 'Stok produk ini di lapak Anda telah habis!');
                        return;
                    }
                    const currentQty = this.cart[produkId] ? this.cart[produkId].jumlah : 0;
                    if (currentQty + 1 > produk.jumlah_stok) {
                        this.notify('error', 'Jumlah melebihi sisa stok yang tersedia!');
                        return;
                    }
                    if (this.cart[produkId]) {
                        this.cart[produkId].jumlah++;
                        this.cart[produkId].subtotal = this.cart[produkId].jumlah * produk.harga_jual;
                    } else {
                        this.cart[produkId] = {
                            produk_id: produk.produk_id,
                            nama_produk: produk.nama_produk,
                            harga_jual: produk.harga_jual,
                            jumlah: 1,
                            subtotal: produk.harga_jual
                        };
                    }
                },
                kurangi(produkId) {
                    if (!this.cart[produkId]) return;
                    this.cart[produkId].jumlah--;
                    if (this.cart[produkId].jumlah <= 0) {
                        delete this.cart[produkId];
                    } else {
                        this.cart[produkId].subtotal = this.cart[produkId].jumlah * this.cart[produkId].harga_jual;
                    }
                },
                async checkout() {
                    if (this.processing || this.cartItems.length === 0) return;
                    if (this.metode === 'split') {
                        const tunai = this.nominalTunai;
                        const qris = this.nominalQris;
                        if (tunai < 0 || qris < 0) {
                            this.notify('error', 'Nominal Tunai dan QRIS tidak boleh negatif.');
                            return;
                        }
                        if (tunai + qris !== this.totalHarga) {
                            const selisih = (tunai + qris) - this.totalHarga;
                            const msg = selisih > 0 ?
                                `Nominal Tunai + QRIS melebihi Total Transaksi sebesar Rp ${this.formatRp(selisih)}.` :
                                `Nominal Tunai + QRIS kurang Rp ${this.formatRp(Math.abs(selisih))} dari Total Transaksi.`;
                            this.notify('error', msg);
                            return;
                        }
                    }
                    this.processing = true;
                    try {
                        await $wire.prosesTransaksi(
                            this.cartItems,
                            this.metode,
                            this.metode === 'split' ? this.nominalTunai : null,
                            this.metode === 'split' ? this.nominalQris : null
                        );
                    } finally {
                        this.processing = false;
                    }
                },
                onCheckoutSuccess(freshStoks) {
                    this.stoks = freshStoks;
                    this.cart = {};
                    this.metode = 'tunai';
                    this.bayarTunai = '';
                    this.bayarQris = '';
                }
            }"
                @resize.window="isMobile = window.innerWidth < 1024"
            @pos-transaksi-berhasil.window="onCheckoutSuccess($event.detail.stoks)">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Grid Menu Produk -->
                    <div class="lg:col-span-2 space-y-4">
                        <div class="flex flex-col gap-3">
                            <!-- Floating Search Bar -->
                            <div class="flex items-center gap-2 bg-white dark:bg-[#221611] rounded-2xl p-1.5 shadow-[0_8px_24px_rgba(0,0,0,0.12)] border border-stone-200/90 dark:border-[#E5B567]/25">
                                <div class="relative flex-1">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400 dark:text-[#E5B567]/70 pointer-events-none">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </span>
                                    <input type="text" x-model="search" placeholder="Cari menu kopi atau snack..."
                                        class="w-full pl-10 pr-4 py-2 rounded-xl text-sm border-0 focus:ring-0 bg-transparent text-stone-900 dark:text-[#F8F4EE] placeholder-stone-400">
                                </div>
                                <button type="button" @click="search = ''; kategori = ''" title="Reset Filter"
                                    class="p-2.5 rounded-xl bg-stone-100 dark:bg-[#140E0B] text-stone-600 dark:text-[#E5B567] hover:bg-stone-200 dark:hover:bg-[#2D2019] transition shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                        <line x1="4" x2="20" y1="6" y2="6" />
                                        <line x1="7" x2="17" y1="12" y2="12" />
                                        <line x1="10" x2="14" y1="18" y2="18" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Category Pill Tabs -->
                            <div class="flex items-center gap-2 overflow-x-auto pb-0.5 text-xs">
                                @foreach (['' => 'Semua', 'Kopi' => 'Kopi', 'Non-Kopi' => 'Non-Kopi', 'Snack' => 'Snack'] as $katVal => $katLabel)
                                    <button type="button" @click="kategori = '{{ $katVal }}'"
                                        :class="kategori === '{{ $katVal }}'
                                            ? 'bg-stone-900 text-white dark:bg-[#B91C1C] dark:text-[#F8F4EE] border-transparent shadow-sm'
                                            : 'bg-white/90 text-stone-700 border-stone-200 dark:bg-[#221611]/85 dark:text-[#F8F4EE]/80 dark:border-[#E5B567]/20 hover:border-[#E5B567]/50'"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border font-semibold transition whitespace-nowrap">
                                        <span>{{ $katLabel }}</span>
                                        @if ($katVal === '')
                                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold tabular-nums"
                                                :class="kategori === '' ? 'bg-white/20 text-white' : 'bg-stone-100 dark:bg-white/10'"
                                                x-text="stoks.length"></span>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3.5">
                            <template x-for="stok in filteredStoks" :key="stok.produk_id">
                                @php
                                    // Warna kartu lembut per varian pada light mode; espresso glassmorphic pada dark mode
                                @endphp
                                <div @click="if (stok.jumlah_stok > 0) tambah(stok.produk_id)"
                                    :class="[
                                        cart[stok.produk_id] ? 'ring-2 ring-[#B91C1C] dark:ring-[#EF4444]' : 'hover:ring-1 hover:ring-[#E5B567]/50',
                                        stok.jumlah_stok <= 0 ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer',
                                        stok.nama_produk.toLowerCase().includes('strong') || stok.nama_produk.toLowerCase().includes('americano')
                                            ? 'bg-[#1F1713] text-[#F8F4EE] border-[#E5B567]/25'
                                            : (stok.nama_produk.toLowerCase().includes('matcha')
                                                ? 'bg-[#E5EFE0] dark:bg-[#1E241C]/90 text-stone-900 dark:text-[#F8F4EE] border-emerald-200 dark:border-emerald-500/25'
                                                : (stok.nama_produk.toLowerCase().includes('butterscotch') || stok.nama_produk.toLowerCase().includes('caramel')
                                                    ? 'bg-[#F7EAD5] dark:bg-[#2A2018]/90 text-stone-900 dark:text-[#F8F4EE] border-amber-200 dark:border-[#E5B567]/25'
                                                    : 'bg-[#F5EFE6] dark:bg-[#231914]/90 text-stone-900 dark:text-[#F8F4EE] border-stone-200/80 dark:border-[#E5B567]/25'))
                                    ]"
                                    class="relative rounded-2xl p-3.5 border shadow-sm transition-all duration-150 flex flex-col justify-between gap-2.5 overflow-hidden">

                                    <!-- Top Drink Cup Visual (Foto Upload atau Ikon Default) -->
                                    <div class="flex justify-center pt-0.5 pb-1">
                                        <template x-if="stok.gambar">
                                            <img :src="stok.gambar" :alt="stok.nama_produk" loading="lazy"
                                                class="h-24 sm:h-28 w-auto object-contain drop-shadow-[0_6px_12px_rgba(0,0,0,0.22)]">
                                        </template>
                                        <template x-if="!stok.gambar">
                                            <div class="w-16 h-16 rounded-2xl flex items-center justify-center shadow-inner"
                                                :class="stok.nama_produk.toLowerCase().includes('strong') || stok.nama_produk.toLowerCase().includes('americano')
                                                    ? 'bg-black/35 text-[#E5B567]'
                                                    : (stok.nama_produk.toLowerCase().includes('matcha')
                                                        ? 'bg-emerald-600/15 text-emerald-700 dark:text-emerald-300'
                                                        : 'bg-amber-900/10 dark:bg-black/30 text-amber-800 dark:text-[#E5B567]')">
                                                <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 8h12l-1.2 11a2 2 0 0 1-2 1.8H9.2a2 2 0 0 1-2-1.8L6 8Z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8V4l3-1" />
                                                </svg>
                                            </div>
                                        </template>
                                    </div>

                                    <!-- Title & Price -->
                                    <div>
                                        <h3 class="font-heading font-bold text-sm leading-snug line-clamp-2"
                                            x-text="stok.nama_produk"></h3>
                                        <p class="font-heading font-extrabold text-sm mt-1 tabular-nums"
                                            :class="stok.nama_produk.toLowerCase().includes('strong') || stok.nama_produk.toLowerCase().includes('americano') ? 'text-[#E5B567]' : 'text-stone-900 dark:text-[#E5B567]'">
                                            Rp <span x-text="formatRp(stok.harga_jual)"></span>
                                        </p>
                                    </div>

                                    <!-- Bottom Stock Badge + Circular / Pill Add Button -->
                                    <div class="flex items-center justify-between gap-1.5 pt-1" @click.stop>
                                        <div>
                                            <template x-if="stok.jumlah_stok <= 0">
                                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-600 text-white">Habis</span>
                                            </template>
                                            <template x-if="stok.jumlah_stok > 0 && stok.jumlah_stok <= stok.stok_minimum">
                                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-600 text-white tabular-nums">
                                                    Menipis • <span class="ml-0.5" x-text="stok.jumlah_stok"></span>
                                                </span>
                                            </template>
                                            <template x-if="stok.jumlah_stok > stok.stok_minimum">
                                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-600 text-white tabular-nums">
                                                    Stok <span class="ml-1" x-text="stok.jumlah_stok"></span>
                                                </span>
                                            </template>
                                        </div>

                                        <div>
                                            <template x-if="!cart[stok.produk_id]">
                                                <button type="button" @click="tambah(stok.produk_id)" :disabled="stok.jumlah_stok <= 0"
                                                    class="w-7 h-7 rounded-full flex items-center justify-center font-bold text-sm text-white shadow-sm transition disabled:opacity-40"
                                                    :class="stok.nama_produk.toLowerCase().includes('strong') || stok.nama_produk.toLowerCase().includes('americano')
                                                        ? 'bg-red-600 hover:bg-red-700'
                                                        : 'bg-stone-900 hover:bg-black dark:bg-[#B91C1C] dark:hover:bg-red-700'">
                                                    +
                                                </button>
                                            </template>
                                            <template x-if="cart[stok.produk_id]">
                                                <div class="inline-flex items-center rounded-full bg-stone-900 dark:bg-[#B91C1C] text-white px-1 py-0.5 shadow-sm">
                                                    <button type="button" @click="kurangi(stok.produk_id)"
                                                        class="w-5 h-5 flex items-center justify-center font-bold text-xs hover:opacity-75">-</button>
                                                    <span class="w-5 text-center text-[11px] font-bold tabular-nums"
                                                        x-text="cart[stok.produk_id].jumlah"></span>
                                                    <button type="button" @click="tambah(stok.produk_id)"
                                                        class="w-5 h-5 flex items-center justify-center font-bold text-xs hover:opacity-75">+</button>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <template x-if="filteredStoks.length === 0">
                                <div
                                    class="col-span-full py-10 text-center bg-white rounded-2xl border border-dashed border-gray-200 space-y-2">
                                    <svg class="w-8 h-8 mx-auto text-gray-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M17 8h1a4 4 0 010 8h-1M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8zm3-4h2m4 0h2" />
                                    </svg>
                                    <p class="text-gray-400 text-xs font-medium">Tidak ada produk yang sesuai atau stok
                                        belum tersedia.</p>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Panel Ringkasan Keranjang (Espresso Gold Receipt Style) -->
                    <div id="panel-keranjang"
                        class="espresso-card p-4 sm:p-5 rounded-2xl flex flex-col justify-between h-fit space-y-4">
                        <div>
                            <div class="flex items-center justify-between border-b border-dashed border-stone-200 dark:border-[#E5B567]/20 pb-3">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-[#B91C1C] dark:text-[#E5B567] shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 17.5v-11" />
                                    </svg>
                                    <h2 class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] text-sm">Struk Pesanan</h2>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold tabular-nums border border-[#E5B567]/35 bg-[#E5B567]/15 text-stone-700 dark:text-[#E5B567]"
                                    x-text="cartItems.reduce((sum, i) => sum + i.jumlah, 0) + ' Cup'"></span>
                            </div>

                            <div class="divide-y divide-gray-100 max-h-72 overflow-y-auto my-2">
                                <template x-for="item in cartItems" :key="item.produk_id">
                                    <div class="py-2.5 flex justify-between items-center text-xs">
                                        <div class="space-y-0.5">
                                            <p class="font-bold text-gray-800" x-text="item.nama_produk"></p>
                                            <p class="text-gray-400">@ Rp <span
                                                    x-text="formatRp(item.harga_jual)"></span></p>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <button type="button" @click="kurangi(item.produk_id)"
                                                class="w-6 h-6 rounded-md bg-gray-100 text-gray-600 font-bold flex items-center justify-center hover:bg-gray-200">-</button>
                                            <span class="font-bold text-gray-800 w-4 text-center tabular-nums"
                                                x-text="item.jumlah"></span>
                                            <button type="button" @click="tambah(item.produk_id)"
                                                class="w-6 h-6 rounded-md bg-amber-100 text-amber-700 font-bold flex items-center justify-center hover:bg-amber-200">+</button>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="cartItems.length === 0">
                                    <div class="py-8 text-center text-gray-400 text-xs">
                                        Keranjang masih kosong
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div class="space-y-3 pt-3 border-t border-dashed border-stone-200 dark:border-[#E5B567]/20 text-xs">
                            <div>
                                <label class="block font-semibold text-stone-700 dark:text-stone-300 mb-1.5">Metode Pembayaran</label>
                                <div class="grid grid-cols-3 gap-1.5 p-1 rounded-xl espresso-subcard">
                                    @foreach (['tunai' => 'Tunai', 'qris' => 'QRIS', 'split' => 'Split'] as $mVal => $mLabel)
                                        <button type="button"
                                            @click="metode = '{{ $mVal }}'; if ('{{ $mVal }}' !== 'split') { bayarTunai = ''; bayarQris = ''; }"
                                            :class="metode === '{{ $mVal }}'
                                                ? 'bg-[#B91C1C]/20 dark:bg-[#B91C1C]/35 text-[#B91C1C] dark:text-[#F8F4EE] border border-[#EF4444]/60 font-bold'
                                                : 'text-stone-500 dark:text-stone-400 font-medium border border-transparent hover:text-stone-800 dark:hover:text-[#F8F4EE]'"
                                            class="py-1.5 px-2 rounded-lg text-xs transition text-center">
                                            {{ $mLabel }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Form Input Khusus Opsi Split Payment -->
                            <template x-if="metode === 'split'">
                                <div class="p-3 bg-amber-50/70 border border-amber-200/80 rounded-lg space-y-2">
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[11px] font-semibold text-gray-700 mb-1">Nominal
                                                Tunai</label>
                                            <div class="relative">
                                                <span
                                                    class="absolute left-2.5 top-1/2 -translate-y-1/2 text-xs text-gray-400 font-bold pointer-events-none">Rp</span>
                                                <input type="text" inputmode="numeric" :readonly="isMobile"
                                                    x-model="bayarTunai" placeholder="0"
                                                    @focus="activeSplitField = 'bayarTunai'"
                                                    @click="activeSplitField = 'bayarTunai'"
                                                    :class="activeSplitField === 'bayarTunai' ? 'border-amber-500 ring-2 ring-amber-500/40' : 'border-gray-200'"
                                                    class="w-full pl-7 pr-2 py-1.5 border rounded-md text-xs font-bold tabular-nums focus:outline-none bg-white cursor-pointer lg:cursor-text">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-gray-700 mb-1">Nominal
                                                QRIS</label>
                                            <div class="relative">
                                                <span
                                                    class="absolute left-2.5 top-1/2 -translate-y-1/2 text-xs text-gray-400 font-bold pointer-events-none">Rp</span>
                                                <input type="text" inputmode="numeric" :readonly="isMobile"
                                                    x-model="bayarQris" placeholder="0"
                                                    @focus="activeSplitField = 'bayarQris'"
                                                    @click="activeSplitField = 'bayarQris'"
                                                    :class="activeSplitField === 'bayarQris' ? 'border-amber-500 ring-2 ring-amber-500/40' : 'border-gray-200'"
                                                    class="w-full pl-7 pr-2 py-1.5 border rounded-md text-xs font-bold tabular-nums focus:outline-none bg-white cursor-pointer lg:cursor-text">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Keypad Kasir Virtual (Khusus HP/Mobile dengan tombol 000) -->
                                    <div class="lg:hidden pt-2 border-t border-amber-200/60 space-y-1.5">
                                        <div class="flex items-center justify-between text-[10px] font-bold">
                                            <span class="text-gray-600">
                                                Input aktif:
                                                <span class="text-amber-700 uppercase"
                                                    x-text="activeSplitField === 'bayarTunai' ? 'Nominal Tunai' : 'Nominal QRIS'"></span>
                                            </span>
                                            <div class="flex gap-1">
                                                <button type="button" @click="activeSplitField = 'bayarTunai'"
                                                    :class="activeSplitField === 'bayarTunai' ? 'bg-amber-600 text-white' : 'bg-white text-gray-600 border border-gray-200'"
                                                    class="px-2 py-0.5 rounded font-bold">Tunai</button>
                                                <button type="button" @click="activeSplitField = 'bayarQris'"
                                                    :class="activeSplitField === 'bayarQris' ? 'bg-amber-600 text-white' : 'bg-white text-gray-600 border border-gray-200'"
                                                    class="px-2 py-0.5 rounded font-bold">QRIS</button>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-4 gap-1.5 text-xs font-extrabold">
                                            <button type="button" @click="keypadInput('7')" class="py-2 rounded-lg bg-white border border-gray-200 text-gray-800 active:scale-95">7</button>
                                            <button type="button" @click="keypadInput('8')" class="py-2 rounded-lg bg-white border border-gray-200 text-gray-800 active:scale-95">8</button>
                                            <button type="button" @click="keypadInput('9')" class="py-2 rounded-lg bg-white border border-gray-200 text-gray-800 active:scale-95">9</button>
                                            <button type="button" @click="keypadInput('backspace')" class="py-2 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 active:scale-95">&larr;</button>

                                            <button type="button" @click="keypadInput('4')" class="py-2 rounded-lg bg-white border border-gray-200 text-gray-800 active:scale-95">4</button>
                                            <button type="button" @click="keypadInput('5')" class="py-2 rounded-lg bg-white border border-gray-200 text-gray-800 active:scale-95">5</button>
                                            <button type="button" @click="keypadInput('6')" class="py-2 rounded-lg bg-white border border-gray-200 text-gray-800 active:scale-95">6</button>
                                            <button type="button" @click="keypadInput('clear')" class="py-2 rounded-lg bg-gray-100 border border-gray-200 text-gray-700 active:scale-95">C</button>

                                            <button type="button" @click="keypadInput('1')" class="py-2 rounded-lg bg-white border border-gray-200 text-gray-800 active:scale-95">1</button>
                                            <button type="button" @click="keypadInput('2')" class="py-2 rounded-lg bg-white border border-gray-200 text-gray-800 active:scale-95">2</button>
                                            <button type="button" @click="keypadInput('3')" class="py-2 rounded-lg bg-white border border-gray-200 text-gray-800 active:scale-95">3</button>
                                            <button type="button" @click="isiSisa()" class="py-2 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] active:scale-95">Sisa</button>

                                            <button type="button" @click="keypadInput('0')" class="py-2 rounded-lg bg-white border border-gray-200 text-gray-800 active:scale-95">0</button>
                                            <button type="button" @click="keypadInput('00')" class="py-2 rounded-lg bg-white border border-gray-200 text-gray-800 active:scale-95">00</button>
                                            <button type="button" @click="keypadInput('000')" class="py-2 rounded-lg bg-amber-100 border border-amber-300 text-amber-800 active:scale-95">000</button>
                                            <button type="button" @click="activeSplitField = (activeSplitField === 'bayarTunai' ? 'bayarQris' : 'bayarTunai')" class="py-2 rounded-lg bg-blue-50 border border-blue-200 text-blue-700 text-[11px] active:scale-95">Tukar</button>
                                        </div>
                                    </div>

                                    <div
                                        class="flex justify-between items-center text-[11px] pt-1.5 border-t border-amber-200/60">
                                        <span class="text-gray-600">Total Pembayaran:</span>
                                        <span class="font-bold tabular-nums"
                                            :class="totalSplitBayar === totalHarga ? 'text-emerald-600' : 'text-rose-600'">
                                            Rp <span x-text="formatRp(totalSplitBayar)"></span>
                                        </span>
                                    </div>

                                    <template x-if="totalSplitBayar !== totalHarga">
                                        <p class="text-[10px] text-rose-600 italic">
                                            * Total Tunai + QRIS harus persis Rp <span
                                                x-text="formatRp(totalHarga)"></span>
                                        </p>
                                    </template>
                                </div>
                            </template>

                            <div
                                class="flex justify-between items-center gap-3 pt-2 border-t border-stone-200 dark:border-[#E5B567]/20">
                                <div>
                                    <span class="text-xs text-stone-500 dark:text-stone-400 block">Total:</span>
                                    <span class="font-heading font-bold text-[#B91C1C] dark:text-[#F8F4EE] text-base tabular-nums">
                                        Rp <span x-text="formatRp(totalHarga)"></span>
                                    </span>
                                </div>

                                <button type="button" @click="checkout()"
                                    :disabled="processing || cartItems.length === 0"
                                    class="flex-1 py-2.5 px-4 espresso-btn-crimson disabled:opacity-45 text-white font-heading font-bold rounded-xl transition text-xs">
                                    <span x-show="!processing">Proses Transaksi</span>
                                    <span x-show="processing" x-cloak>Memproses...</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Floating Mobile Checkout Bar (Positioned above fixed bottom nav) -->
                <template x-if="cartItems.length > 0">
                    <div
                        class="lg:hidden fixed bottom-[72px] left-3.5 right-3.5 z-40 bg-[#1C1410]/95 backdrop-blur-md text-[#F8F4EE] p-3 rounded-2xl shadow-xl border border-[#E5B567]/35 flex items-center justify-between gap-3 transform-gpu">
                        <div>
                            <span class="text-[10px] text-[#E5B567] font-bold uppercase block">
                                <span x-text="totalCup"></span> Cup di Keranjang
                            </span>
                            <span class="font-heading text-base font-bold tabular-nums">
                                Rp <span x-text="formatRp(totalHarga)"></span>
                            </span>
                        </div>
                        <a href="#panel-keranjang"
                            class="px-4 py-2 espresso-btn-crimson text-white font-bold text-xs rounded-xl transition shrink-0">
                            Bayar Sekarang
                        </a>
                    </div>
                </template>
            </div>

            <!-- Section 2: Riwayat Penjualan Hari Ini (Responsive Stacked Cards on Mobile + Table on Desktop) -->
            <div class="espresso-card rounded-2xl overflow-hidden">
                <div class="p-4 border-b border-stone-200 dark:border-[#E5B567]/20 flex justify-between items-center gap-2">
                    <div>
                        <h2 class="font-heading font-bold text-sm text-stone-900 dark:text-[#F8F4EE]">Riwayat Penjualan Hari Ini</h2>
                        <p class="text-xs text-stone-500 dark:text-stone-400">Daftar transaksi harian yang berhasil diproses di lapak ini.</p>
                    </div>
                    <span
                        class="px-2.5 py-1 rounded-full text-[11px] font-bold tabular-nums border border-[#E5B567]/35 bg-[#E5B567]/15 text-stone-700 dark:text-[#E5B567] shrink-0">
                        Total {{ $riwayatTransaksi->count() }} Transaksi
                    </span>
                </div>

                <!-- Mobile Stacked Card Rows (Expand Detail) -->
                <div class="md:hidden divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-xs">
                    @forelse ($riwayatTransaksi as $tx)
                        <div x-data="{ open: false }" class="p-4 space-y-2">
                            <button type="button" @click="open = !open" class="w-full text-left flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE]">
                                            #{{ $tx->nomor_transaksi ?? ($tx->kode_transaksi ?? $tx->id) }}
                                        </span>
                                        <span class="text-[11px] text-stone-400">
                                            {{ $tx->created_at->format('H:i') }} WIB
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase
                                            {{ strtolower($tx->metode_pembayaran) === 'qris'
                                                ? 'bg-blue-500/15 text-blue-600 dark:text-blue-300 border border-blue-500/30'
                                                : (strtolower($tx->metode_pembayaran) === 'split'
                                                    ? 'bg-purple-500/15 text-purple-600 dark:text-purple-300 border border-purple-500/30'
                                                    : 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-300 border border-emerald-500/30') }}">
                                            {{ $tx->metode_pembayaran === 'split' ? 'Tunai & QRIS' : $tx->metode_pembayaran ?? 'Tunai' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="font-heading font-bold text-sm text-[#B91C1C] dark:text-[#E5B567] tabular-nums">
                                        Rp {{ number_format($tx->total_harga ?? $tx->total, 0, ',', '.') }}
                                    </span>
                                    <svg class="w-4 h-4 text-stone-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                    </svg>
                                </div>
                            </button>

                            <div x-show="open" x-transition.duration.150ms style="display: none;"
                                class="pt-2.5 border-t border-dashed border-stone-200 dark:border-[#E5B567]/20 space-y-2">
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($tx->details as $d)
                                        <span class="inline-flex items-center px-2 py-0.5 espresso-subcard rounded-md text-[11px] text-stone-700 dark:text-stone-200">
                                            {{ $d->produk->nama_produk ?? 'Produk' }} x<b class="ml-0.5">{{ $d->jumlah }}</b>
                                        </span>
                                    @endforeach
                                </div>

                                @if (strtolower($tx->metode_pembayaran) === 'split')
                                    <p class="text-[11px] text-stone-400 tabular-nums">
                                        Tunai: <b>Rp {{ number_format($tx->bayar_tunai ?? 0, 0, ',', '.') }}</b> • QRIS: <b>Rp {{ number_format($tx->bayar_qris ?? 0, 0, ',', '.') }}</b>
                                    </p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-stone-400">
                            Belum ada transaksi penjualan masuk hari ini.
                        </div>
                    @endforelse
                </div>

                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr
                                class="border-b border-stone-200 dark:border-[#E5B567]/20 text-stone-500 dark:text-[#E5B567]/80 font-semibold uppercase whitespace-nowrap">
                                <th class="py-3 px-4">Tanggal & Waktu</th>
                                <th class="py-3 px-4">No. Transaksi</th>
                                <th class="py-3 px-4">Detail Pesanan</th>
                                <th class="py-3 px-4">Metode Bayar</th>
                                <th class="py-3 px-4">Total Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-stone-700 dark:text-stone-200">
                            @forelse ($riwayatTransaksi as $tx)
                                <tr class="hover:bg-black/5 dark:hover:bg-white/5">
                                    <td class="py-3 px-4 text-stone-500 dark:text-stone-400 whitespace-nowrap">
                                        {{ $tx->created_at->format('d/m/Y, H:i') }} WIB
                                    </td>
                                    <td class="py-3 px-4 font-bold text-stone-900 dark:text-[#F8F4EE] whitespace-nowrap">
                                        #{{ $tx->nomor_transaksi ?? ($tx->kode_transaksi ?? $tx->id) }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex flex-wrap gap-1">
                                            @foreach ($tx->details as $d)
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 espresso-subcard rounded text-[11px]">
                                                    {{ $d->produk->nama_produk ?? 'Produk' }}
                                                    x<b>{{ $d->jumlah }}</b>
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <span
                                            class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                            {{ strtolower($tx->metode_pembayaran) === 'qris'
                                                ? 'bg-blue-500/15 text-blue-600 dark:text-blue-300 border border-blue-500/30'
                                                : (strtolower($tx->metode_pembayaran) === 'split'
                                                    ? 'bg-purple-500/15 text-purple-600 dark:text-purple-300 border border-purple-500/30'
                                                    : 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-300 border border-emerald-500/30') }}">
                                            {{ $tx->metode_pembayaran === 'split' ? 'Tunai & QRIS' : $tx->metode_pembayaran ?? 'Tunai' }}
                                        </span>

                                        @if (strtolower($tx->metode_pembayaran) === 'split')
                                            <div class="text-[10px] text-stone-400 mt-1 space-y-0.5">
                                                <div>Tunai: <b class="text-stone-700 dark:text-stone-200">Rp
                                                        {{ number_format($tx->bayar_tunai ?? 0, 0, ',', '.') }}</b>
                                                </div>
                                                <div>QRIS: <b class="text-stone-700 dark:text-stone-200">Rp
                                                        {{ number_format($tx->bayar_qris ?? 0, 0, ',', '.') }}</b>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 font-extrabold text-[#B91C1C] dark:text-[#E5B567] tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($tx->total_harga ?? $tx->total, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-stone-400">
                                        Belum ada transaksi penjualan masuk hari ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
