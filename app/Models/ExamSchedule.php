<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamSchedule extends Model
{
    use HasUuid, SoftDeletes;

    protected $fillable = [
        'exam_id',
        'school_class_id',
        'subject_id',
        'date',
        'start_time',
        'end_time',
        'room_number',
        'max_marks',
        'passing_marks',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    /**
     * Get the exam.
     */
    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    /**
     * Get the school class.
     */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    /**
     * Get the subject.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get the results for the exam schedule.
     */
    public function results(): HasMany
    {
        return $this->hasMany(ExamResult::class);
    }
}
