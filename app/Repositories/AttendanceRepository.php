<?php

namespace App\Repositories;

use App\Models\Attendance;
use Illuminate\Database\Eloquent\Collection;

class AttendanceRepository extends BaseRepository
{
    public function __construct(Attendance $model)
    {
        parent::__construct($model);
    }

    /**
     * Get attendance for a specific date and type.
     */
    public function getAttendanceByDateAndType(string $date, string $type): Collection
    {
        return $this->model->where('date', $date)
            ->where('attendable_type', $type)
            ->get();
    }

    /**
     * Update or create attendance record.
     */
    public function updateOrCreateAttendance(array $attributes, array $values): Attendance
    {
        return $this->model->updateOrCreate($attributes, $values);
    }
}
