{{Form::open(array('url'=>'Employee-Permissions-Requests','method'=>'post'))}}
<div class="modal-body">

    <div class="row">

        <div class="form-group col-md-12">
            {{Form::label('occasion',__('Occasion'),['class'=>'form-label'])}}
            {{Form::text('occasion',null,array('class'=>'form-control'))}}
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-6">
            {{Form::label('date',__('Start Date'),['class'=>'form-label'])}}
            {{Form::date('date',null,array('class'=>'form-control '))}}
        </div>
        <div class="form-group col-md-6">
            {{Form::label('end_date',__('End Date'),['class'=>'form-label'])}}
            {{Form::date('end_date',null,array('class'=>'form-control '))}}
        </div>
    </div>

    <div class="row">
        <div class="form-group col-md-6">
            {{Form::label('hour_number',__('Hour Number'),['class'=>'form-label'])}}
            {{Form::number('hour_number',null,array('class'=>'form-control '))}}
        </div>
        <div class="form-group col-md-6">
            {{ Form::label('time', __('Time'), ['class' => 'form-label']) }}
            <div class="form-check">
                {{ Form::radio('time', 'am', true, ['class' => 'form-check-input']) }}
                {{ Form::label('am', __('AM'), ['class' => 'form-check-label']) }}
            </div>
            <div class="form-check">
                {{ Form::radio('time', 'pm', false, ['class' => 'form-check-input']) }}
                {{ Form::label('pm', __('PM'), ['class' => 'form-check-label']) }}
            </div>
        </div>
    </div>
</div>

<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn  btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Create')}}" class="btn  btn-primary">
</div>

{{Form::close()}}

