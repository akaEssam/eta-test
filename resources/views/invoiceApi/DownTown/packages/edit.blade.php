{{ Form::model($data, ['route' => ['packageDownTown.DownTown-Packages.update', $data->id], 'method' => 'PUT']) }}
<div class="modal-body">

    <div class="row">
        <div class="form-group col-md-12">
            {{ Form::label('name', __('Name'), ['class' => 'form-label']) }}
            {{ Form::text('name', $data->name, ['class' => 'form-control font-style', 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('name', __('Type'), ['class' => 'form-label']) }}
            {{ Form::text('type', $data->type, ['class' => 'form-control font-style', 'required' => 'required']) }}
        </div>

        @php
            $status = [__('In Active'), __('Active')];
         @endphp
        <div class="form-group col-md-12">
            {{ Form::label('status', __('Status'), ['class' => 'form-label']) }}
            {{ Form::select('active', $status,$data->active , ['class' => 'form-control select ', 'required' => 'required']) }}
        </div>

    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{ __('Cancel') }}" class="btn  btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{ __('Update') }}" class="btn  btn-primary">
</div>
{{ Form::close() }}
