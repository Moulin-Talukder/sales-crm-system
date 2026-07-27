@csrf

<div class="space-y-6">

    <div>
        <label class="block font-medium mb-2">
            Employee Name
        </label>

        <input
            type="text"
            name="name"
            value="{{ old('name', $employee->name ?? '') }}"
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
            value="{{ old('email', $employee->email ?? '') }}"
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
            KPI_score
        </label>

        <input
            type="number"
            step="0.01"
            name="kpi_score"
            value="{{ old('kpi_score', $employee->kpi_score ?? '') }}"
            class="w-full rounded-lg border-gray-300 shadow-sm"
        >

        @error('kpi_score')
            <p class="text-red-500 text-sm mt-1">
                {{ $message }}
            </p>
        @enderror
    </div>

</div>