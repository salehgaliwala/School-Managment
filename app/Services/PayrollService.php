<?php

namespace App\Services;

use App\Repositories\PayrollRepository;
use App\Models\Staff;

class PayrollService extends BaseService
{
    public function __construct(PayrollRepository $repository)
    {
        parent::__construct($repository);
    }

    public function generateMonthlyPayroll($month, $year)
    {
        $staffs = Staff::all();
        
        foreach ($staffs as $staff) {
            $basicSalary = $staff->salary ?? 0;
            
            // Check if payroll already exists for this month/year/staff
            $exists = $this->repository->getPayrolls([
                'staff_id' => $staff->id,
                'month' => $month,
                'year' => $year
            ])->count() > 0;
            
            if (!$exists) {
                $this->repository->createPayroll([
                    'staff_id' => $staff->id,
                    'month' => $month,
                    'year' => $year,
                    'basic_salary' => $basicSalary,
                    'net_salary' => $basicSalary,
                    'status' => 'Generated'
                ]);
            }
        }
    }

    public function processPayment($id, $paymentMethod, $note = null)
    {
        return $this->repository->markAsPaid($id, [
            'status' => 'Paid',
            'payment_date' => now(),
            'payment_method' => $paymentMethod,
            'note' => $note
        ]);
    }
}
