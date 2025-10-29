@extends('layouts.admin')
@section('page-title')
  {{ __('Manage Employee') }}
@endsection
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ __('Employee') }}</li>
@endsection

@section('action-btn')
  {{-- @can('create Employee') --}}

  <div class="float-end">
    <a class="btn btn-sm btn-primary" data-ajax-popup="false" data-bs-toggle="tooltip" data-size="lg"
      data-title="{{ __('Create New Employee') }}" href="{{ route('employee.create') }}" title="{{ __('Create') }}">
      <i class="ti ti-plus"></i>
    </a>

    <a class="btn btn-sm btn-primary" data-ajax-popup="false" data-bs-toggle="tooltip" data-size="lg"
      data-title="{{ __('Import Employees') }}" href="{{ url('import-employees') }}"
      title="{{ __('Import') }}">@lang('Import')
      <i class="ti ti-plus"></i>
    </a>

    <a class="btn btn-sm btn-primary" data-ajax-popup="false" data-size="lg"
      data-title="{{ __('Import Employees Sample') }}" download href="{{ asset('assets/employees-sample.xlsx') }}"
      title="{{ __('Import') }}">@lang('Import Sample')
      <i class="ti ti-plus"></i>
    </a>
  </div>
  {{-- @endcan --}}
@endsection

@section('content')
  <div class="row">
    <div class="col-xl-12">
      <div class="card">
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>
                  <th>{{ __('Employee ID') }}</th>
                  <th>{{ __('Name') }}</th>
                  <th>{{ __('Email') }}</th>
                  <th>{{ __('Branch') }}</th>
                  <th>{{ __('Department') }}</th>
                  <th>{{ __('Attendance') }}</th>
                  {{-- <th>{{__('Date Of Joining') }}</th> --}}
                  {{-- <th> {{__('Last Login')}}</th> --}}
                  <th width="200px">{{ __('Action') }}</th>

                </tr>
              </thead>
              <tbody>
                @foreach ($employees as $employee)
                  <tr>
                    <td class="Id">
                      @can('show employee profile')
                        <a class="btn btn-outline-primary"
                          href="{{ route('employee.show', \Illuminate\Support\Facades\Crypt::encrypt($employee->id)) }}">{{ \Auth::user()->employeeIdFormat($employee->employee_id) }}</a>
                      @else
                        <a class="btn btn-outline-primary"
                          href="#">{{ \Auth::user()->employeeIdFormat($employee->employee_id) }}</a>
                      @endcan
                    </td>
                    <td class="font-style">{{ $employee->name }}</td>
                    <td>{{ $employee->email }}</td>
                    @if ($employee->branch_id)
                      <td class="font-style">
                        {{ !empty(\Auth::user()->getBranch($employee->branch_id)) ? \Auth::user()->getBranch($employee->branch_id)->name : '' }}
                      </td>
                    @else
                      <td>-</td>
                    @endif
                    @if ($employee->department_id)
                      <td class="font-style">
                        {{ !empty(\Auth::user()->getDepartment($employee->department_id)) ? \Auth::user()->getDepartment($employee->department_id)->name : '' }}
                      </td>
                    @else
                      <td>-</td>
                    @endif
                    <td>
                      <a class="mx-3 btn btn-primary btn-sm align-items-center" data-bs-toggle="tooltip"
                        data-original-title="{{ __('Attendance') }}"
                        href="{{ route('employee.attendance', $employee->id) }}"
                        title="{{ __('Attendance') }}">{{ __('Attendance') }}</a>
                    </td>
                    {{-- @if ($employee->designation_id)
                                        <td class="font-style">{{!empty(\Auth::user()->getDesignation($employee->designation_id ))?\Auth::user()->getDesignation($employee->designation_id )->name:''}}</td>
                                    @else
                                        <td>-</td>
                                    @endif --}}
                    {{-- @if ($employee->company_doj)
                                        <td class="font-style">{{ \Auth::user()->dateFormat($employee->company_doj )}}</td>
                                    @else
                                        <td>-</td>
                                    @endif --}}
                    {{-- <td>
                                        {{ (!empty($employee->user->last_login_at)) ? $employee->user->last_login_at : '-' }}
                                    </td> --}}
                    @if (Gate::check('edit employee') || Gate::check('delete employee'))
                      <td>
                        @if ($employee->is_active == 1)
                          @can('edit employee')
                            <div class="action-btn bg-primary ms-2">
                              <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                                data-original-title="{{ __('Edit') }}"
                                href="{{ route('employee.edit', \Illuminate\Support\Facades\Crypt::encrypt($employee->id)) }}"
                                title="{{ __('Edit') }}"><i class="ti ti-pencil text-white"></i></a>
                            </div>
                          @endcan
                          @can('delete employee')
                            <div class="action-btn bg-danger ms-2">
                              {!! Form::open([
                                  'method' => 'DELETE',
                                  'route' => ['employee.destroy', $employee->id],
                                  'id' => 'delete-form-' . $employee->id,
                              ]) !!}

                              <a class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip"
                                data-confirm-yes="document.getElementById('delete-form-{{ $employee->id }}').submit();"
                                data-confirm="{{ __('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?') }}"
                                data-original-title="{{ __('Delete') }}" href="#" title="{{ __('Delete') }}"><i
                                  class="ti ti-trash text-white"></i></a>
                              {!! Form::close() !!}
                            </div>
                          @endcan
                        @else
                          <i class="ti ti-lock"></i>
                        @endif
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
  </div>
@endsection
