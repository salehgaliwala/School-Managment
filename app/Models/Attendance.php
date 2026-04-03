<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attendance extends Model
{
    use HasUuid, SoftDeletes;

    protected $fillable = [
        'attendable_id',
        'attendable_type',
        'date',
        'status',
        'remarks',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    /**
     * Get the parent attendable model (Student or Staff).
     */
    public function attendable(): MorphTo
    {
        return $this->morphTo();
    }
}
