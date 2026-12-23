<x-layouts.admin title="Account & Security">
    <form method="POST" action="{{ route('admin.account.update') }}"
          class="max-w-xl p-6 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 space-y-5 font-mono text-xs">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">
                Owner Login Credentials
            </h2>

            <div class="space-y-1">
                <label class="block font-semibold text-slate-700 dark:text-slate-300">Account Name *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
            </div>

            <div class="space-y-1">
                <label class="block font-semibold text-slate-700 dark:text-slate-300">Login Email *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-200 dark:border-slate-800 space-y-4">
            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">
                    Change Password (Optional)
                </h2>
                <p class="text-[11px] text-slate-400 mt-0.5">Leave blank to keep your current password.</p>
            </div>

            <div class="space-y-1">
                <label class="block font-semibold text-slate-700 dark:text-slate-300">Current Password</label>
                <input type="password" name="current_password" autocomplete="current-password"
                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
            </div>

            <div class="space-y-1">
                <label class="block font-semibold text-slate-700 dark:text-slate-300">New Password (min 8 characters)</label>
                <input type="password" name="password" autocomplete="new-password"
                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
            </div>

            <div class="space-y-1">
                <label class="block font-semibold text-slate-700 dark:text-slate-300">Confirm New Password</label>
                <input type="password" name="password_confirmation" autocomplete="new-password"
                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
            </div>
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold transition-colors cursor-pointer">
                Update Account
            </button>
        </div>
    </form>
</x-layouts.admin>
