<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Attendance Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Student Attendance Card -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border-b-4 border-indigo-500 hover:shadow-lg transition-shadow duration-300">
                    <div class="p-8 text-gray-900 dark:text-gray-100">
                        <div class="flex items-center mb-4">
                            <div class="p-3 bg-indigo-100 dark:bg-indigo-900 rounded-full mr-4 text-indigo-600 dark:text-indigo-400">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 14l9-5-9-5-9 5 9 5zm0 0v6m0-6L3 9m9 5l9-5" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold">{{ __('Student Attendance') }}</h3>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">
                            Mark daily attendance for students class-wise. Manage presence, absence, and late arrivals.
                        </p>
                        <a href="{{ route('attendance.student') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Mark Student Attendance') }}
                            <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Staff Attendance Card -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border-b-4 border-emerald-500 hover:shadow-lg transition-shadow duration-300">
                    <div class="p-8 text-gray-900 dark:text-gray-100">
                        <div class="flex items-center mb-4">
                            <div class="p-3 bg-emerald-100 dark:bg-emerald-900 rounded-full mr-4 text-emerald-600 dark:text-emerald-400">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold">{{ __('Staff Attendance') }}</h3>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">
                            Mark daily attendance for teachers and other staff members. Track leave and half-days.
                        </p>
                        <a href="{{ route('attendance.staff') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 focus:bg-emerald-700 active:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Mark Staff Attendance') }}
                            <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Reports Card (Placeholder) -->
            <div class="mt-8 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900 dark:text-gray-100">
                    <h3 class="text-xl font-bold mb-4">{{ __('Quick Stats - Today') }}</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg text-center">
                            <span class="block text-3xl font-bold text-indigo-600 dark:text-indigo-400">0</span>
                            <span class="text-gray-500 dark:text-gray-400 text-sm uppercase tracking-wider">{{ __('Students Present') }}</span>
                        </div>
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg text-center">
                            <span class="block text-3xl font-bold text-emerald-600 dark:text-emerald-400">0</span>
                            <span class="text-gray-500 dark:text-gray-400 text-sm uppercase tracking-wider">{{ __('Staff Present') }}</span>
                        </div>
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg text-center">
                            <span class="block text-3xl font-bold text-rose-600 dark:text-rose-400">0</span>
                            <span class="text-gray-500 dark:text-gray-400 text-sm uppercase tracking-wider">{{ __('Total Absents') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
