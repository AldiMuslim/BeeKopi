<x-app-layout>
    @php
        $user = Auth::user();
        $roleLabel = $user?->role?->label ?? ucfirst($user?->role?->nama ?? 'User');
        $lapakName = $user?->lapak?->nama_lapak ?? null;
        $initials = collect(explode(' ', trim($user->name ?? 'BK')))
            ->filter()
            ->take(2)
            ->map(fn($part) => strtoupper(substr($part, 0, 1)))
            ->implode('');
    @endphp

    <div class="p-3.5 sm:p-6 min-h-screen">
        <div class="max-w-3xl mx-auto space-y-5">

            <!-- Account Hero Card -->
            <div class="espresso-card rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-full border-2 border-[#E5B567]/60 bg-[#2D2019] text-[#F8F4EE] font-heading font-bold text-base flex items-center justify-center shrink-0">
                        {{ $initials ?: 'SL' }}
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h1 class="font-heading text-lg sm:text-xl font-bold text-stone-900 dark:text-[#F8F4EE] truncate">
                                {{ $user->name }}
                            </h1>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border border-[#E5B567]/40 bg-[#E5B567]/15 text-stone-800 dark:text-[#E5B567]">
                                {{ $roleLabel }}
                            </span>
                        </div>
                        <p class="text-xs text-stone-500 dark:text-stone-400 truncate mt-0.5">
                            {{ $user->email }}
                            @if ($lapakName)
                                <span class="mx-1">•</span>
                                <span class="text-emerald-600 dark:text-emerald-400 font-semibold">{{ $lapakName }}</span>
                            @endif
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit"
                        class="w-full sm:w-auto px-4 py-2 rounded-xl border border-rose-500/35 bg-rose-500/15 hover:bg-rose-500/25 text-rose-700 dark:text-rose-300 font-bold text-xs transition inline-flex items-center justify-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" x2="9" y1="12" y2="12" />
                        </svg>
                        Keluar (Logout)
                    </button>
                </form>
            </div>

            <!-- Informasi Profil -->
            <div class="espresso-card p-4 sm:p-6 rounded-2xl">
                <div class="max-w-xl">
                    <livewire:profile.update-profile-information-form />
                </div>
            </div>

            <!-- Ubah Kata Sandi -->
            <div class="espresso-card p-4 sm:p-6 rounded-2xl">
                <div class="max-w-xl">
                    <livewire:profile.update-password-form />
                </div>
            </div>

            <!-- Hapus Akun -->
            <div class="espresso-card p-4 sm:p-6 rounded-2xl">
                <div class="max-w-xl">
                    <livewire:profile.delete-user-form />
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
