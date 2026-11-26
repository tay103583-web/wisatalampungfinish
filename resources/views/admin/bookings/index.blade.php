<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Tiket</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="min-h-screen bg-[radial-gradient(circle_at_top,_rgba(16,185,129,0.18),transparent_40%),linear-gradient(180deg,#f8fafc_0%,#e2e8f0_100%)]">
        <nav class="border-b border-slate-200 bg-slate-900 text-white shadow-lg shadow-slate-900/20">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-300">Administrator</p>
                    <h1 class="mt-1 text-lg font-black sm:text-xl">Pesanan Tiket</h1>
                </div>
                <div class="flex items-center gap-2 text-xs sm:gap-4 sm:text-sm">
                    <a href="{{ route('admin.dashboard') }}" class="rounded-full border border-white/20 px-3 py-2 font-medium text-slate-200 transition hover:border-emerald-300 hover:text-emerald-200">Dashboard</a>
                    <a href="{{ route('wisata.index') }}" class="hidden rounded-full border border-white/20 px-3 py-2 font-medium text-slate-200 transition hover:border-emerald-300 hover:text-emerald-200 sm:inline-flex">Kelola Wisata</a>
                </div>
            </div>
        </nav>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10">
            <div class="mb-7">
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-emerald-700">Reservasi</p>
                <h2 class="mt-2 text-3xl font-black text-slate-900">Daftar Pesanan Tiket</h2>
                <p class="mt-2 text-sm text-slate-600">Cari pesanan dan saring berdasarkan status, pembayaran, atau pemesan.</p>
            </div>

            <form method="GET" action="{{ route('admin.bookings.index') }}" class="mb-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-5">
                <label class="sr-only" for="booking-search">Cari pesanan</label>
                <input
                    id="booking-search"
                    name="search"
                    type="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Kode, wisata, nama, email"
                    class="rounded-xl border-slate-200 text-sm"
                >
                <label class="sr-only" for="booking-status">Status pesanan</label>
                <select id="booking-status" name="status" class="rounded-xl border-slate-200 text-sm">
                    <option value="">Semua status pesanan</option>
                    <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Menunggu pembayaran</option>
                    <option value="confirmed" @selected(($filters['status'] ?? '') === 'confirmed')>Terkonfirmasi</option>
                    <option value="cancelled" @selected(($filters['status'] ?? '') === 'cancelled')>Dibatalkan</option>
                </select>
                <label class="sr-only" for="payment-status">Status pembayaran</label>
                <select id="payment-status" name="payment_status" class="rounded-xl border-slate-200 text-sm">
                    <option value="">Semua status pembayaran</option>
                    <option value="pending" @selected(($filters['payment_status'] ?? '') === 'pending')>Menunggu pembayaran</option>
                    <option value="unpaid" @selected(($filters['payment_status'] ?? '') === 'unpaid')>Belum dibayar</option>
                    <option value="paid" @selected(($filters['payment_status'] ?? '') === 'paid')>Lunas</option>
                    <option value="failed" @selected(($filters['payment_status'] ?? '') === 'failed')>Gagal</option>
                </select>
                <label class="sr-only" for="payment-method">Metode pembayaran</label>
                <select id="payment-method" name="payment_method" class="rounded-xl border-slate-200 text-sm">
                    <option value="">Semua metode</option>
                    <option value="qris" @selected(($filters['payment_method'] ?? '') === 'qris')>QRIS / E-Wallet</option>
                    <option value="cash" @selected(($filters['payment_method'] ?? '') === 'cash')>Tunai di lokasi</option>
                </select>
                <div class="flex gap-2 sm:col-span-2 lg:col-span-5">
                    <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-700">Terapkan filter</button>
                    <a href="{{ route('admin.bookings.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
                </div>
            </form>

            @if (session('success'))
                <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->has('status'))
                <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-800">
                    {{ $errors->first('status') }}
                </div>
            @endif

            <div class="space-y-4">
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
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-lg font-black text-slate-900">{{ $booking->wisata_nama }}</h3>
                                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $statusStyle }}">{{ $statusLabel }}</span>
                                </div>
                                <p class="mt-1 text-sm text-slate-500">Kode: <span class="font-bold text-slate-700">{{ $booking->code }}</span></p>
                                <div class="mt-4 grid gap-3 text-sm sm:grid-cols-2 xl:grid-cols-4">
                                    <div><p class="text-xs font-semibold uppercase text-slate-500">Pemesan</p><p class="mt-1 font-semibold text-slate-800">{{ $booking->user?->name ?? 'Akun dihapus' }}</p></div>
                                    <div><p class="text-xs font-semibold uppercase text-slate-500">Email</p><p class="mt-1 break-all font-medium text-slate-700">{{ $booking->user?->email ?? '—' }}</p></div>
                                    <div><p class="text-xs font-semibold uppercase text-slate-500">Tanggal kunjungan</p><p class="mt-1 font-semibold text-slate-800">{{ $booking->visit_date->format('d/m/Y') }}</p></div>
                                    <div><p class="text-xs font-semibold uppercase text-slate-500">Jumlah / total</p><p class="mt-1 font-semibold text-slate-800">{{ $booking->quantity }} tiket · Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p></div>
                                    <div><p class="text-xs font-semibold uppercase text-slate-500">Pembayaran</p><p class="mt-1 font-semibold text-slate-800">{{ $booking->payment_method === 'qris' ? 'QRIS / E-Wallet' : 'Tunai di lokasi' }} · {{ $booking->payment_status }}</p></div>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-[1.75rem] border border-dashed border-slate-300 bg-white px-6 py-14 text-center shadow-sm">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-2xl" aria-hidden="true">🎟️</div>
                        <h3 class="mt-4 text-xl font-black text-slate-900">Belum ada pesanan</h3>
                        <p class="mt-2 text-sm text-slate-500">Pesanan tiket dari pengguna akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>

            @if ($bookings->hasPages())
                <div class="mt-6">{{ $bookings->links() }}</div>
            @endif
        </main>
    </div>
</body>
</html>
