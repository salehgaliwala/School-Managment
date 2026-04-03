<?php

namespace App\Services;

use App\Repositories\AttendanceRepository;
use App\Models\Attendance;
use Illuminate\Database\Eloquent\Collection;
use Carbon\Carbon;

class AttendanceService
{
    protected AttendanceRepository $attendanceRepository;

    public function __construct(AttendanceRepository $attendanceRepository)
    {
        $this->attendanceRepository = $attendanceRepository;
    }

    /**
     * Mark attendance for a list of attendables.
     */
    public function markAttendance(string $date, string $type, array $attendanceData): void
    {
        $date = Carbon::parse($date)->format('Y-m-d');
        foreach ($attendanceData as $id => $data) {
            $this->attendanceRepository->updateOrCreateAttendance(
                [
                    'attendable_id' => $id,
                    'attendable_type' => $type,
                    'date' => $date,
                ],
                [
                    'status' => $data['status'],
                    'remarks' => $data['remarks'] ?? null,
                ]
            );
        }
    }

    /**
     * Get attendance records for a specific date and type.
     */
    public function getAttendance(string $date, string $type): Collection
    {
        return $this->attendanceRepository->getAttendanceByDateAndType($date, $type);
    }
}
