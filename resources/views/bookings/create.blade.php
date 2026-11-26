<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.25em] text-emerald-700">Pemesanan Tiket</p>
            <h1 class="mt-2 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Pesan tiket wisata</h1>
            <p class="mt-2 text-sm text-slate-500">Pilih tanggal kunjungan dan jumlah tiket yang Anda perlukan.</p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-7 sm:py-10">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <a href="{{ route('destination', $destination->slug) }}" class="mb-5 inline-flex items-center gap-2 text-sm font-semibold text-slate-600 transition hover:text-emerald-700">
                <span aria-hidden="true">←</span> Kembali ke detail wisata
            </a>

            <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">
                <section class="overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white shadow-sm">
                    <div class="relative h-56 bg-slate-200 sm:h-72">
                        @if ($destination->gambar)
                            <img
                                src="{{ filter_var($destination->gambar, FILTER_VALIDATE_URL) ? $destination->gambar : asset('storage/' . ltrim($destination->gambar, '/')) }}"
                                alt="{{ $destination->nama }}"
                                class="h-full w-full object-cover"
                            >
                        @endif
                        <span class="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1.5 text-xs font-bold text-emerald-800 shadow-sm">
                            {{ $destination->kategori }}
                        </span>
                    </div>
                    <div class="p-5 sm:p-6">
                        <p class="text-sm font-medium text-slate-500">Destinasi pilihan Anda</p>
                        <h2 class="mt-1 text-2xl font-black text-slate-900">{{ $destination->nama }}</h2>
                        <p class="mt-2 text-sm text-slate-500">📍 {{ $destination->lokasi }}</p>
                        <p class="mt-4 text-sm leading-6 text-slate-600">{{ $destination->deskripsi }}</p>

                        <div class="mt-5 flex items-center justify-between gap-4 rounded-2xl bg-emerald-50 px-4 py-3">
                            <span class="text-sm font-semibold text-emerald-900">Harga per tiket</span>
                            <strong class="text-lg font-black text-emerald-800">Rp {{ number_format($unitPrice, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </section>

                <section class="rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                    <div class="mb-6">
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-700">Detail pesanan</p>
                        <h2 class="mt-2 text-xl font-black text-slate-900">Lengkapi pemesanan</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Pilih pembayaran digital melalui QRIS atau e-wallet, atau tunai saat tiba di lokasi.</p>
                    </div>

                    @if (session('success'))
                        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    @error('price')
                        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">{{ $message }}</div>
                    @enderror

                    @if ($unitPrice < 1)
                        <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm leading-6 text-amber-900">
                            Harga tiket destinasi ini belum valid, jadi pemesanan belum dapat dilakukan. Silakan hubungi admin.
                        </div>
                    @else
                        <form
                            method="POST"
                            action="{{ route('bookings.store', $destination->slug) }}"
                            x-data="{ quantity: {{ (int) old('quantity', 1) }}, unitPrice: {{ $unitPrice }} }"
                            class="space-y-5"
                        >
                            @csrf

                            <div>
                                <label for="visit_date" class="block text-sm font-semibold text-slate-700">Tanggal kunjungan</label>
                                <input
                                    id="visit_date"
                                    name="visit_date"
                                    type="date"
                                    min="{{ now()->toDateString() }}"
                                    value="{{ old('visit_date') }}"
                                    required
                                    class="mt-1.5 block w-full rounded-xl border-slate-200 bg-slate-50 text-slate-800 shadow-sm transition focus:border-emerald-500 focus:bg-white focus:ring-emerald-500"
                                >
                                @error('visit_date')
                                    <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="quantity" class="block text-sm font-semibold text-slate-700">Jumlah tiket</label>
                                <input
                                    id="quantity"
                                    name="quantity"
                                    type="number"
                                    min="1"
                                    max="{{ $maxTickets }}"
                                    value="{{ old('quantity', 1) }}"
                                    x-model.number="quantity"
                                    required
                                    class="mt-1.5 block w-full rounded-xl border-slate-200 bg-slate-50 text-slate-800 shadow-sm transition focus:border-emerald-500 focus:bg-white focus:ring-emerald-500"
                                >
                                <p class="mt-1.5 text-xs text-slate-500">Maksimal {{ $maxTickets }} tiket dalam satu pesanan.</p>
                                @error('quantity')
                                    <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <fieldset>
                                <legend class="text-sm font-semibold text-slate-700">Metode pembayaran</legend>
                                <div class="mt-2 grid gap-3 sm:grid-cols-2">
                                    <label class="cursor-pointer rounded-2xl border border-slate-200 bg-slate-50 p-4 transition has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50">
                                        <div class="flex items-start gap-3">
                                            <input type="radio" name="payment_method" value="qris" checked class="mt-1 border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                            <div>
                                                <strong class="block text-sm text-slate-900">QRIS / E-Wallet</strong>
                                                <span class="mt-1 block text-xs leading-5 text-slate-500">Pilih metode yang tersedia di checkout Midtrans, termasuk QRIS dan e-wallet yang aktif.</span>
                                            </div>
                                        </div>
                                    </label>
                                    <label class="cursor-pointer rounded-2xl border border-slate-200 bg-slate-50 p-4 transition has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50">
                                        <div class="flex items-start gap-3">
                                            <input type="radio" name="payment_method" value="cash" {{ old('payment_method') === 'cash' ? 'checked' : '' }} class="mt-1 border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                            <div>
                                                <strong class="block text-sm text-slate-900">Bayar Tunai di Lokasi</strong>
                                                <span class="mt-1 block text-xs leading-5 text-slate-500">Pesanan dikonfirmasi otomatis; bayar saat tiba.</span>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                @error('payment_method')
                                    <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </fieldset>

                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex items-center justify-between gap-4 text-sm text-slate-600">
                                    <span>Harga per tiket</span>
                                    <span>Rp {{ number_format($unitPrice, 0, ',', '.') }}</span>
                                </div>
                                <div class="mt-3 flex items-center justify-between gap-4 border-t border-slate-200 pt-3">
                                    <strong class="text-sm font-bold text-slate-900">Total pembayaran</strong>
                                    <strong class="text-lg font-black text-emerald-700" x-text="new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(Math.max(0, Number(quantity) || 0) * unitPrice)">Rp {{ number_format($unitPrice * (int) old('quantity', 1), 0, ',', '.') }}</strong>
                                </div>
                            </div>

                            <div class="rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm leading-6 text-sky-900">
                                Pembayaran QRIS/e-wallet dikonfirmasi otomatis oleh Midtrans setelah pembayaran berhasil. Untuk tunai, pembayaran dilakukan saat tiba di lokasi.
                            </div>

                            <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-emerald-600 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                                Kirim pemesanan
                            </button>
                        </form>
                    @endif
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
