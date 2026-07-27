<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Sale
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow rounded-lg p-6">

                <form action="{{ route('sales.store') }}" method="POST">

                    @csrf

                    <div class="mb-6">

                        <label class="block font-medium mb-2">
                            Customer
                        </label>

                        <select
                            name="customer_id"
                            class="w-full border rounded px-3 py-2"
                            required>

                            <option value="">Select Customer</option>

                            @foreach($customers as $customer)

                                <option value="{{ $customer->id }}">
                                    {{ $customer->name }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <h3 class="text-lg font-semibold mb-3">
                        Products
                    </h3>

                    <table class="w-full border">

                        <thead class="bg-gray-100">

                        <tr>

                            <th class="border p-2">
                                Product
                            </th>

                            <th class="border p-2">
                                Quantity
                            </th>

                        </tr>

                        </thead>

                        <tbody>

                        @for($i=0;$i<3;$i++)

                            <tr>

                                <td class="border p-2">

                                    <select
                                        name="products[{{ $i }}][product_id]"
                                        class="w-full border rounded px-2 py-1">

                                        <option value="">
                                            Select Product
                                        </option>

                                        @foreach($products as $product)

                                            <option value="{{ $product->id }}">

                                                {{ $product->name }}

                                                (Stock:
                                                {{ $product->stock_quantity }})

                                            </option>

                                        @endforeach

                                    </select>

                                </td>

                                <td class="border p-2">

                                    <input
                                        type="number"
                                        name="products[{{ $i }}][quantity]"
                                        value="1"
                                        min="1"
                                        class="w-full border rounded px-2 py-1">

                                </td>

                            </tr>

                        @endfor

                        </tbody>

                    </table>

                    <div class="mt-6">

                        <button
                            type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded">

                            Complete Sale

                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>