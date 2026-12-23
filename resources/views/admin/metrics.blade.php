<x-layouts.admin title="Highlight Metrics">
    <div class="space-y-6 font-mono text-xs">
        <!-- Add New Metric -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">
                + Add Highlight Metric
            </h2>

            <form method="POST" action="{{ route('admin.metrics.store') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                @csrf
                <div class="sm:col-span-2 space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Value *</label>
                    <input type="text" name="value" value="{{ old('value') }}" required placeholder="e.g. 480+"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div class="sm:col-span-3 space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Label *</label>
                    <input type="text" name="label" value="{{ old('label') }}" required placeholder="e.g. Sewing Operators"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div class="sm:col-span-4 space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Description</label>
                    <input type="text" name="description" value="{{ old('description') }}" placeholder="Short context..."
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div class="sm:col-span-1 space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $metrics->count() + 1) }}" min="0"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="w-full py-2 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold transition-colors cursor-pointer">
                        Add
                    </button>
                </div>
            </form>
        </div>

        <!-- Existing Metrics -->
        <div class="space-y-3">
            @forelse ($metrics as $metric)
                <div class="p-5 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800">
                    <form method="POST" action="{{ route('admin.metrics.update', $metric) }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                        @csrf
                        @method('PUT')
                        <div class="sm:col-span-2 space-y-1">
                            <label class="block text-[11px] text-slate-400">Value</label>
                            <input type="text" name="value" value="{{ $metric->value }}" required
                                   class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-emerald-600 dark:text-emerald-400 font-bold focus:outline-none focus:border-emerald-500">
                        </div>
                        <div class="sm:col-span-3 space-y-1">
                            <label class="block text-[11px] text-slate-400">Label</label>
                            <input type="text" name="label" value="{{ $metric->label }}" required
                                   class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                        </div>
                        <div class="sm:col-span-4 space-y-1">
                            <label class="block text-[11px] text-slate-400">Description</label>
                            <input type="text" name="description" value="{{ $metric->description }}"
                                   class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                        </div>
                        <div class="sm:col-span-1 space-y-1">
                            <label class="block text-[11px] text-slate-400">Order</label>
                            <input type="number" name="sort_order" value="{{ $metric->sort_order }}" min="0"
                                   class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                        </div>
                        <div class="sm:col-span-2 flex gap-2">
                            <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-slate-800 dark:bg-emerald-600 hover:bg-emerald-600 dark:hover:bg-emerald-500 text-white font-semibold transition-colors cursor-pointer">
                                Save
                            </button>
                            <button type="button"
                                    onclick="if (confirm('Delete this metric?')) document.getElementById('delete-metric-{{ $metric->id }}').submit();"
                                    class="py-2 px-3 rounded-xl border border-red-500/30 text-red-500 hover:bg-red-50 dark:hover:bg-red-950/40 cursor-pointer" title="Delete">
                                ✕
                            </button>
                        </div>
                    </form>
                    <form id="delete-metric-{{ $metric->id }}" method="POST" action="{{ route('admin.metrics.destroy', $metric) }}" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            @empty
                <p class="text-center text-slate-400 py-8">No highlight metrics yet.</p>
            @endforelse
        </div>
    </div>
</x-layouts.admin>
