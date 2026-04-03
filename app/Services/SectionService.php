<?php

namespace App\Services;

use App\Repositories\SectionRepository;

class SectionService extends BaseService
{
    public function __construct(SectionRepository $repository)
    {
        parent::__construct($repository);
    }
}
