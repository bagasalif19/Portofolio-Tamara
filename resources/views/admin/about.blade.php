<x-layouts.admin title="About Me & Skills">
    <form method="POST" action="{{ route('admin.about.update') }}" class="space-y-6 font-mono text-xs"
          x-data="{
              paragraphs: @js(old('about_paragraphs', $paragraphs)),
              groups: @js(old('skill_groups', $skillGroups))
          }">
        @csrf
        @method('PUT')

        <!-- About Paragraphs -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">
                    01. About Me Paragraphs
                </h2>
                <button type="button" @click="paragraphs.push('')"
                        class="px-3 py-1.5 rounded-lg border border-emerald-500/40 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-600 hover:text-white transition-colors cursor-pointer">
                    + Add Paragraph
                </button>
            </div>

            <div class="space-y-3">
                <template x-for="(p, index) in paragraphs" :key="index">
                    <div class="flex gap-2 items-start">
                        <textarea :name="'about_paragraphs[' + index + ']'" x-model="paragraphs[index]" rows="3"
                                  placeholder="Write paragraph..."
                                  class="flex-1 px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500"></textarea>
                        <button type="button" @click="if (paragraphs.length > 1) paragraphs.splice(index, 1)"
                                class="p-2 rounded-lg text-slate-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-950/40 cursor-pointer" title="Remove">
                            ✕
                        </button>
                    </div>
                </template>
            </div>
        </div>

        <!-- Hard Skills Categories -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">
                        02. Hard Skills Categories
                    </h2>
                    <p class="text-[11px] text-slate-400 mt-0.5">Separate skills with commas (e.g., Lean Manufacturing, Kaizen, SAP PP/MM).</p>
                </div>
                <button type="button" @click="groups.push({ category: '', items: '' })"
                        class="px-3 py-1.5 rounded-lg border border-emerald-500/40 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-600 hover:text-white transition-colors cursor-pointer shrink-0">
                    + Add Category
                </button>
            </div>

            <div class="space-y-4">
                <template x-for="(group, index) in groups" :key="index">
                    <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-800 space-y-3">
                        <div class="flex items-center gap-2">
                            <input type="text" :name="'skill_groups[' + index + '][category]'" x-model="group.category"
                                   placeholder="Category Name (e.g., Production Engineering)"
                                   class="flex-1 px-3 py-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                            <button type="button" @click="if (groups.length > 1) groups.splice(index, 1)"
                                    class="px-2.5 py-2 rounded-lg text-slate-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-950/40 cursor-pointer">
                                ✕
                            </button>
                        </div>
                        <textarea :name="'skill_groups[' + index + '][items]'" x-model="group.items" rows="2"
                                  placeholder="Skill 1, Skill 2, Skill 3..."
                                  class="w-full px-3 py-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500"></textarea>
                    </div>
                </template>
            </div>
        </div>

        <!-- Soft Skills -->
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 space-y-3">
            <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">
                03. Leadership & Soft Skills
            </h2>
            <p class="text-[11px] text-slate-400">One skill per line.</p>
            <textarea name="soft_skills_text" rows="5"
                      class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">{{ old('soft_skills_text', $softSkillsText) }}</textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold transition-colors cursor-pointer">
                Save About & Skills
            </button>
        </div>
    </form>
</x-layouts.admin>
