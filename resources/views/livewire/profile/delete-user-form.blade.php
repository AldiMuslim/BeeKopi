<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component
{
    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => ['required', 'string', 'current_password'],
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<section class="space-y-4">
    <header class="border-b border-stone-200 dark:border-[#E5B567]/20 pb-3">
        <h2 class="font-heading text-sm uppercase tracking-wider font-bold text-rose-600 dark:text-rose-400">
            Hapus Akun
        </h2>

        <p class="mt-1 text-xs text-stone-500 dark:text-stone-400">
            Setelah akun dihapus, seluruh data terkait akun ini akan dihapus secara permanen.
        </p>
    </header>

    <button type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="px-4 py-2 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 text-rose-700 dark:text-rose-300 border border-rose-500/35 font-bold text-xs transition">
        Hapus Akun
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->isNotEmpty()" focusable>
        <form wire:submit="deleteUser" class="p-6 espresso-card rounded-2xl">

            <h2 class="font-heading text-base font-bold text-stone-900 dark:text-[#F8F4EE]">
                Yakin ingin menghapus akun ini?
            </h2>

            <p class="mt-1 text-xs text-stone-500 dark:text-stone-400">
                Masukkan kata sandi Anda untuk mengonfirmasi penghapusan akun secara permanen.
            </p>

            <div class="mt-4">
                <label for="password" class="sr-only">Kata Sandi</label>

                <input
                    wire:model="password"
                    id="password"
                    name="password"
                    type="password"
                    class="w-full px-3.5 py-2.5 rounded-xl text-xs sm:text-sm border border-stone-200 dark:!border-[#E5B567]/25 bg-white dark:!bg-[#140E0B] text-stone-900 dark:text-[#F8F4EE]"
                    placeholder="Kata Sandi"
                />

                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>

            <div class="mt-5 flex justify-end gap-2">
                <button type="button" x-on:click="$dispatch('close')"
                    class="px-4 py-2 rounded-xl espresso-subcard text-stone-700 dark:text-stone-300 font-bold text-xs">
                    Batal
                </button>

                <button type="submit"
                    class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs transition">
                    Ya, Hapus Akun
                </button>
            </div>
        </form>
    </x-modal>
</section>
