    {{ Form::open(['url' => url('EG-Invoice/Codes/create-code-usage'), 'method' => 'post']) }}
    <div class="modal-body">

        <div class="row">
            <div class="form-group col-12">
                {{ Form::label('is_required', __('Code Type'), ['class' => 'form-label']) }}
                <select class="form-control" required name="is_required" disabled>
                    <option value="EGS">EGS</option>
                </select>
            </div>

            <input type="text" name="codeType" value="EGS" hidden>

            <div class="form-group col-12">
                {{ Form::label('is_required', __('Parent Code'), ['class' => 'form-label']) }}
                <select class="form-control select2-single" required name="parentCode" id="parentCode">
                    <option value="none">{{ __('Select Code') }}</option>
                    @foreach ($codes as $code)
                    <option value="{{ $code->code }}">{{ $code->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-12">
                {{ Form::label('name', __('Item Code'), ['class' => 'form-label']) }}
                {{ Form::text('itemCode', old('itemCode'), ['class' => 'form-control', 'placeholder' => __('Enter Item Code') , 'required']) }}
            </div>

            <div class="form-group col-12">
                {{ Form::label('name', __('Code Name'), ['class' => 'form-label']) }}
                {{ Form::text('codeName', old('codeName'), ['class' => 'form-control', 'placeholder' => __('Enter Code Name'), 'required']) }}
            </div>


            <div class="form-group col-12">
                {{ Form::label('name', __('Code Name ar '), ['class' => 'form-label']) }}
                {{ Form::text('codeNameAr', old('codeNameAr'), ['class' => 'form-control', 'placeholder' => __('Enter Code Name ar') , 'required']) }}
            </div>


            <div class="form-group col-12">
                {{ Form::label('name', __('Active From'), ['class' => 'form-label']) }}
                {{ Form::date('activeFrom', old('activeFrom'), ['class' => 'form-control', 'placeholder' => __('Enter Active From'), 'required']) }}
            </div>

            <div class="form-group col-12">
                {{ Form::label('name', __('Active To'), ['class' => 'form-label']) }}
                {{ Form::date('activeTo', old('activeTo'), ['class' => 'form-control', 'placeholder' => __('Enter Active To'), 'required']) }}
            </div>


            <div class="form-group col-12">
                {{ Form::label('name', __('description'), ['class' => 'form-label']) }}
                {{ Form::textarea('description', old('description'), ['class' => 'form-control', 'placeholder' => __('Enter description'), 'required']) }}
            </div>

            <div class="form-group col-12">
                {{ Form::label('name', __('description Ar'), ['class' => 'form-label']) }}
                {{ Form::textarea('descriptionAr', old('descriptionAr'), ['class' => 'form-control', 'placeholder' => __('Enter description Ar'), 'required']) }}
            </div>

            <div class="form-group col-12">
                {{ Form::label('name', __('Request Reason'), ['class' => 'form-label']) }}
                {{ Form::text('requestReason', old('requestReason'), ['class' => 'form-control', 'placeholder' => __('Enter Request Reason'), 'required']) }}
            </div>

        </div>
    </div>
    <div class="modal-footer">
        <input type="button" value="{{ __('Cancel') }}" class="btn  btn-light" data-bs-dismiss="modal">
        <input type="submit" value="{{ __('Create') }}" class="btn  btn-primary">
    </div>
    {{ Form::close() }}
