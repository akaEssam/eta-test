<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model
{
    protected $fillable = [
        'name', 'created_by', 'description','branch_id'
    ];


    protected $hidden = [

    ];

    public function branchs()
    {
        return $this->belongsto(Branch::class, 'branch_id');
    }
    
}
