{{ Form::open(['route' => 'packageDownTown.DownTown-Packages.store', 'method' => 'post']) }}

<div class="modal-body">

    <div class="row">
        <div class="form-group col-md-12">
            {{ Form::label('name', __('Name'), ['class' => 'form-label']) }}
            {{ Form::text('name', old('name'), ['class' => 'form-control font-style', 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('name', __('Type'), ['class' => 'form-label']) }}
            {{ Form::text('type', old('type'), ['class' => 'form-control font-style', 'required' => 'required']) }}
        </div>

        @php
            $status = [__('In Active'), __('Active')];
        @endphp
        <div class="form-group col-md-12">
            {{ Form::label('status', __('Status'), ['class' => 'form-label']) }}
            {{ Form::select('active', $status, old('active'), ['class' => 'form-control select ', 'required' => 'required']) }}
        </div>

    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{ __('Cancel') }}" class="btn  btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{ __('Save') }}" class="btn  btn-primary">
</div>
{{ Form::close() }}
