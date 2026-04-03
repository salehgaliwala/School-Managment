<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\ExamResultService;
use App\Services\ExamScheduleService;
use App\Models\Exam;
use App\Models\ExamSchedule;
use App\Models\Student;
use App\Models\ExamResult;
use Illuminate\Http\Request;

class ExamResultController extends Controller
{
    protected ExamResultService $service;
    protected ExamScheduleService $scheduleService;

    public function __construct(
        ExamResultService $service,
        ExamScheduleService $scheduleService
    ) {
        $this->service = $service;
        $this->scheduleService = $scheduleService;
    }

    /**
     * Show the form for entering marks.
     */
    public function enterMarks(Request $request, string $scheduleId)
    {
        $schedule = $this->scheduleService->getById($scheduleId);
        $schedule->load(['exam', 'schoolClass', 'subject']);
        
        $students = Student::where('school_class_id', $schedule->school_class_id)->get();
        $results = $this->service->getAll([['exam_schedule_id', '=', $scheduleId]])->keyBy('student_id');

        return view('exams.results.enter-marks', compact('schedule', 'students', 'results'));
    }

    /**
     * Store marks.
     */
    public function storeMarks(Request $request, string $scheduleId)
    {
        $request->validate([
            'marks' => 'required|array',
        ]);

        foreach ($request->marks as $studentId => $data) {
            $this->service->updateOrCreate(
                [
                    'exam_schedule_id' => $scheduleId,
                    'student_id' => $studentId,
                ],
                [
                    'marks_obtained' => $data['marks_obtained'],
                    'is_absent' => isset($data['is_absent']),
                    'remarks' => $data['remarks'] ?? null,
                ]
            );
        }

        return redirect()->back()->with('success', 'Marks stored successfully.');
    }

    /**
     * Show student report card.
     */
    public function reportCard(string $studentId, string $examId)
    {
        $student = Student::findOrFail($studentId);
        $exam = Exam::findOrFail($examId);
        
        $results = $this->service->getAll(
            [['student_id', '=', $studentId]],
            ['schedule.subject']
        )->filter(function ($result) use ($examId) {
            return $result->schedule->exam_id == $examId;
        });

        return view('exams.results.report-card', compact('student', 'exam', 'results'));
    }
}
