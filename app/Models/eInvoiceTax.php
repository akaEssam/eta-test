<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class eInvoiceTax extends Model
{
    protected $table = "categories";
    protected $fillable = ['title_en', 'title_ar'];
}
