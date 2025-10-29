<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChartOfAccountLatestSubTypeTwo extends Model
{
    protected $table = "chart_of_account_last_sub_types_two";

    protected $fillable = [
        'name',
        'type',

    ];

    public function getChartsOfAccounts()
    {
        return $this->hasMany(ChartOfAccountTwo::class, 'child_sub_type');
    }
}
