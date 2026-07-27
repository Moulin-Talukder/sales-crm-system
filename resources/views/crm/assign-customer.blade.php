<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Assign Lost Customer
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                <h3 class="text-lg font-bold mb-2">
                    {{ $customer->name }}
                </h3>

                <p class="text-gray-600 mb-6">
                    {{ $customer->email }}
                </p>

                <form method="POST" action="{{ route('crm.assign.store', $customer) }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">
                            Select Employee
                        </label>

                        <select name="employee_id" class="w-full border rounded px-3 py-2" required>
                            <option value="">Choose an employee</option>

                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}">
                                    {{ $employee->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('employee_id')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3">
                        <button
                            type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            Assign Customer
                        </button>

                        <a href="{{ route('crm.lost-customers') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>