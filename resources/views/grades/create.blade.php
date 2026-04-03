<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Add New Grade') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('grades.store') }}">
                        @csrf
                        <div class="space-y-6">
                            <div>
                                <x-input-label for="name" :value="__('Grade Name')" />
                                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" placeholder="e.g. A+" required />
                                <x-input-error class="mt-2" :messages="$errors->get('name')" />
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="min_percentage" :value="__('Min Percentage (%)')" />
                                    <x-text-input id="min_percentage" name="min_percentage" type="number" step="0.01" class="mt-1 block w-full" :value="old('min_percentage')" placeholder="90.00" required />
                                    <x-input-error class="mt-2" :messages="$errors->get('min_percentage')" />
                                </div>
                                <div>
                                    <x-input-label for="max_percentage" :value="__('Max Percentage (%)')" />
                                    <x-text-input id="max_percentage" name="max_percentage" type="number" step="0.01" class="mt-1 block w-full" :value="old('max_percentage')" placeholder="100.00" required />
                                    <x-input-error class="mt-2" :messages="$errors->get('max_percentage')" />
                                </div>
                            </div>

                            <div>
                                <x-input-label for="grade_point" :value="__('Grade Point (GPA)')" />
                                <x-text-input id="grade_point" name="grade_point" type="number" step="0.01" class="mt-1 block w-full" :value="old('grade_point')" placeholder="4.00" required />
                                <x-input-error class="mt-2" :messages="$errors->get('grade_point')" />
                            </div>

                            <div>
                                <x-input-label for="remarks" :value="__('Remarks')" />
                                <x-text-input id="remarks" name="remarks" type="text" class="mt-1 block w-full" :value="old('remarks')" placeholder="Optional" />
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <a href="{{ route('grades.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150 mr-3">
                                {{ __('Cancel') }}
                            </a>
                            <x-primary-button>
                                {{ __('Save Grade') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
