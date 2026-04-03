<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\ExamScheduleService;
use App\Services\SchoolClassService;
use App\Services\SubjectService;
use Illuminate\Http\Request;

class ExamScheduleController extends Controller
{
    protected ExamScheduleService $service;
    protected SchoolClassService $classService;
    protected SubjectService $subjectService;

    public function __construct(
        ExamScheduleService $service,
        SchoolClassService $classService,
        SubjectService $subjectService
    ) {
        $this->service = $service;
        $this->classService = $classService;
        $this->subjectService = $subjectService;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'school_class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'max_marks' => 'required|integer|min:1',
            'passing_marks' => 'required|integer|min:1|lte:max_marks',
        ]);

        $this->service->create($request->all());

        return redirect()->back()->with('success', 'Schedule added successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $this->service->delete($id);
        return redirect()->back()->with('success', 'Schedule removed successfully.');
    }
}
