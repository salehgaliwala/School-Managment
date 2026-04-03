<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\SoftDeletes;

class Guardian extends Model
{
    use HasFactory, HasUuid, SoftDeletes;

    protected $fillable = ['name', 'email', 'phone', 'occupation', 'address'];

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
