<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillPaymentTwo extends Model
{
    protected $table = 'bill_payments_two';
    protected $fillable = [
        'bill_id',
        'date',
        'account_id',
        'payment_method',
        'reference',
        'description',
    ];


    public function bankAccount()
    {
        return $this->hasOne('App\Models\BankAccountTwo', 'id', 'account_id');
    }
}
