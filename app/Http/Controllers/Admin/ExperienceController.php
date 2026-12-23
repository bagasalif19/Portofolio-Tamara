<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    /**
     * Display a listing of work experiences.
     */
    public function index(): View
    {
        $experiences = Experience::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.experiences.index', compact('experiences'));
    }

    /**
     * Show the form for creating a new work experience.
     */
    public function create(): View
    {
        $nextOrder = Experience::max('sort_order') + 1;

        return view('admin.experiences.form', [
            'experience' => new Experience(['sort_order' => $nextOrder]),
            'isEdit' => false,
        ]);
    }

    /**
     * Store a newly created work experience.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateExperience($request);

        Experience::create($data);

        return redirect()
            ->route('admin.experiences.index')
            ->with('success', 'Work experience added successfully.');
    }

    /**
     * Show the form for editing an existing work experience.
     */
    public function edit(Experience $experience): View
    {
        return view('admin.experiences.form', [
            'experience' => $experience,
            'isEdit' => true,
        ]);
    }

    /**
     * Update an existing work experience.
     */
    public function update(Request $request, Experience $experience): RedirectResponse
    {
        $data = $this->validateExperience($request);

        $experience->update($data);

        return redirect()
            ->route('admin.experiences.index')
            ->with('success', 'Work experience updated successfully.');
    }

    /**
     * Remove a work experience.
     */
    public function destroy(Experience $experience): RedirectResponse
    {
        $experience->delete();

        return redirect()
            ->route('admin.experiences.index')
            ->with('success', 'Work experience deleted successfully.');
    }

    /**
     * Validate and normalize experience input.
     *
     * @return array<string, mixed>
     */
    private function validateExperience(Request $request): array
    {
        $validated = $request->validate([
            'role' => ['required', 'string', 'max:150'],
            'company' => ['required', 'string', 'max:150'],
            'period' => ['required', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:150'],
            'bullets_text' => ['nullable', 'string', 'max:5000'],
            'tags_text' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $bullets = collect(preg_split('/\r\n|\r|\n/', (string) ($validated['bullets_text'] ?? '')) ?: [])
            ->map(fn (string $line): string => ltrim(trim($line), "-•▹* \t"))
            ->filter(fn (string $line): bool => $line !== '')
            ->values()
            ->all();

        $tags = collect(preg_split('/[\r\n,]+/', (string) ($validated['tags_text'] ?? '')) ?: [])
            ->map(function (string $tag): string {
                $clean = trim($tag);
                if ($clean === '') {
                    return '';
                }

                return str_starts_with($clean, '#') ? $clean : '#'.$clean;
            })
            ->filter(fn (string $tag): bool => $tag !== '')
            ->values()
            ->all();

        return [
            'role' => $validated['role'],
            'company' => $validated['company'],
            'period' => $validated['period'],
            'location' => $validated['location'] ?? null,
            'bullets' => $bullets,
            'tags' => $tags,
            'sort_order' => $validated['sort_order'] ?? 0,
        ];
    }
}
