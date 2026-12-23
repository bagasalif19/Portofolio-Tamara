<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Show the profile, hero, and education editor.
     */
    public function edit(): View
    {
        $setting = PortfolioSetting::firstOrCreate([], [
            'name' => 'Your Name',
            'short_name' => 'Your Name',
            'role' => 'Professional Role',
        ]);

        return view('admin.profile', compact('setting'));
    }

    /**
     * Update profile, hero, contact links, avatar, and education details.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'short_name' => ['required', 'string', 'max:100'],
            'role' => ['required', 'string', 'max:200'],
            'tagline' => ['nullable', 'string', 'max:300'],
            'current_position' => ['nullable', 'string', 'max:200'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'location' => ['nullable', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'url', 'max:255'],
            'email' => ['nullable', 'email', 'max:150'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'portfolio_url' => ['nullable', 'url', 'max:255'],
            'resume_url' => ['nullable', 'url', 'max:255'],
            'degree_badge' => ['nullable', 'string', 'max:200'],
            'footer_subtitle' => ['nullable', 'string', 'max:255'],
            'education_degree' => ['nullable', 'string', 'max:200'],
            'education_institution' => ['nullable', 'string', 'max:200'],
            'education_period' => ['nullable', 'string', 'max:100'],
            'education_gpa' => ['nullable', 'string', 'max:50'],
            'education_final_project' => ['nullable', 'string', 'max:1000'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'cv' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        $setting = PortfolioSetting::firstOrFail();

        if (! empty($validated['phone'])) {
            $digits = preg_replace('/\D+/', '', $validated['phone']);
            $validated['phone_digits'] = $digits;

            if (empty($validated['whatsapp']) && ! empty($digits)) {
                $validated['whatsapp'] = 'https://wa.me/'.$digits;
            }
        }

        if ($request->hasFile('avatar')) {
            if (
                ! empty($setting->avatar_path)
                && ! str_starts_with($setting->avatar_path, 'images/')
                && ! str_starts_with($setting->avatar_path, 'http')
            ) {
                Storage::disk('public')->delete($setting->avatar_path);
            }

            $validated['avatar_path'] = $request->file('avatar')->store('uploads/avatars', 'public');
        }

        if ($request->boolean('remove_cv') && ! empty($setting->cv_path)) {
            Storage::disk('public')->delete($setting->cv_path);
            $validated['cv_path'] = null;
        }

        if ($request->hasFile('cv')) {
            if (! empty($setting->cv_path)) {
                Storage::disk('public')->delete($setting->cv_path);
            }

            $validated['cv_path'] = $request->file('cv')->store('uploads/cv', 'public');
        }

        unset($validated['avatar'], $validated['cv']);

        $setting->update($validated);

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Profile & education settings updated successfully.');
    }
}
