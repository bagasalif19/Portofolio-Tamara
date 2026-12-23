<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects and case studies.
     */
    public function index(): View
    {
        $projects = Project::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new project.
     */
    public function create(): View
    {
        $nextOrder = Project::max('sort_order') + 1;

        return view('admin.projects.form', [
            'project' => new Project([
                'icon' => '📈',
                'sort_order' => $nextOrder,
                'metrics' => [['label' => '', 'val' => '']],
            ]),
            'isEdit' => false,
        ]);
    }

    /**
     * Store a newly created project.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProject($request);

        $baseSlug = Str::slug($data['title']);
        $slug = $baseSlug !== '' ? $baseSlug : 'project';
        $counter = 1;
        while (Project::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }
        $data['slug'] = $slug;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('uploads/projects', 'public');
        }

        Project::create($data);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project added successfully.');
    }

    /**
     * Show the form for editing an existing project.
     */
    public function edit(Project $project): View
    {
        return view('admin.projects.form', [
            'project' => $project,
            'isEdit' => true,
        ]);
    }

    /**
     * Update an existing project.
     */
    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $this->validateProject($request);

        if ($request->boolean('remove_image')) {
            $this->deleteStoredImage($project->image_path);
            $data['image_path'] = null;
        }

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($project->image_path);
            $data['image_path'] = $request->file('image')->store('uploads/projects', 'public');
        }

        $project->update($data);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project updated successfully.');
    }

    /**
     * Remove a project and its uploaded image.
     */
    public function destroy(Project $project): RedirectResponse
    {
        $this->deleteStoredImage($project->image_path);
        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project deleted successfully.');
    }

    /**
     * Validate and normalize project input.
     *
     * @return array<string, mixed>
     */
    private function validateProject(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:150'],
            'year' => ['required', 'string', 'max:50'],
            'icon' => ['nullable', 'string', 'max:16'],
            'summary' => ['required', 'string', 'max:1000'],
            'description' => ['required', 'string', 'max:5000'],
            'metrics' => ['nullable', 'array'],
            'metrics.*.label' => ['nullable', 'string', 'max:100'],
            'metrics.*.val' => ['nullable', 'string', 'max:100'],
            'tech_text' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $metrics = collect($validated['metrics'] ?? [])
            ->map(fn (array $m): array => [
                'label' => trim((string) ($m['label'] ?? '')),
                'val' => trim((string) ($m['val'] ?? '')),
            ])
            ->filter(fn (array $m): bool => $m['label'] !== '' && $m['val'] !== '')
            ->values()
            ->all();

        $tech = collect(preg_split('/[\r\n,]+/', (string) ($validated['tech_text'] ?? '')) ?: [])
            ->map(fn (string $t): string => trim($t))
            ->filter(fn (string $t): bool => $t !== '')
            ->values()
            ->all();

        return [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'year' => $validated['year'],
            'icon' => trim((string) ($validated['icon'] ?? '')) ?: '📈',
            'summary' => $validated['summary'],
            'description' => $validated['description'],
            'metrics' => $metrics,
            'tech' => $tech,
            'sort_order' => $validated['sort_order'] ?? 0,
        ];
    }

    /**
     * Delete a previously uploaded image from the public storage disk.
     */
    private function deleteStoredImage(?string $path): void
    {
        if (
            ! empty($path)
            && ! str_starts_with($path, 'images/')
            && ! str_starts_with($path, 'http')
        ) {
            Storage::disk('public')->delete($path);
        }
    }
}
