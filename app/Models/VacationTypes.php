<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VacationTypes extends Model
{
    protected $fillable = [
        'title',
        'created_by',
        'icon'
    ];

    protected $table = "vacationtypes";

    public function creator()
    {
        return $this->belongsTo('App\Models\Employee', 'created_by','user_id')->select('id','name');
    }

}
