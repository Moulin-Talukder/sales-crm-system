<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Services\KPIService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleService
{

    public function __construct(
        private KPIService $kpiService
    ) {}


    public function createSale(array $data): Sale
    {
        return DB::transaction(function () use ($data) {

            // Get customer
            $customer = Customer::findOrFail($data['customer_id']);

            // Create sale
            $sale = Sale::create([
                'customer_id' => $customer->id,
                'invoice_no' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -5)),
                'total_amount' => 0,
            ]);

            $grandTotal = 0;

            $products = collect($data['products'])
            ->filter(function ($item) {
                return !empty($item['product_id']);
            })
            ->values();

            if ($products->isEmpty()) {
                throw ValidationException::withMessages([
                    'products' => 'Please select at least one product.',
                ]);
            }

            foreach ($products as $item) {

                $product = Product::findOrFail($item['product_id']);

                // Step 9.8 - Check stock
                if ($product->stock_quantity < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'stock' => "Insufficient stock for {$product->name}",
                    ]);
                }

                $subtotal = $product->price * $item['quantity'];

                // Create sale item
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ]);

                // Step 9.9 - Deduct stock
                $product->decrement('stock_quantity', $item['quantity']);

                $grandTotal += $subtotal;
            }

            // Update total
            $sale->update([
                'total_amount' => $grandTotal,
            ]);

            // Step 9.10 - Update customer
            $customer->update([
                'last_purchase_at' => now(),
            ]);

            $this->kpiService->updateCustomerReturnKpi($customer->id);

            return $sale;
        });
    }
}