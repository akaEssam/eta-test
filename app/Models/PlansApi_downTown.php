<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlansApi_downTown extends Model
{
    protected $table = "plansapi_downtown";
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
        return $this->belongsTo(PackageApi_downTown::class, 'package_id', 'id');
    }
}
