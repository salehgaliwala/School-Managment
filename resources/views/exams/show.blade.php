<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Exam Details') }}: {{ $exam->name }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('exams.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    {{ __('Back to List') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Exam Info -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <span class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider">Exam Type</span>
                            <p class="text-lg font-bold">{{ $exam->examType->name }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider">Academic Period</span>
                            <p class="text-lg font-bold">{{ $exam->academicYear->name }} - {{ $exam->semester->name }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider">Dates</span>
                            <p class="text-lg font-bold">{{ $exam->start_date->format('M d') }} to {{ $exam->end_date->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Schedules Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Add Schedule Form -->
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg sticky top-8">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <h3 class="text-lg font-bold mb-4">{{ __('Add Subject Schedule') }}</h3>
                            <form method="POST" action="{{ route('exam-schedules.store') }}">
                                @csrf
                                <input type="hidden" name="exam_id" value="{{ $exam->id }}">
                                
                                <div class="space-y-4">
                                    <div>
                                        <x-input-label for="school_class_id" :value="__('Class')" />
                                        <select id="school_class_id" name="school_class_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
                                            @if(is_iterable($classes))
                                                @foreach($classes as $class)
                                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>

                                    <div>
                                        <x-input-label for="subject_id" :value="__('Subject')" />
                                        <select id="subject_id" name="subject_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
                                            @if(is_iterable($subjects))
                                                @foreach($subjects as $subject)
                                                    <option value="{{ $subject->id }}">{{ $subject->name }} ({{ $subject->code }})</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>

                                    <div>
                                        <x-input-label for="date" :value="__('Date')" />
                                        <x-text-input id="date" name="date" type="date" class="mt-1 block w-full" required />
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <x-input-label for="start_time" :value="__('Start Time')" />
                                            <x-text-input id="start_time" name="start_time" type="time" class="mt-1 block w-full" required />
                                        </div>
                                        <div>
                                            <x-input-label for="end_time" :value="__('End Time')" />
                                            <x-text-input id="end_time" name="end_time" type="time" class="mt-1 block w-full" required />
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <x-input-label for="max_marks" :value="__('Max Marks')" />
                                            <x-text-input id="max_marks" name="max_marks" type="number" class="mt-1 block w-full" required />
                                        </div>
                                        <div>
                                            <x-input-label for="passing_marks" :value="__('Passing Marks')" />
                                            <x-text-input id="passing_marks" name="passing_marks" type="number" class="mt-1 block w-full" required />
                                        </div>
                                    </div>

                                    <div>
                                        <x-input-label for="room_number" :value="__('Room Number')" />
                                        <x-text-input id="room_number" name="room_number" type="text" class="mt-1 block w-full" placeholder="Optional" />
                                    </div>

                                    <div class="pt-4">
                                        <x-primary-button class="w-full justify-center">
                                            {{ __('Add to Schedule') }}
                                        </x-primary-button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Existing Schedules -->
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <h3 class="text-lg font-bold mb-4">{{ __('Exam Timetable') }}</h3>
                            
                            @if($exam->schedules->isEmpty())
                                <p class="text-gray-500 dark:text-gray-400 italic">No schedules added yet.</p>
                            @else
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                        <thead class="bg-gray-50 dark:bg-gray-700">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Date & Time</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Class & Subject</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Marks</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                            @foreach($exam->schedules->sortBy('date') as $schedule)
                                                <tr>
                                                    <td class="px-4 py-4 whitespace-nowrap">
                                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $schedule->date->format('M d, Y') }}</div>
                                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $schedule->start_time }} - {{ $schedule->end_time }}</div>
                                                    </td>
                                                    <td class="px-4 py-4 whitespace-nowrap">
                                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $schedule->schoolClass->name }}</div>
                                                        <div class="text-sm text-indigo-600 dark:text-indigo-400">{{ $schedule->subject->name }}</div>
                                                    </td>
                                                    <td class="px-4 py-4 whitespace-nowrap">
                                                        <div class="text-sm text-gray-900 dark:text-gray-100">{{ $schedule->max_marks }} (Pass: {{ $schedule->passing_marks }})</div>
                                                    </td>
                                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                                        <a href="{{ route('exams.marks.index', $schedule) }}" class="text-emerald-600 hover:text-emerald-900 mr-3 inline-block">Enter Marks</a>
                                                        <form method="POST" action="{{ route('exam-schedules.destroy', $schedule) }}" class="inline-block" onsubmit="return confirm('Remove this schedule?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-rose-600 hover:text-rose-900">Remove</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
