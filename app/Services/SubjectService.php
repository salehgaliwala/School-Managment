<?php

namespace App\Services;

use App\Repositories\SubjectRepository;

class SubjectService extends BaseService
{
    public function __construct(SubjectRepository $repository)
    {
        parent::__construct($repository);
    }
}
