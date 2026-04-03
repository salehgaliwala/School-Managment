<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\StudentService;
use App\Services\SchoolClassService;
use App\Services\SectionService;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    protected StudentService $service;
    protected SchoolClassService $classService;
    protected SectionService $sectionService;

    public function __construct(
        StudentService $service,
        SchoolClassService $classService,
        SectionService $sectionService
    ) {
        $this->service = $service;
        $this->classService = $classService;
        $this->sectionService = $sectionService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = $this->service->getPaginated();
        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = $this->classService->getAll();
        $sections = $this->sectionService->getAll();
        return view('students.create', compact('classes', 'sections'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'admission_number' => 'required|string|unique:students,admission_number',
            'school_class_id' => 'required|exists:school_classes,id',
            'section_id' => 'required|exists:sections,id',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:Male,Female,Other',
        ]);

        $this->service->create($request->all());

        return redirect()->route('students.index')
            ->with('success', 'Student registered successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
