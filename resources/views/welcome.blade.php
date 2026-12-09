<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $profile->name ?? 'Professional CV & Portfolio' }} — {{ $profile->headline ?? 'Software Engineer' }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-indigo-500 selection:text-white">

    <!-- Navigation -->
    <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="#" class="font-bold text-lg text-slate-900 tracking-tight flex items-center gap-2">
                <span class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center font-extrabold text-sm shadow-sm shadow-indigo-200">
                    {{ strtoupper(substr($profile->name ?? 'AJ', 0, 2)) }}
                </span>
                {{ $profile->name ?? 'Alex Johnson' }}
            </a>
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                <a href="#about" class="hover:text-indigo-600 transition-colors">About</a>
                <a href="#experience" class="hover:text-indigo-600 transition-colors">Experience</a>
                <a href="#education" class="hover:text-indigo-600 transition-colors">Education</a>
                <a href="#skills" class="hover:text-indigo-600 transition-colors">Skills</a>
            </nav>
            <div class="flex items-center gap-4">
                @if($profile && $profile->email)
                <a href="mailto:{{ $profile->email }}" class="hidden sm:inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-sm transition-all duration-150 hover:shadow">
                    Get in Touch
                </a>
                @endif
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="about" class="pt-20 pb-16 md:pt-28 md:pb-24 bg-gradient-to-b from-white to-slate-50 border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-6">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-semibold mb-6 uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-indigo-600 animate-pulse"></span>
                    Available for Opportunities
                </div>
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-slate-900 tracking-tight leading-tight mb-6">
                    {{ $profile->name ?? 'Alex Johnson' }}
                </h1>
                <p class="text-xl sm:text-2xl font-medium text-indigo-600 mb-6 leading-relaxed">
                    {{ $profile->headline ?? 'Senior Full Stack Software Engineer & Cloud Architect' }}
                </p>
                <p class="text-lg text-slate-600 mb-8 leading-relaxed">
                    {{ $profile->bio ?? 'Passionate and results-driven software engineer with over 8 years of experience designing, building, and scaling modern web applications and distributed systems.' }}
                </p>

                <!-- Contact & Socials -->
                <div class="flex flex-wrap items-center gap-4 text-sm text-slate-600 mb-8">
                    @if($profile && $profile->location)
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $profile->location }}
                    </div>
                    @endif
                    @if($profile && $profile->email)
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:{{ $profile->email }}" class="hover:text-indigo-600 transition-colors">{{ $profile->email }}</a>
                    </div>
                    @endif
                </div>

                <div class="flex flex-wrap gap-4">
                    @if($profile && $profile->github)
                    <a href="{{ $profile->github }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition-colors shadow-sm">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
                        GitHub Profile
                    </a>
                    @endif
                    @if($profile && $profile->linkedin)
                    <a href="{{ $profile->linkedin }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 transition-colors shadow-sm">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                        LinkedIn
                    </a>
                    @endif
                    @if($profile && $profile->website)
                    <a href="{{ $profile->website }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition-colors shadow-sm">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        Portfolio Website
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Experience Section -->
    <section id="experience" class="py-20 bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-6">
            <div class="max-w-2xl mb-12">
                <h2 class="text-xs font-bold text-indigo-600 uppercase tracking-widest mb-3">Career History</h2>
                <h3 class="text-3xl font-bold text-slate-900 tracking-tight">Work Experience</h3>
            </div>

            <div class="space-y-12">
                @forelse($experiences as $exp)
                <div class="relative pl-8 sm:pl-10 before:absolute before:left-0 before:top-2 before:bottom-0 before:w-0.5 before:bg-indigo-100 last:before:bottom-auto last:before:h-full">
                    <div class="absolute left-[-5px] top-2 w-3 h-3 rounded-full bg-indigo-600 ring-4 ring-indigo-50"></div>
                    <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-sm hover:shadow transition-shadow">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                            <div>
                                <h4 class="text-xl font-bold text-slate-900">{{ $exp->job_title }}</h4>
                                <div class="text-indigo-600 font-semibold text-base">{{ $exp->company }}</div>
                            </div>
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white border border-slate-200 text-xs font-medium text-slate-600 self-start sm:self-auto">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $exp->start_date }} — {{ $exp->is_current ? 'Present' : $exp->end_date }}
                                @if($exp->location)
                                <span class="text-slate-300">•</span> {{ $exp->location }}
                                @endif
                            </div>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                            {{ $exp->description }}
                        </p>
                    </div>
                </div>
                @empty
                <p class="text-slate-500 italic">No experience records found.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Education Section -->
    <section id="education" class="py-20 bg-slate-50 border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-6">
            <div class="max-w-2xl mb-12">
                <h2 class="text-xs font-bold text-indigo-600 uppercase tracking-widest mb-3">Academic Background</h2>
                <h3 class="text-3xl font-bold text-slate-900 tracking-tight">Education & Qualifications</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @forelse($education as $edu)
                <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm hover:shadow transition-shadow flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-4 mb-3">
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-semibold">
                                {{ $edu->start_date }} — {{ $edu->end_date ?? 'Present' }}
                            </span>
                        </div>
                        <h4 class="text-xl font-bold text-slate-900 mb-1">{{ $edu->degree }}</h4>
                        <div class="text-indigo-600 font-medium text-sm mb-4">{{ $edu->institution }} @if($edu->field_of_study) — <span class="text-slate-600">{{ $edu->field_of_study }}</span> @endif</div>
                        @if($edu->description)
                        <p class="text-slate-600 text-sm leading-relaxed">
                            {{ $edu->description }}
                        </p>
                        @endif
                    </div>
                </div>
                @empty
                <p class="text-slate-500 italic">No education records found.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="py-20 bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-6">
            <div class="max-w-2xl mb-12">
                <h2 class="text-xs font-bold text-indigo-600 uppercase tracking-widest mb-3">Expertise</h2>
                <h3 class="text-3xl font-bold text-slate-900 tracking-tight">Technical Skills</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($skills as $category => $categorySkills)
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6 shadow-sm">
                    <h4 class="text-lg font-bold text-slate-900 mb-4 pb-3 border-b border-slate-200 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
                        {{ $category }}
                    </h4>
                    <div class="flex flex-wrap gap-2">
                        @foreach($categorySkills as $skill)
                        <span class="inline-flex items-center px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-medium text-slate-700 shadow-xs">
                            {{ $skill->name }}
                            @if($skill->proficiency)
                            <span class="ml-1.5 text-indigo-600 font-bold">{{ $skill->proficiency }}%</span>
                            @endif
                        </span>
                        @endforeach
                    </div>
                </div>
                @empty
                <p class="text-slate-500 italic">No skills found.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 bg-slate-900 text-slate-400 text-sm">
        <div class="max-w-6xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div>
                &copy; {{ date('Y') }} {{ $profile->name ?? 'Alex Johnson' }}. All rights reserved.
            </div>
            <div class="flex items-center gap-6">
                @if($profile && $profile->github)
                <a href="{{ $profile->github }}" target="_blank" rel="noopener" class="hover:text-white transition-colors">GitHub</a>
                @endif
                @if($profile && $profile->linkedin)
                <a href="{{ $profile->linkedin }}" target="_blank" rel="noopener" class="hover:text-white transition-colors">LinkedIn</a>
                @endif
                @if($profile && $profile->email)
                <a href="mailto:{{ $profile->email }}" class="hover:text-white transition-colors">Contact</a>
                @endif
            </div>
        </div>
    </footer>

</body>
</html>
