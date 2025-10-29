<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageApi_downTown extends Model
{
    protected $table = "packagesapi_downtown";
    protected $fillable = [
        'id','name', 'active', 'type'
    ];
}
