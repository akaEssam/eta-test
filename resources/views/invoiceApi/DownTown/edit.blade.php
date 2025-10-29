{{ Form::model($data, ['route' => ['invoiceDownTown.DownTown-Invoices.update', $data->bill_invoiceid], 'method' => 'PUT']) }}
<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-12">
            {{ Form::label('bill_date_sent_to_customer', __('bill_date_sent_to_customer'), ['class' => 'form-label']) }}
            {{ Form::date('bill_date_sent_to_customer', $data->bill_date_sent_to_customer, ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_clientid', __('bill_clientid'), ['class' => 'form-label']) }}
            {{ Form::number('bill_clientid', $data->bill_clientid, ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_projectid', __('bill_projectid'), ['class' => 'form-label']) }}
            {{ Form::number('bill_projectid', $data->bill_projectid, ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_subscriptionid', __('bill_subscriptionid'), ['class' => 'form-label']) }}
            {{ Form::text('bill_subscriptionid', $data->bill_subscriptionid, ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_creatorid', __('bill_creatorid'), ['class' => 'form-label']) }}
            {{ Form::number('bill_creatorid', $data->bill_creatorid, ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_categoryid', __('bill_categoryid'), ['class' => 'form-label']) }}
            {{ Form::text('bill_categoryid', $data->bill_categoryid, ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_subtotal', __('bill_subtotal'), ['class' => 'form-label']) }}
            {{ Form::text('bill_subtotal', $data->bill_subtotal, ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_date', __('bill_date'), ['class' => 'form-label']) }}
            {{ Form::date('bill_date', $data->bill_date, ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_due_date', __('bill_due_date'), ['class' => 'form-label']) }}
            {{ Form::date('bill_due_date', $data->bill_due_date, ['class' => 'form-control font-style', '']) }}
        </div>


        <div class="form-group col-md-12">
            {{ Form::label('bill_discount_type', __('bill_discount_type'), ['class' => 'form-label']) }}
            {{ Form::text('bill_discount_type', $data->bill_discount_type, ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_discount_percentage', __('bill_discount_percentage'), ['class' => 'form-label']) }}
            {{ Form::text('bill_discount_percentage', $data->bill_discount_percentage, ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_discount_amount', __('bill_discount_amount'), ['class' => 'form-label']) }}
            {{ Form::text('bill_discount_amount', $data->bill_discount_amount, ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_amount_before_tax', __('bill_amount_before_tax'), ['class' => 'form-label']) }}
            {{ Form::text('bill_amount_before_tax', $data->bill_amount_before_tax, ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_tax_type', __('bill_tax_type'), ['class' => 'form-label']) }}
            {{ Form::text('bill_tax_type', $data->bill_tax_type, ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_tax_total_percentage', __('bill_tax_total_percentage'), ['class' => 'form-label']) }}
            {{ Form::text('bill_tax_total_percentage', $data->bill_tax_total_percentage, ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_tax_total_amount', __('bill_tax_total_amount'), ['class' => 'form-label']) }}
            {{ Form::text('bill_tax_total_amount', $data->bill_tax_total_amount, ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_final_amount', __('bill_final_amount'), ['class' => 'form-label']) }}
            {{ Form::text('bill_final_amount', $data->bill_final_amount, ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_notes', __('bill_notes'), ['class' => 'form-label']) }}
            {{ Form::text('bill_notes', $data->bill_notes, ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_terms', __('bill_terms'), ['class' => 'form-label']) }}
            {{ Form::text('bill_terms', $data->bill_terms, ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_status', __('bill_status'), ['class' => 'form-label']) }}
            {{ Form::text('bill_status', $data->bill_status, ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_recurring', __('bill_recurring'), ['class' => 'form-label']) }}
            {{ Form::text('bill_recurring', $data->bill_recurring, ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_recurring_duration', __('bill_recurring_duration'), ['class' => 'form-label']) }}
            {{ Form::text('bill_recurring_duration', $data->bill_recurring_duration, ['class' => 'form-control font-style', '']) }}
        </div>




        <div class="form-group col-md-12">
            {{ Form::label('bill_recurring_period', __('bill_recurring_period'), ['class' => 'form-label']) }}
            {{ Form::text('bill_recurring_period', $data->bill_recurring_period, ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_recurring_cycles', __('bill_recurring_cycles'), ['class' => 'form-label']) }}
            {{ Form::text('bill_recurring_cycles', $data->bill_recurring_cycles, ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_recurring_cycles_counter', __('bill_recurring_cycles_counter'), ['class' => 'form-label']) }}
            {{ Form::text('bill_recurring_cycles_counter', $data->bill_recurring_cycles_counter, ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_recurring_last', __('bill_recurring_last'), ['class' => 'form-label']) }}
            {{ Form::text('bill_recurring_last', $data->bill_recurring_last, ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_recurring_next', __('bill_recurring_next'), ['class' => 'form-label']) }}
            {{ Form::text('bill_recurring_next', $data->bill_recurring_next, ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_recurring_child', __('bill_recurring_child'), ['class' => 'form-label']) }}
            {{ Form::text('bill_recurring_child', $data->bill_recurring_child, ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_recurring_parent_id', __('bill_recurring_parent_id'), ['class' => 'form-label']) }}
            {{ Form::text('bill_recurring_parent_id', $data->bill_recurring_parent_id, ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_overdue_reminder_sent', __('bill_overdue_reminder_sent'), ['class' => 'form-label']) }}
            {{ Form::text('bill_overdue_reminder_sent', $data->bill_overdue_reminder_sent, ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_invoice_type', __('bill_invoice_type'), ['class' => 'form-label']) }}
            {{ Form::text('bill_invoice_type', $data->bill_invoice_type, ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_type', __('bill_type'), ['class' => 'form-label']) }}
            {{ Form::text('bill_type', $data->bill_type, ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_visibility', __('bill_visibility'), ['class' => 'form-label']) }}
            {{ Form::text('bill_visibility', $data->bill_visibility, ['class' => 'form-control font-style', '']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('bill_cron_status', __('bill_cron_status'), ['class' => 'form-label']) }}
            {{ Form::text('bill_cron_status', $data->bill_cron_status, ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('bill_cron_date', __('bill_cron_date'), ['class' => 'form-label']) }}
            {{ Form::date('bill_cron_date', $data->bill_cron_date, ['class' => 'form-control font-style', '']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('plans', __('Plan'), ['class' => 'form-label']) }}
            {{ Form::select('plan_id', $plans, $data->plan_id, ['class' => 'form-control select ', '']) }}
        </div>

    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{ __('Cancel') }}" class="btn  btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{ __('Update') }}" class="btn  btn-primary">
</div>
{{ Form::close() }}
