<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ExamResultController;
use App\Http\Controllers\ExamScheduleController;
use App\Http\Controllers\Financial\FeeController;
use App\Http\Controllers\Financial\ExpenseController;
use App\Http\Controllers\Payroll\PayrollController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Academic Years
    Route::resource('academic-years', AcademicYearController::class);

    // Classes & Sections
    Route::resource('school-classes', ClassController::class);
    Route::resource('sections', SectionController::class);

    // Subjects
    Route::resource('subjects', SubjectController::class);

    // Personnel
    Route::resource('students', StudentController::class);
    Route::resource('staff', StaffController::class);

    // Attendance
    Route::get('attendance/student', [AttendanceController::class, 'studentAttendance'])->name('attendance.student');
    Route::get('attendance/staff', [AttendanceController::class, 'staffAttendance'])->name('attendance.staff');
    Route::resource('attendance', AttendanceController::class);

    // Exams & Grades
    Route::resource('exams', ExamController::class);
    Route::resource('exam-schedules', ExamScheduleController::class);
    Route::resource('grades', GradeController::class);
    Route::get('exams/schedules/{schedule}/marks', [\App\Http\Controllers\ExamResultController::class, 'enterMarks'])->name('exams.marks.index');
    Route::post('exams/schedules/{schedule}/marks', [\App\Http\Controllers\ExamResultController::class, 'storeMarks'])->name('exams.marks.store');
    Route::get('students/{student}/exams/{exam}/report-card', [\App\Http\Controllers\ExamResultController::class, 'reportCard'])->name('students.report-card');

    // Financial - Fees
    Route::prefix('financial/fees')->name('financial.fees.')->group(function () {
        Route::get('/', [FeeController::class, 'index'])->name('index');
        Route::get('/structures', [FeeController::class, 'structures'])->name('structures');
        Route::post('/structures', [FeeController::class, 'storeStructure'])->name('structures.store');
        Route::get('/invoices', [FeeController::class, 'invoices'])->name('invoices');
        Route::post('/generate-invoices', [FeeController::class, 'generateInvoices'])->name('generate-invoices');
        Route::post('/payment', [FeeController::class, 'storePayment'])->name('payment.store');
    });

    // Financial - Expenses
    Route::resource('financial/expenses', ExpenseController::class)->except(['create', 'edit']);

    // Payroll
    Route::prefix('payroll')->name('payroll.')->group(function () {
        Route::get('/', [PayrollController::class, 'index'])->name('index');
        Route::post('/generate', [PayrollController::class, 'generate'])->name('generate');
        Route::post('/{payroll}/pay', [PayrollController::class, 'pay'])->name('pay');
        Route::get('/{payroll}', [PayrollController::class, 'show'])->name('show');
    });
});

require __DIR__.'/auth.php';
