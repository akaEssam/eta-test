@extends('layouts.admin')
@section('page-title')
  {{ __('Manage Invoice Types') }}
@endsection
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ __('Invoice Types') }}</li>
@endsection
@section('action-btn')
  <div class="float-end">
    {{-- @can('create invoice types') --}}
    <a class="btn btn-sm btn-primary" data-ajax-popup="true" data-bs-toggle="tooltip"
      data-title="{{ __('Create Invoice Type') }}" data-url="{{ route('invoice-types.create') }}" href="#"
      title="{{ __('Create') }}">
      <i class="ti ti-plus"></i>
    </a>
    {{-- @endcan --}}
  </div>
@endsection

@section('content')
  <div class="row">
    <div class="col-3">
      {{-- @include('layouts.account_setup') --}}
    </div>
    <div class="col-12">
      <div class="card">
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>
                  <th> {{ __('Name') }}</th>
                  <th> {{ __('From Account') }}</th>
                  <th> {{ __('To Account') }}</th>
                  <th width="10%"> {{ __('Action') }}</th>
                </tr>
              </thead>

              <tbody>
                @foreach ($types as $type)
                  <tr class="font-style">
                    <td>{{ $type->name }}</td>
                    <td>{{ $type->fromAccount?->name ?? '' }}</td>
                    <td>{{ $type->toAccount?->name ?? '' }}</td>

                    <td class="Action">
                      <span>
                        {{-- @can('edit invoice types') --}}
                        <div class="action-btn bg-primary ms-2">
                          <a class="mx-3 btn btn-sm align-items-center" data-ajax-popup="true" data-bs-toggle="tooltip"
                            data-original-title="{{ __('Edit') }}" data-title="{{ __('Edit Invoice Types') }}"
                            data-url="{{ route('invoice-types.edit', $type->id) }}" href="#"
                            title="{{ __('Edit') }}">
                            <i class="ti ti-pencil text-white"></i>
                          </a>
                        </div>
                        {{-- @endcan
                        @can('delete invoice types') --}}
                        <div class="action-btn bg-danger ms-2">
                          {!! Form::open([
                              'method' => 'DELETE',
                              'route' => ['invoice-types.destroy', $type->id],
                              'id' => 'delete-form-' . $type->id,
                          ]) !!}
                          <a class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip"
                            data-confirm-yes="document.getElementById('delete-form-{{ $type->id }}').submit();"
                            data-confirm="{{ __('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?') }}"
                            data-original-title="{{ __('Delete') }}" href="#" title="{{ __('Delete') }}">
                            <i class="ti ti-trash text-white"></i>
                          </a>
                          {!! Form::close() !!}
                        </div>
                        {{-- @endcan --}}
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
