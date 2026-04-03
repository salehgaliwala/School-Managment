<?php

namespace App\Repositories;

use App\Models\Expense;
use App\Models\ExpenseCategory;

class ExpenseRepository extends BaseRepository
{
    public function __construct(Expense $model)
    {
        parent::__construct($model);
    }

    public function getExpenses(array $filters = [])
    {
        return Expense::with('category')
            ->when(isset($filters['expense_category_id']), function($q) use ($filters) {
                return $q->where('expense_category_id', $filters['expense_category_id']);
            })
            ->when(isset($filters['date']), function($q) use ($filters) {
                return $q->where('date', $filters['date']);
            })
            ->paginate(15);
    }

    public function saveExpense(array $data)
    {
        return Expense::create($data);
    }

    public function getCategories()
    {
        return ExpenseCategory::all();
    }
}
