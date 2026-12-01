@php
    $user = Auth::user();
    $role = $user?->role?->nama;
    $roleLabel = $user?->role?->label ?? ucfirst($role ?? 'User');
    $initials = collect(explode(' ', trim($user->name ?? 'BK')))
        ->filter()
        ->take(2)
        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');

    $navClass = fn(bool $active) => $active
        ? 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-red-50 text-red-700 border border-red-200/80 dark:bg-red-500/15 dark:text-red-300 dark:border-red-500/30 shadow-xs transition whitespace-nowrap'
        : 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-700/60 hover:text-gray-900 dark:hover:text-white border border-transparent transition whitespace-nowrap';

    $mobileNavClass = fn(bool $active) => $active
        ? 'flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs font-bold bg-red-50 text-red-700 border border-red-200/80 dark:bg-red-500/15 dark:text-red-300 dark:border-red-500/30 transition'
        : 'flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-700/60 transition';
@endphp

<nav x-data="{
    open: false,
    dark: document.documentElement.classList.contains('dark'),
    toggleTheme() {
        if (window.toggleBeeKopiTheme) {
            window.toggleBeeKopiTheme();
        } else {
            this.dark = !this.dark;
            document.documentElement.classList.toggle('dark', this.dark);
            localStorage.setItem('beekopi_theme', this.dark ? 'dark' : 'light');
        }
    }
}" @theme-changed.window="dark = $event.detail.dark"
    class="sticky top-0 z-40 bg-white/95 dark:bg-slate-800/95 backdrop-blur-sm border-b border-gray-200/80 dark:border-slate-700/80 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 gap-3">
            <!-- Left: Brand & Role Navigation -->
            <div class="flex items-center gap-5 min-w-0">
                <a href="{{ route('dashboard') }}" class="shrink-0 flex items-center gap-2.5 group">
                    <img src="{{ asset('images/beekopi-logo.png') }}" alt="Logo Bee Kopi"
                        class="w-9 h-9 rounded-full object-cover shadow-sm ring-1 ring-black/10 dark:ring-white/15 group-hover:scale-105 transition">
                    <div class="leading-tight">
                        <span class="font-black text-sm tracking-wider text-gray-900 dark:text-white block">
                            BEE<span class="text-red-600 dark:text-red-400">KOPI</span>
                        </span>
                        <span class="text-[9px] font-bold uppercase tracking-widest text-gray-400 dark:text-slate-400 block">
                            {{ $roleLabel }}
                        </span>
                    </div>
                </a>

                <!-- Desktop Role Links -->
                <div class="hidden md:flex items-center gap-1 overflow-x-auto">
                    @if ($role === 'sales')
                        <a href="{{ route('sales.kasir') }}" class="{{ $navClass(request()->routeIs('sales.kasir')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <span>Kasir POS</span>
                        </a>
                        <a href="{{ route('sales.penerimaan-stok') }}" class="{{ $navClass(request()->routeIs('sales.penerimaan-stok')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                            </svg>
                            <span>Penerimaan Stok</span>
                        </a>
                        <a href="{{ route('sales.laporan-penutupan') }}" class="{{ $navClass(request()->routeIs('sales.laporan-penutupan')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Tutup Shift</span>
                        </a>
                    @endif

                    @if ($role === 'produksi')
                        <a href="{{ route('produksi.restock-lapak') }}" class="{{ $navClass(request()->routeIs('produksi.restock-lapak')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                            <span>Restock Lapak</span>
                        </a>
                        <a href="{{ route('produksi.bahan-baku') }}" class="{{ $navClass(request()->routeIs('produksi.bahan-baku')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <span>Bahan Baku</span>
                        </a>
                        <a href="{{ route('produksi.racik-kopi') }}" class="{{ $navClass(request()->routeIs('produksi.racik-kopi')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                            </svg>
                            <span>Racik Kopi</span>
                        </a>
                    @endif

                    @if ($role === 'management')
                        <a href="{{ route('management.analisis-penjualan') }}" class="{{ $navClass(request()->routeIs('management.analisis-penjualan')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            <span>Analisis Trend</span>
                        </a>
                        <a href="{{ route('management.laba-rugi') }}" class="{{ $navClass(request()->routeIs('management.laba-rugi')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Laba Rugi</span>
                        </a>
                        <a href="{{ route('management.verifikasi') }}" class="{{ $navClass(request()->routeIs('management.verifikasi')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Verifikasi Laporan</span>
                        </a>
                        <a href="{{ route('management.alokasi-stok') }}" class="{{ $navClass(request()->routeIs('management.alokasi-stok')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                            <span>Alokasi Stok</span>
                        </a>
                    @endif

                    @if ($role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="{{ $navClass(request()->routeIs('admin.dashboard')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" />
                            </svg>
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ route('admin.users') }}" class="{{ $navClass(request()->routeIs('admin.users')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span>Pengguna</span>
                        </a>
                        <a href="{{ route('admin.lapak') }}" class="{{ $navClass(request()->routeIs('admin.lapak')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Lapak</span>
                        </a>
                        <a href="{{ route('admin.produk') }}" class="{{ $navClass(request()->routeIs('admin.produk')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            <span>Produk</span>
                        </a>
                        <a href="{{ route('admin.bahan-baku') }}" class="{{ $navClass(request()->routeIs('admin.bahan-baku')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <span>Bahan Baku</span>
                        </a>
                        <a href="{{ route('admin.audit-log') }}" class="{{ $navClass(request()->routeIs('admin.audit-log')) }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <span>Audit Log</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Right: Theme Toggle & Profile Dropdown (Desktop) -->
            <div class="hidden md:flex items-center gap-2.5 shrink-0">
                <button type="button" @click="toggleTheme()"
                    :title="dark ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap'"
                    class="p-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-900 text-gray-600 dark:text-amber-400 hover:bg-gray-100 dark:hover:bg-slate-700 hover:scale-105 active:scale-95 transition focus:outline-none">
                    <svg x-show="dark" style="display: none;" class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg x-show="!dark" class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl border border-gray-200/80 dark:border-slate-700 bg-gray-50/70 dark:bg-slate-900/60 hover:bg-gray-100 dark:hover:bg-slate-700/70 transition focus:outline-none">
                            <span class="w-7 h-7 rounded-lg bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-300 font-black text-xs flex items-center justify-center">
                                {{ $initials ?: 'BK' }}
                            </span>
                            <div class="text-left leading-tight">
                                <span class="font-bold text-xs text-gray-800 dark:text-slate-100 block">{{ $user->name }}</span>
                                <span class="text-[10px] text-red-600 dark:text-red-400 font-semibold uppercase block">{{ $roleLabel }}</span>
                            </div>
                            <svg class="w-3.5 h-3.5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profil Akun
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar (Logout)
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Controls -->
            <div class="flex items-center gap-2 md:hidden">
                <button type="button" @click="toggleTheme()"
                    class="p-2 rounded-xl border border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-900 text-gray-600 dark:text-amber-400 focus:outline-none transition">
                    <svg x-show="dark" style="display: none;" class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg x-show="!dark" class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-xl border border-gray-200 dark:border-slate-700 text-gray-500 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-700 focus:outline-none transition">
                    <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div x-show="open" x-transition.duration.150ms style="display: none;"
        class="md:hidden border-t border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-3 space-y-2">
        <div class="space-y-1">
            @if ($role === 'sales')
                <a href="{{ route('sales.kasir') }}" class="{{ $mobileNavClass(request()->routeIs('sales.kasir')) }}">Kasir POS</a>
                <a href="{{ route('sales.penerimaan-stok') }}" class="{{ $mobileNavClass(request()->routeIs('sales.penerimaan-stok')) }}">Penerimaan Stok</a>
                <a href="{{ route('sales.laporan-penutupan') }}" class="{{ $mobileNavClass(request()->routeIs('sales.laporan-penutupan')) }}">Tutup Shift &amp; Laporan</a>
            @endif

            @if ($role === 'produksi')
                <a href="{{ route('produksi.restock-lapak') }}" class="{{ $mobileNavClass(request()->routeIs('produksi.restock-lapak')) }}">Restock Lapak</a>
                <a href="{{ route('produksi.bahan-baku') }}" class="{{ $mobileNavClass(request()->routeIs('produksi.bahan-baku')) }}">Bahan Baku</a>
                <a href="{{ route('produksi.racik-kopi') }}" class="{{ $mobileNavClass(request()->routeIs('produksi.racik-kopi')) }}">Racik Kopi</a>
            @endif

            @if ($role === 'management')
                <a href="{{ route('management.analisis-penjualan') }}" class="{{ $mobileNavClass(request()->routeIs('management.analisis-penjualan')) }}">Analisis Trend</a>
                <a href="{{ route('management.laba-rugi') }}" class="{{ $mobileNavClass(request()->routeIs('management.laba-rugi')) }}">Laporan Laba Rugi</a>
                <a href="{{ route('management.verifikasi') }}" class="{{ $mobileNavClass(request()->routeIs('management.verifikasi')) }}">Verifikasi Laporan</a>
                <a href="{{ route('management.alokasi-stok') }}" class="{{ $mobileNavClass(request()->routeIs('management.alokasi-stok')) }}">Alokasi Stok Lapak</a>
            @endif

            @if ($role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="{{ $mobileNavClass(request()->routeIs('admin.dashboard')) }}">Dashboard</a>
                <a href="{{ route('admin.users') }}" class="{{ $mobileNavClass(request()->routeIs('admin.users')) }}">Kelola Pengguna</a>
                <a href="{{ route('admin.lapak') }}" class="{{ $mobileNavClass(request()->routeIs('admin.lapak')) }}">Kelola Lapak</a>
                <a href="{{ route('admin.produk') }}" class="{{ $mobileNavClass(request()->routeIs('admin.produk')) }}">Produk &amp; Resep</a>
                <a href="{{ route('admin.bahan-baku') }}" class="{{ $mobileNavClass(request()->routeIs('admin.bahan-baku')) }}">Master Bahan Baku</a>
                <a href="{{ route('admin.audit-log') }}" class="{{ $mobileNavClass(request()->routeIs('admin.audit-log')) }}">Audit Log</a>
            @endif
        </div>

        <div class="pt-3 border-t border-gray-200 dark:border-slate-700 space-y-2">
            <div class="flex items-center gap-2.5 px-2">
                <span class="w-8 h-8 rounded-lg bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-300 font-black text-xs flex items-center justify-center">
                    {{ $initials ?: 'BK' }}
                </span>
                <div>
                    <div class="font-bold text-xs text-gray-800 dark:text-slate-100">{{ $user->name }}</div>
                    <div class="font-semibold text-[10px] text-red-600 dark:text-red-400 uppercase">{{ $roleLabel }}</div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('profile.edit') }}"
                    class="text-center py-2 px-3 rounded-xl bg-gray-100 dark:bg-slate-700 text-gray-700 dark:text-slate-200 font-bold text-xs">
                    Profil Akun
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full py-2 px-3 rounded-xl bg-rose-50 dark:bg-rose-500/15 text-rose-700 dark:text-rose-300 font-bold text-xs">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
