<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlansApi extends Model
{
    protected $table = "plansapi";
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
        return $this->belongsTo(PackageApi::class, 'package_id', 'id');
    }
}
