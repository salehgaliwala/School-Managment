<?php

namespace App\Repositories;

use App\Models\ExamSchedule;

class ExamScheduleRepository extends BaseRepository
{
    public function __construct(ExamSchedule $model)
    {
        parent::__construct($model);
    }
}
