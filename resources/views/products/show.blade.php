<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Product Details
        </h2>
    </x-slot>

    <div class="py-8">

        <div class="max-w-3xl mx-auto bg-white shadow rounded-xl p-8">

            <div class="space-y-4">

                <p><strong>Name:</strong> {{ $product->name }}</p>

                <p><strong>SKU:</strong> {{ $product->sku }}</p>

                <p><strong>Price:</strong> ${{ number_format($product->price,2) }}</p>

                <p><strong>Stock:</strong> {{ $product->stock_quantity }}</p>

            </div>

            <div class="mt-8">

                <a
                    href="{{ route('products.index') }}"
                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg"
                >
                    Back
                </a>

            </div>

        </div>

    </div>

</x-app-layout>