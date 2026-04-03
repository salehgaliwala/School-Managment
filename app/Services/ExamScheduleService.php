<?php

namespace App\Services;

use App\Repositories\ExamScheduleRepository;

class ExamScheduleService extends BaseService
{
    public function __construct(ExamScheduleRepository $repository)
    {
        parent::__construct($repository);
    }
}
