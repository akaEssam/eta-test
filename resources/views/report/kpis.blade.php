@extends('layouts.admin')
@section('page-title')
{{ __('Manage KPIS Report') }}
@endsection
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
<li class="breadcrumb-item">{{ __('KPIS Report') }}</li>
@endsection

@section('action-btn')
@endsection
@push('css-page')
@endpush
@push('script-page')
@endpush
@section('content')
@php
$years = [];
@endphp
<div class="row">
  <div class="col-sm-12">
    <div class=" mt-2 " id="multiCollapseExample1">
      <div class="card">
        <div class="card-body">

          {{ Form::open(['route' => ['report.kpis'], 'method' => 'GET', 'id' => 'frm_submit']) }}
          <div class="d-flex align-items-center justify-content-end">

            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12 me-2">

              <div class="btn-box">
                {{ Form::label('date', __('Date'), ['class' => 'form-label']) }}
                {{ Form::date('date', Request()->get('date') ?? null, ['class' => 'form-control ']) }}
              </div>
              <div class="btn-box">
                {{ Form::label('date', __('Date To'), ['class' => 'form-label']) }}
                {{ Form::date('date_to', Request()->get('date_to') ?? null, ['class' => 'form-control ']) }}
              </div>
            </div>


            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12 me-2">
              <div class="btn-box">
                {{ Form::label('Branches', __('Branches'), ['class' => 'form-label']) }}
                {{ Form::select('branch', $branches, Request()->get('branch') ?? null, ['class' => 'form-control  select2', 'placeholder' => __('Select Branch')]) }}
              </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12 me-2">
              <div class="btn-box">
                {{ Form::label('Department', __('Department'), ['class' => 'form-label']) }}
                {{ Form::select('departments[]', [], Request()->get('departments') ?? null, ['class' => 'form-control  select2', 'multiple', 'placeholder' => __('Select department')]) }}
              </div>
            </div>

            <div class="col-auto float-end ms-2 mt-4">

              <button type="submit" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" data-original-title="{{ __('Export') }}">
                <span class="btn-inner--icon"><i class="ti ti-file-export">{{__('Search')}}</i></span>
              </button>
              <a href="{{ route('report.kpis') }}" class="btn btn-sm btn-danger" data-bs-toggle="tooltip" title="{{ __('Reset') }}">
                <span class="btn-inner--icon"><i class="ti ti-trash-off text-white "></i></span>
              </a>

              @php
              $params = explode('?',Request()->fullUrl());
              $params = end($params);

              @endphp
              @if (count($data))
              <a href="{{ route('report.kpis.export').'?'.$params }}" class="btn btn-sm btn-primary" data-bs-toggle="tooltip">
                <span class="btn-inner--icon"><i class="ti ti-file-export">{{ __('Generate') }}</i></span>
              </a>
              @endif

            </div>

          </div>
          {{ Form::close() }}
        </div>
      </div>
    </div>
  </div>


  <div class="col-md-12">
    <div class="card">
      <div class="card-body table-border-style">
        <div class="table-responsive">
          <table class="table datatable">
            <thead>
              <tr>
                <th>{{ __('ID') }}</th>
                <th>{{ __('Name') }}</th>
                <th>{{ __('Absence Days') }}</th>
                <th>{{ __('Attendance Days') }}</th>
                <th>{{ __('Working Hours') }}</th>
                <th>{{ __('# Requests') }}</th>
                <th>{{ __('# paid Vacations') }}</th>
                <th>{{ __('# Unpaid Vacations') }}</th>

              </tr>
            </thead>
            <tbody>

              @foreach ($data as $key => $raw)
              <tr>
                <td class="font-style">{{ $raw['id'] }}</td>
                <td class="font-style">{{ $raw['name'] }}</td>
                <td class="font-style">{{ $raw['absentDays'] }}</td>
                <td class="font-style">{{ $raw['AttendanceDays'] }}</td>
                <td class="font-style">{{ $raw['WorkHourse'] }}</td>
                <td class="font-style">{{ $raw['empRequests'] }}</td>
                <td class="font-style">{{ $raw['paidVacations'] }}</td>
                <td class="font-style">{{ $raw['UnpaidVacations'] }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>


</div>
@endsection


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
  $(document).ready(function() {
    // Get the "Branches" select input
    var branchSelect = $('select[name="branch"]');

    // Add an event listener for when the select input is changed
    branchSelect.change(function() {
      // Get the selected branch value
      var branchValue = branchSelect.val();

      // Make an AJAX request to fetch the department options for the selected branch
      $.ajax({
        type: 'GET',
        url: "{{ url('getdepartmentsbyBranch/') }}" + '/' + branchValue,
        success: function(data) {
          // Update the "Department" select input options with the fetched data
          $('select[name="departments[]"]').html(data);
        }
      });
    });
  });
</script>