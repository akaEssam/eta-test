@extends('layouts.admin')

@section('page-title')
  {{ __('Manage Vacation') }}
@endsection
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ __('Vacation') }}</li>
@endsection

@section('action-btn')
  @can('create employees Vacations')
    <div class="float-end">
      {{--        <a class="btn btn-sm btn-primary" data-bs-toggle="collapse" href="#multiCollapseExample1" role="button" aria-expanded="false" aria-controls="multiCollapseExample1" data-bs-toggle="tooltip" title="{{__('Filter')}}"> --}}
      {{--            <i class="ti ti-filter"></i> --}}
      {{--        </a> --}}

      {{-- <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip" data-original-title="{{ __('Calender View') }}"
        href="{{ route('vacation.calender') }}" title="{{ __('Calender View') }}">
        <i class="ti ti-calendar"></i>
      </a>

      <a class="btn btn-sm btn-primary" data-ajax-popup="true" data-bs-toggle="tooltip" data-size="lg"
        data-title="{{ __('Create New Vacation') }}" data-url="{{ route('vacation.create') }}" href="#"
        title="{{ __('Create') }}">
        <i class="ti ti-plus"></i>
      </a> --}}
    </div>
  @endcan
@endsection

@section('content')
  @can('create Vacation')
    <div class="row">
      <div class="col-sm-12">
        <div class=" mt-2 " id="multiCollapseExample1">
          <div class="card">
            <div class="card-body">
              {{ Form::open(['route' => ['Vacation.calender'], 'method' => 'get', 'id' => 'Vacation_filter']) }}
              <div class="row align-items-center justify-content-end">
                <div class="col-xl-10">
                  <div class="row">

                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                      <div class="btn-box">
                      </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                      <div class="btn-box">
                      </div>
                    </div>

                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                      <div class="btn-box">
                        {{ Form::label('start_date', __('Start Date'), ['class' => 'form-label']) }}
                        {{ Form::date('start_date', isset($_GET['start_date']) ? $_GET['start_date'] : '', ['class' => 'month-btn form-control']) }}
                      </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                      <div class="btn-box">
                        {{ Form::label('end_date', __('End Date'), ['class' => 'form-label']) }}
                        {{ Form::date('end_date', isset($_GET['end_date']) ? $_GET['end_date'] : '', ['class' => 'month-btn form-control ']) }}
                      </div>
                    </div>

                  </div>
                </div>
                <div class="col-auto">
                  <div class="row">
                    <div class="col-auto mt-4">

                      <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip" data-original-title="{{ __('apply') }}"
                        href="#" onclick="document.getElementById('Vacation_filter').submit(); return false;"
                        title="{{ __('Apply') }}">
                        <span class="btn-inner--icon"><i class="ti ti-search"></i></span>
                      </a>

                      <a class="btn btn-sm btn-danger " data-bs-toggle="tooltip" data-original-title="{{ __('Reset') }}"
                        href="{{ route('Vacation.calender') }}" title="{{ __('Reset') }}">
                        <span class="btn-inner--icon"><i class="ti ti-trash-off text-white-off "></i></span>
                      </a>

                    </div>

                  </div>
                </div>
              </div>
            </div>
            {{ Form::close() }}
          </div>
        </div>
      </div>
    </div>
  @endcan

  <div class="row mt-1">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>

                  <th>{{ __('Occasion') }}</th>
                  <th>{{ __('Start Date') }}</th>
                  <th>{{ __('End Date') }}</th>
                  <th>{{ __('Request Owner') }}</th>
                  <th>{{ __('Request Status') }}</th>
                  <th>{{ __('Approved By') }}</th>
                  @if (Gate::check('accept employees Vacations'))
                    <th>{{ __('Change Vacations Status') }}</th>
                  @endif
                  @if (Gate::check('edit employees Vacations') || Gate::check('delete employees Vacations'))
                    <th>{{ __('Action') }}</th>
                  @endif
                </tr>
              </thead>
              <tbody class="font-style">
                @foreach ($Vacations as $Vacation)
                  <tr>

                    <td>{{ $Vacation->occasion }}</td>
                    <td>{{ \Auth::user()->dateFormat($Vacation->date) }}</td>
                    <td>{{ \Auth::user()->dateFormat($Vacation->end_date) }}</td>
                    <td>{{ $Vacation->creator->name }}</td>
                    <td>
                      @php
                        if ($Vacation->approved_by > 0) {
                            echo $Vacation->status == 0 ? __('Declined') : __('Approved');
                        } else {
                            echo __('Pending');
                        }
                      @endphp

                    </td>
                    <td>{{ $Vacation->approved->name }}</td>

                    @if (Gate::check('accept employees Vacations'))
                      <td class="Action">
                        <span>
                          @can('accept employees Vacations')
                            @if ($Vacation->acceptVacation)
                              <div class="action-btn bg-primary ms-2">

                                <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                                  data-original-title="{{ __('Change Status') }}" data-title="{{ __('Accept Vacation') }}"
                                  href="{{ route('vacationAccept', $Vacation->id) }}" title="{{ __('Change Status') }}">
                                  <i class="ti ti-pencil text-white"></i>
                                </a>

                              </div>
                            @endif
                          @endcan
                        </span>
                      </td>
                    @endif

                    @if (Gate::check('edit employees Vacations') || Gate::check('delete employees Vacations'))
                      <td class="Action">
                        <span>

                          @can('edit employees Vacations')
                            <div class="action-btn bg-primary ms-2">

                              <a class="mx-3 btn btn-sm align-items-center" data-ajax-popup="true" data-bs-toggle="tooltip"
                                data-original-title="{{ __('Edit') }}" data-title="{{ __('Edit Vacation') }}"
                                data-url="{{ route('vacation.edit', $Vacation->id) }}" href="#"
                                title="{{ __('Edit') }}">
                                <i class="ti ti-pencil text-white"></i>
                              </a>
                            </div>
                          @endcan

                          @can('delete employees Vacations')
                            @if (auth()->user()->type == 'Hr manager' && $Vacation->approved_by > 0)
                              <div class="action-btn bg-danger ms-2">

                                {!! Form::open([
                                    'method' => 'DELETE',
                                    'route' => ['vacation.destroy', $Vacation->id],
                                    'id' => 'delete-form-' . $Vacation->id,
                                ]) !!}

                                <a class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip"
                                  data-confirm-yes="document.getElementById('delete-form-{{ $Vacation->id }}').submit();"
                                  data-confirm="{{ __('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?') }}"
                                  data-original-title="{{ __('Delete') }}" href="#" title="{{ __('Delete') }}">
                                  <i class="ti ti-trash text-white"></i>
                                </a>
                                {!! Form::close() !!}
                              </div>
                            @elseif(auth()->user()->type != 'Hr manager')
                              <div class="action-btn bg-danger ms-2">

                                {!! Form::open([
                                    'method' => 'DELETE',
                                    'route' => ['vacation.destroy', $Vacation->id],
                                    'id' => 'delete-form-' . $Vacation->id,
                                ]) !!}

                                <a class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip"
                                  data-confirm-yes="document.getElementById('delete-form-{{ $Vacation->id }}').submit();"
                                  data-confirm="{{ __('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?') }}"
                                  data-original-title="{{ __('Delete') }}" href="#" title="{{ __('Delete') }}">
                                  <i class="ti ti-trash text-white"></i>
                                </a>
                                {!! Form::close() !!}
                              </div>
                            @endif
                          @endcan
                        </span>
                      </td>
                    @endif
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
