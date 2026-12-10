<div>
    <div class="p-4 sm:p-6 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto space-y-6">

            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h1 class="text-xl font-bold text-gray-800">Kasir Sales -
                        {{ Auth::user()->lapak->nama_lapak ?? 'Lapak Belum Dipilih' }}</h1>
                    <p class="text-xs text-gray-500">Pilih menu untuk mencatat transaksi harian.</p>
                </div>
                <div class="text-right hidden sm:block">
                    <span class="text-xs text-gray-400">Tanggal: {{ now()->translatedFormat('d F Y') }}</span>
                </div>
            </div>

            <!-- Ringkasan Total Penjualan Cup (Hari Ini, 7 Hari, 15 Hari, 30 Hari) -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                <!-- Cup Hari Ini -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-[10px] sm:text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Cup
                            Hari Ini</p>
                        <h3 class="text-base sm:text-lg font-extrabold text-amber-600 mt-0.5">
                            {{ number_format($cupHariIni, 0, ',', '.') }} <span
                                class="text-xs font-semibold text-amber-500">Cup</span>
                        </h3>
                    </div>
                    <div class="p-2 sm:p-2.5 bg-amber-50 text-amber-600 rounded-lg shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>

                <!-- Cup 7 Hari Terakhir -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-[10px] sm:text-[11px] font-semibold text-gray-400 uppercase tracking-wider">7
                            Hari Terakhir</p>
                        <h3 class="text-base sm:text-lg font-extrabold text-emerald-600 mt-0.5">
                            {{ number_format($cup7Hari, 0, ',', '.') }} <span
                                class="text-xs font-semibold text-emerald-500">Cup</span>
                        </h3>
                    </div>
                    <div class="p-2 sm:p-2.5 bg-emerald-50 text-emerald-600 rounded-lg shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>

                <!-- Cup 15 Hari Terakhir -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-[10px] sm:text-[11px] font-semibold text-gray-400 uppercase tracking-wider">15
                            Hari Terakhir</p>
                        <h3 class="text-base sm:text-lg font-extrabold text-blue-600 mt-0.5">
                            {{ number_format($cup15Hari, 0, ',', '.') }} <span
                                class="text-xs font-semibold text-blue-500">Cup</span>
                        </h3>
                    </div>
                    <div class="p-2 sm:p-2.5 bg-blue-50 text-blue-600 rounded-lg shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>

                <!-- Cup 30 Hari Terakhir -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-[10px] sm:text-[11px] font-semibold text-gray-400 uppercase tracking-wider">30
                            Hari Terakhir</p>
                        <h3 class="text-base sm:text-lg font-extrabold text-purple-600 mt-0.5">
                            {{ number_format($cup30Hari, 0, ',', '.') }} <span
                                class="text-xs font-semibold text-purple-500">Cup</span>
                        </h3>
                    </div>
                    <div class="p-2 sm:p-2.5 bg-purple-50 text-purple-600 rounded-lg shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                </div>
            </div>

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
                        <div class="flex flex-col sm:flex-row gap-2.5">
                            <div class="relative flex-1">
                                <span
                                    class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 pointer-events-none">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </span>
                                <input type="text" x-model="search" placeholder="Cari nama menu kopi..."
                                    class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 bg-white">
                            </div>

                            <!-- Category Pill Tabs -->
                            <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5 text-xs shrink-0">
                                @foreach (['' => 'Semua', 'Kopi' => 'Kopi', 'Non-Kopi' => 'Non-Kopi', 'Snack' => 'Snack'] as $katVal => $katLabel)
                                    <button type="button" @click="kategori = '{{ $katVal }}'"
                                        :class="kategori === '{{ $katVal }}' ? 'bg-amber-600 text-white shadow-sm' :
                                            'bg-white text-gray-600 border border-gray-200 hover:border-amber-300'"
                                        class="px-3 py-2 rounded-xl font-bold transition whitespace-nowrap">
                                        {{ $katLabel }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            <template x-for="stok in filteredStoks" :key="stok.produk_id">
                                <button type="button" @click="tambah(stok.produk_id)" :disabled="stok.jumlah_stok <= 0"
                                    class="text-left bg-white p-4 rounded-2xl shadow-sm border border-gray-100 active:scale-[0.98] disabled:opacity-55 disabled:cursor-not-allowed transition-transform duration-100 relative flex flex-col justify-between group">

                                    <template x-if="stok.jumlah_stok <= stok.stok_minimum && stok.jumlah_stok > 0">
                                        <span
                                            class="absolute top-2.5 right-2.5 inline-flex items-center gap-1 px-2 py-0.5 bg-amber-100 text-amber-800 text-[10px] font-bold rounded-full">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Menipis
                                        </span>
                                    </template>
                                    <template x-if="stok.jumlah_stok <= 0">
                                        <span
                                            class="absolute top-2.5 right-2.5 px-2 py-0.5 bg-rose-100 text-rose-700 text-[10px] font-bold rounded-full">Habis</span>
                                    </template>

                                    <div>
                                        <span class="text-[10px] text-gray-400 uppercase font-bold tracking-wider"
                                            x-text="stok.kategori"></span>
                                        <h3 class="font-bold text-gray-800 group-hover:text-amber-700 text-sm mt-0.5 transition"
                                            x-text="stok.nama_produk"></h3>
                                        <p class="text-amber-600 font-black text-sm mt-1 tabular-nums">
                                            Rp <span x-text="formatRp(stok.harga_jual)"></span>
                                        </p>
                                    </div>

                                    <div
                                        class="mt-3 pt-2 border-t border-gray-100 flex justify-between items-center text-xs w-full">
                                        <span class="text-gray-400">Stok:</span>
                                        <span class="font-bold tabular-nums"
                                            :class="stok.jumlah_stok <= stok.stok_minimum ? 'text-amber-600' : 'text-gray-700'">
                                            <span x-text="stok.jumlah_stok"></span> cup
                                        </span>
                                    </div>
                                </button>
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

                    <!-- Panel Ringkasan Keranjang -->
                    <div id="panel-keranjang"
                        class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between h-fit space-y-4">
                        <div>
                            <h2 class="font-bold text-gray-800 border-b border-gray-100 pb-3 text-sm">Keranjang
                                Transaksi</h2>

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

                        <div class="space-y-3 pt-3 border-t border-gray-100 text-xs">
                            <div>
                                <label class="block font-medium text-gray-700 mb-1">Metode Pembayaran</label>
                                <select x-model="metode"
                                    @change="if (metode !== 'split') { bayarTunai = ''; bayarQris = ''; }"
                                    class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-amber-500 bg-white">
                                    <option value="tunai">Tunai (Cash)</option>
                                    <option value="qris">QRIS / Non-Tunai</option>
                                    <option value="split">Tunai &amp; QRIS (Split Payment)</option>
                                </select>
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
                                class="flex justify-between items-center text-sm font-bold pt-2 border-t border-gray-100">
                                <span class="text-gray-700">Total:</span>
                                <span class="text-amber-600 text-base tabular-nums">
                                    Rp <span x-text="formatRp(totalHarga)"></span>
                                </span>
                            </div>

                            <button type="button" @click="checkout()"
                                :disabled="processing || cartItems.length === 0"
                                class="w-full py-2.5 bg-amber-600 hover:bg-amber-700 disabled:opacity-50 text-white font-bold rounded-xl transition shadow-sm text-xs">
                                <span x-show="!processing">Proses Transaksi</span>
                                <span x-show="processing" x-cloak>Memproses...</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Floating Mobile Checkout Bar (Fixed GPU layer agar tidak patah-patah saat scroll) -->
                <template x-if="cartItems.length > 0">
                    <div
                        class="lg:hidden fixed bottom-3 left-4 right-4 z-30 bg-stone-900 dark:bg-slate-800 text-white p-3.5 rounded-2xl shadow-xl border border-amber-500/30 flex items-center justify-between gap-3 transform-gpu">
                        <div>
                            <span class="text-[10px] text-amber-300 font-bold uppercase block">
                                <span x-text="totalCup"></span> Cup di Keranjang
                            </span>
                            <span class="text-base font-black tabular-nums">
                                Rp <span x-text="formatRp(totalHarga)"></span>
                            </span>
                        </div>
                        <a href="#panel-keranjang"
                            class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-stone-950 font-extrabold text-xs rounded-xl transition shrink-0">
                            Bayar Sekarang
                        </a>
                    </div>
                </template>
            </div>

            <!-- Section 2: Tabel Log Riwayat Penjualan Lapak Ini -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                    <div>
                        <h2 class="font-bold text-sm text-gray-800">Riwayat Penjualan Hari Ini</h2>
                        <p class="text-xs text-gray-500">Daftar transaksi harian yang berhasil diproses di lapak ini.
                        </p>
                    </div>
                    <span
                        class="px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 rounded-lg text-xs font-bold">
                        Total {{ $riwayatTransaksi->count() }} Transaksi
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr
                                class="bg-gray-50 border-b border-gray-100 text-gray-500 font-semibold uppercase whitespace-nowrap">
                                <th class="py-3 px-4">Tanggal & Waktu</th>
                                <th class="py-3 px-4">No. Transaksi</th>
                                <th class="py-3 px-4">Detail Pesanan</th>
                                <th class="py-3 px-4">Metode Bayar</th>
                                <th class="py-3 px-4">Total Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-gray-700">
                            @forelse ($riwayatTransaksi as $tx)
                                <tr class="hover:bg-gray-50/50">
                                    <td class="py-3 px-4 text-gray-500 whitespace-nowrap">
                                        {{ $tx->created_at->format('d/m/Y, H:i') }} WIB
                                    </td>
                                    <td class="py-3 px-4 font-bold text-gray-900 whitespace-nowrap">
                                        #{{ $tx->nomor_transaksi ?? ($tx->kode_transaksi ?? $tx->id) }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex flex-wrap gap-1">
                                            @foreach ($tx->details as $d)
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 bg-gray-100 text-gray-700 rounded border border-gray-200 text-[11px]">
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
                                                ? 'bg-blue-50 text-blue-600 border border-blue-200'
                                                : (strtolower($tx->metode_pembayaran) === 'split'
                                                    ? 'bg-purple-50 text-purple-600 border border-purple-200'
                                                    : 'bg-emerald-50 text-emerald-600 border border-emerald-200') }}">
                                            {{ $tx->metode_pembayaran === 'split' ? 'Tunai & QRIS' : $tx->metode_pembayaran ?? 'Tunai' }}
                                        </span>

                                        @if (strtolower($tx->metode_pembayaran) === 'split')
                                            <div class="text-[10px] text-gray-500 mt-1 space-y-0.5">
                                                <div>Tunai: <b class="text-gray-700">Rp
                                                        {{ number_format($tx->bayar_tunai ?? 0, 0, ',', '.') }}</b>
                                                </div>
                                                <div>QRIS: <b class="text-gray-700">Rp
                                                        {{ number_format($tx->bayar_qris ?? 0, 0, ',', '.') }}</b>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 font-extrabold text-amber-600 whitespace-nowrap">
                                        Rp {{ number_format($tx->total_harga ?? $tx->total, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-gray-400">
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
