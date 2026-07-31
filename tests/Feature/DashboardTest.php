<?php

namespace Tests\Feature;

use App\Models\PartnerRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_dashboard(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
    }

    public function test_dashboard_shows_correct_registration_counts(): void
    {
        $user = User::factory()->create();
        PartnerRegistration::factory()->count(2)->create(['status' => 'pending']);
        PartnerRegistration::factory()->count(3)->create(['status' => 'approved']);
        PartnerRegistration::factory()->count(1)->create(['status' => 'rejected']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertViewHas('totalRegistrations', 6);
        $response->assertViewHas('pendingRegistrations', 2);
        $response->assertViewHas('approvedRegistrations', 3);
        $response->assertViewHas('rejectedRegistrations', 1);
    }
}
