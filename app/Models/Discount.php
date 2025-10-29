<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    protected $table = "discount";
    protected $fillable = [
        'employee_id',
        'created_by',
        'title',
        'days',
        'branch_id'
    ];


    public function creator()
    {
        return $this->belongsTo('App\Models\User', 'created_by')->select('id', 'name');
    }

    public function employee()
    {
        return $this->belongsTo('App\Models\Employee', 'employee_id', 'employee_id');
    }

    public function branch()
    {
        return $this->belongsTo('App\Models\Branch', 'branch_id')->select('id', 'name')->withDefault();
    }
}
