

{{ Form::open(array('url' => 'investments')) }}
<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-12">
            {{ Form::label('name', __('Name'),['class'=>'form-label']) }}
             <input type="text" name="name" id="name" class="form-control" required>

            @error('name')
            <small class="invalid-name" role="alert">
                <strong class="text-danger">{{ $message }}</strong>
            </small>
            @enderror
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('price', __('Price'),['class'=>'form-label']) }}
            {{ Form::number('price', '', array('class' => 'form-control','required'=>'required','step'=>'0.01')) }}
            @error('rate')
            <small class="invalid-rate" role="alert">
                <strong class="text-danger">{{ $message }}</strong>
            </small>
            @enderror
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('date', __('Date'),['class'=>'form-label']) }}
            {{ Form::date('date', '', array('class' => 'form-control','required'=>'required','step'=>'0.01')) }}
            @error('date')
            <small class="invalid-rate" role="alert">
                <strong class="text-danger">{{ $message }}</strong>
            </small>
            @enderror
        </div>


        @if(!(applyBranch()))
        <div class="col-md-12">
            <div class="form-group">
                {{ Form::label('branch_id', __('Branch'),['class'=>'form-label']) }}
                {{ Form::select('branch_id',  $branches,null, array('class' => 'form-control select','required'=>'required' )) }}
            </div>
        </div>
        @else
        <div class="col-md-12">
            <div class="form-group">
                {{ Form::label('branch_id', __('Branch'),['class'=>'form-label']) }}
                {{ Form::select('branch_id',   $branches,applyBranch(), array('class' => 'form-control select','required'=>'required' , 'disabled' => true )) }}
            </div>
        </div>
        <input type="hidden" value="{{applyBranch()}}" name="branch_id">
        @endif


    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn  btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Create')}}" class="btn  btn-primary">
</div>
{{ Form::close() }}


