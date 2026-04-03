<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Student Fee Invoices') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Form to Generate Invoices -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-medium mb-4">Batch Generate Invoices</h3>
                    <form action="{{ route('financial.fees.generate-invoices') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="font-medium">Class</label>
                                <select name="school_class_id" class="w-full rounded-md dark:bg-gray-700">
                                    @php $classes = \App\Models\SchoolClass::all(); @endphp
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="font-medium">Academic Year</label>
                                <select name="academic_year_id" class="w-full rounded-md dark:bg-gray-700">
                                    @php $years = \App\Models\AcademicYear::all(); @endphp
                                    @foreach($years as $year)
                                        <option value="{{ $year->id }}">{{ $year->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="font-medium">Due Date</label>
                                <input type="date" name="due_date" class="w-full rounded-md dark:bg-gray-700">
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">
                                Generate Invoices for Class
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- List of Invoices -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium mb-4">Invoices</h3>
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left">Invoice #</th>
                                <th class="px-6 py-3 text-left">Student</th>
                                <th class="px-6 py-3 text-left">Total</th>
                                <th class="px-6 py-3 text-left">Paid</th>
                                <th class="px-6 py-3 text-left">Status</th>
                                <th class="px-6 py-3 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($invoices as $invoice)
                            <tr>
                                <td class="px-6 py-4">{{ $invoice->invoice_number }}</td>
                                <td class="px-6 py-4">{{ $invoice->student->user->name }}</td>
                                <td class="px-6 py-4">{{ number_format($invoice->total_amount, 2) }}</td>
                                <td class="px-6 py-4">{{ number_format($invoice->paid_amount, 2) }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 inline-flex text-xs font-semibold rounded-full 
                                        {{ $invoice->status == 'Paid' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $invoice->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($invoice->status != 'Paid')
                                    <button onclick="openPaymentModal('{{ $invoice->id }}')" class="text-blue-500 hover:text-blue-700 group relative">
                                        Pay
                                    </button>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $invoices->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Simple Payment Modal (Implementation needed or handled via redirect/separate view) -->
</x-app-layout>
