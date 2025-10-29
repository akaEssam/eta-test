{{ Form::open(['url' => 'Invoice-partially-included', 'method' => 'post']) }}
<div class="modal-body">

    <div class="row">
        <div class="col-12">
            <div class="form-group">
                {{ Form::label('percentage', __('Value'), ['class' => 'form-label']) }}
                {{ Form::number('percentage', null, ['class' => 'form-control', 'placeholder' => __('Enter Value')]) }}

            </div>
        </div>
        {{ Form::hidden('id', $id) }}
        {{ Form::hidden('module', $module) }}

    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{ __('Cancel') }}" class="btn btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{ __('Change') }}" class="btn  btn-primary">
</div>
{{ Form::close() }}
