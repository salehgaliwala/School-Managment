<?php

namespace App\Services;

use App\Repositories\ExamRepository;

class ExamService extends BaseService
{
    public function __construct(ExamRepository $repository)
    {
        parent::__construct($repository);
    }
}
