{{Form::model($customer,array('route' => array('einvoice.customer.update', $customer->id), 'method' => 'PUT')) }}
<div class="modal-body">
    <h6 class="sub-title">{{ __('Basic Info') }}</h6>
    <div class="row">
        <div class="col-lg-4 col-md-4 col-sm-6">
            <div class="form-group">
                <label class="form-label">{{ __('Customer Type') }}</label>
                <div class="form-icon-user">
                    <select name="client_type" class="form-control" required="required">
                    @foreach ($userType as $key => $value)
                    <option value="{{ $key }}" @if($key == $customer->client_type) selected @endif>{{ $value}}</option>                        
                    @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6">
            <div class="form-group">
                {{ Form::label('name', __('Name'), ['class' => 'form-label']) }}
                <div class="form-icon-user">
                    {{ Form::text('receiver_name', null, ['class' => 'form-control', 'required' => 'required']) }}
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6">
            <div class="form-group">
                {{ Form::label('identity_id', __('Identity Id'), ['class' => 'form-label']) }}
                <div class="form-icon-user">
                    {{ Form::number('identity_id', null, ['class' => 'form-control']) }}
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6">
            <div class="form-group">
                {{ Form::label('commercial_register', __('Commercial Register'), ['class' => 'form-label']) }}
                <div class="form-icon-user">
                    {{ Form::text('commercial_register', null, ['class' => 'form-control']) }}
                </div>
            </div>
        </div>

    </div>

    <h6 class="sub-title">{{ __('Billing Address') }}</h6>
    <div class="row">

        <div class="col-lg-4 col-md-4 col-sm-6">
            <div class="form-group">
                {{ Form::label('billing_city', __('City'), ['class' => 'form-label']) }}
                <div class="form-icon-user">
                    {{ Form::text('region_city', null, ['class' => 'form-control', 'required' => 'required']) }}
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6">
            <div class="form-group">
                {{ Form::label('street', __('street'), ['class' => 'form-label']) }}
                <div class="form-icon-user">
                    {{ Form::text('street', null, ['class' => 'form-control', 'required' => 'required']) }}
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6">
            <div class="form-group">
                {{ Form::label('floor', __('Floor'), ['class' => 'form-label']) }}
                <div class="form-icon-user">
                    {{ Form::text('floor', null, ['class' => 'form-control', 'required' => 'required']) }}
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6">
            <div class="form-group">
                {{ Form::label('room', __('Room'), ['class' => 'form-label']) }}
                <div class="form-icon-user">
                    {{ Form::text('room', null, ['class' => 'form-control', 'required' => 'required']) }}
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6">
            <div class="form-group">
                {{ Form::label('landmark', __('Landmark'), ['class' => 'form-label']) }}
                <div class="form-icon-user">
                    {{ Form::text('landmark', null, ['class' => 'form-control', 'required' => 'required']) }}
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6">
            <div class="form-group">
                {{ Form::label('building_number', __('Building Number'), ['class' => 'form-label']) }}
                <div class="form-icon-user">
                    {{ Form::text('building_number', null, ['class' => 'form-control', 'required' => 'required']) }}
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="form-group">
                {{ Form::label('additional_information', __('Additional Information'), ['class' => 'form-label']) }}
                <div class="input-group">
                    {{ Form::textarea('additionalInformation', null, ['class' => 'form-control', 'rows' => 3]) }}
                </div>
            </div>
        </div>
    </div>

</div>
<div class="modal-footer">
    <input type="button" value="{{ __('Cancel') }}" class="btn btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{ __('Create') }}" class="btn btn-primary">
</div>
{{ Form::close() }}
