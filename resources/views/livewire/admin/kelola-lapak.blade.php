<div>
    <div class="min-h-screen pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-2 sm:pt-4 space-y-6">

            <!-- Unified Hero Header -->
            <div class="rounded-2xl p-5 sm:p-6 bg-white/80 dark:bg-transparent border border-stone-200/80 dark:border-[#E5B567]/20 shadow-sm dark:shadow-none transition-colors">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-amber-100 text-amber-800 dark:bg-[#E5B567]/15 dark:text-[#E5B567] border border-amber-200 dark:border-[#E5B567]/30 mb-2.5">
                            <span class="w-2 h-2 rounded-full bg-amber-500 dark:bg-[#E5B567] animate-pulse"></span>
                            Armada Lapak
                        </div>
                        <h1 class="font-heading text-2xl sm:text-3xl font-bold text-stone-900 dark:text-[#F8F4EE] tracking-tight">
                            Manajemen Armada Lapak
                        </h1>
                        <p class="mt-1 text-sm text-stone-600 dark:text-[#C8B9A6]">
                            Atur titik lokasi cabang, pemetaan tim sales dua arah, dan status operasional armada jualan Bee Kopi.
                        </p>
                    </div>
                    <button type="button" wire:click="openModalLapak"
                        class="espresso-btn-crimson inline-flex items-center justify-center gap-2 px-5 py-3 text-white font-bold text-xs sm:text-sm rounded-xl shadow-sm transition self-start sm:self-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambah Lapak Baru</span>
                    </button>
                </div>
            </div>

            <!-- Toast Notification Bridge -->
            <x-flash-toast />

            <!-- Filter & Search Bar -->
            <div class="espresso-card p-4 rounded-2xl flex flex-col sm:flex-row gap-3 items-center justify-between">
                <div class="w-full sm:w-80 relative">
                    <input type="text" wire:model.live.debounce.300ms="search"
                        placeholder="Cari nama lapak atau lokasi..."
                        class="w-full pl-9 pr-3.5 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 text-stone-900 dark:text-[#F8F4EE] placeholder-stone-400 dark:placeholder-[#C8B9A6]/50">
                    <svg class="w-4 h-4 text-stone-400 dark:text-[#C8B9A6] absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                <div class="flex flex-wrap items-center gap-1.5 text-xs w-full sm:w-auto">
                    <span class="text-stone-500 dark:text-[#C8B9A6] font-semibold mr-1">Status:</span>
                    <button type="button" wire:click="$set('statusFilter', '')"
                        class="px-3 py-1.5 rounded-xl font-bold transition {{ $statusFilter === '' ? 'bg-red-700 text-white dark:bg-gradient-to-r dark:from-[#B91C1C] dark:to-[#9E221B]' : 'bg-stone-100 text-stone-700 dark:bg-[#1C1410] dark:text-[#C8B9A6] border border-stone-200 dark:border-[#E5B567]/20' }}">
                        Semua
                    </button>
                    <button type="button" wire:click="$set('statusFilter', 'aktif')"
                        class="px-3 py-1.5 rounded-xl font-bold transition {{ $statusFilter === 'aktif' ? 'bg-emerald-600 text-white' : 'bg-stone-100 text-stone-700 dark:bg-[#1C1410] dark:text-[#C8B9A6] border border-stone-200 dark:border-[#E5B567]/20' }}">
                        Aktif
                    </button>
                    <button type="button" wire:click="$set('statusFilter', 'libur')"
                        class="px-3 py-1.5 rounded-xl font-bold transition {{ $statusFilter === 'libur' ? 'bg-amber-600 text-white' : 'bg-stone-100 text-stone-700 dark:bg-[#1C1410] dark:text-[#C8B9A6] border border-stone-200 dark:border-[#E5B567]/20' }}">
                        Libur
                    </button>
                    <button type="button" wire:click="$set('statusFilter', 'perbaikan')"
                        class="px-3 py-1.5 rounded-xl font-bold transition {{ $statusFilter === 'perbaikan' ? 'bg-rose-600 text-white' : 'bg-stone-100 text-stone-700 dark:bg-[#1C1410] dark:text-[#C8B9A6] border border-stone-200 dark:border-[#E5B567]/20' }}">
                        Perbaikan
                    </button>
                </div>
            </div>

            <!-- Grid Card Lapak -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse ($lapaks as $l)
                    <div class="espresso-card p-5 rounded-2xl flex flex-col justify-between space-y-4">
                        <div class="space-y-3">
                            <div class="flex justify-between items-start gap-2">
                                <div class="min-w-0">
                                    <h3 class="font-heading font-bold text-stone-900 dark:text-[#F8F4EE] text-base truncate">{{ $l->nama_lapak }}</h3>
                                    <p class="text-xs text-stone-500 dark:text-[#C8B9A6] mt-0.5">
                                        {{ $l->lokasi ?: 'Lokasi alamat belum diatur' }}
                                    </p>
                                </div>
                                <div class="shrink-0">
                                    @if ($l->status === 'aktif')
                                        <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-500/30 font-extrabold rounded-full text-[10px]">
                                            Aktif
                                        </span>
                                    @elseif ($l->status === 'libur')
                                        <span class="px-2.5 py-1 bg-amber-100 text-amber-800 dark:bg-[#E5B567]/15 dark:text-[#E5B567] border border-amber-200 dark:border-[#E5B567]/30 font-extrabold rounded-full text-[10px]">
                                            Libur
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 bg-rose-100 text-rose-800 dark:bg-rose-950/70 dark:text-rose-300 border border-rose-200 dark:border-rose-500/30 font-extrabold rounded-full text-[10px]">
                                            Perbaikan
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Daftar Staf Sales Terhubung -->
                            <div class="espresso-subcard p-3.5 rounded-xl space-y-2 text-xs">
                                <div class="flex justify-between items-center">
                                    <span class="text-[10px] text-stone-500 dark:text-[#C8B9A6] uppercase font-bold tracking-wider">
                                        Tim Sales Ditautkan:
                                    </span>
                                    <span class="text-[10px] font-bold text-stone-600 dark:text-[#E5B567] tabular-nums">
                                        {{ $l->users->count() }} orang
                                    </span>
                                </div>
                                @if ($l->users->isNotEmpty())
                                    <div class="flex flex-wrap gap-1.5 pt-0.5">
                                        @foreach ($l->users as $userSales)
                                            <span class="px-2.5 py-1 bg-white dark:bg-[#140E0B] border border-stone-200 dark:border-[#E5B567]/20 text-stone-700 dark:text-[#F8F4EE] rounded-lg text-[11px] font-semibold">
                                                {{ $userSales->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-rose-600 dark:text-rose-400 italic text-[11px]">Belum ada staf sales yang terhubung.</p>
                                @endif
                            </div>
                        </div>

                        <!-- Quick Action & Edit/Delete Buttons -->
                        <div class="pt-3 border-t border-stone-200 dark:border-[#E5B567]/15 space-y-2.5 text-xs">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @if ($l->status !== 'aktif')
                                    <button type="button" wire:click="toggleQuickStatus({{ $l->id }}, 'aktif')"
                                        class="px-2.5 py-1.5 bg-emerald-50 hover:bg-emerald-100 dark:bg-emerald-950/60 dark:hover:bg-emerald-950/80 text-emerald-700 dark:text-emerald-300 font-bold border border-emerald-200 dark:border-emerald-500/30 rounded-lg text-[11px] transition">
                                        Set Aktif
                                    </button>
                                @endif
                                @if ($l->status !== 'libur')
                                    <button type="button" wire:click="toggleQuickStatus({{ $l->id }}, 'libur')"
                                        class="px-2.5 py-1.5 bg-amber-50 hover:bg-amber-100 dark:bg-[#E5B567]/15 dark:hover:bg-[#E5B567]/25 text-amber-700 dark:text-[#E5B567] font-bold border border-amber-200 dark:border-[#E5B567]/30 rounded-lg text-[11px] transition">
                                        Set Libur
                                    </button>
                                @endif
                                @if ($l->status !== 'perbaikan')
                                    <button type="button" wire:click="toggleQuickStatus({{ $l->id }}, 'perbaikan')"
                                        class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/60 dark:hover:bg-rose-950/80 text-rose-700 dark:text-rose-300 font-bold border border-rose-200 dark:border-rose-500/30 rounded-lg text-[11px] transition">
                                        Set Perbaikan
                                    </button>
                                @endif
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" wire:click="editLapak({{ $l->id }})"
                                    class="py-2.5 px-3 bg-stone-200 hover:bg-stone-300 dark:bg-[#1C1410] dark:hover:bg-[#2D2019] text-stone-800 dark:text-[#E5B567] border border-transparent dark:border-[#E5B567]/25 font-bold rounded-xl text-xs transition">
                                    Edit &amp; Tim
                                </button>
                                <button type="button" wire:click="hapusLapak({{ $l->id }})"
                                    wire:confirm="Yakin ingin menghapus armada '{{ $l->nama_lapak }}'?"
                                    class="py-2.5 px-3 bg-rose-100 hover:bg-rose-200 dark:bg-rose-950/60 dark:hover:bg-rose-950/80 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-500/30 font-bold rounded-xl text-xs transition">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full espresso-card py-12 text-center text-stone-400 dark:text-[#C8B9A6] italic text-xs rounded-2xl">
                        Belum ada data armada lapak yang sesuai.
                    </div>
                @endforelse
            </div>

            <!-- MODAL FORM LAPAK & PENAUTAN SALES -->
            @if ($showModalLapak)
                <div class="fixed inset-0 bg-black/75 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                    <div class="espresso-card rounded-2xl shadow-2xl w-full max-w-md p-6 space-y-4 max-h-[90vh] overflow-y-auto text-xs">
                        <div class="flex justify-between items-center border-b border-stone-200 dark:border-[#E5B567]/20 pb-3">
                            <h3 class="font-heading text-base font-bold text-stone-900 dark:text-[#F8F4EE]">
                                {{ $lapak_id ? 'Edit Lapak & Penautan Sales' : 'Tambah Armada Lapak Baru' }}
                            </h3>
                            <button type="button" wire:click="$set('showModalLapak', false)"
                                class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 dark:text-[#C8B9A6] dark:hover:text-[#F8F4EE]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <form wire:submit.prevent="simpanLapak" class="space-y-3.5">
                            <div>
                                <label class="block font-bold text-stone-700 dark:text-[#C8B9A6] mb-1">Nama Lapak / Cabang:</label>
                                <input type="text" wire:model="nama_lapak"
                                    placeholder="Contoh: Lapak A - Simpang Empat"
                                    class="w-full px-3.5 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 font-semibold text-stone-900 dark:text-[#F8F4EE]">
                                @error('nama_lapak')
                                    <span class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-bold text-stone-700 dark:text-[#C8B9A6] mb-1">Lokasi / Alamat Lengkap:</label>
                                <textarea wire:model="lokasi" rows="2" placeholder="Masukkan alamat ringkas atau patokan posisi jualan..."
                                    class="w-full px-3.5 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 text-stone-900 dark:text-[#F8F4EE]"></textarea>
                                @error('lokasi')
                                    <span class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-bold text-stone-700 dark:text-[#C8B9A6] mb-1">Status Operasional:</label>
                                <select wire:model="status"
                                    class="w-full pl-3.5 pr-8 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 font-semibold text-stone-800 dark:text-[#F8F4EE]">
                                    <option value="aktif">Aktif</option>
                                    <option value="libur">Libur</option>
                                    <option value="perbaikan">Dalam Perbaikan</option>
                                </select>
                                @error('status')
                                    <span class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Penautan Staf Sales Langsung dari Modal Lapak -->
                            <div class="espresso-subcard p-3.5 rounded-xl space-y-2">
                                <div class="flex justify-between items-center">
                                    <label class="font-bold text-stone-700 dark:text-[#F8F4EE]">Pilih Tim Sales / Barista Bertugas:</label>
                                    <span class="text-[10px] font-bold text-amber-700 dark:text-[#E5B567] tabular-nums">{{ count($selectedSales) }} dipilih</span>
                                </div>
                                <div class="max-h-36 overflow-y-auto space-y-1.5 pr-1">
                                    @forelse ($salesUsers as $su)
                                        <label class="flex items-center justify-between p-2.5 bg-white dark:bg-[#140E0B] rounded-lg border border-stone-200 dark:border-[#E5B567]/15 cursor-pointer hover:border-amber-400 dark:hover:border-[#E5B567]/40 transition">
                                            <div class="flex items-center gap-2.5">
                                                <input type="checkbox" value="{{ $su->id }}"
                                                    wire:model="selectedSales"
                                                    class="rounded border-stone-300 dark:border-[#E5B567]/40 text-red-700 dark:text-[#E5B567] focus:ring-red-600 dark:focus:ring-[#E5B567]">
                                                <div>
                                                    <span class="font-bold text-stone-800 dark:text-[#F8F4EE] block">{{ $su->name }}</span>
                                                    <span class="text-[10px] text-stone-400 dark:text-[#C8B9A6] block">{{ $su->email }}</span>
                                                </div>
                                            </div>
                                            @if ($su->lapak && (int) $su->lapak_id !== (int) $lapak_id)
                                                <span class="text-[9px] bg-amber-50 dark:bg-[#E5B567]/15 text-amber-700 dark:text-[#E5B567] border border-amber-200 dark:border-[#E5B567]/30 px-1.5 py-0.5 rounded font-semibold">
                                                    Di: {{ $su->lapak->nama_lapak }}
                                                </span>
                                            @endif
                                        </label>
                                    @empty
                                        <p class="text-[11px] text-stone-400 dark:text-[#C8B9A6] italic py-2">
                                            Belum ada akun dengan role Sales terdaftar.
                                        </p>
                                    @endforelse
                                </div>
                                <p class="text-[10px] text-stone-500 dark:text-[#C8B9A6]">
                                    Catatan: Mencentang sales yang sedang bertugas di cabang lain akan otomatis memindahkannya ke lapak ini.
                                </p>
                            </div>

                            <div class="flex justify-end gap-2.5 pt-3 border-t border-stone-200 dark:border-[#E5B567]/20">
                                <button type="button" wire:click="$set('showModalLapak', false)"
                                    class="px-4 py-2.5 bg-stone-200 hover:bg-stone-300 dark:bg-[#2D2019] dark:hover:bg-[#3B2A21] text-stone-800 dark:text-[#F8F4EE] rounded-xl font-bold transition">
                                    Batal
                                </button>
                                <button type="submit" wire:loading.attr="disabled"
                                    class="espresso-btn-crimson px-4 py-2.5 text-white rounded-xl font-bold transition disabled:opacity-50">
                                    <span wire:loading.remove wire:target="simpanLapak">Simpan Lapak</span>
                                    <span wire:loading wire:target="simpanLapak">Menyimpan...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
