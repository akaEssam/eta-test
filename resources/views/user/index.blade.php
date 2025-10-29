@extends('layouts.admin')
@php
  //   $profile=asset(Storage::url('uploads/avatar/'));
  $profile = \App\Models\Utility::get_file('uploads/avatar');
@endphp
@section('page-title')
  {{ __('Manage User') }}
@endsection
@push('script-page')
@endpush
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ __('Client') }}</li>
@endsection
@section('action-btn')
  <div class="float-end">
    <a href="#" data-size="lg" data-url="{{ route('users.create') }}" data-ajax-popup="true" data-bs-toggle="tooltip"
      title="{{ __('Create New User') }}" class="btn btn-sm btn-primary">
      <i class="ti ti-plus"></i>
    </a>
  </div>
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
                  {{-- <th>{{ __('Branch') }}</th>
                  <th>{{ __('Department') }}</th> --}}
                  {{-- <th>{{ __('Attendance') }}</th> --}}
                  {{-- <th>{{__('Date Of Joining') }}</th> --}}
                  {{-- <th> {{__('Last Login')}}</th> --}}
                  {{-- <th width="200px">{{ __('Action') }}</th> --}}

                </tr>
              </thead>
              <tbody>
                @foreach ($users as $employee)
                  <tr>
                    <td class="Id">
                      @can('show employee profile')

                        <a class="btn btn-outline-primary"
                           @if($employee->employee)
                          href="{{ route('employee.show', \Illuminate\Support\Facades\Crypt::encrypt(optional($employee->employee)->id) ) }}"
                          @else
                          href="#"
                          @endif
                          >{{ \Auth::user()->employeeIdFormat( optional($employee->employee)->employee_id ?? $employee->id) }}</a>
                      @else
                        <a class="btn btn-outline-primary"
                          href="#">{{ \Auth::user()->employeeIdFormat( optional($employee->employee)->employee_id) ?? $employee->id }}</a>
                      @endcan
                    </td>
                    <td class="font-style">{{ $employee->name }}</td>
                    <td>{{ $employee->email }}</td>
                    {{-- @if ($employee->branch_id)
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
                    @endif --}}
                    {{-- <td>
                      <a class="mx-3 btn btn-primary btn-sm align-items-center" data-bs-toggle="tooltip"
                        data-original-title="{{ __('Attendance') }}"
                        href="{{ route('employee.attendance', $employee->id) }}"
                        title="{{ __('Attendance') }}">{{ __('Attendance') }}</a>
                    </td> --}}

                    @if (Gate::check('edit employee') || Gate::check('delete employee'))
                      {{-- <td>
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
                      </td> --}}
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

{{-- @section('content')
    <div class="row">
        <div class="col-xxl-12">
            <div class="row">
                @foreach ($users as $user)
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-header border-0 pb-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">
                                        <div class=" badge bg-primary p-2 px-3 rounded">
                                            {{ ucfirst($user->type) }}
                                        </div>
                                    </h6>

                                </div>

                                <div class="card-header-right">
                                    <div class="btn-group card-option">
                                        <button type="button" class="btn dropdown-toggle"
                                                data-bs-toggle="dropdown" aria-haspopup="true"
                                                aria-expanded="false">
                                            <i class="ti ti-dots-vertical"></i>
                                        </button>

                                        <div class="dropdown-menu dropdown-menu-end">
                                            @can('edit user')
                                                <a href="#!" data-size="lg" data-url="{{ route('users.edit',$user->id) }}" data-ajax-popup="true" class="dropdown-item" data-bs-original-title="{{__('Edit User')}}">
                                                    <i class="ti ti-pencil"></i>
                                                    <span>{{__('Edit')}}</span>
                                                </a>
                                            @endcan

                                            @can('delete user')
                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['users.destroy', $user['id']],'id'=>'delete-form-'.$user['id']]) !!}
                                                <a href="#!"  class="dropdown-item bs-pass-para">
                                                    <i class="ti ti-archive"></i>
                                                    <span> @if ($user->delete_status != 0){{__('Delete')}} @else {{__('Restore')}}@endif</span>
                                                </a>

                                                {!! Form::close() !!}
                                            @endcan
                                            <a href="#!" data-url="{{route('users.reset',\Crypt::encrypt($user->id))}}" data-ajax-popup="true" class="dropdown-item" data-bs-original-title="{{__('Reset Password')}}">
                                                <i class="ti ti-adjustments"></i>
                                                <span>  {{__('Reset Password')}}</span>
                                            </a>
                                            @if (auth()->user()->type == 'Main' && $user->type == 'company')
                                            <a href="{{route('company.login',\Crypt::encrypt($user->id))}}" data-ajax-popup="true" class="dropdown-item" data-bs-original-title="{{__('Login As Company')}}">
                                                <i class="ti ti-adjustments"></i>
                                                <span>  {{__('Login As Company')}}</span>
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body full-card">
                                <div class="img-fluid rounded-circle card-avatar">
                                    <img src="{{(!empty($user->avatar))? asset(Storage::url("uploads/avatar/".$user->avatar)): asset(Storage::url("uploads/avatar/avatar.png"))}}"  class="img-user wid-80 rounded-circle">
                                </div>
                                <h4 class=" mt-2 text-primary">{{ $user->name }}</h4>
                                <small class="text-primary">{{ $user->email }}</small>
                                <p></p>


                                <div class="col text-center d-block h6 mb-0" data-bs-toggle="tooltip" title="{{__('Last Login')}}">
                                    {{ (!empty($user->last_login_at)) ? $user->last_login_at : '' }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection --}}
