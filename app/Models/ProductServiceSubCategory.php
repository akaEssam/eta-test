<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ProductServiceSubCategory extends Model
{
    protected $fillable = [
        'name',
        'category_id',
        'created_by',
    ];

    public function getParentCategory()
    {
        return $this->belongsTo(ProductServiceCategory::class, 'category_id', 'id');
    }
}
