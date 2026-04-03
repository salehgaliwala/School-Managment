<?php

namespace App\Http\Controllers\Payroll;

use App\Http\Controllers\Controller;
use App\Services\PayrollService;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    protected $payrollService;

    public function __construct(PayrollService $payrollService)
    {
        $this->payrollService = $payrollService;
    }

    public function index(Request $request)
    {
        $payrolls = $this->payrollService->getPaginated(15, ['staff.user', 'items'], $request->all());
        return view('payroll.index', compact('payrolls'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer'
        ]);

        $this->payrollService->generateMonthlyPayroll($request->month, $request->year);
        return redirect()->back()->with('success', 'Payroll generated successfully.');
    }

    public function pay(Request $request, $id)
    {
        $request->validate([
            'payment_method' => 'required|string',
            'note' => 'nullable|string'
        ]);

        $this->payrollService->processPayment($id, $request->payment_method, $request->note);
        return redirect()->back()->with('success', 'Payroll payment processed successfully.');
    }

    public function show($id)
    {
        $payroll = $this->payrollService->getById($id, ['staff.user', 'items']);
        return view('payroll.show', compact('payroll'));
    }
}
