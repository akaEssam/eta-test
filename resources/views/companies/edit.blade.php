{{ Form::model($company, ['route' => ['companies.update', $company->id], 'method' => 'PUT']) }}
<div class="modal-body">

  <div class="row">
    <div class="col-12">
      <div class="form-group">
        {{ Form::label('name_en', __('Name'), ['class' => 'form-label']) }}
        {{ Form::text('name_en', $company->name_en, ['class' => 'form-control', 'placeholder' => __('Enter Company Name')]) }}
        @error('name')
          <span class="invalid-name" role="alert">
            <strong class="text-danger">{{ $message }}</strong>
          </span>
        @enderror

        {{ Form::label('name_ar', __('Name Ar'), ['class' => 'form-label']) }}
        {{ Form::text('name_ar', $company->name_ar, ['class' => 'form-control', 'placeholder' => __('Enter Company Name Ar')]) }}
        @error('name_ar')
          <span class="invalid-name" role="alert">
            <strong class="text-danger">{{ $message }}</strong>
          </span>
        @enderror

      </div>
    </div>

  </div>
</div>

<div class="modal-footer">
  <input class="btn  btn-light" data-bs-dismiss="modal" type="button" value="{{ __('Cancel') }}">
  <input class="btn  btn-primary" type="submit" value="{{ __('Update') }}">
</div>

{{ Form::close() }}
