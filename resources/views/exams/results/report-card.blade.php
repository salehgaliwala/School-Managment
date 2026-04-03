<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Student Report Card') }}
            </h2>
            <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                </svg>
                {{ __('Print Report') }}
            </button>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div id="report-card" class="bg-white dark:bg-gray-800 shadow-xl sm:rounded-lg overflow-hidden border-2 border-indigo-100 dark:border-indigo-900">
                <!-- School Header -->
                <div class="p-8 bg-indigo-600 text-white text-center border-b-4 border-amber-400">
                    <h1 class="text-3xl font-extrabold uppercase tracking-widest">{{ config('app.name', 'School Management System') }}</h1>
                    <p class="mt-2 text-indigo-100 tracking-wide uppercase text-sm">Academic Excellence & Discipline</p>
                    <div class="mt-4 flex justify-center space-x-6">
                        <span class="text-xs">{{ __('Exam') }}: <b class="text-amber-300 uppercase">{{ $exam->name }}</b></span>
                        <span class="text-xs">{{ __('Session') }}: <b class="text-amber-300">{{ $exam->academicYear->name }}</b></span>
                    </div>
                </div>

                <!-- Student Info -->
                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8 bg-gray-50 dark:bg-gray-900/50">
                    <div class="space-y-3">
                        <div class="flex items-center space-x-4">
                            <div class="w-20 h-20 bg-indigo-100 dark:bg-indigo-900 rounded-lg flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-gray-900 dark:text-gray-100 uppercase">{{ $student->first_name }} {{ $student->last_name }}</h3>
                                <p class="text-indigo-600 dark:text-indigo-400 font-bold tracking-tighter">Student ID: {{ $student->registration_number }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 text-sm font-medium">
                        <div class="p-3 bg-white dark:bg-gray-800 rounded shadow-sm border border-gray-100 dark:border-gray-700">
                            <p class="text-gray-500 dark:text-gray-400 uppercase text-[10px]">Class</p>
                            <p class="text-gray-900 dark:text-gray-100 font-bold">{{ $student->class->name }}</p>
                        </div>
                        <div class="p-3 bg-white dark:bg-gray-800 rounded shadow-sm border border-gray-100 dark:border-gray-700">
                            <p class="text-gray-500 dark:text-gray-400 uppercase text-[10px]">Roll No</p>
                            <p class="text-gray-900 dark:text-gray-100 font-bold">#{{ $student->roll_number }}</p>
                        </div>
                        <div class="p-3 bg-white dark:bg-gray-800 rounded shadow-sm border border-gray-100 dark:border-gray-700">
                            <p class="text-gray-500 dark:text-gray-400 uppercase text-[10px]">Division</p>
                            <p class="text-gray-900 dark:text-gray-100 font-bold uppercase">{{ $student->section->name }}</p>
                        </div>
                        <div class="p-3 bg-white dark:bg-gray-800 rounded shadow-sm border border-gray-100 dark:border-gray-700">
                            <p class="text-gray-500 dark:text-gray-400 uppercase text-[10px]">GPA / Grade</p>
                            <p class="text-indigo-600 dark:text-indigo-400 font-black text-lg">{{ number_format($gpa, 2) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Marks Table -->
                <div class="p-8">
                    <div class="overflow-hidden border border-gray-200 dark:border-gray-700 rounded-xl">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-indigo-50 dark:bg-indigo-900/50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-black text-indigo-700 dark:text-indigo-300 uppercase tracking-widest">Subject Code & Name</th>
                                    <th class="px-6 py-4 text-center text-xs font-black text-indigo-700 dark:text-indigo-300 uppercase tracking-widest">Max Marks</th>
                                    <th class="px-6 py-4 text-center text-xs font-black text-indigo-700 dark:text-indigo-300 uppercase tracking-widest">Pass Marks</th>
                                    <th class="px-6 py-4 text-center text-xs font-black text-indigo-700 dark:text-indigo-300 uppercase tracking-widest">Marks Obtained</th>
                                    <th class="px-6 py-4 text-center text-xs font-black text-indigo-700 dark:text-indigo-300 uppercase tracking-widest">Grade</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @php 
                                    $totalObtained = 0;
                                    $totalMax = 0;
                                @endphp
                                @foreach($results as $result)
                                    @php
                                        $percentage = ($result->marks_obtained / $result->schedule->max_marks) * 100;
                                        $grade = app(\App\Services\ExamService::class)->getGrade($percentage);
                                        $totalObtained += $result->marks_obtained;
                                        $totalMax += $result->schedule->max_marks;
                                    @endphp
                                    <tr class="{{ $result->marks_obtained < $result->schedule->passing_marks ? 'bg-rose-50 dark:bg-rose-900/10' : '' }}">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $result->schedule->subject->name }}</div>
                                            <div class="text-[10px] text-gray-500 dark:text-gray-400 font-mono tracking-tighter uppercase">{{ $result->schedule->subject->code }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium text-gray-900 dark:text-gray-100 italic">{{ number_format($result->schedule->max_marks, 0) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium text-gray-900 dark:text-gray-100 italic">{{ number_format($result->schedule->passing_marks, 0) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-black text-gray-900 dark:text-gray-100">
                                            @if($result->is_absent)
                                                <span class="text-rose-600 font-bold uppercase tracking-widest">Absent</span>
                                            @else
                                                {{ number_format($result->marks_obtained, 1) }}
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <span class="px-3 py-1 text-sm font-black uppercase rounded-lg {{ $percentage >= 80 ? 'bg-emerald-100 text-emerald-800' : ($percentage >= 40 ? 'bg-indigo-100 text-indigo-800' : 'bg-rose-100 text-rose-800') }}">
                                                {{ $grade ? $grade->name : 'N/A' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-gray-100 dark:bg-gray-700/50">
                                <tr class="font-black text-gray-900 dark:text-gray-100 uppercase tracking-widest text-sm">
                                    <td class="px-6 py-6 border-t-2 border-indigo-200">Total Calculation</td>
                                    <td class="px-6 py-6 text-center border-t-2 border-indigo-200">{{ number_format($totalMax, 0) }}</td>
                                    <td class="px-6 py-6 border-t-2 border-indigo-200"></td>
                                    <td class="px-6 py-6 text-center border-t-2 border-indigo-200 text-xl font-extrabold text-indigo-600 dark:text-indigo-400 underline decoration-amber-400 underline-offset-8 decoration-4">{{ number_format($totalObtained, 1) }}</td>
                                    <td class="px-6 py-6 text-center border-t-2 border-indigo-200 italic font-mono">
                                        {{ number_format(($totalObtained / max(1, $totalMax)) * 100, 1) }}%
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Footer Signatures -->
                <div class="p-8 mt-12 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 text-center text-sm font-bold uppercase text-gray-400">
                        <div>
                            <div class="h-px bg-gray-300 dark:bg-gray-700 mb-4 scale-75"></div>
                            <p>Class Teacher Sign.</p>
                        </div>
                        <div>
                            <div class="h-px bg-gray-300 dark:bg-gray-700 mb-4 scale-75"></div>
                            <p>Principal Signature</p>
                        </div>
                    </div>
                    <div class="mt-8 text-center text-[10px] text-gray-400 dark:text-gray-500 font-mono italic">
                        This is a computer-generated report and does not require a physical signature for digital validation.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            body * { visibility: hidden; background-color: white !important; color: black !important; }
            #report-card, #report-card * { visibility: visible; }
            #report-card { position: absolute; left: 0; top: 0; width: 100%; border: none !important; box-shadow: none !important; }
            .bg-indigo-600 { background-color: #4f46e5 !important; color: white !important; -webkit-print-color-adjust: exact; }
            .bg-indigo-50 { background-color: #f5f3ff !important; -webkit-print-color-adjust: exact; }
            .text-indigo-600 { color: #4f46e5 !important; }
            .text-rose-600 { color: #e11d48 !important; }
            .bg-emerald-100 { background-color: #d1fae5 !important; -webkit-print-color-adjust: exact; }
            .rounded-full, .rounded-xl, .rounded-lg, .rounded { border-radius: 0.5rem !important; }
        }
    </style>
</x-app-layout>
