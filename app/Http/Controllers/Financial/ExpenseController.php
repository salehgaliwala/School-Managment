<?php

namespace App\Http\Controllers\Financial;

use App\Http\Controllers\Controller;
use App\Services\ExpenseService;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    protected $expenseService;

    public function __construct(ExpenseService $expenseService)
    {
        $this->expenseService = $expenseService;
    }

    public function index(Request $request)
    {
        $expenses = $this->expenseService->getPaginated($request->get('per_page', 15), ['category'], $request->all());
        $categories = $this->expenseService->getAllCategories(); // Need to add to service
        return view('financial.expenses.index', compact('expenses', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'expense_category_id' => 'required|uuid',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'reference_no' => 'nullable|string|unique:expenses',
            'description' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:pdf,jpg,png|max:2048'
        ]);

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('expenses', 'public');
        }

        $this->expenseService->create($data);
        return redirect()->back()->with('success', 'Expense recorded successfully.');
    }
}
