<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Staff Payslip') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Header -->
                    <div class="flex justify-between border-b pb-6 mb-6 px-4">
                        <div class="space-y-4">
                            <h3 class="text-3xl font-extrabold uppercase text-gray-900 dark:text-gray-100">School Admin</h3>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Monthly Payslip for {{ date('F Y', mktime(0,0,0,$payroll->month,1,$payroll->year)) }}</p>
                        </div>
                        <div class="text-right">
                             <p class="text-sm font-bold text-gray-900 dark:text-gray-100">Date Generated: {{ $payroll->created_at->format('d M Y') }}</p>
                             <p class="text-sm font-bold {{ $payroll->status == 'Paid' ? 'text-green-600' : 'text-yellow-600' }}">Status: {{ $payroll->status }}</p>
                        </div>
                    </div>

                    <!-- Staff Details -->
                    <div class="grid grid-cols-2 gap-8 mb-8 px-4">
                        <div class="space-y-2">
                             <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Employee ID: <span class="font-bold text-gray-900 dark:text-gray-100">{{ $payroll->staff->employee_id }}</span></p>
                             <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Name: <span class="font-bold text-gray-900 dark:text-gray-100">{{ $payroll->staff->user->name }}</span></p>
                        </div>
                        <div class="space-y-2 text-right">
                             <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Designation: <span class="font-bold text-gray-900 dark:text-gray-100">{{ $payroll->staff->designation }}</span></p>
                        </div>
                    </div>

                    <!-- Calculations Table -->
                    <div class="border-t border-b py-6 mb-6 px-4">
                        <div class="flex justify-between font-bold text-lg mb-4">
                            <span>Description</span>
                            <span>Amount</span>
                        </div>
                        <div class="flex justify-between py-2 border-b">
                            <span>Basic Salary</span>
                            <span>{{ number_format($payroll->basic_salary, 2) }}</span>
                        </div>
                        
                        @foreach($payroll->items as $item)
                        <div class="flex justify-between py-2 {{ $item->type == 'Deduction' ? 'text-red-500' : 'text-green-500' }}">
                            <span>{{ $item->name }} ({{ $item->type }})</span>
                            <span>{{ $item->type == 'Deduction' ? '-' : '+' }} {{ number_format($item->amount, 2) }}</span>
                        </div>
                        @endforeach
                    </div>

                    <!-- Summary -->
                    <div class="flex justify-end pr-4">
                        <div class="w-1/3 space-y-2">
                            <div class="flex justify-between">
                                <span class="text-sm font-bold">Gross Pay</span>
                                <span class="text-sm">{{ number_format($payroll->basic_salary + $payroll->total_allowance, 2) }}</span>
                            </div>
                            <div class="flex justify-between border-b pb-2">
                                <span class="text-sm font-bold">Total Deductions</span>
                                <span class="text-sm">{{ number_format($payroll->total_deduction, 2) }}</span>
                            </div>
                            <div class="flex justify-between py-2 bg-gray-100 dark:bg-gray-700 px-2 rounded">
                                <span class="text-lg font-extrabold uppercase">Net Pay</span>
                                <span class="text-lg font-extrabold">{{ number_format($payroll->net_salary, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
