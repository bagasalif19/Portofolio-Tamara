<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CredentialController extends Controller
{
    /**
     * Display certifications and leadership/organizational experiences.
     */
    public function index(): View
    {
        $certifications = Certification::orderBy('sort_order')->orderBy('id')->get();
        $organizations = Organization::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.credentials', compact('certifications', 'organizations'));
    }

    /**
     * Store a new certification.
     */
    public function storeCertification(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'issuer' => ['required', 'string', 'max:150'],
            'credential' => ['nullable', 'string', 'max:500'],
            'date' => ['required', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['verified'] = true;
        $validated['sort_order'] = $validated['sort_order'] ?? (Certification::max('sort_order') + 1);

        Certification::create($validated);

        return redirect()
            ->route('admin.credentials.index')
            ->with('success', 'Certification added successfully.');
    }

    /**
     * Update an existing certification.
     */
    public function updateCertification(Request $request, Certification $certification): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'issuer' => ['required', 'string', 'max:150'],
            'credential' => ['nullable', 'string', 'max:500'],
            'date' => ['required', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $certification->update($validated);

        return redirect()
            ->route('admin.credentials.index')
            ->with('success', 'Certification updated successfully.');
    }

    /**
     * Delete a certification.
     */
    public function destroyCertification(Certification $certification): RedirectResponse
    {
        $certification->delete();

        return redirect()
            ->route('admin.credentials.index')
            ->with('success', 'Certification deleted successfully.');
    }

    /**
     * Store a new organizational / leadership experience.
     */
    public function storeOrganization(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'string', 'max:150'],
            'org' => ['required', 'string', 'max:150'],
            'period' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? (Organization::max('sort_order') + 1);

        Organization::create($validated);

        return redirect()
            ->route('admin.credentials.index')
            ->with('success', 'Organization experience added successfully.');
    }

    /**
     * Update an existing organizational / leadership experience.
     */
    public function updateOrganization(Request $request, Organization $organization): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'string', 'max:150'],
            'org' => ['required', 'string', 'max:150'],
            'period' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $organization->update($validated);

        return redirect()
            ->route('admin.credentials.index')
            ->with('success', 'Organization experience updated successfully.');
    }

    /**
     * Delete an organizational / leadership experience.
     */
    public function destroyOrganization(Organization $organization): RedirectResponse
    {
        $organization->delete();

        return redirect()
            ->route('admin.credentials.index')
            ->with('success', 'Organization experience deleted successfully.');
    }
}
