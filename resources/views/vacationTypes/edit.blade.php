 {{ Form::model($VacationTypes, ['route' => ['vacationTypes.update', $VacationTypes->id], 'method' => 'PUT' , 'enctype' => 'multipart/form-data']) }}
<div class="modal-body">

    <div class="row">

        <div class="form-group col-md-12">
            {{ Form::label('title', __('Title'), ['class' => 'form-label']) }}
            {{ Form::text('title', null, ['class' => 'form-control']) }}
        </div>

        <div class="form-group col-md-12">
            <div class="choose-files">
                <label for="avatar">
                    <div class=" bg-primary profile_update"> <i class="ti ti-upload px-1"></i>{{__('Choose file here')}}</div>
                    <input type="file" class="form-control file" name="icon" id="avatar" data-filename="profile_update">
                </label>
            </div>
        </div>

    </div>

</div>
<div class="modal-footer">
    <input type="button" value="{{ __('Cancel') }}" class="btn  btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{ __('Update') }}" class="btn  btn-primary">
</div>
{{ Form::close() }}


