<?php

namespace Tests\Feature;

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
