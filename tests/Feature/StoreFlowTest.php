<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;
use App\Models\User;

class StoreFlowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_home_page_is_accessible()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_login_redirects_admin_to_dashboard()
    {
        $admin = User::factory()->create([
            'is_admin' => true,
        ]);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password', // Default factory password
        ]);

        $response->assertRedirect('/admin/dashboard');
    }

    public function test_login_redirects_customer_to_orders()
    {
        $user = User::factory()->create([
            'is_admin' => false,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/orders');
    }

    public function test_admin_dashboard_is_accessible()
    {
        $admin = User::factory()->create([
            'is_admin' => true,
        ]);

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
    }

    public function test_customer_orders_is_accessible()
    {
        $user = User::factory()->create([
            'is_admin' => false,
        ]);

        $response = $this->actingAs($user)->get('/orders');
        $response->assertStatus(200);
        $response->assertViewIs('orders.history');
    }

    public function test_guest_cannot_access_protected_routes()
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');

        $response = $this->get('/orders');
        $response->assertRedirect('/login');
    }
}
