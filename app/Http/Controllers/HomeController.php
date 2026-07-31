<?php

namespace App\Http\Controllers;

use App\Models\AboutSection;
use App\Models\Benefit;
use App\Models\Contact;
use App\Models\Faq;
use App\Models\HeroSection;
use App\Models\RegistrationStep;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the landing page.
     */
    public function index(): View
    {
        return view('welcome', [
            'hero' => HeroSection::firstOrNew(),
            'about' => AboutSection::firstOrNew(),
            'benefits' => Benefit::latest()->get(),
            'services' => Service::latest()->get(),
            'steps' => RegistrationStep::orderBy('step')->get(),
            'testimonials' => Testimonial::latest()->get(),
            'faqs' => Faq::latest()->get(),
            'contact' => Contact::current() ?? new Contact(),
        ]);
    }
}
