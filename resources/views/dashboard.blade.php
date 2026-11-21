
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-emerald-700">Wisata Lampung</p>
                <h1 class="mt-1 text-2xl font-bold text-slate-900">Dashboard Pengguna</h1>
                <p class="mt-1 text-sm text-slate-500">Temukan inspirasi perjalanan dan destinasi menarik di Lampung.</p>
            </div>
            <a href="{{ route('home') }}" class="rounded-xl bg-emerald-700 px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-emerald-800">
                Jelajahi Website →
            </a>
        </div>
    </x-slot>

    @php
        $totalDestinasi = $wisata->count();
        $kategoriCount = $wisata->pluck('kategori')->filter()->unique()->count();
        $featured = $wisata->first();

        $imageUrl = function ($gambar) {
            if (!$gambar) {
                return 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1400&q=85';
            }

            return filter_var($gambar, FILTER_VALIDATE_URL)
                ? $gambar
                : asset('storage/' . ltrim($gambar, '/'));
        };
    @endphp

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            <!-- HERO -->
            <section class="relative isolate overflow-hidden rounded-3xl bg-slate-900 shadow-xl">
                <div class="absolute inset-0 -z-10">
                    <img
                        src="{{ $featured ? $imageUrl($featured->gambar) : 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1600&q=85' }}"
                        alt="Pemandangan wisata"
                        class="h-full w-full object-cover opacity-35"
                    >
                    <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-900/85 to-emerald-950/55"></div>
                </div>

                <div class="grid gap-8 px-6 py-10 sm:px-9 lg:grid-cols-[1.35fr_0.65fr] lg:items-end">
                    <div class="max-w-2xl">
                        <span class="rounded-full border border-white/20 bg-white/10 px-3 py-2 text-xs font-semibold text-emerald-100">
                            ● Jelajahi Keindahan Lampung
                        </span>

                        <h2 class="mt-5 text-3xl font-bold leading-tight text-white sm:text-4xl">
                            Halo, {{ Auth::user()->name }}!
                            <span class="block text-emerald-300">Mau menjelajah ke mana hari ini?</span>
                        </h2>

                        <p class="mt-4 text-sm leading-6 text-slate-200 sm:text-base">
                            Temukan pantai, alam, budaya, dan berbagai tempat menarik di Provinsi Lampung.
                        </p>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="#daftar-destinasi" class="rounded-xl bg-emerald-500 px-5 py-3 text-sm font-bold text-slate-950 hover:bg-emerald-400">
                                Lihat Destinasi
                            </a>

                            <a href="{{ route('profile.edit') }}" class="rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white hover:bg-white/20">
                                Kelola Profil
                            </a>
                            <a href="{{ route('bookings.index') }}" class="rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white hover:bg-white/20">
                                Pesanan Saya
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-2xl border border-white/15 bg-white/10 p-4">
                            <p class="text-xs text-slate-200">Destinasi tersedia</p>
                            <p class="mt-2 text-3xl font-bold text-white">{{ $totalDestinasi }}</p>
                            <p class="mt-1 text-xs text-emerald-200">Pilihan wisata</p>
                        </div>

                        <div class="rounded-2xl border border-white/15 bg-white/10 p-4">
                            <p class="text-xs text-slate-200">Kategori wisata</p>
                            <p class="mt-2 text-3xl font-bold text-white">{{ $kategoriCount }}</p>
                            <p class="mt-1 text-xs text-emerald-200">Jenis pengalaman</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- INFORMASI -->
            <section class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <div class="flex items-start gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-xl">📍</div>
                    <div>
                        <h3 class="font-semibold text-slate-900">Banyak Pilihan Lokasi</h3>
                        <p class="mt-1.5 text-sm leading-6 text-slate-500">Jelajahi destinasi dari berbagai daerah di Lampung.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-xl">🗺️</div>
                    <div>
                        <h3 class="font-semibold text-slate-900">Informasi Wisata</h3>
                        <p class="mt-1.5 text-sm leading-6 text-slate-500">Lihat kategori, lokasi, harga, dan deskripsi wisata.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:col-span-2 lg:col-span-1">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-xl">☀️</div>
                    <div>
                        <h3 class="font-semibold text-slate-900">Rencanakan Perjalanan</h3>
                        <p class="mt-1.5 text-sm leading-6 text-slate-500">Pilih tempat sesuai minat dan anggaran perjalananmu.</p>
                    </div>
                </div>
            </section>

            <!-- DAFTAR DESTINASI -->
            <section id="daftar-destinasi"
                class="scroll-mt-8 space-y-6"
                x-data="{ keyword: '', category: 'Semua' }">

                <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-700">Rekomendasi Tempat</p>
                        <h2 class="mt-2 text-2xl font-bold text-slate-900">Jelajahi Destinasi Wisata</h2>
                        <p class="mt-2 text-sm text-slate-500">Pilih destinasi yang menarik untuk kamu kunjungi.</p>
                    </div>

                    <div class="w-full md:max-w-xs">
                        <input
                            type="search"
                            x-model="keyword"
                            placeholder="Cari nama atau lokasi..."
                            class="w-full rounded-xl border border-slate-200 bg-white py-3 px-4 text-sm shadow-sm transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200"
                        >
                    </div>
                </div>

                @if ($wisata->isNotEmpty())

                    <!-- FILTER KATEGORI -->
                    <div class="flex flex-wrap gap-2.5">
                        <button
                            type="button"
                            @click="category = 'Semua'"
                            :class="category === 'Semua' ? 'bg-emerald-700 text-white' : 'bg-white text-slate-600 border border-slate-200'"
                            class="rounded-full px-4 py-2 text-xs font-semibold">
                            Semua
                        </button>

                        @foreach ($wisata->pluck('kategori')->filter()->unique()->values() as $kategori)
                            <button
                                type="button"
                                @click="category = @js($kategori)"
                                :class="category === @js($kategori) ? 'bg-emerald-700 text-white' : 'bg-white text-slate-600 border border-slate-200'"
                                class="rounded-full px-4 py-2 text-xs font-semibold">
                                {{ $kategori }}
                            </button>
                        @endforeach
                    </div>

                    <!-- KARTU DESTINASI -->
                    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($wisata as $item)
                            <article
                                x-show="(category === 'Semua' || category === @js($item->kategori)) && (keyword.trim() === '' || @js(strtolower($item->nama . ' ' . $item->lokasi . ' ' . $item->kategori)).includes(keyword.toLowerCase()))"
                                x-transition.opacity
                                class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">

                                <a href="{{ route('destination', $item->slug) }}" class="block">
                                    <div class="relative h-52 overflow-hidden bg-slate-100">
                                        <img
                                            src="{{ $imageUrl($item->gambar) }}"
                                            alt="{{ $item->nama }}"
                                            loading="lazy"
                                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                        >

                                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/55 to-transparent"></div>

                                        <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-xs font-bold text-emerald-800">
                                            {{ $item->kategori }}
                                        </span>

                                        <span class="absolute bottom-4 left-4 text-xs font-medium text-white">
                                            📍 {{ $item->lokasi }}
                                        </span>
                                    </div>

                                    <div class="p-5">
                                        <div class="flex items-start justify-between gap-3">
                                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-emerald-700">
                                                {{ $item->nama }}
                                            </h3>

                                            <span class="shrink-0 rounded-lg bg-emerald-50 px-2.5 py-1.5 text-xs font-bold text-emerald-800">
                                                Rp {{ number_format($item->harga_tiket, 0, ',', '.') }}
                                            </span>
                                        </div>

                                        <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-500">
                                            {{ $item->deskripsi }}
                                        </p>

                                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                                            <span class="text-xs font-semibold text-slate-500">Lihat detail destinasi</span>
                                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-50 text-emerald-700 group-hover:bg-emerald-700 group-hover:text-white">
                                                →
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            </article>
                        @endforeach
                    </div>

                    <p
                        x-show="!Array.from($el.parentElement.querySelectorAll('article')).some(card => card.style.display !== 'none')"
                        x-cloak
                        class="rounded-xl bg-white p-6 text-center text-sm text-slate-500">
                        Destinasi tidak ditemukan. Coba kata kunci atau kategori lain.
                    </p>

                @else
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                        <div class="text-4xl">🏝️</div>
                        <h3 class="mt-4 text-lg font-bold text-slate-900">Belum Ada Destinasi Wisata</h3>
                        <p class="mt-1 text-sm text-slate-500">Destinasi yang ditambahkan oleh admin akan tampil di halaman ini.</p>
                    </div>
                @endif
            </section>

            <!-- PENUTUP -->
            <section class="mt-2 flex flex-col gap-4 rounded-2xl border border-emerald-100 bg-emerald-50 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="font-semibold text-emerald-950">Siap menemukan pengalaman baru?</p>
                    <p class="mt-1.5 text-sm text-emerald-800">Kunjungi halaman utama untuk melihat informasi lengkap Wisata Lampung.</p>
                </div>

                <a href="{{ route('home') }}" class="rounded-xl border border-emerald-200 bg-white px-4 py-2.5 text-center text-sm font-semibold text-emerald-800 hover:bg-emerald-100">
                    Kembali ke Halaman Utama
                </a>
            </section>

        </div>
    </div>
</x-app-layout>
