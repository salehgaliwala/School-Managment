<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\SubjectService;
use App\Services\SchoolClassService;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    protected SubjectService $service;
    protected SchoolClassService $classService;

    public function __construct(SubjectService $service, SchoolClassService $classService)
    {
        $this->service = $service;
        $this->classService = $classService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subjects = $this->service->getPaginated();
        return view('subjects.index', compact('subjects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = $this->classService->getAll();
        return view('subjects.create', compact('classes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'code' => 'required|string|unique:subjects,code',
            'type' => 'required|in:Theory,Practical,Elective',
            'class_ids' => 'required|array',
            'class_ids.*' => 'exists:school_classes,id',
        ]);

        $subject = $this->service->create($request->only(['name', 'code', 'type']));
        $subject->classes()->sync($request->class_ids);

        return redirect()->route('subjects.index')
            ->with('success', 'Subject created and assigned successfully.');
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
