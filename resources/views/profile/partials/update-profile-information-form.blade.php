<section class="space-y-6">
    <header>
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-700">Data akun</p>
        <h2 class="mt-2 text-xl font-black text-slate-900">
            {{ __('Informasi Profil') }}
        </h2>

        <p class="mt-2 text-sm leading-6 text-slate-500">
            {{ __('Perbarui nama dan alamat email yang digunakan pada akun Anda.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Nama')" class="text-slate-700" />
            <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full rounded-xl border-slate-200 bg-slate-50 text-slate-800 shadow-sm transition focus:border-emerald-500 focus:bg-white focus:ring-emerald-500" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" class="text-slate-700" />
            <x-text-input id="email" name="email" type="email" class="mt-1.5 block w-full rounded-xl border-slate-200 bg-slate-50 text-slate-800 shadow-sm transition focus:border-emerald-500 focus:bg-white focus:ring-emerald-500" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="mt-3 text-sm text-amber-800">
                        {{ __('Alamat email Anda belum diverifikasi.') }}

                        <button form="send-verification" class="mt-1 rounded-md text-sm font-semibold text-emerald-800 underline hover:text-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                            {{ __('Kirim ulang email verifikasi') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-semibold text-emerald-700">
                            {{ __('Tautan verifikasi baru telah dikirim ke email Anda.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button class="rounded-xl bg-emerald-600 px-5 py-3 text-xs tracking-normal shadow-md shadow-emerald-600/20 hover:bg-emerald-700 focus:bg-emerald-700 focus:ring-emerald-500 active:bg-emerald-800">{{ __('Simpan perubahan') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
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
