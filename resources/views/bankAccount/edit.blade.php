{{ Form::model($bankAccount, ['route' => ['bank-account.update', $bankAccount->id], 'method' => 'PUT']) }}
<input name="main_type" type="hidden" value="{{ request()->query('main_type') }}">
<div class="modal-body">
  <div class="row">
    <div class="form-group col-md-6">
      {{ Form::label('holder_name', __('Bank Holder Name'), ['class' => 'form-label']) }}
      <div class="form-icon-user">
        <span><i class="ti ti-address-card"></i></span>
        {{ Form::text('holder_name', null, ['class' => 'form-control', 'required' => 'required']) }}
      </div>
    </div>
    <div class="form-group  col-md-6">
      {{ Form::label('bank_name', __('Bank Name'), ['class' => 'form-label']) }}
      <div class="form-icon-user">
        <span><i class="ti ti-university"></i></span>
        {{ Form::text('bank_name', null, ['class' => 'form-control', 'required' => 'required']) }}
      </div>
    </div>
    <div class="form-group  col-md-6">
      {{ Form::label('account_number', __('Account Number'), ['class' => 'form-label']) }}
      <div class="form-icon-user">
        <span><i class="ti ti-notes-medical"></i></span>
        {{ Form::text('account_number', null, ['class' => 'form-control', 'required' => 'required']) }}
      </div>
    </div>
    <div class="form-group  col-md-6">
      {{ Form::label('opening_balance', __('Opening Balance'), ['class' => 'form-label']) }}
      <div class="form-icon-user">
        <span><i class="ti ti-dollar-sign"></i></span>
        {{ Form::number('opening_balance', null, ['class' => 'form-control', 'required' => 'required', 'step' => '0.01']) }}
      </div>
    </div>
    <div class="form-group  col-md-12">
      {{ Form::label('contact_number', __('Contact Number'), ['class' => 'form-label']) }}
      <div class="form-icon-user">
        <span><i class="ti ti-mobile-alt"></i></span>
        {{ Form::text('contact_number', null, ['class' => 'form-control', 'required' => 'required']) }}
      </div>
    </div>
    <div class="form-group  col-md-12">
      {{ Form::label('bank_address', __('Bank Address'), ['class' => 'form-label']) }}
      {{ Form::textarea('bank_address', null, ['class' => 'form-control', 'rows' => 3, 'required' => 'required']) }}
    </div>

    @if (!applyBranch())
      <div class="form-group  col-md-12">
        <div class="form-group">
          {{ Form::label('branch_id', __('Branch'), ['class' => 'form-label']) }}
          {{ Form::select('branch_id', $branches, null, ['class' => 'form-control select', 'required' => 'required']) }}
        </div>
      </div>
    @else
      <div class="form-group  col-md-12">
        <div class="form-group">
          {{ Form::label('branch_id', __('Branch'), ['class' => 'form-label']) }}
          {{ Form::select('branch_id', $branches, applyBranch(), ['class' => 'form-control select', 'required' => 'required', 'disabled' => true]) }}
        </div>
      </div>
      <input name="branch_id" type="hidden" value="{{ applyBranch() }}">
    @endif

    @if (!$customFields->isEmpty())
      <div class="col-md-12">
        <div class="tab-pane fade show" id="tab-2" role="tabpanel">
          @include('customFields.formBuilder')
        </div>
      </div>
    @endif

  </div>
</div>
<div class="modal-footer">
  <input class="btn  btn-light" data-bs-dismiss="modal" type="button" value="{{ __('Cancel') }}">
  <input class="btn  btn-primary" type="submit" value="{{ __('Update') }}">
</div>
{{ Form::close() }}
