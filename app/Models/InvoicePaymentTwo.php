<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoicePaymentTwo extends Model
{
    protected $table = 'invoice_payments_two';
    protected $fillable = [
        'invoice_id',
        'date',
        'amount',
        'account_id',
        'payment_method',
        'order_id',
        'currency',
        'txn_id',
        'payment_type',
        'receipt',
        'reference',
        'description',
    ];


    public function bankAccount()
    {
        return $this->hasOne('App\Models\BankAccount', 'id', 'account_id');
    }
}
