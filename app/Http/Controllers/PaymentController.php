<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Notifications\BookingPaymentStatusNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function show(Request $request, Booking $booking): View
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        abort_if($booking->payment_method !== Booking::METHOD_QRIS, 404);

        if (! $booking->payment_url && $booking->payment_status === Booking::PAYMENT_PENDING) {
            $booking = $this->createSnapTransaction($booking);
        }

        return view('bookings.payment', compact('booking'));
    }

    public function callback(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_id' => ['required', 'string'],
            'status_code' => ['required', 'string'],
            'gross_amount' => ['required', 'string'],
            'transaction_status' => ['required', 'string'],
            'signature_key' => ['required', 'string'],
            'fraud_status' => ['nullable', 'string'],
        ]);

        $booking = Booking::where('code', $validated['order_id'])->firstOrFail();
        $serverKey = config('services.midtrans.server_key');
        abort_if(! $serverKey, 503, 'Midtrans server key is not configured.');

        $expectedSignature = hash(
            'sha512',
            $validated['order_id'].$validated['status_code'].$validated['gross_amount'].$serverKey,
        );

        if (! hash_equals($expectedSignature, $validated['signature_key'])) {
            abort(403, 'Invalid Midtrans signature.');
        }

        if ($booking->payment_method !== Booking::METHOD_QRIS) {
            abort(422, 'Payment notification does not match the booking method.');
        }

        if (! $this->paymentAmountMatches($validated['gross_amount'], $booking->total_price)) {
            Log::warning('Midtrans notification amount does not match booking total.', [
                'booking_code' => $booking->code,
            ]);

            abort(422, 'Payment amount does not match the booking total.');
        }

        $isSuccessful = $validated['transaction_status'] === 'settlement'
            || ($validated['transaction_status'] === 'capture' && ($validated['fraud_status'] ?? null) === 'accept');
        $isFailed = in_array($validated['transaction_status'], ['deny', 'cancel', 'expire', 'failure'], true);

        $notificationOutcome = DB::transaction(function () use ($booking, $isSuccessful, $isFailed): ?string {
            $booking = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            if ($isSuccessful) {
                if ($booking->payment_status === Booking::PAYMENT_PAID) {
                    return null;
                }

                if ($booking->status === Booking::STATUS_CANCELLED) {
                    $booking->update([
                        'payment_status' => Booking::PAYMENT_PAID,
                        'paid_at' => now(),
                    ]);

                    Log::critical('Midtrans settled a cancelled booking; manual refund review is required.', [
                        'booking_code' => $booking->code,
                    ]);

                    return BookingPaymentStatusNotification::PAID_AFTER_CANCELLATION;
                }

                $booking->update([
                    'status' => Booking::STATUS_CONFIRMED,
                    'payment_status' => Booking::PAYMENT_PAID,
                    'paid_at' => now(),
                ]);

                return BookingPaymentStatusNotification::PAID;
            }

            if ($isFailed
                && $booking->status !== Booking::STATUS_CANCELLED
                && $booking->payment_status !== Booking::PAYMENT_PAID
                && $booking->payment_status !== Booking::PAYMENT_FAILED) {
                $booking->update(['payment_status' => Booking::PAYMENT_FAILED]);

                return BookingPaymentStatusNotification::FAILED;
            }

            return null;
        });

        if ($notificationOutcome) {
            $booking->user->notify(new BookingPaymentStatusNotification($booking->fresh(), $notificationOutcome));
        }

        return response()->json(['status' => 'ok']);
    }

    private function createSnapTransaction(Booking $booking): Booking
    {
        $serverKey = config('services.midtrans.server_key');

        if (! $serverKey) {
            return $booking;
        }

        $endpoint = config('services.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->post($endpoint, [
                'transaction_details' => [
                    'order_id' => $booking->code,
                    'gross_amount' => $booking->total_price,
                ],
                'customer_details' => [
                    'first_name' => $booking->user->name,
                    'email' => $booking->user->email,
                ],
                'item_details' => [
                    [
                        'id' => (string) $booking->wisata_id,
                        'price' => $booking->unit_price,
                        'quantity' => $booking->quantity,
                        'name' => substr($booking->wisata_nama, 0, 50),
                    ],
                ],
            ]);

        if (! $response->successful()) {
            Log::error('Midtrans Snap transaction creation failed.', [
                'booking_code' => $booking->code,
                'http_status' => $response->status(),
            ]);

            return $booking;
        }

        $paymentUrl = $response->json('redirect_url');

        if (! is_string($paymentUrl) || ! str_starts_with($paymentUrl, 'https://')) {
            Log::error('Midtrans Snap response did not contain a valid checkout URL.', [
                'booking_code' => $booking->code,
                'http_status' => $response->status(),
            ]);

            return $booking;
        }

        $booking->update(['payment_url' => $paymentUrl]);

        return $booking->fresh();
    }

    private function paymentAmountMatches(string $receivedAmount, int $expectedAmount): bool
    {
        if (! preg_match('/\A(\d+)(?:\.(\d{1,2}))?\z/', $receivedAmount, $matches)) {
            return false;
        }

        $fraction = $matches[2] ?? '';
        $receivedWholeAmount = ltrim($matches[1], '0') ?: '0';

        return trim($fraction, '0') === ''
            && $receivedWholeAmount === (string) $expectedAmount;
    }
}
