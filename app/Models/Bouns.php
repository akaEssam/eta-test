<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bouns extends Model
{
    protected $table = "bouns";
    protected $fillable = [
        'days',
        'employee_id',
        'created_by',
        'title',
        'amount',
        'branch_id'
    ];


    public function creator()
    {
        return $this->belongsTo('App\Models\User', 'created_by')->select('id', 'name');
    }

    public function employee()
    {
        return $this->hasOne('App\Models\Employee', 'employee_id', 'employee_id')->withDefault();
    }

    public function branch()
    {
        return $this->belongsTo('App\Models\Branch', 'branch_id')->select('id', 'name')->withDefault();
    }
}
