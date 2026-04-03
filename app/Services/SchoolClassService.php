<?php

namespace App\Services;

use App\Repositories\SchoolClassRepository;
use Illuminate\Support\Str;

class SchoolClassService extends BaseService
{
    public function __construct(SchoolClassRepository $repository)
    {
        parent::__construct($repository);
    }

    public function create(array $data): \Illuminate\Database\Eloquent\Model
    {
        $data['slug'] = Str::slug($data['name']);
        return parent::create($data);
    }
}
