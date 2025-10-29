{{ Form::model($productService, ['route' => ['productservice.update', $productService->id], 'method' => 'PUT', 'enctype' => 'multipart/form-data']) }}
<div class="modal-body">
  <div class="row">
    <div class="col-md-6">
      <div class="form-group">
        {{ Form::label('name', __('Name'), ['class' => 'form-label']) }}<span class="text-danger">*</span>
        <div class="form-icon-user">
          {{ Form::text('name', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        {{ Form::label('sku', __('SKU'), ['class' => 'form-label']) }}<span class="text-danger">*</span>
        <div class="form-icon-user">
          {{ Form::text('sku', null, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
      </div>
    </div>
    <div class="form-group  col-md-12">
      {{ Form::label('description', __('Description'), ['class' => 'form-label']) }}
      {!! Form::textarea('description', null, ['class' => 'form-control', 'rows' => '2']) !!}
    </div>
    <div class="col-md-6">
      <div class="form-group">
        {{ Form::label('sale_price', __('Sale Price'), ['class' => 'form-label']) }}<span class="text-danger">*</span>
        <div class="form-icon-user">
          {{ Form::number('sale_price', null, ['class' => 'form-control', 'required' => 'required', 'step' => '0.01']) }}
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        {{ Form::label('purchase_price', __('Purchase Price'), ['class' => 'form-label']) }}<span
          class="text-danger">*</span>
        <div class="form-icon-user">
          {{ Form::number('purchase_price', null, ['class' => 'form-control', 'required' => 'required', 'step' => '0.01']) }}
        </div>
      </div>
    </div>

    <div class="form-group  col-md-6">
      {{ Form::label('tax_id', __('Tax'), ['class' => 'form-label']) }}
      {{ Form::select('tax_id[]', $tax, null, ['class' => 'form-control select2', 'id' => 'choices-multiple']) }}
    </div>

    <div class="form-group col-md-6">
      {{ Form::label('branch_id', __('Branch'), ['class' => 'form-label']) }}<span class="text-danger">*</span>
      {{ Form::select('branch_id', $branches, null, ['class' => 'form-control select', 'id' => 'branch_id', 'required' => 'required']) }}

      {{-- <div class=" text-xs">
                {{ __('Please add constant category. ') }}<a
                    href="{{ route('product-category.index') }}"><b>{{ __('Add Category') }}</b></a>
            </div> --}}
    </div>

    <div class="form-group  col-md-6">
      {{ Form::label('category_id', __('Category'), ['class' => 'form-label']) }}<span class="text-danger">*</span>
      {{ Form::select('category_id', $category, null, ['class' => 'form-control select', 'disable' => 'disable', 'required' => 'required']) }}
    </div>
    <div class="form-group col-md-6">
      {{ Form::label('sub_category_id', __('Sub Category'), ['class' => 'form-label']) }}<span
        class="text-danger">*</span>
      {{ Form::select('sub_category_id', $subCategories, null, ['class' => 'form-control select', 'id' => 'sub_category_id', 'required' => 'required']) }}

      {{-- <div class=" text-xs">
                {{__('Please add constant category. ')}}<a href="{{route('product-category.index')}}"><b>{{__('Add Category')}}</b></a>
            </div> --}}
    </div>
    <div class="form-group  col-md-6">
      {{ Form::label('unit_id', __('Unit'), ['class' => 'form-label']) }}<span class="text-danger">*</span>
      {{ Form::select('unit_id', $unit, null, ['class' => 'form-control select', 'required' => 'required']) }}
    </div>
    <div class="form-group col-md-6">
      {{ Form::label('quantity', __('Quantity'), ['class' => 'form-label']) }}<span class="text-danger">*</span>
      {{ Form::text('quantity', null, ['class' => 'form-control', 'required' => 'required']) }}
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <label class="d-block form-label">{{ __('Type') }}</label>
        <div class="row">
          <div class="col-md-6">
            <div class="form-check form-check-inline">
              <input @if ($productService->type == 'product') checked @endif class="form-check-input" id="customRadio5"
                name="type" onclick="hide_show(this)" type="radio" value="product">
              <label class="custom-control-label form-label" for="customRadio5">{{ __('Product') }}</label>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-check form-check-inline">
              <input @if ($productService->type == 'service') checked @endif class="form-check-input" id="customRadio6"
                name="type" onclick="hide_show(this)" type="radio" value="service">
              <label class="custom-control-label form-label" for="customRadio6">{{ __('Service') }}</label>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="form-group">
        {{ Form::label('tax_code', __('Tax Code'), ['class' => 'form-label']) }}<span class="text-danger">*</span>
        <div class="form-icon-user">
          {{ Form::text('tax_code', $productService->tax_code, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
      </div>
    </div>

    <div class="col-md-6 form-group">
      {{ Form::label('pro_image', __('Product Image'), ['class' => 'form-label']) }}
      <div class="choose-file ">
        <label class="form-label" for="pro_image">
          <input class="form-control" data-filename="pro_image_create" id="pro_image" name="pro_image" type="file">
          <img class="mt-3" id="image"
            src="@if ($productService->pro_image) {{ asset(Storage::url('uploads/pro_image/' . $productService->pro_image)) }}@else{{ asset(Storage::url('uploads/pro_image/user-2_1654779769.jpg')) }} @endif"
            width="100" />

        </label>
      </div>
    </div>

  </div>
  @if (!$customFields->isEmpty())
    <div class="col-md-6">
      <div class="tab-pane fade show" id="tab-2" role="tabpanel">
        @include('customFields.formBuilder')
      </div>
    </div>
  @endif
</div>
</div>
<div class="modal-footer">
  <input class="btn  btn-light" data-bs-dismiss="modal" type="button" value="{{ __('Cancel') }}">
  <input class="btn  btn-primary" type="submit" value="{{ __('Update') }}">
</div>
{{ Form::close() }}
<script>
  document.getElementById('pro_image').onchange = function() {
    var src = URL.createObjectURL(this.files[0])
    document.getElementById('image').src = src
  }
</script>

<script>
  $('#branch_id').click(function() {
    $.ajax({
      url: '{{ url('branchCategoryAjax') }}',
      type: "post",
      data: {
        'branch_id': $('#branch_id').val(),
        '_token': '{{ csrf_token() }}'
      },
      success: function(data) {
        var data = data.data;
        console.log(data);
        $.each(data, function(key, value) {
          var option = new Option(key, key);
          $(option).html(value);
          $("#category_id").append(option);
        });
      }
    });
  });

  $('#category_id').click(function() {
    $.ajax({
      url: '{{ url('subCategoryAjax') }}',
      type: "post",
      data: {
        'category_id': $('#category_id').val(),
        '_token': '{{ csrf_token() }}'
      },
      success: function(data) {
        var data = data.data;
        $.each(data, function(key, value) {
          var option = new Option(key, key);
          $(option).html(value);
          $("#sub_category_id").append(option);
        });
      }
    });
  });
</script>
