<?php

namespace Tests\Feature\Admin;

use App\Models\HeroSection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeroSectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_hero_edit_page(): void
    {
        $response = $this->get('/admin/hero');

        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_hero_edit_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/admin/hero');

        $response->assertOk();
    }

    public function test_admin_can_update_hero_section(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put('/admin/hero', [
            'title' => 'Judul Baru',
            'subtitle' => 'Subjudul baru',
            'button_text' => 'Klik Sini',
        ]);

        $response->assertRedirect('/admin/hero');
        $response->assertSessionHas('status', 'hero-updated');

        $this->assertDatabaseHas('hero_sections', [
            'title' => 'Judul Baru',
            'subtitle' => 'Subjudul baru',
            'button_text' => 'Klik Sini',
        ]);
    }

    public function test_title_is_required(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put('/admin/hero', [
            'title' => '',
        ]);

        $response->assertSessionHasErrors('title');
    }

    public function test_updating_hero_replaces_existing_record_instead_of_creating_new_one(): void
    {
        $user = User::factory()->create();
        HeroSection::factory()->create(['title' => 'Lama']);

        $this->actingAs($user)->put('/admin/hero', [
            'title' => 'Baru',
        ]);

        $this->assertSame(1, HeroSection::count());
        $this->assertSame('Baru', HeroSection::first()->title);
    }
}
