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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer data-navigate-once></script>

    <!-- Script Anti-Flicker Dark Mode & Handler Global -->
    <script>
        (function() {
            const applyTheme = () => {
                const savedTheme = localStorage.getItem('beekopi_theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                const isDark = savedTheme === 'dark' || (!savedTheme && prefersDark);

                document.documentElement.classList.toggle('dark', isDark);

                if (window.Chart) {
                    window.Chart.defaults.color = isDark ? '#94a3b8' : '#64748b';
                    window.Chart.defaults.borderColor = isDark ? 'rgba(148, 163, 184, 0.12)' :
                        'rgba(226, 232, 240, 0.8)';
                }
            };

            applyTheme();

            window.toggleBeeKopiTheme = function() {
                const isCurrentlyDark = document.documentElement.classList.contains('dark');
                const nextTheme = isCurrentlyDark ? 'light' : 'dark';
                localStorage.setItem('beekopi_theme', nextTheme);
                applyTheme();
                window.dispatchEvent(new CustomEvent('theme-changed', {
                    detail: {
                        dark: !isCurrentlyDark
                    }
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

<body class="font-sans antialiased bg-gray-100 dark:bg-slate-900 text-gray-900 dark:text-slate-100">
    <!-- Top Progress Bar (Hanya saat berpindah halaman, bukan saat mengetik/input) -->
    <div id="livewire-top-progress"
        class="fixed top-0 left-0 right-0 h-0.5 bg-red-600 z-[9999] origin-left scale-x-0 opacity-0 transition-transform duration-200 pointer-events-none">
    </div>
    <script>
        (function() {
            const getBar = () => document.getElementById('livewire-top-progress');
            document.addEventListener('livewire:navigating', () => {
                const bar = getBar();
                if (!bar) return;
                bar.classList.remove('opacity-0', 'scale-x-0', 'scale-x-100');
                bar.classList.add('opacity-100', 'scale-x-75');
            });
            document.addEventListener('livewire:navigated', () => {
                const bar = getBar();
                if (!bar) return;
                bar.classList.remove('scale-x-75');
                bar.classList.add('scale-x-100');
                setTimeout(() => {
                    bar.classList.remove('opacity-100', 'scale-x-100');
                    bar.classList.add('opacity-0', 'scale-x-0');
                }, 180);
            });
        })();
    </script>

    <!-- Global Toast Notification Container -->
    <div x-data="{
            toasts: [],
            add(detail) {
                const id = Date.now() + Math.random();
                const type = detail?.type || 'success';
                const message = detail?.message || '';
                if (!message) return;
                this.toasts.push({ id, type, message });
                setTimeout(() => this.remove(id), 4500);
            },
            remove(id) {
                this.toasts = this.toasts.filter(t => t.id !== id);
            }
        }"
        @toast.window="add($event.detail)"
        class="fixed top-4 right-4 z-[9999] flex flex-col gap-2.5 w-[calc(100vw-2rem)] max-w-sm pointer-events-none">
        <template x-for="t in toasts" :key="t.id">
            <div x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="pointer-events-auto flex items-start gap-3 p-3.5 rounded-xl shadow-xl border text-xs font-medium"
                :class="t.type === 'error'
                    ? 'bg-rose-50 dark:bg-rose-950 border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200'
                    : (t.type === 'warning'
                        ? 'bg-amber-50 dark:bg-amber-950 border-amber-200 dark:border-amber-800 text-amber-800 dark:text-amber-200'
                        : 'bg-emerald-50 dark:bg-emerald-950 border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200')">
                <div class="shrink-0 mt-0.5">
                    <template x-if="t.type === 'error'">
                        <svg class="w-4 h-4 text-rose-600 dark:text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </template>
                    <template x-if="t.type !== 'error'">
                        <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </template>
                </div>
                <p class="flex-1 leading-relaxed" x-text="t.message"></p>
                <button type="button" @click="remove(t.id)" class="shrink-0 opacity-60 hover:opacity-100 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </template>
    </div>

    <div class="min-h-screen bg-transparent">
        <livewire:layout.navigation />

        <!-- Page Heading -->
        @if (isset($header))
            <header class="bg-white dark:bg-slate-800 shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main class="{{ in_array(Auth::user()?->role?->nama, ['sales', 'produksi', 'management', 'admin']) ? 'pb-28 md:pb-0' : '' }}">
            {{ $slot }}
        </main>
    </div>
</body>

</html>
