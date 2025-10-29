<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChartOfAccountSubTypeTwo extends Model
{
    protected $table = 'chart_of_account_sub_types_two';
    protected $fillable = [
        'name',
        'type',
        'created_by',
    ];

    public function childTypes()
    {
        return $this->hasMany(ChartOfAccountLatestSubTypeTwo::class, 'type');
    }
}
