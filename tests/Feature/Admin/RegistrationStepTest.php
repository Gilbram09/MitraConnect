<?php

namespace Tests\Feature\Admin;

use App\Models\RegistrationStep;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationStepTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_registration_steps_index(): void
    {
        $response = $this->get('/admin/registration-steps');

        $response->assertRedirect('/login');
    }

    public function test_admin_can_create_a_step(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/admin/registration-steps', [
            'step' => 1,
            'title' => 'Isi Formulir',
            'description' => 'Lengkapi data diri Anda.',
        ]);

        $response->assertRedirect('/admin/registration-steps');

        $this->assertDatabaseHas('registration_steps', [
            'title' => 'Isi Formulir',
        ]);
    }

    public function test_step_must_be_an_integer(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/admin/registration-steps', [
            'step' => 'bukan-angka',
            'title' => 'Isi Formulir',
        ]);

        $response->assertSessionHasErrors('step');
    }

    public function test_admin_can_update_a_step(): void
    {
        $user = User::factory()->create();
        $step = RegistrationStep::factory()->create();

        $response = $this->actingAs($user)->put("/admin/registration-steps/{$step->id}", [
            'step' => 2,
            'title' => 'Verifikasi Data',
            'description' => 'Tim kami meninjau data Anda.',
        ]);

        $response->assertRedirect('/admin/registration-steps');

        $this->assertDatabaseHas('registration_steps', [
            'id' => $step->id,
            'title' => 'Verifikasi Data',
        ]);
    }

    public function test_admin_can_delete_a_step(): void
    {
        $user = User::factory()->create();
        $step = RegistrationStep::factory()->create();

        $response = $this->actingAs($user)->delete("/admin/registration-steps/{$step->id}");

        $response->assertRedirect('/admin/registration-steps');

        $this->assertDatabaseMissing('registration_steps', ['id' => $step->id]);
    }
}
