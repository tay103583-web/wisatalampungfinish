<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 via-teal-500 to-cyan-500 text-white shadow-lg shadow-emerald-500/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6.75A2.75 2.75 0 016.75 4h10.5A2.75 2.75 0 0120 6.75v10.5A2.75 2.75 0 0117.25 20H6.75A2.75 2.75 0 014 17.25V6.75zm3.5 1.5h9m-9 4h9m-9 4h6" />
                    </svg>
                </div>
                <h2 class="text-2xl font-black leading-tight tracking-tight text-slate-800">
                    {{ __('Dashboard Admin') }}
                </h2>
            </div>
            <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-bold uppercase tracking-[0.2em] text-emerald-700">
                Live
            </span>
        </div>
    </x-slot>

    <div class="dashboard-shell bg-[#edf6f4] py-6 sm:py-8">
        <div class="mx-auto w-full max-w-[1220px] px-4 sm:px-6 lg:px-8">
            <div class="glass-panel relative mb-6 overflow-hidden rounded-[1.75rem] border border-white/40 bg-slate-900 shadow-[0_25px_60px_-20px_rgba(15,23,42,0.9)] sm:mb-8 sm:rounded-[2rem]">
                <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80'); filter: brightness(0.55);"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-slate-900 via-slate-900/80 to-emerald-900/50"></div>

                <div class="relative grid min-w-0 gap-6 p-5 sm:p-6 md:grid-cols-[minmax(0,1.5fr)_minmax(16rem,0.9fr)] md:p-8 lg:p-9">
                    <div class="flex flex-col justify-center text-white">
                        <p class="mb-3 text-xs font-bold uppercase tracking-[0.35em] text-emerald-300">Wisata Lampung</p>
                        <h3 class="text-2xl font-black leading-tight sm:text-3xl lg:text-4xl">Kelola destinasi favoritmu dengan tampilan yang lebih hidup.</h3>
                        <p class="mt-4 max-w-xl text-sm text-slate-200 sm:text-base">Pantau data wisata, kategori, dan status sistem secara cepat dengan dashboard yang lebih modern dan estetik.</p>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ route('wisata.index') }}" class="inline-flex items-center justify-center rounded-full bg-emerald-500 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-500/30 transition hover:bg-emerald-400">
                                Admin Wisata
                            </a>
                            <a href="{{ url('/') }}" class="inline-flex items-center justify-center rounded-full border border-white/30 bg-white/10 px-5 py-3 text-sm font-bold text-white backdrop-blur-sm transition hover:bg-white/15">
                                Lihat Website
                            </a>
                        </div>
                    </div>

                    <div class="flex min-w-0 items-center justify-center">
                        <div class="w-full max-w-sm overflow-hidden rounded-[1.8rem] border border-white/20 bg-white/10 p-2 shadow-2xl backdrop-blur-md">
                            <img src="https://images.unsplash.com/photo-1527631746610-bca00a040d60?auto=format&fit=crop&w=900&q=80" alt="Destinasi wisata Lampung" class="h-52 w-full rounded-[1.3rem] object-cover sm:h-60 md:h-64">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:mb-8 lg:grid-cols-4 lg:gap-5">
                <div class="min-w-0 rounded-[1.5rem] bg-gradient-to-br from-emerald-500 via-teal-600 to-emerald-700 p-4 text-white shadow-[0_20px_50px_-15px_rgba(16,185,129,0.4)] sm:p-5">
                    <p class="text-[0.7rem] font-bold uppercase tracking-[0.28em] text-emerald-100">Total Wisata</p>
                    <h3 class="mt-3 text-3xl font-black tracking-tight sm:mt-4 sm:text-4xl">{{ \App\Models\Wisata::count() }}</h3>
                    <p class="mt-2 text-sm text-emerald-50">data destinasi aktif</p>
                </div>

                <div class="min-w-0 rounded-[1.5rem] bg-gradient-to-br from-amber-400 via-orange-500 to-red-500 p-4 text-white shadow-[0_20px_50px_-15px_rgba(249,115,22,0.4)] sm:p-5">
                    <p class="text-[0.7rem] font-bold uppercase tracking-[0.28em] text-amber-50">Kategori</p>
                    <h3 class="mt-3 text-3xl font-black tracking-tight sm:mt-4 sm:text-4xl">{{ \App\Models\Wisata::distinct('kategori')->count('kategori') }}</h3>
                    <p class="mt-2 text-sm text-amber-50">jenis wisata</p>
                </div>

                <div class="min-w-0 rounded-[1.5rem] bg-gradient-to-br from-sky-500 via-indigo-600 to-blue-700 p-4 text-white shadow-[0_20px_50px_-15px_rgba(59,130,246,0.4)] sm:p-5">
                    <p class="text-[0.7rem] font-bold uppercase tracking-[0.28em] text-sky-100">Review</p>
                    <h3 class="mt-3 text-3xl font-black tracking-tight sm:mt-4 sm:text-4xl">4.9</h3>
                    <p class="mt-2 text-sm text-sky-100">rating rata-rata</p>
                </div>

                <div class="min-w-0 rounded-[1.5rem] bg-indigo-800 bg-gradient-to-br from-violet-700 via-purple-800 to-indigo-900 p-4 text-white shadow-[0_20px_50px_-15px_rgba(79,70,229,0.45)] sm:p-5">
                    <p class="text-[0.7rem] font-bold uppercase tracking-[0.28em] text-violet-100">Status</p>
                    <h3 class="mt-3 text-3xl font-black tracking-tight text-white sm:mt-4 sm:text-4xl">Aktif</h3>
                    <p class="mt-2 text-sm font-medium text-violet-50">sistem berjalan normal</p>
                </div>
            </div>

            <div class="grid min-w-0 gap-5 lg:grid-cols-[minmax(0,1.2fr)_minmax(18rem,0.8fr)] lg:gap-6">
                <div class="min-w-0 rounded-[1.75rem] border border-slate-200 bg-white p-4 shadow-[0_18px_40px_-20px_rgba(15,23,42,0.25)] sm:p-5">
                    <div class="mb-5 flex items-center justify-between gap-4">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-emerald-600">Management</p>
                            <h3 class="mt-2 text-2xl font-black text-slate-800">Daftar wisata</h3>
                        </div>
                        <a href="{{ route('wisata.index') }}" class="rounded-full border border-slate-200 px-3 py-2 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-600">Kelola</a>
                    </div>

                    <div class="space-y-3">
                        @foreach (\App\Models\Wisata::latest()->take(4)->get() as $item)
                            <div class="flex min-w-0 items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-3 sm:gap-4">
                                <img src="{{ filter_var($item->gambar, FILTER_VALIDATE_URL) ? $item->gambar : asset('storage/' . ltrim($item->gambar, '/')) }}" alt="{{ $item->nama }}" class="h-14 w-14 shrink-0 rounded-xl object-cover sm:h-16 sm:w-16 sm:rounded-2xl" />
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <h4 class="min-w-0 break-words text-sm font-black text-slate-800 sm:text-base">{{ $item->nama }}</h4>
                                        <span class="rounded-full bg-emerald-100 px-2 py-1 text-[10px] font-bold uppercase tracking-[0.12em] text-emerald-700">{{ $item->kategori }}</span>
                                    </div>
                                    <div class="mt-2 flex flex-wrap items-center justify-between gap-x-3 gap-y-1 text-sm text-slate-500">
                                        <span>📍 {{ $item->lokasi }}</span>
                                        <span class="font-bold text-emerald-700">Rp {{ number_format($item->harga_tiket, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="rounded-[1.75rem] border border-slate-200 bg-white p-4 shadow-[0_18px_40px_-20px_rgba(15,23,42,0.25)] sm:p-5">
                        <p class="text-[10px] font-bold uppercase tracking-[0.24em] text-amber-500">Analytics</p>
                        <h4 class="mt-2 text-xl font-black text-slate-800">Kinerja bulan ini</h4>

                        <div class="mt-5 space-y-4">
                            <div>
                                <div class="mb-2 flex items-center justify-between text-sm font-semibold text-slate-600">
                                    <span>Pengunjung</span>
                                    <span>82%</span>
                                </div>
                                <div class="h-2.5 rounded-full bg-slate-200">
                                    <div class="h-2.5 w-[82%] rounded-full bg-gradient-to-r from-emerald-500 to-teal-500"></div>
                                </div>
                            </div>

                            <div>
                                <div class="mb-2 flex items-center justify-between text-sm font-semibold text-slate-600">
                                    <span>Booking</span>
                                    <span>68%</span>
                                </div>
                                <div class="h-2.5 rounded-full bg-slate-200">
                                    <div class="h-2.5 w-[68%] rounded-full bg-gradient-to-r from-amber-400 to-orange-500"></div>
                                </div>
                            </div>

                            <div>
                                <div class="mb-2 flex items-center justify-between text-sm font-semibold text-slate-600">
                                    <span>Komposisi kategori</span>
                                    <span>74%</span>
                                </div>
                                <div class="h-2.5 rounded-full bg-slate-200">
                                    <div class="h-2.5 w-[74%] rounded-full bg-gradient-to-r from-sky-500 to-blue-600"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-[1.75rem] border border-slate-200 bg-gradient-to-br from-slate-900 via-slate-800 to-emerald-900 p-4 text-white shadow-[0_16px_32px_-20px_rgba(15,23,42,0.7)] sm:p-5">
                        <p class="text-[10px] font-bold uppercase tracking-[0.24em] text-emerald-200">Quick action</p>
                        <h4 class="mt-2 text-xl font-black">Tindakan cepat</h4>

                        <div class="mt-5 space-y-3">
                            <a href="{{ route('admin.bookings.index') }}" class="flex items-center justify-between rounded-2xl bg-white/10 px-3 py-2 text-sm font-semibold text-white">
                                <span>Kelola pesanan tiket</span>
                                <span>→</span>
                            </a>
                            <a href="{{ route('wisata.index') }}" class="flex items-center justify-between rounded-2xl bg-white/10 px-3 py-2 text-sm font-semibold text-white">
                                <span>Tambah wisata baru</span>
                                <span>→</span>
                            </a>
                            <a href="{{ url('/') }}" class="flex items-center justify-between rounded-2xl bg-white/10 px-3 py-2 text-sm font-semibold text-white">
                                <span>Preview website</span>
                                <span>→</span>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="flex items-center justify-between rounded-2xl bg-white/10 px-3 py-2 text-sm font-semibold text-white">
                                <span>Profil admin</span>
                                <span>→</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-5 rounded-[1.75rem] border border-slate-200 bg-gradient-to-r from-slate-50 via-white to-emerald-50 p-5 shadow-[0_18px_40px_-20px_rgba(15,23,42,0.25)] ring-1 ring-slate-100 sm:mt-6 sm:rounded-[2rem] sm:p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between sm:gap-5">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.25em] text-emerald-600">Management</p>
                        <h3 class="mt-2 text-2xl font-black text-slate-800 sm:text-3xl">Kelola destinasi</h3>
                        <p class="mt-3 max-w-2xl text-sm text-slate-600 sm:text-base">Tambah, ubah, dan hapus data wisata Lampung dengan cepat, rapi, dan lebih terstruktur.</p>
                    </div>
                    <a href="{{ route('wisata.index') }}" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-emerald-500 to-teal-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-500/25 transition hover:scale-[1.02] hover:from-emerald-400 hover:to-teal-500">
                        Ke Admin Wisata
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
