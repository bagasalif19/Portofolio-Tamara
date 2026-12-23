<x-layouts.admin :title="$isEdit ? 'Edit Project' : 'Add Project'">
    @php
        $initialMetrics = old('metrics', $project->metrics ?? []);
        if (empty($initialMetrics)) {
            $initialMetrics = [['label' => '', 'val' => '']];
        }
    @endphp

    <form method="POST"
          action="{{ $isEdit ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
          enctype="multipart/form-data"
          class="p-6 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 space-y-5 font-mono text-xs"
          x-data="{
              metrics: @js($initialMetrics),
              preview: @js($project->imageUrl())
          }">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
            <div class="sm:col-span-8 space-y-1">
                <label class="block font-semibold text-slate-700 dark:text-slate-300">Project Title *</label>
                <input type="text" name="title" value="{{ old('title', $project->title) }}" required
                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
            </div>

            <div class="sm:col-span-2 space-y-1">
                <label class="block font-semibold text-slate-700 dark:text-slate-300">Icon (Emoji)</label>
                <input type="text" name="icon" value="{{ old('icon', $project->icon ?? '📈') }}"
                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-center focus:outline-none focus:border-emerald-500">
            </div>

            <div class="sm:col-span-2 space-y-1">
                <label class="block font-semibold text-slate-700 dark:text-slate-300">Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $project->sort_order ?? 1) }}" min="0"
                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
            </div>

            <div class="sm:col-span-8 space-y-1">
                <label class="block font-semibold text-slate-700 dark:text-slate-300">Category *</label>
                <input type="text" name="category" value="{{ old('category', $project->category) }}" required
                       placeholder="e.g. Lean Manufacturing & Process Improvement"
                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
            </div>

            <div class="sm:col-span-4 space-y-1">
                <label class="block font-semibold text-slate-700 dark:text-slate-300">Year / Period *</label>
                <input type="text" name="year" value="{{ old('year', $project->year) }}" required
                       placeholder="e.g. 2024 or 2025 – Present"
                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
            </div>
        </div>

        <!-- Project Image -->
        <div class="space-y-2">
            <label class="block font-semibold text-slate-700 dark:text-slate-300">Project Cover Image (Optional · JPG/PNG/WEBP, max 4MB)</label>
            <div class="flex flex-col sm:flex-row items-start gap-4">
                <template x-if="preview">
                    <div class="w-48 h-28 rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-950 shrink-0">
                        <img :src="preview" alt="Project preview" class="w-full h-full object-cover">
                    </div>
                </template>
                <div class="space-y-2">
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                           @change="if ($event.target.files[0]) { preview = URL.createObjectURL($event.target.files[0]); }"
                           class="block text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 dark:file:bg-emerald-950 dark:file:text-emerald-300">
                    @if ($isEdit && $project->image_path)
                        <label class="inline-flex items-center gap-2 text-slate-500 cursor-pointer">
                            <input type="checkbox" name="remove_image" value="1" class="rounded border-slate-300 text-red-600">
                            <span>Remove current image</span>
                        </label>
                    @endif
                </div>
            </div>
        </div>

        <div class="space-y-1">
            <label class="block font-semibold text-slate-700 dark:text-slate-300">Short Summary *</label>
            <textarea name="summary" rows="2" required
                      class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">{{ old('summary', $project->summary) }}</textarea>
        </div>

        <div class="space-y-1">
            <label class="block font-semibold text-slate-700 dark:text-slate-300">Methodology & Execution *</label>
            <textarea name="description" rows="5" required
                      class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">{{ old('description', $project->description) }}</textarea>
        </div>

        <!-- Key Metrics Repeater -->
        <div class="space-y-3 pt-2 border-t border-slate-200 dark:border-slate-800">
            <div class="flex items-center justify-between">
                <label class="font-semibold text-slate-700 dark:text-slate-300">Key Metrics (Optional)</label>
                <button type="button" @click="metrics.push({ label: '', val: '' })"
                        class="px-3 py-1 rounded-lg border border-emerald-500/40 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-600 hover:text-white transition-colors cursor-pointer">
                    + Add Metric
                </button>
            </div>
            <div class="space-y-2">
                <template x-for="(metric, index) in metrics" :key="index">
                    <div class="grid grid-cols-12 gap-2 items-center">
                        <input type="text" :name="'metrics[' + index + '][val]'" x-model="metric.val" placeholder="Value (e.g. +15%)"
                               class="col-span-5 px-3 py-2 rounded-lg bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                        <input type="text" :name="'metrics[' + index + '][label]'" x-model="metric.label" placeholder="Label (e.g. Productivity Improvement)"
                               class="col-span-6 px-3 py-2 rounded-lg bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                        <button type="button" @click="metrics.splice(index, 1)"
                                class="col-span-1 py-2 rounded-lg text-slate-400 hover:text-red-500 cursor-pointer">✕</button>
                    </div>
                </template>
            </div>
        </div>

        <div class="space-y-1">
            <label class="block font-semibold text-slate-700 dark:text-slate-300">Methods & Tools (Comma-separated)</label>
            <input type="text" name="tech_text" value="{{ old('tech_text', implode(', ', $project->tech ?? [])) }}"
                   placeholder="Value Stream Mapping (VSM), Kaizen, Line Balancing, Advanced Excel"
                   class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
        </div>

        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('admin.projects.index') }}" class="text-slate-500 hover:text-slate-800 dark:hover:text-white">
                ← Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold transition-colors cursor-pointer">
                {{ $isEdit ? 'Update Project' : 'Create Project' }}
            </button>
        </div>
    </form>
</x-layouts.admin>
