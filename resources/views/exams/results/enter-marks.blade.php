<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Enter Marks') }}: {{ $schedule->schoolClass->name }} - {{ $schedule->subject->name }}
            </h2>
            <div class="flex items-center space-x-2">
                <span class="text-sm text-gray-500 dark:text-gray-400">Exam:</span>
                <span class="font-bold text-gray-800 dark:text-gray-200">{{ $schedule->exam->name }}</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-6 p-4 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg border border-indigo-100 dark:border-indigo-800">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-center">
                            <div>
                                <span class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Class</span>
                                <p class="font-bold">{{ $schedule->schoolClass->name }}</p>
                            </div>
                            <div>
                                <span class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Subject</span>
                                <p class="font-bold">{{ $schedule->subject->name }} ({{ $schedule->subject->code }})</p>
                            </div>
                            <div>
                                <span class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Max Marks</span>
                                <p class="font-bold text-indigo-600 dark:text-indigo-400">{{ $schedule->max_marks }}</p>
                            </div>
                            <div>
                                <span class="text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">Passing Marks</span>
                                <p class="font-bold text-emerald-600 dark:text-emerald-400">{{ $schedule->passing_marks }}</p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('exams.marks.store', $schedule) }}">
                        @csrf
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-24">Roll No</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Student Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-32">Marks Obtained</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-24 text-center">Absent?</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($students as $student)
                                        @php
                                            $result = $results->get($student->id);
                                        @endphp
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100 italic">{{ $student->roll_number }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-gray-100">
                                                {{ $student->first_name }} {{ $student->last_name }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <x-text-input 
                                                    name="marks[{{ $student->id }}][marks]" 
                                                    type="number" 
                                                    step="0.01" 
                                                    min="0" 
                                                    max="{{ $schedule->max_marks }}" 
                                                    class="block w-full text-sm font-bold {{ ($result && $result->marks_obtained < $schedule->passing_marks) ? 'text-rose-600 border-rose-300' : '' }}" 
                                                    value="{{ $result->marks_obtained ?? '' }}"
                                                    placeholder="0.00"
                                                />
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                                <input type="checkbox" name="marks[{{ $student->id }}][absent]" {{ ($result && $result->is_absent) ? 'checked' : '' }} class="rounded border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800">
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <x-text-input 
                                                    name="marks[{{ $student->id }}][remarks]" 
                                                    type="text" 
                                                    class="mt-1 block w-full text-sm" 
                                                    value="{{ $result->remarks ?? '' }}"
                                                    placeholder="Optional"
                                                />
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-8 flex justify-between items-center">
                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                <span class="mr-4"><i class="fas fa-info-circle mr-1"></i> Marks should not exceed <b>{{ $schedule->max_marks }}</b></span>
                            </div>
                            <div class="flex space-x-3">
                                <a href="{{ route('exams.show', $schedule->exam) }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    {{ __('Cancel') }}
                                </a>
                                <x-primary-button>
                                    {{ __('Save Marks') }}
                                </x-primary-button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
