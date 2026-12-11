<div>
    <div class="min-h-screen pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-2 sm:pt-4 space-y-6">

            <!-- Unified Hero Header -->
            <div class="rounded-2xl p-5 sm:p-6 bg-white/80 dark:bg-transparent border border-stone-200/80 dark:border-[#E5B567]/20 shadow-sm dark:shadow-none transition-colors">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-amber-100 text-amber-800 dark:bg-[#E5B567]/15 dark:text-[#E5B567] border border-amber-200 dark:border-[#E5B567]/30 mb-2.5">
                            <span class="w-2 h-2 rounded-full bg-amber-500 dark:bg-[#E5B567] animate-pulse"></span>
                            Master Pengguna
                        </div>
                        <h1 class="font-heading text-2xl sm:text-3xl font-bold text-stone-900 dark:text-[#F8F4EE] tracking-tight">
                            Manajemen Pengguna
                        </h1>
                        <p class="mt-1 text-sm text-stone-600 dark:text-[#C8B9A6]">
                            Kelola akun pengguna, hak akses peran, dan pemetaan akun sales ke armada Lapak.
                        </p>
                    </div>
                    <button type="button" wire:click="openModalUser"
                        class="espresso-btn-crimson inline-flex items-center justify-center gap-2 px-5 py-3 text-white font-bold text-xs sm:text-sm rounded-xl shadow-sm transition self-start sm:self-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambah Pengguna Baru</span>
                    </button>
                </div>
            </div>

            <!-- Toast Notification Bridge -->
            <x-flash-toast />

            <!-- Filter & Search Bar -->
            <div class="espresso-card p-4 rounded-2xl flex flex-col sm:flex-row gap-3 items-center justify-between">
                <div class="w-full sm:w-80 relative">
                    <input type="text" wire:model.live.debounce.300ms="search"
                        placeholder="Cari nama atau email pengguna..."
                        class="w-full pl-9 pr-3.5 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 text-stone-900 dark:text-[#F8F4EE] placeholder-stone-400 dark:placeholder-[#C8B9A6]/50">
                    <svg class="w-4 h-4 text-stone-400 dark:text-[#C8B9A6] absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                <div class="w-full sm:w-60">
                    <select wire:model.live="roleFilter"
                        class="w-full pl-3.5 pr-9 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 font-semibold text-stone-800 dark:text-[#F8F4EE] cursor-pointer">
                        <option value="">-- Semua Peran (Role) --</option>
                        @foreach ($roles as $r)
                            <option value="{{ $r->id }}">{{ $r->label ?? ($r->nama_role ?? $r->name) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Daftar Pengguna (Mobile Cards + Desktop Table) -->
            <div class="espresso-card rounded-2xl overflow-hidden">

                <!-- Mobile Stacked Expandable Cards -->
                <div class="md:hidden p-4 space-y-3">
                    @forelse ($users as $u)
                        @php
                            $roleName = strtolower($u->role->name ?? ($u->role->label ?? ''));
                            $badgeClass = 'bg-stone-100 text-stone-700 border-stone-200 dark:bg-[#1C1410] dark:text-[#C8B9A6] dark:border-[#E5B567]/20';
                            if (str_contains($roleName, 'admin')) {
                                $badgeClass = 'bg-purple-100 text-purple-800 border-purple-200 dark:bg-purple-950/60 dark:text-purple-300 dark:border-purple-500/30';
                            } elseif (str_contains($roleName, 'management')) {
                                $badgeClass = 'bg-blue-100 text-blue-800 border-blue-200 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-500/30';
                            } elseif (str_contains($roleName, 'produksi') || str_contains($roleName, 'gudang')) {
                                $badgeClass = 'bg-amber-100 text-amber-800 border-amber-200 dark:bg-[#E5B567]/15 dark:text-[#E5B567] dark:border-[#E5B567]/30';
                            } elseif (str_contains($roleName, 'sales') || str_contains($roleName, 'barista')) {
                                $badgeClass = 'bg-emerald-100 text-emerald-800 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-500/30';
                            }
                        @endphp
                        <div x-data="{ open: false }" class="espresso-subcard rounded-xl p-4 space-y-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <h3 class="font-heading text-sm font-bold text-stone-900 dark:text-[#F8F4EE] truncate">
                                            {{ $u->name }}
                                        </h3>
                                        @if ($u->id === auth()->id())
                                            <span class="text-[10px] bg-amber-100 text-amber-800 dark:bg-[#E5B567]/20 dark:text-[#E5B567] px-1.5 py-0.5 rounded font-extrabold">
                                                Anda
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                                        <span class="px-2 py-0.5 font-bold rounded-lg text-[10px] border {{ $badgeClass }}">
                                            {{ $u->role->label ?? ($u->role->name ?? 'Tanpa Role') }}
                                        </span>
                                        @if ($u->lapak)
                                            <span class="text-[11px] font-semibold text-amber-700 dark:text-[#E5B567]">
                                                • {{ $u->lapak->nama_lapak }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="shrink-0">
                                    @if (($u->status ?? 'aktif') === 'aktif')
                                        <span class="px-2.5 py-0.5 bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300 font-bold rounded-full text-[10px]">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 bg-rose-100 text-rose-800 dark:bg-rose-950/70 dark:text-rose-300 font-bold rounded-full text-[10px]">
                                            Nonaktif
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <button type="button" @click="open = !open"
                                class="w-full py-2 px-3 rounded-lg bg-stone-100 dark:bg-[#140E0B]/70 border border-stone-200 dark:border-[#E5B567]/15 text-xs font-semibold text-stone-700 dark:text-[#C8B9A6] flex items-center justify-between">
                                <span x-text="open ? 'Sembunyikan Detail' : 'Detail Akun & Aktivitas'"></span>
                                <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="open" x-collapse class="space-y-1.5 text-xs pt-1 border-t border-stone-200 dark:border-[#E5B567]/15">
                                <div class="flex justify-between gap-2">
                                    <span class="text-stone-500 dark:text-[#C8B9A6]">Email:</span>
                                    <span class="font-medium text-stone-800 dark:text-[#F8F4EE] truncate">{{ $u->email }}</span>
                                </div>
                                <div class="flex justify-between gap-2">
                                    <span class="text-stone-500 dark:text-[#C8B9A6]">Login Terakhir:</span>
                                    <span class="font-medium text-stone-800 dark:text-[#F8F4EE]">
                                        {{ $u->last_login_at ? \Carbon\Carbon::parse($u->last_login_at)->diffForHumans() : 'Belum Pernah' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Thumb-Friendly Action Grid -->
                            <div class="grid grid-cols-2 gap-2 pt-1">
                                <button type="button" wire:click="editUser({{ $u->id }})"
                                    class="py-2.5 px-3 bg-stone-200 hover:bg-stone-300 dark:bg-[#1C1410] dark:hover:bg-[#2D2019] text-stone-800 dark:text-[#F8F4EE] border border-transparent dark:border-[#E5B567]/25 font-bold text-xs rounded-xl transition">
                                    Edit
                                </button>
                                <button type="button" wire:click="resetPasswordDefault({{ $u->id }})"
                                    wire:confirm="Reset kata sandi '{{ $u->name }}' ke sandi standar 'Beekopi123!'?"
                                    class="py-2.5 px-3 bg-amber-100 hover:bg-amber-200 dark:bg-[#E5B567]/15 dark:hover:bg-[#E5B567]/25 text-amber-800 dark:text-[#E5B567] border border-amber-200 dark:border-[#E5B567]/30 font-bold text-xs rounded-xl transition">
                                    Reset Sandi
                                </button>
                                @if ($u->id !== auth()->id())
                                    <button type="button" wire:click="toggleStatus({{ $u->id }})"
                                        class="py-2.5 px-3 {{ ($u->status ?? 'aktif') === 'aktif' ? 'bg-amber-100 hover:bg-amber-200 dark:bg-amber-950/60 dark:text-amber-300 text-amber-800 border border-amber-200 dark:border-amber-500/30' : 'bg-emerald-100 hover:bg-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 text-emerald-800 border border-emerald-200 dark:border-emerald-500/30' }} font-bold text-xs rounded-xl transition">
                                        {{ ($u->status ?? 'aktif') === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                    <button type="button" wire:click="hapusUser({{ $u->id }})"
                                        wire:confirm="Yakin ingin menghapus permanen akun '{{ $u->name }}' ({{ $u->email }})?"
                                        class="py-2.5 px-3 bg-rose-100 hover:bg-rose-200 dark:bg-rose-950/60 dark:hover:bg-rose-950/80 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-500/30 font-bold text-xs rounded-xl transition">
                                        Hapus
                                    </button>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="espresso-subcard rounded-xl p-8 text-center text-stone-400 dark:text-[#C8B9A6] italic text-xs">
                            Belum ada akun pengguna yang sesuai.
                        </div>
                    @endforelse
                </div>

                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto text-xs">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-stone-100/90 dark:bg-[#1C1410]/90 border-b border-stone-200 dark:border-[#E5B567]/20 text-[11px] font-bold uppercase tracking-wider text-stone-600 dark:text-[#E5B567] whitespace-nowrap">
                                <th class="py-3.5 px-4">Nama Lengkap</th>
                                <th class="py-3.5 px-4">Email</th>
                                <th class="py-3.5 px-4">Hak Akses (Role)</th>
                                <th class="py-3.5 px-4">Pemetaan Lapak</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4">Aktivitas Terakhir</th>
                                <th class="py-3.5 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200 dark:divide-[#E5B567]/10 text-stone-700 dark:text-[#F8F4EE]">
                            @forelse ($users as $u)
                                @php
                                    $roleName = strtolower($u->role->name ?? ($u->role->label ?? ''));
                                    $badgeClass = 'bg-stone-100 text-stone-700 border-stone-200 dark:bg-[#1C1410] dark:text-[#C8B9A6] dark:border-[#E5B567]/20';
                                    if (str_contains($roleName, 'admin')) {
                                        $badgeClass = 'bg-purple-100 text-purple-800 border-purple-200 dark:bg-purple-950/60 dark:text-purple-300 dark:border-purple-500/30';
                                    } elseif (str_contains($roleName, 'management')) {
                                        $badgeClass = 'bg-blue-100 text-blue-800 border-blue-200 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-500/30';
                                    } elseif (str_contains($roleName, 'produksi') || str_contains($roleName, 'gudang')) {
                                        $badgeClass = 'bg-amber-100 text-amber-800 border-amber-200 dark:bg-[#E5B567]/15 dark:text-[#E5B567] dark:border-[#E5B567]/30';
                                    } elseif (str_contains($roleName, 'sales') || str_contains($roleName, 'barista')) {
                                        $badgeClass = 'bg-emerald-100 text-emerald-800 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-500/30';
                                    }
                                @endphp
                                <tr class="hover:bg-stone-50/80 dark:hover:bg-[#2D2019]/40 transition">
                                    <td class="py-3.5 px-4 font-heading font-bold text-stone-900 dark:text-[#F8F4EE] whitespace-nowrap">
                                        {{ $u->name }}
                                        @if ($u->id === auth()->id())
                                            <span class="text-[9px] bg-amber-100 text-amber-800 dark:bg-[#E5B567]/20 dark:text-[#E5B567] px-1.5 py-0.5 rounded font-extrabold ml-1">(Anda)</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-stone-600 dark:text-[#C8B9A6] font-medium whitespace-nowrap">
                                        {{ $u->email }}
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 font-bold rounded-lg text-[10px] border {{ $badgeClass }}">
                                            {{ $u->role->label ?? ($u->role->name ?? 'Tanpa Role') }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold whitespace-nowrap">
                                        @if ($u->lapak)
                                            <span class="text-amber-700 dark:text-[#E5B567] font-bold">{{ $u->lapak->nama_lapak }}</span>
                                        @else
                                            <span class="text-stone-400 dark:text-[#C8B9A6]/60 italic font-normal">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        @if (($u->status ?? 'aktif') === 'aktif')
                                            <span class="px-2.5 py-0.5 bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300 font-bold rounded-full text-[10px]">Aktif</span>
                                        @else
                                            <span class="px-2.5 py-0.5 bg-rose-100 text-rose-800 dark:bg-rose-950/70 dark:text-rose-300 font-bold rounded-full text-[10px]">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-stone-500 dark:text-[#C8B9A6] whitespace-nowrap">
                                        {{ $u->last_login_at ? \Carbon\Carbon::parse($u->last_login_at)->diffForHumans() : 'Belum Pernah' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <button type="button" wire:click="editUser({{ $u->id }})"
                                                class="px-2.5 py-1.5 bg-stone-100 hover:bg-stone-200 dark:bg-[#1C1410] dark:hover:bg-[#2D2019] text-stone-700 dark:text-[#F8F4EE] border border-transparent dark:border-[#E5B567]/20 font-bold rounded-lg transition">
                                                Edit
                                            </button>
                                            <button type="button" wire:click="resetPasswordDefault({{ $u->id }})"
                                                wire:confirm="Reset kata sandi '{{ $u->name }}' ke sandi standar 'Beekopi123!'?"
                                                class="px-2.5 py-1.5 bg-amber-50 hover:bg-amber-100 dark:bg-[#E5B567]/15 dark:hover:bg-[#E5B567]/25 text-amber-700 dark:text-[#E5B567] border border-amber-200 dark:border-[#E5B567]/30 font-bold rounded-lg transition">
                                                Reset Sandi
                                            </button>
                                            @if ($u->id !== auth()->id())
                                                <button type="button" wire:click="toggleStatus({{ $u->id }})"
                                                    class="px-2.5 py-1.5 {{ ($u->status ?? 'aktif') === 'aktif' ? 'bg-amber-50 hover:bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 border-amber-200 dark:border-amber-500/30' : 'bg-emerald-50 hover:bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-500/30' }} border font-bold rounded-lg transition">
                                                    {{ ($u->status ?? 'aktif') === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                                <button type="button" wire:click="hapusUser({{ $u->id }})"
                                                    wire:confirm="Yakin ingin menghapus permanen akun '{{ $u->name }}' ({{ $u->email }})?"
                                                    class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-500/30 font-bold rounded-lg transition">
                                                    Hapus
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-stone-400 dark:text-[#C8B9A6] italic">
                                        Belum ada akun pengguna yang sesuai.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="p-4 border-t border-stone-200 dark:border-[#E5B567]/15">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>

            <!-- MODAL FORM USER -->
            @if ($showModalUser)
                <div class="fixed inset-0 bg-black/75 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                    <div class="espresso-card rounded-2xl shadow-2xl w-full max-w-md p-6 space-y-4 text-xs">
                        <div class="flex justify-between items-center border-b border-stone-200 dark:border-[#E5B567]/20 pb-3">
                            <h3 class="font-heading text-base font-bold text-stone-900 dark:text-[#F8F4EE]">
                                {{ $user_id ? 'Edit Akun Pengguna' : 'Tambah Akun Pengguna Baru' }}
                            </h3>
                            <button type="button" wire:click="$set('showModalUser', false)"
                                class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 dark:text-[#C8B9A6] dark:hover:text-[#F8F4EE]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <form wire:submit.prevent="simpanUser" class="space-y-3.5">
                            <div>
                                <label class="block font-bold text-stone-700 dark:text-[#C8B9A6] mb-1">Nama Lengkap:</label>
                                <input type="text" wire:model="name" placeholder="Contoh: Ahmad Barista"
                                    class="w-full px-3.5 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 text-stone-900 dark:text-[#F8F4EE]">
                                @error('name')
                                    <span class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-bold text-stone-700 dark:text-[#C8B9A6] mb-1">Alamat Email:</label>
                                <input type="email" wire:model="email" placeholder="ahmad@beekopi.com"
                                    class="w-full px-3.5 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 text-stone-900 dark:text-[#F8F4EE]">
                                @error('email')
                                    <span class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-bold text-stone-700 dark:text-[#C8B9A6] mb-1">
                                    Kata Sandi {{ $user_id ? '(Kosongkan jika tidak ingin diubah)' : '' }}:
                                </label>
                                <input type="password" wire:model="password" placeholder="••••••••"
                                    class="w-full px-3.5 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 text-stone-900 dark:text-[#F8F4EE]">
                                @error('password')
                                    <span class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block font-bold text-stone-700 dark:text-[#C8B9A6] mb-1">Peran Akses (Role):</label>
                                    <select wire:model="role_id"
                                        class="w-full pl-3 pr-8 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 font-semibold text-stone-800 dark:text-[#F8F4EE]">
                                        <option value="">-- Pilih Peran --</option>
                                        @foreach ($roles as $r)
                                            <option value="{{ $r->id }}">{{ $r->label ?? $r->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('role_id')
                                        <span class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block font-bold text-stone-700 dark:text-[#C8B9A6] mb-1">Status Akun:</label>
                                    <select wire:model="status"
                                        class="w-full pl-3 pr-8 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 font-semibold text-stone-800 dark:text-[#F8F4EE]">
                                        <option value="aktif">Aktif</option>
                                        <option value="nonaktif">Nonaktif</option>
                                    </select>
                                    @error('status')
                                        <span class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label class="block font-bold text-stone-700 dark:text-[#C8B9A6] mb-1">
                                    Pemetaan Lapak (Khusus Akun Sales/Barista):
                                </label>
                                <select wire:model="lapak_id"
                                    class="w-full pl-3 pr-8 py-2.5 border border-stone-300 dark:border-[#E5B567]/25 rounded-xl focus:ring-2 focus:ring-red-600 dark:focus:ring-[#E5B567] bg-white dark:bg-[#1C1410]/90 text-stone-800 dark:text-[#F8F4EE]">
                                    <option value="">-- Tidak Terhubung ke Lapak Manapun --</option>
                                    @foreach ($lapaks as $l)
                                        <option value="{{ $l->id }}">{{ $l->nama_lapak }}</option>
                                    @endforeach
                                </select>
                                @error('lapak_id')
                                    <span class="text-rose-500 text-[11px] block mt-0.5 font-semibold">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex justify-end gap-2.5 pt-3 border-t border-stone-200 dark:border-[#E5B567]/20">
                                <button type="button" wire:click="$set('showModalUser', false)"
                                    class="px-4 py-2.5 bg-stone-200 hover:bg-stone-300 dark:bg-[#2D2019] dark:hover:bg-[#3B2A21] text-stone-800 dark:text-[#F8F4EE] rounded-xl font-bold transition">
                                    Batal
                                </button>
                                <button type="submit" wire:loading.attr="disabled"
                                    class="espresso-btn-crimson px-4 py-2.5 text-white rounded-xl font-bold transition disabled:opacity-50">
                                    <span wire:loading.remove wire:target="simpanUser">Simpan Akun</span>
                                    <span wire:loading wire:target="simpanUser">Menyimpan...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
