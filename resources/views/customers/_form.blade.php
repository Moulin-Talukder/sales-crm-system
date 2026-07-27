@csrf

<div class="space-y-6">

    <div>
        <label class="block font-medium mb-2">
            Customer Name
        </label>

        <input
            type="text"
            name="name"
            value="{{ old('name', $customer->name ?? '') }}"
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
            Email
        </label>

        <input
            type="email"
            name="email"
            value="{{ old('email', $customer->email ?? '') }}"
            class="w-full rounded-lg border-gray-300 shadow-sm"
        >

        @error('email')
            <p class="text-red-500 text-sm mt-1">
                {{ $message }}
            </p>
        @enderror
    </div>

    <div>
        <label class="block font-medium mb-2">
            Phone
        </label>

        <input
            type="number"
            step="0.01"
            name="phone"
            value="{{ old('phone', $customer->phone ?? '') }}"
            class="w-full rounded-lg border-gray-300 shadow-sm"
        >

        @error('phone')
            <p class="text-red-500 text-sm mt-1">
                {{ $message }}
            </p>
        @enderror
    </div>

</div>