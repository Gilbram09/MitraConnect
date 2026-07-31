<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutSectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_about_edit_page(): void
    {
        $response = $this->get('/admin/about');

        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_about_edit_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/admin/about');

        $response->assertOk();
    }

    public function test_admin_can_update_about_section(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put('/admin/about', [
            'title' => 'Tentang Kami Baru',
            'description' => 'Deskripsi baru.',
        ]);

        $response->assertRedirect('/admin/about');

        $this->assertDatabaseHas('about_sections', [
            'title' => 'Tentang Kami Baru',
            'description' => 'Deskripsi baru.',
        ]);
    }

    public function test_title_is_required(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put('/admin/about', [
            'title' => '',
        ]);

        $response->assertSessionHasErrors('title');
    }
}
