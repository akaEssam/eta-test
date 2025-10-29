<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VacationGeneral extends Model
{
    protected $fillable = [
        'title',
        'created_by',
        'days'
    ];

    protected $table = "vacationgeneral";

    public function creator()
    {
        return $this->belongsTo('App\Models\Employee', 'created_by','user_id')->select('id','name');
    }

}
