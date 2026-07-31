<?php

namespace Tests\Feature;

use App\Models\AboutSection;
use App\Models\Benefit;
use App\Models\Faq;
use App\Models\HeroSection;
use App\Models\RegistrationStep;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_can_be_rendered_with_no_content(): void
    {
        $response = $this->get('/');

        $response->assertOk();
    }

    public function test_landing_page_displays_content_from_each_section(): void
    {
        $hero = HeroSection::factory()->create(['title' => 'Judul Hero Unik']);
        $about = AboutSection::factory()->create(['title' => 'Judul About Unik']);
        $benefit = Benefit::factory()->create(['title' => 'Judul Benefit Unik']);
        $service = Service::factory()->create(['title' => 'Judul Service Unik']);
        $step = RegistrationStep::factory()->create(['title' => 'Judul Step Unik']);
        $testimonial = Testimonial::factory()->create(['name' => 'Nama Testimoni Unik']);
        $faq = Faq::factory()->create(['question' => 'Pertanyaan Unik?']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee($hero->title);
        $response->assertSee($about->title);
        $response->assertSee($benefit->title);
        $response->assertSee($service->title);
        $response->assertSee($step->title);
        $response->assertSee($testimonial->name);
        $response->assertSee($faq->question);
    }
}
