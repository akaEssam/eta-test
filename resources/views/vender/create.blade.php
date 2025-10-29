{{ Form::open(['url' => 'vender', 'method' => 'post']) }}
<div class="modal-body">
  <input name="main_type" type="hidden" value="{{ $mainType }}">
  <h6 class="sub-title">{{ __('Basic Info') }}</h6>
  <div class="row">
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('name', __('Name'), ['class' => 'form-label']) }}
        {{ Form::text('name', null, ['class' => 'form-control', 'required' => 'required']) }}

      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('contact', __('Contact'), ['class' => 'form-label']) }}
        {{ Form::text('contact', null, ['class' => 'form-control', 'required' => 'required']) }}

      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('email', __('Email'), ['class' => 'form-label']) }}
        {{ Form::text('email', null, ['class' => 'form-control', 'required' => 'required']) }}

      </div>
    </div>

    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('tax_number', __('Tax Number'), ['class' => 'form-label']) }}
        {{ Form::text('tax_number', null, ['class' => 'form-control']) }}

      </div>
    </div>

    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('file_number', __('File Number'), ['class' => 'form-label']) }}
        {{ Form::text('file_number', null, ['class' => 'form-control']) }}
      </div>
    </div>

    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('tax_office', __('Taxes Office'), ['class' => 'form-label']) }}
        {{ Form::text('tax_office', null, ['class' => 'form-control']) }}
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

    {{-- @if (!$customFields->isEmpty())
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="tab-pane fade show" id="tab-2" role="tabpanel">
          @include('customFields.formBuilder')
        </div>
      </div>
    @endif --}}
  </div>
  {{-- <h6 class="sub-title">{{ __('Billing Address') }}</h6> --}}
  <div class="row">
    {{-- <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('billing_name', __('Name'), ['class' => 'form-label']) }}
        {{ Form::text('billing_name', null, ['class' => 'form-control']) }}

      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('billing_country', __('Country'), ['class' => 'form-label']) }}
        {{ Form::text('billing_country', null, ['class' => 'form-control']) }}

      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('billing_state', __('State'), ['class' => 'form-label']) }}
        {{ Form::text('billing_state', null, ['class' => 'form-control']) }}

      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('billing_city', __('City'), ['class' => 'form-label']) }}
        {{ Form::text('billing_city', null, ['class' => 'form-control']) }}

      </div>
    </div>

    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('billing_phone', __('Phone'), ['class' => 'form-label']) }}
        {{ Form::text('billing_phone', null, ['class' => 'form-control']) }}

      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        {{ Form::label('billing_zip', __('Zip Code'), ['class' => 'form-label']) }}
        {{ Form::text('billing_zip', null, ['class' => 'form-control']) }}

      </div>
    </div> --}}
    <div class="col-md-12">
      <div class="form-group">
        {{ Form::label('billing_address', __('Address'), ['class' => 'form-label']) }}
        {{ Form::textarea('billing_address', null, ['class' => 'form-control', 'rows' => 3]) }}
      </div>
    </div>
  </div>
  {{-- 
  @if (App\Models\Utility::getValByName('shipping_display') == 'on')
    <div class="col-md-12 text-end">
      <input type="button" id="billing_data" value="{{ __('Shipping Same As Billing') }}" class="btn btn-primary">
    </div>
    <h6 class="sub-title">{{ __('Shipping Address') }}</h6>
    <div class="row">
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          {{ Form::label('shipping_name', __('Name'), ['class' => 'form-label']) }}
          {{ Form::text('shipping_name', null, ['class' => 'form-control']) }}

        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          {{ Form::label('shipping_country', __('Country'), ['class' => 'form-label']) }}
          {{ Form::text('shipping_country', null, ['class' => 'form-control']) }}

        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          {{ Form::label('shipping_state', __('State'), ['class' => 'form-label']) }}
          {{ Form::text('shipping_state', null, ['class' => 'form-control']) }}

        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          {{ Form::label('shipping_city', __('City'), ['class' => 'form-label']) }}
          {{ Form::text('shipping_city', null, ['class' => 'form-control']) }}

        </div>
      </div>

      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          {{ Form::label('shipping_phone', __('Phone'), ['class' => 'form-label']) }}
          {{ Form::text('shipping_phone', null, ['class' => 'form-control']) }}

        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          {{ Form::label('shipping_zip', __('Zip Code'), ['class' => 'form-label']) }}
          {{ Form::text('shipping_zip', null, ['class' => 'form-control']) }}

        </div>
      </div>
      <div class="col-md-12">
        <div class="form-group">
          {{ Form::label('shipping_address', __('Address'), ['class' => 'form-label']) }}
          {{ Form::textarea('shipping_address', null, ['class' => 'form-control', 'rows' => 3]) }}
        </div>
      </div>
    </div>
  @endif --}}

</div>
<div class="modal-footer">
  <input class="btn btn-light" data-bs-dismiss="modal" type="button" value="{{ __('Cancel') }}">
  <input class="btn btn-primary" type="submit" value="{{ __('Create') }}">
</div>
{{ Form::close() }}
