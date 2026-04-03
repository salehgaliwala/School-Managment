<?php

namespace App\Services;

use App\Repositories\FeeRepository;
use App\Models\Student;
use App\Models\FeeStructure;
use App\Models\AcademicYear;
use Illuminate\Support\Str;

class FeeService extends BaseService
{
    public function __construct(FeeRepository $repository)
    {
        parent::__construct($repository);
    }

    public function generateInvoicesForClass($schoolClassId, $academicYearId, $dueDate)
    {
        $structures = FeeStructure::where('school_class_id', $schoolClassId)
            ->where('academic_year_id', $academicYearId)
            ->get();
        
        $totalAmount = $structures->sum('amount');
        
        $students = Student::where('school_class_id', $schoolClassId)->get();
        
        foreach ($students as $student) {
            $this->repository->createInvoice([
                'student_id' => $student->id,
                'academic_year_id' => $academicYearId,
                'invoice_number' => 'INV-' . strtoupper(Str::random(8)),
                'invoice_date' => now(),
                'due_date' => $dueDate,
                'total_amount' => $totalAmount,
                'status' => 'Unpaid'
            ]);
        }
    }

    public function getAllStructures(array $filters = [])
    {
        return $this->repository->getStructures($filters);
    }

    public function createStructure(array $data)
    {
        return $this->repository->createStructure($data);
    }

    public function getPaginatedInvoices(array $filters = [])
    {
        return $this->repository->getInvoices($filters);
    }

    public function recordPayment(array $data)
    {
        return $this->repository->addPayment($data);
    }
}
