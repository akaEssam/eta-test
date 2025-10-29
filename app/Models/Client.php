<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'client_id',
        'name',
        'email',
        'tax_number',
        'password',
        'contact',
        'avatar',
        'is_active',
        'created_by',
        'email_verified_at',
        'billing_name',
        'billing_address',
        'billing_country',
        'billing_state',
        'billing_city',
        'billing_phone',
        'billing_zip',
        'billing_additional_information',
        'billing_floor',
        'billing_placework',
        'billing_landmark',
        'shipping_name',
        'shipping_country',
        'shipping_state',
        'shipping_city',
        'shipping_phone',
        'shipping_zip',
        'shipping_additional_information',
        'shipping_floor',
        'shipping_placework',
        'shipping_landmark',
        'shipping_address',
        'client_type',
        'branch_id',
        'balance',
        'lang'
    ];

    public function branchs()
    {
        return $this->belongsTo(Branch::class, 'branch_id')->when(\Auth::user()->lang == 'ar', function ($query) {
            return $query->select('id', 'name_ar as name');
        }, function ($query) {
            return $query->select('id', 'name');
        });
    }

    public function customerTotalInvoiceSum($customerId)
    {
        $invoices = Invoice::where('customer_id', $customerId)->get();
        $total    = 0;
        foreach ($invoices as $invoice) {
            $total += $invoice->getTotal();
        }

        return $total;
    }

    public function customerTotalInvoice($customerId)
    {
        $invoices = Invoice::where('customer_id', $customerId)->count();

        return $invoices;
    }

    public function customerOverdue($customerId)
    {
        $dueInvoices = Invoice::where('customer_id', $customerId)->whereNotIn(
            'status',
            [
                '0',
                '4',
            ]
        )->where('due_date', '<', date('Y-m-d'))->get();
        $due         = 0;
        foreach ($dueInvoices as $invoice) {
            $due += $invoice->getDue();
        }

        return $due;
    }

    public function customerProposal($customerId)
    {
        $proposals = Proposal::where('customer_id', $customerId)->orderBy('issue_date', 'desc')->get();

        return $proposals;
    }

    public function customerInvoice($customerId)
    {
        $invoices  = Invoice::where('customer_id', $customerId)->orderBy('issue_date', 'desc')->get();
        $proposals = Proposal::where('customer_id', $customerId)->orderBy('issue_date', 'desc')->get()->toArray();

        return $invoices;
    }
}
