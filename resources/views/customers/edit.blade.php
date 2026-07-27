<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Edit Customer
        </h2>
    </x-slot>

    <div class="py-8">

        <div class="max-w-3xl mx-auto bg-white shadow rounded-xl p-8">

            <form
                action="{{ route('customers.update',$customer) }}"
                method="POST"
            >

                @method('PUT')

                @include('customers._form')

                <div class="mt-8 flex gap-3">

                    <button
                        class="px-6 py-2 bg-green-600 text-white rounded-lg"
                    >
                        Update Customer
                    </button>

                    <a
                        href="{{ route('customers.index') }}"
                        class="px-6 py-2 bg-gray-200 rounded-lg"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>