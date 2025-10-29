<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class employeePermissionsRequests extends Model
{
    protected $table = "employee_permissions_requests";
    protected $fillable = [
        'date',
        'occasion',
        'created_by',
        'approved_by',
        'hour_number',
        'status'
    ];


    public function creator()
    {
        return $this->hasOne('App\Models\Employee', 'employee_id', 'created_by')->withDefault();
    }

    public function Approved()
    {
        return $this->belongsTo('App\Models\Employee', 'approved_by')->withDefault();
    }
}
