<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityRoleTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function cashier_is_redirected_to_pos_when_accessing_dashboard()
    {
        $cashier = User::factory()->create([
            'role' => 'cajero',
        ]);

        $response = $this->actingAs($cashier)->get('/dashboard');

        $response->assertRedirect('/pos');
    }

    /** @test */
    public function cashier_cannot_access_user_management()
    {
        $cashier = User::factory()->create([
            'role' => 'cajero',
        ]);

        $response = $this->actingAs($cashier)->get('/users');

        $response->assertRedirect('/pos');
    }

    /** @test */
    public function admin_can_access_dashboard_and_users()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $responseDashboard = $this->actingAs($admin)->get('/dashboard');
        $responseDashboard->assertStatus(200);

        $responseUsers = $this->actingAs($admin)->get('/users');
        $responseUsers->assertStatus(200);
    }
}