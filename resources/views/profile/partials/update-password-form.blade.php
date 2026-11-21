<section class="space-y-6">
    <header>
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-sky-700">Keamanan</p>
        <h2 class="mt-2 text-xl font-black text-slate-900">
            {{ __('Perbarui Kata Sandi') }}
        </h2>

        <p class="mt-2 text-sm leading-6 text-slate-500">
            {{ __('Gunakan kata sandi yang kuat dan unik untuk menjaga keamanan akun Anda.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="__('Kata Sandi Saat Ini')" class="text-slate-700" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1.5 block w-full rounded-xl border-slate-200 bg-slate-50 text-slate-800 shadow-sm transition focus:border-emerald-500 focus:bg-white focus:ring-emerald-500" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('Kata Sandi Baru')" class="text-slate-700" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1.5 block w-full rounded-xl border-slate-200 bg-slate-50 text-slate-800 shadow-sm transition focus:border-emerald-500 focus:bg-white focus:ring-emerald-500" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Konfirmasi Kata Sandi Baru')" class="text-slate-700" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1.5 block w-full rounded-xl border-slate-200 bg-slate-50 text-slate-800 shadow-sm transition focus:border-emerald-500 focus:bg-white focus:ring-emerald-500" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button class="rounded-xl bg-emerald-600 px-5 py-3 text-xs tracking-normal shadow-md shadow-emerald-600/20 hover:bg-emerald-700 focus:bg-emerald-700 focus:ring-emerald-500 active:bg-emerald-800">{{ __('Simpan kata sandi') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-medium text-emerald-700"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
