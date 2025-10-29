{{ Form::model($VacationGeneral, ['route' => ['vacationGeneral.update', $VacationGeneral->id], 'method' => 'PUT' , 'enctype' => 'multipart/form-data']) }}

<div class="modal-body">

    <div class="row">

        <div class="form-group col-md-6">
            {{ Form::label('title', __('Title'), ['class' => 'form-label']) }}
            {{ Form::text('title', null, ['class' => 'form-control']) }}
        </div>

        <div class="form-group col-md-6">
            {{ Form::label('Days', __('Days'), ['class' => 'form-label']) }}
            {{ Form::text('days', null, ['class' => 'form-control']) }}
        </div>

    </div>

</div>

<div class="modal-footer">
    <input type="button" value="{{ __('Cancel') }}" class="btn  btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{ __('Create') }}" class="btn  btn-primary">
</div>

{{ Form::close() }}
