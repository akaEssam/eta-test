<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlansApi_newGiza extends Model
{
    protected $table = "plansapi_newgiza";
    protected $fillable = [
        'id',
        'name',
        'package_id',
        'price',
        'duration_type',
        'duration'
    ];

    public function leadPackage()
    {
        return $this->belongsTo(PackageApi_newGiza::class, 'package_id', 'id');
    }
}
