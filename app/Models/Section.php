<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\SoftDeletes;

class Section extends Model
{
    use HasFactory, HasUuid, SoftDeletes;

    protected $fillable = ['school_class_id', 'name', 'capacity', 'teacher_id'];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }
}
