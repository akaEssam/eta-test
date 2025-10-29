<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemInvoice extends Model
{
    protected $fillable = [
        'system_id',
        'invoice_number',
        'invoice_date',
        'invoice_subtotal',
        'tax',
        'service',
        'user_name',
        'discount',
        'invoice_total',
        'refunded_amount',
        'branch_id',
        'submission_id',
        'internal_id',
        'submission_data'
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id')->withDefault();
    }
}
