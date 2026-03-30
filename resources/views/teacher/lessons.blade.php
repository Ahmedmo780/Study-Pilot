<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 dark:text-gray-100 leading-tight">
            {{ __('Lesson Planner') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Prepare Your Lessons</h3>
                <p class="text-gray-700 dark:text-gray-300 mt-2">
                    This area is dedicated to helping you outline and organise lesson material for your students.
                    (Functionality coming soon.)
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
