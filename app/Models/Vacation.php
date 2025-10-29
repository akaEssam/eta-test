<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacation extends Model
{
    protected $fillable = [
        'date',
        'occasion',
        'created_by',
        'approved_by',
        'status',
        'type',
        'attachment'
    ];

    public function creator()
    {
        return $this->hasOne(Employee::class, 'employee_id', 'created_by')->select('id', 'name', 'employee_id', 'user_id')->withDefault();
    }


    public function vacationType()
    {
        return $this->belongsTo('App\Models\VacationTypes', 'type')->select('id', 'title');
    }

    public function Approved()
    {
        return $this->belongsTo('App\Models\Employee', 'approved_by')->withDefault();
    }

    public function TypeDetails()
    {
        return $this->belongsTo('App\Models\VacationTypes', 'type')->withDefault();
    }
}
