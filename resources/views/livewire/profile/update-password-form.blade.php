<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Volt\Component;

new class extends Component {
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Update the password for the currently authenticated user.
     */
    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'current_password' => ['required', 'string', 'current_password'],
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ]);
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        $this->dispatch('password-updated');
    }
}; ?>

<section>
    <header class="border-b border-stone-200 dark:border-[#E5B567]/20 pb-3">
        <h2 class="font-heading text-sm uppercase tracking-wider font-bold text-[#B91C1C] dark:text-[#E5B567]">
            Ubah Kata Sandi
        </h2>

        <p class="mt-1 text-xs text-stone-500 dark:text-stone-400">
            Gunakan kata sandi yang kuat agar akun tetap aman.
        </p>
    </header>

    <form wire:submit="updatePassword" class="mt-5 space-y-4">
        <div>
            <label for="update_password_current_password" class="block text-xs font-bold text-stone-700 dark:text-stone-300 mb-1">Kata Sandi Saat Ini</label>
            <input wire:model="current_password" id="update_password_current_password" name="current_password"
                type="password" autocomplete="current-password"
                class="w-full px-3.5 py-2.5 rounded-xl text-xs sm:text-sm border border-stone-200 dark:!border-[#E5B567]/25 bg-white dark:!bg-[#140E0B] text-stone-900 dark:text-[#F8F4EE] focus:ring-2 focus:ring-[#B91C1C]" />
            <x-input-error :messages="$errors->get('current_password')" class="mt-1.5" />
        </div>

        <div>
            <label for="update_password_password" class="block text-xs font-bold text-stone-700 dark:text-stone-300 mb-1">Kata Sandi Baru</label>
            <input wire:model="password" id="update_password_password" name="password" type="password"
                autocomplete="new-password"
                class="w-full px-3.5 py-2.5 rounded-xl text-xs sm:text-sm border border-stone-200 dark:!border-[#E5B567]/25 bg-white dark:!bg-[#140E0B] text-stone-900 dark:text-[#F8F4EE] focus:ring-2 focus:ring-[#B91C1C]" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-xs font-bold text-stone-700 dark:text-stone-300 mb-1">Konfirmasi Kata Sandi Baru</label>
            <input wire:model="password_confirmation" id="update_password_password_confirmation"
                name="password_confirmation" type="password" autocomplete="new-password"
                class="w-full px-3.5 py-2.5 rounded-xl text-xs sm:text-sm border border-stone-200 dark:!border-[#E5B567]/25 bg-white dark:!bg-[#140E0B] text-stone-900 dark:text-[#F8F4EE] focus:ring-2 focus:ring-[#B91C1C]" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <div class="flex items-center gap-3 pt-1">
            <button type="submit"
                class="px-5 py-2.5 espresso-btn-crimson text-white font-heading font-bold text-xs rounded-xl transition">
                Perbarui Kata Sandi
            </button>

            <x-action-message class="text-xs font-semibold text-emerald-600 dark:text-emerald-400" on="password-updated">
                Tersimpan.
            </x-action-message>
        </div>
    </form>
</section>
