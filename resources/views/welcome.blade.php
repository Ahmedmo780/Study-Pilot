<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="StudyPilot - Your Smart Study Companion. Organize study time, track progress, and beat procrastination.">
        
        <title>StudyPilot - Your Smart Study Companion</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Vite / Tailwind assets -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            body {
                font-family: 'Figtree', sans-serif;
                background-color: #0f172a;
                color: #f1f5f9;
                overflow-x: hidden; /* avoid horizontal scroll */
            }
            
            .hero-gradient {
                background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 50%, #1e1b4b 100%);
                /* removed fixed min-height so the section wraps content */
                overflow-x: hidden;
            }
            
            .card-hover {
                transition: all 0.3s ease;
            }
            
            .card-hover:hover {
                transform: translateY(-5px);
                box-shadow: 0 20px 40px rgba(99, 102, 241, 0.2);
            }
            
            .glow {
                animation: glow 2s ease-in-out infinite alternate;
            }
            
            @keyframes glow {
                from {
                    box-shadow: 0 0 20px rgba(99, 102, 241, 0.3);
                }
                to {
                    box-shadow: 0 0 40px rgba(99, 102, 241, 0.6);
                }
            }
            
            .float {
                animation: float 3s ease-in-out infinite;
            }
            
            @keyframes float {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-10px); }
            }
        </style>
    </head>
    <body>
        <div class="hero-gradient">
            <!-- Navigation -->
            <nav class="flex items-center justify-between px-8 py-6 max-w-7xl mx-auto">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-indigo-600 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <span class="text-2xl font-bold text-white">StudyPilot</span>
            </div>
            
            <div class="flex items-center gap-4">
                {{-- <button id="theme-toggle" class="text-gray-200 hover:text-white focus:outline-none" aria-label="Toggle theme">
                    <svg id="toggle-light" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m8.66-9h-1M4.34 12h-1m15.07 6.07l-.71-.71M6.34 6.34l-.71-.71m15.07 0l-.71.71M6.34 17.66l-.71.71M12 5a7 7 0 100 14 7 7 0 000-14z" />
                    </svg>
                    <svg id="toggle-dark" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3a7 7 0 109.79 9.79z" />
                    </svg>
                </button> --}}
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-medium transition">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-200 hover:text-white font-medium transition">
                            Log in
                        </a>
                        
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-medium transition">
                                Get Started
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </nav>

        <!-- Hero Section -->
        <div class="hero-gradient">
        <main class="max-w-7xl mx-auto px-8 py-16">
            <div class="text-center mb-16">
                <h1 class="text-5xl md:text-7xl font-bold mb-6 leading-tight">
                    Your <span class="text-indigo-400">Smart Study</span> Companion
                </h1>
                <p class="text-xl text-gray-400 max-w-2xl mx-auto mb-8">
                    Organize your study schedule, beat procrastination, and track your progress with intelligent automation.
                </p>
                <div class="flex justify-center gap-4">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-4 rounded-lg font-semibold text-lg transition glow">
                            Start Free
                        </a>
                    @endif
                    <a href="#features" class="bg-gray-800 hover:bg-gray-700 text-white px-8 py-4 rounded-lg font-semibold text-lg transition border border-gray-700">
                        Learn More
                    </a>
                </div>
            </div>

            <!-- Features Grid -->
            <div id="features" class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
                <!-- Smart Scheduler -->
                <div class="bg-gray-800/50 border border-gray-700 rounded-2xl p-6 card-hover">
                    <div class="w-12 h-12 bg-indigo-900 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Smart Scheduler</h3>
                    <p class="text-gray-400">Input your subjects and exam dates. Our AI automatically generates optimized daily study plans.</p>
                </div>

                <!-- Focus Timer -->
                <div class="bg-gray-800/50 border border-gray-700 rounded-2xl p-6 card-hover">
                    <div class="w-12 h-12 bg-green-900 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Focus Timer</h3>
                    <p class="text-gray-400">Built-in Pomodoro system with 25-minute study sessions and 5-minute breaks.</p>
                </div>

                <!-- Progress Tracking -->
                <div class="bg-gray-800/50 border border-gray-700 rounded-2xl p-6 card-hover">
                    <div class="w-12 h-12 bg-blue-900 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Progress Tracking</h3>
                    <p class="text-gray-400">Visual charts show your daily completion percentage and weekly performance trends.</p>
                </div>

                <!-- Smart Suggestions -->
                <div class="bg-gray-800/50 border border-gray-700 rounded-2xl p-6 card-hover">
                    <div class="w-12 h-12 bg-yellow-900 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Smart Suggestions</h3>
                    <p class="text-gray-400">Get personalized recommendations when you fall behind. We'll help you adjust and stay motivated.</p>
                </div>

                <!-- Stress Relief -->
                <div class="bg-gray-800/50 border border-gray-700 rounded-2xl p-6 card-hover">
                    <div class="w-12 h-12 bg-purple-900 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Stress Relief</h3>
                    <p class="text-gray-400">Quick breathing exercises, study tips, and motivational messages to keep you calm and focused.</p>
                </div>

                <!-- Dark Mode -->
                <div class="bg-gray-800/50 border border-gray-700 rounded-2xl p-6 card-hover">
                    <div class="w-12 h-12 bg-pink-900 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Dark Mode UI</h3>
                    <p class="text-gray-400">Easy on the eyes with a beautiful dark interface designed for focused studying.</p>
                </div>
            </div>

            <!-- How It Works -->
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold mb-8">How It Works</h2>
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="float">
                        <div class="w-16 h-16 bg-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold">1</span>
                        </div>
                        <h3 class="text-lg font-semibold mb-2">Add Your Subjects</h3>
                        <p class="text-gray-400">Enter subject names, difficulty levels, and exam dates.</p>
                    </div>
                    <div class="float" style="animation-delay: 0.5s;">
                        <div class="w-16 h-16 bg-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold">2</span>
                        </div>
                        <h3 class="text-lg font-semibold mb-2">Generate Schedule</h3>
                        <p class="text-gray-400">Our algorithm creates a personalized daily study plan.</p>
                    </div>
                    <div class="float" style="animation-delay: 1s;">
                        <div class="w-16 h-16 bg-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold">3</span>
                        </div>
                        <h3 class="text-lg font-semibold mb-2">Study & Track</h3>
                        <p class="text-gray-400">Use the timer, complete sessions, and watch your progress grow.</p>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="text-center">
                <h2 class="text-3xl font-bold mb-4">Ready to Boost Your Productivity?</h2>
                <p class="text-gray-400 mb-8">Join thousands of students who have transformed their study habits.</p>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-4 rounded-lg font-semibold text-lg transition glow">
                        Create Free Account
                    </a>
                @endif
            </div>
        </main>
        </div>

        <!-- Footer (shared component) -->
        @include('components.footer')
        <script>
            // sync initial theme on welcome page
            const userPref = localStorage.getItem('theme');
            const htmlEl = document.documentElement;
            function updateToggleIcons() {
                const isDark = htmlEl.classList.contains('dark');
                document.getElementById('toggle-light').classList.toggle('hidden', isDark);
                document.getElementById('toggle-dark').classList.toggle('hidden', !isDark);
            }
            if (userPref === 'dark' || (!userPref && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                htmlEl.classList.add('dark');
            } else {
                htmlEl.classList.remove('dark');
            }
            updateToggleIcons();
            const toggle = document.getElementById('theme-toggle');
            if (toggle) {
                toggle.addEventListener('click', () => {
                    htmlEl.classList.toggle('dark');
                    const nowDark = htmlEl.classList.contains('dark');
                    localStorage.setItem('theme', nowDark ? 'dark' : 'light');
                    updateToggleIcons();
                });
            }
        </script>
    </body>
</html>
