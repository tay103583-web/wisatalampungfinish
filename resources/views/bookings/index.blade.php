<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-emerald-700">Akun Wisata Lampung</p>
                <h1 class="mt-2 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Pesanan Saya</h1>
                <p class="mt-2 text-sm text-slate-500">Lihat status dan detail tiket yang sudah Anda pesan.</p>
            </div>
            <a href="{{ route('home') }}#wisata" class="inline-flex w-fit items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-700">
                Cari destinasi
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-7 sm:py-10">
        <div class="mx-auto max-w-5xl space-y-5 px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->has('booking'))
                <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm font-semibold text-rose-800">
                    {{ $errors->first('booking') }}
                </div>
            @endif

            @forelse ($bookings as $booking)
                @php
                    $statusStyle = match (true) {
                        $booking->status === \App\Models\Booking::STATUS_CONFIRMED => 'bg-emerald-100 text-emerald-800',
                        $booking->status === \App\Models\Booking::STATUS_CANCELLED,
                        $booking->payment_status === \App\Models\Booking::PAYMENT_FAILED => 'bg-rose-100 text-rose-800',
                        default => 'bg-amber-100 text-amber-800',
                    };
                    $statusLabel = match (true) {
                        $booking->status === \App\Models\Booking::STATUS_CONFIRMED => 'Tiket aktif',
                        $booking->status === \App\Models\Booking::STATUS_CANCELLED => 'Dibatalkan',
                        $booking->payment_status === \App\Models\Booking::PAYMENT_FAILED => 'Pembayaran gagal',
                        default => 'Menunggu pembayaran',
                    };
                @endphp

                <article class="rounded-[1.5rem] border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-xl font-black text-slate-900">{{ $booking->wisata_nama }}</h2>
                                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $statusStyle }}">{{ $statusLabel }}</span>
                            </div>
                            <p class="mt-2 text-sm text-slate-500">Kode pesanan <span class="font-bold text-slate-700">{{ $booking->code }}</span></p>
                        </div>
                        <p class="text-xs font-medium text-slate-500">Dibuat {{ $booking->created_at->format('d/m/Y H:i') }}</p>
                    </div>

                    <div class="mt-5 grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal kunjungan</p>
                            <p class="mt-1 font-bold text-slate-800">{{ $booking->visit_date->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Jumlah tiket</p>
                            <p class="mt-1 font-bold text-slate-800">{{ $booking->quantity }} tiket</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total</p>
                            <p class="mt-1 font-black text-emerald-700">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    @if ($booking->status === \App\Models\Booking::STATUS_CANCELLED)
                        <p class="mt-4 rounded-xl bg-rose-50 px-4 py-3 text-sm leading-6 text-rose-900">
                            @if ($booking->payment_status === \App\Models\Booking::PAYMENT_PAID)
                                Pembayaran diterima setelah pesanan dibatalkan. Hubungi pengelola situs untuk tindak lanjut pengembalian dana.
                            @else
                                Pesanan ini sudah dibatalkan dan tidak lagi berlaku.
                            @endif
                        </p>
                    @elseif ($booking->payment_method === \App\Models\Booking::METHOD_CASH)
                        <p class="mt-4 rounded-xl bg-amber-50 px-4 py-3 text-sm leading-6 text-amber-900">
                            Pesanan aktif untuk kunjungan ini. Pembayaran tunai dilakukan saat tiba di lokasi.
                        </p>
                    @elseif ($booking->payment_status === \App\Models\Booking::PAYMENT_PAID)
                        <p class="mt-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm leading-6 text-emerald-900">
                            Pembayaran QRIS/e-wallet berhasil. Tunjukkan kode pesanan saat tiba di lokasi.
                        </p>
                    @elseif ($booking->payment_status === \App\Models\Booking::PAYMENT_PENDING)
                        <a href="{{ route('bookings.payment', $booking) }}" class="mt-4 inline-flex rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white">
                            Lanjutkan pembayaran
                        </a>
                    @elseif ($booking->payment_status === \App\Models\Booking::PAYMENT_FAILED)
                        <p class="mt-4 rounded-xl bg-rose-50 px-4 py-3 text-sm leading-6 text-rose-900">
                            Pembayaran gagal atau kedaluwarsa. Pesanan belum aktif; batalkan pesanan ini jika ingin membuat pesanan baru.
                        </p>
                    @endif

                    @if ($booking->status !== \App\Models\Booking::STATUS_CANCELLED
                        && $booking->payment_status !== \App\Models\Booking::PAYMENT_PAID)
                        <form
                            method="POST"
                            action="{{ route('bookings.cancel', $booking) }}"
                            class="mt-4"
                            onsubmit="return confirm('Batalkan pesanan {{ $booking->code }}?')"
                        >
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="inline-flex rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-bold text-rose-700 transition hover:bg-rose-100">
                                Batalkan pesanan
                            </button>
                        </form>
                    @endif
                </article>
            @empty
                <div class="rounded-[1.75rem] border border-dashed border-slate-300 bg-white px-6 py-14 text-center shadow-sm">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-2xl" aria-hidden="true">🎟️</div>
                    <h2 class="mt-4 text-xl font-black text-slate-900">Belum ada pesanan tiket</h2>
                    <p class="mt-2 text-sm text-slate-500">Pesanan yang Anda buat akan muncul di halaman ini.</p>
                    <a href="{{ route('home') }}#wisata" class="mt-5 inline-flex rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-700">
                        Jelajahi destinasi
                    </a>
                </div>
            @endforelse

            @if ($bookings->hasPages())
                <div>{{ $bookings->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
