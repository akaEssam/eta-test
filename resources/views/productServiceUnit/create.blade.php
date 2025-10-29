{{ Form::open(array('url' => 'product-unit')) }}
<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-12">
            {{ Form::label('name', __('Unit Name'),['class'=>'form-label']) }}
            {{ Form::text('name', '', array('class' => 'form-control','required'=>'required')) }}
            @error('name')
                <small class="invalid-name" role="alert">
                <strong class="text-danger">{{ $message }}</strong>
            </small>
            @enderror
        </div>

        @if (!applyBranch())
        <div class="form-group col-md-12">
            <div class="form-group">
                {{ Form::label('branch_id', __('Branch'), ['class' => 'form-label']) }}
                {{ Form::select('branch_id', $branches, null, ['class' => 'form-control select', 'required' => 'required']) }}
            </div>
        </div>
        @else
        <div class="form-group col-md-12">
            <div class="form-group">
                    {{ Form::label('branch_id', __('Branch'), ['class' => 'form-label']) }}
                    {{ Form::select('branch_id', $branches, applyBranch(), ['class' => 'form-control select', 'required' => 'required', 'disabled' => true]) }}
                </div>
            </div>
            <input type="hidden" value="{{ applyBranch() }}" name="branch_id">
        @endif
        @error('branch_id')
        <small class="invalid-name" role="alert">
        <strong class="text-danger">{{ $message }}</strong>
    </small>
    @enderror

    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn  btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Create')}}" class="btn  btn-primary">
</div>
{{ Form::close() }}
