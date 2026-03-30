<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            {{ __('Stress Relief & Wellness') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Introduction -->
            <div class="bg-gradient-to-r from-indigo-900 to-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-center">
                    <h3 class="text-2xl font-bold text-gray-100 mb-2">🧘 Take a Breath</h3>
                    <p class="text-gray-300">Feeling overwhelmed? Take a moment to relax and recharge.</p>
                </div>
            </div>

            <!-- Breathing Exercises -->
            <h3 class="text-lg font-semibold text-gray-100 mb-4">Breathing Exercises</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                @foreach($tips as $tip)
                    @if($tip['category'] === 'breathing')
                        <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-blue-900 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-100">{{ $tip['title'] }}</h4>
                                    <p class="text-gray-400 mt-1">{{ $tip['description'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- Physical Exercises -->
            <h3 class="text-lg font-semibold text-gray-100 mb-4">Quick Physical Relief</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                @foreach($tips as $tip)
                    @if($tip['category'] === 'physical')
                        <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-green-900 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-100">{{ $tip['title'] }}</h4>
                                    <p class="text-gray-400 mt-1">{{ $tip['description'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- Mindfulness -->
            <h3 class="text-lg font-semibold text-gray-100 mb-4">Mindfulness</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                @foreach($tips as $tip)
                    @if($tip['category'] === 'mindfulness')
                        <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-purple-900 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-100">{{ $tip['title'] }}</h4>
                                    <p class="text-gray-400 mt-1">{{ $tip['description'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- Motivational Messages -->
            <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-100 mb-4">💪 Stay Motivated</h3>
                    <div class="text-center">
                        <p class="text-xl text-indigo-400 italic">"{{ $motivationalQuotes[array_rand($motivationalQuotes)] ?? 'Take it one step at a time. You\'re doing great!' }}"</p>
                    </div>
                </div>
            </div>

            <!-- Emergency Relaxation -->
            <div class="bg-red-900 bg-opacity-30 overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-100 mb-4">🆘 Need Immediate Relief?</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="text-center p-4">
                            <div class="text-3xl mb-2">👀</div>
                            <p class="text-gray-300">Close your eyes for 30 seconds</p>
                        </div>
                        <div class="text-center p-4">
                            <div class="text-3xl mb-2">💧</div>
                            <p class="text-gray-300">Splash cold water on your face</p>
                        </div>
                        <div class="text-center p-4">
                            <div class="text-3xl mb-2">🚶</div>
                            <p class="text-gray-300">Take a short walk</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
