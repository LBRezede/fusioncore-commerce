<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;
use App\Models\User;

class AdminPanelTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_access_products_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $response = $this->actingAs($admin)->get(route('admin.products.index'));
        $response->assertStatus(200);
    }

    public function test_admin_can_access_orders_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $response = $this->actingAs($admin)->get(route('admin.orders.index'));
        $response->assertStatus(200);
    }

    public function test_admin_can_access_shipping_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $response = $this->actingAs($admin)->get(route('admin.shipping.index'));
        $response->assertStatus(200);
    }

    public function test_admin_can_access_finance_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $response = $this->actingAs($admin)->get(route('admin.finance.index'));
        $response->assertStatus(200);
    }

    public function test_admin_can_access_collections_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $response = $this->actingAs($admin)->get(route('admin.collections.index'));
        $response->assertStatus(200);
    }

    public function test_admin_can_access_appearance_index()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $response = $this->actingAs($admin)->get(route('admin.appearance.index'));
        $response->assertStatus(200);
    }
}
