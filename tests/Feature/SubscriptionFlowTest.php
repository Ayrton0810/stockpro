<?php

namespace Tests\Feature;

use App\Models\PaymentReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionFlowTest extends TestCase
{
    use RefreshDatabase;

    private function registerData(array $extra = []): array
    {
        return array_merge([
            'name' => 'Nuevo Cliente',
            'email' => 'cliente@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ], $extra);
    }

    private function reportData(array $extra = []): array
    {
        return array_merge([
            'plan' => 'pro',
            'bank_origin' => 'Banco de prueba',
            'reference' => 'REF-12345',
            'amount' => 30,
            'payment_date' => now()->toDateString(),
        ], $extra);
    }

    /* ----------------------------- Registro ----------------------------- */

    public function test_registration_creates_an_owner_with_a_14_day_trial_and_goes_to_onboarding(): void
    {
        $response = $this->post('/register', $this->registerData(['plan' => 'emprendedor']));

        $user = User::where('email', 'cliente@example.com')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('onboarding.index'));

        $this->assertSame(User::ROLE_OWNER, $user->role);
        $this->assertSame('trial', $user->subscription_status);
        $this->assertSame('emprendedor', $user->subscription_plan);
        $this->assertNotNull($user->trial_ends_at);
        $this->assertEqualsWithDelta(14, now()->diffInDays($user->trial_ends_at, false), 1);
        $this->assertFalse($user->onboarding_completed);
    }

    public function test_registration_with_unknown_plan_falls_back_to_the_default_plan(): void
    {
        $this->post('/register', $this->registerData(['plan' => 'plan-inventado']));

        $this->assertSame('pro', User::where('email', 'cliente@example.com')->value('subscription_plan'));
    }

    public function test_registration_cannot_inject_a_privileged_role(): void
    {
        $this->post('/register', $this->registerData([
            'role' => 'superadmin',
            'subscription_status' => 'active',
            'subscription_ends_at' => now()->addYears(50)->toDateTimeString(),
        ]));

        $user = User::where('email', 'cliente@example.com')->firstOrFail();

        $this->assertSame(User::ROLE_OWNER, $user->role);
        $this->assertSame('trial', $user->subscription_status);
        $this->assertNull($user->subscription_ends_at);
    }

    /* ------------------------ Vencimiento / bloqueo ------------------------ */

    public function test_owner_with_expired_trial_is_degraded_gracefully(): void
    {
        $owner = User::factory()->trialExpired()->create();

        $this->actingAs($owner)->get('/dashboard')
            ->assertOk()
            ->assertViewHas('subscriptionExpired', true);

        $this->actingAs($owner)->get('/pos')
            ->assertOk()
            ->assertViewHas('subscriptionExpired', true);

        $this->assertSame('expired', $owner->fresh()->subscription_status);
    }

    public function test_owner_with_expired_trial_can_still_open_renewal(): void
    {
        $owner = User::factory()->trialExpired()->create();

        $this->actingAs($owner)->get('/subscription/renew')->assertOk();
    }

    public function test_cashier_is_blocked_when_the_business_subscription_expired(): void
    {
        User::factory()->trialExpired()->create();
        $cashier = User::factory()->cashier()->create();

        $this->actingAs($cashier)->get('/pos')->assertForbidden();
    }

    /* ----------------------------- Reporte de pago ----------------------------- */

    public function test_owner_can_report_a_payment(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)->post('/subscription/report', $this->reportData())->assertSessionHasNoErrors();

        $this->assertDatabaseHas('payment_reports', [
            'user_id' => $owner->id,
            'plan' => 'pro',
            'reference' => 'REF-12345',
            'status' => 'pending',
        ]);
    }

    public function test_duplicate_reference_is_rejected(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)->post('/subscription/report', $this->reportData());
        $this->actingAs($owner)->post('/subscription/report', $this->reportData())->assertSessionHasErrors('reference');

        $this->assertSame(1, PaymentReport::count());
    }

    public function test_reference_of_a_rejected_report_can_be_reused(): void
    {
        $owner = User::factory()->owner()->create();
        PaymentReport::create($this->reportData(['user_id' => $owner->id, 'status' => 'rejected']));

        $this->actingAs($owner)->post('/subscription/report', $this->reportData())->assertSessionHasNoErrors();

        $this->assertSame(2, PaymentReport::count());
    }

    public function test_report_requires_a_valid_plan_and_a_non_future_date(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)->post('/subscription/report', $this->reportData(['plan' => 'gratis-total']))
            ->assertSessionHasErrors('plan');

        $this->actingAs($owner)->post('/subscription/report', $this->reportData(['payment_date' => now()->addDays(3)->toDateString()]))
            ->assertSessionHasErrors('payment_date');
    }

    public function test_amount_is_validated_against_the_plan_price_when_enabled(): void
    {
        config(['plans.validate_amount' => true]);
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)->post('/subscription/report', $this->reportData(['plan' => 'pro', 'amount' => 5]))
            ->assertSessionHasErrors('amount');
    }

    /* ----------------------------- Aprobación ----------------------------- */

    public function test_approving_a_payment_activates_the_requested_plan_and_audits_it(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $owner = User::factory()->owner()->create(['subscription_plan' => 'emprendedor']);
        $report = PaymentReport::create($this->reportData(['user_id' => $owner->id, 'plan' => 'pro']));

        $this->actingAs($superadmin)->post("/admin/payments/{$report->id}/approve");

        $owner->refresh();
        $this->assertSame('active', $owner->subscription_status);
        $this->assertSame('pro', $owner->subscription_plan);
        $this->assertEqualsWithDelta(30, now()->diffInDays($owner->subscription_ends_at, false), 1);

        $report->refresh();
        $this->assertSame('approved', $report->status);
        $this->assertSame($superadmin->id, $report->processed_by);
        $this->assertNotNull($report->processed_at);
    }

    public function test_the_plan_is_not_deduced_from_the_amount(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $owner = User::factory()->owner()->create(['subscription_plan' => 'emprendedor']);
        // Un monto enorme (por ejemplo pagado en bolívares) no debe regalar la licencia vitalicia.
        $report = PaymentReport::create($this->reportData(['user_id' => $owner->id, 'plan' => 'emprendedor', 'amount' => 5000]));

        $this->actingAs($superadmin)->post("/admin/payments/{$report->id}/approve");

        $this->assertSame('emprendedor', $owner->fresh()->subscription_plan);
    }

    public function test_lifetime_plan_has_no_practical_expiry(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $owner = User::factory()->owner()->create();
        $report = PaymentReport::create($this->reportData(['user_id' => $owner->id, 'plan' => 'vitalicia']));

        $this->actingAs($superadmin)->post("/admin/payments/{$report->id}/approve");

        $this->assertSame('vitalicia', $owner->fresh()->subscription_plan);
        $this->assertTrue($owner->fresh()->subscription_ends_at->isAfter(now()->addYears(50)));
    }

    public function test_a_payment_cannot_be_approved_twice(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $owner = User::factory()->owner()->active('pro', 30)->create();
        $report = PaymentReport::create($this->reportData(['user_id' => $owner->id, 'plan' => 'pro']));

        $this->actingAs($superadmin)->post("/admin/payments/{$report->id}/approve");
        $afterFirst = $owner->fresh()->subscription_ends_at;

        $this->actingAs($superadmin)->post("/admin/payments/{$report->id}/approve");

        $this->assertTrue($afterFirst->equalTo($owner->fresh()->subscription_ends_at));
    }

    public function test_rejecting_a_payment_records_who_did_it(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $owner = User::factory()->owner()->create();
        $report = PaymentReport::create($this->reportData(['user_id' => $owner->id]));

        $this->actingAs($superadmin)->post("/admin/payments/{$report->id}/reject", ['notes' => 'No aparece en el banco']);

        $report->refresh();
        $this->assertSame('rejected', $report->status);
        $this->assertSame($superadmin->id, $report->processed_by);
        $this->assertSame('No aparece en el banco', $report->notes);
    }

    public function test_receipts_are_private_to_their_owner(): void
    {
        $owner = User::factory()->owner()->create();
        $other = User::factory()->owner()->create();
        $report = PaymentReport::create($this->reportData(['user_id' => $owner->id, 'status' => 'approved']));

        $this->actingAs($other)->get("/subscription/receipt/{$report->id}")->assertForbidden();
    }

    /* ----------------------------- Límite de cajeros ----------------------------- */

    private function newCashier(array $extra = []): array
    {
        return array_merge([
            'name' => 'Cajero Uno',
            'email' => 'cajero' . uniqid() . '@example.com',
            'role' => 'cashier',
            'password' => 'password',
            'password_confirmation' => 'password',
        ], $extra);
    }

    public function test_cashier_limit_follows_the_plan(): void
    {
        $owner = User::factory()->owner()->create(['subscription_plan' => 'emprendedor']); // 1 cajero

        $this->actingAs($owner)->post('/users', $this->newCashier())->assertSessionHasNoErrors();
        $this->assertSame(1, User::cashiers()->count());

        $this->actingAs($owner)->post('/users', $this->newCashier())->assertSessionHas('error');
        $this->assertSame(1, User::cashiers()->count());
    }

    public function test_promoting_to_cashier_through_edit_also_counts_against_the_limit(): void
    {
        $owner = User::factory()->owner()->create(['subscription_plan' => 'emprendedor']);
        User::factory()->cashier()->create();
        $second = User::factory()->owner()->create();

        $this->actingAs($owner)->put("/users/{$second->id}", [
            'name' => $second->name,
            'email' => $second->email,
            'role' => 'cashier',
        ])->assertSessionHas('error');

        $this->assertSame(User::ROLE_OWNER, $second->fresh()->role);
    }

    public function test_an_owner_cannot_create_a_superadmin_or_change_their_own_role(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)->post('/users', $this->newCashier(['role' => 'superadmin']))
            ->assertSessionHasErrors('role');

        $this->actingAs($owner)->put("/users/{$owner->id}", [
            'name' => $owner->name,
            'email' => $owner->email,
            'role' => 'cashier',
        ]);

        $this->assertSame(User::ROLE_OWNER, $owner->fresh()->role);
    }

    public function test_an_owner_cannot_manage_a_superadmin(): void
    {
        $owner = User::factory()->owner()->create();
        $superadmin = User::factory()->superadmin()->create();

        $this->actingAs($owner)->get("/users/{$superadmin->id}/edit")->assertForbidden();
        $this->actingAs($owner)->delete("/users/{$superadmin->id}")->assertForbidden();
        $this->assertNotNull($superadmin->fresh());
    }



    public function test_pending_payment_grants_48h_grace_period_to_owner_and_cashier(): void
    {
        $owner = User::factory()->trialExpired()->create();
        $cashier = User::factory()->cashier()->create();

        PaymentReport::create([
            'user_id'      => $owner->id,
            'plan'         => 'pro',
            'bank_origin'  => 'Banesco',
            'reference'    => 'GRACE1234',
            'amount'       => 30.00,
            'payment_date' => now()->toDateString(),
            'status'       => 'pending',
        ]);

        // El dueño entra normal y ve el banner azul (periodo de gracia).
        $this->actingAs($owner)->get('/dashboard')
            ->assertOk()
            ->assertViewHas('subscriptionExpired', false)
            ->assertViewHas('inGracePeriod', true);

        // El cajero recupera el acceso al POS mientras se verifica el pago.
        $this->actingAs($cashier)->get('/pos')
            ->assertOk()
            ->assertViewHas('inGracePeriod', true);
    }

    public function test_grace_period_expires_after_48_hours(): void
    {
        $owner = User::factory()->trialExpired()->create();
        $cashier = User::factory()->cashier()->create();

        $report = PaymentReport::create([
            'user_id'      => $owner->id,
            'plan'         => 'pro',
            'bank_origin'  => 'Banesco',
            'reference'    => 'OLDGRACE5678',
            'amount'       => 30.00,
            'payment_date' => now()->subDays(3)->toDateString(),
            'status'       => 'pending',
        ]);

        // Simulamos que el reporte se creó hace 49 horas.
        $report->forceFill(['created_at' => now()->subHours(49)])->save();

        // El dueño vuelve a modo Starter (banner ámbar).
        $this->actingAs($owner)->get('/dashboard')
            ->assertOk()
            ->assertViewHas('subscriptionExpired', true)
            ->assertViewHas('inGracePeriod', false);

        // El cajero vuelve a quedar bloqueado.
        $this->actingAs($cashier)->get('/pos')
            ->assertForbidden();
    }
}
