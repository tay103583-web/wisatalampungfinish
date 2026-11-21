<section class="space-y-6">
    <header>
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-rose-700">Zona berisiko</p>
        <h2 class="mt-2 text-xl font-black text-slate-900">
            {{ __('Hapus Akun') }}
        </h2>

        <p class="mt-2 text-sm leading-6 text-slate-600">
            {{ __('Penghapusan akun bersifat permanen. Pastikan Anda tidak lagi membutuhkan akun ini sebelum melanjutkan.') }}
        </p>
    </header>

    <x-danger-button
        class="rounded-xl px-5 py-3 text-xs tracking-normal shadow-sm focus:ring-offset-2"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >{{ __('Hapus akun') }}</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-5 sm:p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-slate-900">
                {{ __('Yakin ingin menghapus akun?') }}
            </h2>

            <p class="mt-2 text-sm leading-6 text-slate-600">
                {{ __('Akun dan data Anda akan dihapus secara permanen. Masukkan kata sandi untuk mengonfirmasi tindakan ini.') }}
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="{{ __('Kata sandi') }}" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1.5 block w-full rounded-xl border-slate-200 bg-slate-50 text-slate-800 shadow-sm focus:border-rose-500 focus:ring-rose-500"
                    placeholder="{{ __('Masukkan kata sandi') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button class="rounded-xl px-4 py-2.5 text-xs tracking-normal" x-on:click="$dispatch('close')">
                    {{ __('Batal') }}
                </x-secondary-button>

                <x-danger-button class="ms-3 rounded-xl px-4 py-2.5 text-xs tracking-normal">
                    {{ __('Ya, hapus akun') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
