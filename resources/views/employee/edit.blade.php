@extends('layouts.admin')
@section('page-title')
  {{ __('Edit Employee') }}
@endsection
@section('breadcrumb')
  <li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
  </li>
  <li class="breadcrumb-item"><a href="{{ route('employee.index') }}">{{ __('Employee') }}</a></li>
  <li class="breadcrumb-item">{{ $employeesId }}</li>
@endsection

@section('content')
  <div class="row">
    <div class="col-12">
      {{ Form::model($employee, ['route' => ['employee.update', $employee->id], 'method' => 'PUT', 'enctype' => 'multipart/form-data']) }}
      @csrf
    </div>
  </div>
  <div class="row">
    <div class="col-md-6 ">
      <div class="card emp_details">
        <div class="card-header">
          <h6 class="mb-0">{{ __('Personal Detail') }}</h6>
        </div>
        <div class="card-body employee-detail-edit-body">

          <div class="row">
            <div class="form-group col-md-6">
              {!! Form::label('name', __('Name'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
              {!! Form::text('name', null, ['class' => 'form-control', 'required' => 'required']) !!}
            </div>
            <div class="form-group col-md-6">
              {!! Form::label('name_ar', __('Name'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
              {!! Form::text('name_ar', $employee->name_ar, ['class' => 'form-control', 'required' => 'required']) !!}
            </div>
            <div class="form-group col-md-6">
              {!! Form::label('change_password', __('Change password?'), ['class' => 'form-label']) !!}
              <input class="form-checkbox" id="changePassword" type="checkbox">
            </div>
            <div class="form-group col-md-6" id="passwordBox">
              {!! Form::label('password', __('Password'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
              {!! Form::password('password', ['class' => 'form-control', 'required' => 'required']) !!}
            </div>
            <div class="form-group col-md-6">
              {!! Form::label('phone', __('Phone'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
              {!! Form::number('phone', null, ['class' => 'form-control']) !!}
            </div>
            <div class="form-group col-md-6">

              {!! Form::label('dob', __('Date of Birth'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
              {!! Form::date('dob', null, ['class' => 'form-control']) !!}

            </div>

            <div class="col-md-6">
              <div class="form-group">
                {!! Form::label('identity', __('ID'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
                {!! Form::text('identity', $employee->identity, ['class' => 'form-control']) !!}
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                {!! Form::label('position', __('Position'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
                {!! Form::text('position', $employee->position, ['class' => 'form-control']) !!}
              </div>
            </div>

            <div class="form-group col-md-6">
              {!! Form::label('religion', __('Religion'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
              <div class="d-flex radio-check mt-2">
                <select class="form-control" id="religion" name="religion">
                  <option disabled selected>{{ __('select') }}</option>
                  <option {{ $employee->religion == 'Muslim' ? 'selected' : '' }} value="Muslim">{{ __('Muslim') }}
                  </option>
                  <option {{ $employee->religion == 'Christian' ? 'selected' : '' }} value="Christian">
                    {{ __('Christian') }}</option>
                </select>
              </div>
            </div>

            <div class="form-group col-md-6">
              {!! Form::label('gender', __('Gender'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
              <div class="d-flex radio-check mt-2">
                <div class="form-check form-check-inline form-group">
                  <input {{ $employee->gender == 'Male' ? 'checked' : '' }} class="form-check-input" id="g_male"
                    name="gender" type="radio" value="Male">
                  <label class="form-check-label" for="g_male">{{ __('Male') }}</label>
                </div>
                <div class="form-check form-check-inline form-group">
                  <input {{ $employee->gender == 'Female' ? 'checked' : '' }} class="form-check-input" id="g_female"
                    name="gender" type="radio" value="Female">
                  <label class="form-check-label" for="g_female">{{ __('Female') }}</label>
                </div>
              </div>
            </div>
          </div>
          <div class="form-group">
            {!! Form::label('address', __('Address'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
            {!! Form::textarea('address', null, ['class' => 'form-control', 'rows' => 2]) !!}
          </div>
          @if (\Auth::user()->type == 'employee')
            {!! Form::submit('Update', ['class' => 'btn-create btn-xs badge-blue radius-10px float-right']) !!}
          @endif
        </div>
      </div>
    </div>
    @if (\Auth::user()->type != 'employee')
      <div class="col-md-6 ">
        <div class="card emp_details">
          <div class="card-header">
            <h6 class="mb-0">{{ __('Company Detail') }}</h6>
          </div>
          <div class="card-body employee-detail-edit-body">
            <div class="row">
              @csrf
              <div class="form-group col-md-12">
                {!! Form::label('employee_id', __('Employee ID'), ['class' => 'form-label']) !!}
                {!! Form::text('employee_id', $employeesId, ['class' => 'form-control', 'disabled' => 'disabled']) !!}
              </div>

              @php
                $disabled = '';
                if (Auth::user()->type == 'Team Leader' || $type[0] == 'Team Leader') {
                    $disabled = 'disabled';
                }
              @endphp

              <div class="form-group col-md-6">
                {{ Form::label('branch_id', __('Branch'), ['class' => 'form-label']) }}
                {{ Form::select('branch_id', $branches, null, ['class' => 'form-control select', 'required' => 'required', $disabled, 'id' => 'branch_id']) }}
              </div>
              <div class="form-group col-md-6">
                {{ Form::label('department_id', __('Department'), ['class' => 'form-label']) }}
                <select {{ $disabled }} class=" select form-control" id="department_id" name="department_id">
                  {{--                                    <option value="">{{__('Select any Department')}}</option> --}}
                  @foreach ($departmentData as $key => $val)
                    <option {{ $key == $employee->department_id ? 'selected' : '' }} value="{{ $key }}">
                      {{ $val }}
                    </option>
                  @endforeach
                </select>

              </div>

              <div class="form-group col-md-6">
                {{ Form::label('report_to', __('Report To'), ['class' => 'form-label']) }}
                {{-- {{ Form::select('report_to', $employees, null, ['class' => 'form-control', 'id' => 'report_to', 'required' => 'required', 'placeholder' => __('Report To')]) }} --}}
                <select class="form-control" id="report_to" name="report_to">
                  <option disabled selected>@lang('Select Employee')</option>
                  @foreach ($employees as $employeeData)
                    <option {{ $employeeData->id == $employee->report_to ? 'selected' : '' }}
                      value="{{ $employeeData->id }}">{{ $employeeData->name }}
                    </option>
                  @endforeach
                </select>
              </div>

              {{-- @if (array_shift($type) !== 'Team Leader')
                            <div class="form-group col-md-6">
                                {{ Form::label('leat_to', __('Leader'), ['class' => 'form-label']) }}
                                {{-- {{ Form::select('leader_id', [],null, array('class' => 'form-control  select2','id'=>'leader_id','required'=>'required')) }} --}}
              {{-- <select class=" select form-control" id="leader_id" name="lead_by" {{ $disabled }}>
                                    @foreach ($leaders as $key => $val)
                                        <option value="{{ $key }}" {{ $key == $employee->lead_by ? 'selected' : '' }}>
                                            {{ $val }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif --}}

              {{-- <div class="form-group col-md-6">
                                {{ Form::label('designation_id', __('Designation'), ['class' => 'form-label']) }}
                                <select class="select form-control " id="designation_id" name="designation_id"></select>

                            </div> --}}
              <div class="form-group col-md-6">
                {{ Form::label('salary', __('Salary'), ['class' => 'form-label']) }}
                {!! Form::number('salary', $employee->salary ? $employee->salary : '', ['class' => 'form-control']) !!}
              </div>
              <div class="form-group col-md-6">
                {!! Form::label('company_doj', __('Company Date Of Joining'), ['class' => 'form-label']) !!}
                {!! Form::date('company_doj', null, ['class' => 'form-control ', 'required' => 'required']) !!}
              </div>

              @php
                $has_commission = $employee->has_commission == 1 ? true : false;
                $style = 'none';
                if ($has_commission) {
                    $style = 'block';
                }

                $is_top_management = $employee->is_top_management == 1 ? true : false;
              @endphp

              <div class="form-group col-md-6">
                {!! Form::label('has_commission', __('Has Commission?'), ['class' => 'form-label']) !!}
                {!! Form::checkbox('has_commission', '', $has_commission, [
                    'id' => 'has_commission',
                    'class' => 'has_commission',
                ]) !!}
              </div>

              <div class="form-group col-md-6">
                {!! Form::label('is_top_management', __('Is top management?'), ['class' => 'form-label']) !!}
                {!! Form::checkbox('is_top_management', 1, $employee->is_top_management == 1 ? true : false, [
                    'id' => 'is_top_management',
                    'class' => 'is_top_management',
                ]) !!}
              </div>

              <div class="form-group col-md-12 commission_value" style="display: {{ $style }}">
                {!! Form::label('commission_value', __('Commission Value'), ['class' => 'form-label']) !!}
                {!! Form::number('commission_value', null, ['class' => 'form-control ']) !!}
              </div>

            </div>
          </div>
        </div>
      </div>
    @else
      <div class="col-md-6 ">
        <div class="employee-detail-wrap ">
          <div class="card emp_details">
            <div class="card-header">
              <h6 class="mb-0">{{ __('Company Detail') }}</h6>
            </div>
            <div class="card-body employee-detail-edit-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="info">
                    <strong>{{ __('Branch') }}</strong>
                    <span>{{ !empty($employee->branch) ? $employee->branch->name : '' }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info font-style">
                    <strong>{{ __('Department') }}</strong>
                    <span>{{ !empty($employee->department) ? $employee->department->name : '' }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info font-style">
                    <strong>{{ __('Designation') }}</strong>
                    <span>{{ !empty($employee->designation) ? $employee->designation->name : '' }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info">
                    <strong>{{ __('Date Of Joining') }}</strong>
                    <span>{{ \Auth::user()->dateFormat($employee->company_doj) }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endif
  </div>
  @if (\Auth::user()->type != 'employee')
    <div class="row">
      <div class="col-md-6 ">
        <div class="card emp_details">
          <div class="card-header">
            <h6 class="mb-0">{{ __('Document') }}</h6>
          </div>
          <div class="card-body employee-detail-edit-body">
            @php
              $employeedoc = $employee->documents()->pluck('document_value', __('document_id'));
            @endphp

            @foreach ($documents as $key => $document)
              <div class="row">
                <div class="form-group col-12">
                  <div class="float-left col-4">
                    <label class="float-left pt-1 form-label" for="document">{{ $document->name }}
                      @if ($document->is_required == 1)
                        <span class="text-danger">*</span>
                      @endif
                    </label>
                  </div>
                  <div class="float-right col-4">
                    <input id="" name="emp_doc_id[{{ $document->id }}]" type="hidden"
                      value="{{ $document->id }}">
                    <div class="choose-file form-group">
                      <label for="document[{{ $document->id }}]">
                        <input @if ($document->is_required == 1 && empty($employeedoc[$document->id])) required @endif
                          class="form-control @if (!empty($employeedoc[$document->id])) float-left @endif @error('document') is-invalid @enderror border-0"
                          data-filename="{{ $document->id . '_filename' }}" name="document[{{ $document->id }}]"
                          onchange="document.getElementById('{{ 'blah' . $key }}').src = window.URL.createObjectURL(this.files[0])"
                          type="file">
                      </label>
                      <p class="{{ $document->id . '_filename' }}"></p>

                      @php
                        $logo = \App\Models\Utility::get_file('uploads/document/');
                      @endphp

                      {{--                                            <img id="{{'blah'.$key}}" src=""  width="25%" /> --}}
                      <img id="{{ 'blah' . $key }}"
                        src="{{ isset($employeedoc[$document->id]) && !empty($employeedoc[$document->id]) ? $logo . '/' . $employeedoc[$document->id] : '' }}"
                        width="25%" />

                    </div>

                    {{--                                        @if (!empty($employeedoc[$document->id])) --}}
                    {{--                                            <br> <span class="text-xs"><a href="{{ (!empty($employeedoc[$document->id])?asset(Storage::url('uploads/document')).'/'.$employeedoc[$document->id]:'') }}" target="_blank">{{ (!empty($employeedoc[$document->id])?$employeedoc[$document->id]:'') }}</a> --}}
                    {{--                                                    </span> --}}
                    {{--                                        @endif --}}
                  </div>

                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card emp_details">
          <div class="card-header">
            <h6 class="mb-0">{{ __('Bank Account Detail') }}</h6>
          </div>
          <div class="card-body employee-detail-edit-body">
            <div class="row">
              <div class="form-group col-md-6">
                {!! Form::label('account_holder_name', __('Account Holder Name'), ['class' => 'form-label']) !!}
                {!! Form::text('account_holder_name', null, ['class' => 'form-control']) !!}

              </div>
              <div class="form-group col-md-6">
                {!! Form::label('account_number', __('Account Number'), ['class' => 'form-label']) !!}
                {!! Form::number('account_number', null, ['class' => 'form-control']) !!}

              </div>
              <div class="form-group col-md-6">
                {!! Form::label('bank_name', __('Bank Name'), ['class' => 'form-label']) !!}
                {!! Form::text('bank_name', null, ['class' => 'form-control']) !!}

              </div>
              <div class="form-group col-md-6">
                {!! Form::label('bank_identifier_code', __('Bank Identifier Code'), ['class' => 'form-label']) !!}
                {!! Form::text('bank_identifier_code', null, ['class' => 'form-control']) !!}
              </div>
              <div class="form-group col-md-6">
                {!! Form::label('branch_location', __('Branch Location'), ['class' => 'form-label']) !!}
                {!! Form::text('branch_location', null, ['class' => 'form-control']) !!}
              </div>
              <div class="form-group col-md-6">
                {!! Form::label('tax_payer_id', __('Tax Payer Id'), ['class' => 'form-label']) !!}
                {!! Form::text('tax_payer_id', null, ['class' => 'form-control']) !!}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  @else
    <div class="row">
      <div class="col-md-6 ">
        <div class="employee-detail-wrap">
          <div class="card emp_details">
            <div class="card-header">
              <h6 class="mb-0">{{ __('Document Detail') }}</h6>
            </div>
            <div class="card-body employee-detail-edit-body">
              <div class="row">
                @php
                  $employeedoc = $employee->documents()->pluck('document_value', __('document_id'));
                @endphp
                @foreach ($documents as $key => $document)
                  <div class="col-md-12">
                    <div class="info">
                      <strong>{{ $document->name }}</strong>
                      <span><a
                          href="{{ !empty($employeedoc[$document->id]) ? asset(Storage::url('uploads/document')) . '/' . $employeedoc[$document->id] : '' }}"
                          target="_blank">{{ !empty($employeedoc[$document->id]) ? $employeedoc[$document->id] : '' }}</a></span>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6 ">
        <div class="employee-detail-wrap">
          <div class="card emp_details">
            <div class="card-header">
              <h6 class="mb-0">{{ __('Bank Account Detail') }}</h6>
            </div>
            <div class="card-body employee-detail-edit-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="info">
                    <strong>{{ __('Account Holder Name') }}</strong>
                    <span>{{ $employee->account_holder_name }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info font-style">
                    <strong>{{ __('Account Number') }}</strong>
                    <span>{{ $employee->account_number }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info font-style">
                    <strong>{{ __('Bank Name') }}</strong>
                    <span>{{ $employee->bank_name }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info">
                    <strong>{{ __('Bank Identifier Code') }}</strong>
                    <span>{{ $employee->bank_identifier_code }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info">
                    <strong>{{ __('Branch Location') }}</strong>
                    <span>{{ $employee->branch_location }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info">
                    <strong>{{ __('Tax Payer Id') }}</strong>
                    <span>{{ $employee->tax_payer_id }}</span>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  @endif

  {{-- <div class="row">
    <div class="col-md-12">
      <div class="card card-fluid">
        <div class="card-header">
          <h6 class="mb-0">{{ __('Work Times') }}</h6>
        </div>
        <div class="card-body employee-detail-create-body">

          @php
            $workType = in_array($employee->work_type, [0, 1]) ? true : false;
            $disable = 'disabled';
            if ($workType) {
                $disable = null;
            }
          @endphp
          <div class="row ">
            <div class="form-group col-md-3">
              {!! Form::label('Fixed Shifts', '', ['class' => 'form-label']) !!}
              {!! Form::checkbox('days_all', '', $workType, ['id' => 'days_all', 'class' => 'days_all']) !!}
            </div>

            <div id="time_all" style="display: @if (!$workType) none @endif">
              <div class="form-group col-md-3">
                {!! Form::label('From', 'From', ['class' => 'form-label']) !!}
                {!! Form::time('from_all', $employee->from, [
                    'class' => 'form-control ',
                    'required' => 'required',
                    'id' => 'from_all',
                    $disable,
                ]) !!}
              </div>
              <div class="form-group col-md-3">
                {!! Form::label('To', 'To', ['class' => 'form-label']) !!}
                {!! Form::time('to_all', $employee->to, [
                    'class' => 'form-control ',
                    'required' => 'required',
                    'id' => 'to_all',
                    $disable,
                ]) !!}
              </div>
            </div>
          </div>
          <hr>

          <div id="various_days" style="display: @if ($workType) none @endif">
            @php
              $employee->to = null;
              $employee->from = null;
              $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            @endphp

            @foreach ($days as $key => $day)
              @php
                $shiftData = serachMultiArray($day, $shifts);
                $check = false;
                $disabled = 'disabled';
                $from = null;
                $to = null;
                if (count($shiftData)) {
                    $shiftData = array_shift($shiftData);
                    $check = true;
                    $from = $shiftData['from'];
                    $to = $shiftData['to'];
                    $disabled = null;
                }
              @endphp
              <div class="row">
                <div class="form-group col-md-3">
                  {!! Form::label('day', $day, ['class' => 'form-label']) !!}
                  {!! Form::checkbox('days[]', $day, $check, ['id' => $day . 'day', 'class' => 'day']) !!}
                </div>
                <div class="form-group col-md-3">
                  {!! Form::label('From', 'From', ['class' => 'form-label']) !!}
                  {!! Form::time('from[]', $from, [
                      'class' => 'form-control ',
                      'required' => 'required',
                      'id' => $day . 'from',
                      $disabled,
                  ]) !!}
                </div>
                <div class="form-group col-md-3">
                  {!! Form::label('To', 'To', ['class' => 'form-label']) !!}
                  {!! Form::time('to[]', $to, [
                      'class' => 'form-control ',
                      'required' => 'required',
                      'id' => $day . 'to',
                      $disabled,
                  ]) !!}
                </div>
              </div>
            @endforeach

          </div>

        </div>
      </div>
    </div>
  </div> --}}

  <div class="row">
    <div class="col-md-12">
      <div class="card card-fluid">
        <div class="card-header">
          <h6 class="mb-0">{{ __('Work Times') }}</h6>
        </div>
        <div class="card-body employee-detail-create-body">

          @php
            $workType = false;
            $shifts = [];
            $disable = 'disabled';
            if ($workType) {
                $disable = null;
            }
          @endphp
          <div class="row ">
            {{-- <div class="form-group col-md-3">
              {!! Form::label('Fixed Shifts', '', ['class' => 'form-label']) !!}
              {!! Form::checkbox('days_all', '', $workType, ['id' => 'days_all', 'class' => 'days_all']) !!}
            </div> --}}

            {{-- <div id="time_all" style="display: @if (!$workType) none @endif">
              <div class="form-group col-md-3">
                {!! Form::label('From', 'From', ['class' => 'form-label']) !!}
                {!! Form::time('from_all', null, [
                    'class' => 'form-control ',
                    'required' => 'required',
                    'id' => 'from_all',
                    $disable,
                ]) !!}
              </div>
              <div class="form-group col-md-3">
                {!! Form::label('To', 'To', ['class' => 'form-label']) !!}
                {!! Form::time('to_all', null, [
                    'class' => 'form-control ',
                    'required' => 'required',
                    'id' => 'to_all',
                    $disable,
                ]) !!}
              </div>
            </div> --}}
            <div class="form-group col-md-3">
              {!! Form::label(__('Full Time'), '', ['class' => 'form-label']) !!}
              {!! Form::radio('is_full', '1', $employee->is_full == 1 ? true : false, ['id' => 'fulltime']) !!}
            </div>

            <div class="form-group col-md-3">
              {!! Form::label(__('Part Time'), '', ['class' => 'form-label']) !!}
              {!! Form::radio('is_full', '0', $employee->is_full == 0 ? true : false, ['id' => 'parttime']) !!}
            </div>

            <div class="row" id="parttimebox">

              <div class="form-group col-md-3">
                {!! Form::label(__('Days'), '', ['class' => 'form-label']) !!}
                {!! Form::radio('parttimetype', '1', $employee->parttimetype == 1 ? true : false, ['id' => 'parttimetype1']) !!}

              </div>

              <div class="form-group col-md-3">
                {!! Form::label(__('Hours'), '', ['class' => 'form-label']) !!}
                {!! Form::radio('parttimetype', '2', $employee->parttimetype == 2 ? true : false, ['id' => 'parttimetype2']) !!}

              </div>

              <div class="form-group col-md-3">
                {!! Form::number(
                    'parttimevalue',
                    $employee->is_full == 0 && $employee->parttimetype > 0 ? $employee->parttimevalue : 0,
                ) !!}
              </div>
            </div>
          </div>
          <hr>

          {{-- <div id="various_days" style="display: @if ($workType) none @endif">
            @php
              //    $employee->to = null;
              //    $employee->from = null;
              $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            @endphp

            @foreach ($days as $key => $day)
              @php
                $shiftData = serachMultiArray($day, $shifts);
                $check = false;
                $disabled = 'disabled';
                $from = null;
                $to = null;
                // if(count($shiftData)){
                //      $shiftData = array_shift($shiftData);
                //     $check = true;
                //     $from = $shiftData['from'];
                //     $to = $shiftData['to'];
                //     $disabled = null;
                //  }
              @endphp
              <div class="row">
                <div class="form-group col-md-3">
                  {!! Form::label('day', $day, ['class' => 'form-label']) !!}
                  {!! Form::checkbox('days[]', $day, $check, ['id' => $day . 'day', 'class' => 'day']) !!}
                </div>
                <div class="form-group col-md-3">
                  {!! Form::label('From', 'From', ['class' => 'form-label']) !!}
                  {!! Form::time('from[]', $from, [
                      'class' => 'form-control from',
                      'required' => 'required',
                      'id' => $day . 'from',
                      $disabled,
                  ]) !!}
                </div>
                <div class="form-group col-md-3">
                  {!! Form::label('To', 'To', ['class' => 'form-label']) !!}
                  {!! Form::time('to[]', $to, [
                      'class' => 'form-control to',
                      'required' => 'required',
                      'id' => $day . 'to',
                      $disabled,
                  ]) !!}
                </div>
              </div>
            @endforeach

          </div> --}}

        </div>
      </div>
    </div>
  </div>

  @if (\Auth::user()->type != 'employee')
    <div class="row">
      <div class="col-12">
        <input class="btn btn-primary float-end" type="submit" value="{{ __('Update') }}">
      </div>
    </div>
  @endif
  <div class="row">
    <div class="col-12">
      {!! Form::close() !!}
    </div>
  </div>
@endsection

@push('script-page')
  <script type="text/javascript">
    $(document).ready(function() {
      @if ($employee->is_full == 1)
        $("#parttimebox").hide();
      @elseif ($employee->is_full == 0 && $employee->parttimetype > 0)
        $("#parttimebox").show();
      @endif
    });

    $("#passwordBox").hide();
    $("#changePassword").click(function() {
      if ($("#changePassword").is(':checked')) {
        $("#passwordBox").show();
      } else {
        $("#passwordBox").hide();
      }
    });

    $(document).on('change', '#branch_id', function() {
      var branch_id = $(this).val();
      getDepartment(branch_id);
    });

    $(document).on('change', '#department_id', function() {
      var department_id = $(this).val();
      var branch_id = $('#branch_id').val();
      getLeaders(branch_id, department_id);
    });

    function getDepartment(branch_id) {
      var data = {
        "branch_id": branch_id,
        "_token": "{{ csrf_token() }}",
      }

      $.ajax({
        url: '{{ route('employee.getdepartment') }}',
        method: 'POST',
        data: data,
        success: function(data) {
          $('#department_id').empty();
          $('#department_id').append(
            '<option value="" disabled>{{ __('Select any Department') }}</option>');

          $.each(data, function(key, value) {
            $('#department_id').append('<option value="' + key + '">' + value +
              '</option>');
          });
          $('#department_id').val('');
        }
      });
    }


    function getLeaders(branch_id, deb_id) {
      var data = {
        "branch_id": branch_id,
        "department_id": deb_id,
        "_token": "{{ csrf_token() }}",
      }

      $.ajax({
        url: '{{ route('employee.getleaders') }}',
        method: 'POST',
        data: data,
        success: function(data) {
          $('#leader_id').empty();
          $('#leader_id').append('<option value="" disabled>{{ __('Select any Leader') }}</option>');

          $.each(data, function(key, value) {
            $('#leader_id').append('<option value="' + key + '">' + value + '</option>');
          });
          $('#leader_id').val('');
        }
      });
    }
  </script>
  <script type="text/javascript">
    function getDesignation(did) {
      $.ajax({
        url: '{{ route('employee.json') }}',
        type: 'POST',
        data: {
          "department_id": did,
          "_token": "{{ csrf_token() }}",
        },
        success: function(data) {
          $('#designation_id').empty();
          $('#designation_id').append(
            '<option value="">{{ __('Select any Designation') }}</option>');
          $.each(data, function(key, value) {
            var select = '';
            if (key == '{{ $employee->designation_id }}') {
              select = 'selected';
            }

            $('#designation_id').append('<option value="' + key + '"  ' + select + '>' +
              value + '</option>');
          });
        }
      });
    }

    $(document).ready(function() {
      var d_id = $('#department_id').val();
      var designation_id = '{{ $employee->designation_id }}';
      getDesignation(d_id);
    });

    $(document).on('change', 'select[name=department_id]', function() {
      var department_id = $(this).val();
      getDesignation(department_id);
    });




    $(".days_all").click(function() {

      if ($(this).is(":checked")) // "this" refers to the element that fired the event
      {
        $('#time_all').show()
        $('#various_days').hide()
        $('#' + $(this).val() + 'from_all').removeAttr('disabled')
        $('#' + $(this).val() + 'to_all').removeAttr('disabled')
        $('.day').attr('disabled', 'disabled')
      } else {
        $('#time_all').hide()
        $('#various_days').show()
        $('#' + $(this).val() + 'from_all').attr('disabled', 'disabled')
        $('#' + $(this).val() + 'to_all').attr('disabled', 'disabled')
        $('.day').removeAttr('disabled')
      }
    });


    $(".day").click(function() {
      // this function will get executed every time the #home element is clicked (or tab-spacebar changed)
      if ($(this).is(":checked")) // "this" refers to the element that fired the event
      {
        $('#' + $(this).val() + 'from').removeAttr('disabled')
        $('#' + $(this).val() + 'to').removeAttr('disabled')
        $('#time_all').hide()
      } else {
        $('#' + $(this).val() + 'from').attr('disabled', 'disabled')
        $('#' + $(this).val() + 'to').attr('disabled', 'disabled')
        $('#' + $(this).val() + 'from').removeAttr('required')
        $('#' + $(this).val() + 'to').removeAttr('required')
        $('#time_all').show()
      }
    });

    $(".has_commission").click(function() {
      if ($(".has_commission").is(":checked")) {
        $('.commission_value').show();
      } else {
        $('.commission_value').hide();
      }
    });

    $("#parttime").click(function() {
      if ($("#parttime").prop("checked", true)) {
        $("#parttimebox").show();
      }
    })

    $("#fulltime").click(function() {
      if ($("#fulltime").prop("checked", true)) {
        $("#parttimebox").hide();
      }
    })

    $("#parttimetype1").click(function() {
      if ($("#parttimetype1").prop("checked", true)) {
        $("#parttimetype2value").hide();
        $("#parttimetype1value").show();
      }
    })

    $("#parttimetype2").click(function() {
      if ($("#parttimetype2").prop("checked", true)) {
        $("#parttimetype1value").hide();
        $("#parttimetype2value").show();
      }
    })
  </script>
@endpush
