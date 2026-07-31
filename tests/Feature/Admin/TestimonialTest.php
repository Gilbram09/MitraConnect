<?php

namespace Tests\Feature\Admin;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TestimonialTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_testimonials_index(): void
    {
        $response = $this->get('/admin/testimonials');

        $response->assertRedirect('/login');
    }

    public function test_admin_can_create_a_testimonial(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/admin/testimonials', [
            'name' => 'Budi Santoso',
            'business' => 'Batik Sejahtera',
            'review' => 'Sangat membantu bisnis saya.',
        ]);

        $response->assertRedirect('/admin/testimonials');

        $this->assertDatabaseHas('testimonials', [
            'name' => 'Budi Santoso',
        ]);
    }

    public function test_admin_can_create_a_testimonial_with_a_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/admin/testimonials', [
            'name' => 'Budi Santoso',
            'review' => 'Sangat membantu bisnis saya.',
            'photo' => UploadedFile::fake()->image('photo.jpg'),
        ]);

        $response->assertRedirect('/admin/testimonials');

        $testimonial = Testimonial::first();
        $this->assertNotNull($testimonial->photo);
        Storage::disk('public')->assertExists($testimonial->photo);
    }

    public function test_review_is_required(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/admin/testimonials', [
            'name' => 'Budi Santoso',
            'review' => '',
        ]);

        $response->assertSessionHasErrors('review');
    }

    public function test_admin_can_delete_a_testimonial(): void
    {
        $user = User::factory()->create();
        $testimonial = Testimonial::factory()->create();

        $response = $this->actingAs($user)->delete("/admin/testimonials/{$testimonial->id}");

        $response->assertRedirect('/admin/testimonials');

        $this->assertDatabaseMissing('testimonials', ['id' => $testimonial->id]);
    }
}
