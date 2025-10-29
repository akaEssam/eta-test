{{Form::model($branch,array('route' => array('branch.update', $branch->id), 'method' => 'PUT')) }}
<div class="modal-body">

    <div class="row">
        <div class="col-12">
            <div class="form-group">
                {{Form::label('name',__('Name'),['class'=>'form-label'])}}
                {{Form::text('name',null,array('class'=>'form-control','placeholder'=>__('Enter Branch Name')))}}
                @error('name')
                <span class="invalid-name" role="alert">
                    <strong class="text-danger">{{ $message }}</strong>
                </span>
                @enderror


                {{Form::label('name_ar',__('Name Ar'),['class'=>'form-label'])}}
                {{Form::text('name_ar',null,array('class'=>'form-control','placeholder'=>__('Enter Branch Name Ar')))}}
                @error('name_ar')
                <span class="invalid-name" role="alert">
                    <strong class="text-danger">{{ $message }}</strong>
                </span>
                @enderror

                {{Form::label('branch_manager',__('Branch Manager'),['class'=>'form-label'])}}
                <select name="branch_manager" id="branch_manager" class="form-control">
                    <option disabled selected>{{__('Select Employee')}}</option>
                    @foreach($employees as $employee)
                    <option value="{{$employee->employee_id}}" {{$branch->manager_id == $employee->employee_id?'selected':''}}>{{$employee->name}}</option>
                    @endforeach
                </select>
                @error('branch_manager')
                <span class="invalid-name" role="alert">
                    <strong class="text-danger">{{ $message }}</strong>
                </span>
                @enderror

                <label for="location_url" class="form-label">@lang('Branch Location')</label>
                <input type="text" name="location_url" id="location_url" value="{{$branch->location_url}}" class="form-control">
            </div>
        </div>

    </div>
</div>

<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn  btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Update')}}" class="btn  btn-primary">
</div>

{{Form::close()}}
