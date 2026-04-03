<?php

namespace App\Repositories;

use App\Models\Payroll;
use App\Models\PayrollItem;

class PayrollRepository extends BaseRepository
{
    public function __construct(Payroll $model)
    {
        parent::__construct($model);
    }

    public function getPayrolls(array $filters = [])
    {
        return Payroll::with(['staff.user', 'items'])
            ->when(isset($filters['staff_id']), function($q) use ($filters) {
                return $q->where('staff_id', $filters['staff_id']);
            })
            ->when(isset($filters['month']), function($q) use ($filters) {
                return $q->where('month', $filters['month']);
            })
            ->when(isset($filters['year']), function($q) use ($filters) {
                return $q->where('year', $filters['year']);
            })
            ->paginate(15);
    }

    public function createPayroll(array $data, array $items = [])
    {
        $payroll = Payroll::create($data);
        
        foreach ($items as $item) {
            $payroll->items()->create($item);
        }
        
        return $payroll;
    }

    public function markAsPaid($id, $paymentData)
    {
        $payroll = Payroll::findOrFail($id);
        $payroll->update($paymentData);
        return $payroll;
    }
}
