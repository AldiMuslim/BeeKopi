<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Bee Kopi') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/beekopi-logo.png') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#c81010">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="BEEKOPI">
    <link rel="apple-touch-icon" href="{{ asset('images/pwa-192.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Script Anti-Flicker Dark Mode -->
    <script>
        (function() {
            const applyTheme = () => {
                const savedTheme = localStorage.getItem('beekopi_theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                const isDark = savedTheme === 'dark' || (!savedTheme && prefersDark);
                document.documentElement.classList.toggle('dark', isDark);
            };
            applyTheme();
            window.toggleBeeKopiTheme = function() {
                const isCurrentlyDark = document.documentElement.classList.contains('dark');
                localStorage.setItem('beekopi_theme', isCurrentlyDark ? 'light' : 'dark');
                applyTheme();
                window.dispatchEvent(new CustomEvent('theme-changed', {
                    detail: { dark: !isCurrentlyDark }
                }));
            };
            document.addEventListener('livewire:navigated', applyTheme);

            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js').catch(() => {});
                });
            }
        })();
    </script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-gray-900 dark:text-slate-100">
    <div x-data="{
        dark: document.documentElement.classList.contains('dark'),
        toggleTheme() {
            if (window.toggleBeeKopiTheme) {
                window.toggleBeeKopiTheme();
            }
        }
    }" @theme-changed.window="dark = $event.detail.dark"
        class="min-h-screen flex flex-col justify-center items-center px-4 py-8 bg-transparent relative">

        <!-- Tombol Toggle Tema -->
        <button type="button" @click="toggleTheme()"
            :title="dark ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap'"
            class="absolute top-4 right-4 p-2.5 rounded-xl bg-white dark:bg-slate-800 border border-stone-200 dark:border-slate-700 text-gray-600 dark:text-red-400 shadow-sm hover:scale-105 active:scale-95 transition">
            <svg x-show="dark" style="display: none;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <svg x-show="!dark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
        </button>

        <!-- Split-Card Container -->
        <div class="w-full max-w-4xl grid grid-cols-1 lg:grid-cols-12 bg-white dark:bg-slate-800 border border-stone-200/80 dark:border-slate-700 shadow-xl shadow-stone-300/40 dark:shadow-none rounded-3xl overflow-hidden">

            <!-- Left Panel: Bee Kopi Crimson Showcase -->
            <div class="lg:col-span-5 bg-gradient-to-br from-[#c81010] via-[#991b1b] to-stone-950 text-white p-7 sm:p-8 flex flex-col justify-between gap-6 relative overflow-hidden">
                <!-- Aksen Pola Geometris Ringan -->
                <div class="pointer-events-none absolute -top-16 -right-16 w-48 h-48 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-20 -left-16 w-56 h-56 rounded-full border border-white/10"></div>
                <div class="space-y-4 relative z-10">
                    <a href="/" wire:navigate class="inline-flex items-center gap-3 group">
                        <img src="{{ asset('images/beekopi-logo.png') }}" alt="Logo Bee Kopi"
                            class="w-12 h-12 rounded-full object-cover shadow-lg ring-2 ring-white/40 group-hover:scale-105 transition">
                        <span class="text-xl font-black tracking-wider text-white">
                            BEEKOPI
                        </span>
                    </a>

                    <div class="space-y-2 pt-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/15 border border-white/25 text-white text-[10px] font-bold uppercase tracking-wider">
                            <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                            POS &amp; ERP Terpadu
                        </span>
                        <h2 class="text-xl sm:text-2xl font-extrabold leading-snug">
                            Racik, Distribusi, dan Pantau Setiap Cup dalam Satu Sistem.
                        </h2>
                        <p class="text-xs text-red-100/85 leading-relaxed">
                            Terintegrasi dari stok bahan baku gudang pusat hingga kasir armada lapak harian.
                        </p>
                    </div>
                </div>

                <div class="hidden lg:grid grid-cols-1 gap-2 text-[11px] text-red-50/90 pt-4 border-t border-white/15">
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 rounded-md bg-white/15 flex items-center justify-center text-white font-bold">1</span>
                        <span>Produksi Batch &amp; Kontrol Bahan Baku</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 rounded-md bg-white/15 flex items-center justify-center text-white font-bold">2</span>
                        <span>Kasir POS Lapak &amp; Tutup Shift</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 rounded-md bg-white/15 flex items-center justify-center text-white font-bold">3</span>
                        <span>Verifikasi Setoran, Laba Rugi &amp; Audit</span>
                    </div>
                </div>
            </div>

            <!-- Right Panel: Login Form -->
            <div class="lg:col-span-7 p-6 sm:p-9 flex flex-col justify-center">
                {{ $slot }}
            </div>
        </div>

        <p class="mt-5 text-[11px] text-gray-500 dark:text-slate-500">
            &copy; {{ date('Y') }} Bee Kopi. Cepat, Ringan &amp; Terintegrasi.
        </p>
    </div>
</body>

</html>
