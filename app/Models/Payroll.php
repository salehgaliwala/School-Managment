<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payroll extends Model
{
    use HasFactory, HasUuid, SoftDeletes;

    protected $fillable = [
        'staff_id', 'month', 'year', 'basic_salary', 
        'total_allowance', 'total_deduction', 'net_salary', 
        'status', 'payment_date', 'payment_method', 'note'
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function items()
    {
        return $this->hasMany(PayrollItem::class);
    }
}
