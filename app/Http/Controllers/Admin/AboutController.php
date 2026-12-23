<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutController extends Controller
{
    /**
     * Show the About Me & Skills editor.
     */
    public function edit(): View
    {
        $setting = PortfolioSetting::firstOrCreate([], [
            'name' => 'Your Name',
            'short_name' => 'Your Name',
            'role' => 'Professional Role',
        ]);

        $skillGroups = [];
        foreach ($setting->hard_skills ?? [] as $category => $items) {
            $skillGroups[] = [
                'category' => (string) $category,
                'items' => implode(', ', is_array($items) ? $items : []),
            ];
        }

        if (empty($skillGroups)) {
            $skillGroups[] = ['category' => '', 'items' => ''];
        }

        $paragraphs = $setting->about_paragraphs ?? [''];
        if (empty($paragraphs)) {
            $paragraphs = [''];
        }

        $softSkillsText = implode("\n", $setting->soft_skills ?? []);

        return view('admin.about', compact('setting', 'skillGroups', 'paragraphs', 'softSkillsText'));
    }

    /**
     * Update About Me paragraphs, hard skills, and soft skills.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'about_paragraphs' => ['nullable', 'array'],
            'about_paragraphs.*' => ['nullable', 'string', 'max:2000'],
            'skill_groups' => ['nullable', 'array'],
            'skill_groups.*.category' => ['nullable', 'string', 'max:150'],
            'skill_groups.*.items' => ['nullable', 'string', 'max:2000'],
            'soft_skills_text' => ['nullable', 'string', 'max:2000'],
        ]);

        $paragraphs = collect($validated['about_paragraphs'] ?? [])
            ->map(fn (?string $p): string => trim((string) $p))
            ->filter(fn (string $p): bool => $p !== '')
            ->values()
            ->all();

        $hardSkills = [];
        foreach ($validated['skill_groups'] ?? [] as $group) {
            $category = trim((string) ($group['category'] ?? ''));
            $itemsRaw = (string) ($group['items'] ?? '');

            if ($category === '') {
                continue;
            }

            $items = collect(preg_split('/[\r\n,]+/', $itemsRaw) ?: [])
                ->map(fn (string $item): string => trim($item))
                ->filter(fn (string $item): bool => $item !== '')
                ->values()
                ->all();

            if (! empty($items)) {
                $hardSkills[$category] = $items;
            }
        }

        $softSkills = collect(preg_split('/[\r\n]+/', (string) ($validated['soft_skills_text'] ?? '')) ?: [])
            ->map(fn (string $skill): string => trim($skill))
            ->filter(fn (string $skill): bool => $skill !== '')
            ->values()
            ->all();

        $setting = PortfolioSetting::firstOrFail();
        $setting->update([
            'about_paragraphs' => $paragraphs,
            'hard_skills' => $hardSkills,
            'soft_skills' => $softSkills,
        ]);

        return redirect()
            ->route('admin.about.edit')
            ->with('success', 'About Me & Skills updated successfully.');
    }
}
