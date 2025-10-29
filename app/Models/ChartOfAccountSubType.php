<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChartOfAccountSubType extends Model
{
    protected $fillable = [
        'name',
        'type',
        'created_by',
    ];

    public function childTypes()
    {
        return $this->hasMany(ChartOfAccountLatestSubType::class, 'type');
    }
}
