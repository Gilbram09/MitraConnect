<?php

namespace Tests\Feature\Admin;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_services_index(): void
    {
        $response = $this->get('/admin/services');

        $response->assertRedirect('/login');
    }

    public function test_admin_can_create_a_service(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/admin/services', [
            'icon' => 'light-bulb',
            'title' => 'Layanan Baru',
            'description' => 'Deskripsi layanan.',
        ]);

        $response->assertRedirect('/admin/services');

        $this->assertDatabaseHas('services', [
            'title' => 'Layanan Baru',
        ]);
    }

    public function test_admin_can_update_a_service(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create();

        $response = $this->actingAs($user)->put("/admin/services/{$service->id}", [
            'icon' => 'banknotes',
            'title' => 'Layanan Diperbarui',
            'description' => 'Deskripsi diperbarui.',
        ]);

        $response->assertRedirect('/admin/services');

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'title' => 'Layanan Diperbarui',
        ]);
    }

    public function test_admin_can_delete_a_service(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create();

        $response = $this->actingAs($user)->delete("/admin/services/{$service->id}");

        $response->assertRedirect('/admin/services');

        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }
}
