<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use App\Models\Wisata;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_redirects_to_admin_dashboard_even_with_a_stale_intended_url(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->withSession(['url.intended' => '/dashboard'])
            ->post('/admin/login', [
                'email' => $admin->email,
                'password' => 'password',
            ])
            ->assertRedirect('/admin/dashboard');
    }

    public function test_admin_visiting_user_dashboard_is_redirected_to_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertRedirect('/admin/dashboard');
    }

    public function test_regular_user_can_still_view_user_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Pengguna');
    }

    public function test_regular_user_cannot_access_wisata_management(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $wisata = Wisata::create([
            'nama' => 'Pantai Tes',
            'slug' => 'pantai-tes',
            'kategori' => 'Wisata Alam',
            'lokasi' => 'Lampung',
            'harga' => 'Rp 35.000',
            'deskripsi' => 'Deskripsi tes',
            'gambar' => null,
        ]);

        $this->actingAs($user)
            ->get(route('wisata.index'))
            ->assertForbidden();
        $this->get(route('wisata.create'))->assertForbidden();
        $this->get(route('wisata.show', $wisata))->assertForbidden();
        $this->get(route('wisata.edit', $wisata))->assertForbidden();
        $this->post(route('wisata.store'), [])->assertForbidden();
        $this->put(route('wisata.update', $wisata), [])->assertForbidden();
        $this->delete(route('wisata.destroy', $wisata))->assertForbidden();
    }

    public function test_admin_can_access_wisata_management(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('wisata.index'))
            ->assertOk();
    }

    public function test_admin_dashboard_uses_real_booking_and_revenue_metrics(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $buyer = User::factory()->create(['role' => 'user']);
        Booking::create([
            'code' => 'WL-DASHBOARD1',
            'user_id' => $buyer->id,
            'wisata_nama' => 'Pantai Tes',
            'visit_date' => now()->addDay()->toDateString(),
            'quantity' => 1,
            'unit_price' => 35000,
            'total_price' => 35000,
            'status' => Booking::STATUS_CONFIRMED,
            'payment_method' => Booking::METHOD_QRIS,
            'payment_status' => Booking::PAYMENT_PAID,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total Pesanan')
            ->assertSee('1', false)
            ->assertSee('Pendapatan lunas bulan ini')
            ->assertSee('Rp 35.000');
    }

    public function test_admin_dashboard_uses_public_url_for_uploaded_wisata_images(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Wisata::create([
            'nama' => 'Pantai Test',
            'slug' => 'pantai-test',
            'kategori' => 'Wisata Alam',
            'lokasi' => 'Lampung',
            'harga' => 'Rp 10.000',
            'deskripsi' => 'Deskripsi test',
            'gambar' => 'wisata/pantai-test.jpg',
        ]);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('/storage/wisata/pantai-test.jpg');
    }
}
