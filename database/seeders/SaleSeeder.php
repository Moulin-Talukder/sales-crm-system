<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = Customer::all();
        $employees = Employee::all();
        $products = Product::where('stock_quantity', '>', 5)->get();

        if (
            $customers->isEmpty() ||
            $employees->isEmpty() ||
            $products->isEmpty()
        ) {
            return;
        }

        for ($i = 1; $i <= 30; $i++) {

            DB::transaction(function () use ($customers, $employees, $products, $i) {

                $customer = $customers->random();

                $employee = $employees->random();

                $sale = Sale::create([
                    'customer_id' => $customer->id,
                    'employee_id' => $employee->id,
                    'invoice_no' => 'INV-' . str_pad($i, 5, '0', STR_PAD_LEFT),
                    'total_amount' => 0,
                ]);

                $total = 0;

                $selectedProducts = $products->random(rand(1, 3));

                foreach ($selectedProducts as $product) {

                    $quantity = rand(1, min(3, $product->stock_quantity));

                    $subtotal = $quantity * $product->price;

                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'price' => $product->price,
                        'subtotal' => $subtotal,
                    ]);

                    $product->decrement('stock_quantity', $quantity);

                    $total += $subtotal;
                }

                $sale->update([
                    'total_amount' => $total,
                ]);

                $customer->update([
                    'last_purchase_at' => now()->subDays(rand(0, 60)),
                ]);

                $employee->increment('kpi_score');
            });
        }
    }
}