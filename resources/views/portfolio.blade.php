<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Koussay — Portfolio</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    </head>
    <body class="bg-zinc-950 text-zinc-100 font-sans antialiased selection:bg-emerald-500/30">
        <div class="scroll-progress fixed top-0 left-0 right-0 h-1 bg-emerald-500 z-[100] origin-left scale-x-0"></div>

        {{-- Nav --}}
        <nav class="fixed top-0 inset-x-0 z-50 backdrop-blur-lg bg-zinc-950/70 border-b border-zinc-800/50">
            <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
                <a href="#" class="text-xl font-semibold tracking-tight">
                    <span class="text-emerald-400">K</span>oussay
                </a>
                <div class="hidden sm:flex items-center gap-8 text-sm text-zinc-400">
                    <a href="#about" class="hover:text-zinc-100 transition">About</a>
                    <a href="#skills" class="hover:text-zinc-100 transition">Skills</a>
                    <a href="#projects" class="hover:text-zinc-100 transition">Projects</a>
                    <a href="#contact" class="hover:text-zinc-100 transition">Contact</a>
                </div>
            </div>
        </nav>

        {{-- Hero --}}
        <section class="min-h-screen flex items-center justify-center relative overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-emerald-500/10 via-transparent to-transparent hero-glow"></div>
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_left,_var(--tw-gradient-stops))] from-sky-500/5 via-transparent to-transparent hero-glow"></div>
            <div class="relative text-center px-6 max-w-4xl mx-auto hero-content">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-zinc-800 bg-zinc-900/50 text-xs text-zinc-500 mb-8 hero-badge">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Available for projects
                </div>
                <h1 class="text-5xl sm:text-7xl lg:text-8xl font-bold tracking-tight leading-none">
                    <span class="block">Hi, I'm</span>
                    <span class="block mt-2 bg-gradient-to-r from-emerald-400 via-sky-400 to-purple-400 bg-clip-text text-transparent">Koussay</span>
                </h1>
                <p class="mt-6 text-lg sm:text-xl text-zinc-400 max-w-2xl mx-auto leading-relaxed">
                    Full-stack developer crafting beautiful, performant web experiences.
                    I turn complex problems into elegant solutions.
                </p>
                <div class="mt-10 flex items-center justify-center gap-4">
                    <a href="#projects" class="px-8 py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-zinc-950 font-semibold transition-all hover:scale-105 active:scale-95">
                        See my work
                    </a>
                    <a href="#contact" class="px-8 py-3.5 rounded-xl border border-zinc-700 hover:border-zinc-500 text-zinc-300 font-semibold transition-all hover:scale-105 active:scale-95">
                        Contact me
                    </a>
                </div>
            </div>
        </section>

        {{-- About --}}
        <section id="about" class="py-32 px-6">
            <div class="max-w-6xl mx-auto">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div class="relative">
                        <img src="{{ asset('1759531824627.jpeg') }}" alt="Koussay" class="aspect-square rounded-2xl border border-zinc-800 object-cover w-full">
                    </div>
                    <div>
                        <span class="text-emerald-400 text-sm font-medium tracking-widest uppercase section-header">About</span>
                        <h2 class="mt-4 text-4xl font-bold tracking-tight section-header">Building the future,<br>one line at a time</h2>
                        <p class="mt-6 text-zinc-400 leading-relaxed">
                            I'm a passionate developer with expertise in Laravel, PHP, and modern JavaScript frameworks.
                            I love creating clean, maintainable code and designing interfaces that users love.
                        </p>
                        <p class="mt-4 text-zinc-400 leading-relaxed">
                            With a keen eye for detail and a drive for excellence, I bring ideas to life
                            through thoughtful architecture and pixel-perfect execution.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Skills --}}
        <section id="skills" class="py-32 px-6 bg-zinc-900/30">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <span class="text-emerald-400 text-sm font-medium tracking-widest uppercase section-header">Skills</span>
                    <h2 class="mt-4 text-4xl font-bold tracking-tight section-header">Tech stack</h2>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                    @php
                        $skills = [
                            ['name' => 'Laravel', 'icon' => 'laravel', 'color' => '#FF2D20'],
                            ['name' => 'PHP', 'icon' => 'php', 'color' => '#777BB4'],
                            ['name' => 'Tailwind CSS', 'icon' => 'tailwindcss', 'color' => '#06B6D4'],
                            ['name' => 'JavaScript', 'icon' => 'javascript', 'color' => '#F7DF1E'],
                            ['name' => 'React', 'icon' => 'react', 'color' => '#61DAFB'],
                            ['name' => 'MySQL', 'icon' => 'mysql', 'color' => '#4479A1'],
                            ['name' => 'Git', 'icon' => 'git', 'color' => '#F05032'],
                            ['name' => 'Bootstrap', 'icon' => 'bootstrap', 'color' => '#7952B3'],
                            ['name' => 'GitLab', 'icon' => 'gitlab', 'color' => '#FC6D26'],
                            ['name' => 'Symfony', 'icon' => 'symfony', 'color' => '#FFFFFF'],
                            ['name' => 'REST APIs', 'icon' => 'postman', 'color' => '#FF6C37'],
                            ['name' => 'Jenkins', 'icon' => 'jenkins', 'color' => '#D24939'],
                        ];
                    @endphp
                    @foreach ($skills as $skill)
                        <div class="group p-6 rounded-xl border border-zinc-800 bg-zinc-900/50 hover:border-emerald-500/50 hover:bg-zinc-900 transition-all hover:-translate-y-1 skill-card">
                            <img src="https://cdn.simpleicons.org/{{ $skill['icon'] }}/{{ str_replace('#', '', $skill['color']) }}?viewbox=auto" alt="{{ $skill['name'] }}" class="h-9 mb-3 mx-auto transition-all group-hover:scale-110" loading="lazy">
                            <div class="text-sm font-medium">{{ $skill['name'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Experience --}}
        <section id="experience" class="py-32 px-6 bg-zinc-900/30">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-16">
                    <span class="text-emerald-400 text-sm font-medium tracking-widest uppercase section-header">Experience</span>
                    <h2 class="mt-4 text-4xl font-bold tracking-tight section-header">Where I've worked</h2>
                </div>
                <div class="relative space-y-8">
                    <div class="exp-timeline absolute inset-y-0 left-8 w-px bg-zinc-800 origin-top"></div>
                    @php
                        $experiences = [
                            ['role' => 'Full Stack Developer', 'company' => 'Smoft ERP', 'period' => 'Sep 2025 - Present', 'desc' => 'Continuing development of cloud ERP modules and logistics solutions.'],
                            ['role' => 'Full Stack Developer Intern', 'company' => 'Smoft ERP', 'period' => 'Jan 2025 - Aug 2025', 'desc' => 'Developed a logistics module for a cloud ERP system, working on both front-end and back-end to streamline supply chain management.'],
                            ['role' => 'Front-End Developer Intern', 'company' => 'Converginnov', 'period' => 'July 2022', 'desc' => 'Worked on front-end development using React and Tailwind CSS. Collaborated on building responsive UI components.'],
                        ];
                    @endphp
                    @foreach ($experiences as $exp)
                        <div class="relative pl-20">
                            <div class="absolute left-5 w-6 h-6 rounded-full border-2 border-emerald-500 bg-zinc-950 flex items-center justify-center">
                                <div class="w-2.5 h-2.5 rounded-full bg-emerald-400"></div>
                            </div>
                            <div class="p-6 rounded-xl border border-zinc-800 bg-zinc-900/50 hover:border-zinc-700 transition exp-card">
                                <span class="text-xs text-emerald-400 font-medium">{{ $exp['period'] }}</span>
                                <h3 class="text-lg font-semibold mt-1">{{ $exp['role'] }}</h3>
                                <p class="text-sm text-zinc-500 mb-2">{{ $exp['company'] }}</p>
                                <p class="text-sm text-zinc-400 leading-relaxed">{{ $exp['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Projects --}}
        <section id="projects" class="py-32 px-6">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <span class="text-emerald-400 text-sm font-medium tracking-widest uppercase section-header">Projects</span>
                    <h2 class="mt-4 text-4xl font-bold tracking-tight section-header">Things I've built</h2>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @php
                        $projects = [
                            ['title' => 'Technnova', 'desc' => 'Site e-commerce complet avec panier, gestion des produits et paiement. Construit avec PHP, MySQL, Bootstrap et JavaScript.', 'image' => 'screen.png', 'tags' => ['PHP', 'MySQL', 'JavaScript', 'Bootstrap']],
                            ['title' => 'Task Manager', 'desc' => 'Collaborative project management app with Kanban boards, real-time updates, and team workflows.', 'image' => null, 'tags' => ['Vue.js', 'Laravel', 'WebSockets']],
                            ['title' => 'Analytics Dashboard', 'desc' => 'Interactive data visualization dashboard with customizable widgets and export capabilities.', 'image' => null, 'tags' => ['React', 'D3.js', 'API']],
                        ];
                    @endphp
                    @foreach ($projects as $project)
                        <div class="group rounded-xl border border-zinc-800 bg-zinc-900/30 overflow-hidden hover:border-zinc-700 transition-all hover:-translate-y-1 project-card">
                            <div class="bg-gradient-to-br from-emerald-500/10 to-sky-500/10 flex items-center justify-center overflow-hidden">
                                @if ($project['image'])
                                    <img src="{{ asset($project['image']) }}" alt="{{ $project['title'] }}" class="w-full object-cover group-hover:scale-105 transition-transform duration-500" style="max-height: 280px">
                                @else
                                    <span class="text-6xl opacity-30 group-hover:opacity-50 transition">📁</span>
                                @endif
                            </div>
                            <div class="p-6">
                                <h3 class="text-lg font-semibold mb-2">{{ $project['title'] }}</h3>
                                <p class="text-sm text-zinc-400 leading-relaxed mb-4">{{ $project['desc'] }}</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($project['tags'] as $tag)
                                        <span class="px-2.5 py-1 rounded-md bg-zinc-800 text-xs text-zinc-400">{{ $tag }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Contact --}}
        <section id="contact" class="py-32 px-6 bg-zinc-900/30">
            <div class="max-w-2xl mx-auto text-center">
                    <span class="text-emerald-400 text-sm font-medium tracking-widest uppercase section-header">Contact</span>
                    <h2 class="mt-4 text-4xl font-bold tracking-tight section-header">Let's work together</h2>
                <p class="mt-6 text-zinc-400 leading-relaxed">
                    Have a project in mind? Let's talk about it. I'm always open to new opportunities
                    and interesting collaborations.
                </p>
                <a href="mailto:koussaymbarek21@gmail.com" class="mt-10 inline-flex items-center gap-3 px-8 py-4 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-zinc-950 font-semibold transition-all hover:scale-105 active:scale-95 text-lg">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    koussaymbarek21@gmail.com
                </a>
            </div>
        </section>

        {{-- Footer --}}
        <footer class="py-8 px-6 border-t border-zinc-800">
            <div class="max-w-6xl mx-auto flex items-center justify-between text-sm text-zinc-500">
                <span>&copy; {{ date('Y') }} Koussay. All rights reserved.</span>
                <div class="flex items-center gap-4">
                    <a href="#" class="hover:text-zinc-300 transition">GitHub</a>
                    <a href="#" class="hover:text-zinc-300 transition">LinkedIn</a>
                    <a href="#" class="hover:text-zinc-300 transition">Twitter</a>
                </div>
            </div>
        </footer>

    </body>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/ScrollTrigger.min.js"></script>
    <script>
        gsap.from('.hero-content > *', { opacity: 0, y: 60, duration: 1, stagger: 0.2, ease: 'power4.out' });
        gsap.from('.hero-badge', { opacity: 0, scale: 0.8, duration: 0.8, ease: 'back.out(1.7)' });

        gsap.to('.hero-glow', {
            scrollTrigger: { trigger: '.hero-glow', start: 'top top', end: 'bottom top', scrub: 1 },
            opacity: 0, scale: 0.8, ease: 'none'
        });

        gsap.utils.toArray('.section-header').forEach(el => {
            gsap.from(el, {
                scrollTrigger: { trigger: el, start: 'top 85%', end: 'top 30%', toggleActions: 'play none none reverse' },
                opacity: 0, y: 40, duration: 0.8, ease: 'power3.out'
            });
        });

        gsap.utils.toArray('.skill-card').forEach((card, i) => {
            gsap.from(card, {
                scrollTrigger: { trigger: card, start: 'top 90%', end: 'top 40%', toggleActions: 'play none none reverse' },
                opacity: 0, y: 30, duration: 0.5, delay: i * 0.08, ease: 'back.out(1.4)'
            });
        });

        gsap.utils.toArray('.exp-card').forEach((card, i) => {
            gsap.from(card, {
                scrollTrigger: { trigger: card, start: 'top 88%', end: 'top 35%', toggleActions: 'play none none reverse' },
                opacity: 0, x: i % 2 === 0 ? -40 : 40, duration: 0.7, delay: i * 0.15, ease: 'power3.out'
            });
        });

        gsap.from('.exp-timeline', {
            scrollTrigger: { trigger: '.exp-timeline', start: 'top 80%', end: 'bottom 20%', scrub: 1 },
            scaleY: 0, transformOrigin: 'top center', ease: 'none'
        });

        gsap.utils.toArray('.project-card').forEach((card, i) => {
            gsap.from(card, {
                scrollTrigger: { trigger: card, start: 'top 88%', end: 'top 35%', toggleActions: 'play none none reverse' },
                opacity: 0, y: 50, duration: 0.6, delay: i * 0.12, ease: 'power3.out'
            });
        });

        gsap.to('.scroll-progress', {
            scrollTrigger: { trigger: 'body', start: 'top top', end: 'bottom bottom', scrub: 1 },
            scaleX: 1, transformOrigin: 'left center', ease: 'none'
        });

        gsap.to('nav', {
            scrollTrigger: { trigger: 'body', start: '100px top', end: 'max', scrub: 1 },
            backgroundColor: 'rgba(9,9,11,0.95)', ease: 'none'
        });
    </script>
</html>
