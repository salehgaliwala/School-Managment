<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('School Expenses') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Add Expense Form -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-medium mb-4">Record New Expense</h3>
                    <form action="{{ route('expenses.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="font-medium text-sm">Category</label>
                                <select name="expense_category_id" class="w-full rounded-md dark:bg-gray-700">
                                    @php $categories = \App\Models\ExpenseCategory::all(); @endphp
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="font-medium text-sm">Amount</label>
                                <input type="number" step="0.01" name="amount" class="w-full rounded-md dark:bg-gray-700">
                            </div>
                            <div>
                                <label class="font-medium text-sm">Date</label>
                                <input type="date" name="date" class="w-full rounded-md dark:bg-gray-700">
                            </div>
                            <div>
                                <label class="font-medium text-sm">Reference No (Internal)</label>
                                <input type="text" name="reference_no" class="w-full rounded-md dark:bg-gray-700">
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="font-medium text-sm block">Description</label>
                            <textarea name="description" class="w-full rounded-md dark:bg-gray-700 h-24"></textarea>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Record Expense
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- List of Expenses -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium mb-4">Expense Records</h3>
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left">Category</th>
                                <th class="px-6 py-3 text-left">Amount</th>
                                <th class="px-6 py-3 text-left">Date</th>
                                <th class="px-6 py-3 text-left">Ref No</th>
                                <th class="px-6 py-3 text-left">Description</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($expenses as $expense)
                            <tr>
                                <td class="px-6 py-4">{{ $expense->category->name }}</td>
                                <td class="px-6 py-4">{{ number_format($expense->amount, 2) }}</td>
                                <td class="px-6 py-4">{{ $expense->date }}</td>
                                <td class="px-6 py-4">{{ $expense->reference_no }}</td>
                                <td class="px-6 py-4 max-w-sm overflow-hidden text-ellipsis">{{ $expense->description }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $expenses->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
