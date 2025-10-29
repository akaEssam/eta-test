<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = [
        'name',
        'created_by',
        'manager_id'
    ];

    public function branch(){
        return $this->hasOne('App\Models\Branch','id','branch_id')->select('id','name');
    }

    public function manager(){
        return $this->belongsTo('App\Models\User' ,'manager_id')->select('id','name')->withDefault();
    }
}
