<?php

namespace App\Http\Controllers\Financial;

use App\Http\Controllers\Controller;
use App\Services\FeeService;
use App\Models\SchoolClass;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class FeeController extends Controller
{
    protected $feeService;

    public function __construct(FeeService $feeService)
    {
        $this->feeService = $feeService;
    }

    public function index()
    {
        $categories = $this->feeService->getAll();
        return view('financial.fees.index', compact('categories'));
    }

    public function structures()
    {
        $structures = $this->feeService->getAllStructures(); // Need to add this to service
        $classes = SchoolClass::all();
        $academicYears = AcademicYear::all();
        $categories = $this->feeService->getAll();
        return view('financial.fees.structures', compact('structures', 'classes', 'academicYears', 'categories'));
    }

    public function storeStructure(Request $request)
    {
        $data = $request->validate([
            'fee_category_id' => 'required|uuid',
            'school_class_id' => 'required|uuid',
            'academic_year_id' => 'required|uuid',
            'amount' => 'required|numeric'
        ]);

        $this->feeService->createStructure($data);
        return redirect()->back()->with('success', 'Fee structure created successfully.');
    }

    public function invoices(Request $request)
    {
        $invoices = $this->feeService->getPaginatedInvoices($request->all());
        return view('financial.fees.invoices', compact('invoices'));
    }

    public function generateInvoices(Request $request)
    {
        $request->validate([
            'school_class_id' => 'required|uuid',
            'academic_year_id' => 'required|uuid',
            'due_date' => 'required|date'
        ]);

        $this->feeService->generateInvoicesForClass(
            $request->school_class_id,
            $request->academic_year_id,
            $request->due_date
        );

        return redirect()->back()->with('success', 'Invoices generated successfully.');
    }

    public function storePayment(Request $request)
    {
        $data = $request->validate([
            'fee_invoice_id' => 'required|uuid',
            'amount' => 'required|numeric',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'note' => 'nullable|string'
        ]);

        $this->feeService->recordPayment($data);
        return redirect()->back()->with('success', 'Payment recorded successfully.');
    }
}
