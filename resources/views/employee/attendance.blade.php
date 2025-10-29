@extends('layouts.admin')
@section('page-title')
  {{ __('Manage Employee') }}
@endsection
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ __('Employee Attendance') }}</li>
@endsection


@section('content')
  <div class="row">
    <div class="col-xl-12">
      <div class="row">
        <div class="col-md-12">
          <form action="{{ route('employee.attendance', $id) }}" method="get">
            <div class="row">
              <div class="form-group col-md-4">
                {!! Form::label('from_date', __('From'), ['class' => 'form-label']) !!}
                {!! Form::date('from_date', request()->has('from_date') ? request()->get('from_date') : '', [
                    'id' => 'from_date',
                    'class' => 'form-control',
                ]) !!}
              </div>
              <div class="form-group col-md-4">
                {!! Form::label('to_date', __('To'), ['class' => 'form-label']) !!}
                {!! Form::date('to_date', request()->has('to_date') ? request()->get('to_date') : '', [
                    'id' => 'to_date',
                    'class' => 'form-control',
                ]) !!}
              </div>

              <div class="form-group col-md-4 pt-4">
                <button type="submit" class="btn btn-primary">@lang('Submit')</button>
                <a href="{{ route('employee.attendance', $id) }}" class="btn btn-default">@lang('Reset')</a>
              </div>
            </div>
          </form>
        </div>
      </div>
      {{-- Presence --}}
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">{{ __('Present') }}</h3>
        </div>
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>
                  <th>{{ __('Date') }}</th>
                  <th>{{ __('Time') }}</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($presences as $present)
                  <tr>
                    <td class="font-style">{{ $present->date }}</td>
                    <td>{{ $present->clock_in }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>

          </div>
        </div>
      </div>

      {{-- Leaves --}}
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">{{ __('Leave') }}</h3>
        </div>
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>
                  <th>{{ __('Date') }}</th>
                  <th>{{ __('Time') }}</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($leaves as $leave)
                  <tr>
                    <td class="font-style">{{ $leave->date }}</td>
                    <td>{{ $leave->clock_out }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>

      {{-- Overtime --}}
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">{{ __('Ovetime') }}</h3>
        </div>
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>
                  <th>{{ __('Date') }}</th>
                  <th>{{ __('Time') }}</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($overtime as $time)
                  <tr>
                    <td class="font-style">{{ $time->date }}</td>
                    <td>{{ $time->overtime }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>

      {{-- Overtime --}}
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">{{ __('Lates') }}</h3>
        </div>
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>
                  <th>{{ __('Date') }}</th>
                  <th>{{ __('Time') }}</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($lates as $late)
                  <tr>
                    <td class="font-style">{{ $late->date }}</td>
                    <td>{{ $late->late }}</td>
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
