<?php

namespace App\Services;

use App\Repositories\SemesterRepository;

class SemesterService extends BaseService
{
    public function __construct(SemesterRepository $repository)
    {
        parent::__construct($repository);
    }
}
