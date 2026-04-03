<?php

namespace App\Repositories;

use App\Models\ExamResult;

class ExamResultRepository extends BaseRepository
{
    public function __construct(ExamResult $model)
    {
        parent::__construct($model);
    }
}
