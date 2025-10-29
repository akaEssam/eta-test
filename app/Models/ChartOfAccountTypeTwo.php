<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChartOfAccountTypeTwo extends Model
{
    protected $table = "chart_of_account_types_two";
    protected $fillable = [
        'name',
        'created_by',
    ];

    public function getSubTypes()
    {
        return $this->hasMany(ChartOfAccountSubTypeTwo::class, 'type');
    }
}
