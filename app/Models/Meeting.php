<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    protected $fillable = [
        'branch_id',
        'department_id',
        'employee_id',
        'location',
        'date',
        'time',
        'note',
        'purpose',
        'created_by',
        'number_of_hours',
        'with'
    ];

    public function meetingEmployees()
    {
        return $this->hasMany(MeetingEmployee::class, 'meeting_id', 'id');
    }

    // public function creator()
    // {
    //     return $this->belongsTo(User::class, 'created_by')->select('id','name');
    // }
    public function creator()
    {
        return $this->belongsTo(Employee::class, 'created_by')->select('id', 'name');
    }
}
