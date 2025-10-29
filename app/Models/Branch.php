<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'name', 'name_ar', 'created_by', 'manager_id', 'location_url', 'longitude', 'latitude'
    ];

    protected $casts = [
        "latitude" => "string",
        "longitude" => "string"
    ];
}
