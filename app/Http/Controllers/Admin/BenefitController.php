<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Benefit;
use App\Support\Icons;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class BenefitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.benefits.index', [
            'benefits' => Benefit::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.benefits.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);

        Benefit::create($validated);

        return Redirect::route('admin.benefits.index')->with('status', 'benefit-created');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Benefit $benefit): View
    {
        return view('admin.benefits.edit', [
            'benefit' => $benefit,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Benefit $benefit): RedirectResponse
    {
        $validated = $this->validated($request);

        $benefit->update($validated);

        return Redirect::route('admin.benefits.index')->with('status', 'benefit-updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Benefit $benefit): RedirectResponse
    {
        $benefit->delete();

        return Redirect::route('admin.benefits.index')->with('status', 'benefit-deleted');
    }

    /**
     * Validate the incoming request data.
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'icon' => ['required', 'string', 'in:'.implode(',', array_keys(Icons::OPTIONS))],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
