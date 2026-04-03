<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\AttendanceService;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\Staff;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    protected AttendanceService $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('attendance.index');
    }

    /**
     * Show the form for taking student attendance.
     */
    public function studentAttendance(Request $request)
    {
        $classes = SchoolClass::with('sections')->get();
        $class_id = $request->input('class_id');
        $section_id = $request->input('section_id');
        $date = $request->input('date', Carbon::today()->toDateString());

        $students = [];
        $attendances = [];

        if ($class_id && $section_id) {
            $students = Student::where('class_id', $class_id)
                ->where('section_id', $section_id)
                ->get();
            
            $attendances = $this->attendanceService->getAttendance($date, Student::class)
                ->whereIn('attendable_id', $students->pluck('id'))
                ->keyBy('attendable_id');
        }

        return view('attendance.student', compact('classes', 'students', 'attendances', 'class_id', 'section_id', 'date'));
    }

    /**
     * Show the form for taking staff attendance.
     */
    public function staffAttendance(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        $staff = Staff::all();
        $attendances = $this->attendanceService->getAttendance($date, Staff::class)
            ->keyBy('attendable_id');

        return view('attendance.staff', compact('staff', 'attendances', 'date'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'type' => 'required|string',
            'attendance' => 'required|array',
        ]);

        $this->attendanceService->markAttendance(
            $request->date,
            $request->type === 'student' ? Student::class : Staff::class,
            $request->attendance
        );

        return redirect()->back()->with('success', 'Attendance marked successfully.');
    }
}
