@php
    $user = Auth::user();
    $role = $user?->role?->nama;
    $isEspressoRole = in_array($role, ['sales', 'produksi', 'management', 'admin']);
    $roleLabel = $user?->role?->label ?? ucfirst($role ?? 'User');
    $lapakName = $role === 'sales' ? ($user?->lapak?->nama_lapak ?? null) : ($role === 'produksi' ? 'Dapur & Gudang' : ($role === 'management' ? 'Pusat & Armada' : ($role === 'admin' ? 'Master Control' : null)));
    $pendingRestockCount = ($role === 'sales' && $user?->lapak_id)
        ? \App\Models\DistribusiStok::where('lapak_id', $user->lapak_id)
            ->where('status', 'dalam_transit')
            ->count()
        : 0;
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
    $navPath = fn(string $routeName) => parse_url(route($routeName), PHP_URL_PATH);
    $pillActive = 'bg-red-700 text-white border border-red-600/30 shadow-sm dark:bg-[#B91C1C] dark:text-[#F8F4EE] dark:border-red-400/30 dark:shadow-[0_2px_10px_rgba(185,28,28,0.4)] font-bold';
    $pillIdle = 'text-stone-700 hover:text-stone-900 hover:bg-stone-900/5 dark:text-[#F8F4EE]/75 dark:hover:text-[#F8F4EE] dark:hover:bg-white/10 font-semibold border border-transparent';
    $espressoPill = fn(string $routeName, string $px = 'px-3') => ':class="currentPath === \'' . $navPath($routeName) . '\' ? \'' . $pillActive . '\' : \'' . $pillIdle . '\'" class="inline-flex items-center gap-1.5 ' . $px . ' py-1.5 rounded-lg text-xs transition whitespace-nowrap"';
    $tabActive = 'bg-gradient-to-b from-[#B91C1C]/20 to-transparent text-red-700 dark:text-[#F8F4EE] font-bold';
    $tabIdle = 'text-stone-500 dark:text-stone-400 font-medium hover:text-stone-800 dark:hover:text-[#F8F4EE]';
@endphp

<div class="contents" x-data="{
    open: false,
    scrolled: false,
    currentPath: window.location.pathname,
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
    x-on:livewire:navigated.window="currentPath = window.location.pathname; open = false;"
    @scroll.window="scrolled = window.scrollY > 10">
<nav
    :class="{{ $isEspressoRole ? "(scrolled ? 'md:pt-3 md:px-8 lg:px-14' : 'md:pt-0 md:px-0')" : "''" }}"
    class="sticky top-0 z-40 transform-gpu transition-[padding] duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] {{ $isEspressoRole ? 'text-stone-900 dark:text-[#F8F4EE] relative md:overflow-visible' : 'bg-white dark:bg-slate-800 border-b border-gray-200 dark:border-slate-700 shadow-xs' }}">
    <div :class="{{ $isEspressoRole ? "(scrolled ? (dark ? 'bg-[#3a1410]/95 md:bg-[#231510]/90 backdrop-blur-xl md:max-w-7xl md:rounded-[28px] md:px-6 border-b md:border border-[#E5B567]/30 shadow-[0_14px_36px_rgba(0,0,0,0.45)]' : 'bg-[#FFFDF9]/95 md:bg-[#FFFDF9]/92 backdrop-blur-xl md:max-w-7xl md:rounded-[28px] md:px-6 border-b md:border border-amber-900/20 shadow-[0_12px_32px_rgba(28,20,16,0.12)]') : (dark ? 'bg-gradient-to-r from-[#6B1414] via-[#3F1511] to-[#1E130E] md:max-w-full rounded-none border-b border-[#E5B567]/20 shadow-md' : 'bg-gradient-to-r from-[#FFFDF9]/92 via-[#FDF6EB]/92 to-[#F7EBD9]/92 backdrop-blur-md md:max-w-full rounded-none border-b border-amber-900/15 shadow-sm'))" : "''" }}"
        class="w-full mx-auto px-4 sm:px-6 lg:px-8 relative z-10 overflow-hidden md:overflow-visible transition-[max-width,border-radius,padding,background-color,box-shadow,border-color] duration-500 ease-[cubic-bezier(0.22,1,0.36,1)]">
        @if ($isEspressoRole)
            <!-- Ornamen Daun Kopi Emas Tipis di Kanan (fade-out halus saat menyusut jadi pill) -->
            <svg :class="scrolled ? 'opacity-0' : 'opacity-100'"
                class="pointer-events-none absolute right-0 top-0 h-full w-64 text-amber-800/15 dark:text-[#E5B567]/25 hidden sm:block transition-opacity duration-500"
                viewBox="0 0 260 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M180 62C195 44 218 28 248 16M212 31C204 20 205 10 214 4C223 11 224 22 212 31ZM226 24C236 28 246 25 253 16C244 10 233 13 226 24ZM196 44C185 37 181 26 187 16C197 20 202 31 196 44ZM238 40C248 45 256 41 260 32C250 28 242 31 238 40Z" stroke="currentColor" stroke-width="1.15" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="221" cy="36" r="3.5" stroke="currentColor" stroke-width="1.1"/>
                <circle cx="230" cy="43" r="3" stroke="currentColor" stroke-width="1.1"/>
                <circle cx="206" cy="50" r="3.2" stroke="currentColor" stroke-width="1.1"/>
            </svg>
        @endif
        <div class="{{ $isEspressoRole ? 'max-w-7xl mx-auto' : '' }} flex justify-between items-center h-16 md:h-14 gap-3 relative z-10">
            <!-- Left: Brand & Role Navigation -->
            <div class="flex items-center gap-5 min-w-0">
                <a href="{{ route('dashboard') }}" class="shrink-0 flex items-center gap-2.5 group">
                    <img src="{{ asset('images/beekopi-logo.png') }}" alt="Logo Bee Kopi"
                        class="w-9 h-9 rounded-full object-cover shadow-sm {{ $isEspressoRole ? 'ring-1 ring-amber-700/40 dark:ring-[#E5B567]/60' : 'ring-1 ring-black/10 dark:ring-white/15' }} group-hover:scale-105 transition">
                    <div class="leading-tight">
                        <span class="font-heading font-extrabold text-sm tracking-wider block {{ $isEspressoRole ? 'text-stone-900 dark:text-[#F8F4EE]' : 'text-gray-900 dark:text-white' }}">
                            @if ($isEspressoRole)
                                BEEKOPI
                            @else
                                BEE<span class="text-red-600 dark:text-red-400">KOPI</span>
                            @endif
                        </span>
                        <span class="text-[9px] font-bold uppercase tracking-widest block {{ $isEspressoRole ? 'text-red-700 dark:text-[#E5B567]' : 'text-gray-400 dark:text-slate-400' }}">
                            {{ $roleLabel }}
                        </span>
                    </div>
                </a>

                <!-- Desktop Role Links -->
                <div class="hidden md:flex items-center gap-1 overflow-x-auto">
                    @if ($role === 'sales')
                        <div class="flex items-center gap-2.5">
                            <a href="{{ route('sales.kasir') }}" {!! $espressoPill('sales.kasir', 'px-3.5') !!}>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 10a4 4 0 0 1-8 0" />
                                </svg>
                                <span>Kasir POS</span>
                            </a>
                            <a href="{{ route('sales.penerimaan-stok') }}" {!! $espressoPill('sales.penerimaan-stok', 'px-3.5') !!}>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m7.5 4.27 9 5.15" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m3.3 7 8.7 5 8.7-5" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V12" />
                                </svg>
                                <span>Penerimaan Stok</span>
                                @if ($pendingRestockCount > 0)
                                    <span class="ml-0.5 inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full text-[10px] font-bold tabular-nums bg-red-600 text-white">
                                        {{ $pendingRestockCount > 99 ? '99+' : $pendingRestockCount }}
                                    </span>
                                @endif
                            </a>
                            <a href="{{ route('sales.laporan-penutupan') }}" {!! $espressoPill('sales.laporan-penutupan', 'px-3.5') !!}>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <rect width="8" height="4" x="8" y="2" rx="1" ry="1" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 14 2 2 4-4" />
                                </svg>
                                <span>Tutup Shift</span>
                            </a>
                        </div>
                    @endif

                    @if ($role === 'produksi')
                        <div class="flex items-center gap-2.5">
                            <a href="{{ route('produksi.restock-lapak') }}" {!! $espressoPill('produksi.restock-lapak', 'px-3.5') !!}>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0-4-4m4 4-4 4m0 6H4m0 0 4 4m-4-4 4-4" />
                                </svg>
                                <span>Restock Lapak</span>
                            </a>
                            <a href="{{ route('produksi.bahan-baku') }}" {!! $espressoPill('produksi.bahan-baku', 'px-3.5') !!}>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m7.5 4.27 9 5.15" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m3.3 7 8.7 5 8.7-5M12 22V12" />
                                </svg>
                                <span>Bahan Baku</span>
                            </a>
                            <a href="{{ route('produksi.racik-kopi') }}" {!! $espressoPill('produksi.racik-kopi', 'px-3.5') !!}>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 2v7.31" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 9.3V1.99" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 2h7" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 9.3a6.5 6.5 0 1 1-4 0" />
                                </svg>
                                <span>Racik Kopi</span>
                            </a>
                        </div>
                    @endif

                    @if ($role === 'management')
                        <div class="flex items-center gap-2.5">
                            <a href="{{ route('management.analisis-penjualan') }}" {!! $espressoPill('management.analisis-penjualan', 'px-3.5') !!}>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M18 17V9m-5 8V5m-5 12v-3" />
                                </svg>
                                <span>Analisis Trend</span>
                            </a>
                            <a href="{{ route('management.laba-rugi') }}" {!! $espressoPill('management.laba-rugi', 'px-3.5') !!}>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.8 9A2 2 0 0 0 13 8h-2a2 2 0 0 0 0 4h2a2 2 0 0 1 0 4h-2a2 2 0 0 1-1.8-1M12 6v2m0 8v2" />
                                </svg>
                                <span>Laba Rugi</span>
                            </a>
                            <a href="{{ route('management.verifikasi') }}" {!! $espressoPill('management.verifikasi', 'px-3.5') !!}>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Verifikasi Laporan</span>
                            </a>
                            <a href="{{ route('management.alokasi-stok') }}" {!! $espressoPill('management.alokasi-stok', 'px-3.5') !!}>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0-4-4m4 4-4 4m0 6H4m0 0 4 4m-4-4 4-4" />
                                </svg>
                                <span>Alokasi Stok</span>
                            </a>
                        </div>
                    @endif

                    @if ($role === 'admin')
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.dashboard') }}" {!! $espressoPill('admin.dashboard', 'px-3') !!}>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" />
                                </svg>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('admin.users') }}" {!! $espressoPill('admin.users', 'px-3') !!}>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <span>Pengguna</span>
                            </a>
                            <a href="{{ route('admin.lapak') }}" {!! $espressoPill('admin.lapak', 'px-3') !!}>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>Lapak</span>
                            </a>
                            <a href="{{ route('admin.produk') }}" {!! $espressoPill('admin.produk', 'px-3') !!}>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                                <span>Produk</span>
                            </a>
                            <a href="{{ route('admin.bahan-baku') }}" {!! $espressoPill('admin.bahan-baku', 'px-3') !!}>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                                <span>Bahan Baku</span>
                            </a>
                            <a href="{{ route('admin.audit-log') }}" {!! $espressoPill('admin.audit-log', 'px-3') !!}>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                <span>Audit Log</span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right: Theme Toggle & Profile Dropdown (Desktop) -->
            <div class="hidden md:flex items-center gap-2 shrink-0">
                @if ($role === 'sales')
                    <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-stone-300 dark:border-[#E5B567]/30 bg-white/80 dark:bg-black/30 text-xs font-semibold text-stone-800 dark:text-[#F8F4EE]">
                        <span class="w-2 h-2 rounded-full {{ $lapakName ? 'bg-emerald-500 dark:bg-emerald-400' : 'bg-amber-500 dark:bg-amber-400' }}"></span>
                        <span class="max-w-[150px] truncate">{{ $lapakName ?? 'Belum Ada Lapak' }}</span>
                    </div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-emerald-300 dark:border-emerald-400/40 bg-emerald-50 dark:bg-emerald-950/60 text-[11px] font-bold tracking-wide text-emerald-700 dark:text-emerald-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400 animate-pulse"></span>
                        <span>SHIFT AKTIF</span>
                    </div>
                @endif

                <button type="button" @click="toggleTheme()"
                    :title="dark ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap'"
                    class="p-2 rounded-full border border-stone-300 dark:border-[#E5B567]/35 bg-white/85 dark:bg-black/30 text-stone-700 dark:text-[#E5B567] hover:bg-white dark:hover:bg-black/45 hover:scale-105 active:scale-95 transition focus:outline-none">
                    <svg x-show="dark" style="display: none;" class="w-4 h-4 text-[#E5B567]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg x-show="!dark" class="w-4 h-4 text-stone-700 dark:text-[#F8F4EE]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-amber-700/40 dark:border-[#E5B567]/60 bg-red-700 hover:bg-red-800 dark:bg-[#2D2019]/85 dark:hover:bg-[#3B2A21] text-white dark:text-[#F8F4EE] font-heading font-bold text-xs transition focus:outline-none">
                            {{ $initials ?: 'BK' }}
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
                @if ($isEspressoRole)
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border border-stone-300 dark:border-[#E5B567]/30 bg-white/75 dark:bg-black/25 backdrop-blur-sm text-[11px] font-semibold text-stone-800 dark:text-[#F8F4EE] max-w-[140px]">
                        <span class="w-1.5 h-1.5 shrink-0 rounded-full {{ $lapakName ? 'bg-emerald-500 dark:bg-emerald-400' : 'bg-amber-500 dark:bg-amber-400' }}"></span>
                        <span class="truncate">{{ $lapakName ?? 'No Lapak' }}</span>
                    </div>
                @endif

                <button type="button" @click="toggleTheme()"
                    class="p-2 rounded-full border transition focus:outline-none {{ $isEspressoRole ? 'border-stone-300 dark:border-[#E5B567]/35 bg-white/75 dark:bg-black/25 text-stone-700 dark:text-[#E5B567] hover:bg-white dark:hover:bg-black/40' : 'rounded-xl border-gray-200 dark:border-slate-700 bg-stone-100 dark:bg-slate-900 text-gray-700 dark:text-amber-400' }}">
                    <svg x-show="dark" style="display: none;" class="w-4 h-4 {{ $isEspressoRole ? 'text-[#E5B567]' : 'w-5 h-5 text-amber-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg x-show="!dark" class="w-4 h-4 {{ $isEspressoRole ? 'text-stone-700 dark:text-[#F8F4EE]' : 'w-5 h-5 text-gray-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                @if ($isEspressoRole)
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button type="button"
                                class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-[#E5B567]/60 bg-[#2D2019]/80 text-[#F8F4EE] font-heading font-bold text-xs focus:outline-none transition hover:border-[#E5B567]">
                                {{ $initials ?: 'BK' }}
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <div class="px-4 py-2 border-b border-gray-100 dark:border-slate-700">
                                <div class="font-bold text-xs text-gray-800 dark:text-slate-100 truncate">{{ $user->name }}</div>
                                <div class="text-[10px] font-semibold text-gray-500 dark:text-slate-400 truncate">{{ $lapakName ?? $roleLabel }}</div>
                            </div>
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
                @else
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
                @endif
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Drawer (Admin & Management) -->
    @if (!$isEspressoRole)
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
    @endif
</nav>

@if ($role === 'sales')
    <!-- Mobile Sticky Bottom Tab Bar (Sales - 4 Tabs Espresso Crimson) -->
    <div class="fixed bottom-0 inset-x-0 z-50 md:hidden bg-[#FFFDF9]/95 dark:bg-[#1C1410]/95 backdrop-blur-lg border-t border-stone-200 dark:border-[#E5B567]/20 shadow-[0_-6px_24px_rgba(0,0,0,0.35)]">
        <div class="grid grid-cols-4 h-16">
            <a href="{{ route('sales.kasir') }}"
                :class="currentPath === '{{ $navPath('sales.kasir') }}' ? '{{ $tabActive }}' : '{{ $tabIdle }}'"
                class="relative flex flex-col items-center justify-center gap-1 text-[11px] transition">
                <span x-show="currentPath === '{{ $navPath('sales.kasir') }}'" class="absolute top-0 inset-x-3 h-[3px] rounded-b-full bg-[#EF4444]"></span>
                <svg class="w-5 h-5" :class="currentPath === '{{ $navPath('sales.kasir') }}' ? 'text-red-600 dark:text-[#EF4444]' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 10a4 4 0 0 1-8 0" />
                </svg>
                <span>Kasir POS</span>
            </a>

            <a href="{{ route('sales.penerimaan-stok') }}"
                :class="currentPath === '{{ $navPath('sales.penerimaan-stok') }}' ? '{{ $tabActive }}' : '{{ $tabIdle }}'"
                class="relative flex flex-col items-center justify-center gap-1 text-[11px] transition">
                <span x-show="currentPath === '{{ $navPath('sales.penerimaan-stok') }}'" class="absolute top-0 inset-x-3 h-[3px] rounded-b-full bg-[#EF4444]"></span>
                <div class="relative">
                    <svg class="w-5 h-5" :class="currentPath === '{{ $navPath('sales.penerimaan-stok') }}' ? 'text-red-600 dark:text-[#EF4444]' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m7.5 4.27 9 5.15" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="m3.3 7 8.7 5 8.7-5" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V12" />
                    </svg>
                    @if ($pendingRestockCount > 0)
                        <span class="absolute -top-1.5 -right-2.5 inline-flex items-center justify-center min-w-[16px] h-4 px-1 rounded-full text-[9px] font-bold tabular-nums bg-[#B91C1C] text-white ring-2 ring-[#1C1410]">
                            {{ $pendingRestockCount > 99 ? '99+' : $pendingRestockCount }}
                        </span>
                    @endif
                </div>
                <span>Terima Stok</span>
            </a>

            <a href="{{ route('sales.laporan-penutupan') }}"
                :class="currentPath === '{{ $navPath('sales.laporan-penutupan') }}' ? '{{ $tabActive }}' : '{{ $tabIdle }}'"
                class="relative flex flex-col items-center justify-center gap-1 text-[11px] transition">
                <span x-show="currentPath === '{{ $navPath('sales.laporan-penutupan') }}'" class="absolute top-0 inset-x-3 h-[3px] rounded-b-full bg-[#EF4444]"></span>
                <svg class="w-5 h-5" :class="currentPath === '{{ $navPath('sales.laporan-penutupan') }}' ? 'text-red-600 dark:text-[#EF4444]' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <rect width="8" height="4" x="8" y="2" rx="1" ry="1" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 14 2 2 4-4" />
                </svg>
                <span>Tutup Shift</span>
            </a>

            <a href="{{ route('profile.edit') }}"
                :class="currentPath === '{{ $navPath('profile.edit') }}' ? '{{ $tabActive }}' : '{{ $tabIdle }}'"
                class="relative flex flex-col items-center justify-center gap-1 text-[11px] transition">
                <span x-show="currentPath === '{{ $navPath('profile.edit') }}'" class="absolute top-0 inset-x-3 h-[3px] rounded-b-full bg-[#EF4444]"></span>
                <svg class="w-5 h-5" :class="currentPath === '{{ $navPath('profile.edit') }}' ? 'text-red-600 dark:text-[#EF4444]' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 0 0-16 0" />
                </svg>
                <span>Akun</span>
            </a>
        </div>
    </div>
@endif

@if ($role === 'produksi')
    <!-- Mobile Sticky Bottom Tab Bar (Produksi - 4 Tabs Espresso Crimson) -->
    <div class="fixed bottom-0 inset-x-0 z-50 md:hidden bg-[#FFFDF9]/95 dark:bg-[#1C1410]/95 backdrop-blur-lg border-t border-stone-200 dark:border-[#E5B567]/20 shadow-[0_-6px_24px_rgba(0,0,0,0.35)]">
        <div class="grid grid-cols-4 h-16">
            <a href="{{ route('produksi.restock-lapak') }}"
                :class="currentPath === '{{ $navPath('produksi.restock-lapak') }}' ? '{{ $tabActive }}' : '{{ $tabIdle }}'"
                class="relative flex flex-col items-center justify-center gap-1 text-[11px] transition">
                <span x-show="currentPath === '{{ $navPath('produksi.restock-lapak') }}'" class="absolute top-0 inset-x-3 h-[3px] rounded-b-full bg-[#EF4444]"></span>
                <svg class="w-5 h-5" :class="currentPath === '{{ $navPath('produksi.restock-lapak') }}' ? 'text-red-600 dark:text-[#EF4444]' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0-4-4m4 4-4 4m0 6H4m0 0 4 4m-4-4 4-4" />
                </svg>
                <span>Restock</span>
            </a>

            <a href="{{ route('produksi.bahan-baku') }}"
                :class="currentPath === '{{ $navPath('produksi.bahan-baku') }}' ? '{{ $tabActive }}' : '{{ $tabIdle }}'"
                class="relative flex flex-col items-center justify-center gap-1 text-[11px] transition">
                <span x-show="currentPath === '{{ $navPath('produksi.bahan-baku') }}'" class="absolute top-0 inset-x-3 h-[3px] rounded-b-full bg-[#EF4444]"></span>
                <svg class="w-5 h-5" :class="currentPath === '{{ $navPath('produksi.bahan-baku') }}' ? 'text-red-600 dark:text-[#EF4444]' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m7.5 4.27 9 5.15" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="m3.3 7 8.7 5 8.7-5M12 22V12" />
                </svg>
                <span>Bahan Baku</span>
            </a>

            <a href="{{ route('produksi.racik-kopi') }}"
                :class="currentPath === '{{ $navPath('produksi.racik-kopi') }}' ? '{{ $tabActive }}' : '{{ $tabIdle }}'"
                class="relative flex flex-col items-center justify-center gap-1 text-[11px] transition">
                <span x-show="currentPath === '{{ $navPath('produksi.racik-kopi') }}'" class="absolute top-0 inset-x-3 h-[3px] rounded-b-full bg-[#EF4444]"></span>
                <svg class="w-5 h-5" :class="currentPath === '{{ $navPath('produksi.racik-kopi') }}' ? 'text-red-600 dark:text-[#EF4444]' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 2v7.31" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 9.3V1.99" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 2h7" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 9.3a6.5 6.5 0 1 1-4 0" />
                </svg>
                <span>Racik Kopi</span>
            </a>

            <a href="{{ route('profile.edit') }}"
                :class="currentPath === '{{ $navPath('profile.edit') }}' ? '{{ $tabActive }}' : '{{ $tabIdle }}'"
                class="relative flex flex-col items-center justify-center gap-1 text-[11px] transition">
                <span x-show="currentPath === '{{ $navPath('profile.edit') }}'" class="absolute top-0 inset-x-3 h-[3px] rounded-b-full bg-[#EF4444]"></span>
                <svg class="w-5 h-5" :class="currentPath === '{{ $navPath('profile.edit') }}' ? 'text-red-600 dark:text-[#EF4444]' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 0 0-16 0" />
                </svg>
                <span>Akun</span>
            </a>
        </div>
    </div>
@endif

@if ($role === 'management')
    <!-- Mobile Sticky Bottom Tab Bar (Management - 5 Tabs Espresso Crimson) -->
    <div class="fixed bottom-0 inset-x-0 z-50 md:hidden bg-[#FFFDF9]/95 dark:bg-[#1C1410]/95 backdrop-blur-lg border-t border-stone-200 dark:border-[#E5B567]/20 shadow-[0_-6px_24px_rgba(0,0,0,0.35)]">
        <div class="grid grid-cols-5 h-16">
            <a href="{{ route('management.analisis-penjualan') }}"
                :class="currentPath === '{{ $navPath('management.analisis-penjualan') }}' ? '{{ $tabActive }}' : '{{ $tabIdle }}'"
                class="relative flex flex-col items-center justify-center gap-1 text-[10px] transition">
                <span x-show="currentPath === '{{ $navPath('management.analisis-penjualan') }}'" class="absolute top-0 inset-x-2 h-[3px] rounded-b-full bg-[#EF4444]"></span>
                <svg class="w-5 h-5" :class="currentPath === '{{ $navPath('management.analisis-penjualan') }}' ? 'text-red-600 dark:text-[#EF4444]' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M18 17V9m-5 8V5m-5 12v-3" />
                </svg>
                <span>Trend</span>
            </a>

            <a href="{{ route('management.laba-rugi') }}"
                :class="currentPath === '{{ $navPath('management.laba-rugi') }}' ? '{{ $tabActive }}' : '{{ $tabIdle }}'"
                class="relative flex flex-col items-center justify-center gap-1 text-[10px] transition">
                <span x-show="currentPath === '{{ $navPath('management.laba-rugi') }}'" class="absolute top-0 inset-x-2 h-[3px] rounded-b-full bg-[#EF4444]"></span>
                <svg class="w-5 h-5" :class="currentPath === '{{ $navPath('management.laba-rugi') }}' ? 'text-red-600 dark:text-[#EF4444]' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.8 9A2 2 0 0 0 13 8h-2a2 2 0 0 0 0 4h2a2 2 0 0 1 0 4h-2a2 2 0 0 1-1.8-1M12 6v2m0 8v2" />
                </svg>
                <span>Laba Rugi</span>
            </a>

            <a href="{{ route('management.verifikasi') }}"
                :class="currentPath === '{{ $navPath('management.verifikasi') }}' ? '{{ $tabActive }}' : '{{ $tabIdle }}'"
                class="relative flex flex-col items-center justify-center gap-1 text-[10px] transition">
                <span x-show="currentPath === '{{ $navPath('management.verifikasi') }}'" class="absolute top-0 inset-x-2 h-[3px] rounded-b-full bg-[#EF4444]"></span>
                <svg class="w-5 h-5" :class="currentPath === '{{ $navPath('management.verifikasi') }}' ? 'text-red-600 dark:text-[#EF4444]' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Verifikasi</span>
            </a>

            <a href="{{ route('management.alokasi-stok') }}"
                :class="currentPath === '{{ $navPath('management.alokasi-stok') }}' ? '{{ $tabActive }}' : '{{ $tabIdle }}'"
                class="relative flex flex-col items-center justify-center gap-1 text-[10px] transition">
                <span x-show="currentPath === '{{ $navPath('management.alokasi-stok') }}'" class="absolute top-0 inset-x-2 h-[3px] rounded-b-full bg-[#EF4444]"></span>
                <svg class="w-5 h-5" :class="currentPath === '{{ $navPath('management.alokasi-stok') }}' ? 'text-red-600 dark:text-[#EF4444]' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0-4-4m4 4-4 4m0 6H4m0 0 4 4m-4-4 4-4" />
                </svg>
                <span>Alokasi</span>
            </a>

            <a href="{{ route('profile.edit') }}"
                :class="currentPath === '{{ $navPath('profile.edit') }}' ? '{{ $tabActive }}' : '{{ $tabIdle }}'"
                class="relative flex flex-col items-center justify-center gap-1 text-[10px] transition">
                <span x-show="currentPath === '{{ $navPath('profile.edit') }}'" class="absolute top-0 inset-x-2 h-[3px] rounded-b-full bg-[#EF4444]"></span>
                <svg class="w-5 h-5" :class="currentPath === '{{ $navPath('profile.edit') }}' ? 'text-red-600 dark:text-[#EF4444]' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 0 0-16 0" />
                </svg>
                <span>Akun</span>
            </a>
        </div>
    </div>
@endif

@if ($role === 'admin')
    <!-- Mobile Sticky Bottom Tab Bar (Admin - 5 Tabs + Drawer Menu) -->
    <div x-data="{ moreOpen: false }" x-on:livewire:navigated.window="moreOpen = false" class="fixed bottom-0 inset-x-0 z-50 md:hidden">
        <!-- Popover Menu Lainnya (Bahan Baku, Audit Log, Akun) -->
        <div x-show="moreOpen" @click.outside="moreOpen = false" x-transition.duration.150ms style="display: none;"
            class="mx-3 mb-2 p-2 rounded-2xl bg-[#FFFDF9]/95 dark:bg-[#1C1410]/95 backdrop-blur-xl border border-stone-200 dark:border-[#E5B567]/25 shadow-2xl space-y-1">
            <a href="{{ route('admin.bahan-baku') }}"
                :class="currentPath === '{{ $navPath('admin.bahan-baku') }}' ? 'bg-red-50 text-red-700 dark:bg-[#B91C1C]/25 dark:text-[#F8F4EE]' : 'text-stone-700 dark:text-[#C8B9A6] hover:bg-stone-100 dark:hover:bg-[#2D2019]'"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                <svg class="w-4 h-4 shrink-0 text-amber-600 dark:text-[#E5B567]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <span>Master Bahan Baku</span>
            </a>
            <a href="{{ route('admin.audit-log') }}"
                :class="currentPath === '{{ $navPath('admin.audit-log') }}' ? 'bg-red-50 text-red-700 dark:bg-[#B91C1C]/25 dark:text-[#F8F4EE]' : 'text-stone-700 dark:text-[#C8B9A6] hover:bg-stone-100 dark:hover:bg-[#2D2019]'"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                <svg class="w-4 h-4 shrink-0 text-amber-600 dark:text-[#E5B567]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <span>Audit Log Sistem</span>
            </a>
            <a href="{{ route('profile.edit') }}"
                :class="currentPath === '{{ $navPath('profile.edit') }}' ? 'bg-red-50 text-red-700 dark:bg-[#B91C1C]/25 dark:text-[#F8F4EE]' : 'text-stone-700 dark:text-[#C8B9A6] hover:bg-stone-100 dark:hover:bg-[#2D2019]'"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition">
                <svg class="w-4 h-4 shrink-0 text-amber-600 dark:text-[#E5B567]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 0 0-16 0" />
                </svg>
                <span>Profil Akun</span>
            </a>
        </div>

        <div class="bg-[#FFFDF9]/95 dark:bg-[#1C1410]/95 backdrop-blur-lg border-t border-stone-200 dark:border-[#E5B567]/20 shadow-[0_-6px_24px_rgba(0,0,0,0.35)]">
            <div class="grid grid-cols-5 h-16">
                <a href="{{ route('admin.dashboard') }}"
                    :class="currentPath === '{{ $navPath('admin.dashboard') }}' ? '{{ $tabActive }}' : '{{ $tabIdle }}'"
                    class="relative flex flex-col items-center justify-center gap-1 text-[10px] transition">
                    <span x-show="currentPath === '{{ $navPath('admin.dashboard') }}'" class="absolute top-0 inset-x-2 h-[3px] rounded-b-full bg-[#EF4444]"></span>
                    <svg class="w-5 h-5" :class="currentPath === '{{ $navPath('admin.dashboard') }}' ? 'text-red-600 dark:text-[#EF4444]' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.users') }}"
                    :class="currentPath === '{{ $navPath('admin.users') }}' ? '{{ $tabActive }}' : '{{ $tabIdle }}'"
                    class="relative flex flex-col items-center justify-center gap-1 text-[10px] transition">
                    <span x-show="currentPath === '{{ $navPath('admin.users') }}'" class="absolute top-0 inset-x-2 h-[3px] rounded-b-full bg-[#EF4444]"></span>
                    <svg class="w-5 h-5" :class="currentPath === '{{ $navPath('admin.users') }}' ? 'text-red-600 dark:text-[#EF4444]' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>Pengguna</span>
                </a>

                <a href="{{ route('admin.lapak') }}"
                    :class="currentPath === '{{ $navPath('admin.lapak') }}' ? '{{ $tabActive }}' : '{{ $tabIdle }}'"
                    class="relative flex flex-col items-center justify-center gap-1 text-[10px] transition">
                    <span x-show="currentPath === '{{ $navPath('admin.lapak') }}'" class="absolute top-0 inset-x-2 h-[3px] rounded-b-full bg-[#EF4444]"></span>
                    <svg class="w-5 h-5" :class="currentPath === '{{ $navPath('admin.lapak') }}' ? 'text-red-600 dark:text-[#EF4444]' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>Lapak</span>
                </a>

                <a href="{{ route('admin.produk') }}"
                    :class="currentPath === '{{ $navPath('admin.produk') }}' ? '{{ $tabActive }}' : '{{ $tabIdle }}'"
                    class="relative flex flex-col items-center justify-center gap-1 text-[10px] transition">
                    <span x-show="currentPath === '{{ $navPath('admin.produk') }}'" class="absolute top-0 inset-x-2 h-[3px] rounded-b-full bg-[#EF4444]"></span>
                    <svg class="w-5 h-5" :class="currentPath === '{{ $navPath('admin.produk') }}' ? 'text-red-600 dark:text-[#EF4444]' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span>Produk</span>
                </a>

                <button type="button" @click="moreOpen = !moreOpen"
                    :class="['{{ $navPath('admin.bahan-baku') }}', '{{ $navPath('admin.audit-log') }}', '{{ $navPath('profile.edit') }}'].includes(currentPath) ? '{{ $tabActive }}' : '{{ $tabIdle }}'"
                    class="relative flex flex-col items-center justify-center gap-1 text-[10px] transition">
                    <span x-show="['{{ $navPath('admin.bahan-baku') }}', '{{ $navPath('admin.audit-log') }}', '{{ $navPath('profile.edit') }}'].includes(currentPath)" class="absolute top-0 inset-x-2 h-[3px] rounded-b-full bg-[#EF4444]"></span>
                    <svg class="w-5 h-5" :class="['{{ $navPath('admin.bahan-baku') }}', '{{ $navPath('admin.audit-log') }}', '{{ $navPath('profile.edit') }}'].includes(currentPath) ? 'text-red-600 dark:text-[#EF4444]' : ''" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <span>Lainnya</span>
                </button>
            </div>
        </div>
    </div>
@endif
</div>
