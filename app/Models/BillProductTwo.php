<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillProductTwo extends Model
{
    protected $table = 'bill_products_two';
    protected $fillable = [
        'product_id',
        'bill_id',
        'quantity',
        'tax',
        'discount',
        'total',
    ];

    public function product()
    {
        return $this->hasOne('App\Models\ProductServiceTwo', 'id', 'product_id')->first();
    }
}
