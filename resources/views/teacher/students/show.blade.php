<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 dark:text-gray-100 leading-tight">
            {{ __('Student Progress') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                @php
                    $avgCompletion = $user->progress()->avg('completion_percentage') ?? 0;
                    $sessionCount = $user->studySessions()->where('completed', true)->count();
                @endphp
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                    {{ $user->name }} ({{ $user->email }})
                </h3>
                <p class="text-gray-700 dark:text-gray-400 mt-2">
                    Average completion <strong>{{ round($avgCompletion) }}%</strong>, {{ $sessionCount }} completed sessions.
                </p>

                <div class="mt-6">
                    <h4 class="text-gray-900 dark:text-gray-200 font-semibold">Subjects</h4>
                    <ul class="list-disc pl-5 text-gray-700 dark:text-gray-300">
                        @foreach($user->subjects as $subject)
                            <li>{{ $subject->name }} - difficulty {{ $subject->difficulty ?? 'N/A' }}</li>
                        @endforeach
                    </ul>
                </div>

                <div class="mt-6">
                    <h4 class="text-gray-900 dark:text-gray-200 font-semibold">Recent Progress</h4>
                    <ul class="list-disc pl-5 text-gray-700 dark:text-gray-300">
                        @foreach($user->progress as $progress)
                            <li>{{ $progress->date->format('Y-m-d') }}: {{ $progress->completion_percentage }}%</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>