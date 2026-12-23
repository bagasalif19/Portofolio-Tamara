<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioMetric;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MetricController extends Controller
{
    /**
     * Display the highlight metrics manager.
     */
    public function index(): View
    {
        $metrics = PortfolioMetric::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.metrics', compact('metrics'));
    }

    /**
     * Store a new highlight metric.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'value' => ['required', 'string', 'max:50'],
            'label' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:200'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? (PortfolioMetric::max('sort_order') + 1);

        PortfolioMetric::create($validated);

        return redirect()
            ->route('admin.metrics.index')
            ->with('success', 'Metric added successfully.');
    }

    /**
     * Update an existing highlight metric.
     */
    public function update(Request $request, PortfolioMetric $metric): RedirectResponse
    {
        $validated = $request->validate([
            'value' => ['required', 'string', 'max:50'],
            'label' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:200'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $metric->update($validated);

        return redirect()
            ->route('admin.metrics.index')
            ->with('success', 'Metric updated successfully.');
    }

    /**
     * Delete a highlight metric.
     */
    public function destroy(PortfolioMetric $metric): RedirectResponse
    {
        $metric->delete();

        return redirect()
            ->route('admin.metrics.index')
            ->with('success', 'Metric deleted successfully.');
    }
}
