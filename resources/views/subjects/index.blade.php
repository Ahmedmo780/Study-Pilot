<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            {{ __('My Subjects') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-900 border border-green-700 text-green-300 px-4 py-3 rounded relative mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Add Subject Button -->
            <div class="mb-6">
                <a href="{{ route('subjects.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md transition">
                    + Add New Subject
                </a>
            </div>

            <!-- Subjects List -->
            @if($subjects->isEmpty())
                <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <p class="text-gray-400 mb-4">You haven't added any subjects yet.</p>
                        <a href="{{ route('subjects.create') }}" class="text-indigo-400 hover:text-indigo-300">
                            Add your first subject
                        </a>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($subjects as $subject)
                        <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-100">{{ $subject->name }}</h3>
                                    <div class="text-sm text-gray-400">
                                        Exam: {{ \Carbon\Carbon::parse($subject->exam_date)->format('M d, Y') }}
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <a href="{{ route('subjects.edit', $subject->id) }}" class="text-gray-400 hover:text-gray-300">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route('subjects.destroy', $subject->id) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-gray-400 hover:text-red-400" onclick="return confirm('Are you sure?')">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Difficulty Level -->
                            <div class="mb-3">
                                <div class="text-sm text-gray-400 mb-1">Difficulty Level</div>
                                <div class="flex gap-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <div class="w-6 h-2 rounded {{ $i <= $subject->difficulty_level ? 'bg-indigo-500' : 'bg-gray-700' }}"></div>
                                    @endfor
                                </div>
                            </div>

                            <!-- Progress -->
                            <div>
                                <div class="text-sm text-gray-400 mb-1">
                                    Progress: {{ round($subject->hours_completed, 1) }}/{{ $subject->total_hours_needed }} hours
                                </div>
                                <div class="w-full bg-gray-700 rounded-full h-2">
                                    <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ min(($subject->hours_completed / $subject->total_hours_needed) * 100, 100) }}%"></div>
                                </div>
                            </div>

                            <!-- Days Until Exam -->
                            <div class="mt-4 text-sm text-gray-400">
                                @php
                                    $daysUntil = \Carbon\Carbon::parse($subject->exam_date)->diffInDays(now());
                                @endphp
                                @if($daysUntil <= 7)
                                    <span class="text-red-400">⚠️ {{ $daysUntil }} days until exam</span>
                                @else
                                    <span>{{ $daysUntil }} days until exam</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
