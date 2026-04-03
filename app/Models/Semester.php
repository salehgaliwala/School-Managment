<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\SoftDeletes;

class Semester extends Model
{
    use HasFactory, HasUuid, SoftDeletes;

    protected $fillable = ['academic_year_id', 'name', 'start_date', 'end_date', 'is_active'];

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
