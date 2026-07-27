<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Add Employee
        </h2>
    </x-slot>

    <div class="py-8">

        <div class="max-w-3xl mx-auto bg-white shadow rounded-xl p-8">

            <form
                action="{{ route('employees.store') }}"
                method="POST"
            >

                @include('employees._form')

                <div class="mt-8 flex gap-3">

                    <button
                        class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700"
                    >
                        Save Employee
                    </button>

                    <a
                        href="{{ route('employees.index') }}"
                        class="px-6 py-2 bg-gray-200 rounded-lg"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>