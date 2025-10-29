{{ Form::open(['url' => 'customer', 'method' => 'post']) }}
<div class="modal-body">
  <input name="main_type" type="hidden" value="{{ $mainType }}">
  <h6 class="sub-title">{{ __('Basic Info') }}</h6>
  <div class="row">
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <label class="form-label">{{ __('Customer Type') }}</label>
        <div class="form-icon-user">
          <select class="form-control" name="customer_type" required="required">
            <option value="0">{{ __('Choose Option') }}</option>
            <option value="B">{{ __('Business') }}</option>
            <option value="P">{{ __('Person') }}</option>
            <option value="F">{{ __('Foreigner') }}</option>
          </select>
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('name', __('Name'), ['class' => 'form-label']) }}
        <div class="form-icon-user">
          {{ Form::text('name', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('contact', __('Contact'), ['class' => 'form-label']) }}
        <div class="form-icon-user">
          {{ Form::text('contact', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('email', __('Email'), ['class' => 'form-label']) }}
        <div class="form-icon-user">
          {{ Form::text('email', null, ['class' => 'form-control']) }}
        </div>
      </div>
    </div>

    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('tax_number', __('Tax/ID Number'), ['class' => 'form-label']) }}
        <div class="form-icon-user">
          {{ Form::text('tax_number', null, ['class' => 'form-control']) }}
        </div>
      </div>
    </div>

    @if (!applyBranch())
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          {{ Form::label('branch_id', __('Branch'), ['class' => 'form-label']) }}
          {{ Form::select('branch_id', $branches, null, ['class' => 'form-control select', 'required' => 'required']) }}
        </div>
      </div>
    @else
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          {{ Form::label('branch_id', __('Branch'), ['class' => 'form-label']) }}
          {{ Form::select('branch_id', $branches, applyBranch(), ['class' => 'form-control select', 'required' => 'required', 'disabled' => true]) }}
        </div>
      </div>
      <input name="branch_id" type="hidden" value="{{ applyBranch() }}">
    @endif

    @if (!$customFields->isEmpty())
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="tab-pane fade show" id="tab-2" role="tabpanel">
          @include('customFields.formBuilder')
        </div>
      </div>
    @endif
  </div>

  <h6 class="sub-title">{{ __('Billing Address') }}</h6>
  <div class="row">
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('billing_name', __('Name'), ['class' => '', 'class' => 'form-label']) }}
        <div class="form-icon-user">
          {{ Form::text('billing_name', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('billing_country', __('Country'), ['class' => 'form-label']) }}
        <div class="form-icon-user">
          {{ Form::text('billing_country', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('billing_state', __('State'), ['class' => 'form-label']) }}
        <div class="form-icon-user">
          {{ Form::text('billing_state', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('billing_city', __('City'), ['class' => 'form-label']) }}
        <div class="form-icon-user">
          {{ Form::text('billing_city', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
      </div>
    </div>

    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('billing_phone', __('Phone'), ['class' => 'form-label']) }}
        <div class="form-icon-user">
          {{ Form::text('billing_phone', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('billing_zip', __('Zip Code'), ['class' => 'form-label']) }}
        <div class="form-icon-user">
          {{ Form::text('billing_zip', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('floor', __('Floor'), ['class' => 'form-label']) }}
        <div class="form-icon-user">
          {{ Form::text('billing_floor', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('landmark', __('Landmark'), ['class' => 'form-label']) }}
        <div class="form-icon-user">
          {{ Form::text('billing_landmark', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('placework', __('Placework'), ['class' => 'form-label']) }}
        <div class="form-icon-user">
          {{ Form::text('billing_placework', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
      </div>
    </div>
    <div class="col-md-12">
      <div class="form-group">
        {{ Form::label('additional_information', __('Additional Information'), ['class' => 'form-label']) }}
        <div class="input-group">
          {{ Form::textarea('billing_additional_information', null, ['class' => 'form-control', 'rows' => 3]) }}
        </div>
      </div>
    </div>
  </div>

  @if (App\Models\Utility::getValByName('shipping_display') == 'on')
    <div class="col-md-12 text-end">
      <input class="btn btn-primary" id="billing_data" type="button" value="{{ __('Shipping Same As Billing') }}">
    </div>
    <h6 class="sub-title">{{ __('Shipping Address') }}</h6>
    <div class="row">
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          {{ Form::label('shipping_name', __('Name'), ['class' => 'form-label']) }}
          <div class="form-icon-user">
            {{ Form::text('shipping_name', null, ['class' => 'form-control', 'required' => 'required']) }}
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          {{ Form::label('shipping_country', __('Country'), ['class' => 'form-label']) }}
          <div class="form-icon-user">
            {{ Form::text('shipping_country', null, ['class' => 'form-control', 'required' => 'required']) }}
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          {{ Form::label('shipping_state', __('State'), ['class' => 'form-label']) }}
          <div class="form-icon-user">
            {{ Form::text('shipping_state', null, ['class' => 'form-control', 'required' => 'required']) }}
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          {{ Form::label('shipping_city', __('City'), ['class' => 'form-label']) }}
          <div class="form-icon-user">
            {{ Form::text('shipping_city', null, ['class' => 'form-control', 'required' => 'required']) }}
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          {{ Form::label('shipping_phone', __('Phone'), ['class' => 'form-label']) }}
          <div class="form-icon-user">
            {{ Form::text('shipping_phone', null, ['class' => 'form-control', 'required' => 'required']) }}
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          {{ Form::label('shipping_zip', __('Zip Code'), ['class' => 'form-label']) }}
          <div class="form-icon-user">
            {{ Form::text('shipping_zip', null, ['class' => 'form-control', 'required' => 'required']) }}
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          {{ Form::label('shipping_floor', __('Floor'), ['class' => 'form-label']) }}
          <div class="form-icon-user">
            {{ Form::text('shipping_floor', null, ['class' => 'form-control', 'required' => 'required']) }}
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          {{ Form::label('shipping_landmark', __('Landmark'), ['class' => 'form-label']) }}
          <div class="form-icon-user">
            {{ Form::text('shipping_landmark', null, ['class' => 'form-control', 'required' => 'required']) }}
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          {{ Form::label('shipping_placework', __('Placework'), ['class' => 'form-label']) }}
          <div class="form-icon-user">
            {{ Form::text('shipping_placework', null, ['class' => 'form-control', 'required' => 'required']) }}
          </div>
        </div>
      </div>
      <div class="col-md-12">
        <div class="form-group">
          {{ Form::label('shipping_additional_informatio', __('Additional Information'), ['class' => 'form-label']) }}
          <label class="form-label" for="example2cols1Input"></label>
          <div class="input-group">
            {{ Form::textarea('shipping_additional_information', null, ['class' => 'form-control', 'rows' => 3]) }}
          </div>
        </div>
      </div>
    </div>
  @endif

</div>
<div class="modal-footer">
  <input class="btn btn-light" data-bs-dismiss="modal" type="button" value="{{ __('Cancel') }}">
  <input class="btn btn-primary" type="submit" value="{{ __('Create') }}">
</div>
{{ Form::close() }}
