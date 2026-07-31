<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AboutSectionController extends Controller
{
    /**
     * Display the about section form.
     */
    public function edit(): View
    {
        return view('admin.about.edit', [
            'about' => AboutSection::firstOrNew(),
        ]);
    }

    /**
     * Update the about section.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $about = AboutSection::firstOrNew();

        if ($request->hasFile('image')) {
            if ($about->image) {
                Storage::disk('public')->delete($about->image);
            }

            $validated['image'] = $request->file('image')->store('about', 'public');
        }

        $about->fill($validated)->save();

        return Redirect::route('admin.about.edit')->with('status', 'about-updated');
    }
}
