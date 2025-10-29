{{ Form::model($discount, ['route' => ['Discount.update', $discount->id], 'method' => 'PUT']) }}
<div class="modal-body">
    <div class="row">

        <div class="form-group col-md-12">
            {{ Form::label('employee_id', __('Employee'), ['class' => 'form-label']) }}
            {{ Form::select('employee_id', $employees, $discount->employee_id, ['class' => 'form-control  select2', 'required' => 'required', 'disabled', 'placeholder' => __('Select Employee')]) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('days', __('Number of Days'), ['class' => 'form-label']) }}
            {{ Form::number('days', $discount->days, ['class' => 'form-control', 'required' => 'required']) }}
        </div>
        <div class="form-group col-md-12">
            {{ Form::label('description', __('Description'), ['class' => 'form-label']) }}
            {{ Form::textarea('title', $discount->title, ['class' => 'form-control', 'rows' => 3]) }}
        </div>

    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{ __('Cancel') }}" class="btn  btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{ __('Update') }}" class="btn  btn-primary">
</div>
{{ Form::close() }}
