<?php

namespace App\Http\Controllers;

use App\Models\PartnerRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartnerRegistrationController extends Controller
{
    /**
     * Display the partner registration form.
     */
    public function create(): View
    {
        return view('registration.create');
    }

    /**
     * Store a new partner registration.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'business_name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'in:'.implode(',', PartnerRegistration::CATEGORIES)],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
        ]);

        PartnerRegistration::create($validated);

        return redirect()->route('registration.success');
    }

    /**
     * Display the registration success page.
     */
    public function success(): View
    {
        return view('registration.success');
    }
}
