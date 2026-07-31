<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HeroSectionController extends Controller
{
    /**
     * Display the hero section form.
     */
    public function edit(): View
    {
        return view('admin.hero.edit', [
            'hero' => HeroSection::firstOrNew(),
        ]);
    }

    /**
     * Update the hero section.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $hero = HeroSection::firstOrNew();

        if ($request->hasFile('image')) {
            if ($hero->image) {
                Storage::disk('public')->delete($hero->image);
            }

            $validated['image'] = $request->file('image')->store('hero', 'public');
        }

        $hero->fill($validated)->save();

        return Redirect::route('admin.hero.edit')->with('status', 'hero-updated');
    }
}
