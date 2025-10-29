{{ Form::model($data, ['route' => ['e_invoice.subTax.update', $data->id], 'method' => 'PUT']) }}
<div class="modal-body">

    <div class="row">
        <div class="form-group col-md-12">
            {{ Form::label('title_en', __('Title En'), ['class' => 'form-label']) }}
            {{ Form::text('title_en', $data->title_en, ['class' => 'form-control font-style', 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('title_ar', __('Title Ar'), ['class' => 'form-label']) }}
            {{ Form::text('title_ar', $data->title_ar, ['class' => 'form-control font-style', 'required' => 'required']) }}
        </div>
    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{ __('Cancel') }}" class="btn  btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{ __('Update') }}" class="btn  btn-primary">
</div>
{{ Form::close() }}
