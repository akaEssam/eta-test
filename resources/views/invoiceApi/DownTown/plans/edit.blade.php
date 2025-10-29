{{ Form::model($data, ['route' => ['plansDownTown.DownTown-Plans.update', $data->id], 'method' => 'PUT']) }}
<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-12">
            {{ Form::label('name', __('Name'), ['class' => 'form-label']) }}
            {{ Form::text('name', $data->name, ['class' => 'form-control font-style', 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('price', __('Price'), ['class' => 'form-label']) }}
            {{ Form::number('price', $data->price, ['class' => 'form-control font-style', 'required' => 'required']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('duration', __('Duration'), ['class' => 'form-label']) }}
            {{ Form::text('duration', $data->duration, ['class' => 'form-control font-style', 'required' => 'required']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('duration_type', __('Duration Type'), ['class' => 'form-label']) }}
            {{ Form::text('duration_type', $data->duration_type, ['class' => 'form-control font-style', 'required' => 'required']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('Packages', __('Package'), ['class' => 'form-label']) }}
            {{ Form::select('package_id', $packages, $data->package_id, ['class' => 'form-control select ', 'required' => 'required']) }}
        </div>

    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{ __('Cancel') }}" class="btn  btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{ __('Update') }}" class="btn  btn-primary">
</div>
{{ Form::close() }}
