<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_filter_bookings_by_payment_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $buyer = User::factory()->create(['role' => 'user']);
        $this->createBooking($buyer, 'WL-PAID12345', Booking::PAYMENT_PAID);
        $this->createBooking($buyer, 'WL-PENDING123', Booking::PAYMENT_PENDING);

        $this->actingAs($admin)
            ->get(route('admin.bookings.index', ['payment_status' => Booking::PAYMENT_PAID]))
            ->assertOk()
            ->assertSee('WL-PAID12345')
            ->assertDontSee('WL-PENDING123');
    }

    public function test_admin_can_search_bookings_by_customer_name(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $buyer = User::factory()->create([
            'name' => 'Traveler Lampung',
            'role' => 'user',
        ]);
        $this->createBooking($buyer, 'WL-SEARCH123');
        $otherBuyer = User::factory()->create([
            'name' => 'Other Traveler',
            'role' => 'user',
        ]);
        $this->createBooking($otherBuyer, 'WL-OTHER12345');

        $this->actingAs($admin)
            ->get(route('admin.bookings.index', ['search' => 'Traveler Lampung']))
            ->assertOk()
            ->assertSee('WL-SEARCH123')
            ->assertDontSee('WL-OTHER12345');
    }

    private function createBooking(User $user, string $code, string $paymentStatus = Booking::PAYMENT_PENDING): Booking
    {
        return Booking::create([
            'code' => $code,
            'user_id' => $user->id,
            'wisata_nama' => 'Pantai Tes',
            'visit_date' => now()->addDay()->toDateString(),
            'quantity' => 1,
            'unit_price' => 35000,
            'total_price' => 35000,
            'status' => $paymentStatus === Booking::PAYMENT_PAID
                ? Booking::STATUS_CONFIRMED
                : Booking::STATUS_PENDING,
            'payment_method' => Booking::METHOD_QRIS,
            'payment_status' => $paymentStatus,
        ]);
    }
}
