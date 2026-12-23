<x-layouts.admin title="Contact Messages Inbox">
    <div class="space-y-5 font-mono text-xs">
        <div class="flex items-center justify-between">
            <p class="text-slate-500 dark:text-slate-400">
                Unread messages: <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ $unreadCount }}</span>
            </p>
        </div>

        <div class="space-y-4">
            @forelse ($messages as $msg)
                <div class="p-5 rounded-2xl bg-white dark:bg-slate-900/60 border {{ $msg->is_read ? 'border-slate-200 dark:border-slate-800' : 'border-emerald-500/50' }} space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100 dark:border-slate-800">
                        <div class="space-y-0.5">
                            <div class="flex items-center gap-2">
                                @if (!$msg->is_read)
                                    <span class="px-2 py-0.5 rounded bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-300 text-[10px] font-bold">NEW</span>
                                @endif
                                <span class="font-sans font-bold text-sm text-slate-900 dark:text-white">{{ $msg->name }}</span>
                                <a href="mailto:{{ $msg->email }}" class="text-emerald-600 dark:text-emerald-400 hover:underline">{{ $msg->email }}</a>
                            </div>
                            @if ($msg->subject)
                                <p class="text-slate-500 dark:text-slate-400">Subject: {{ $msg->subject }}</p>
                            @endif
                        </div>
                        <span class="text-[11px] text-slate-400 shrink-0">
                            {{ $msg->created_at->format('d M Y, H:i') }}
                        </span>
                    </div>

                    <p class="font-sans text-sm text-slate-700 dark:text-slate-300 whitespace-pre-line leading-relaxed">{{ $msg->message }}</p>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                        <a href="mailto:{{ $msg->email }}?subject={{ rawurlencode('Re: Portfolio Inquiry') }}"
                           class="text-emerald-600 dark:text-emerald-400 hover:underline font-semibold">
                            Reply via Email ↗
                        </a>

                        <div class="flex items-center gap-2">
                            <form method="POST" action="{{ route('admin.messages.toggle-read', $msg) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 hover:border-emerald-500 text-slate-600 dark:text-slate-300 cursor-pointer">
                                    {{ $msg->is_read ? 'Mark Unread' : 'Mark Read' }}
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" onsubmit="return confirm('Delete this message?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-500/30 text-red-500 hover:bg-red-50 dark:hover:bg-red-950/40 cursor-pointer">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-10 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 text-center text-slate-400">
                    Your inbox is empty.
                </div>
            @endforelse
        </div>

        @if ($messages->hasPages())
            <div class="pt-2">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
