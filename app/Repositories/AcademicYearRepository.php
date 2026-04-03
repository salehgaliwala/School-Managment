<?php

namespace App\Repositories;

use App\Models\AcademicYear;

class AcademicYearRepository extends BaseRepository
{
    public function __construct(AcademicYear $model)
    {
        parent::__construct($model);
    }

    public function getActive(): ?AcademicYear
    {
        return $this->model->where('is_active', true)->first();
    }
}
