<?php

namespace Tests\Feature\Admin;

use App\Models\Benefit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BenefitTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_benefits_index(): void
    {
        $response = $this->get('/admin/benefits');

        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_benefits_index(): void
    {
        $user = User::factory()->create();
        Benefit::factory()->count(3)->create();

        $response = $this->actingAs($user)->get('/admin/benefits');

        $response->assertOk();
    }

    public function test_admin_can_create_a_benefit(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/admin/benefits', [
            'icon' => 'trending-up',
            'title' => 'Benefit Baru',
            'description' => 'Deskripsi benefit.',
        ]);

        $response->assertRedirect('/admin/benefits');

        $this->assertDatabaseHas('benefits', [
            'title' => 'Benefit Baru',
        ]);
    }

    public function test_icon_must_be_a_valid_option(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/admin/benefits', [
            'icon' => 'not-a-real-icon',
            'title' => 'Benefit Baru',
        ]);

        $response->assertSessionHasErrors('icon');
    }

    public function test_admin_can_update_a_benefit(): void
    {
        $user = User::factory()->create();
        $benefit = Benefit::factory()->create();

        $response = $this->actingAs($user)->put("/admin/benefits/{$benefit->id}", [
            'icon' => 'star',
            'title' => 'Judul Diperbarui',
            'description' => 'Deskripsi diperbarui.',
        ]);

        $response->assertRedirect('/admin/benefits');

        $this->assertDatabaseHas('benefits', [
            'id' => $benefit->id,
            'title' => 'Judul Diperbarui',
        ]);
    }

    public function test_admin_can_delete_a_benefit(): void
    {
        $user = User::factory()->create();
        $benefit = Benefit::factory()->create();

        $response = $this->actingAs($user)->delete("/admin/benefits/{$benefit->id}");

        $response->assertRedirect('/admin/benefits');

        $this->assertDatabaseMissing('benefits', ['id' => $benefit->id]);
    }
}
