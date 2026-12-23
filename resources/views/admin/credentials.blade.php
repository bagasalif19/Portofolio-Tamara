<x-layouts.admin title="Certifications & Leadership">
    <div class="space-y-10 font-mono text-xs">
        <!-- CERTIFICATIONS -->
        <section class="space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">
                01. Certifications & Training
            </h2>

            <!-- Add Certification -->
            <form method="POST" action="{{ route('admin.certifications.store') }}"
                  class="p-5 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                @csrf
                <div class="sm:col-span-4 space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Title *</label>
                    <input type="text" name="title" required placeholder="Certification title"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div class="sm:col-span-3 space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Issuer *</label>
                    <input type="text" name="issuer" required placeholder="Organization / Institution"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div class="sm:col-span-2 space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Date *</label>
                    <input type="text" name="date" required placeholder="2024"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div class="sm:col-span-1 space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Order</label>
                    <input type="number" name="sort_order" value="{{ $certifications->count() + 1 }}" min="0"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="w-full py-2 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold cursor-pointer">
                        + Add
                    </button>
                </div>
                <div class="sm:col-span-12 space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Credential / Focus Details</label>
                    <input type="text" name="credential" placeholder="Short summary of skills or credential ID"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>
            </form>

            <!-- List Certifications -->
            <div class="space-y-3">
                @foreach ($certifications as $cert)
                    <div class="p-5 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800">
                        <form method="POST" action="{{ route('admin.certifications.update', $cert) }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                            @csrf
                            @method('PUT')
                            <div class="sm:col-span-4 space-y-1">
                                <label class="block text-[11px] text-slate-400">Title</label>
                                <input type="text" name="title" value="{{ $cert->title }}" required
                                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                            </div>
                            <div class="sm:col-span-3 space-y-1">
                                <label class="block text-[11px] text-slate-400">Issuer</label>
                                <input type="text" name="issuer" value="{{ $cert->issuer }}" required
                                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                            </div>
                            <div class="sm:col-span-2 space-y-1">
                                <label class="block text-[11px] text-slate-400">Date</label>
                                <input type="text" name="date" value="{{ $cert->date }}" required
                                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                            </div>
                            <div class="sm:col-span-1 space-y-1">
                                <label class="block text-[11px] text-slate-400">Order</label>
                                <input type="number" name="sort_order" value="{{ $cert->sort_order }}" min="0"
                                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                            </div>
                            <div class="sm:col-span-2 flex gap-2">
                                <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-slate-800 dark:bg-emerald-600 hover:bg-emerald-600 text-white font-semibold cursor-pointer">Save</button>
                                <button type="button" onclick="if (confirm('Delete certification?')) document.getElementById('del-cert-{{ $cert->id }}').submit();"
                                        class="py-2 px-3 rounded-xl border border-red-500/30 text-red-500 hover:bg-red-50 dark:hover:bg-red-950/40 cursor-pointer">✕</button>
                            </div>
                            <div class="sm:col-span-12 space-y-1">
                                <label class="block text-[11px] text-slate-400">Credential Details</label>
                                <input type="text" name="credential" value="{{ $cert->credential }}"
                                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                            </div>
                        </form>
                        <form id="del-cert-{{ $cert->id }}" method="POST" action="{{ route('admin.certifications.destroy', $cert) }}" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- ORGANIZATIONS & LEADERSHIP -->
        <section class="space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">
                02. Leadership & Organizational Experience
            </h2>

            <!-- Add Organization -->
            <form method="POST" action="{{ route('admin.organizations.store') }}"
                  class="p-5 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                @csrf
                <div class="sm:col-span-4 space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Role *</label>
                    <input type="text" name="role" required placeholder="e.g. Deputy General Treasurer"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>
                <div class="sm:col-span-3 space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Organization *</label>
                    <input type="text" name="org" required placeholder="e.g. LEM FTI UII"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>
                <div class="sm:col-span-2 space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Period *</label>
                    <input type="text" name="period" required placeholder="Jul 2023 – Jan 2024"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>
                <div class="sm:col-span-1 space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Order</label>
                    <input type="number" name="sort_order" value="{{ $organizations->count() + 1 }}" min="0"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="w-full py-2 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold cursor-pointer">
                        + Add
                    </button>
                </div>
                <div class="sm:col-span-12 space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Description</label>
                    <textarea name="description" rows="2" placeholder="Responsibilities and impact..."
                              class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white"></textarea>
                </div>
            </form>

            <!-- List Organizations -->
            <div class="space-y-3">
                @foreach ($organizations as $org)
                    <div class="p-5 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800">
                        <form method="POST" action="{{ route('admin.organizations.update', $org) }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                            @csrf
                            @method('PUT')
                            <div class="sm:col-span-4 space-y-1">
                                <label class="block text-[11px] text-slate-400">Role</label>
                                <input type="text" name="role" value="{{ $org->role }}" required
                                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                            </div>
                            <div class="sm:col-span-3 space-y-1">
                                <label class="block text-[11px] text-slate-400">Organization</label>
                                <input type="text" name="org" value="{{ $org->org }}" required
                                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                            </div>
                            <div class="sm:col-span-2 space-y-1">
                                <label class="block text-[11px] text-slate-400">Period</label>
                                <input type="text" name="period" value="{{ $org->period }}" required
                                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                            </div>
                            <div class="sm:col-span-1 space-y-1">
                                <label class="block text-[11px] text-slate-400">Order</label>
                                <input type="number" name="sort_order" value="{{ $org->sort_order }}" min="0"
                                       class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">
                            </div>
                            <div class="sm:col-span-2 flex gap-2">
                                <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-slate-800 dark:bg-emerald-600 hover:bg-emerald-600 text-white font-semibold cursor-pointer">Save</button>
                                <button type="button" onclick="if (confirm('Delete organization?')) document.getElementById('del-org-{{ $org->id }}').submit();"
                                        class="py-2 px-3 rounded-xl border border-red-500/30 text-red-500 hover:bg-red-50 dark:hover:bg-red-950/40 cursor-pointer">✕</button>
                            </div>
                            <div class="sm:col-span-12 space-y-1">
                                <label class="block text-[11px] text-slate-400">Description</label>
                                <textarea name="description" rows="2"
                                          class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white">{{ $org->description }}</textarea>
                            </div>
                        </form>
                        <form id="del-org-{{ $org->id }}" method="POST" action="{{ route('admin.organizations.destroy', $org) }}" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-layouts.admin>
