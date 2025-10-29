{{ Form::model($invoiceType, ['route' => ['invoice-types.update', $invoiceType->id], 'method' => 'PUT']) }}
<div class="modal-body">
  <div class="row">
    <div class="form-group col-md-6">
      {{ Form::label('name', __('Name'), ['class' => 'form-label']) }}
      {{ Form::text('name', $invoiceType->name, ['class' => 'form-control', 'required' => 'required']) }}
      @error('name')
        <small class="invalid-name" role="alert">
          <strong class="text-danger">{{ $message }}</strong>
        </small>
      @enderror
    </div>

    <div class="form-group  col-md-6">
      <div class="form-group">
        {{ Form::label('from_account', __('From Account'), ['class' => 'form-label']) }}
        {{ Form::select('from_account', $accounts, $invoiceType->from_account, ['class' => 'form-control select', 'required' => 'required']) }}
      </div>
      @error('from_account')
        <small class="invalid-rate" role="alert">
          <strong class="text-danger">{{ $message }}</strong>
        </small>
      @enderror
    </div>

    <div class="form-group  col-md-6">
      <div class="form-group">
        {{ Form::label('to_account', __('To Account'), ['class' => 'form-label']) }}
        {{ Form::select('to_account', $accounts, $invoiceType->to_account, ['class' => 'form-control select', 'required' => 'required']) }}
      </div>
      @error('to_account')
        <small class="invalid-rate" role="alert">
          <strong class="text-danger">{{ $message }}</strong>
        </small>
      @enderror
    </div>

  </div>
</div>
<div class="modal-footer">
  <input class="btn  btn-light" data-bs-dismiss="modal" type="button" value="{{ __('Cancel') }}">
  <input class="btn  btn-primary" type="submit" value="{{ __('Update') }}">
</div>
{{ Form::close() }}
