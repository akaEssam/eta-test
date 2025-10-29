<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'employee_id',
        'loan_option',
        'title',
        'amount',
        'start_date',
        'end_date',
        'reason',
        'created_by',
        'type',
        'accepted_by',
        'accepted_at'
    ];

    public function employee()
    {
        return $this->hasOne('App\Models\Employee', 'user_id', 'employee_id')->withDefault();
    }

    public function loan_option()
    {
        return $this->hasOne('App\Models\LoanOption', 'id', 'loan_option')->first();
    }

    public function acceptedBy()
    {
        return $this->hasOne(Employee::class, 'user_id', 'accepted_by')->withDefault();
    }
    public static $Loantypes = [
        'fixed' => 'Fixed',
        'percentage' => 'Percentage',
    ];
}
