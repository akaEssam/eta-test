<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageApi extends Model
{
    protected $table = "packagesapi";
    protected $fillable = [
        'id','name', 'active', 'type'
    ];
}
