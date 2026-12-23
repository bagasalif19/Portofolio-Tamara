<x-layouts.admin title="Profile, Hero & Education">
    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="space-y-6 font-mono text-xs">
        @csrf
        @method('PUT')

        <!-- Identity & Avatar -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 space-y-5"
             x-data="{ preview: '{{ $setting->avatarUrl() }}' }">
            <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">
                01. Hero & Identity
            </h2>

            <div class="flex flex-col sm:flex-row items-start gap-6">
                <div class="shrink-0 space-y-2">
                    <div class="w-32 aspect-[3/4] rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800">
                        <img :src="preview" alt="Avatar preview" class="w-full h-full object-cover object-center">
                    </div>
                    <label class="block text-center px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 hover:border-emerald-500 cursor-pointer text-[11px]">
                        <span>Change Photo</span>
                        <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="hidden"
                               @change="if ($event.target.files[0]) { preview = URL.createObjectURL($event.target.files[0]); }">
                    </label>
                    <p class="text-[10px] text-slate-400 text-center">JPG/PNG/WEBP, max 3MB</p>
                </div>

                <div class="flex-1 w-full grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="block font-semibold text-slate-700 dark:text-slate-300">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name', $setting->name) }}" required
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                    </div>

                    <div class="space-y-1">
                        <label class="block font-semibold text-slate-700 dark:text-slate-300">Short Name *</label>
                        <input type="text" name="short_name" value="{{ old('short_name', $setting->short_name) }}" required
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                    </div>

                    <div class="sm:col-span-2 space-y-1">
                        <label class="block font-semibold text-slate-700 dark:text-slate-300">Headline / Role *</label>
                        <input type="text" name="role" value="{{ old('role', $setting->role) }}" required
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                    </div>

                    <div class="sm:col-span-2 space-y-1">
                        <label class="block font-semibold text-slate-700 dark:text-slate-300">Current Position Badge</label>
                        <input type="text" name="current_position" value="{{ old('current_position', $setting->current_position) }}"
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                    </div>

                    <div class="sm:col-span-2 space-y-1">
                        <label class="block font-semibold text-slate-700 dark:text-slate-300">Degree Badge</label>
                        <input type="text" name="degree_badge" value="{{ old('degree_badge', $setting->degree_badge) }}"
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                    </div>
                </div>
            </div>

            <div class="space-y-1">
                <label class="block font-semibold text-slate-700 dark:text-slate-300">Hero Summary</label>
                <textarea name="summary" rows="4"
                          class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">{{ old('summary', $setting->summary) }}</textarea>
            </div>
        </div>

        <!-- Contact & Social Links -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">
                02. Contact & Links
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Public Email</label>
                    <input type="email" name="email" value="{{ old('email', $setting->email) }}"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>

                <div class="space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Phone / WhatsApp Display</label>
                    <input type="text" name="phone" value="{{ old('phone', $setting->phone) }}" placeholder="+62 822-3422-1320"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>

                <div class="space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">WhatsApp URL</label>
                    <input type="url" name="whatsapp" value="{{ old('whatsapp', $setting->whatsapp) }}" placeholder="https://wa.me/628..."
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>

                <div class="space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Location</label>
                    <input type="text" name="location" value="{{ old('location', $setting->location) }}"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>

                <div class="space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">LinkedIn URL</label>
                    <input type="url" name="linkedin" value="{{ old('linkedin', $setting->linkedin) }}"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>

                <div class="space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Canva Portfolio URL</label>
                    <input type="url" name="portfolio_url" value="{{ old('portfolio_url', $setting->portfolio_url) }}"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>

                <div class="sm:col-span-2 space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Footer Subtitle</label>
                    <input type="text" name="footer_subtitle" value="{{ old('footer_subtitle', $setting->footer_subtitle) }}"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>

                <!-- CV PDF Upload -->
                <div class="sm:col-span-2 pt-3 border-t border-slate-100 dark:border-slate-800 space-y-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-300">Curriculum Vitae / Resume (PDF)</label>
                            <p class="text-[11px] text-slate-400">PDF only, max 5MB. When uploaded, a "Download CV (PDF)" button appears on your portfolio.</p>
                        </div>
                        @if ($setting->cv_path)
                            <a href="{{ route('portfolio.cv') }}" target="_blank" rel="noopener noreferrer"
                               class="px-3 py-1.5 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-500/30 text-emerald-700 dark:text-emerald-300 font-semibold hover:underline">
                                📄 Download Current CV ↓
                            </a>
                        @endif
                    </div>

                    <input type="file" name="cv" accept="application/pdf,.pdf"
                           class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 dark:file:bg-emerald-950 dark:file:text-emerald-300">

                    @if ($setting->cv_path)
                        <label class="inline-flex items-center gap-2 text-slate-500 dark:text-slate-400 cursor-pointer pt-1">
                            <input type="checkbox" name="remove_cv" value="1" class="rounded border-slate-300 text-red-600">
                            <span>Remove uploaded CV PDF</span>
                        </label>
                    @endif
                </div>
            </div>
        </div>

        <!-- Formal Education -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">
                03. Formal Education
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2 space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Degree</label>
                    <input type="text" name="education_degree" value="{{ old('education_degree', $setting->education_degree) }}"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>

                <div class="space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Institution</label>
                    <input type="text" name="education_institution" value="{{ old('education_institution', $setting->education_institution) }}"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="block font-semibold text-slate-700 dark:text-slate-300">Period</label>
                        <input type="text" name="education_period" value="{{ old('education_period', $setting->education_period) }}"
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                    </div>
                    <div class="space-y-1">
                        <label class="block font-semibold text-slate-700 dark:text-slate-300">GPA</label>
                        <input type="text" name="education_gpa" value="{{ old('education_gpa', $setting->education_gpa) }}"
                               class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                <div class="sm:col-span-2 space-y-1">
                    <label class="block font-semibold text-slate-700 dark:text-slate-300">Undergraduate Thesis / Final Project</label>
                    <textarea name="education_final_project" rows="3"
                              class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">{{ old('education_final_project', $setting->education_final_project) }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold transition-colors cursor-pointer">
                Save Changes
            </button>
        </div>
    </form>
</x-layouts.admin>
