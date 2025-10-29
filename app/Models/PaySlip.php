<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaySlip extends Model
{
    protected $fillable = [
        'employee_id',
        'net_payble',
        'basic_salary',
        'salary_month',
        'status',
        'allowance',
        'commission',
        'loan',
        'saturation_deduction',
        'other_payment',
        'overtime',
        'created_by',
        'final_pay',
        'commission_value',
        'branch_id'
    ];

    public static function employee($id)
    {
        return Employee::find($id);
    }

    public function employees()
    {
        return $this->hasOne('App\Models\Employee', 'id', 'employee_id');
    }


    public function branchs()
    {
        return $this->belongsTo(Branch::class, 'branch_id')->when(\Auth::user()->lang == 'ar', function ($query) {
            return $query->select('id', 'name_ar as name');
        }, function ($query) {
            return $query->select('id', 'name');
        });
    }
}
