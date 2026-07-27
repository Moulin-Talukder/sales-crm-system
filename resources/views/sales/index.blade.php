<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">

            <h2 class="font-semibold text-xl">
                Sales
            </h2>

            <a
                href="{{ route('sales.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded">

                + New Sale

            </a>

        </div>
    </x-slot>

    <div class="py-8">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))

                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">

                    {{ session('success') }}

                </div>

            @endif

            <div class="bg-white shadow rounded-lg">

                <table class="min-w-full">

                    <thead class="bg-gray-100">

                    <tr>

                        <th class="p-3 text-left">
                            Invoice
                        </th>

                        <th class="p-3 text-left">
                            Customer
                        </th>

                        <th class="p-3 text-left">
                            Total
                        </th>

                        <th class="p-3 text-left">
                            Date
                        </th>

                        <th class="p-3 text-left">
                            Action
                        </th>

                    </tr>

                    </thead>

                    <tbody>

                    @forelse($sales as $sale)

                        <tr class="border-t">

                            <td class="p-3">

                                {{ $sale->invoice_no }}

                            </td>

                            <td class="p-3">

                                {{ $sale->customer->name }}

                            </td>

                            <td class="p-3">

                                ${{ number_format($sale->total_amount,2) }}

                            </td>

                            <td class="p-3">

                                {{ $sale->created_at->format('d M Y') }}

                            </td>

                            <td class="p-3">

                                <a
                                    href="{{ route('sales.show',$sale) }}"
                                    class="text-blue-600">

                                    View

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="p-4 text-center">

                                No sales found.

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-4">

                {{ $sales->links() }}

            </div>

        </div>

    </div>

</x-app-layout>