<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use App\Models\Wisata;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_book_multiple_tickets_using_normalized_rupiah_price(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $wisata = $this->createDestination('Rp 35.00');

        $response = $this->actingAs($user)->post(route('bookings.store', ['wisata' => $wisata->slug]), [
            'visit_date' => now()->addDay()->toDateString(),
            'quantity' => 2,
            'payment_method' => Booking::METHOD_CASH,
        ]);

        $response->assertRedirect(route('bookings.index'));
        $this->assertDatabaseHas('bookings', [
            'user_id' => $user->id,
            'wisata_id' => $wisata->id,
            'wisata_nama' => 'Destinasi Tes',
            'quantity' => 2,
            'unit_price' => 35000,
            'total_price' => 70000,
            'status' => Booking::STATUS_CONFIRMED,
            'payment_method' => Booking::METHOD_CASH,
            'payment_status' => Booking::PAYMENT_UNPAID,
        ]);

        $booking = Booking::firstOrFail();
        $this->assertSame(now()->addDay()->toDateString(), $booking->visit_date->toDateString());
    }

    public function test_booking_rejects_past_dates_and_more_than_ten_tickets(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $wisata = $this->createDestination('Rp 35.000');

        $this->actingAs($user)
            ->from(route('bookings.create', ['wisata' => $wisata->slug]))
            ->post(route('bookings.store', ['wisata' => $wisata->slug]), [
                'visit_date' => now()->subDay()->toDateString(),
                'quantity' => 11,
            ])
            ->assertRedirect(route('bookings.create', ['wisata' => $wisata->slug]))
            ->assertSessionHasErrors(['visit_date', 'quantity']);

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_guest_must_sign_in_before_booking(): void
    {
        $wisata = $this->createDestination('Rp 35.000');

        $this->get(route('bookings.create', ['wisata' => $wisata->slug]))
            ->assertRedirect('/login');
    }

    public function test_booking_form_displays_normalized_price_and_ticket_limit(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $wisata = $this->createDestination('Rp 35.00');

        $this->actingAs($user)
            ->get(route('bookings.create', ['wisata' => $wisata->slug]))
            ->assertOk()
            ->assertSee('Rp 35.000')
            ->assertSee('Maksimal 10 tiket');
    }

    public function test_new_user_returns_to_booking_form_after_registration(): void
    {
        $wisata = $this->createDestination('Rp 35.000');

        $this->withSession([
            'url.intended' => route('bookings.create', ['wisata' => $wisata->slug], absolute: false),
        ])->post('/register', [
            'name' => 'New Traveler',
            'email' => 'traveler@example.com',
            'password' => 'TicketBooking123!',
            'password_confirmation' => 'TicketBooking123!',
        ])->assertRedirect(route('bookings.create', ['wisata' => $wisata->slug]));
    }

    public function test_users_only_see_their_own_bookings(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $wisata = $this->createDestination('Rp 35.000');
        $this->createBooking($user, $wisata, 'WL-OWN123456');
        $this->createBooking($otherUser, $wisata, 'WL-OTHER123');

        $this->actingAs($user)
            ->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('WL-OWN123456')
            ->assertDontSee('WL-OTHER123');
    }

    public function test_cash_booking_is_confirmed_automatically(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $wisata = $this->createDestination('Rp 35.000');

        $this->actingAs($user)
            ->post(route('bookings.store', ['wisata' => $wisata->slug]), [
                'visit_date' => now()->addDay()->toDateString(),
                'quantity' => 2,
                'payment_method' => Booking::METHOD_CASH,
            ])
            ->assertRedirect(route('bookings.index'));

        $booking = Booking::firstOrFail();
        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->status);
        $this->assertSame(Booking::PAYMENT_UNPAID, $booking->payment_status);
        $this->assertSame(Booking::METHOD_CASH, $booking->payment_method);
    }

    public function test_qris_booking_waits_for_real_payment_status(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $wisata = $this->createDestination('Rp 35.000');

        $this->actingAs($user)
            ->post(route('bookings.store', ['wisata' => $wisata->slug]), [
                'visit_date' => now()->addDay()->toDateString(),
                'quantity' => 1,
                'payment_method' => Booking::METHOD_QRIS,
            ])
            ->assertRedirectContains('/bayar');

        $booking = Booking::firstOrFail();
        $this->assertSame(Booking::STATUS_PENDING, $booking->status);
        $this->assertSame(Booking::PAYMENT_PENDING, $booking->payment_status);
        $this->assertSame(Booking::METHOD_QRIS, $booking->payment_method);
    }

    public function test_admin_booking_page_is_read_only_without_confirmation_actions(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $wisata = $this->createDestination('Rp 35.000');
        $booking = $this->createBooking($user, $wisata, 'WL-TEST12345');
        $bookingToCancel = $this->createBooking($user, $wisata, 'WL-CANCEL123');

        $this->actingAs($admin)
            ->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee('WL-TEST12345')
            ->assertDontSee('Konfirmasi');

        $this->assertSame(Booking::STATUS_PENDING, $booking->fresh()->status);
        $this->assertSame(Booking::STATUS_PENDING, $bookingToCancel->fresh()->status);
    }

    public function test_regular_user_cannot_access_admin_booking_management(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('admin.bookings.index'))
            ->assertForbidden();

        $this->assertAuthenticatedAs($user);
    }

    public function test_user_can_cancel_their_own_unpaid_booking(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $wisata = $this->createDestination('Rp 35.000');
        $booking = $this->createBooking($user, $wisata, 'WL-CANCEL-OWN');

        $this->actingAs($user)
            ->patch(route('bookings.cancel', $booking))
            ->assertRedirect(route('bookings.index'))
            ->assertSessionHas('success');

        $this->assertSame(Booking::STATUS_CANCELLED, $booking->fresh()->status);
    }

    public function test_user_cannot_cancel_another_users_booking(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $wisata = $this->createDestination('Rp 35.000');
        $booking = $this->createBooking($owner, $wisata, 'WL-PRIVATE');

        $this->actingAs($otherUser)
            ->patch(route('bookings.cancel', $booking))
            ->assertForbidden();

        $this->assertSame(Booking::STATUS_PENDING, $booking->fresh()->status);
    }

    public function test_paid_booking_cannot_be_cancelled_by_user(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $wisata = $this->createDestination('Rp 35.000');
        $booking = $this->createBooking($user, $wisata, 'WL-PAID');
        $booking->update([
            'status' => Booking::STATUS_CONFIRMED,
            'payment_status' => Booking::PAYMENT_PAID,
        ]);

        $this->actingAs($user)
            ->from(route('bookings.index'))
            ->patch(route('bookings.cancel', $booking))
            ->assertRedirect(route('bookings.index'))
            ->assertSessionHasErrors('booking');

        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);
    }

    public function test_user_can_cancel_an_expired_unpaid_booking(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $wisata = $this->createDestination('Rp 35.000');
        $booking = $this->createBooking($user, $wisata, 'WL-EXPIRED');
        $booking->update([
            'visit_date' => now()->subDay()->toDateString(),
            'payment_method' => Booking::METHOD_QRIS,
            'payment_status' => Booking::PAYMENT_PENDING,
        ]);

        $this->actingAs($user)
            ->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('Batalkan pesanan');

        $this->actingAs($user)
            ->from(route('bookings.index'))
            ->patch(route('bookings.cancel', $booking))
            ->assertRedirect(route('bookings.index'))
            ->assertSessionHas('success');

        $this->assertSame(Booking::STATUS_CANCELLED, $booking->fresh()->status);
        $this->assertSame(Booking::PAYMENT_FAILED, $booking->fresh()->payment_status);
    }

    private function createDestination(string $price): Wisata
    {
        return Wisata::create([
            'nama' => 'Destinasi Tes',
            'slug' => 'destinasi-tes',
            'kategori' => 'Wisata Alam',
            'lokasi' => 'Lampung',
            'harga' => $price,
            'deskripsi' => 'Destinasi untuk pengujian pemesanan.',
            'gambar' => null,
        ]);
    }

    private function createBooking(User $user, Wisata $wisata, string $code): Booking
    {
        return Booking::create([
            'code' => $code,
            'user_id' => $user->id,
            'wisata_id' => $wisata->id,
            'wisata_nama' => $wisata->nama,
            'visit_date' => now()->addDay()->toDateString(),
            'quantity' => 1,
            'unit_price' => 35000,
            'total_price' => 35000,
            'status' => Booking::STATUS_PENDING,
        ]);
    }
}
