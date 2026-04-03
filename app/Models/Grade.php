<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\SoftDeletes;

class Grade extends Model
{
    use HasUuid, SoftDeletes;

    protected $fillable = [
        'name',
        'min_percentage',
        'max_percentage',
        'grade_point',
        'remarks',
    ];

    protected $casts = [
        'min_percentage' => 'decimal:2',
        'max_percentage' => 'decimal:2',
        'grade_point' => 'decimal:2',
    ];
}
