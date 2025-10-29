<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceTypeTwo extends Model
{
    protected $table = 'invoice_types_two';
    protected $fillable = [
        'name',
        'from_account',
        'to_account'
    ];

    public function fromAccount()
    {
        return $this->hasOne(ChartOfAccountTwo::class, 'id', 'from_account')->withDefault();
    }

    public function toAccount()
    {
        return $this->hasOne(ChartOfAccountTwo::class, 'id', 'to_account')->withDefault();
    }
}
