<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeShifts extends Model
{
    protected  $table = "employee_shifts_times";
    protected $fillable = [
        'user_id',
        'employee_id',
        'day',
        'from',
        'to'

    ];
}
