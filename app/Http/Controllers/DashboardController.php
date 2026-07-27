<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\Product;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();

        $totalCustomers = Customer::count();

        $totalEmployees = Employee::count();

        $totalSales = Sale::sum('total_amount');

        $lostCustomers = Customer::where(function ($query) {
            $query->whereNull('last_purchase_at')
                  ->orWhere(
                      'last_purchase_at',
                      '<',
                      now()->subDays(config('crm.lost_customer_days'))
                  );
        })->count();

        $recentSales = Sale::with('customer')
            ->latest()
            ->take(10)
            ->get();

        $lowStockProducts = Product::where('stock_quantity', '<=', 10)
            ->orderBy('stock_quantity')
            ->take(10)
            ->get();

        $topEmployees = Employee::orderByDesc('kpi_score')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalCustomers',
            'totalEmployees',
            'totalSales',
            'lostCustomers',
            'recentSales',
            'lowStockProducts',
            'topEmployees'
        ));
    }
}