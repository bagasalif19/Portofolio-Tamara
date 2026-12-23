<x-layouts.admin :title="$isEdit ? 'Edit Work Experience' : 'Add Work Experience'">
    <form method="POST"
          action="{{ $isEdit ? route('admin.experiences.update', $experience) : route('admin.experiences.store') }}"
          class="p-6 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 space-y-5 font-mono text-xs">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1">
                <label class="block font-semibold text-slate-700 dark:text-slate-300">Role / Position *</label>
                <input type="text" name="role" value="{{ old('role', $experience->role) }}" required
                       placeholder="e.g. Management Trainee – Production"
                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
            </div>

            <div class="space-y-1">
                <label class="block font-semibold text-slate-700 dark:text-slate-300">Company *</label>
                <input type="text" name="company" value="{{ old('company', $experience->company) }}" required
                       placeholder="e.g. PT Shoenary Javanesia Inc"
                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
            </div>

            <div class="space-y-1">
                <label class="block font-semibold text-slate-700 dark:text-slate-300">Period *</label>
                <input type="text" name="period" value="{{ old('period', $experience->period) }}" required
                       placeholder="e.g. Oct 2025 – Present"
                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div class="col-span-2 space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Location</label>
                    <input type="text" name="location" value="{{ old('location', $experience->location) }}"
                           placeholder="e.g. Temanggung, Central Java"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div class="space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $experience->sort_order ?? 1) }}" min="0"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>
            </div>
        </div>

        <div class="space-y-1">
            <label class="block font-semibold text-slate-700 dark:text-slate-300">Responsibilities & Achievements (One bullet per line)</label>
            <textarea name="bullets_text" rows="7"
                      placeholder="Planned manpower requirements across 12 production lines..."
                      class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">{{ old('bullets_text', implode("\n", $experience->bullets ?? [])) }}</textarea>
        </div>

        <div class="space-y-1">
            <label class="block font-semibold text-slate-700 dark:text-slate-300">Tags (Comma-separated)</label>
            <input type="text" name="tags_text" value="{{ old('tags_text', implode(', ', $experience->tags ?? [])) }}"
                   placeholder="#ProductionPlanning, #ManpowerPlanning, #LeanManufacturing"
                   class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
        </div>

        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('admin.experiences.index') }}" class="text-slate-500 hover:text-slate-800 dark:hover:text-white">
                ← Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold transition-colors cursor-pointer">
                {{ $isEdit ? 'Update Experience' : 'Create Experience' }}
            </button>
        </div>
    </form>
</x-layouts.admin>
