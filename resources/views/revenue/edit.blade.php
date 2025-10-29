{{ Form::model($revenue, ['route' => ['revenue.update', $revenue->id], 'method' => 'PUT', 'enctype' => 'multipart/form-data']) }}
<div class="modal-body">
  <div class="row">
    <div class="form-group  col-md-6">
      {{ Form::label('date', __('Date'), ['class' => 'form-label']) }}
      {{ Form::date('date', null, ['class' => 'form-control', 'required' => 'required']) }}
    </div>
    <div class="form-group  col-md-6">
      {{ Form::label('amount', __('Amount'), ['class' => 'form-label']) }}
      {{ Form::number('amount', null, ['class' => 'form-control', 'required' => 'required', 'step' => '0.01']) }}
    </div>
    <div class="form-group  col-md-6">
      {{ Form::label('account_id', __('Account'), ['class' => 'form-label']) }}
      {{ Form::select('account_id', $accounts, null, ['class' => 'form-control select', 'required' => 'required']) }}
    </div>
    <div class="form-group  col-md-6">
      {{ Form::label('customer_id', __('Customer'), ['class' => 'form-label']) }}
      {{ Form::select('customer_id', $customers, null, ['class' => 'form-control select', 'required' => 'required']) }}
    </div>
    <div class="form-group  col-md-12">
      {{ Form::label('description', __('Description'), ['class' => 'form-label']) }}
      {{ Form::textarea('description', null, ['class' => 'form-control', 'rows' => 3]) }}
    </div>
    <div class="form-group  col-md-6">
      {{ Form::label('category_id', __('Category'), ['class' => 'form-label']) }}
      {{ Form::select('category_id', $categories, null, ['class' => 'form-control select', 'required' => 'required']) }}
    </div>

    <div class="form-group  col-md-6">
      {{ Form::label('reference', __('Reference'), ['class' => 'form-label']) }}
      {{ Form::text('reference', null, ['class' => 'form-control']) }}

    </div>

    @if (!applyBranch())
      <div class="col-md-6">
        <div class="form-group">
          {{ Form::label('branch_id', __('Branch'), ['class' => 'form-label']) }}
          {{ Form::select('branch_id', $branches, null, ['class' => 'form-control select', 'required' => 'required']) }}
        </div>
      </div>
    @else
      <div class="col-md-6">
        <div class="form-group">
          {{ Form::label('branch_id', __('Branch'), ['class' => 'form-label']) }}
          {{ Form::select('branch_id', $branches, null, ['class' => 'form-control select', 'required' => 'required', 'disabled']) }}
        </div>
      </div>
      <input name="branch_id" type="hidden" value="{{ applyBranch() }}">
    @endif

    <div class="form-group col-md-6">

      {{ Form::label('add_receipt', __('Payment Receipt'), ['class' => 'col-form-label']) }}
      {{ Form::file('add_receipt', ['class' => 'form-control', 'id' => 'files']) }}
      <img class="mt-2" id="image"
        src="{{ asset(Storage::url('uploads/revenue')) . '/' . $revenue->add_receipt }}" style="width:25%;" />
    </div>

  </div>
</div>
<div class="modal-footer">
  <input class="btn  btn-light" data-bs-dismiss="modal" type="button" value="{{ __('Cancel') }}">
  <input class="btn  btn-primary" type="submit" value="{{ __('Update') }}">
</div>
{{ Form::close() }}

<script>
  document.getElementById('files').onchange = function() {
    var src = URL.createObjectURL(this.files[0])
    document.getElementById('image').src = src
  }
</script>
