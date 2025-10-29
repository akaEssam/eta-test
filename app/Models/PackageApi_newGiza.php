<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageApi_newGiza extends Model
{
    protected $table = "packagesapi_newgiza";
    protected $fillable = [
        'id','name', 'active', 'type'
    ];
}
