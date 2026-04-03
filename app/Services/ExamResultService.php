<?php

namespace App\Services;

use App\Repositories\ExamResultRepository;
use App\Models\Grade;

class ExamResultService extends BaseService
{
    public function __construct(ExamResultRepository $repository)
    {
        parent::__construct($repository);
    }

    /**
     * Map percentage to a Grade.
     */
    public function calculateGrade(float $percentage): ?Grade
    {
        return Grade::where('min_percentage', '<=', $percentage)
            ->where('max_percentage', '>=', $percentage)
            ->first();
    }

    /**
     * Get Grade Name from percentage.
     */
    public function getGradeLabel(float $percentage): string
    {
        $grade = $this->calculateGrade($percentage);
        return $grade ? $grade->name : 'N/A';
    }
}
