<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            {{ __('Edit Subject') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('subjects.update', $subject->id) }}">
                        @csrf
                        @method('PUT')

                        <!-- Subject Name -->
                        <div class="mb-6">
                            <label for="name" class="block text-sm font-medium text-gray-300 mb-2">
                                Subject Name
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name', $subject->name) }}" required
                                class="w-full bg-gray-700 border-gray-600 text-gray-100 rounded-md px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="e.g., Mathematics, Physics, History">
                            @error('name')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Difficulty Level -->
                        <div class="mb-6">
                            <label for="difficulty_level" class="block text-sm font-medium text-gray-300 mb-2">
                                Difficulty Level (1-5)
                            </label>
                            <div class="flex items-center gap-4">
                                <input type="range" name="difficulty_level" id="difficulty_level" 
                                    value="{{ old('difficulty_level', $subject->difficulty_level) }}" min="1" max="5" required
                                    class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer"
                                    oninput="this.nextElementSibling.textContent = this.value">
                                <span class="text-2xl font-bold text-indigo-400 w-8 text-center">{{ $subject->difficulty_level }}</span>
                            </div>
                            <div class="flex justify-between text-xs text-gray-500 mt-1">
                                <span>Easy</span>
                                <span>Hard</span>
                            </div>
                            @error('difficulty_level')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Exam Date -->
                        <div class="mb-6">
                            <label for="exam_date" class="block text-sm font-medium text-gray-300 mb-2">
                                Exam Date
                            </label>
                            <input type="date" name="exam_date" id="exam_date" value="{{ old('exam_date', $subject->exam_date->format('Y-m-d')) }}" required
                                class="w-full bg-gray-700 border-gray-600 text-gray-100 rounded-md px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                            @error('exam_date')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Total Hours Needed -->
                        <div class="mb-6">
                            <label for="total_hours_needed" class="block text-sm font-medium text-gray-300 mb-2">
                                Total Hours Needed for This Subject
                            </label>
                            <input type="number" name="total_hours_needed" id="total_hours_needed" 
                                value="{{ old('total_hours_needed', $subject->total_hours_needed) }}" required min="1"
                                class="w-full bg-gray-700 border-gray-600 text-gray-100 rounded-md px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="e.g., 20">
                            <p class="mt-1 text-xs text-gray-500">Hours completed: {{ round($subject->hours_completed, 1) }}</p>
                            @error('total_hours_needed')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-4">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-md transition">
                                Update Subject
                            </button>
                            <a href="{{ route('subjects.index') }}" class="bg-gray-700 hover:bg-gray-600 text-gray-300 px-6 py-2 rounded-md transition">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
