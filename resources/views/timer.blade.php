<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 dark:text-gray-100 leading-tight">
            {{ __('Focus Timer - Pomodoro') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Timer Section -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-6">Pomodoro Timer</h3>
                        
                        <!-- Timer Display -->
                        <div class="mb-8">
                            <div id="timer-display" class="text-7xl font-bold text-indigo-400 mb-4">25:00</div>
                            <div id="session-type" class="text-xl text-gray-700 dark:text-gray-300">Ready to Focus</div>
                        </div>

                        <!-- Subject Selection -->
                        <div class="mb-6">
                            <label for="subject-select" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Select Subject
                            </label>
                            <select id="subject-select" class="w-full bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-200 rounded-md px-4 py-2">
                                <option value="">-- Select a subject --</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Timer Controls -->
                        <div class="flex justify-center gap-4 mb-6">
                            <button id="start-study" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg transition text-lg">
                                Start Study (25 min)
                            </button>
                            <button id="start-break" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition text-lg">
                                Start Break (5 min)
                            </button>
                        </div>

                        <button id="end-session" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg transition text-lg hidden">
                            End Session
                        </button>

                        <!-- Timer Instructions -->
                        <div class="mt-6 text-gray-700 dark:text-gray-400 text-sm">
                            <p>🍅 Pomodoro Technique:</p>
                            <p>1. Study for 25 minutes</p>
                            <p>2. Take a 5-minute break</p>
                            <p>3. After 4 sessions, take a longer break</p>
                        </div>
                    </div>
                </div>

                <!-- Today's Sessions -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Today's Sessions</h3>
                        
                        @if($recentSessions->isEmpty())
                            <p class="text-gray-700 dark:text-gray-400">No sessions completed today yet.</p>
                        @else
                            <div class="space-y-3">
                                @foreach($recentSessions as $session)
                                    <div class="flex items-center justify-between bg-gray-200 dark:bg-gray-700 rounded-lg p-4">
                                        <div>
                                            <div class="font-medium text-gray-900 dark:text-gray-100">
                                                {{ $session->type === 'study' ? '📚 Study' : '☕ Break' }}
                                            </div>
                                            <div class="text-sm text-gray-700 dark:text-gray-400">
                                                {{ $session->subject->name ?? 'No subject' }}
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-indigo-400 font-semibold">{{ $session->duration }} min</div>
                                            <div class="text-xs text-gray-500">
                                                {{ \Carbon\Carbon::parse($session->start_time)->format('H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <!-- Quick Stats -->
                        <div class="mt-6 pt-6 border-t border-gray-700">
                            <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Today's Summary</h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-green-400">
                                        {{ $recentSessions->where('type', 'study')->sum('duration') }}
                                    </div>
                                    <div class="text-xs text-gray-500">Study Minutes</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-blue-400">
                                        {{ $recentSessions->where('completed', true)->count() }}
                                    </div>
                                    <div class="text-xs text-gray-500">Sessions Completed</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let timerInterval = null;
        let remainingSeconds = 25 * 60;
        let isRunning = false;
        let currentSessionId = null;

        const timerDisplay = document.getElementById('timer-display');
        const sessionType = document.getElementById('session-type');
        const subjectSelect = document.getElementById('subject-select');
        const startStudyBtn = document.getElementById('start-study');
        const startBreakBtn = document.getElementById('start-break');
        const endSessionBtn = document.getElementById('end-session');

        function updateDisplay() {
            const minutes = Math.floor(remainingSeconds / 60);
            const seconds = remainingSeconds % 60;
            timerDisplay.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }

        function startTimer(duration, type) {
            if (isRunning) return;
            
            const subjectId = subjectSelect.value;
            if (type === 'study' && !subjectId) {
                alert('Please select a subject for study sessions');
                return;
            }

            // Start session via API
            fetch('{{ route("timer.start") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    subject_id: subjectId,
                    type: type
                })
            })
            .then(response => response.json())
            .then(data => {
                currentSessionId = data.session_id;
                
                remainingSeconds = duration * 60;
                isRunning = true;
                updateDisplay();

                sessionType.textContent = type === 'study' ? '📚 Study Time' : '☕ Break Time';
                
                startStudyBtn.classList.add('hidden');
                startBreakBtn.classList.add('hidden');
                endSessionBtn.classList.remove('hidden');

                timerInterval = setInterval(() => {
                    remainingSeconds--;
                    updateDisplay();

                    if (remainingSeconds <= 0) {
                        clearInterval(timerInterval);
                        endSession(currentSessionId);
                        alert(type === 'study' ? 'Study session complete! Time for a break.' : 'Break is over! Ready to study?');
                    }
                }, 1000);
            });
        }

        function endSession(sessionId) {
            if (!sessionId) return;

            fetch('{{ route("timer.end") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ session_id: sessionId })
            })
            .then(response => response.json())
            .then(data => {
                clearInterval(timerInterval);
                isRunning = false;
                remainingSeconds = 25 * 60;
                currentSessionId = null;
                updateDisplay();
                
                sessionType.textContent = 'Ready to Focus';
                startStudyBtn.classList.remove('hidden');
                startBreakBtn.classList.remove('hidden');
                endSessionBtn.classList.add('hidden');

                location.reload();
            });
        }

        startStudyBtn.addEventListener('click', () => startTimer(25, 'study'));
        startBreakBtn.addEventListener('click', () => startTimer(5, 'break'));
        endSessionBtn.addEventListener('click', () => endSession(currentSessionId));
    </script>
</x-app-layout>
