<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 dark:text-gray-100 leading-tight">
            {{ __('Teacher Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Welcome, {{ $teacher->name }}</h3>
                <p class="text-gray-700 dark:text-gray-400 mt-2">Use the dashboard below to get an overview of your students and classes.</p>

                <!-- overview cards -->
                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white dark:bg-gray-800 p-4 rounded-md shadow">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Students</div>
                        <div class="mt-2 text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ $totalStudents }}</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 p-4 rounded-md shadow">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Subjects (all)</div>
                        <div class="mt-2 text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ $totalSubjects }}</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 p-4 rounded-md shadow">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Active classes</div>
                        <div class="mt-2 text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ $activeClasses }}</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 p-4 rounded-md shadow">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Avg. completion</div>
                        <div class="mt-2 text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ number_format($avgCompletion ?? 0, 1) }}%</div>
                    </div>
                </div>

                <div class="mt-8 flex space-x-4 flex-wrap">
                    <a href="{{ route('teacher.students') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">
                        View Students
                    </a>
                    <a href="{{ route('teacher.lessons') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                        Lesson Planner
                    </a>
                    <a href="{{ route('teacher.sessions') }}" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg">
                        Session Log
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>