@extends('layouts.admin')
@section('page-title')
  {{ __('Manage Company') }}
@endsection
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ __('Companies') }}</li>
@endsection

@section('action-btn')
  <div class="float-end">
    @can('create branch')
      <a class="btn btn-sm btn-primary" data-ajax-popup="true" data-bs-toggle="tooltip"
        data-title="{{ __('Create New Company') }}" data-url="{{ route('companies.create') }}" href="#"
        title="{{ __('Create') }}">
        <i class="ti ti-plus"></i>
      </a>
    @endcan
  </div>
@endsection

@section('content')
  <div class="row">
    {{-- <div class="col-3">
      @include('layouts.hrm_setup')
    </div> --}}
    <div class="col-12">
      <div class="card">
        <div class="card-body table-border-style">

          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>
                  <th>{{ __('Company') }}</th>
                  <th width="200px">{{ __('Action') }}</th>
                </tr>
              </thead>
              <tbody class="font-style">
                @foreach ($companies as $company)
                  <tr>
                    <td>{{ $company->name_en }}</td>
                    <td class="Action text-end">
                      <span>
                        @can('edit branch')
                          <div class="action-btn bg-primary ms-2">

                            <a class="mx-3 btn btn-sm align-items-center" data-ajax-popup="true" data-bs-toggle="tooltip"
                              data-original-title="{{ __('Edit') }}" data-title="{{ __('Edit Company') }}"
                              data-url="{{ route('companies.edit', $company->id) }}" href="#"
                              title="{{ __('Edit') }}"><i class="ti ti-pencil text-white"></i></a>
                          </div>
                        @endcan

                        @can('delete branch')
                          <div class="action-btn bg-danger ms-2">
                            {!! Form::open([
                                'method' => 'DELETE',
                                'route' => ['companies.destroy', $company->id],
                                'id' => 'delete-form-' . $company->id,
                            ]) !!}

                            <a class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip"
                              data-confirm-yes="document.getElementById('delete-form-{{ $company->id }}').submit();"
                              data-confirm="{{ __('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?') }}"
                              data-original-title="{{ __('Delete') }}" href="#" title="{{ __('Delete') }}"><i
                                class="ti ti-trash text-white text-white"></i></a>
                            {!! Form::close() !!}
                          </div>
                        @endcan
                      </span>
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
