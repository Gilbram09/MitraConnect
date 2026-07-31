<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RegistrationStep;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class RegistrationStepController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.registration-steps.index', [
            'steps' => RegistrationStep::orderBy('step')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.registration-steps.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);

        RegistrationStep::create($validated);

        return Redirect::route('admin.registration-steps.index')->with('status', 'step-created');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RegistrationStep $registrationStep): View
    {
        return view('admin.registration-steps.edit', [
            'step' => $registrationStep,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RegistrationStep $registrationStep): RedirectResponse
    {
        $validated = $this->validated($request);

        $registrationStep->update($validated);

        return Redirect::route('admin.registration-steps.index')->with('status', 'step-updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RegistrationStep $registrationStep): RedirectResponse
    {
        $registrationStep->delete();

        return Redirect::route('admin.registration-steps.index')->with('status', 'step-deleted');
    }

    /**
     * Validate the incoming request data.
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'step' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
