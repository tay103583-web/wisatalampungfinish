<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function show(Request $request, Booking $booking): View
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        abort_if($booking->payment_method !== Booking::METHOD_QRIS, 404);

        if (! $booking->qr_code_url && $booking->payment_status === Booking::PAYMENT_PENDING) {
            $booking = $this->createQrCharge($booking);
        }

        return view('bookings.payment', compact('booking'));
    }

    public function callback(Request $request)
    {
        $orderId = (string) $request->input('order_id');
        $statusCode = (string) $request->input('status_code');
        $grossAmount = (string) $request->input('gross_amount');
        $transactionStatus = (string) $request->input('transaction_status');
        $providedSignature = (string) $request->input('signature_key');

        $booking = Booking::where('code', $orderId)->first();
        abort_unless($booking, 404);

        $expectedSignature = hash('sha512', $orderId.$statusCode.$grossAmount.config('services.midtrans.server_key'));

        if (! hash_equals($expectedSignature, $providedSignature)) {
            abort(403, 'Invalid Midtrans signature.');
        }

        if (in_array($transactionStatus, ['settlement', 'capture'], true)) {
            $booking->update([
                'status' => Booking::STATUS_CONFIRMED,
                'payment_status' => Booking::PAYMENT_PAID,
                'paid_at' => now(),
            ]);
        } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire', 'failure'], true)) {
            $booking->update([
                'payment_status' => Booking::PAYMENT_FAILED,
            ]);
        }

        return response()->json(['status' => 'ok']);
    }

    private function createQrCharge(Booking $booking): Booking
    {
        $serverKey = config('services.midtrans.server_key');

        if (! $serverKey) {
            return $booking;
        }

        $environment = config('services.midtrans.is_production') ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->post($environment.'/v2/charge', [
                'payment_type' => 'qris',
                'transaction_details' => [
                    'order_id' => $booking->code,
                    'gross_amount' => $booking->total_price,
                ],
                'qris' => [
                    'acquirer' => 'gopay',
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
            $booking->update(['payment_status' => Booking::PAYMENT_FAILED]);
            return $booking;
        }

        $payload = $response->json();
        $actions = collect($payload['actions'] ?? []);
        $qrUrl = $actions->first(fn ($action) => $action['name'] === 'generate-qr-code')['url'] ?? null;

        $booking->update([
            'payment_reference' => $payload['transaction_id'] ?? null,
            'qr_code_url' => $qrUrl,
        ]);

        return $booking->fresh();
    }
}
