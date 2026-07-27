<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800">
                Customer Management
            </h2>

            <x-button href="{{ route('customers.create') }}">
                + Add customer
            </x-button>
        </div>
    </x-slot>

    <div class="py-8">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <x-alert />

            <!-- Search -->
            <form method="GET" class="mb-6">
                <div class="flex gap-2">

                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search by customer Name or SKU..."
                        class="w-full rounded-lg border-gray-300 shadow-sm"
                    >

                    <button
                        class="px-5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700"
                    >
                        Search
                    </button>

                </div>
            </form>

            <div class="bg-white rounded-xl shadow overflow-hidden">

                <table class="min-w-full">

                    <thead class="bg-gray-100">

                    <tr>

                        <th class="px-6 py-4 text-left">Name</th>
                        <th class="px-6 py-4 text-left">Email</th>
                        <th class="px-6 py-4 text-left">Phone</th>
                        <th class="px-6 py-4 text-left">Last Purchase</th>
                        <th class="px-6 py-4 text-center">Actions</th>

                    </tr>

                    </thead>

                    <tbody>

                    @forelse($customers as $customer)

                        <tr class="border-t">

                            <td class="px-6 py-4 font-medium">
                                {{ $customer->name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $customer->email }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $customer->phone }}
                            </td>

                            <td class="px-6 py-4">
                                {{ optional($customer->last_purchase_at)->format('d M Y') ?? 'Never' }}
                            </td>


                            <td class="px-6 py-4">

                                <div class="flex justify-center gap-2">

                                    <a
                                        href="{{ route('customers.show',$customer) }}"
                                        class="px-3 py-2 rounded bg-blue-500 text-white hover:bg-blue-600"
                                    >
                                        View
                                    </a>

                                    <a
                                        href="{{ route('customers.edit',$customer) }}"
                                        class="px-3 py-2 rounded bg-yellow-500 text-white hover:bg-yellow-600"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('customers.destroy',$customer) }}"
                                        method="POST"
                                        onsubmit="return confirm('Delete this customer?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="px-3 py-2 rounded bg-red-500 text-white hover:bg-red-600"
                                        >
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="text-center py-8">

                                No customers found.

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-6">

                {{ $customers->links() }}

            </div>

        </div>

    </div>

</x-app-layout>