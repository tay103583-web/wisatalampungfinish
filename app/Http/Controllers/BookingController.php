<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Wisata;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    private const MAX_TICKETS_PER_BOOKING = 10;

    public function create(Wisata $wisata): View
    {
        return view('bookings.create', [
            'destination' => $wisata,
            'unitPrice' => $wisata->harga_tiket,
            'maxTickets' => self::MAX_TICKETS_PER_BOOKING,
        ]);
    }

    public function store(Request $request, Wisata $wisata): RedirectResponse
    {
        $validated = $request->validate([
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'quantity' => ['required', 'integer', 'min:1', 'max:'.self::MAX_TICKETS_PER_BOOKING],
            'payment_method' => ['required', 'in:qris,cash'],
        ], [
            'visit_date.after_or_equal' => 'Tanggal kunjungan tidak boleh sebelum hari ini.',
            'quantity.max' => 'Maksimal pemesanan adalah '.self::MAX_TICKETS_PER_BOOKING.' tiket.',
        ]);

        $unitPrice = $wisata->harga_tiket;

        if ($unitPrice < 1) {
            return back()
                ->withInput()
                ->withErrors(['price' => 'Harga tiket destinasi ini belum valid. Silakan hubungi admin.']);
        }

        $quantity = (int) $validated['quantity'];
        $paymentMethod = $validated['payment_method'];
        $isCash = $paymentMethod === Booking::METHOD_CASH;
        $booking = Booking::create([
            'code' => 'WL-'.Str::upper(Str::random(10)),
            'user_id' => $request->user()->id,
            'wisata_id' => $wisata->id,
            'wisata_nama' => $wisata->nama,
            'visit_date' => $validated['visit_date'],
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'total_price' => $unitPrice * $quantity,
            'status' => $isCash ? Booking::STATUS_CONFIRMED : Booking::STATUS_PENDING,
            'payment_method' => $paymentMethod,
            'payment_status' => $isCash ? Booking::PAYMENT_UNPAID : Booking::PAYMENT_PENDING,
        ]);

        if (! $isCash) {
            return redirect()->route('bookings.payment', ['booking' => $booking])
                ->with('success', 'Pesanan dibuat. Selesaikan pembayaran QRIS untuk mengaktifkan tiket.');
        }

        return redirect()->route('bookings.index')
            ->with('success', 'Pesanan '.$booking->code.' dikonfirmasi otomatis. Pembayaran tunai dilakukan saat tiba di lokasi.');
    }

    public function index(Request $request): View
    {
        $bookings = Booking::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        if ($booking->status === Booking::STATUS_CANCELLED) {
            throw ValidationException::withMessages([
                'booking' => 'Pesanan ini sudah dibatalkan sebelumnya.',
            ]);
        }

        if ($booking->payment_status === Booking::PAYMENT_PAID) {
            throw ValidationException::withMessages([
                'booking' => 'Pesanan yang sudah dibayar tidak dapat dibatalkan dari halaman ini. Silakan hubungi admin untuk pengajuan refund.',
            ]);
        }

        if ($booking->visit_date->startOfDay()->lt(now()->startOfDay())) {
            throw ValidationException::withMessages([
                'booking' => 'Pesanan yang tanggal kunjungannya sudah lewat tidak dapat dibatalkan.',
            ]);
        }

        $booking->update([
            'status' => Booking::STATUS_CANCELLED,
            'payment_status' => $booking->payment_method === Booking::METHOD_QRIS
                ? Booking::PAYMENT_FAILED
                : Booking::PAYMENT_UNPAID,
        ]);

        return redirect()->route('bookings.index')
            ->with('success', 'Pesanan '.$booking->code.' berhasil dibatalkan.');
    }
}
