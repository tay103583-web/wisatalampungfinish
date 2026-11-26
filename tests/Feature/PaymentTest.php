<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use App\Notifications\BookingPaymentStatusNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_qris_and_ewallet_checkout_url_is_created_with_midtrans_snap(): void
    {
        config([
            'services.midtrans.server_key' => 'SB-Mid-server-test',
            'services.midtrans.is_production' => false,
        ]);
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v4/redirection/snap-token',
            ], 201),
        ]);

        $booking = $this->createPendingBooking();

        $this->actingAs($booking->user)
            ->get(route('bookings.payment', $booking))
            ->assertOk()
            ->assertSee('Pilih metode pembayaran')
            ->assertSee('Lanjut ke pembayaran Midtrans');

        $this->assertSame(
            'https://app.sandbox.midtrans.com/snap/v4/redirection/snap-token',
            $booking->fresh()->payment_url,
        );

        Http::assertSent(function ($request) use ($booking) {
            return $request->url() === 'https://app.sandbox.midtrans.com/snap/v1/transactions'
                && $request['transaction_details']['order_id'] === $booking->code
                && $request['transaction_details']['gross_amount'] === 35000
                && $request['customer_details']['email'] === $booking->user->email;
        });
    }

    public function test_valid_midtrans_notification_confirms_booking(): void
    {
        $serverKey = 'SB-Mid-server-test';
        config(['services.midtrans.server_key' => $serverKey]);
        $booking = $this->createPendingBooking();
        Notification::fake();

        $this->postJson(route('payments.midtrans.callback'), $this->signedNotification($booking, $serverKey))
            ->assertOk();
        $this->postJson(route('payments.midtrans.callback'), $this->signedNotification($booking, $serverKey))
            ->assertOk();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => Booking::STATUS_CONFIRMED,
            'payment_status' => Booking::PAYMENT_PAID,
        ]);
        Notification::assertSentToTimes($booking->user, BookingPaymentStatusNotification::class, 1);
    }

    public function test_midtrans_notification_rejects_an_amount_that_does_not_match_booking(): void
    {
        $serverKey = 'SB-Mid-server-test';
        config(['services.midtrans.server_key' => $serverKey]);
        $booking = $this->createPendingBooking();
        Notification::fake();

        $this->postJson(
            route('payments.midtrans.callback'),
            $this->signedNotification($booking, $serverKey, ['gross_amount' => '35001.00']),
        )->assertUnprocessable();

        $this->assertSame(Booking::PAYMENT_PENDING, $booking->fresh()->payment_status);
        Notification::assertNothingSent();
    }

    public function test_failed_midtrans_notification_updates_booking_and_queues_email(): void
    {
        $serverKey = 'SB-Mid-server-test';
        config(['services.midtrans.server_key' => $serverKey]);
        $booking = $this->createPendingBooking();
        Notification::fake();

        $this->postJson(
            route('payments.midtrans.callback'),
            $this->signedNotification($booking, $serverKey, [
                'status_code' => '202',
                'transaction_status' => 'expire',
            ]),
        )->assertOk();

        $this->assertSame(Booking::PAYMENT_FAILED, $booking->fresh()->payment_status);
        Notification::assertSentTo($booking->user, BookingPaymentStatusNotification::class, function ($notification) {
            return $notification->outcome === BookingPaymentStatusNotification::FAILED;
        });
    }

    public function test_late_payment_notification_does_not_reactivate_cancelled_booking(): void
    {
        $serverKey = 'SB-Mid-server-test';
        config(['services.midtrans.server_key' => $serverKey]);
        $booking = $this->createPendingBooking();
        $booking->update([
            'status' => Booking::STATUS_CANCELLED,
            'payment_status' => Booking::PAYMENT_FAILED,
        ]);
        Notification::fake();

        $this->postJson(route('payments.midtrans.callback'), $this->signedNotification($booking, $serverKey))
            ->assertOk();

        $this->assertSame(Booking::STATUS_CANCELLED, $booking->fresh()->status);
        $this->assertSame(Booking::PAYMENT_PAID, $booking->fresh()->payment_status);
        Notification::assertSentTo($booking->user, BookingPaymentStatusNotification::class, function ($notification) {
            return $notification->outcome === BookingPaymentStatusNotification::PAID_AFTER_CANCELLATION;
        });
    }

    public function test_midtrans_notification_with_an_invalid_signature_is_rejected(): void
    {
        config(['services.midtrans.server_key' => 'SB-Mid-server-test']);
        $booking = $this->createPendingBooking();

        $this->postJson(route('payments.midtrans.callback'), [
            'order_id' => $booking->code,
            'status_code' => '200',
            'gross_amount' => '35000.00',
            'transaction_status' => 'settlement',
            'signature_key' => 'invalid-signature',
        ])->assertForbidden();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => Booking::STATUS_PENDING,
            'payment_status' => Booking::PAYMENT_PENDING,
        ]);
    }

    private function createPendingBooking(): Booking
    {
        $user = User::factory()->create(['role' => 'user']);

        return Booking::create([
            'code' => 'WL-'.Str::upper(Str::random(10)),
            'user_id' => $user->id,
            'wisata_nama' => 'Destinasi Tes',
            'visit_date' => now()->addDay()->toDateString(),
            'quantity' => 1,
            'unit_price' => 35000,
            'total_price' => 35000,
            'status' => Booking::STATUS_PENDING,
            'payment_method' => Booking::METHOD_QRIS,
            'payment_status' => Booking::PAYMENT_PENDING,
        ]);
    }

    private function signedNotification(Booking $booking, string $serverKey, array $overrides = []): array
    {
        $notification = array_merge([
            'order_id' => $booking->code,
            'status_code' => '200',
            'gross_amount' => '35000.00',
            'transaction_status' => 'settlement',
        ], $overrides);
        $notification['signature_key'] = hash(
            'sha512',
            $notification['order_id'].$notification['status_code'].$notification['gross_amount'].$serverKey,
        );

        return $notification;
    }
}
