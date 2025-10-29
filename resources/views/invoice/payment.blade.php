@php
  use App\Models\InvoicePayment;

  do {
      $uniqueId = mt_rand(100000000, 999999999);
  } while (InvoicePayment::where('reference', $uniqueId)->exists());
@endphp
{{ Form::open(['route' => ['invoice.payment', $invoice->id], 'method' => 'post', 'enctype' => 'multipart/form-data']) }}
<div class="modal-body">
  <input name="main_type" type="hidden" value="{{ request()->query('main_type', 1) }}">
  <div class="row">
    <div class="form-group  col-md-6">
      {{ Form::label('date', __('Date'), ['class' => 'form-label']) }}
      {{ Form::date('date', '', ['class' => 'form-control', 'required' => 'required']) }}
    </div>
    <div class="form-group  col-md-6">
      {{ Form::label('amount', __('Amount'), ['class' => 'form-label']) }}
      {{ Form::text('amount', $invoice->getDue(), ['class' => 'form-control', 'required' => 'required']) }}
    </div>
    <div class="form-group  col-md-6">
      {{ Form::label('account_id', __('Account'), ['class' => 'form-label']) }}
      {{ Form::select('account_id', $accounts, null, ['class' => 'form-control select', 'required' => 'required']) }}
    </div>

    <div class="form-group  col-md-6">
      {{ Form::label('reference', __('Reference'), ['class' => 'form-label']) }}
      {{ Form::text('reference', $uniqueId, ['class' => 'form-control', 'disabled' => true]) }}
    </div>
    {{ Form::hidden('reference', $uniqueId) }}

    <div class="form-group  col-md-12">
      {{ Form::label('description', __('Description'), ['class' => 'form-label']) }}
      {{ Form::textarea('description', '', ['class' => 'form-control', 'rows' => 3]) }}
    </div>

    <div class="col-md-6">
      {{ Form::label('add_receipt', __('Payment Receipt'), ['class' => 'form-label']) }}
      <div class="choose-file form-group">
        <label class="form-label" for="file">
          <input class="form-control" id="image" name="add_receipt" type="file">
        </label>
        <p class="upload_file"></p>

      </div>
    </div>

  </div>
  <div class="modal-footer">

    <input class="btn btn-light" data-bs-dismiss="modal" type="button" value="{{ __('Cancel') }}">
    <input class="btn  btn-primary" type="submit" value="{{ __('Add') }}">
  </div>

</div>
{{ Form::close() }}
