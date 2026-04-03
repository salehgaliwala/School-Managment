<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\ExamService;
use App\Services\AcademicYearService;
use App\Services\SemesterService;
use App\Models\Exam;
use App\Models\ExamType;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    protected ExamService $service;
    protected AcademicYearService $academicYearService;
    protected SemesterService $semesterService;

    public function __construct(
        ExamService $service,
        AcademicYearService $academicYearService,
        SemesterService $semesterService
    ) {
        $this->service = $service;
        $this->academicYearService = $academicYearService;
        $this->semesterService = $semesterService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $exams = $this->service->getPaginated(15, ['examType', 'academicYear', 'semester']);
        return view('exams.index', compact('exams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $examTypes = ExamType::where('is_active', true)->get();
        $academicYears = $this->academicYearService->getAll([['is_active', '=', true]]);
        $semesters = $this->semesterService->getAll([['is_active', '=', true]]);

        return view('exams.create', compact('examTypes', 'academicYears', 'semesters'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'exam_type_id' => 'required|exists:exam_types,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester_id' => 'required|exists:semesters,id',
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $this->service->create($request->all());

        return redirect()->route('exams.index')->with('success', 'Exam created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Exam $exam)
    {
        $exam->load(['schedules.schoolClass', 'schedules.subject']);
        $classes = SchoolClass::all();
        $subjects = Subject::all();

        return view('exams.show', compact('exam', 'classes', 'subjects'));
    }
}
