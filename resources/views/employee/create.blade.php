@extends('layouts.admin')
@section('page-title')
  {{ __('Create Employee') }}
@endsection
@section('content')
  <div class="row">
    {{ Form::open(['route' => ['employee.store'], 'method' => 'post', 'enctype' => 'multipart/form-data']) }}
    @csrf
  </div>
  <div class="row">
    <div class="col-md-6 ">
      <div class="card card-fluid">
        <div class="card-header">
          <h6 class="mb-0">{{ __('Personal Detail') }}</h6>
        </div>
        <div class="card-body ">
          <div class="row">
            <div class="form-group col-md-6">
              {!! Form::label('name', __('Name'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
              {!! Form::text('name', old('name'), ['class' => 'form-control', 'required' => 'required']) !!}
            </div>
            <div class="form-group col-md-6">
              {!! Form::label('name_ar', __('Name Ar'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
              {!! Form::text('name_ar', old('name_ar'), ['class' => 'form-control', 'required' => 'required']) !!}
            </div>
            <div class="form-group col-md-6">
              {!! Form::label('phone', __('Phone'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
              {!! Form::number('phone', old('phone'), ['class' => 'form-control']) !!}
            </div>
            <div class="col-md-6">
              <div class="form-group">
                {!! Form::label('dob', __('Date of Birth'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
                {!! Form::date('dob', old('dob'), ['class' => 'form-control datepicker']) !!}
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                {!! Form::label('identity', __('ID'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
                {!! Form::text('identity', old('identity'), ['class' => 'form-control']) !!}
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                {!! Form::label('position', __('Position'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
                {!! Form::text('position', old('position'), ['class' => 'form-control']) !!}
              </div>
            </div>

            <div class="form-group col-md-6">
              {!! Form::label('gender', __('Gender'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
              <div class="d-flex radio-check mt-2">
                <div class="form-check form-check-inline form-group">
                  <input @if (old('dob') == 'Male') checked @endif class="form-check-input" id="g_male"
                    name="gender" type="radio" value="Male">
                  <label class="form-check-label" for="g_male">{{ __('Male') }}</label>
                </div>
                <div class="form-check form-check-inline form-group">
                  <input @if (old('dob') == 'Female') checked @endif class="form-check-input" id="g_female"
                    name="gender" type="radio" value="Female">
                  <label class="form-check-label" for="g_female">{{ __('Female') }}</label>
                </div>

              </div>
            </div>

            <div class="form-group col-md-6">
              {!! Form::label('religion', __('Religion'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
              <div class="d-flex radio-check mt-2">
                <select class="form-control" id="religion" name="religion">
                  <option disabled selected>{{ __('select') }}</option>
                  <option value="Muslim">Muslim</option>
                  <option value="Christian">Christian</option>
                </select>
              </div>
            </div>

            <div class="form-group col-md-6">
              {!! Form::label('email', __('Email'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
              {!! Form::email('email', old('email'), ['class' => 'form-control', 'required' => 'required']) !!}
            </div>
            {{-- <div class="form-group col-md-6">
              {!! Form::label('password', __('Password'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
              {!! Form::password('password', ['class' => 'form-control', 'required' => 'required']) !!}
            </div> --}}
          </div>
          <div class="form-group">
            {!! Form::label('address', __('Address'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
            {!! Form::textarea('address', old('address'), ['class' => 'form-control', 'rows' => 2]) !!}
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-6 ">
      <div class="card card-fluid">
        <div class="card-header">
          <h6 class="mb-0">{{ __('Company Detail') }}</h6>
        </div>
        <div class="card-body employee-detail-create-body">
          <div class="row">
            @csrf
            <div class="form-group col-md-12">
              {!! Form::label('employee_id', __('Employee ID'), ['class' => 'form-label']) !!}
              {!! Form::text('employee_id', $employeesId, ['class' => 'form-control', 'disabled' => 'disabled']) !!}
            </div>

            <div class="form-group col-md-6">
              {{ Form::label('branch_id', __('Branch'), ['class' => 'form-label']) }}
              {{ Form::select('branch_id', $branches, null, ['class' => 'form-control', 'required' => 'required', 'placeholder' => __('Select Branch')]) }}
            </div>

            <div class="form-group col-md-6">
              {{ Form::label('department_id', __('Department'), ['class' => 'form-label']) }}
              {{ Form::select('department_id', [], null, ['class' => 'form-control', 'id' => 'department_id', 'required' => 'required', 'placeholder' => __('Select Department')]) }}
            </div>

            <div class="form-group col-md-6">
              {{ Form::label('report_to', __('Report To'), ['class' => 'form-label']) }}
              {{-- {{ Form::select('report_to', $employees, null, ['class' => 'form-control', 'id' => 'report_to', 'required' => 'required', 'placeholder' => __('Report To')]) }} --}}
              <select class="form-control" id="report_to" name="report_to">
                <option disabled selected>@lang('Select Employee')</option>
                @foreach ($employees as $employee)
                  <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                @endforeach
              </select>
            </div>

            <div class="form-group col-md-6">
              {{ Form::label('type', __('Type'), ['class' => 'form-label']) }}
              {{-- {{ Form::select('report_to', $employees, null, ['class' => 'form-control', 'id' => 'report_to', 'required' => 'required', 'placeholder' => __('Report To')]) }} --}}
              <select class="form-control" id="type" name="type">
                <option disabled selected>@lang('Select Type')</option>
                @foreach ($roles as $role)
                  <option value="{{ $role->name }}">{{ $role->name }}</option>
                @endforeach
              </select>
            </div>

            {{-- <div class="form-group col-md-6">
                            {{ Form::label('designation_id', __('Designation'),['class'=>'form-label']) }}
                            <select class="select2 form-control select2-multiple" id="designation_id" name="designation_id" data-toggle="select2" data-placeholder="{{ __('Select Designation ...') }}">
                                <option value="">{{__('Select any Designation')}}</option>
                            </select>
                        </div> --}}
            <div class="form-group col-md-6">
              {{ Form::label('salary', __('Salary'), ['class' => 'form-label']) }}
              {!! Form::number('salary', old('salary'), ['class' => 'form-control']) !!}
            </div>
            <div class="form-group col-md-6">
              {!! Form::label('company_doj', __('Company Date Of Joining'), ['class' => 'form-label']) !!}
              {!! Form::date('company_doj', null, ['class' => 'form-control ', 'required' => 'required']) !!}
            </div>

            <div class="form-group col-md-6">
              {!! Form::label('has_commission', __('Has Commission?'), ['class' => 'form-label']) !!}
              {!! Form::checkbox('has_commission', '', '', ['id' => 'has_commission', 'class' => 'has_commission']) !!}
            </div>

            <div class="form-group col-md-6">
              {!! Form::label('is_top_management', __('Is top management?'), ['class' => 'form-label']) !!}
              {!! Form::checkbox('is_top_management', '', '', ['id' => 'is_top_management', 'class' => 'is_top_management']) !!}
            </div>

            <div class="form-group col-md-12 commission_value" style="display: none">
              {!! Form::label('commission_value', __('Commission Value'), ['class' => 'form-label']) !!}
              {!! Form::number('commission_value', null, ['class' => 'form-control ']) !!}
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-md-6 ">
      <div class="card card-fluid">
        <div class="card-header">
          <h6 class="mb-0">{{ __('Document') }}</h6>
        </div>
        <div class="card-body employee-detail-create-body">
          <input class="form-control  @error('document') is-invalid @enderror border-0" name="document[]" type="file">

          @foreach ($documents as $key => $document)
            <div class="row">
              <div class="form-group col-12">
                <div class="float-left col-4">
                  <label class="float-left pt-1 form-label" for="document">{{ $document->name }} @if ($document->is_required == 1)
                      <span class="text-danger">*</span>
                    @endif
                  </label>
                </div>
                <div class="float-right col-8">
                  <input id="" name="emp_doc_id[{{ $document->id }}]" type="hidden"
                    value="{{ $document->id }}">
                  <div class="choose-file form-group">
                    <label for="document[{{ $document->id }}]">
                      <div>{{ __('Choose File') }}</div>
                      <input @if ($document->is_required == 1) required @endif
                        class="form-control  @error('document') is-invalid @enderror border-0"
                        data-filename="{{ $document->id . '_filename' }}" id="document[{{ $document->id }}]"
                        name="document[{{ $document->id }}]" type="file">
                    </label>
                    <p class="{{ $document->id . '_filename' }}"></p>
                  </div>

                </div>

              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
    <div class="col-md-6 ">
      <div class="card card-fluid">
        <div class="card-header">
          <h6 class="mb-0">{{ __('Bank Account Detail') }}</h6>
        </div>
        <div class="card-body employee-detail-create-body">
          <div class="row">
            <div class="form-group col-md-6">
              {!! Form::label('account_holder_name', __('Account Holder Name'), ['class' => 'form-label']) !!}
              {!! Form::text('account_holder_name', old('account_holder_name'), ['class' => 'form-control']) !!}

            </div>
            <div class="form-group col-md-6">
              {!! Form::label('account_number', __('Account Number'), ['class' => 'form-label']) !!}
              {!! Form::number('account_number', old('account_number'), ['class' => 'form-control']) !!}

            </div>
            <div class="form-group col-md-6">
              {!! Form::label('bank_name', __('Bank Name'), ['class' => 'form-label']) !!}
              {!! Form::text('bank_name', old('bank_name'), ['class' => 'form-control']) !!}

            </div>
            <div class="form-group col-md-6">
              {!! Form::label('bank_identifier_code', __('Bank Identifier Code'), ['class' => 'form-label']) !!}
              {!! Form::text('bank_identifier_code', old('bank_identifier_code'), ['class' => 'form-control']) !!}
            </div>
            <div class="form-group col-md-6">
              {!! Form::label('branch_location', __('Branch Location'), ['class' => 'form-label']) !!}
              {!! Form::text('branch_location', old('branch_location'), ['class' => 'form-control']) !!}
            </div>
            <div class="form-group col-md-6">
              {!! Form::label('tax_payer_id', __('Tax Payer Id'), ['class' => 'form-label']) !!}
              {!! Form::text('tax_payer_id', old('tax_payer_id'), ['class' => 'form-control']) !!}
            </div>
          </div>
        </div>
      </div>
    </div>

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
                {!! Form::radio('is_full', '1', '', ['id' => 'fulltime']) !!}
              </div>

              <div class="form-group col-md-3">
                {!! Form::label(__('Part Time'), '', ['class' => 'form-label']) !!}
                {!! Form::radio('is_full', '0', '', ['id' => 'parttime']) !!}
              </div>

              <div class="row" id="parttimebox">

                <div class="form-group col-md-3">
                  {!! Form::label(__('Days'), '', ['class' => 'form-label']) !!}
                  {!! Form::radio('parttimetype', '1', '', ['id' => 'parttimetype1']) !!}

                </div>

                <div class="form-group col-md-3">
                  {!! Form::label(__('Hours'), '', ['class' => 'form-label']) !!}
                  {!! Form::radio('parttimetype', '2', '', ['id' => 'parttimetype2']) !!}

                </div>

                <div class="form-group col-md-3">
                  {!! Form::number('parttimevalue', old('parttimevalue')) !!}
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
  </div>

  <div class="row">
    <div class="col-12">
      <input class="btn btn-primary float-end" type="submit" value="{{ __('Save') }}">
    </div>
  </div>
  {{ Form::close() }}
@endsection

@push('script-page')
  <script>
    $(document).ready(function() {
      var d_id = $('#department_id').val();
      getDesignation(d_id);
      $("#parttimebox").hide();
      $("#parttimetype1value").hide();
      $("#parttimetype2value").hide();
    });

    $(document).on('change', 'select[name=department_id]', function() {
      var department_id = $(this).val();
      getDesignation(department_id);
    });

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
          $('#designation_id').append('<option value="">{{ __('Select any Designation') }}</option>');
          $.each(data, function(key, value) {
            $('#designation_id').append('<option value="' + key + '">' + value + '</option>');
          });
        }
      });
    }



    $(document).on('change', '#branch_id', function() {
      var branch_id = $(this).val();
      getDepartment(branch_id);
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

    $(".days_all").click(function() {

      if ($(".days_all").is(":checked")) // "this" refers to the element that fired the event
      {
        $('#time_all').show()
        $('#various_days').hide()
        $('#' + $(this).val() + 'from_all').removeAttr('disabled')
        $('#' + $(this).val() + 'to_all').removeAttr('disabled')

        $('.day').attr('disabled', 'disabled')
        $('.from').attr('disabled', 'disabled')
        $('.to').attr('disabled', 'disabled')
        $('.day').removeAttr("checked")
        $('.from').removeAttr("checked")
        $('.to').removeAttr("checked")

        $('.from').removeAttr('required')
        $('.to').removeAttr('required')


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
        // $('#time_all').show()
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
