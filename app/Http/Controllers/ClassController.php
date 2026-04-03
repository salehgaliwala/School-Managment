<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\SchoolClassService;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    protected SchoolClassService $service;

    public function __construct(SchoolClassService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classes = $this->service->getPaginated();
        return view('school-classes.index', compact('classes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('school-classes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:school_classes,name',
        ]);

        $this->service->create($request->all());

        return redirect()->route('school-classes.index')
            ->with('success', 'Class created successfully.');
    }

    public function show(string $id)
    {
        $class = $this->service->getById($id);
        $class->load('sections');
        return view('school-classes.show', compact('class'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $class = $this->service->getById($id);
        return view('school-classes.edit', compact('class'));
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
