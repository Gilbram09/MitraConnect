<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_contact_edit_page(): void
    {
        $response = $this->get('/admin/contact');

        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_contact_edit_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/admin/contact');

        $response->assertOk();
    }

    public function test_admin_can_update_contact(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put('/admin/contact', [
            'phone' => '021-1234567',
            'email' => 'kontak@mitraconnect.test',
            'address' => 'Jakarta',
        ]);

        $response->assertRedirect('/admin/contact');

        $this->assertDatabaseHas('contacts', [
            'phone' => '021-1234567',
            'email' => 'kontak@mitraconnect.test',
            'address' => 'Jakarta',
        ]);
    }

    public function test_email_must_be_valid(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put('/admin/contact', [
            'email' => 'not-an-email',
        ]);

        $response->assertSessionHasErrors('email');
    }
}
