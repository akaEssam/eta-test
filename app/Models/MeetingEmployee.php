<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MeetingEmployee extends Model
{
    protected $fillable = [
        'meeting_id',
        'employee_id',
        'created_by',
    ];

    public function employee()
    {
        return $this->hasOne(Employee::class, 'user_id', 'employee_id')->withDefault();
    }
}
