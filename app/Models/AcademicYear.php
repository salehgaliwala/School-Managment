<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\SoftDeletes;

class AcademicYear extends Model
{
    use HasFactory, HasUuid, SoftDeletes;

    protected $fillable = ['name', 'start_date', 'end_date', 'is_active'];

    public function semesters()
    {
        return $this->hasMany(Semester::class);
    }
}
