<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Lost Customers
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 rounded bg-green-100 border border-green-400 text-green-700 px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow rounded-lg overflow-hidden">

                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">
                                Name
                            </th>

                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">
                                Email
                            </th>

                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">
                                Phone
                            </th>

                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">
                                Last Purchase
                            </th>

                            <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">
                                Status
                            </th>
                            <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">

                        @forelse($customers as $customer)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4">
                                    {{ $customer->name }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $customer->email }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $customer->phone ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    @if($customer->last_purchase_at)
                                        {{ \Carbon\Carbon::parse($customer->last_purchase_at)->format('d M Y') }}
                                    @else
                                        Never Purchased
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-sm font-medium text-red-700">
                                        Lost
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    @if(!$customer->assignments()->where('status','assigned')->exists())

                                        <a href="{{ route('crm.assign', $customer) }}"
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">
                                            Assign
                                        </a>

                                    @else

                                        <span class="text-green-600 font-semibold">
                                            Assigned
                                        </span>

                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    🎉 No lost customers found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

    <div class="mt-6">
        {{ $customers->links() }}
    </div>

</x-app-layout>