<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChartOfAccountLatestSubType extends Model
{
    protected $table = "chart_of_account_last_sub_types";

    protected $fillable = [
        'name',
        'type',

    ];

    public function getChartsOfAccounts()
    {
        return $this->hasMany(ChartOfAccount::class, 'child_sub_type');
    }
}
