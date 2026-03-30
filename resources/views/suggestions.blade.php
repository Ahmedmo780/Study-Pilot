<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 dark:text-gray-100 leading-tight">
            {{ __('Smart Suggestions') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Performance Overview -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Your Performance (Last 7 Days)</h3>
                    <div class="flex items-center gap-4">
                        <div class="flex-1">
                            <div class="w-full bg-gray-700 rounded-full h-4">
                                <div class="bg-indigo-600 h-4 rounded-full transition-all" style="width: {{ $avgCompletion }}%"></div>
                            </div>
                        </div>
                        <div class="text-2xl font-bold text-indigo-400">{{ round($avgCompletion) }}%</div>
                    </div>
                    <p class="text-gray-700 dark:text-gray-400 mt-2">Average completion rate</p>
                </div>
            </div>

            <!-- Suggestions -->
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Personalized Suggestions</h3>
            
            @if(empty($suggestions))
                <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <p class="text-gray-700 dark:text-gray-400">Complete study sessions to get personalized suggestions!</p>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    @foreach($suggestions as $suggestion)
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <div class="flex items-start gap-4">
                                <!-- Icon -->
                                <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center
                                    @if($suggestion['type'] === 'reduce_hours') bg-yellow-900
                                    @elseif($suggestion['type'] === 'break_tasks') bg-purple-900
                                    @elseif($suggestion['type'] === 'urgent_exam') bg-red-900
                                    @else bg-green-900 @endif">
                                    @if($suggestion['icon'] === 'clock')
                                        <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    @elseif($suggestion['icon'] === 'puzzle')
                                        <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z" />
                                        </svg>
                                    @elseif($suggestion['icon'] === 'alert')
                                        <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    @else
                                        <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    @endif
                                </div>

                                <!-- Content -->
                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-gray-100">{{ $suggestion['title'] }}</h4>
                                    <p class="text-gray-700 dark:text-gray-400 mt-1">{{ $suggestion['message'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Quick Tips -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Study Tips</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-gray-700 rounded-lg p-4">
                            <h4 class="font-medium text-gray-100 mb-2">🎯 Set Clear Goals</h4>
                            <p class="text-gray-400 text-sm">Before each study session, write down exactly what you want to accomplish.</p>
                        </div>
                        <div class="bg-gray-200 dark:bg-gray-700 rounded-lg p-4">
                            <h4 class="font-medium text-gray-900 dark:text-gray-100 mb-2">📝 Active Recall</h4>
                            <p class="text-gray-700 dark:text-gray-400 text-sm">Test yourself instead of passively re-reading notes.</p>
                        </div>
                        <div class="bg-gray-200 dark:bg-gray-700 rounded-lg p-4">
                            <h4 class="font-medium text-gray-900 dark:text-gray-100 mb-2">💤 Rest Well</h4>
                            <p class="text-gray-700 dark:text-gray-400 text-sm">Sleep is crucial for memory consolidation. Aim for 7-9 hours.</p>
                        </div>
                        <div class="bg-gray-200 dark:bg-gray-700 rounded-lg p-4">
                            <h4 class="font-medium text-gray-900 dark:text-gray-100 mb-2">🚶 Take Breaks</h4>
                            <p class="text-gray-700 dark:text-gray-400 text-sm">Short breaks improve focus. Try the Pomodoro technique!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
