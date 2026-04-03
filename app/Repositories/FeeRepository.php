<?php

namespace App\Repositories;

use App\Models\FeeCategory;
use App\Models\FeeStructure;
use App\Models\FeeInvoice;
use App\Models\FeePayment;

class FeeRepository extends BaseRepository
{
    public function __construct(FeeCategory $model)
    {
        parent::__construct($model);
    }

    public function getStructures(array $filters = [])
    {
        return FeeStructure::with(['category', 'schoolClass', 'academicYear'])
            ->when(isset($filters['school_class_id']), function($q) use ($filters) {
                return $q->where('school_class_id', $filters['school_class_id']);
            })
            ->when(isset($filters['academic_year_id']), function($q) use ($filters) {
                return $q->where('academic_year_id', $filters['academic_year_id']);
            })
            ->get();
    }

    public function createStructure(array $data)
    {
        return FeeStructure::create($data);
    }

    public function getInvoices(array $filters = [])
    {
        return FeeInvoice::with(['student.user', 'academicYear'])
            ->when(isset($filters['student_id']), function($q) use ($filters) {
                return $q->where('student_id', $filters['student_id']);
            })
            ->when(isset($filters['status']), function($q) use ($filters) {
                return $q->where('status', $filters['status']);
            })
            ->paginate(15);
    }

    public function createInvoice(array $data)
    {
        return FeeInvoice::create($data);
    }

    public function addPayment(array $data)
    {
        $payment = FeePayment::create($data);
        
        // Update invoice paid amount and status
        $invoice = FeeInvoice::find($data['fee_invoice_id']);
        $invoice->paid_amount += $data['amount'];
        
        if ($invoice->paid_amount >= $invoice->total_amount) {
            $invoice->status = 'Paid';
        } else {
            $invoice->status = 'Partial';
        }
        
        $invoice->save();
        
        return $payment;
    }
}
