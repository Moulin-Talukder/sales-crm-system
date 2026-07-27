@props([
    'title',
    'value',
    'color' => 'blue',
    'icon' => '📊',
])

@php
    $colors = [
        'blue' => 'border-blue-500',
        'green' => 'border-green-500',
        'purple' => 'border-purple-500',
        'red' => 'border-red-500',
        'yellow' => 'border-yellow-500',
    ];

    $border = $colors[$color] ?? 'border-blue-500';
@endphp

<div class="bg-white rounded-xl shadow hover:shadow-lg transition duration-300 border-l-4 {{ $border }} p-6">

    <div class="flex items-center justify-between">

        <div>

            <p class="text-gray-500 text-sm uppercase tracking-wide">
                {{ $title }}
            </p>

            <h2 class="text-4xl font-bold text-gray-800 mt-2">
                {{ $value }}
            </h2>

        </div>

        <div class="text-5xl">
            {{ $icon }}
        </div>

    </div>

</div>