<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Staff Payroll Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Generate Payroll Form -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-medium mb-4">Generate Monthly Payroll</h3>
                    <form action="{{ route('payroll.generate') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="font-medium text-sm">Month</label>
                                <select name="month" class="w-full rounded-md dark:bg-gray-700">
                                    @for($i=1; $i<=12; $i++)
                                        <option value="{{ $i }}" {{ date('n') == $i ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$i,1)) }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div>
                                <label class="font-medium text-sm">Year</label>
                                <input type="number" name="year" value="{{ date('Y') }}" class="w-full rounded-md dark:bg-gray-700">
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Generate Payroll for All Staff
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- List of Payrolls -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium mb-4">Payroll Records</h3>
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left">Staff Name</th>
                                <th class="px-6 py-3 text-left">Period</th>
                                <th class="px-6 py-3 text-left">Basic Salary</th>
                                <th class="px-6 py-3 text-left">Net Salary</th>
                                <th class="px-6 py-3 text-left">Status</th>
                                <th class="px-6 py-3 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($payrolls as $payroll)
                            <tr>
                                <td class="px-6 py-4">{{ $payroll->staff->user->name }}</td>
                                <td class="px-6 py-4">{{ date('F', mktime(0,0,0,$payroll->month,1)) }} {{ $payroll->year }}</td>
                                <td class="px-6 py-4">{{ number_format($payroll->basic_salary, 2) }}</td>
                                <td class="px-6 py-4 font-bold">{{ number_format($payroll->net_salary, 2) }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 inline-flex text-xs font-semibold rounded-full 
                                        {{ $payroll->status == 'Paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $payroll->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 space-x-2">
                                    <a href="{{ route('payroll.show', $payroll->id) }}" class="text-blue-500 hover:text-blue-700">Detail</a>
                                    @if($payroll->status != 'Paid')
                                    <form action="{{ route('payroll.pay', $payroll->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="payment_method" value="Cash">
                                        <button type="submit" class="text-green-500 hover:text-green-700">Pay Now</button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $payrolls->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
