<div>
    <div class="p-4 sm:p-6 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto space-y-6">

            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h1 class="text-xl font-bold text-gray-800">Laporan Penutupan Shift Sales</h1>
                    <p class="text-xs text-gray-500">Rekonsiliasi stok fisik, rincian omzet, dan setoran harian.</p>
                </div>
                @if ($isLocked)
                    <div
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-100 text-rose-800 rounded-xl text-xs font-bold shrink-0 border border-rose-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Laporan Terkunci (Sudah Terkirim)
                    </div>
                @endif
            </div>

            <!-- Toast Notification Bridge -->
            <x-flash-toast />

            <!-- Lock / Rejection Banner Warning -->
            @if ($isRejected && !$isLocked)
                <div
                    class="p-4 bg-rose-50 border border-rose-200 rounded-xl flex items-start gap-3 text-rose-900 text-xs">
                    <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor"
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
                    class="p-4 bg-amber-50 border border-amber-200 rounded-xl flex items-center gap-3 text-amber-900 text-xs">
                    <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor"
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
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 space-y-4">
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-100 pb-3">
                        <div>
                            <h2 class="font-bold text-xs uppercase tracking-wider text-amber-600">1. Omzet Terdaftar
                                Sistem</h2>
                            <p class="text-[11px] text-gray-400">Rekap transaksi otomatis dari sistem kasir hari ini.
                            </p>
                        </div>
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span
                                class="px-2.5 py-1 bg-amber-100 text-amber-800 font-black rounded-lg text-xs border border-amber-300">
                                Total {{ number_format($total_cup_sistem, 0, ',', '.') }} Cup
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="p-3 bg-emerald-50/50 rounded-xl border border-emerald-100 space-y-1">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 font-semibold">Omzet Tunai</span>
                                <span
                                    class="px-1.5 py-0.5 bg-emerald-200/60 text-emerald-800 font-bold rounded text-[10px]">
                                    {{ $total_cup_tunai }} Cup
                                </span>
                            </div>
                            <span class="font-extrabold text-emerald-700 text-base block">
                                Rp {{ number_format($omzet_tunai, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="p-3 bg-blue-50/50 rounded-xl border border-blue-100 space-y-1">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 font-semibold">Omzet QRIS</span>
                                <span class="px-1.5 py-0.5 bg-blue-200/60 text-blue-800 font-bold rounded text-[10px]">
                                    {{ $total_cup_qris }} Cup
                                </span>
                            </div>
                            <span class="font-extrabold text-blue-700 text-base block">
                                Rp {{ number_format($omzet_qris, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-2 pt-1">
                        <div class="flex justify-between items-center">
                            <p class="text-xs font-bold text-gray-700">Rincian Varian Menu Terjual:</p>
                            <span class="text-[10px] text-gray-400">{{ count($rincian_produk) }} Jenis Varian</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @forelse ($rincian_produk as $item)
                                <div
                                    class="flex justify-between items-center text-xs py-2 px-3 bg-gray-50/80 rounded-lg border border-gray-100">
                                    <div class="flex items-center gap-2 overflow-hidden">
                                        <span
                                            class="px-2 py-0.5 bg-amber-500 text-white font-black text-[11px] rounded-md shrink-0">
                                            {{ $item->total_cup }} cup
                                        </span>
                                        <span
                                            class="font-bold text-gray-800 truncate">{{ $item->produk->nama_produk ?? 'Produk' }}</span>
                                    </div>
                                    <span class="font-extrabold text-gray-700 shrink-0 ml-2">
                                        Rp {{ number_format($item->total_nominal, 0, ',', '.') }}
                                    </span>
                                </div>
                            @empty
                                <div
                                    class="col-span-full py-4 text-center text-gray-400 text-xs italic bg-gray-50 rounded-lg border border-dashed border-gray-200">
                                    Belum ada transaksi terdaftar untuk shift hari ini.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Section 2: Opname Fisik Cup Per Varian Menu -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 space-y-4">
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-100 pb-2">
                        <h2 class="font-bold text-xs uppercase tracking-wider text-amber-600">2. Opname Fisik Cup Per
                            Menu</h2>
                        <div class="flex gap-2 flex-wrap items-center">
                            <span
                                class="px-2.5 py-1 bg-emerald-50 text-emerald-700 font-extrabold rounded-lg text-xs border border-emerald-200">
                                Sisa Fisik: {{ $this->sisaStokFisikTotal }} Cup
                            </span>
                            <span
                                class="px-2.5 py-1 bg-rose-50 text-rose-700 font-extrabold rounded-lg text-xs border border-rose-200">
                                Rusak/Tumpah: {{ $this->stokRusakTotal }} Cup
                            </span>
                            @if ($this->minumGratisTotalCup > 0)
                                <span
                                    class="px-2.5 py-1 bg-blue-50 text-blue-700 font-extrabold rounded-lg text-xs border border-blue-200">
                                    Minum Gratis: {{ $this->minumGratisTotalCup }} Cup
                                </span>
                            @endif

                            <!-- Discrepancy Badge -->
                            @if ($this->selisihCup === 0)
                                <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 font-black rounded-lg text-xs">
                                    Stok Pas (0 Selisih)
                                </span>
                            @elseif ($this->selisihCup > 0)
                                <span
                                    class="px-2.5 py-1 bg-rose-100 text-rose-800 font-black rounded-lg text-xs">
                                    Ada Selisih {{ $this->selisihCup }} Cup
                                </span>
                            @else
                                <span class="px-2.5 py-1 bg-amber-100 text-amber-800 font-black rounded-lg text-xs">
                                    Fisik Lebih {{ abs($this->selisihCup) }} Cup
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="space-y-3">
                        <p class="text-xs text-gray-500">Nilai Sisa Stok Sekarang bersifat permanen (otomatis mengikuti
                            stok sistem lapak dan tidak dapat diubah). Isi kolom Rusak/Tumpah jika ada cup rusak atau
                            tumpah:</p>

                        @forelse ($stokLapaks as $stok)
                            @php
                                $pId = $stok->produk_id;
                                $terjualMenu = $terjual_per_produk[$pId] ?? 0;
                                $stokSebelumTerjual = $stok->jumlah_stok + $terjualMenu;
                            @endphp
                            <div
                                class="p-3 bg-gray-50/70 border border-gray-100 rounded-lg flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                                <div class="space-y-1">
                                    <span
                                        class="font-bold text-gray-800 block text-sm">{{ $stok->produk->nama_produk ?? 'Produk' }}</span>
                                    <div class="flex items-center gap-2 text-[11px] flex-wrap">
                                        <span class="px-2 py-0.5 bg-gray-200/70 text-gray-700 font-semibold rounded">
                                            Stok Sebelum Terjual: <b
                                                class="text-gray-900">{{ $stokSebelumTerjual }}</b> cup
                                        </span>
                                        <span class="px-2 py-0.5 bg-amber-100 text-amber-800 font-semibold rounded">
                                            Terjual (Sistem): <b class="text-amber-700">{{ $terjualMenu }}</b> cup
                                        </span>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-2 w-full sm:w-auto">
                                    <div>
                                        <label class="block text-[10px] font-semibold text-gray-500 mb-0.5">Sisa Stok
                                            Sekarang <span class="text-gray-400 font-normal">(Permanen)</span></label>
                                        <input type="number"
                                            value="{{ $this->getSisaTampilPerProduk($stok->produk_id, (int) $stok->jumlah_stok) }}"
                                            readonly disabled
                                            class="w-28 px-2.5 py-1.5 border border-gray-200 rounded-lg text-xs font-bold text-gray-600 bg-gray-100 cursor-not-allowed select-none tabular-nums">
                                    </div>
                                    <div>
                                        <label
                                            class="block text-[10px] font-semibold text-rose-500 mb-0.5">Rusak/Tumpah</label>
                                        <input type="number" min="0"
                                            wire:model.live.debounce.400ms="rusak_per_produk.{{ $stok->produk_id }}" placeholder="0"
                                            onfocus="this.select()" @disabled($isLocked)
                                            class="w-28 px-2.5 py-1.5 border border-rose-200 rounded-lg text-xs font-bold text-rose-700 focus:ring-2 focus:ring-rose-500 bg-white disabled:bg-gray-100 disabled:text-gray-400">
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="py-4 text-center text-gray-400 text-xs italic">
                                Belum ada menu terdaftar pada stok lapak ini.
                            </div>
                        @endforelse
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 mb-1 text-xs">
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
                            class="w-full px-3 py-2 border rounded-lg text-xs focus:ring-2 focus:ring-amber-500 bg-white disabled:bg-gray-100 disabled:text-gray-400">
                        @error('alasan_stok_rusak')
                            <span class="text-rose-500 text-[11px] block mt-1 font-semibold">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Section 3: Pengeluaran Operasional Lapak -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 space-y-4">
                    <h2 class="font-bold text-xs uppercase tracking-wider text-amber-600 border-b border-gray-100 pb-2">
                        3. Pengeluaran Operasional Lapak
                    </h2>

                    <div
                        class="p-3 bg-amber-50/60 border border-amber-200/60 rounded-lg flex justify-between items-center text-xs">
                        <div>
                            <span class="text-amber-800 font-bold block">Uang Makan Staff</span>
                            <span class="text-[10px] text-amber-600 italic">Ditentukan Management</span>
                        </div>
                        <span class="font-black text-amber-700 text-sm">
                            Rp {{ number_format($uang_makan, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="space-y-3 pt-2">
                        <label class="block font-bold text-gray-800 text-xs">Pengeluaran Lainnya (Beli Es Batu, Parkir,
                            dll):</label>

                        @if (!$isLocked)
                            <div class="flex flex-col sm:flex-row gap-2">
                                <input type="text" wire:model="nama_item_input"
                                    placeholder="Nama pengeluaran (misal: Beli Es Batu)"
                                    class="flex-1 px-3 py-2 border rounded-lg text-xs focus:ring-2 focus:ring-amber-500 bg-white">
                                <input type="number" wire:model="nominal_item_input" placeholder="Nominal (Rp)"
                                    onfocus="this.select()"
                                    class="w-full sm:w-36 px-3 py-2 border rounded-lg text-xs focus:ring-2 focus:ring-amber-500 bg-white">
                                <button type="button" wire:click="tambahPengeluaran"
                                    class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs rounded-lg transition shadow-sm whitespace-nowrap">
                                    + Tambah
                                </button>
                            </div>
                            @error('nama_item_input')
                                <span class="text-rose-500 text-[11px] block">{{ $message }}</span>
                            @enderror
                            @error('nominal_item_input')
                                <span class="text-rose-500 text-[11px] block">{{ $message }}</span>
                            @enderror
                        @endif

                        <div class="border border-gray-100 rounded-lg overflow-hidden mt-3">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr
                                        class="bg-gray-50 border-b border-gray-100 text-gray-500 font-semibold uppercase">
                                        <th class="py-2 px-3">Detail Pengeluaran</th>
                                        <th class="py-2 px-3">Nominal</th>
                                        @if (!$isLocked)
                                            <th class="py-2 px-3 text-center">Aksi</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-gray-700">
                                    @forelse ($item_pengeluaran as $index => $item)
                                        <tr class="hover:bg-gray-50/50">
                                            <td class="py-2 px-3 font-semibold text-gray-800">{{ $item['nama'] }}</td>
                                            <td class="py-2 px-3 font-bold text-amber-600">
                                                Rp {{ number_format($item['nominal'], 0, ',', '.') }}
                                            </td>
                                            @if (!$isLocked)
                                                <td class="py-2 px-3 text-center">
                                                    <button type="button"
                                                        wire:click="hapusPengeluaran({{ $index }})"
                                                        class="text-rose-600 hover:text-rose-800 font-bold text-[11px]">
                                                        Hapus
                                                    </button>
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ $isLocked ? '2' : '3' }}"
                                                class="py-4 text-center text-gray-400 italic">
                                                Belum ada pengeluaran lain yang ditambahkan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                @if (count($item_pengeluaran) > 0)
                                    <tfoot>
                                        <tr class="bg-amber-50/50 font-bold text-gray-800 border-t border-amber-100">
                                            <td class="py-2.5 px-3">Total Pengeluaran Lain:</td>
                                            <td colspan="{{ $isLocked ? '1' : '2' }}"
                                                class="py-2.5 px-3 text-amber-700 font-black">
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
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 space-y-4">
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-100 pb-2">
                        <div>
                            <h2 class="font-bold text-xs uppercase tracking-wider text-blue-700 dark:text-blue-400">
                                4. Minum Gratis (Staff &amp; Tamu)
                            </h2>
                            <p class="text-[11px] text-gray-500">
                                Isi jumlah orang terlebih dahulu, lalu lengkapi nama, alasan, dan minuman per orang.
                                <b class="text-blue-700 dark:text-blue-400">Hanya memotong stok lapak, tidak memotong setoran bersih.</b>
                            </p>
                        </div>
                        <span
                            class="px-2.5 py-1 bg-blue-50 text-blue-700 font-black rounded-lg text-xs border border-blue-200 shrink-0">
                            Total: {{ $this->minumGratisTotalCup }} Cup
                        </span>
                    </div>

                    <!-- Step 1: Input Jumlah Orang -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs bg-blue-50/50 p-3.5 rounded-xl border border-blue-100">
                        <div class="space-y-0.5">
                            <label class="block font-bold text-gray-800">Berapa Orang yang Minum Gratis / Datang?</label>
                            <span class="text-[11px] text-gray-500 block">Isi <b>0</b> jika tidak ada, atau masukkan jumlah orang untuk mengisi detailnya.</span>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <input type="number" min="0" max="50" wire:model.live.debounce.400ms="minum_gratis_orang"
                                @disabled($isLocked) onfocus="this.select()" placeholder="0"
                                class="w-24 px-3 py-2 border border-blue-200 rounded-lg text-sm font-black text-center text-blue-700 focus:ring-2 focus:ring-blue-500 bg-white disabled:bg-gray-100 disabled:text-gray-400">
                            <span class="text-xs font-semibold text-gray-600">Orang</span>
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
                                    class="p-3.5 bg-gray-50/70 border border-gray-200 rounded-xl space-y-3 text-xs">
                                    <div class="flex items-center justify-between border-b border-gray-200/70 pb-2">
                                        <span class="px-2.5 py-0.5 bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300 font-bold rounded-md text-[11px]">
                                            Orang #{{ $index + 1 }}
                                        </span>
                                        @if (!$isLocked)
                                            <button type="button" wire:click="hapusBarisMinumGratis({{ $index }})"
                                                class="px-2 py-0.5 text-rose-600 hover:bg-rose-50 rounded font-bold text-[11px] transition">
                                                Hapus
                                            </button>
                                        @endif
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-[11px] font-bold text-gray-700 mb-1">
                                                Nama <span class="text-rose-500">*</span>
                                            </label>
                                            <input type="text" wire:model="minum_gratis_items.{{ $index }}.nama"
                                                @disabled($isLocked) placeholder="Misal: Budi"
                                                class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 bg-white disabled:bg-gray-100 disabled:text-gray-400">
                                            @error("minum_gratis_items.{$index}.nama")
                                                <span class="text-rose-500 text-[10px] block mt-1 font-semibold">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div>
                                            <label class="block text-[11px] font-bold text-gray-700 mb-1">
                                                Alasan / Status <span class="text-rose-500">*</span>
                                            </label>
                                            <input type="text" wire:model="minum_gratis_items.{{ $index }}.alasan"
                                                @disabled($isLocked) placeholder="Misal: Brand Ambassador / Staff / Teman"
                                                class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 bg-white disabled:bg-gray-100 disabled:text-gray-400">
                                            @error("minum_gratis_items.{$index}.alasan")
                                                <span class="text-rose-500 text-[10px] block mt-1 font-semibold">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div>
                                            <label class="block text-[11px] font-bold text-gray-700 mb-1">
                                                Minum Apa <span class="text-rose-500">*</span>
                                            </label>
                                            <select wire:model.live="minum_gratis_items.{{ $index }}.produk_id"
                                                @disabled($isLocked)
                                                class="w-full pl-3.5 pr-9 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 bg-white disabled:bg-gray-100 disabled:text-gray-400">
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
                                            <label class="block text-[11px] font-bold text-gray-700 mb-1">
                                                Jumlah Cup <span class="text-rose-500">*</span>
                                            </label>
                                            <input type="number" min="1" max="50"
                                                wire:model.live.debounce.400ms="minum_gratis_items.{{ $index }}.jumlah_cup"
                                                @disabled($isLocked) onfocus="this.select()"
                                                class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs font-bold focus:ring-2 focus:ring-blue-500 bg-white disabled:bg-gray-100 disabled:text-gray-400">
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

                <!-- Section 5: Ringkasan Setoran Tunai Bersih -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 space-y-3">
                    <h2
                        class="font-bold text-xs uppercase tracking-wider text-amber-600 border-b border-gray-100 pb-2">
                        5. Ringkasan Setoran Tunai Bersih
                    </h2>

                    <div
                        class="p-4 bg-amber-50 border border-amber-200 rounded-xl flex justify-between items-center text-xs">
                        <div>
                            <span class="font-bold text-amber-900 block text-sm">Total Uang Setoran Tunai
                                Bersih:</span>
                            <span class="text-[11px] text-amber-700">Omzet Tunai dikurangi Uang Makan &amp;
                                Pengeluaran Lain (Minum Gratis tidak memotong setoran)</span>
                        </div>
                        <span class="text-xl font-extrabold text-amber-700">
                            Rp {{ number_format($this->setoranBersih, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <!-- Submit Button -->
                @if (!$isLocked)
                    <button type="submit" wire:loading.attr="disabled"
                        wire:confirm="Yakin ingin mengirim laporan penutupan shift ini? Setelah dikirim data akan dikunci dan stok rusak/minum gratis akan dipotong."
                        class="w-full py-3 bg-amber-600 hover:bg-amber-700 text-white font-bold rounded-xl shadow-md transition text-xs flex items-center justify-center gap-2 disabled:opacity-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 13l4 4L19 7" />
                        </svg>
                        <span wire:loading.remove wire:target="kirimLaporan">{{ $isRejected ? 'Kirim Ulang Revisi Laporan' : 'Kirim Laporan Penutupan Shift' }}</span>
                        <span wire:loading wire:target="kirimLaporan">Menyimpan &amp; Memotong Stok...</span>
                    </button>
                @else
                    <button type="button" disabled
                        class="w-full py-3 bg-gray-300 text-gray-500 font-bold rounded-xl cursor-not-allowed text-xs flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Laporan Penutupan Hari Ini Terkunci
                    </button>
                @endif
            </form>

        </div>
    </div>
</div>
