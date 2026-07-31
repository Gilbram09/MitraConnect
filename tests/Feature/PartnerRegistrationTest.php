<?php

namespace Tests\Feature;

use App\Models\PartnerRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartnerRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_form_can_be_rendered(): void
    {
        $response = $this->get('/daftar');

        $response->assertOk();
    }

    public function test_guest_can_submit_a_partner_registration(): void
    {
        $response = $this->post('/daftar', [
            'name' => 'Andi Wijaya',
            'business_name' => 'Kopi Andi',
            'category' => 'Kuliner',
            'email' => 'andi@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Melati No. 10, Bandung',
        ]);

        $response->assertRedirect('/daftar/berhasil');

        $this->assertDatabaseHas('partner_registrations', [
            'name' => 'Andi Wijaya',
            'business_name' => 'Kopi Andi',
            'status' => 'pending',
        ]);
    }

    public function test_all_fields_are_required(): void
    {
        $response = $this->post('/daftar', []);

        $response->assertSessionHasErrors([
            'name', 'business_name', 'category', 'email', 'phone', 'address',
        ]);
    }

    public function test_category_must_be_a_valid_option(): void
    {
        $response = $this->post('/daftar', [
            'name' => 'Andi Wijaya',
            'business_name' => 'Kopi Andi',
            'category' => 'Kategori Tidak Valid',
            'email' => 'andi@example.com',
            'phone' => '081234567890',
            'address' => 'Bandung',
        ]);

        $response->assertSessionHasErrors('category');
    }

    public function test_success_page_can_be_rendered(): void
    {
        $response = $this->get('/daftar/berhasil');

        $response->assertOk();
    }

    public function test_new_registration_always_starts_as_pending_regardless_of_submitted_status(): void
    {
        $this->post('/daftar', [
            'name' => 'Andi Wijaya',
            'business_name' => 'Kopi Andi',
            'category' => 'Kuliner',
            'email' => 'andi@example.com',
            'phone' => '081234567890',
            'address' => 'Bandung',
            'status' => 'approved',
        ]);

        $this->assertSame('pending', PartnerRegistration::first()->status);
    }
}
