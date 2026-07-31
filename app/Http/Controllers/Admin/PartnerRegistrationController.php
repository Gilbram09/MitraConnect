<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnerRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class PartnerRegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $registrations = PartnerRegistration::when(
            $status && array_key_exists($status, PartnerRegistration::STATUSES),
            fn ($query) => $query->where('status', $status)
        )->latest()->get();

        return view('admin.registrations.index', [
            'registrations' => $registrations,
            'activeStatus' => $status,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(PartnerRegistration $registration): View
    {
        return view('admin.registrations.show', [
            'registration' => $registration,
        ]);
    }

    /**
     * Update the status of the specified resource.
     */
    public function updateStatus(Request $request, PartnerRegistration $registration): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:'.implode(',', array_keys(PartnerRegistration::STATUSES))],
        ]);

        $registration->update($validated);

        return Redirect::route('admin.registrations.show', $registration)->with('status', 'registration-updated');
    }
}
