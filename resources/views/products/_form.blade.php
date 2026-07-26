@csrf

<div class="space-y-6">

    <div>
        <label class="block font-medium mb-2">
            Product Name
        </label>

        <input
            type="text"
            name="name"
            value="{{ old('name', $product->name ?? '') }}"
            class="w-full rounded-lg border-gray-300 shadow-sm"
        >

        @error('name')
            <p class="text-red-500 text-sm mt-1">
                {{ $message }}
            </p>
        @enderror
    </div>

    <div>
        <label class="block font-medium mb-2">
            SKU
        </label>

        <input
            type="text"
            name="sku"
            value="{{ old('sku', $product->sku ?? '') }}"
            class="w-full rounded-lg border-gray-300 shadow-sm"
        >

        @error('sku')
            <p class="text-red-500 text-sm mt-1">
                {{ $message }}
            </p>
        @enderror
    </div>

    <div>
        <label class="block font-medium mb-2">
            Price
        </label>

        <input
            type="number"
            step="0.01"
            name="price"
            value="{{ old('price', $product->price ?? '') }}"
            class="w-full rounded-lg border-gray-300 shadow-sm"
        >

        @error('price')
            <p class="text-red-500 text-sm mt-1">
                {{ $message }}
            </p>
        @enderror
    </div>

    <div>
        <label class="block font-medium mb-2">
            Stock Quantity
        </label>

        <input
            type="number"
            name="stock_quantity"
            value="{{ old('stock_quantity', $product->stock_quantity ?? '') }}"
            class="w-full rounded-lg border-gray-300 shadow-sm"
        >

        @error('stock_quantity')
            <p class="text-red-500 text-sm mt-1">
                {{ $message }}
            </p>
        @enderror
    </div>

</div>