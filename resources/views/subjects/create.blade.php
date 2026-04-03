<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Add New Subject') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 uppercase tracking-widest">
                    <form method="POST" action="{{ route('subjects.store') }}">
                        @csrf

                        <div class="mb-4">
                            <x-input-label for="name" :value="__('Subject Name (e.g. Mathematics)')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="code" :value="__('Subject Code (e.g. MATH101)')" />
                            <x-text-input id="code" class="block mt-1 w-full" type="text" name="code" :value="old('code')" required />
                            <x-input-error :messages="$errors->get('code')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="type" :value="__('Type')" />
                            <select id="type" name="type" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
                                <option value="Theory" {{ old('type') == 'Theory' ? 'selected' : '' }}>Theory</option>
                                <option value="Practical" {{ old('type') == 'Practical' ? 'selected' : '' }}>Practical</option>
                                <option value="Elective" {{ old('type') == 'Elective' ? 'selected' : '' }}>Elective</option>
                            </select>
                            <x-input-error :messages="$errors->get('type')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="class_ids" :value="__('Assign to Classes')" />
                            <div class="mt-2 grid grid-cols-2 md:grid-cols-4 gap-4">
                                @foreach($classes as $class)
                                    <div class="flex items-center">
                                        <input type="checkbox" id="class_{{ $class->id }}" name="class_ids[]" value="{{ $class->id }}" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600">
                                        <label for="class_{{ $class->id }}" class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ $class->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                            <x-input-error :messages="$errors->get('class_ids')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ml-4">
                                {{ __('Save') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
