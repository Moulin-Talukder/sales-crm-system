<x-app-layout>

    <x-slot name="header">

        <h2 class="font-semibold text-xl">

            Sale Details

        </h2>

    </x-slot>

    <div class="py-8">

        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                <div class="grid grid-cols-2 gap-4 mb-6">

                    <div>

                        <strong>Invoice:</strong>

                        {{ $sale->invoice_no }}

                    </div>

                    <div>

                        <strong>Customer:</strong>

                        {{ $sale->customer->name }}

                    </div>

                    <div>

                        <strong>Date:</strong>

                        {{ $sale->created_at->format('d M Y H:i') }}

                    </div>

                    <div>

                        <strong>Total:</strong>

                        ${{ number_format($sale->total_amount,2) }}

                    </div>

                </div>

                <table class="min-w-full border">

                    <thead class="bg-gray-100">

                    <tr>

                        <th class="border p-2">

                            Product

                        </th>

                        <th class="border p-2">

                            Qty

                        </th>

                        <th class="border p-2">

                            Price

                        </th>

                        <th class="border p-2">

                            Subtotal

                        </th>

                    </tr>

                    </thead>

                    <tbody>

                    @foreach($sale->saleItems as $item)

                        <tr>

                            <td class="border p-2">

                                {{ $item->product->name }}

                            </td>

                            <td class="border p-2">

                                {{ $item->quantity }}

                            </td>

                            <td class="border p-2">

                                ${{ number_format($item->price,2) }}

                            </td>

                            <td class="border p-2">

                                ${{ number_format($item->subtotal,2) }}

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>