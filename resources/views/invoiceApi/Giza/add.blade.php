 {{Form::open(array('route' =>  'invoiceNewGiza.New-Giza-Invoices.store','method'=>'post'))}}

<div class="modal-body">
    <div class="row">

        <div class="form-group col-md-12">
            {{ Form::label('bill_invoiceid', __('bill_invoiceid'), ['class' => 'form-label']) }}
            {{ Form::number('bill_invoiceid', old('bill_invoiceid'), ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_date_sent_to_customer', __('bill_date_sent_to_customer'), ['class' => 'form-label']) }}
            {{ Form::date('bill_date_sent_to_customer', old('bill_date_sent_to_customer'), ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_clientid', __('bill_clientid'), ['class' => 'form-label']) }}
            {{ Form::select('bill_clientid', $customers, old('bill_clientid'), ['class' => 'form-control select ', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_projectid', __('bill_projectid'), ['class' => 'form-label']) }}
            {{ Form::number('bill_projectid', old('bill_projectid'), ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_subscriptionid', __('bill_subscriptionid'), ['class' => 'form-label']) }}
            {{ Form::text('bill_subscriptionid', old('bill_subscriptionid'), ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_creatorid', __('bill_creatorid'), ['class' => 'form-label']) }}
            {{ Form::number('bill_creatorid', old('bill_creatorid'), ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_categoryid', __('bill_categoryid'), ['class' => 'form-label']) }}
            {{ Form::text('bill_categoryid', old('bill_categoryid'), ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_subtotal', __('bill_subtotal'), ['class' => 'form-label']) }}
            {{ Form::text('bill_subtotal', old('bill_subtotal'), ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_date', __('bill_date'), ['class' => 'form-label']) }}
            {{ Form::date('bill_date', old('bill_date'), ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_due_date', __('bill_due_date'), ['class' => 'form-label']) }}
            {{ Form::date('bill_due_date', old('bill_due_date'), ['class' => 'form-control font-style', '']) }}
        </div>


        <div class="form-group col-md-12">
            {{ Form::label('bill_discount_type', __('bill_discount_type'), ['class' => 'form-label']) }}
            {{ Form::text('bill_discount_type', old('bill_discount_type'), ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_discount_percentage', __('bill_discount_percentage'), ['class' => 'form-label']) }}
            {{ Form::text('bill_discount_percentage', old('bill_discount_percentage'), ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_discount_amount', __('bill_discount_amount'), ['class' => 'form-label']) }}
            {{ Form::text('bill_discount_amount', old('bill_discount_amount'), ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_amount_before_tax', __('bill_amount_before_tax'), ['class' => 'form-label']) }}
            {{ Form::text('bill_amount_before_tax', old('bill_amount_before_tax'), ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_tax_type', __('bill_tax_type'), ['class' => 'form-label']) }}
            {{ Form::text('bill_tax_type', old('bill_tax_type'), ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_tax_total_percentage', __('bill_tax_total_percentage'), ['class' => 'form-label']) }}
            {{ Form::text('bill_tax_total_percentage', old('bill_tax_total_percentage'), ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_tax_total_amount', __('bill_tax_total_amount'), ['class' => 'form-label']) }}
            {{ Form::text('bill_tax_total_amount', old('bill_tax_total_amount'), ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_final_amount', __('bill_final_amount'), ['class' => 'form-label']) }}
            {{ Form::text('bill_final_amount', old('bill_final_amount'), ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_notes', __('bill_notes'), ['class' => 'form-label']) }}
            {{ Form::text('bill_notes', old('bill_notes'), ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_terms', __('bill_terms'), ['class' => 'form-label']) }}
            {{ Form::text('bill_terms', old('bill_terms'), ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_status', __('bill_status'), ['class' => 'form-label']) }}
            {{ Form::text('bill_status', old('bill_status'), ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_recurring', __('bill_recurring'), ['class' => 'form-label']) }}
            {{ Form::text('bill_recurring', old('bill_recurring'), ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_recurring_duration', __('bill_recurring_duration'), ['class' => 'form-label']) }}
            {{ Form::text('bill_recurring_duration', old('bill_recurring_duration'), ['class' => 'form-control font-style', '']) }}
        </div>




        <div class="form-group col-md-12">
            {{ Form::label('bill_recurring_period', __('bill_recurring_period'), ['class' => 'form-label']) }}
            {{ Form::text('bill_recurring_period', old('bill_recurring_period'), ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_recurring_cycles', __('bill_recurring_cycles'), ['class' => 'form-label']) }}
            {{ Form::text('bill_recurring_cycles', old('bill_recurring_cycles'), ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_recurring_cycles_counter', __('bill_recurring_cycles_counter'), ['class' => 'form-label']) }}
            {{ Form::text('bill_recurring_cycles_counter', old('bill_recurring_cycles_counter'), ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_recurring_last', __('bill_recurring_last'), ['class' => 'form-label']) }}
            {{ Form::text('bill_recurring_last', old('bill_recurring_last'), ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_recurring_next', __('bill_recurring_next'), ['class' => 'form-label']) }}
            {{ Form::text('bill_recurring_next', old('bill_recurring_next'), ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_recurring_child', __('bill_recurring_child'), ['class' => 'form-label']) }}
            {{ Form::text('bill_recurring_child', old('bill_recurring_child'), ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_recurring_parent_id', __('bill_recurring_parent_id'), ['class' => 'form-label']) }}
            {{ Form::text('bill_recurring_parent_id', old('bill_recurring_parent_id'), ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_overdue_reminder_sent', __('bill_overdue_reminder_sent'), ['class' => 'form-label']) }}
            {{ Form::text('bill_overdue_reminder_sent', old('bill_overdue_reminder_sent'), ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_invoice_type', __('bill_invoice_type'), ['class' => 'form-label']) }}
            {{ Form::text('bill_invoice_type', old('bill_invoice_type'), ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_type', __('bill_type'), ['class' => 'form-label']) }}
            {{ Form::text('bill_type', old('bill_type'), ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_visibility', __('bill_visibility'), ['class' => 'form-label']) }}
            {{ Form::text('bill_visibility',old('bill_visibility'), ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_cron_status', __('bill_cron_status'), ['class' => 'form-label']) }}
            {{ Form::text('bill_cron_status', old('bill_cron_status'), ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_cron_date', __('bill_cron_date'), ['class' => 'form-label']) }}
            {{ Form::date('bill_cron_date', old('bill_cron_date'), ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('plans', __('Plan'), ['class' => 'form-label']) }}
            {{ Form::select('plan_id', $plans, old('plan_id'), ['class' => 'form-control select ', '']) }}
        </div>

    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{ __('Cancel') }}" class="btn  btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{ __('Save') }}" class="btn  btn-primary">
</div>
{{ Form::close() }}
