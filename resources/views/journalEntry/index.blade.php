@extends('layouts.admin')
@section('page-title')
  {{ __('Manage Journal Entry') }}
@endsection

@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ __('Journal Entry') }}</li>
@endsection

@section('action-btn')
  <div class="float-end">
    @can('create journal entry')
      <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip" data-title="{{ __('Create New Journal') }}"
        href="{{ route('journal-entry.create', ['main_type' => request()->query('main_type', 1)]) }}"
        title="{{ __('Create') }}">
        <i class="ti ti-plus"></i>
      </a>
    @endcan

    <a class="btn btn-sm btn-primary" href="{{ route('exportJournalsBalance') }}" title="{{ __('Export') }}">
      <svg class="icon icon-tabler icon-tabler-arrow-big-down-line" fill="none" height="24" stroke-linecap="round"
        stroke-linejoin="round" stroke-width="2" stroke="currentColor" viewBox="0 0 24 24" width="24"
        xmlns="http://www.w3.org/2000/svg">
        <path d="M0 0h24v24H0z" fill="none" stroke="none"></path>
        <path
          d="M15 12h3.586a1 1 0 0 1 .707 1.707l-6.586 6.586a1 1 0 0 1 -1.414 0l-6.586 -6.586a1 1 0 0 1 .707 -1.707h3.586v-6h6v6z">
        </path>
        <path d="M15 3h-6"></path>
      </svg>
    </a>
  </div>
@endsection

@section('content')
  <div class="row">
    <div class="col-xl-12">
      <div class="card">
        <div class="card-body table-border-style">
          <div>
            {{-- <form action="{{ URL::to('journal-entry') }}">
              <div class="row my-3">
                <div class="col-xl-10">
                  <div class="form-group">
                    <label class="form-label" for="companyId">@lang('company')</label>
                    <select class="form-control" id="companyId" name="company_id">
                      <option disabled selected>@lang('Select company')</option>
                      @foreach ($companies as $company)
                        <option {{ request('company_id') == $company->id ? 'selected' : '' }}
                          {{ session('company_id') == $company->id && !request('company_id') ? 'selected' : '' }}
                          value="{{ $company->id }}">
                          {{ $company->name_en }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="col-xl-2">
                  <button class="btn btn-sm btn-primary mt-4" title="Filter">
                    <i class="ti ti-eye"></i>
                  </button>
                  @if (request()->has('company_id'))
                    <a class="btn btn-sm btn-danger mt-4" href="{{ URL::to('journal-entry') }}" title="reset">
                      <i class="ti ti-x"></i>
                    </a>
                  @endif
                </div>
              </div>
            </form> --}}
          </div>
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>
                  <th> {{ __('Journal ID') }}</th>
                  <th> {{ __('Journal Type') }}</th>
                  <th> {{ __('Date') }}</th>
                  <th> {{ __('Amount') }}</th>
                  <th> {{ __('Description') }}</th>
                  <th> {{ __('Company') }}</th>
                  <th> {{ __('Status') }}</th>
                  @can('edit journal entry')
                    <th> {{ __('Change Status') }}</th>
                  @endcan
                  <th width="10%"> {{ __('Action') }}</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($journalEntries as $journalEntry)
                  <tr>
                    <td class="Id">
                      <a class="btn btn-outline-primary"
                        href="{{ route('journal-entry.show', [
                            'main_type' => request()->query('main_type', 1),
                            'journal_entry' => $journalEntry->id,
                        ]) }}">{{ AUth::user()->journalNumberFormat($journalEntry->journal_id, \Carbon\Carbon::parse($journalEntry->date)->format('Y')) }}</a>
                    </td>
                    <td>{{ Auth::user()->dateFormat($journalEntry->date) }}</td>
                    <td>
                      @switch($journalEntry->journal_type)
                        @case(1)
                          قيد يومية
                        @break

                        @case(2)
                          معاملات بنكية
                        @break

                        @case(3)
                          قيد ايرادات
                        @break

                        @case(1)
                          قيد مصروفات
                        @break

                        @default
                          قيد مصروفات
                        @break
                      @endswitch
                    </td>
                    <td>
                      {{ \Auth::user()->priceFormat($journalEntry->totalCredit()) }}
                    </td>
                    <td>{{ !empty($journalEntry->description) ? $journalEntry->description : '-' }}</td>
                    <td>{{ $journalEntry->company->name_en ?? '' }}</td>
                    <td>@php  echo ($journalEntry->status == 0)?__('pending'):($journalEntry->status == 2 ? __('confirmed'):__('approved'))@endphp </td>

                    @can('edit journal entry')
                      @if ($journalEntry->status == 0)
                        <td>
                          <div class="action-btn bg-success ms-2">
                            <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                              data-original-title="{{ __('Approve') }}" data-title="{{ __('Approve Journal') }}"
                              href="{{ route('journal-entry.approve', [
                                  'main_type' => request()->query('main_type', 1),
                                  'id' => $journalEntry->id,
                              ]) }}"
                              title="{{ __('Approve Journal') }}">
                              <i class="ti ti-pencil text-white"></i>
                            </a>
                          </div>

                        </td>
                      @elseif($journalEntry->status == 1)
                        <td>
                          <div class="action-btn bg-success ms-2">
                            <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                              data-original-title="{{ __('Confirm') }}" data-title="{{ __('Confirm Journal') }}"
                              href="{{ route('journal-entry.confirm', [
                                  'main_type' => request()->query('main_type', 1),
                                  'id' => $journalEntry->id,
                              ]) }}"
                              title="{{ __('Confirm Journal') }}">
                              <i class="ti ti-check text-white"></i>
                            </a>
                          </div>

                        </td>
                      @else
                        <td></td>
                      @endif
                    @endcan
                    <td>
                      @can('edit journal entry')
                        <div class="action-btn bg-primary ms-2">
                          <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                            data-original-title="{{ __('Edit') }}" data-title="{{ __('Edit Journal') }}"
                            href="{{ route('journal-entry.edit', [
                                'main_type' => request()->query('main_type', 1),
                                'journal_entry' => $journalEntry->id,
                            ]) }}"
                            title="{{ __('Edit') }}">
                            <i class="ti ti-pencil text-white"></i>
                          </a>
                        </div>
                      @endcan
                      @can('delete journal entry')
                        <div class="action-btn bg-danger ms-2">
                          {!! Form::open([
                              'method' => 'DELETE',
                              'route' => [
                                  'journal-entry.destroy',
                                  [
                                      'main_type' => request()->query('main_type', 1),
                                      'journal_entry' => $journalEntry->id,
                                  ],
                              ],
                              'id' => 'delete-form-' . $journalEntry->id,
                          ]) !!}

                          <a class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip"
                            data-confirm-yes="document.getElementById('delete-form-{{ $journalEntry->id }}').submit();"
                            data-confirm="{{ __('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?') }}"
                            data-original-title="{{ __('Delete') }}" href="#" title="{{ __('Delete') }}">
                            <i class="ti ti-trash text-white"></i>
                          </a>
                          {!! Form::close() !!}
                        </div>
                      @endcan
                    </td>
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
