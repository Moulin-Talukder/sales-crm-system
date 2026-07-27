<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">
                    📊 Sales CRM Dashboard
                </h2>

                <p class="text-gray-500 mt-1">
                    Welcome back! Manage your sales, customers and employees from one place.
                </p>
            </div>

            <div class="mt-4 md:mt-0 text-gray-600">
                {{ now()->format('l, d F Y') }}
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Statistics -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">

                <x-stat-card
                    title="Products"
                    :value="$totalProducts"
                    color="blue"
                    icon="📦" />

                <x-stat-card
                    title="Customers"
                    :value="$totalCustomers"
                    color="green"
                    icon="👥" />

                <x-stat-card
                    title="Employees"
                    :value="$totalEmployees"
                    color="purple"
                    icon="👨‍💼" />

                <x-stat-card
                    title="Lost Customers"
                    :value="$lostCustomers"
                    color="red"
                    icon="⚠️" />

            </div>

            <!-- Revenue -->
            <div class="mt-8 bg-blue-600 rounded-xl shadow-lg p-8 text-white">

                <p class="uppercase tracking-wider">
                    Total Sales
                </p>

                <h1 class="text-5xl font-bold mt-2">
                    ${{ number_format($totalSales,2) }}
                </h1>

                <p class="mt-2 opacity-90">
                    Overall Revenue
                </p>

            </div>

            <!-- Recent Sales + Low Stock -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">

                <!-- Recent Sales -->
                <div class="bg-white shadow rounded-xl">

                    <div class="p-5 border-b">
                        <h3 class="text-xl font-bold">
                            🧾 Recent Sales
                        </h3>
                    </div>

                    <div class="overflow-x-auto">

                        <table class="min-w-full">

                            <thead class="bg-gray-100">

                                <tr>

                                    <th class="px-4 py-3 text-left">
                                        Invoice
                                    </th>

                                    <th class="px-4 py-3 text-left">
                                        Customer
                                    </th>

                                    <th class="px-4 py-3 text-right">
                                        Amount
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($recentSales as $sale)

                                    <tr class="border-b">

                                        <td class="px-4 py-3">
                                            {{ $sale->invoice_no }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $sale->customer->name }}
                                        </td>

                                        <td class="px-4 py-3 text-right font-semibold">
                                            ${{ number_format($sale->total_amount,2) }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="3" class="text-center py-6 text-gray-500">

                                            No sales found.

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

                <!-- Low Stock -->
                <div class="bg-white shadow rounded-xl">

                    <div class="p-5 border-b">

                        <h3 class="text-xl font-bold">

                            📉 Low Stock Products

                        </h3>

                    </div>

                    <div class="overflow-x-auto">

                        <table class="min-w-full">

                            <thead class="bg-gray-100">

                                <tr>

                                    <th class="px-4 py-3 text-left">

                                        Product

                                    </th>

                                    <th class="px-4 py-3 text-center">

                                        Stock

                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($lowStockProducts as $product)

                                    <tr class="border-b">

                                        <td class="px-4 py-3">

                                            {{ $product->name }}

                                        </td>

                                        <td class="px-4 py-3 text-center">

                                            @if($product->stock_quantity<=5)

                                                <span class="bg-red-500 text-white px-3 py-1 rounded-full">

                                                    {{ $product->stock_quantity }}

                                                </span>

                                            @else

                                                <span class="bg-yellow-400 text-white px-3 py-1 rounded-full">

                                                    {{ $product->stock_quantity }}

                                                </span>

                                            @endif

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="2" class="text-center py-6 text-gray-500">

                                            No low stock products.

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            <!-- Top Employees -->
            <div class="mt-8 bg-white shadow rounded-xl">

                <div class="p-5 border-b">

                    <h3 class="text-xl font-bold">

                        🏆 Top Employees

                    </h3>

                </div>

                <table class="min-w-full">

                    <thead class="bg-gray-100">

                        <tr>

                            <th class="px-4 py-3 text-left">

                                Rank

                            </th>

                            <th class="px-4 py-3 text-left">

                                Employee

                            </th>

                            <th class="px-4 py-3 text-right">

                                KPI Score

                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($topEmployees as $employee)

                            <tr class="border-b">

                                <td class="px-4 py-3">

                                    @if($loop->first)

                                        🥇

                                    @elseif($loop->iteration==2)

                                        🥈

                                    @elseif($loop->iteration==3)

                                        🥉

                                    @else

                                        #{{ $loop->iteration }}

                                    @endif

                                </td>

                                <td class="px-4 py-3">

                                    {{ $employee->name }}

                                </td>

                                <td class="px-4 py-3 text-right font-bold">

                                    {{ $employee->kpi_score }}

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <!-- Quick Actions -->
            <div class="mt-8">

                <h3 class="text-xl font-bold mb-4">
                    🚀 Quick Actions
                </h3>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

                    <a href="{{ route('products.create') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg p-4 text-center font-semibold">

                        + Product

                    </a>

                    <a href="{{ route('customers.create') }}"
                       class="bg-green-600 hover:bg-green-700 text-white rounded-lg p-4 text-center font-semibold">

                        + Customer

                    </a>

                    <a href="{{ route('sales.create') }}"
                       class="bg-purple-600 hover:bg-purple-700 text-white rounded-lg p-4 text-center font-semibold">

                        + Sale

                    </a>

                    <a href="{{ route('crm.lost-customers') }}"
                       class="bg-red-600 hover:bg-red-700 text-white rounded-lg p-4 text-center font-semibold">

                        Lost Customers

                    </a>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>