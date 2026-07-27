<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Customer Details
        </h2>
    </x-slot>

    <div class="py-8">

        <div class="max-w-3xl mx-auto bg-white shadow rounded-xl p-8">

            <div class="space-y-4">

                <p><strong>Name:</strong> {{ $customer->name }}</p>

                <p><strong>Email:</strong> {{ $customer->email }}</p>

                <p><strong>Phone:</strong> {{ $customer->phone }}</p>

                <p><strong>Last Purchase:</strong> {{ $customer->last_purchase }}</p>

            </div>

            <div class="mt-8">

                <a
                    href="{{ route('Customers.index') }}"
                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg"
                >
                    Back
                </a>

            </div>

        </div>

    </div>

</x-app-layout>