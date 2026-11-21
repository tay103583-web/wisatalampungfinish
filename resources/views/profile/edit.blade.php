<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-emerald-700">Akun Wisata Lampung</p>
                <h1 class="mt-2 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Profil &amp; Pengaturan</h1>
                <p class="mt-2 text-sm text-slate-500">Kelola informasi pribadi dan keamanan akun Anda.</p>
            </div>
            <span class="inline-flex w-fit items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-800">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                {{ $user->isAdmin() ? 'Administrator' : 'Pengguna' }}
            </span>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-7 sm:py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-start gap-6 lg:grid-cols-[minmax(15rem,0.75fr)_minmax(0,1.6fr)] lg:gap-8">
                <aside class="space-y-5 lg:sticky lg:top-6">
                    <section class="overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white shadow-sm">
                        <div class="h-24 bg-gradient-to-r from-emerald-500 via-teal-500 to-cyan-600"></div>
                        <div class="px-5 pb-5">
                            <div class="-mt-10 flex h-20 w-20 items-center justify-center rounded-2xl border-4 border-white bg-slate-900 text-3xl font-black text-white shadow-lg">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <h2 class="mt-4 break-words text-xl font-black text-slate-900">{{ $user->name }}</h2>
                            <p class="mt-1 break-all text-sm text-slate-500">{{ $user->email }}</p>
                            <div class="mt-4 inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-800">
                                {{ $user->isAdmin() ? 'Administrator' : 'Pengguna' }}
                            </div>
                        </div>
                    </section>

                    <nav aria-label="Navigasi pengaturan profil" class="rounded-[1.5rem] border border-slate-200 bg-white p-3 shadow-sm">
                        <a href="#profile-information" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-800">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-100 text-emerald-800" aria-hidden="true">01</span>
                            Informasi profil
                        </a>
                        <a href="#password-settings" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-800">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-sky-100 text-sky-800" aria-hidden="true">02</span>
                            Kata sandi
                        </a>
                        <a href="#account-settings" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-slate-700 transition hover:bg-rose-50 hover:text-rose-700">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-rose-100 text-rose-800" aria-hidden="true">03</span>
                            Hapus akun
                        </a>
                    </nav>
                </aside>

                <div class="min-w-0 space-y-6">
                    <div id="profile-information" class="scroll-mt-6 rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                        @include('profile.partials.update-profile-information-form')
                    </div>

                    <div id="password-settings" class="scroll-mt-6 rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                        @include('profile.partials.update-password-form')
                    </div>

                    <div id="account-settings" class="scroll-mt-6 rounded-[1.75rem] border border-rose-200 bg-gradient-to-br from-white to-rose-50/70 p-5 shadow-sm sm:p-7">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
