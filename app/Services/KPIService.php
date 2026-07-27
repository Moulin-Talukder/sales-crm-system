<?php

namespace App\Services;

use App\Models\CustomerAssignment;

class KPIService
{
    public function updateCustomerReturnKpi(int $customerId): void
    {
        $assignment = CustomerAssignment::where('customer_id', $customerId)
            ->where('status', 'assigned')
            ->with('employee')
            ->first();

        if (!$assignment) {
            return;
        }

        $assignment->employee->increment('kpi_score');

        $assignment->update([
            'status' => 'completed',
        ]);
    }
}