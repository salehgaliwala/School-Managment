<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Staff Attendance') }} - {{ \Carbon\Carbon::parse($date)->format('M d, Y') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="GET" action="{{ route('attendance.staff') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end">
                        <div>
                            <x-input-label for="date" :value="__('Select Date')" />
                            <x-text-input id="date" name="date" type="date" class="mt-1 block w-full" :value="$date" required />
                        </div>
                        <div>
                            <x-primary-button class="w-full justify-center py-2.5">
                                {{ __('Filter') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if($staff->isNotEmpty())
                        <form method="POST" action="{{ route('attendance.store') }}">
                            @csrf
                            <input type="hidden" name="date" value="{{ $date }}">
                            <input type="hidden" name="type" value="staff">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead class="bg-gray-50 dark:bg-gray-700">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Employee ID</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Staff Name</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                        @foreach($staff as $member)
                                            @php
                                                $status = $attendances->get($member->id)->status ?? 'Present';
                                                $remarks = $attendances->get($member->id)->remarks ?? '';
                                            @endphp
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">{{ $member->employee_id }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $member->first_name }} {{ $member->last_name }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex space-x-4">
                                                        @foreach(['Present', 'Absent', 'Late', 'Half Day'] as $s)
                                                            <label class="inline-flex items-center">
                                                                <input type="radio" name="attendance[{{ $member->id }}][status]" value="{{ $s }}" {{ $status == $s ? 'checked' : '' }} class="form-radio text-emerald-600 focus:ring-emerald-500 dark:focus:ring-emerald-600 bg-gray-100 dark:bg-gray-900 border-gray-300 dark:border-gray-700">
                                                                <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">{{ $s }}</span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <input type="text" name="attendance[{{ $member->id }}][remarks]" value="{{ $remarks }}" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm h-8 text-sm" placeholder="Optional remarks">
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-6 flex justify-end">
                                <x-primary-button class="bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800">
                                    {{ __('Save Attendance') }}
                                </x-primary-button>
                            </div>
                        </form>
                    @else
                        <div class="text-center py-12 text-gray-500 dark:text-gray-400">
                            <h3 class="mt-2 text-sm font-medium">No staff members found</h3>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
