<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceProductTwo extends Model
{
    protected $table = 'invoice_products_two';
    protected $fillable = [
        'product_id',
        'invoice_id',
        'quantity',
        'tax',
        'discount',
        'total',
        'product_name',
        'description'
    ];

    public function product()
    {
        return $this->hasOne('App\Models\ProductServiceTwo', 'id', 'product_id')->first();
    }
}
