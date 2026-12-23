<x-layouts.app :profile="$profile">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-16 space-y-24">

        <!-- HERO SECTION -->
        <section id="hero" class="pt-6 sm:pt-10 pb-4">
            <div class="flex flex-col-reverse md:flex-row items-center md:items-start justify-between gap-8 md:gap-12">
                <!-- Text Details -->
                <div class="space-y-4 text-center md:text-left flex-1">
                    
                    <!-- Status Badge -->
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-500/30 text-emerald-800 dark:text-emerald-300 font-mono text-xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>{{ $profile['current_position'] }}</span>
                    </div>

                    <!-- Main Name & Degree -->
                    <div class="space-y-1">
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                            {{ $profile['name'] }}
                        </h1>
                        <p class="font-mono text-base sm:text-lg font-semibold text-emerald-600 dark:text-emerald-400">
                            {{ $profile['role'] }}
                        </p>
                    </div>

                    <!-- Summary Statement -->
                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed font-normal max-w-xl">
                        "{{ $profile['summary'] }}"
                    </p>

                    <!-- Official Credentials Badge -->
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-2 pt-1 font-mono text-xs">
                        <span class="px-3 py-1.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 shadow-sm flex items-center gap-1.5">
                            <span class="text-emerald-500 font-bold">🎓</span>
                            <span>{{ $profile['degree_badge'] }}</span>
                        </span>
                        <span class="px-3 py-1.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 shadow-sm flex items-center gap-1.5">
                            <span>📍</span>
                            <span>{{ $profile['location'] }}</span>
                        </span>
                    </div>

                    <!-- Action CTAs -->
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-3 pt-3">
                        <a href="{{ $profile['portfolio'] }}" target="_blank" rel="noopener noreferrer" class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-mono text-xs font-semibold shadow-sm transition-all flex items-center gap-2 group">
                            <svg class="w-4 h-4 transition-transform group-hover:-translate-y-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            <span>Canva Portfolio ↗</span>
                        </a>
                        @if (!empty($profile['cv_url']))
                            <a href="{{ $profile['cv_url'] }}" class="px-5 py-2.5 rounded-lg border border-emerald-600 dark:border-emerald-400 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-600 hover:text-white dark:hover:bg-emerald-500 dark:hover:text-white font-mono text-xs font-semibold shadow-sm transition-all flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <span>Download CV (PDF)</span>
                            </a>
                        @endif
                        <a href="#projects" class="px-5 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 hover:border-emerald-500 dark:hover:border-emerald-500 text-slate-700 dark:text-slate-200 font-mono text-xs font-medium transition-all flex items-center gap-2">
                            <span>Explore Projects</span>
                            <span>↓</span>
                        </a>
                        <a href="{{ $profile['whatsapp'] }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400 font-mono text-xs transition-colors flex items-center gap-1.5">
                            <span>WhatsApp</span>
                            <span>↗</span>
                        </a>
                        <a href="mailto:{{ $profile['email'] }}" class="px-4 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400 font-mono text-xs transition-colors">
                            Email
                        </a>
                    </div>

                </div>

                <!-- Avatar Card -->
                <div class="shrink-0 group">
                    <div class="relative p-1.5 rounded-2xl bg-gradient-to-b from-emerald-500/50 via-slate-200 to-slate-300 dark:via-slate-800 dark:to-slate-900 shadow-xl transition-all duration-300 group-hover:shadow-emerald-500/15">
                        <div class="w-44 sm:w-52 aspect-[3/4] rounded-xl overflow-hidden relative border border-slate-200 dark:border-slate-700/60 bg-gradient-to-b from-slate-100 via-slate-50 to-slate-200 dark:from-[#0f172a] dark:via-[#090f1d] dark:to-[#050912]">
                            <!-- Ambient Lighting Spotlight -->
                            <div class="absolute -top-8 left-1/2 -translate-x-1/2 w-44 h-44 rounded-full bg-emerald-500/15 blur-2xl pointer-events-none"></div>
                            <!-- Cutout Portrait -->
                            <img src="{{ $profile['avatar'] }}" alt="{{ $profile['name'] }}" class="w-full h-full object-cover object-center transition-transform duration-500 ease-out group-hover:scale-105 relative z-10">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- HIGHLIGHT METRICS SECTION -->
        <section class="reveal-on-scroll">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach ($metrics as $metric)
                    <div class="p-5 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 shadow-sm text-center md:text-left space-y-1 hover:border-emerald-500/40 transition-colors">
                        <div class="text-2xl sm:text-3xl font-extrabold font-mono text-emerald-600 dark:text-emerald-400">
                            {{ $metric['value'] }}
                        </div>
                        <div class="font-bold text-slate-800 dark:text-slate-100 text-xs sm:text-sm">
                            {{ $metric['label'] }}
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 font-mono leading-tight">
                            {{ $metric['description'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- SECTION 01: ABOUT ME -->
        <section id="about" class="space-y-6 scroll-mt-24 reveal-on-scroll">
            <h2 class="flex items-center gap-3 text-xl sm:text-2xl font-bold font-mono text-slate-900 dark:text-white">
                <span class="text-emerald-600 dark:text-emerald-400">01.</span>
                <span>About Me</span>
                <span class="flex-grow h-[1px] bg-slate-200 dark:bg-slate-800"></span>
            </h2>

            <div class="space-y-4 text-slate-700 dark:text-slate-300 text-sm sm:text-base leading-relaxed">
                @foreach ($about['paragraphs'] as $p)
                    <p>{{ $p }}</p>
                @endforeach
            </div>

            <!-- Skills Breakdown Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                @foreach ($about['hard_skills'] as $category => $items)
                    <div class="p-4 sm:p-5 rounded-xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 shadow-sm space-y-3">
                        <h3 class="font-mono text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            <span>{{ $category }}</span>
                        </h3>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($items as $item)
                                <span class="px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200 font-mono text-xs border border-slate-200/50 dark:border-slate-750">
                                    {{ $item }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <!-- Soft skills card (Spans full on grid) -->
                <div class="sm:col-span-2 p-4 sm:p-5 rounded-xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 shadow-sm space-y-2.5">
                    <h3 class="font-mono text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        Leadership & Interpersonal Skills (Soft Skills)
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($about['soft_skills'] as $skill)
                            <span class="px-3 py-1 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-mono text-xs bg-slate-50/50 dark:bg-slate-800/40">
                                ✦ {{ $skill }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 02: WORK EXPERIENCE -->
        <section id="experience" class="space-y-6 scroll-mt-24 reveal-on-scroll">
            <h2 class="flex items-center gap-3 text-xl sm:text-2xl font-bold font-mono text-slate-900 dark:text-white">
                <span class="text-emerald-600 dark:text-emerald-400">02.</span>
                <span>Work Experience</span>
                <span class="flex-grow h-[1px] bg-slate-200 dark:bg-slate-800"></span>
            </h2>

            <div class="space-y-6">
                @foreach ($experiences as $exp)
                    <div class="p-6 sm:p-7 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 shadow-sm space-y-4 hover:border-slate-300 dark:hover:border-slate-700 transition-colors">
                        <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1 pb-3 border-b border-slate-100 dark:border-slate-800/80">
                            <div>
                                <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white">
                                    {{ $exp['role'] }}
                                </h3>
                                <p class="font-mono text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                                    {{ $exp['company'] }} <span class="text-slate-400 font-normal">· {{ $exp['location'] }}</span>
                                </p>
                            </div>
                            <span class="font-mono text-xs text-slate-500 dark:text-slate-400 shrink-0">
                                {{ $exp['period'] }}
                            </span>
                        </div>

                        <!-- Bullets -->
                        <ul class="space-y-2.5 font-mono text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                            @foreach ($exp['bullets'] as $bullet)
                                <li class="flex items-start gap-2.5 leading-relaxed">
                                    <span class="text-emerald-500 font-bold shrink-0 mt-0.5">▹</span>
                                    <span>{{ $bullet }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <!-- Tech tags -->
                        <div class="flex flex-wrap gap-2 pt-2">
                            @foreach ($exp['tags'] as $tag)
                                <span class="font-mono text-xs text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/40 px-2.5 py-1 rounded-md border border-emerald-500/20">
                                    {{ $tag }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- SECTION 03: PROJECTS & CASE STUDIES -->
        <section id="projects" class="space-y-6 scroll-mt-24 reveal-on-scroll" x-data="{ expanded: 0 }">
            <div class="flex items-center justify-between gap-4">
                <h2 class="flex items-center gap-3 text-xl sm:text-2xl font-bold font-mono text-slate-900 dark:text-white flex-grow">
                    <span class="text-emerald-600 dark:text-emerald-400">03.</span>
                    <span>Projects & Case Studies</span>
                    <span class="flex-grow h-[1px] bg-slate-200 dark:bg-slate-800"></span>
                </h2>
                <span class="font-mono text-xs text-slate-400 shrink-0">
                    {{ count($projects) }} Case Studies
                </span>
            </div>

            <p class="text-xs sm:text-sm font-mono text-slate-500 dark:text-slate-400">
                Click on each case study to view methodology details, visualization, and measurable impact:
            </p>

            <!-- Interactive Accordion List -->
            <div class="divide-y divide-slate-200 dark:divide-slate-800 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm">
                @foreach ($projects as $index => $project)
                    <div class="transition-colors" :class="expanded === {{ $index }} ? 'bg-slate-50/70 dark:bg-slate-850/40' : ''">
                        <!-- Clickable Header Row -->
                        <button @click="expanded = expanded === {{ $index }} ? null : {{ $index }}" 
                                type="button" 
                                class="w-full p-4 sm:p-5 text-left flex items-center justify-between gap-4 hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors focus:outline-none">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <span class="text-2xl shrink-0">{{ $project['icon'] }}</span>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h3 class="font-bold text-slate-900 dark:text-white text-sm sm:text-base">
                                             {{ $project['title'] }}
                                        </h3>
                                        <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-500/20">
                                            {{ $project['category'] }}
                                        </span>
                                    </div>
                                    <p class="text-xs font-mono text-slate-500 dark:text-slate-400 truncate mt-0.5">
                                        {{ $project['summary'] }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 shrink-0">
                                <span class="font-mono text-xs text-slate-400 hidden sm:inline-block">
                                    {{ $project['year'] }}
                                </span>
                                <svg class="w-5 h-5 text-slate-400 transition-transform duration-200" 
                                     :class="expanded === {{ $index }} ? 'rotate-180 text-emerald-600 dark:text-emerald-400' : ''" 
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </button>

                        <!-- Expandable Body -->
                        <div x-show="expanded === {{ $index }}" 
                             x-cloak 
                             x-collapse 
                             class="px-5 pb-6 pt-2 border-t border-slate-100 dark:border-slate-800/60 space-y-4">

                            @if (!empty($project['image']))
                                <div class="rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800 max-h-80 bg-slate-950">
                                    <img src="{{ $project['image'] }}" alt="{{ $project['title'] }}" class="w-full h-full object-cover">
                                </div>
                            @endif

                            <!-- Metrics Pills if present -->
                            @if (!empty($project['metrics']))
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 pt-1">
                                    @foreach ($project['metrics'] as $m)
                                        <div class="p-3 rounded-lg bg-emerald-50/60 dark:bg-emerald-950/30 border border-emerald-500/20 text-center">
                                            <div class="font-mono font-bold text-sm text-emerald-700 dark:text-emerald-300">
                                                {{ $m['val'] }}
                                            </div>
                                            <div class="text-[10px] font-mono text-slate-500 dark:text-slate-400 uppercase mt-0.5">
                                                {{ $m['label'] }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="p-4 rounded-xl bg-slate-100/70 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/50">
                                <p class="font-mono text-xs uppercase tracking-wider text-slate-400 mb-1">Methodology & Execution:</p>
                                <p class="text-xs sm:text-sm text-slate-700 dark:text-slate-300 leading-relaxed font-mono">
                                    {{ $project['description'] }}
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="text-xs font-mono text-slate-400 mr-1">Methods & Tools:</span>
                                    @foreach ($project['tech'] as $t)
                                        <span class="px-2 py-0.5 rounded bg-slate-200/70 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-mono text-xs">
                                            {{ $t }}
                                        </span>
                                    @endforeach
                                </div>

                                <span class="font-mono text-[11px] text-emerald-600 dark:text-emerald-400 flex items-center gap-1">
                                    <span>●</span> Implemented in manufacturing environment
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- SECTION 04: EDUCATION & LEADERSHIP -->
        <section id="education" class="space-y-6 scroll-mt-24 reveal-on-scroll">
            <h2 class="flex items-center gap-3 text-xl sm:text-2xl font-bold font-mono text-slate-900 dark:text-white">
                <span class="text-emerald-600 dark:text-emerald-400">04.</span>
                <span>Education & Leadership</span>
                <span class="flex-grow h-[1px] bg-slate-200 dark:bg-slate-800"></span>
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Formal Education -->
                <div class="p-6 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 shadow-sm space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-xs uppercase tracking-wider text-emerald-600 dark:text-emerald-400 font-bold">
                            Formal Education
                        </span>
                        <span class="font-mono text-xs text-slate-400">{{ $education['period'] }}</span>
                    </div>

                    <div>
                        <h3 class="font-bold text-base text-slate-900 dark:text-white">
                            {{ $education['degree'] }}
                        </h3>
                        <p class="font-mono text-xs text-slate-500 dark:text-slate-400">
                            {{ $education['institution'] }}
                        </p>
                    </div>

                    <div class="inline-block px-2.5 py-1 rounded bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 font-mono text-xs font-semibold">
                        GPA: {{ $education['gpa'] }} (Cum Laude)
                    </div>

                    <div class="pt-2 border-t border-slate-100 dark:border-slate-800 text-xs font-mono text-slate-600 dark:text-slate-300">
                        <span class="font-bold text-slate-700 dark:text-slate-200">Undergraduate Thesis:</span> {{ $education['final_project'] }}
                    </div>
                </div>

                <!-- Certifications & Training -->
                <div class="space-y-4">
                    @foreach ($certifications as $cert)
                        <div class="p-5 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 shadow-sm space-y-1.5">
                            <div class="flex items-center justify-between text-xs font-mono">
                                <span class="text-emerald-600 dark:text-emerald-400 font-semibold flex items-center gap-1">
                                    <span>🛡️</span> {{ $cert['issuer'] }}
                                </span>
                                <span class="text-slate-400">{{ $cert['date'] }}</span>
                            </div>
                            <h4 class="font-bold text-sm text-slate-900 dark:text-white">
                                {{ $cert['title'] }}
                            </h4>
                            <p class="font-mono text-xs text-slate-500 dark:text-slate-400">
                                {{ $cert['credential'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Additional Experience & Leadership -->
            <div class="p-6 rounded-2xl bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 shadow-sm space-y-3">
                <h3 class="font-mono text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                    Leadership & Organizational Experience
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1 font-mono text-xs">
                    @foreach ($organizations as $org)
                        <div class="space-y-1 border-l-2 border-emerald-500/50 pl-3">
                            <p class="font-bold text-slate-800 dark:text-slate-200">{{ $org['role'] }}</p>
                            <p class="text-emerald-600 dark:text-emerald-400 font-semibold">{{ $org['org'] }} <span class="text-slate-400 font-normal">({{ $org['period'] }})</span></p>
                            <p class="text-slate-500 dark:text-slate-400 text-[11px] leading-relaxed pt-0.5">{{ $org['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- SECTION 05: CONTACT & COLLABORATION -->
        <section id="contact" class="py-8 scroll-mt-24 space-y-8 reveal-on-scroll">
            <h2 class="flex items-center gap-3 text-xl sm:text-2xl font-bold font-mono text-slate-900 dark:text-white">
                <span class="text-emerald-600 dark:text-emerald-400">05.</span>
                <span>Contact & Collaboration</span>
                <span class="flex-grow h-[1px] bg-slate-200 dark:bg-slate-800"></span>
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
                <!-- Direct Contact Details -->
                <div class="space-y-5 font-mono text-xs sm:text-sm">
                    <p class="text-slate-600 dark:text-slate-300 leading-relaxed font-sans text-sm">
                        Open to professional career opportunities in Production Engineering, Production Planning & Inventory Control (PPIC), Lean Manufacturing, or discussions on manufacturing operations optimization.
                    </p>

                    <div class="space-y-3">
                        <!-- Email -->
                        <div class="p-3.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                            <div>
                                <p class="text-[10px] text-slate-400 uppercase">Email</p>
                                <a href="mailto:{{ $profile['email'] }}" class="font-semibold text-slate-900 dark:text-white hover:text-emerald-500">
                                    {{ $profile['email'] }}
                                </a>
                            </div>
                            <a href="mailto:{{ $profile['email'] }}" class="text-emerald-600 dark:text-emerald-400 text-xs hover:underline">
                                Send Email ↗
                            </a>
                        </div>

                        <!-- WhatsApp / Phone -->
                        <div class="p-3.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                            <div>
                                <p class="text-[10px] text-slate-400 uppercase">Phone / WhatsApp</p>
                                <a href="{{ $profile['whatsapp'] }}" target="_blank" class="font-semibold text-slate-900 dark:text-white hover:text-emerald-500">
                                    {{ $profile['phone'] }}
                                </a>
                            </div>
                            <a href="{{ $profile['whatsapp'] }}" target="_blank" class="text-emerald-600 dark:text-emerald-400 text-xs hover:underline">
                                Chat on WhatsApp ↗
                            </a>
                        </div>

                        <!-- LinkedIn Profile -->
                        <div class="p-3.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                            <div>
                                <p class="text-[10px] text-slate-400 uppercase">LinkedIn</p>
                                <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-slate-900 dark:text-white hover:text-emerald-500">
                                    {{ preg_replace('#^https?://(www\.)?#', '', $profile['linkedin']) }}
                                </a>
                            </div>
                            <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="text-emerald-600 dark:text-emerald-400 text-xs hover:underline">
                                View Profile ↗
                            </a>
                        </div>

                        <!-- Portfolio Canva -->
                        <div class="p-3.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                            <div>
                                <p class="text-[10px] text-slate-400 uppercase">Canva Portfolio</p>
                                <a href="{{ $profile['portfolio'] }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-slate-900 dark:text-white hover:text-emerald-500">
                                    {{ preg_replace('#^https?://(www\.)?#', '', $profile['portfolio']) }}
                                </a>
                            </div>
                            <a href="{{ $profile['portfolio'] }}" target="_blank" rel="noopener noreferrer" class="text-emerald-600 dark:text-emerald-400 text-xs hover:underline">
                                View Portfolio ↗
                            </a>
                        </div>

                        @if (!empty($profile['cv_url']))
                            <!-- CV PDF Download -->
                            <div class="p-3.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                                <div>
                                    <p class="text-[10px] text-slate-400 uppercase">Curriculum Vitae</p>
                                    <a href="{{ $profile['cv_url'] }}" class="font-semibold text-slate-900 dark:text-white hover:text-emerald-500">
                                        Official Resume (PDF)
                                    </a>
                                </div>
                                <a href="{{ $profile['cv_url'] }}" class="text-emerald-600 dark:text-emerald-400 text-xs hover:underline">
                                    Download PDF ↓
                                </a>
                            </div>
                        @endif

                        <!-- Location -->
                        <div class="p-3.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                            <div>
                                <p class="text-[10px] text-slate-400 uppercase">Location</p>
                                <p class="font-semibold text-slate-900 dark:text-white">
                                    {{ $profile['location'] }}
                                </p>
                            </div>
                            <span class="text-slate-400 text-xs">Indonesia</span>
                        </div>
                    </div>
                </div>

                <!-- Direct Message Card with WhatsApp & Email Options -->
                <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm space-y-4 font-mono text-xs"
                     x-data="{
                        name: '{{ old('name') }}',
                        email: '{{ old('email') }}',
                        message: '{{ old('message') }}',
                        error: '',
                        successNotice: false,
                        
                        validate() {
                            if (!this.name.trim() || !this.email.trim() || !this.message.trim()) {
                                this.error = 'Please fill in Name, Email, and Message.';
                                return false;
                            }
                            if (this.message.trim().length < 3) {
                                this.error = 'Message must be at least 3 characters.';
                                return false;
                            }
                            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                            if (!emailRegex.test(this.email.trim())) {
                                this.error = 'Please enter a valid email address.';
                                return false;
                            }
                            this.error = '';
                            return true;
                        },

                        async logToDatabase(channel) {
                            try {
                                await fetch('{{ route('portfolio.contact') }}', {
                                    method: 'POST',
                                    keepalive: true,
                                    credentials: 'same-origin',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({
                                        name: this.name.trim(),
                                        email: this.email.trim(),
                                        subject: `Via ${channel}`,
                                        message: this.message.trim()
                                    })
                                });
                            } catch (e) {
                                // silent fallback
                            }
                        },

                        sendWhatsApp() {
                            if (!this.validate()) return;
                            this.logToDatabase('WhatsApp');
                            this.successNotice = true;
                            const text = `Hello {{ $profile['short_name'] }},\n\nName: ${this.name}\nEmail: ${this.email}\n\nMessage:\n${this.message}\n\n(Sent via Portfolio Website)`;
                            const url = `https://wa.me/{{ $profile['phone_digits'] }}?text=${encodeURIComponent(text)}`;
                            window.open(url, '_blank');
                        },

                        async sendEmail() {
                            if (!this.validate()) return;
                            await this.logToDatabase('Email');
                            this.successNotice = true;
                            const subject = `Portfolio Inquiry from ${this.name}`;
                            const body = `Hello {{ $profile['short_name'] }},\n\nName: ${this.name}\nEmail: ${this.email}\n\nMessage:\n${this.message}\n\n---\nSent via Portfolio Website`;
                            const mailtoUrl = `mailto:{{ $profile['email'] }}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
                            window.location.href = mailtoUrl;
                        }
                     }">
                    
                    <div class="space-y-1">
                        <h3 class="font-bold text-slate-900 dark:text-white text-sm">
                            Send a Direct Message
                        </h3>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 font-sans">
                            Write your message, then choose to send directly via WhatsApp or official Email.
                        </p>
                    </div>

                    <template x-if="error">
                        <div class="p-3 rounded-lg bg-red-50 dark:bg-red-950/50 border border-red-500/30 text-red-600 dark:text-red-400 text-xs">
                            <span x-text="error"></span>
                        </div>
                    </template>

                    <template x-if="successNotice">
                        <div class="p-3 rounded-lg bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-500/30 text-emerald-800 dark:text-emerald-300 text-xs flex items-center gap-2">
                            <span>✓</span>
                            <span>Application opened! Thank you for getting in touch.</span>
                        </div>
                    </template>

                    <div class="space-y-3.5">
                        <div class="space-y-1">
                            <label for="contact-name" class="block font-semibold text-slate-700 dark:text-slate-300">Your Name *</label>
                            <input type="text" id="contact-name" x-model="name" placeholder="e.g. Alex Johnson" 
                                   class="w-full px-3 py-2 rounded-lg bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                        </div>

                        <div class="space-y-1">
                            <label for="contact-email" class="block font-semibold text-slate-700 dark:text-slate-300">Your Email *</label>
                            <input type="email" id="contact-email" x-model="email" placeholder="alex@company.com" 
                                   class="w-full px-3 py-2 rounded-lg bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                        </div>

                        <div class="space-y-1">
                            <label for="contact-message" class="block font-semibold text-slate-700 dark:text-slate-300">Message / Inquiry *</label>
                            <textarea id="contact-message" x-model="message" rows="3" placeholder="Write your message, collaboration proposal, or inquiry here..." 
                                      class="w-full px-3 py-2 rounded-lg bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500 resize-none"></textarea>
                        </div>

                        <div class="pt-2 space-y-2">
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 text-center font-mono">
                                Choose delivery method:
                            </p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                <!-- WhatsApp Button -->
                                <button type="button" @click="sendWhatsApp()" 
                                        class="w-full py-2.5 px-3 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold transition-all flex items-center justify-center gap-2 shadow-sm cursor-pointer">
                                    <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24">
                                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                    </svg>
                                    <span>Send via WhatsApp</span>
                                </button>

                                <!-- Email Button -->
                                <button type="button" @click="sendEmail()" 
                                        class="w-full py-2.5 px-3 rounded-lg border border-slate-300 dark:border-slate-700 hover:border-emerald-500 dark:hover:border-emerald-500 bg-slate-50 dark:bg-slate-800 hover:bg-white dark:hover:bg-slate-750 text-slate-800 dark:text-slate-200 font-semibold transition-all flex items-center justify-center gap-2 shadow-sm cursor-pointer">
                                    <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Send via Email</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
</x-layouts.app>
