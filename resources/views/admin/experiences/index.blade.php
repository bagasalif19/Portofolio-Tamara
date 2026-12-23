<x-layouts.admin title="Work Experience">
    <div class="space-y-5 font-mono text-xs">
        <div class="flex items-center justify-between gap-4">
            <p class="text-slate-500 dark:text-slate-400">
                Lower order numbers appear first on the portfolio.
            </p>
            <a href="{{ route('admin.experiences.create') }}"
               class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold transition-colors shrink-0">
                + Add Experience
            </a>
        </div>

        <div class="space-y-4">
            @forelse ($experiences as $exp)
                <div class="p-5 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="space-y-2 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-500 text-[11px]">#{{ $exp->sort_order }}</span>
                            <h3 class="font-sans font-bold text-base text-slate-900 dark:text-white">{{ $exp->role }}</h3>
                        </div>
                        <p class="text-emerald-600 dark:text-emerald-400 font-semibold">
                            {{ $exp->company }} <span class="text-slate-400 font-normal">· {{ $exp->location }} · {{ $exp->period }}</span>
                        </p>
                        <p class="text-slate-500 dark:text-slate-400">
                            {{ count($exp->bullets ?? []) }} bullet points · {{ count($exp->tags ?? []) }} tags
                        </p>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('admin.experiences.edit', $exp) }}"
                           class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 hover:border-emerald-500 text-slate-700 dark:text-slate-200 transition-colors">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.experiences.destroy', $exp) }}" onsubmit="return confirm('Delete this experience?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3.5 py-2 rounded-xl border border-red-500/30 text-red-500 hover:bg-red-50 dark:hover:bg-red-950/40 cursor-pointer">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-10 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 text-center text-slate-400">
                    No work experiences yet.
                </div>
            @endforelse
        </div>
    </div>
</x-layouts.admin>
