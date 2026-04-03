<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\SectionService;
use App\Services\SchoolClassService;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    protected SectionService $service;
    protected SchoolClassService $classService;

    public function __construct(SectionService $service, SchoolClassService $classService)
    {
        $this->service = $service;
        $this->classService = $classService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sections = $this->service->getPaginated();
        return view('sections.index', compact('sections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = $this->classService->getAll();
        return view('sections.create', compact('classes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'school_class_id' => 'required|exists:school_classes,id',
            'name' => 'required|string',
            'capacity' => 'required|integer|min:1',
        ]);

        $this->service->create($request->all());

        return redirect()->route('school-classes.show', $request->school_class_id)
            ->with('success', 'Section created successfully.');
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
