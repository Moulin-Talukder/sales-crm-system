<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerAssignment;
use App\Models\Employee;
use Carbon\Carbon;

class CRMService
{
    public function getLostCustomers()
    {
        $days = config('crm.lost_customer_days');

        return Customer::where(function ($query) use ($days) {

            $query->whereNull('last_purchase_at')
                  ->orWhere(
                      'last_purchase_at',
                      '<',
                      Carbon::now()->subDays($days)
                  );

        })
        ->orderBy('last_purchase_at')
        ->paginate(10);
    }

    public function assignCustomer(Customer $customer, Employee $employee): CustomerAssignment
    {
        return CustomerAssignment::updateOrCreate(
            [
                'customer_id' => $customer->id,
            ],
            [
                'employee_id' => $employee->id,
                'assigned_at' => now(),
                'status' => 'assigned',
            ]
        );
    }
}