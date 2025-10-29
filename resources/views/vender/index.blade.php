@extends('layouts.admin')
@php
  $profile = asset(Storage::url('uploads/avatar/'));
@endphp
@push('script-page')
  <script>
    $(document).on('click', '#billing_data', function() {
      $("[name='shipping_name']").val($("[name='billing_name']").val());
      $("[name='shipping_country']").val($("[name='billing_country']").val());
      $("[name='shipping_state']").val($("[name='billing_state']").val());
      $("[name='shipping_city']").val($("[name='billing_city']").val());
      $("[name='shipping_phone']").val($("[name='billing_phone']").val());
      $("[name='shipping_zip']").val($("[name='billing_zip']").val());
      $("[name='shipping_address']").val($("[name='billing_address']").val());
    })
  </script>
@endpush
@section('page-title')
  {{ __('Manage Vendors') }}
@endsection
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ __('Vendor') }}</li>
@endsection
@section('action-btn')
  <div class="float-end">
    <a class="btn btn-sm btn-primary" data-ajax-popup="true" data-bs-toggle="tooltip"
      data-url="{{ route('vender.file.import') }}" href="#" title="{{ __('Import') }}">
      <i class="ti ti-file-import"></i>
    </a>

    <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip" href="{{ route('vender.export') }}"
      title="{{ __('Export') }}">
      <i class="ti ti-file-export"></i>
    </a>
    @can('create vender')
      <a class="btn btn-sm btn-primary" data-ajax-popup="true" data-bs-toggle="tooltip" data-size="lg"
        data-title="{{ __('Create New Vendor') }}"
        data-url="{{ route('vender.create', ['main_type' => request()->query('main_type', 1)]) }}" href="#"
        title="{{ __('Create') }}">
        <i class="ti ti-plus"></i>
      </a>
    @endcan

  </div>
@endsection
@section('content')
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>
                  <th>#</th>
                  <th>{{ __('Name') }}</th>
                  <th>{{ __('Address') }}</th>
                  <th>{{ __('Tax Number') }}</th>
                  <th>{{ __('File Number') }}</th>
                  <th>{{ __('Tax Office') }}</th>
                  <th>{{ __('Contact') }}</th>
                  {{-- <th>{{ __('Email') }}</th>
                  <th>{{ __('Balance') }}</th>
                  <th>{{ __('Branch') }}</th>
                  <th>{{ __('Last Login At') }}</th> --}}
                  <th>{{ __('Action') }}</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($venders as $k => $Vender)
                  <tr class="cust_tr" id="vend_detail">
                    <td class="Id">
                      @can('show vender')
                        <a class="btn btn-outline-primary"
                          href="{{ route('vender.show', ['vender' => \Crypt::encrypt($Vender['id']), 'main_type' => request()->query('main_type', 1)]) }}">
                          {{ AUth::user()->venderNumberFormat($Vender['vender_id']) }}
                        </a>
                      @else
                        <a class="btn btn-outline-primary" href="#">
                          {{ AUth::user()->venderNumberFormat($Vender['vender_id']) }}
                        </a>
                      @endcan
                    </td>
                    <td>{{ $Vender['name'] }}</td>
                    <td>{{ $Vender['billing_address'] }}</td>
                    <td>{{ $Vender['tax_number'] }}</td>
                    <td>{{ $Vender['file_number'] }}</td>
                    <td>{{ $Vender['tax_office'] }}</td>
                    <td>{{ $Vender['contact'] }}</td>
                    {{-- <td>{{ $Vender['email'] }}</td>
                    <td>{{ \Auth::user()->priceFormat($Vender['balance']) }}</td>
                    <td>{{ $Vender->Branchs->name ?? '' }}</td>

                    <td>
                      {{ !empty($Vender->last_login_at) ? $Vender->last_login_at : '-' }}
                    </td> --}}
                    <td class="Action">
                      <span>
                        @if ($Vender['is_active'] == 0)
                          <i class="fa fa-lock" title="Inactive"></i>
                        @else
                          @can('show vender')
                            <div class="action-btn bg-info ms-2">
                              <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                                href="{{ route('vender.show', ['vender' => \Crypt::encrypt($Vender['id']), 'main_type' => request()->query('main_type', 1)]) }}"
                                title="{{ __('View') }}">
                                <i class="ti ti-eye text-white text-white"></i>
                              </a>
                            </div>
                          @endcan
                          @can('edit vender')
                            <div class="action-btn bg-primary ms-2">
                              <a class="mx-3 btn btn-sm align-items-center" data-ajax-popup="true" data-bs-toggle="tooltip"
                                data-original-title="{{ __('Edit') }}" data-size="lg"
                                data-title="{{ __('Edit Vendor') }}"
                                data-url="{{ route('vender.edit', ['vender' => $Vender['id'], 'main_type' => request()->query('main_type', 1)]) }}"
                                href="#" title="{{ __('Edit') }}">
                                <i class="ti ti-pencil text-white"></i>
                              </a>
                            </div>
                          @endcan
                          @can('delete vender')
                            <div class="action-btn bg-danger ms-2">
                              {!! Form::open([
                                  'method' => 'DELETE',
                                  'url' => route('vender.destroy', ['vender' => $Vender['id'], 'main_type' => request()->query('main_type', 1)]),
                                  'id' => 'delete-form-' . $Vender['id'],
                              ]) !!}

                              <a class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip"
                                data-confirm-yes="document.getElementById('delete-form-{{ $Vender['id'] }}').submit();"
                                data-confirm="{{ __('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?') }}"
                                data-original-title="{{ __('Delete') }}" href="#" title="{{ __('Delete') }}">
                                <i class="ti ti-trash text-white text-white"></i>
                              </a>
                              {!! Form::close() !!}
                            </div>
                          @endcan
                        @endif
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
