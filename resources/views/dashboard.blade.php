<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 dark:text-gray-100 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Message -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-2xl font-bold mb-2">Welcome back, {{ Auth::user()->name }}!</h3>
                    <p class="text-gray-700 dark:text-gray-400">Let's make today productive. Here's your study overview.</p>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-700 dark:text-gray-400 text-sm">Today's Progress</div>
                    <div class="text-3xl font-bold text-indigo-400">{{ $completionPercentage ?? 0 }}%</div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-700 dark:text-gray-400 text-sm">Planned Hours</div>
                    <div class="text-3xl font-bold text-green-400">{{ $totalPlanned ?? 0 }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-700 dark:text-gray-400 text-sm">Completed Hours</div>
                    <div class="text-3xl font-bold text-blue-400">{{ $totalCompleted ?? 0 }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-700 dark:text-gray-400 text-sm">Subjects</div>
                    <div class="text-3xl font-bold text-purple-400">{{ $subjects->count() ?? 0 }}</div>
                </div>
            </div>

            <!-- Generate Schedule Section -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Smart Study Scheduler</h3>
                    <form method="POST" action="{{ route('dashboard.generate-schedule') }}" class="flex items-center gap-4">
                        @csrf
                        <div class="flex items-center gap-2">
                            <label for="available_hours" class="text-gray-700 dark:text-gray-300">Available study hours today:</label>
                            <input type="number" name="available_hours" id="available_hours" value="4" min="1" max="12" 
                                class="bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-200 rounded-md w-20 px-3 py-2">
                        </div>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md transition">
                            Generate Schedule
                        </button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Today's Study Plan -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Today's Study Plan</h3>
                        @if($todayPlans->isEmpty())
                            <p class="text-gray-700 dark:text-gray-400">No study plans for today. Generate a schedule to get started!</p>
                        @else
                            <div class="space-y-3">
                                @foreach($todayPlans as $plan)
                                    <div class="flex items-center justify-between bg-gray-200 dark:bg-gray-700 rounded-lg p-4">
                                        <div>
                                            <div class="font-medium text-gray-900 dark:text-gray-100">{{ $plan->subject->name ?? 'Unknown' }}</div>
                                            <div class="text-sm text-gray-700 dark:text-gray-400">
                                                {{ $plan->completed_hours }}/{{ $plan->planned_hours }} hours completed
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            @if($plan->status === 'completed')
                                                <span class="px-2 py-1 text-xs rounded-full bg-green-900 text-green-300">Completed</span>
                                            @else
                                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-900 text-yellow-300">Pending</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Upcoming Exams -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Upcoming Exams</h3>
                        @if($upcomingExams->isEmpty())
                            <p class="text-gray-700 dark:text-gray-400">No upcoming exams. Add subjects with exam dates!</p>
                        @else
                            <div class="space-y-3">
                                @foreach($upcomingExams as $subject)
                                    <div class="flex items-center justify-between bg-gray-200 dark:bg-gray-700 rounded-lg p-4">
                                        <div>
                                            <div class="font-medium text-gray-900 dark:text-gray-100">{{ $subject->name }}</div>
                                            <div class="text-sm text-gray-700 dark:text-gray-400">
                                                {{ \Carbon\Carbon::parse($subject->exam_date)->diffInDays(now()) }} days remaining
                                            </div>
                                        </div>
                                        <div class="text-right text-sm text-gray-400">
                                            {{ \Carbon\Carbon::parse($subject->exam_date)->format('M d, Y') }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Recent Progress Chart -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Weekly Progress</h3>
                    @if($recentProgress->isEmpty())
                        <p class="text-gray-700 dark:text-gray-400">No progress data yet. Complete study sessions to see your progress!</p>
                    @else
                        <div class="flex items-end justify-between h-40 gap-2">
                            @foreach($recentProgress as $progress)
                                <div class="flex flex-col items-center flex-1">
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-t relative" style="height: {{ $progress->completion_percentage }}%">
                                        <div class="absolute bottom-0 w-full bg-indigo-600 rounded-t" style="height: 100%"></div>
                                    </div>
                                    <div class="text-xs text-gray-700 dark:text-gray-400 mt-2">{{ \Carbon\Carbon::parse($progress->date)->format('D') }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
