<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class InvoiceApi_downTown extends Model
{
    protected $table = "invoiceapi_downtown";
    protected $fillable = [
        'bill_invoiceid',
        'bill_created',
        'bill_updated',
        'bill_date_sent_to_customer',
        'bill_clientid',
        'bill_projectid',
        'bill_subscriptionid',
        'bill_creatorid',
        'bill_categoryid',
        'bill_date',
        'bill_due_date',
        'bill_subtotal',
        'bill_discount_type',
        'bill_discount_percentage',
        'bill_discount_amount',
        'bill_amount_before_tax',
        'bill_tax_type',
        'bill_tax_total_percentage',
        'bill_tax_total_amount',
        'bill_final_amount',
        'bill_notes',
        'bill_terms',
        'bill_status',
        'bill_recurring',
        'bill_recurring_duration',
        'bill_recurring_period',
        'bill_recurring_cycles',
        'bill_recurring_cycles_counter',
        'bill_recurring_last',
        'bill_recurring_next',
        'bill_recurring_child',
        'bill_recurring_parent_id',
        'bill_overdue_reminder_sent',
        'bill_invoice_type',
        'bill_type',
        'bill_visibility',
        'bill_cron_status',
        'bill_cron_date',
        'plan_id',
        'partial_included',
        'included_value',
    ];

    public function leadPlan()
    {
        return $this->belongsTo(PlansApi_downTown::class, 'plan_id', 'id');
    }

    public function leadCategory()
    {
        return $this->belongsTo(PackageApi_downTown::class, 'bill_categoryid');
    }

}
