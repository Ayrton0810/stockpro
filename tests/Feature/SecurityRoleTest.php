<?php

namespace Tests\Feature;

use App\Models\PaymentReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SecurityRoleTest extends TestCase
{
    use RefreshDatabase;

    /** Rutas administrativas que un cajero no debe poder abrir. */
    public static function adminOnlyRoutes(): array
    {
        return [
            'dashboard' => ['/dashboard'],
            'usuarios' => ['/users'],
            'configuración' => ['/settings'],
            'productos' => ['/products'],
            'categorías' => ['/categories'],
            'proveedores' => ['/suppliers'],
            'inventario' => ['/inventory'],
            'ventas' => ['/sales'],
            'reportes' => ['/reports'],
        ];
    }

    #[DataProvider('adminOnlyRoutes')]
    public function test_cashier_is_redirected_to_pos_from_admin_routes(string $uri): void
    {
        $cashier = User::factory()->cashier()->create();

        $this->actingAs($cashier)->get($uri)->assertRedirect('/pos');
    }

    public function test_cashier_can_open_the_pos(): void
    {
        $cashier = User::factory()->cashier()->create();

        $this->actingAs($cashier)->get('/pos')->assertOk();
    }

    public function test_owner_can_access_business_administration(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)->get('/dashboard')->assertOk();
        $this->actingAs($owner)->get('/users')->assertOk();
        $this->actingAs($owner)->get('/settings')->assertOk();
    }

    public function test_owner_cannot_open_the_payment_admin_panel(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)->get('/admin/payments')->assertForbidden();
    }

    public function test_owner_cannot_approve_or_reject_payments(): void
    {
        $owner = User::factory()->owner()->create();
        $report = PaymentReport::create([
            'user_id' => $owner->id,
            'plan' => 'vitalicia',
            'bank_origin' => 'Banco de prueba',
            'reference' => 'REF-0001',
            'amount' => 100,
            'payment_date' => now()->toDateString(),
            'status' => 'pending',
        ]);

        $this->actingAs($owner)->post("/admin/payments/{$report->id}/approve")->assertForbidden();
        $this->actingAs($owner)->post("/admin/payments/{$report->id}/reject")->assertForbidden();

        $this->assertSame('pending', $report->fresh()->status);
        $this->assertNotSame('vitalicia', $owner->fresh()->subscription_plan);
    }

    public function test_cashier_cannot_approve_payments(): void
    {
        $cashier = User::factory()->cashier()->create();
        $report = PaymentReport::create([
            'user_id' => $cashier->id,
            'plan' => 'pro',
            'bank_origin' => 'Banco de prueba',
            'reference' => 'REF-0002',
            'amount' => 30,
            'payment_date' => now()->toDateString(),
            'status' => 'pending',
        ]);

        $this->actingAs($cashier)->get('/admin/payments')->assertRedirect('/pos');
        $this->actingAs($cashier)->post("/admin/payments/{$report->id}/approve")->assertRedirect('/pos');
        $this->assertSame('pending', $report->fresh()->status);
    }

    public function test_superadmin_can_open_the_payment_admin_panel(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $this->actingAs($superadmin)->get('/admin/payments')->assertOk();
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin/payments')->assertRedirect('/login');
        $this->get('/pos')->assertRedirect('/login');
    }

    public function test_cashier_cannot_open_renewal_or_report_payments(): void
    {
        $cashier = User::factory()->cashier()->create();

        $this->actingAs($cashier)->get('/subscription/renew')->assertRedirect('/pos');
        $this->actingAs($cashier)->post('/subscription/report', [])->assertRedirect('/pos');
    }

    public function test_sensitive_fields_are_not_mass_assignable(): void
    {
        $user = new User();

        foreach (['role', 'subscription_status', 'subscription_plan', 'trial_ends_at', 'subscription_ends_at', 'onboarding_completed'] as $field) {
            $this->assertFalse($user->isFillable($field), "El campo {$field} no debería ser asignable en masa.");
        }
    }

    public function test_profile_update_cannot_change_role(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)->patch('/profile', [
            'name' => 'Nuevo Nombre',
            'email' => $owner->email,
            'role' => 'superadmin',
            'subscription_status' => 'active',
        ]);

        $owner->refresh();
        $this->assertSame('Nuevo Nombre', $owner->name);
        $this->assertSame(User::ROLE_OWNER, $owner->role);
        $this->assertSame('trial', $owner->subscription_status);
    }
}
