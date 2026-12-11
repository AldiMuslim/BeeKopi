<div>
    <div class="min-h-screen pb-8">
        <!-- Top Curved Header (Light: Warm Cream-Gold | Dark: Deep Espresso) -->
        <div class="relative overflow-hidden bg-gradient-to-br from-[#FFFDF9] via-[#FDF5E9] to-[#F5E6D0] dark:from-[#231611] dark:via-[#1A110D] dark:to-[#120C09] rounded-b-[28px] border-b border-amber-900/15 dark:border-[#E5B567]/25 px-3.5 sm:px-6 pt-3 pb-10 shadow-md">
            <svg class="pointer-events-none absolute right-0 top-0 h-full w-48 text-amber-900/10 dark:text-[#E5B567]/10" viewBox="0 0 180 180" fill="none">
                <path d="M90 15l26 15v30L90 75 64 60V30l26-15zm52 30l26 15v30l-26 15-26-15V60l26-15zm-52 60l26 15v30l-26 15-26-15v-30l26-15z" stroke="currentColor" stroke-width="1.2"/>
            </svg>

            <div class="max-w-7xl mx-auto relative z-10 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap mb-1.5">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-100 dark:bg-white/10 border border-amber-300 dark:border-[#E5B567]/30 text-[10px] font-semibold text-amber-800 dark:text-[#E5B567]">
                                {{ Auth::user()->lapak->nama_lapak ?? 'Lapak' }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-100 dark:bg-emerald-500/20 border border-emerald-300 dark:border-emerald-400/35 text-[10px] font-semibold text-emerald-700 dark:text-emerald-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400 animate-pulse"></span>
                                Shift Aktif • Terima Stok
                            </span>
                        </div>
                        <h1 class="font-heading text-xl sm:text-2xl font-bold text-stone-900 dark:text-[#F8F4EE] tracking-tight">
                            Penerimaan Stok Lapak
                        </h1>
                        <p class="text-xs text-stone-600 dark:text-[#C8B9A6] mt-0.5">
                            Konfirmasi fisik produk kiriman dari Gudang Pusat untuk memperbarui stok kasir.
                        </p>
                    </div>
                </div>

                <!-- 2 Tile Ringkas: Menunggu Konfirmasi (Gold) + Riwayat (Adaptive) -->
                <div class="grid grid-cols-2 gap-3 text-xs max-w-2xl">
                    <div class="rounded-2xl p-3.5 sm:p-4 bg-gradient-to-br from-[#F2C36B] to-[#D99B38] text-[#1C120B] shadow-md space-y-1">
                        <span class="text-[11px] font-bold text-[#3B2614] block">
                            Menunggu Konfirmasi
                        </span>
                        <span class="font-heading font-extrabold text-lg sm:text-2xl block tabular-nums">
                            {{ $pengirimanPending->count() }} Kiriman
                        </span>
                    </div>

                    <div class="rounded-2xl p-3.5 sm:p-4 bg-white/85 dark:bg-white/[0.08] border border-amber-900/15 dark:border-[#E5B567]/25 text-stone-900 dark:text-[#F8F4EE] space-y-1">
                        <span class="text-[11px] font-semibold text-stone-500 dark:text-[#C8B9A6] block">
                            Riwayat Tercatat
                        </span>
                        <span class="font-heading font-extrabold text-lg sm:text-2xl block tabular-nums">
                            {{ $riwayatPenerimaan->total() }} Pengiriman
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-3.5 sm:px-6 max-w-7xl mx-auto space-y-5 -mt-5 relative z-20">

            <!-- Floating Info Pill -->
            <div class="flex justify-center">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white dark:bg-[#221611] border border-stone-200 dark:border-[#E5B567]/25 shadow-[0_8px_24px_rgba(0,0,0,0.12)] text-[11px] font-semibold text-stone-700 dark:text-[#C8B9A6]">
                    <span class="w-2 h-2 rounded-full {{ $pengirimanPending->count() > 0 ? 'bg-amber-500 animate-pulse' : 'bg-emerald-500' }}"></span>
                    <span>{{ $pengirimanPending->count() > 0 ? 'Ada kiriman menunggu verifikasi fisik Anda' : 'Semua pengiriman stok sudah terkonfirmasi' }}</span>
                </div>
            </div>

            <!-- Toast Notification Bridge -->
            <x-flash-toast />

            <!-- Section 1: Pengiriman Dalam Transit (Butuh Konfirmasi Sales) -->
            <div class="espresso-card p-4 sm:p-5 rounded-2xl space-y-4 text-xs">
                <div class="flex justify-between items-start gap-3 border-b border-stone-200 dark:border-[#E5B567]/20 pb-3">
                    <div>
                        <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-[#B91C1C] dark:text-[#E5B567]">
                            Pengiriman Masuk (Menunggu Konfirmasi)
                        </h2>
                        <p class="text-[11px] text-stone-500 dark:text-stone-400 mt-0.5">
                            Cek kelengkapan fisik cup sebelum menekan tombol terima.
                        </p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full border border-[#E5B567]/35 bg-[#E5B567]/15 text-stone-800 dark:text-[#E5B567] font-bold text-xs tabular-nums shrink-0">
                        {{ $pengirimanPending->count() }} Kiriman
                    </span>
                </div>

                <div class="space-y-4">
                    @forelse ($pengirimanPending as $dst)
                        <div class="espresso-subcard p-4 rounded-xl space-y-3">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                                <div class="space-y-2">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] text-sm">
                                            #{{ $dst->kode_distribusi }}
                                        </span>
                                        <span class="text-stone-400 text-[11px]">
                                            • {{ \Carbon\Carbon::parse($dst->tanggal)->format('d M Y') }}
                                        </span>
                                        <span class="px-2 py-0.5 bg-amber-500/20 text-amber-700 dark:text-amber-300 border border-amber-500/30 font-bold text-[10px] rounded-full">
                                            Dalam Transit
                                        </span>
                                    </div>

                                    <!-- Rincian Item Dikirim -->
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($dst->details as $det)
                                            <span class="inline-flex items-center px-2.5 py-1 espresso-card text-stone-800 dark:text-[#F8F4EE] rounded-lg font-semibold text-xs">
                                                {{ $det->produk->nama_produk ?? 'Produk' }}:
                                                <b class="ml-1 text-[#B91C1C] dark:text-[#E5B567] tabular-nums">{{ $det->jumlah_cup }} cup</b>
                                            </span>
                                        @endforeach
                                    </div>

                                    @if ($dst->catatan)
                                        <p class="text-[11px] text-stone-600 dark:text-stone-300 italic">
                                            <b>Catatan Pengirim:</b> {{ $dst->catatan }}
                                        </p>
                                    @endif
                                    <p class="text-[10px] text-stone-400">
                                        Dikirim oleh: {{ $dst->pengirim->name ?? 'Gudang Pusat' }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-2 shrink-0">
                                    <button wire:click="tolakStok({{ $dst->id }})"
                                        wire:confirm="Yakin ingin menolak pengiriman stok ini? Pastikan alasan penolakan sudah diisi."
                                        class="px-3.5 py-2 bg-rose-500/15 hover:bg-rose-500/25 text-rose-700 dark:text-rose-300 font-bold text-xs rounded-xl transition border border-rose-500/30">
                                        Tolak Kiriman
                                    </button>
                                    <button wire:click="terimaStok({{ $dst->id }})"
                                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition shadow-sm">
                                        Terima &amp; Tambah Stok
                                    </button>
                                </div>
                            </div>

                            <!-- Input Form Catatan Penerimaan & Alasan Penolakan -->
                            <div class="pt-2.5 border-t border-stone-200 dark:border-[#E5B567]/15 grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                <div>
                                    <label class="block text-[10px] font-semibold text-stone-600 dark:text-stone-300 mb-1">
                                        Catatan Penerimaan / Transit (Opsional):
                                    </label>
                                    <input type="text" wire:model="catatan_penerimaan.{{ $dst->id }}"
                                        placeholder="Misal: Diterima lengkap / 1 cup pecah di jalan"
                                        class="w-full px-3 py-2 border border-stone-200 dark:!border-[#E5B567]/25 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500 bg-white dark:!bg-[#140E0B] text-stone-900 dark:text-[#F8F4EE]">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-rose-600 dark:text-rose-400 mb-1">
                                        Alasan Penolakan (Wajib jika menolak):
                                    </label>
                                    <input type="text" wire:model="catatan_penolakan.{{ $dst->id }}"
                                        placeholder="Misal: Jumlah cup tidak sesuai manifest kirim"
                                        class="w-full px-3 py-2 border border-rose-300 dark:!border-rose-500/40 rounded-lg text-xs focus:ring-2 focus:ring-rose-500 bg-white dark:!bg-[#140E0B] text-stone-900 dark:text-[#F8F4EE]">
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 px-4 text-center rounded-xl border border-dashed border-stone-300 dark:border-[#E5B567]/30 bg-amber-50/40 dark:bg-[#1C1410]/60 space-y-2.5">
                            <!-- 3D Kraft Box SVG Icon -->
                            <svg class="w-11 h-11 mx-auto text-amber-600 dark:text-[#E5B567]" viewBox="0 0 48 48" fill="none">
                                <path d="M24 6L42 15.5V32.5L24 42L6 32.5V15.5L24 6Z" fill="currentColor" fill-opacity="0.18" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                                <path d="M24 24L42 15.5M24 24L6 15.5M24 24V42" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                                <path d="M15 10.7L33 20.2" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            </svg>
                            <p class="text-xs text-stone-500 dark:text-stone-300 font-medium">
                                Tidak ada pengiriman stok baru yang sedang dalam perjalanan.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Section 2: Riwayat Penerimaan Stok Lapak -->
            <div class="espresso-card rounded-2xl overflow-hidden text-xs">
                <div class="p-4 border-b border-stone-200 dark:border-[#E5B567]/20">
                    <h2 class="font-heading font-bold text-xs uppercase tracking-wider text-stone-800 dark:text-[#F8F4EE]">
                        Histori Penerimaan Stok Lapak
                    </h2>
                </div>

                <!-- Mobile Stacked Card List (Expand Detail) -->
                <div class="md:hidden divide-y divide-stone-200 dark:divide-[#E5B567]/15">
                    @forelse ($riwayatPenerimaan as $rw)
                        <div x-data="{ open: false }" class="p-4 space-y-2.5">
                            <button type="button" @click="open = !open" class="w-full text-left flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <span class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] text-sm">
                                        #{{ $rw->kode_distribusi }}
                                    </span>
                                    <span class="text-[11px] text-stone-400 ml-1.5">
                                        {{ \Carbon\Carbon::parse($rw->tanggal)->format('d M Y') }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    @if ($rw->status === 'diterima')
                                        <span class="px-2.5 py-0.5 bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 font-bold rounded-full text-[10px]">
                                            Diterima
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 bg-rose-500/15 text-rose-700 dark:text-rose-300 border border-rose-500/30 font-bold rounded-full text-[10px]">
                                            Ditolak
                                        </span>
                                    @endif
                                    <svg class="w-4 h-4 text-stone-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                    </svg>
                                </div>
                            </button>

                            <div x-show="open" x-transition.duration.150ms style="display: none;"
                                class="pt-2.5 border-t border-dashed border-stone-200 dark:border-[#E5B567]/20 space-y-2">
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($rw->details as $det)
                                        <span class="inline-flex items-center px-2 py-0.5 espresso-subcard text-stone-800 dark:text-stone-200 rounded-md text-[11px]">
                                            {{ $det->produk->nama_produk ?? 'Produk' }}:
                                            <b class="ml-1 text-[#B91C1C] dark:text-[#E5B567] tabular-nums">{{ $det->jumlah_cup }} cup</b>
                                        </span>
                                    @endforeach
                                </div>

                                @if ($rw->status === 'diterima' && $rw->catatan_penerimaan)
                                    <p class="text-emerald-700 dark:text-emerald-300 text-[11px]">
                                        <b>Catatan:</b> {{ $rw->catatan_penerimaan }}
                                    </p>
                                @elseif ($rw->status === 'ditolak' && $rw->catatan_penolakan)
                                    <p class="text-rose-700 dark:text-rose-300 text-[11px]">
                                        <b>Alasan Ditolak:</b> {{ $rw->catatan_penolakan }}
                                    </p>
                                @endif

                                <div class="flex items-center justify-between text-[10px] text-stone-400">
                                    <span>Pengirim: {{ $rw->pengirim->name ?? '-' }}</span>
                                    <span>Penerima: {{ $rw->penerima->name ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 px-4 text-center space-y-2">
                            <svg class="w-9 h-9 mx-auto text-stone-400 dark:text-stone-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8M8 11h8M8 15h5" />
                            </svg>
                            <p class="font-bold text-stone-700 dark:text-[#F8F4EE] text-xs">Belum ada riwayat penerimaan stok.</p>
                            <p class="text-[11px] text-stone-400">Semua riwayat penerimaan stok akan tercatat di sini.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr
                                class="border-b border-stone-200 dark:border-[#E5B567]/20 text-stone-500 dark:text-[#E5B567]/80 font-semibold uppercase whitespace-nowrap">
                                <th class="py-3 px-4">Kode / Tanggal</th>
                                <th class="py-3 px-4">Rincian Menu Diterima</th>
                                <th class="py-3 px-4">Catatan Sales</th>
                                <th class="py-3 px-4">Pengirim</th>
                                <th class="py-3 px-4">Penerima</th>
                                <th class="py-3 px-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/15 text-stone-700 dark:text-stone-200">
                            @forelse ($riwayatPenerimaan as $rw)
                                <tr class="hover:bg-black/5 dark:hover:bg-white/5">
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <span class="font-bold text-stone-900 dark:text-[#F8F4EE] block">#{{ $rw->kode_distribusi }}</span>
                                        <span class="text-stone-400 text-[11px]">{{ \Carbon\Carbon::parse($rw->tanggal)->format('d M Y') }}</span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex flex-wrap gap-1">
                                            @foreach ($rw->details as $det)
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 espresso-subcard rounded text-[11px]">
                                                    {{ $det->produk->nama_produk ?? 'Produk' }}:
                                                    <b class="tabular-nums">&nbsp;{{ $det->jumlah_cup }} cup</b>
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 max-w-xs">
                                        @if ($rw->status === 'diterima' && $rw->catatan_penerimaan)
                                            <span class="text-emerald-700 dark:text-emerald-300 text-[11px] block"><b>Terima:</b>
                                                {{ $rw->catatan_penerimaan }}</span>
                                        @elseif ($rw->status === 'ditolak' && $rw->catatan_penolakan)
                                            <span class="text-rose-700 dark:text-rose-300 text-[11px] block"><b>Alasan Ditolak:</b>
                                                {{ $rw->catatan_penolakan }}</span>
                                        @else
                                            <span class="text-stone-400 text-[11px]">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-stone-600 dark:text-stone-300 whitespace-nowrap">
                                        {{ $rw->pengirim->name ?? '-' }}
                                    </td>
                                    <td class="py-3 px-4 text-stone-600 dark:text-stone-300 whitespace-nowrap">
                                        {{ $rw->penerima->name ?? '-' }}
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        @if ($rw->status === 'diterima')
                                            <span
                                                class="px-2.5 py-0.5 bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 font-bold rounded-full text-[10px]">Selesai
                                                Diterima</span>
                                        @else
                                            <span
                                                class="px-2.5 py-0.5 bg-rose-500/15 text-rose-700 dark:text-rose-300 border border-rose-500/30 font-bold rounded-full text-[10px]">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-stone-400">
                                        <svg class="w-8 h-8 mx-auto mb-2 text-stone-400 dark:text-stone-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8M8 11h8M8 15h5" />
                                        </svg>
                                        <span class="font-bold text-stone-700 dark:text-[#F8F4EE] block">Belum ada riwayat penerimaan stok.</span>
                                        <span class="text-[11px] text-stone-400">Semua riwayat penerimaan stok akan tercatat di sini.</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-stone-200 dark:border-[#E5B567]/15">
                    {{ $riwayatPenerimaan->links() }}
                </div>
            </div>

        </div>
    </div>
</div>
