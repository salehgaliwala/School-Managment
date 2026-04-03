<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeeCategory extends Model
{
    use HasFactory, HasUuid, SoftDeletes;

    protected $fillable = ['name', 'description', 'is_active'];

    public function structures()
    {
        return $this->hasMany(FeeStructure::class);
    }
}
