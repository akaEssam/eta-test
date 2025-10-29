<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryOnDemand extends Model
{
    protected $table = 'salary_on_demand_requests';
    protected $fillable = [
        'amount',
        'employee_id',
        'type',
        'accepted_by',
        'accepted_at',
        'status',
    ];

    public function employee()
    {
        return $this->hasOne(Employee::class, 'user_id', 'employee_id')->withDefault();
    }
}
