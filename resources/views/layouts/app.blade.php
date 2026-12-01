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
    <!-- Top Progress Bar Livewire Ringan -->
    <div id="livewire-top-progress"
        class="fixed top-0 left-0 right-0 h-0.5 bg-red-600 z-[9999] origin-left scale-x-0 opacity-0 transition-transform duration-200 pointer-events-none">
    </div>
    <script>
        document.addEventListener('livewire:init', () => {
            const bar = document.getElementById('livewire-top-progress');
            if (!bar || !window.Livewire) return;
            let active = 0;
            Livewire.hook('request', ({ respond, fail }) => {
                active++;
                bar.classList.remove('opacity-0', 'scale-x-0');
                bar.classList.add('opacity-100', 'scale-x-75');
                const finish = () => {
                    active = Math.max(0, active - 1);
                    if (active === 0) {
                        bar.classList.remove('scale-x-75');
                        bar.classList.add('scale-x-100');
                        setTimeout(() => {
                            if (active === 0) {
                                bar.classList.remove('opacity-100', 'scale-x-100');
                                bar.classList.add('opacity-0', 'scale-x-0');
                            }
                        }, 180);
                    }
                };
                respond(finish);
                fail(finish);
            });
        });
    </script>

    <div class="min-h-screen bg-gray-100 dark:bg-slate-900">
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
        <main>
            {{ $slot }}
        </main>
    </div>
</body>

</html>
