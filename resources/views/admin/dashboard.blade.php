<x-layouts.admin title="Dashboard Overview">
    <!-- Welcome Banner -->
    <div class="p-6 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <p class="font-mono text-xs text-emerald-600 dark:text-emerald-400 font-semibold">WELCOME BACK</p>
            <h2 class="text-xl font-bold text-slate-900 dark:text-white">
                {{ $setting->name ?? auth()->user()->name }}
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                Manage every section of your public portfolio freely from here.
            </p>
        </div>
        <a href="{{ route('admin.profile.edit') }}"
           class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-mono text-xs font-semibold transition-colors text-center shrink-0">
            Edit Profile & Hero →
        </a>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.experiences.index') }}" class="p-5 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 hover:border-emerald-500/40 transition-colors space-y-1">
            <p class="font-mono text-xs text-slate-500 dark:text-slate-400">Experiences</p>
            <p class="font-mono text-2xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ $stats['experiences'] }}</p>
        </a>

        <a href="{{ route('admin.projects.index') }}" class="p-5 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 hover:border-emerald-500/40 transition-colors space-y-1">
            <p class="font-mono text-xs text-slate-500 dark:text-slate-400">Projects</p>
            <p class="font-mono text-2xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ $stats['projects'] }}</p>
        </a>

        <a href="{{ route('admin.metrics.index') }}" class="p-5 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 hover:border-emerald-500/40 transition-colors space-y-1">
            <p class="font-mono text-xs text-slate-500 dark:text-slate-400">Metrics</p>
            <p class="font-mono text-2xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ $stats['metrics'] }}</p>
        </a>

        <a href="{{ route('admin.messages.index') }}" class="p-5 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 hover:border-emerald-500/40 transition-colors space-y-1">
            <p class="font-mono text-xs text-slate-500 dark:text-slate-400">Unread Messages</p>
            <p class="font-mono text-2xl font-extrabold text-emerald-600 dark:text-emerald-400">
                {{ $stats['unread_messages'] }}
                <span class="text-xs font-normal text-slate-400">/ {{ $stats['total_messages'] }}</span>
            </p>
        </a>
    </div>

    <!-- Quick Links & Recent Messages -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 space-y-4">
            <h3 class="font-mono text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                Quick Actions
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 font-mono text-xs">
                <a href="{{ route('admin.projects.create') }}" class="p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 hover:border-emerald-500/50 transition-colors">
                    + Add New Project
                </a>
                <a href="{{ route('admin.experiences.create') }}" class="p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 hover:border-emerald-500/50 transition-colors">
                    + Add Work Experience
                </a>
                <a href="{{ route('admin.about.edit') }}" class="p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 hover:border-emerald-500/50 transition-colors">
                    ✎ Edit About & Skills
                </a>
                <a href="{{ route('admin.credentials.index') }}" class="p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 hover:border-emerald-500/50 transition-colors">
                    ✎ Edit Certs & Leadership
                </a>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-mono text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                    Recent Contact Messages
                </h3>
                <a href="{{ route('admin.messages.index') }}" class="font-mono text-xs text-emerald-600 dark:text-emerald-400 hover:underline">
                    View All →
                </a>
            </div>

            @forelse ($recentMessages as $msg)
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200/70 dark:border-slate-800 space-y-1">
                    <div class="flex items-center justify-between gap-2 font-mono text-xs">
                        <span class="font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                            @if (!$msg->is_read)
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            @endif
                            {{ $msg->name }}
                        </span>
                        <span class="text-[11px] text-slate-400">{{ $msg->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-300 line-clamp-2">{{ $msg->message }}</p>
                </div>
            @empty
                <p class="font-mono text-xs text-slate-400 py-4 text-center">No contact messages yet.</p>
            @endforelse
        </div>
    </div>
</x-layouts.admin>
