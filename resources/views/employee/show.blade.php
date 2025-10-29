@extends('layouts.admin')

@section('page-title')
  {{ __('Employee') }}
@endsection
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item"><a href="{{ route('employee.index') }}">{{ __('Employee') }}</a></li>
  <li class="breadcrumb-item">{{ $employeesId }}</li>
@endsection

@section('action-btn')
  <div class="float-end mt-3 m-2">
    @can('edit employee')
      <a data-bs-toggle="tooltip"
        href="{{ route('employee.edit', \Illuminate\Support\Facades\Crypt::encrypt($employee->id)) }}"
        title="{{ __('Edit') }}"class="btn btn-sm btn-primary">
        <i class="ti ti-pencil"></i>
      </a>
    @endcan
  </div>

  <div class="text-end">
    <div class="d-flex justify-content-end drp-languages">
      <ul class="list-unstyled mb-0 m-2">
        <li class="dropdown dash-h-item status-drp">
          <a aria-expanded="false" aria-haspopup="false" class="dash-head-link dropdown-toggle arrow-none me-0"
            data-bs-toggle="dropdown" href="#" role="button">
            <span class="drp-text hide-mob text-primary"> {{ __('Joining Letter') }}</span>
            <i class="ti ti-chevron-down drp-arrow nocolor hide-mob"></i>
          </a>
          <div class="dropdown-menu dash-h-dropdown">
            <a class=" btn-icon dropdown-item" data-bs-placement="top" data-bs-toggle="tooltip"
              href="{{ route('joiningletter.download.pdf', $employee->id) }}" target="_blanks"><i
                class="ti ti-download ">&nbsp;</i>{{ __('PDF') }}</a>

            <a class=" btn-icon dropdown-item" data-bs-placement="top" data-bs-toggle="tooltip"
              href="{{ route('joininglatter.download.doc', $employee->id) }}" target="_blanks"><i
                class="ti ti-download ">&nbsp;</i>{{ __('DOC') }}</a>
          </div>
        </li>
      </ul>
      <ul class="list-unstyled mb-0 m-2">
        <li class="dropdown dash-h-item status-drp">
          <a aria-expanded="false" aria-haspopup="false" class="dash-head-link dropdown-toggle arrow-none me-0"
            data-bs-toggle="dropdown" href="#" role="button">
            <span class="drp-text hide-mob text-primary"> {{ __('Experience Certificate') }}</span>
            <i class="ti ti-chevron-down drp-arrow nocolor hide-mob"></i>
          </a>
          <div class="dropdown-menu dash-h-dropdown">
            <a class=" btn-icon dropdown-item" data-bs-placement="top" data-bs-toggle="tooltip"
              href="{{ route('exp.download.pdf', $employee->id) }}" target="_blanks"><i
                class="ti ti-download ">&nbsp;</i>{{ __('PDF') }}</a>

            <a class=" btn-icon dropdown-item" data-bs-placement="top" data-bs-toggle="tooltip"
              href="{{ route('exp.download.doc', $employee->id) }}" target="_blanks"><i
                class="ti ti-download ">&nbsp;</i>{{ __('DOC') }}</a>
          </div>
        </li>
      </ul>
      <ul class="list-unstyled mb-0 m-2">
        <li class="dropdown dash-h-item status-drp">
          <a aria-expanded="false" aria-haspopup="false" class="dash-head-link dropdown-toggle arrow-none me-0"
            data-bs-toggle="dropdown" href="#" role="button">
            <span class="drp-text hide-mob text-primary"> {{ __('NOC') }}</span>
            <i class="ti ti-chevron-down drp-arrow nocolor hide-mob"></i>
          </a>
          <div class="dropdown-menu dash-h-dropdown">
            <a class=" btn-icon dropdown-item" data-bs-placement="top" data-bs-toggle="tooltip"
              href="{{ route('noc.download.pdf', $employee->id) }}" target="_blanks"><i
                class="ti ti-download ">&nbsp;</i>{{ __('PDF') }}</a>

            <a class=" btn-icon dropdown-item" data-bs-placement="top" data-bs-toggle="tooltip"
              href="{{ route('noc.download.doc', $employee->id) }}" target="_blanks"><i
                class="ti ti-download ">&nbsp;</i>{{ __('DOC') }}</a>
          </div>
        </li>
      </ul>
    </div>
  </div>
@endsection

@section('content')
  <div class="row">
    <div class="col-xl-12">
      <div class="row">
        <div class="col-sm-12 col-md-6">

          <div class="card">
            <div class="card-body employee-detail-body fulls-card">
              <h5>{{ __('Personal Detail') }}</h5>
              <hr>
              <div class="row">
                <div class="col-md-6">
                  <div class="info text-sm">
                    <strong class="font-bold">{{ __('EmployeeId') }} : </strong>
                    <span>{{ $employeesId }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info text-sm font-style">
                    <strong class="font-bold">{{ __('Name') }} :</strong>
                    <span>{{ !empty($employee) ? $employee->name : '' }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info text-sm font-style">
                    <strong class="font-bold">{{ __('Email') }} :</strong>
                    <span>{{ !empty($employee) ? $employee->email : '' }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info text-sm">
                    <strong class="font-bold">{{ __('Date of Birth') }} :</strong>
                    <span>{{ \Auth::user()->dateFormat(!empty($employee) ? $employee->dob : '') }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info text-sm">
                    <strong class="font-bold">{{ __('Phone') }} :</strong>
                    <span>{{ !empty($employee) ? $employee->phone : '' }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info text-sm">
                    <strong class="font-bold">{{ __('Address') }} :</strong>
                    <span>{{ !empty($employee) ? $employee->address : '' }}</span>
                  </div>
                </div>

                @if (($employee->user->type !== 'accountant' && auth()->user()->type == 'hr') || auth()->user()->type !== 'hr')
                  <div class="col-md-6">
                    <div class="info text-sm">
                      <strong class="font-bold">{{ __('Salary Type') }} :</strong>
                      <span>{{ !empty($employee->salaryType) ? $employee->salaryType->name : '' }}</span>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="info text-sm">
                      <strong class="font-bold">{{ __('Basic Salary') }} :</strong>
                      <span>{{ !empty($employee) ? $employee->salary : '' }}</span>
                    </div>
                  </div>
                @endif

              </div>
            </div>
          </div>
        </div>
        <div class="col-sm-12 col-md-6">

          <div class="card ">
            <div class="card-body employee-detail-body fulls-card">
              <h5>{{ __('Company Detail') }}</h5>
              <hr>
              <div class="row">
                <div class="col-md-6">
                  <div class="info text-sm">
                    <strong class="font-bold">{{ __('Branch') }} : </strong>
                    <span>{{ !empty($employee->branch) ? $employee->branch->name : '' }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info text-sm font-style">
                    <strong class="font-bold">{{ __('Department') }} :</strong>
                    <span>{{ !empty($employee->department) ? $employee->department->name : '' }}</span>
                  </div>
                </div>

                {{-- <div class="col-md-6">
                  <div class="info text-sm">
                    <strong class="font-bold">{{ __('Salary') }} :</strong>
                    <span>{{ !empty($employee->salary) ? $employee->salary : '' }}</span>
                  </div>
                </div> --}}

                <div class="col-md-6">
                  <div class="info text-sm">
                    <strong class="font-bold">{{ __('Date Of Joining') }} :</strong>
                    <span>{{ \Auth::user()->dateFormat(!empty($employee) ? $employee->company_doj : '') }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info text-sm font-style">
                    <strong class="font-bold">{{ __('Work Type and Days') }} :</strong>
                    @if (!$employee->is_full && $employee->parttimetype)
                      <span>{{ $employee->parttimevalue }}</span>
                    @endif
                    <span>{{ $employee->is_full ? __('Fulltime') : ($employee->parttimetype ? ($employee->parttimetype == 1 ? __('Days') : __('Hours')) : __('not specified')) }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-sm-12 col-md-6">

          <div class="card ">
            <div class="card-body employee-detail-body fulls-card">
              <h5>{{ __('Document Detail') }}</h5>
              <hr>
              <div class="row">
                @php

                  $employeedoc = !empty($employee)
                      ? $employee->documents()->pluck('document_value', 'document_id')
                      : [];
                @endphp
                @if (!$documents->isEmpty())
                  @foreach ($documents as $key => $document)
                    <div class="col-md-6">
                      <div class="info text-sm">
                        <strong class="font-bold">{{ $document->name }} : </strong>
                        <span><a
                            href="{{ !empty($employeedoc[$document->id]) ? asset(Storage::url('uploads/document')) . '/' . $employeedoc[$document->id] : '' }}"
                            target="_blank">{{ !empty($employeedoc[$document->id]) ? $employeedoc[$document->id] : '' }}</a></span>
                      </div>
                    </div>
                  @endforeach
                @else
                  <div class="text-center">
                    {{ __('No Document Type Added.!') }}
                  </div>
                @endif

              </div>
            </div>
          </div>
        </div>
        <div class="col-sm-12 col-md-6">

          <div class="card ">
            <div class="card-body employee-detail-body fulls-card">
              <h5>{{ __('Bank Account Detail') }}</h5>
              <hr>
              <div class="row">
                <div class="col-md-6">
                  <div class="info text-sm">
                    <strong class="font-bold">{{ __('Account Holder Name') }} : </strong>
                    <span>{{ !empty($employee) ? $employee->account_holder_name : '' }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info text-sm font-style">
                    <strong class="font-bold">{{ __('Account Number') }} :</strong>
                    <span>{{ !empty($employee) ? $employee->account_number : '' }}</span>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="info text-sm">
                    <strong class="font-bold">{{ __('Bank Name') }} :</strong>
                    <span>{{ !empty($employee) ? $employee->bank_name : '' }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info text-sm">
                    <strong class="font-bold">{{ __('Bank Identifier Code') }} :</strong>
                    <span>{{ !empty($employee) ? $employee->bank_identifier_code : '' }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info text-sm">
                    <strong class="font-bold">{{ __('Branch Location') }} :</strong>
                    <span>{{ !empty($employee) ? $employee->branch_location : '' }}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info text-sm">
                    <strong class="font-bold">{{ __('Tax Payer Id') }} :</strong>
                    <span>{{ !empty($employee) ? $employee->tax_payer_id : '' }}</span>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6">

          <div class="card ">

            <div class="card-body employee-detail-body fulls-card">
              <h5>{{ __('Meetings') }}</h5>
              <hr>
              <div class="row">
                <form action="{{ route('employee.show', \Crypt::encrypt($employee->id)) }}" method="get">
                  <div class="row p-3">
                    <div class="col-md-6">
                      <label class="form-label" for="meetings_from">@lang('from')</label>
                      <input class="form-control" id="meetings_from" name="meetings_from" type="date"
                        value="{{ request()->has('meetings_from') ? request()->get('meetings_from') : '' }}">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="meetings_to">@lang('to')</label>
                      <input class="form-control" id="meetings_to" name="meetings_to" type="date"
                        value="{{ request()->has('meetings_to') ? request()->get('meetings_to') : '' }}">
                    </div>
                    <div class="col-md-6 mt-3">
                      <button class="btn btn-primary" type="submit">@lang('Submit')</button>
                      <a class="btn btn-default"
                        href="{{ route('employee.show', \Crypt::encrypt($employee->id)) }}">@lang('Reset')</a>
                    </div>
                  </div>

                </form>
              </div>
              <hr>
              <div class="row">
                <div class="col-md-12">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>{{ __('Id') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Time') }}</th>
                        <th>{{ __('Number of Hours') }}</th>
                        <th>{{ __('Location') }}</th>
                        <th>{{ __('With') }}</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($meetings as $meeting)
                        <tr>
                          <td>{{ $meeting->id }}</td>
                          <td>{{ $meeting->date }}</td>
                          <td>{{ $meeting->time }}</td>
                          <td>{{ $meeting->number_of_hours }}</td>
                          <td>{{ $meeting->location }}</td>
                          <td>{{ $meeting->with }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>

              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6">

          @if (
              (($employee->user->type !== 'accountant' && auth()->user()->type == 'hr') ||
                  ($employee->user->type !== 'hr' && auth()->user()->type == 'accountant') ||
                  auth()->user()->type !== 'hr') &&
                  auth()->user()->type !== 'accountant')
            <div class="card ">
              <div class="card-body employee-detail-body fulls-card">
                <h5>{{ __('Vacations') }}</h5>
                <hr>
                <div class="row">
                  <form action="{{ route('employee.show', \Crypt::encrypt($employee->id)) }}" method="get">
                    <div class="row p-3">
                      <div class="col-md-6">
                        <label class="form-label" for="vacations_from">@lang('from')</label>
                        <input class="form-control" id="vacations_from" name="vacations_from" type="date"
                          value="{{ request()->has('vacations_from') ? request()->get('vacations_from') : '' }}">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label" for="vacations_to">@lang('to')</label>
                        <input class="form-control" id="vacations_to" name="vacations_to" type="date"
                          value="{{ request()->has('vacations_to') ? request()->get('vacations_to') : '' }}">
                      </div>
                      <div class="col-md-6 mt-3">
                        <button class="btn btn-primary" type="submit">@lang('Submit')</button>
                        <a class="btn btn-default"
                          href="{{ route('employee.show', \Crypt::encrypt($employee->id)) }}">@lang('Reset')</a>
                      </div>
                    </div>

                  </form>
                </div>
                <hr>
                <div class="row">
                  <div class="col-md-12">
                    <table class="table">
                      <thead>
                        <tr>
                          <th>{{ __('Id') }}</th>
                          <th>{{ __('Date') }}</th>
                          <th>{{ __('End Date') }}</th>
                          <th>{{ __('Occasion') }}</th>
                          <th>{{ __('Status') }}</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($vacations as $vacation)
                          <tr>
                            <td>{{ $vacation->id }}</td>
                            <td>{{ $vacation->date }}</td>
                            <td>{{ $vacation->end_date }}</td>
                            <td>{{ $vacation->occasion }}</td>
                            @if ($vacation->status == 0)
                              <td>{{ __('Declined') }}</td>
                            @elseif($vacation->status == 2)
                              <td>{{ __('Pending') }}</td>
                            @else
                              <td>{{ __('Accepted') }}</td>
                            @endif
                          </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>

                </div>
              </div>
            </div>
          @endif
        </div>

        <div class="col-sm-12 col-md-6">

          <div class="card ">
            <div class="card-body employee-detail-body fulls-card">
              <h5>{{ __('Attendance') }}</h5>
              <hr>
              <div class="row">
                <form action="{{ route('employee.show', \Crypt::encrypt($employee->id)) }}" method="get">
                  <div class="row p-3">
                    <div class="col-md-6">
                      <label class="form-label" for="attendance_from">@lang('from')</label>
                      <input class="form-control" id="attendance_from" name="attendance_from" type="date"
                        value="{{ request()->has('attendance_from') ? request()->get('attendance_from') : '' }}">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="attendence_to">@lang('to')</label>
                      <input class="form-control" id="attendence_to" name="attendence_to" type="date"
                        value="{{ request()->has('attendence_to') ? request()->get('attendence_to') : '' }}">
                    </div>
                    <div class="col-md-6 mt-3">
                      <button class="btn btn-primary" type="submit">@lang('Submit')</button>
                      <a class="btn btn-default"
                        href="{{ route('employee.show', \Crypt::encrypt($employee->id)) }}">@lang('Reset')</a>
                    </div>
                  </div>

                </form>
              </div>
              <hr>

              <div class="row">
                <h6>{{ __('Add Attendance') }}</h6>
                {{ Form::open(['route' => ['attendanceemployee.bulkattendance'], 'method' => 'post']) }}
                @php
                  $EmpAttendance = $employee->present_status(
                      $employee->id,
                      isset($_GET['date']) ? $_GET['date'] : date('Y-m-d'),
                  );
                @endphp
                <div class="row">
                  <div class="col-md-1">
                    <div class="form-group">
                      <div class="custom-control custom-checkbox mt-2">
                        <input {{ !empty($EmpAttendance) && $EmpAttendance->status == 'Present' ? 'checked' : '' }}
                          class="form-check-input present" id="present{{ $employee->id }}"
                          name="present-{{ $employee->id }}" type="checkbox">
                        <label class="custom-control-label" for="present{{ $employee->id }}"></label>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-8 present_check_in {{ empty($EmpAttendance) ? 'd-none' : '' }} ">
                    <div class="row">
                      <label class="col-md-2 form-label mt-2">{{ __('In') }}</label>
                      <div class="col-md-4">
                        <input class="form-control timepicker" name="in-{{ $employee->id }}" type="time"
                          value="{{ !empty($EmpAttendance) && $EmpAttendance->clock_in != '00:00:00' ? $EmpAttendance->clock_in : \Utility::getValByName('company_start_time') }}">
                      </div>

                      <label class="col-md-2 form-label mt-2" for="inputValue">{{ __('Out') }}</label>
                      <div class="col-md-4">
                        <input class="form-control timepicker" name="out-{{ $employee->id }}" type="time"
                          value="{{ !empty($EmpAttendance) && $EmpAttendance->clock_out != '00:00:00' ? $EmpAttendance->clock_out : \Utility::getValByName('company_end_time') }}">
                      </div>
                    </div>
                  </div>
                </div>
                <input name="date" type="hidden"
                  value="{{ isset($_GET['date']) ? $_GET['date'] : date('Y-m-d') }}">
                <input name="branch" type="hidden" value="{{ $employee->branch_id }}">
                <input name="department" type="hidden" value="{{ $employee->department_id }}">
                <input name="employee_id[]" type="hidden" value="{{ $employee->id }}">
                {{ Form::submit(__('Update'), ['class' => 'btn btn-primary']) }}
                {{ Form::close() }}
              </div>

              <hr>
              <div class="row">
                <div class="col-md-12">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>{{ __('Id') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Clock In') }}</th>
                        <th>{{ __('Clock Out') }}</th>

                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($attendance as $attend)
                        <tr>
                          <td>{{ $attend->id }}</td>
                          <td>{{ $attend->date }}</td>
                          <td>{{ $attend->clock_in }}</td>
                          <td>{{ $attend->clock_out }}</td>

                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>

              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6">

          <div class="card ">
            <div class="card-body employee-detail-body fulls-card">
              <h5>{{ __('Requests') }}</h5>
              <hr>
              <div class="row">
                <form action="{{ route('employee.show', \Crypt::encrypt($employee->id)) }}" method="get">
                  <div class="row p-3">
                    <div class="col-md-6">
                      <label class="form-label" for="attendance_from">@lang('from')</label>
                      <input class="form-control" id="request_dateFrom" name="request_dateFrom" type="date"
                        value="{{ request()->has('request_dateFrom') ? request()->get('request_dateFrom') : '' }}">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="request_dateTo">@lang('to')</label>
                      <input class="form-control" id="request_dateTo" name="request_dateTo" type="date"
                        value="{{ request()->has('request_dateTo') ? request()->get('request_dateTo') : '' }}">
                    </div>
                    <div class="col-md-6 mt-3">
                      <button class="btn btn-primary" type="submit">@lang('Submit')</button>
                      <a class="btn btn-default"
                        href="{{ route('employee.show', \Crypt::encrypt($employee->id)) }}">@lang('Reset')</a>
                    </div>
                  </div>

                </form>
              </div>
              <hr>
              <div class="row">
                <div class="col-md-12">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>{{ __('Id') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Hour') }}</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($requests as $request)
                        <tr>
                          <td>{{ $request->id }}</td>
                          <td>{{ $request->date }}</td>
                          <td>{{ $request->hour_number }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>

              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6">

          <div class="card ">
            <div class="card-body employee-detail-body fulls-card">
              <h5>{{ __('Salary One Demand') }}</h5>
              <hr>
              <div class="row">
                <form action="{{ route('employee.show', \Crypt::encrypt($employee->id)) }}" method="get">
                  <div class="row p-3">
                    <div class="col-md-6">
                      <label class="form-label" for="loan_dateFrom">@lang('from')</label>
                      <input class="form-control" id="loan_dateFrom" name="loan_dateFrom" type="date"
                        value="{{ request()->has('loan_dateFrom') ? request()->get('loan_dateFrom') : '' }}">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="loan_dateTo">@lang('to')</label>
                      <input class="form-control" id="loan_dateTo" name="loan_dateTo" type="date"
                        value="{{ request()->has('loan_dateTo') ? request()->get('loan_dateTo') : '' }}">
                    </div>
                    <div class="col-md-6 mt-3">
                      <button class="btn btn-primary" type="submit">@lang('Submit')</button>
                      <a class="btn btn-default"
                        href="{{ route('employee.show', \Crypt::encrypt($employee->id)) }}">@lang('Reset')</a>
                    </div>
                  </div>

                </form>
              </div>
              <hr>
              <div class="row">
                <div class="col-md-12">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>{{ __('Id') }}</th>
                        <th>{{ __('Amount') }}</th>
                        <th>{{ __('Status') }}</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($loans as $loan)
                        <tr>
                          <td>{{ $loan->id }}</td>
                          <td>{{ $loan->amount }}</td>
                          @if ($vacation->status == 0)
                            <td>{{ __('Declined') }}</td>
                          @elseif($vacation->status == 2)
                            <td>{{ __('Pending') }}</td>
                          @else
                            <td>{{ __('Accepted') }}</td>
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
    </div>
  </div>
@endsection
