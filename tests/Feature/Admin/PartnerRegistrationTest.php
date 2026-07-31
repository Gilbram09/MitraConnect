<?php

namespace Tests\Feature\Admin;

use App\Models\PartnerRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartnerRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_registrations_index(): void
    {
        $response = $this->get('/admin/registrations');

        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_registrations_index(): void
    {
        $user = User::factory()->create();
        PartnerRegistration::factory()->count(3)->create();

        $response = $this->actingAs($user)->get('/admin/registrations');

        $response->assertOk();
    }

    public function test_registrations_can_be_filtered_by_status(): void
    {
        $user = User::factory()->create();
        PartnerRegistration::factory()->create(['name' => 'Pending Guy', 'status' => 'pending']);
        PartnerRegistration::factory()->create(['name' => 'Approved Guy', 'status' => 'approved']);

        $response = $this->actingAs($user)->get('/admin/registrations?status=approved');

        $response->assertOk();
        $response->assertSee('Approved Guy');
        $response->assertDontSee('Pending Guy');
    }

    public function test_admin_can_view_a_registration_detail(): void
    {
        $user = User::factory()->create();
        $registration = PartnerRegistration::factory()->create();

        $response = $this->actingAs($user)->get("/admin/registrations/{$registration->id}");

        $response->assertOk();
        $response->assertSee($registration->name);
    }

    public function test_admin_can_update_registration_status(): void
    {
        $user = User::factory()->create();
        $registration = PartnerRegistration::factory()->create(['status' => 'pending']);

        $response = $this->actingAs($user)->put("/admin/registrations/{$registration->id}/status", [
            'status' => 'approved',
        ]);

        $response->assertRedirect("/admin/registrations/{$registration->id}");

        $this->assertSame('approved', $registration->fresh()->status);
    }

    public function test_status_must_be_a_valid_option(): void
    {
        $user = User::factory()->create();
        $registration = PartnerRegistration::factory()->create();

        $response = $this->actingAs($user)->put("/admin/registrations/{$registration->id}/status", [
            'status' => 'not-a-real-status',
        ]);

        $response->assertSessionHasErrors('status');
    }
}
