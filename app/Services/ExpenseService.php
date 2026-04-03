<?php

namespace App\Services;

use App\Repositories\ExpenseRepository;

class ExpenseService extends BaseService
{
    public function __construct(ExpenseRepository $repository)
    {
        parent::__construct($repository);
    }

    public function recordExpense(array $data)
    {
        return $this->repository->create($data);
    }

    public function getAllCategories()
    {
        return $this->repository->getCategories();
    }
}
