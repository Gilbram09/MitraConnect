<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Display the contact form.
     */
    public function edit(): View
    {
        return view('admin.contact.edit', [
            'contact' => Contact::firstOrNew(),
        ]);
    }

    /**
     * Update the contact information.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'maps' => ['nullable', 'string', 'max:2000'],
        ]);

        Contact::firstOrNew()->fill($validated)->save();

        return Redirect::route('admin.contact.edit')->with('status', 'contact-updated');
    }
}
