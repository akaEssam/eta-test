{{ Form::model($transfer, ['route' => ['bank-transfer.update', $transfer->id], 'method' => 'PUT']) }}
<div class="modal-body">
  <input name="main_type" type="hidden" value="{{ request()->query('main_type') }}">
  <div class="row">
    <div class="form-group  col-md-6">
      {{ Form::label('from_account', __('From Account'), ['class' => 'form-label']) }}
      {{ Form::select('from_account', $bankAccount, null, ['class' => 'form-control select', 'id' => 'choices-multiple', 'required' => 'required']) }}
    </div>
    <div class="form-group  col-md-6">
      {{ Form::label('to_account', __('To Account'), ['class' => 'form-label']) }}
      {{ Form::select('to_account', $bankAccount, null, ['class' => 'form-control select', 'id' => 'choices-multiple1', 'required' => 'required']) }}
    </div>
    <div class="form-group  col-md-6">
      {{ Form::label('amount', __('Amount'), ['class' => 'form-label']) }}
      {{ Form::number('amount', null, ['class' => 'form-control', 'required' => 'required', 'step' => '0.01']) }}
    </div>
    <div class="form-group  col-md-6">
      {{ Form::label('date', __('Date'), ['class' => 'form-label']) }}
      {{ Form::date('date', null, ['class' => 'form-control', 'required' => 'required']) }}
    </div>

    <div class="form-group  col-md-6">
      {{ Form::label('reference', __('Reference'), ['class' => 'form-label']) }}
      {{ Form::text('reference', null, ['class' => 'form-control']) }}
    </div>

    <div class="form-group  col-md-12">
      {{ Form::label('description', __('Description'), ['class' => 'form-label']) }}
      {{ Form::textarea('description', null, ['class' => 'form-control', 'rows' => 3]) }}
    </div>

  </div>
</div>
<div class="modal-footer">
  <input class="btn  btn-light" data-bs-dismiss="modal" type="button" value="{{ __('Cancel') }}">
  <input class="btn  btn-primary" type="submit" value="{{ __('Update') }}">
</div>
{{ Form::close() }}
