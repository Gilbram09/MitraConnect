<?php

namespace Tests\Feature\Admin;

use App\Models\Faq;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_faqs_index(): void
    {
        $response = $this->get('/admin/faqs');

        $response->assertRedirect('/login');
    }

    public function test_admin_can_create_a_faq(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/admin/faqs', [
            'question' => 'Apakah pendaftaran gratis?',
            'answer' => 'Ya, pendaftaran tidak dikenakan biaya.',
        ]);

        $response->assertRedirect('/admin/faqs');

        $this->assertDatabaseHas('faqs', [
            'question' => 'Apakah pendaftaran gratis?',
        ]);
    }

    public function test_admin_can_update_a_faq(): void
    {
        $user = User::factory()->create();
        $faq = Faq::factory()->create();

        $response = $this->actingAs($user)->put("/admin/faqs/{$faq->id}", [
            'question' => 'Pertanyaan diperbarui?',
            'answer' => 'Jawaban diperbarui.',
        ]);

        $response->assertRedirect('/admin/faqs');

        $this->assertDatabaseHas('faqs', [
            'id' => $faq->id,
            'question' => 'Pertanyaan diperbarui?',
        ]);
    }

    public function test_admin_can_delete_a_faq(): void
    {
        $user = User::factory()->create();
        $faq = Faq::factory()->create();

        $response = $this->actingAs($user)->delete("/admin/faqs/{$faq->id}");

        $response->assertRedirect('/admin/faqs');

        $this->assertDatabaseMissing('faqs', ['id' => $faq->id]);
    }
}
