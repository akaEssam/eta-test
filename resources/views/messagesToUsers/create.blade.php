{{ Form::open(['url' => 'messagesToUsers']) }}
<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-12">
            {{ Form::label('title', __('Title'), ['class' => 'form-label']) }}
            {{ Form::text('title', '', ['class' => 'form-control', 'required' => 'required']) }}
        </div>


        <div class="form-group col-md-12">
            {{ Form::label('content', __('Description'), ['class' => 'form-label']) }}
            {{ Form::textarea('content', '', ['class' => 'form-control', 'rows' => 3]) }}
        </div>

    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{ __('Cancel') }}" class="btn btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{ __('Create') }}" class="btn  btn-primary">
</div>
{{ Form::close() }}
