{{ Form::open(['url' => 'customJournalSettings']) }}
<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-6">
            <div class="form-group">
            {{ Form::label('user_id', __('Employee'),['class'=>'form-label']) }}
            {{ Form::select('user_id',   $users,applyBranch(), array('class' => 'form-control select','required'=>'required'  )) }}
        </div>
    </div>
        @if(!(applyBranch()))
        <div class="form-group col-md-6">
             <div class="form-group">
                {{ Form::label('branch_id', __('Branch'),['class'=>'form-label']) }}
                {{ Form::select('branch_id',  $branches,null, array('class' => 'form-control select','required'=>'required' )) }}
            </div>
        </div>
        @else
        <div class="form-group col-md-6">
                <div class="form-group">
                {{ Form::label('branch_id', __('Branch'),['class'=>'form-label']) }}
                {{ Form::select('branch_id',   $branches,applyBranch(), array('class' => 'form-control select','required'=>'required' , 'disabled' => true )) }}
            </div>
        </div>
        <input type="hidden" value="{{applyBranch()}}" name="branch_id">
        @endif

        <div class="form-group col-md-6">
            {{ Form::label('from', __('From'), ['class' => 'form-label']) }}
            {{ Form::date('from', '', ['class' => 'form-control','required' => 'required']) }}
        </div>

        <div class="form-group col-md-6">
        {{ Form::label('count', __('Count of Days'), ['class' => 'form-label']) }}
        {{ Form::number('count', '', ['class' => 'form-control', 'required' => 'required']) }}
        </div>


    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{ __('Cancel') }}" class="btn btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{ __('Create') }}" class="btn  btn-primary">
</div>
{{ Form::close() }}

{{-- <script>
    $(document).ready(function() {
        $('input[name="from"]').datepicker({
            format: 'mm-yyyy',
            startDate: '05-2023',
            endDate: '05-2023'
        });
    });
</script> --}}
