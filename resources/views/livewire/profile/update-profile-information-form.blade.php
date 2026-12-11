<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new class extends Component
{
    public string $name = '';
    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function sendVerification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section>
    <header class="border-b border-stone-200 dark:border-[#E5B567]/20 pb-3">
        <h2 class="font-heading text-sm uppercase tracking-wider font-bold text-[#B91C1C] dark:text-[#E5B567]">
            Informasi Profil
        </h2>

        <p class="mt-1 text-xs text-stone-500 dark:text-stone-400">
            Perbarui nama tampilan dan alamat email akun Anda.
        </p>
    </header>

    <form wire:submit="updateProfileInformation" class="mt-5 space-y-4">
        <div>
            <label for="name" class="block text-xs font-bold text-stone-700 dark:text-stone-300 mb-1">Nama Lengkap</label>
            <input wire:model="name" id="name" name="name" type="text" required autofocus autocomplete="name"
                class="w-full px-3.5 py-2.5 rounded-xl text-xs sm:text-sm border border-stone-200 dark:!border-[#E5B567]/25 bg-white dark:!bg-[#140E0B] text-stone-900 dark:text-[#F8F4EE] focus:ring-2 focus:ring-[#B91C1C]" />
            <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="block text-xs font-bold text-stone-700 dark:text-stone-300 mb-1">Email</label>
            <input wire:model="email" id="email" name="email" type="email" required autocomplete="username"
                class="w-full px-3.5 py-2.5 rounded-xl text-xs sm:text-sm border border-stone-200 dark:!border-[#E5B567]/25 bg-white dark:!bg-[#140E0B] text-stone-900 dark:text-[#F8F4EE] focus:ring-2 focus:ring-[#B91C1C]" />
            <x-input-error class="mt-1.5" :messages="$errors->get('email')" />

            @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                <div>
                    <p class="text-xs mt-2 text-stone-700 dark:text-stone-300">
                        Email Anda belum terverifikasi.

                        <button wire:click.prevent="sendVerification" class="underline text-xs text-[#B91C1C] dark:text-[#E5B567] hover:opacity-80 rounded-md focus:outline-none">
                            Klik di sini untuk kirim ulang email verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-xs text-emerald-600 dark:text-emerald-400">
                            Link verifikasi baru telah dikirim ke alamat email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-3 pt-1">
            <button type="submit"
                class="px-5 py-2.5 espresso-btn-crimson text-white font-heading font-bold text-xs rounded-xl transition">
                Simpan Perubahan
            </button>

            <x-action-message class="text-xs font-semibold text-emerald-600 dark:text-emerald-400" on="profile-updated">
                Tersimpan.
            </x-action-message>
        </div>
    </form>
</section>
