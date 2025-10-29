<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class eInvoiceSubTax extends Model
{
    protected $table = "subcategories";
    protected $fillable = ['title_en', 'title_ar','category_id'];
}
