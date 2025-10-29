<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceType extends Model
{
    protected $fillable = [
        'name',
        'from_account',
        'to_account'
    ];

    public function fromAccount()
    {
        return $this->hasOne(ChartOfAccount::class, 'id', 'from_account')->withDefault();
    }

    public function toAccount()
    {
        return $this->hasOne(ChartOfAccount::class, 'id', 'to_account')->withDefault();
    }
}
