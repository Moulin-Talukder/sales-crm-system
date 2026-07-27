<?php

namespace App\Http\Controllers;

use App\Services\CRMService;
use App\Models\Customer;
use App\Models\Employee;
use Illuminate\Http\Request;

class CRMController extends Controller
{
    public function __construct(
        private CRMService $crmService
    ) {}

    public function lostCustomers()
    {
        $customers = $this->crmService->getLostCustomers();

        return view('crm.lost-customers', compact('customers'));
    }

    public function assign(Customer $customer)
    {
        $employees = Employee::orderBy('name')->get();

        return view('crm.assign-customer', compact('customer', 'employees'));
    }

    public function storeAssignment(Request $request, Customer $customer)
    {
        $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
        ]);

        $employee = Employee::findOrFail($request->employee_id);

        $this->crmService->assignCustomer($customer, $employee);

        return redirect()
            ->route('crm.lost-customers')
            ->with('success', 'Customer assigned successfully.');
    }
}