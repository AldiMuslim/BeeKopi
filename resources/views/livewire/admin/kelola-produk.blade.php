<div>
    <div class="min-h-screen pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-2 sm:pt-4 space-y-6">

            <!-- Unified Hero Header -->
            <div class="rounded-2xl p-5 sm:p-6 bg-white/80 dark:bg-transparent border border-stone-200/80 dark:border-[#E5B567]/20 shadow-sm dark:shadow-none transition-colors">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-amber-100 text-amber-800 dark:bg-[#E5B567]/15 dark:text-[#E5B567] border border-amber-200 dark:border-[#E5B567]/30 mb-2.5">
                            <span class="w-2 h-2 rounded-full bg-amber-500 dark:bg-[#E5B567] animate-pulse"></span>
                            Katalog &amp; Resep
                        </div>
                        <h1 class="font-heading text-2xl sm:text-3xl font-bold text-stone-900 dark:text-[#F8F4EE] tracking-tight">
                            Manajemen Produk &amp; Master Resep
                        </h1>
                        <p class="mt-1 text-sm text-stone-600 dark:text-[#C8B9A6]">
                            Kelola katalog menu jualan, stok pusat, serta takaran resep baku per cup.
                        </p>
                    </div>
                    <button type="button" wire:click="openModalProduk"
                        class="espresso-btn-crimson inline-flex items-center justify-center gap-2 px-5 py-3 text-white font-bold text-xs sm:text-sm rounded-xl shadow-sm transition self-start sm:self-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambah Produk Baru</span>
                    </button>
                </div>
            </div>

            <!-- Toast Notification Bridge -->
            <x-flash-toast />

            <!-- Section 1: Top Summary Metric Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="espresso-card p-4 sm:p-5 rounded-2xl space-y-1">
                    <p class="text-[11px] text-stone-500 dark:text-[#C8B9A6] font-bold uppercase tracking-wider">Total Katalog Menu</p>
                    <p class="font-heading text-xl font-black text-stone-900 dark:text-[#F8F4EE] tabular-nums">
                        {{ $totalMenu }} <span class="text-xs font-medium text-stone-500 dark:text-[#C8B9A6]">varian</span>
                    </p>
                </div>

                <div class="espresso-card p-4 sm:p-5 rounded-2xl space-y-1">
                    <p class="text-[11px] text-stone-500 dark:text-[#C8B9A6] font-bold uppercase tracking-wider">Belum Memiliki Resep</p>
                    <p class="font-heading text-xl font-black tabular-nums {{ $menuTanpaResep > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                        {{ $menuTanpaResep }} <span class="text-xs font-medium text-stone-500 dark:text-[#C8B9A6]">menu</span>
                    </p>
                </div>

                <div class="espresso-card p-4 sm:p-5 rounded-2xl space-y-1">
                    <p class="text-[11px] text-stone-500 dark:text-[#C8B9A6] font-bold uppercase tracking-wider">Total Stok Gudang Pusat</p>
                    <p class="font-heading text-xl font-black text-amber-600 dark:text-[#E5B567] tabular-nums">
                        {{ number_format($totalStokPusat, 0, ',', '.') }} <span class="text-xs font-medium text-stone-500 dark:text-[#C8B9A6]">cup</span>
                    </p>
                </div>

                <div class="espresso-card p-4 sm:p-5 rounded-2xl space-y-1">
                    <p class="text-[11px] text-stone-500 dark:text-[#C8B9A6] font-bold uppercase tracking-wider">Valuasi Stok Siap Jual</p>
                    <p class="font-heading text-xl font-black text-emerald-600 dark:text-emerald-400 tabular-nums">
                        Rp {{ number_format($estimasiValuasi, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <!-- Section 2: Filter & Search Bar -->
            <div class="espresso-card p-4 rounded-2xl flex flex-col sm:flex-row gap-3 justify-between items-center">
                <div class="w-full sm:w-80 relative">
                    <input type="text" wire:model.live.debounce.300ms="search"
                        placeholder="Cari nama varian produk..."
                        class="w-full pl-9 pr-3.5 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 text-stone-900 dark:text-[#F8F4EE] placeholder-stone-400 dark:placeholder-[#C8B9A6]/50">
                    <svg class="w-4 h-4 text-stone-400 dark:text-[#C8B9A6] absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto text-xs">
                    <select wire:model.live="filterKategori"
                        class="flex-1 sm:flex-none pl-3.5 pr-9 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 font-semibold text-stone-800 dark:text-[#F8F4EE]">
                        <option value="">-- Semua Kategori --</option>
                        <option value="Kopi">Kopi / Coffee</option>
                        <option value="Non-Kopi">Non-Kopi / Non-Coffee</option>
                        <option value="Snack">Snack</option>
                    </select>

                    <select wire:model.live="filterStatus"
                        class="flex-1 sm:flex-none pl-3.5 pr-9 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 font-semibold text-stone-800 dark:text-[#F8F4EE]">
                        <option value="">-- Semua Status --</option>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>

            <!-- Section 3: Grid Katalog Produk & Resep -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse ($produks as $p)
                    @php
                        $hargaJual = $this->getHargaProduk($p);
                        $statusAktif = ($p->status ?? 'aktif') === 'aktif';
                    @endphp
                    <div class="espresso-card p-5 rounded-2xl flex flex-col justify-between space-y-4 {{ $statusAktif ? '' : 'opacity-75 ring-1 ring-rose-500/40' }}">
                        <div class="space-y-3">
                            <!-- Card Top: Gambar (jika ada), Kategori, Status, Nama & Harga -->
                            <div class="flex justify-between items-start gap-2.5">
                                <div class="flex items-start gap-2.5 min-w-0">
                                    @if (!empty($p->gambar))
                                        <div class="w-12 h-12 rounded-xl shrink-0 bg-stone-100 dark:bg-black/30 border border-stone-200 dark:border-[#E5B567]/20 flex items-center justify-center p-1 overflow-hidden">
                                            <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama_produk }}" class="h-full w-auto object-contain">
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="px-2 py-0.5 bg-amber-100 text-amber-800 dark:bg-[#E5B567]/15 dark:text-[#E5B567] border border-amber-200 dark:border-[#E5B567]/30 font-bold rounded text-[10px] uppercase tracking-wider">
                                                {{ $p->kategori ?? 'Umum' }}
                                            </span>
                                            @if ($statusAktif)
                                                <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300 font-bold rounded text-[10px]">Aktif</span>
                                            @else
                                                <span class="px-2 py-0.5 bg-rose-100 text-rose-800 dark:bg-rose-950/70 dark:text-rose-300 font-bold rounded text-[10px]">Nonaktif</span>
                                            @endif
                                        </div>
                                        <h3 class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] text-base mt-1.5 truncate">
                                            {{ $p->nama_produk }}
                                        </h3>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="font-heading text-base font-black text-emerald-600 dark:text-emerald-400 tabular-nums block">
                                        Rp {{ number_format($hargaJual, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[10px] text-stone-400 dark:text-[#C8B9A6] font-semibold">Harga Jual</span>
                                </div>
                            </div>

                            <!-- Info Stok Pusat -->
                            <div class="espresso-subcard flex items-center justify-between p-3 rounded-xl text-xs">
                                <span class="text-[11px] text-stone-500 dark:text-[#C8B9A6] font-semibold">Stok Siap Jual (Pusat)</span>
                                <span class="font-heading font-black tabular-nums {{ ($p->stok_pusat ?? 0) < 10 ? 'text-rose-600 dark:text-rose-400' : 'text-amber-700 dark:text-[#E5B567]' }}">
                                    {{ number_format($p->stok_pusat ?? 0, 0, ',', '.') }} cup
                                </span>
                            </div>

                            <!-- Komposisi Resep List -->
                            <div class="pt-2 border-t border-stone-200 dark:border-[#E5B567]/15">
                                <div class="flex justify-between items-center mb-1.5">
                                    <span class="text-[10px] font-bold text-stone-500 dark:text-[#C8B9A6] uppercase tracking-wider">
                                        Komposisi Resep (per 1 Cup):
                                    </span>
                                    <span class="text-[10px] font-semibold text-stone-400 dark:text-[#E5B567] tabular-nums">
                                        {{ $p->reseps->count() }} bahan
                                    </span>
                                </div>
                                <ul class="space-y-1 text-xs text-stone-600 dark:text-[#C8B9A6] max-h-28 overflow-y-auto pr-1">
                                    @forelse($p->reseps as $rsp)
                                        <li class="flex justify-between items-center py-1 border-b border-stone-100 dark:border-[#E5B567]/10">
                                            <span class="font-medium text-stone-700 dark:text-[#F8F4EE] truncate">
                                                {{ $rsp->bahanBaku->nama_bahan ?? '-' }}
                                            </span>
                                            <span class="font-bold text-amber-800 dark:text-[#E5B567] bg-amber-50 dark:bg-[#E5B567]/15 px-2 py-0.5 rounded text-[11px] tabular-nums shrink-0">
                                                {{ number_format($this->getTakaranResep($rsp), $this->getTakaranResep($rsp) == floor($this->getTakaranResep($rsp)) ? 0 : 2, ',', '.') }}
                                                {{ $this->getSatuanResep($rsp) }}
                                            </span>
                                        </li>
                                    @empty
                                        <li class="py-2 text-rose-600 dark:text-rose-400 italic text-[11px] font-semibold flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0"></span>
                                            Belum ada resep diatur (Tidak bisa diracik).
                                        </li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>

                        <!-- Card Footer Actions (Thumb-friendly) -->
                        <div class="pt-3 border-t border-stone-200 dark:border-[#E5B567]/15 space-y-2 text-xs">
                            <button type="button" wire:click="openModalResep({{ $p->id }})"
                                class="espresso-btn-crimson w-full py-2.5 px-3 text-white font-bold rounded-xl transition shadow-sm text-xs">
                                Atur Resep
                            </button>

                            <div class="grid grid-cols-4 gap-1.5">
                                <button type="button" wire:click="duplikatProduk({{ $p->id }})" title="Duplikat Menu & Resep"
                                    class="py-2 px-2 bg-blue-50 hover:bg-blue-100 dark:bg-blue-950/60 dark:hover:bg-blue-950/80 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-500/30 font-bold rounded-lg transition text-[11px]">
                                    Copy
                                </button>
                                <button type="button" wire:click="editProduk({{ $p->id }})"
                                    class="py-2 px-2 bg-stone-100 hover:bg-stone-200 dark:bg-[#1C1410] dark:hover:bg-[#2D2019] text-stone-700 dark:text-[#F8F4EE] border border-transparent dark:border-[#E5B567]/20 font-bold rounded-lg transition text-[11px]">
                                    Edit
                                </button>
                                <button type="button" wire:click="toggleStatus({{ $p->id }})"
                                    class="py-2 px-2 {{ $statusAktif ? 'bg-amber-50 hover:bg-amber-100 dark:bg-[#E5B567]/15 text-amber-700 dark:text-[#E5B567] border-amber-200 dark:border-[#E5B567]/30' : 'bg-emerald-50 hover:bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-500/30' }} border font-bold rounded-lg transition text-[11px] truncate">
                                    {{ $statusAktif ? 'Nonaktif' : 'Aktifkan' }}
                                </button>
                                <button type="button" wire:click="hapusProduk({{ $p->id }})"
                                    wire:confirm="Yakin ingin menghapus permanen produk '{{ $p->nama_produk }}'?"
                                    class="py-2 px-2 bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/60 dark:hover:bg-rose-950/80 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-500/30 font-bold rounded-lg transition text-[11px]">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full espresso-card py-12 text-center text-stone-400 dark:text-[#C8B9A6] italic text-xs rounded-2xl">
                        Belum ada katalog produk yang sesuai dengan pencarian.
                    </div>
                @endforelse
            </div>

            <!-- MODAL 1: TAMBAH / EDIT PRODUK -->
            @if ($showModalProduk)
                <div class="fixed inset-0 bg-black/75 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                    <div class="espresso-card rounded-2xl shadow-2xl w-full max-w-md p-6 space-y-4 text-xs">
                        <div class="flex justify-between items-center border-b border-stone-200 dark:border-[#E5B567]/20 pb-3">
                            <h3 class="font-heading text-base font-bold text-stone-900 dark:text-[#F8F4EE]">
                                {{ $produk_id ? 'Edit Menu Produk' : 'Tambah Menu Produk Baru' }}
                            </h3>
                            <button type="button" wire:click="$set('showModalProduk', false)"
                                class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 dark:text-[#C8B9A6] dark:hover:text-[#F8F4EE]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <form wire:submit.prevent="simpanProduk" class="space-y-3.5">
                            <div>
                                <label class="block font-bold text-stone-700 dark:text-[#C8B9A6] mb-1">Nama Varian Produk:</label>
                                <input type="text" wire:model="nama_produk"
                                    placeholder="Contoh: Es Kopi Susu Gula Aren"
                                    class="w-full px-3.5 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 font-semibold text-stone-900 dark:text-[#F8F4EE]">
                                @error('nama_produk')
                                    <span class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block font-bold text-stone-700 dark:text-[#C8B9A6] mb-1">Kategori Menu:</label>
                                    <select wire:model="kategori"
                                        class="w-full px-3.5 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 font-semibold text-stone-800 dark:text-[#F8F4EE]">
                                        <option value="Kopi">Kopi</option>
                                        <option value="Non-Kopi">Non-Kopi</option>
                                        <option value="Snack">Snack</option>
                                    </select>
                                    @error('kategori')
                                        <span class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block font-bold text-stone-700 dark:text-[#C8B9A6] mb-1">Status Katalog:</label>
                                    <select wire:model="status"
                                        class="w-full px-3.5 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 font-semibold text-stone-800 dark:text-[#F8F4EE]">
                                        <option value="aktif">Aktif</option>
                                        <option value="nonaktif">Nonaktif</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block font-bold text-stone-700 dark:text-[#C8B9A6] mb-1">Harga Jual (Rp):</label>
                                    <input type="number" wire:model="harga" min="0"
                                        class="w-full px-3.5 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 font-bold text-emerald-700 dark:text-emerald-400 tabular-nums">
                                    @error('harga')
                                        <span class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block font-bold text-stone-700 dark:text-[#C8B9A6] mb-1">Stok Gudang Pusat (Cup):</label>
                                    <input type="number" wire:model="stok_pusat" min="0"
                                        class="w-full px-3.5 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 font-bold text-amber-700 dark:text-[#E5B567] tabular-nums">
                                    @error('stok_pusat')
                                        <span class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Upload Gambar Produk + Hapus Background Otomatis -->
                            <div class="espresso-subcard p-3.5 rounded-xl space-y-2.5">
                                <div class="flex items-center justify-between gap-2">
                                    <label class="font-bold text-stone-700 dark:text-[#C8B9A6]">Gambar Produk (Opsional):</label>
                                    @if ($gambar_lama && !$gambar_upload)
                                        <button type="button" wire:click="hapusGambarSaatIni"
                                            wire:confirm="Hapus gambar produk ini?"
                                            class="text-[11px] font-bold text-rose-600 dark:text-rose-400 hover:underline">
                                            Hapus Gambar
                                        </button>
                                    @endif
                                </div>

                                <div class="flex items-center gap-3">
                                    @if ($gambar_upload)
                                        <div class="w-14 h-14 rounded-xl bg-white dark:bg-black/30 border border-stone-200 dark:border-[#E5B567]/25 p-1 flex items-center justify-center shrink-0">
                                            <img src="{{ $gambar_upload->temporaryUrl() }}" alt="Preview" class="h-full w-auto object-contain">
                                        </div>
                                    @elseif ($gambar_lama)
                                        <div class="w-14 h-14 rounded-xl bg-white dark:bg-black/30 border border-stone-200 dark:border-[#E5B567]/25 p-1 flex items-center justify-center shrink-0">
                                            <img src="{{ asset('storage/' . $gambar_lama) }}" alt="Gambar saat ini" class="h-full w-auto object-contain">
                                        </div>
                                    @endif

                                    <div class="flex-1 min-w-0">
                                        <input type="file" wire:model="gambar_upload" accept="image/*"
                                            class="block w-full text-[11px] text-stone-600 dark:text-[#C8B9A6] file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-red-700 file:text-white hover:file:bg-red-800 cursor-pointer">
                                        <div wire:loading wire:target="gambar_upload" class="text-[10px] text-amber-700 dark:text-[#E5B567] mt-1 font-semibold">
                                            Mengunggah preview...
                                        </div>
                                    </div>
                                </div>

                                <label class="flex items-start gap-2 pt-1 cursor-pointer">
                                    <input type="checkbox" wire:model="hapus_background"
                                        class="mt-0.5 rounded border-stone-300 dark:border-[#E5B567]/40 text-red-700 focus:ring-red-600">
                                    <span class="text-[10px] text-stone-600 dark:text-[#C8B9A6] leading-snug">
                                        <strong class="text-stone-800 dark:text-[#F8F4EE]">Hapus background otomatis saat disimpan</strong> (optimal untuk foto dengan latar polos/terang; otomatis diubah jadi WebP transparan).
                                    </span>
                                </label>
                                @error('gambar_upload')
                                    <span class="text-rose-500 text-[11px] block font-semibold">{{ $message }}</span>
                                @enderror
                            </div>

                            @if ($produk_id)
                                <p class="text-[11px] text-amber-800 dark:text-[#E5B567] bg-amber-50 dark:bg-[#E5B567]/10 p-3 rounded-xl border border-amber-200 dark:border-[#E5B567]/25 flex items-start gap-2">
                                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Perubahan langsung pada <b>Stok Gudang Pusat</b> akan tercatat otomatis di Audit Log sebagai koreksi stok admin.</span>
                                </p>
                            @endif

                            <div class="flex justify-end gap-2.5 pt-3 border-t border-stone-200 dark:border-[#E5B567]/20">
                                <button type="button" wire:click="$set('showModalProduk', false)"
                                    class="px-4 py-2.5 bg-stone-200 hover:bg-stone-300 dark:bg-[#2D2019] dark:hover:bg-[#3B2A21] text-stone-800 dark:text-[#F8F4EE] rounded-xl font-bold transition">
                                    Batal
                                </button>
                                <button type="submit" wire:loading.attr="disabled"
                                    class="espresso-btn-crimson px-4 py-2.5 text-white rounded-xl font-bold transition disabled:opacity-50">
                                    <span wire:loading.remove wire:target="simpanProduk">Simpan Produk</span>
                                    <span wire:loading wire:target="simpanProduk">Menyimpan...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            <!-- MODAL 2: PENGATURAN KOMPOSISI RESEP -->
            @if ($showModalResep && $selectedProduk)
                @php
                    $modalHargaJual = $this->getHargaProduk($selectedProduk);
                @endphp
                <div class="fixed inset-0 bg-black/75 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                    <div class="espresso-card rounded-2xl shadow-2xl w-full max-w-xl p-6 space-y-4 max-h-[90vh] overflow-y-auto text-xs">
                        <div class="flex justify-between items-center border-b border-stone-200 dark:border-[#E5B567]/20 pb-3">
                            <div>
                                <h3 class="font-heading text-base font-bold text-stone-900 dark:text-[#F8F4EE]">
                                    Komposisi Resep: {{ $selectedProduk->nama_produk }}
                                </h3>
                                <p class="text-[11px] text-stone-500 dark:text-[#C8B9A6]">
                                    Atur takaran bahan baku mentah untuk pembuatan 1 Cup produk ini.
                                </p>
                            </div>
                            <button type="button" wire:click="$set('showModalResep', false)"
                                class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 dark:text-[#C8B9A6] dark:hover:text-[#F8F4EE]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Ringkasan Harga Jual -->
                        <div class="espresso-gold-card flex items-center justify-between p-3.5 rounded-xl">
                            <span class="text-[11px] text-stone-700 dark:text-[#C8B9A6] uppercase font-bold">Harga Jual Menu</span>
                            <span class="font-heading text-sm font-black text-stone-900 dark:text-[#E5B567] tabular-nums">
                                Rp {{ number_format($modalHargaJual, 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- Form Tambah / Update Bahan Resep -->
                        <form wire:submit.prevent="simpanResep" class="espresso-subcard p-4 rounded-xl space-y-3">
                            <label class="font-bold text-stone-700 dark:text-[#E5B567] uppercase tracking-wider text-[10px] block">
                                + Tambah / Update Bahan Baku ke Resep
                            </label>
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
                                <div class="sm:col-span-6">
                                    <select wire:model.live="bahan_baku_id"
                                        class="w-full px-3 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#140E0B] font-semibold text-stone-900 dark:text-[#F8F4EE]">
                                        <option value="">-- Pilih Bahan Baku --</option>
                                        @foreach ($allBahanBaku as $bb)
                                            <option value="{{ $bb->id }}">
                                                {{ $bb->nama_bahan }} (Stok: {{ number_format($bb->stok_sekarang, 2, ',', '.') }} {{ $bb->satuan }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('bahan_baku_id')
                                        <span class="text-rose-500 text-[10px] block mt-0.5 font-semibold">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="sm:col-span-3">
                                    <input type="number" step="0.01" wire:model="jumlah_takaran" placeholder="Takaran"
                                        class="w-full px-3 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#140E0B] font-bold text-stone-900 dark:text-[#F8F4EE] tabular-nums">
                                    @error('jumlah_takaran')
                                        <span class="text-rose-500 text-[10px] block mt-0.5 font-semibold">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="sm:col-span-3">
                                    <select wire:model="satuan_resep"
                                        class="w-full px-3 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#140E0B] font-semibold text-stone-900 dark:text-[#F8F4EE]">
                                        <option value="gram">gram</option>
                                        <option value="ml">ml</option>
                                        <option value="pcs">pcs</option>
                                        <option value="set">set</option>
                                    </select>
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" wire:loading.attr="disabled"
                                    class="espresso-btn-crimson px-4 py-2.5 text-white font-bold rounded-xl transition shadow-sm">
                                    + Simpan Takaran Bahan
                                </button>
                            </div>
                        </form>

                        <!-- Tabel Daftar Bahan dalam Resep -->
                        <div class="space-y-2">
                            <h4 class="font-bold text-stone-600 dark:text-[#C8B9A6] uppercase tracking-wider text-[10px]">
                                Daftar Komposisi Saat Ini
                            </h4>
                            <div class="border border-stone-200 dark:border-[#E5B567]/20 rounded-xl overflow-hidden">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-stone-100 dark:bg-[#1C1410] border-b border-stone-200 dark:border-[#E5B567]/20 text-[10px] font-bold uppercase text-stone-600 dark:text-[#E5B567]">
                                            <th class="py-2.5 px-3">Nama Bahan</th>
                                            <th class="py-2.5 px-3">Takaran / Cup</th>
                                            <th class="py-2.5 px-3 text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/10">
                                        @forelse ($selectedProduk->reseps as $rsp)
                                            @php
                                                $bahan = $rsp->bahanBaku;
                                                $takaran = $this->getTakaranResep($rsp);
                                                $satuan = $this->getSatuanResep($rsp);
                                            @endphp
                                            <tr class="hover:bg-stone-50 dark:hover:bg-[#2D2019]/40">
                                                <td class="py-2.5 px-3 font-bold text-stone-800 dark:text-[#F8F4EE]">
                                                    {{ $bahan->nama_bahan ?? '-' }}
                                                </td>
                                                <td class="py-2.5 px-3 font-extrabold text-amber-700 dark:text-[#E5B567] tabular-nums">
                                                    {{ number_format($takaran, $takaran == floor($takaran) ? 0 : 2, ',', '.') }}
                                                    {{ $satuan }}
                                                </td>
                                                <td class="py-2.5 px-3 text-center">
                                                    <button type="button" wire:click="hapusResep({{ $rsp->id }})"
                                                        class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/60 dark:hover:bg-rose-950/80 text-rose-600 dark:text-rose-300 font-bold rounded-lg text-[10px] transition">
                                                        Hapus
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="py-6 text-center text-stone-400 dark:text-[#C8B9A6] italic">
                                                    Belum ada bahan baku di dalam resep ini.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="flex justify-end pt-3 border-t border-stone-200 dark:border-[#E5B567]/20">
                            <button type="button" wire:click="$set('showModalResep', false)"
                                class="px-5 py-2.5 bg-stone-800 hover:bg-stone-900 dark:bg-[#2D2019] dark:hover:bg-[#3B2A21] text-white dark:text-[#F8F4EE] font-bold rounded-xl transition">
                                Selesai
                            </button>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
