<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800">
                Product Management
            </h2>

            <x-button href="{{ route('products.create') }}">
                + Add Product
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
                        placeholder="Search by Product Name or SKU..."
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
                        <th class="px-6 py-4 text-left">SKU</th>
                        <th class="px-6 py-4 text-left">Price</th>
                        <th class="px-6 py-4 text-left">Stock</th>
                        <th class="px-6 py-4 text-left">Status</th>
                        <th class="px-6 py-4 text-center">Actions</th>

                    </tr>

                    </thead>

                    <tbody>

                    @forelse($products as $product)

                        <tr class="border-t">

                            <td class="px-6 py-4 font-medium">
                                {{ $product->name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $product->sku }}
                            </td>

                            <td class="px-6 py-4">
                                ${{ number_format($product->price,2) }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $product->stock_quantity }}
                            </td>

                            <td class="px-6 py-4">

                                @if($product->stock_quantity==0)

                                    <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm">
                                        Out of Stock
                                    </span>

                                @elseif($product->stock_quantity<10)

                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-sm">
                                        Low Stock
                                    </span>

                                @else

                                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm">
                                        In Stock
                                    </span>

                                @endif

                            </td>

                            <td class="px-6 py-4">

                                <div class="flex justify-center gap-2">

                                    <a
                                        href="{{ route('products.show',$product) }}"
                                        class="px-3 py-2 rounded bg-blue-500 text-white hover:bg-blue-600"
                                    >
                                        View
                                    </a>

                                    <a
                                        href="{{ route('products.edit',$product) }}"
                                        class="px-3 py-2 rounded bg-yellow-500 text-white hover:bg-yellow-600"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('products.destroy',$product) }}"
                                        method="POST"
                                        onsubmit="return confirm('Delete this product?')"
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

                                No products found.

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-6">

                {{ $products->links() }}

            </div>

        </div>

    </div>

</x-app-layout>