<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.25em] text-emerald-700">Pembayaran QRIS / E-Wallet</p>
            <h1 class="mt-2 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Selesaikan pembayaran</h1>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-7 sm:py-10">
        <div class="mx-auto max-w-xl px-4 sm:px-6">
            <section class="rounded-[1.75rem] border border-slate-200 bg-white p-5 text-center shadow-sm sm:p-7">
                <p class="text-sm font-medium text-slate-500">Pesanan</p>
                <h2 class="mt-1 text-xl font-black text-slate-900">{{ $booking->wisata_nama }}</h2>
                <p class="mt-2 text-sm text-slate-500">{{ $booking->code }}</p>

                @if ($booking->status === \App\Models\Booking::STATUS_CANCELLED)
                    <div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 p-5 text-left">
                        @if ($booking->payment_status === \App\Models\Booking::PAYMENT_PAID)
                            <h3 class="font-black text-rose-900">Pembayaran masuk setelah pesanan dibatalkan</h3>
                            <p class="mt-2 text-sm leading-6 text-rose-800">Tiket tetap tidak aktif. Hubungi pengelola situs untuk tindak lanjut pengembalian dana.</p>
                        @else
                            <h3 class="font-black text-rose-900">Pesanan ini sudah dibatalkan</h3>
                            <p class="mt-2 text-sm leading-6 text-rose-800">Selesaikan pembayaran hanya untuk pesanan yang masih aktif.</p>
                        @endif
                    </div>
                @elseif ($booking->payment_status === \App\Models\Booking::PAYMENT_PAID)
                    <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
                        <h3 class="font-black text-emerald-900">Pembayaran berhasil</h3>
                        <p class="mt-2 text-sm text-emerald-800">Tiket sudah dikonfirmasi otomatis.</p>
                        <a href="{{ route('bookings.index') }}" class="mt-4 inline-flex rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white">
                            Lihat tiket
                        </a>
                    </div>
                @elseif ($booking->payment_status === \App\Models\Booking::PAYMENT_FAILED)
                    <div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 p-5">
                        <h3 class="font-black text-rose-900">Pembayaran belum berhasil</h3>
                        <p class="mt-2 text-sm text-rose-800">Silakan buat pesanan baru atau hubungi admin jika pembayaran Anda sudah terpotong.</p>
                    </div>
                @elseif ($booking->payment_url)
                    <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-5 text-left">
                        <h3 class="font-black text-emerald-900">Pilih metode pembayaran</h3>
                        <p class="mt-2 text-sm leading-6 text-emerald-800">
                            Di checkout Midtrans, pilih QRIS atau e-wallet yang tersedia pada akun merchant.
                        </p>
                        <a href="{{ $booking->payment_url }}" target="_blank" rel="noopener" class="mt-4 inline-flex w-full justify-center rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-emerald-700">
                            Lanjut ke pembayaran Midtrans
                        </a>
                    </div>
                @elseif (! config('services.midtrans.server_key'))
                    <div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-left">
                        <h3 class="font-black text-amber-900">Pembayaran digital belum dikonfigurasi</h3>
                        <p class="mt-2 text-sm leading-6 text-amber-800">
                            MIDTRANS_SERVER_KEY belum diatur pada file `.env`. Isi dengan Server Key dari dashboard Midtrans, lalu jalankan `php artisan config:clear`.
                        </p>
                        <a href="{{ route('bookings.index') }}" class="mt-4 inline-flex rounded-xl border border-amber-300 bg-white px-4 py-2.5 text-sm font-bold text-amber-900">
                            Lihat pesanan
                        </a>
                    </div>
                @else
                    <div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 p-5 text-left">
                        <h3 class="font-black text-rose-900">Halaman pembayaran belum bisa dibuat</h3>
                        <p class="mt-2 text-sm leading-6 text-rose-800">Periksa konfigurasi dan koneksi Midtrans, lalu coba muat ulang halaman ini. Jika masalah berlanjut, hubungi admin.</p>
                        <a href="{{ route('bookings.payment', $booking) }}" class="mt-4 inline-flex rounded-xl border border-rose-300 bg-white px-4 py-2.5 text-sm font-bold text-rose-900">
                            Coba lagi
                        </a>
                    </div>
                @endif

                <div class="mt-6 rounded-2xl bg-slate-900 p-4 text-left text-white">
                    <div class="flex items-center justify-between gap-4 text-sm">
                        <span class="text-slate-300">Total pembayaran</span>
                        <strong class="text-lg">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
                    </div>
                    <div class="mt-2 flex items-center justify-between gap-4 text-xs">
                        <span class="text-slate-300">Tanggal kunjungan</span>
                        <strong>{{ $booking->visit_date->format('d/m/Y') }}</strong>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
