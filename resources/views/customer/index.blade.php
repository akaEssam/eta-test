@extends('layouts.admin')
@php
  //   $profile=asset(Storage::url('uploads/avatar/'));
  $profile = \App\Models\Utility::get_file('uploads/avatar');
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
      $("[name='shipping_floor']").val($("[name='billing_floor']").val());
      $("[name='shipping_landmark']").val($("[name='billing_landmark']").val());
      $("[name='shipping_placework']").val($("[name='billing_placework']").val());
      $("[name='shipping_additional_information']").val($("[name='billing_additional_information']").val());
    })
  </script>
@endpush
@section('page-title')
  {{ __('Manage Customers') }}
@endsection
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ __('Customer') }}</li>
@endsection

@section('action-btn')
  <div class="float-end">
    <a class="btn btn-sm btn-primary" data-ajax-popup="true" data-bs-toggle="tooltip" data-size="md"
      data-title="{{ __('Import customer CSV file') }}" data-url="{{ route('customer.file.import') }}" href="#"
      title="{{ __('Import') }}">
      <i class="ti ti-file-import"></i>
    </a>
    <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip" href="{{ route('customer.export') }}"
      title="{{ __('Export') }}">
      <i class="ti ti-file-export"></i>
    </a>

    <a class="btn btn-sm btn-primary" data-ajax-popup="true" data-bs-toggle="tooltip" data-size="lg"
      data-title="{{ __('Create Customer') }}"
      data-url="{{ route('customer.create', ['main_type' => request()->query('main_type', 1)]) }}" href="#"
      title="{{ __('Create') }}">
      <i class="ti ti-plus"></i>
    </a>
  </div>
@endsection

@section('content')
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body table-border-style
table-border-style">
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>
                  <th>#</th>
                  <th> {{ __('Type') }}</th>
                  <th> {{ __('Name') }}</th>
                  <th> {{ __('Contact') }}</th>
                  <th> {{ __('Email') }}</th>
                  <th> {{ __('Balance') }}</th>
                  <th> {{ __('Branch') }}</th>
                  {{-- <th> {{__('Last Login')}}</th> --}}
                  <th>{{ __('Action') }}</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($customers as $k => $customer)
                  <tr class="cust_tr" data-id="{{ $customer['id'] }}"
                    data-url="{{ route('customer.show', $customer['id']) }}" id="cust_detail">
                    <td class="Id">
                      @can('show customer')
                        <a class="btn btn-outline-primary"
                          href="{{ route('customer.show', [
                              'customer' => \Crypt::encrypt($customer['id']),
                              'main_type' => request()->query('main_type', 1),
                          ]) }}">
                          {{ AUth::user()->customerNumberFormat($customer['customer_id']) }}
                        </a>
                      @else
                        <a class="btn btn-outline-primary" href="#">
                          {{ AUth::user()->customerNumberFormat($customer['customer_id']) }}
                        </a>
                      @endcan
                    </td>
                    <td class="font-style">{{ $customer['customer_type'] }}</td>
                    <td class="font-style">{{ $customer['name'] }}</td>
                    <td>{{ $customer['contact'] }}</td>
                    <td>{{ $customer['email'] }}</td>
                    <td>{{ \Auth::user()->priceFormat($customer['balance']) }}</td>
                    <td>{{ $customer->Branchs->name ?? '' }}</td>

                    {{-- <td>
                                        {{ (!empty($customer->last_login_at)) ? $customer->last_login_at : '-' }}
                                    </td> --}}
                    <td class="Action">
                      <span>
                        @if ($customer['is_active'] == 0)
                          <i class="ti ti-lock" title="Inactive"></i>
                        @else
                          @can('show customer')
                            <div class="action-btn bg-info ms-2">
                              <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                                href="{{ route('customer.show', ['customer' => \Crypt::encrypt($customer['id']), 'main_type' => request()->query('main_type', 1)]) }}"
                                title="{{ __('View') }}">
                                <i class="ti ti-eye text-white text-white"></i>
                              </a>
                            </div>
                          @endcan
                          @can('edit customer')
                            <div class="action-btn bg-primary ms-2">
                              <a class="mx-3 btn btn-sm  align-items-center" data-ajax-popup="true" data-bs-toggle="tooltip"
                                data-size="lg" data-title="{{ __('Edit Customer') }}"
                                data-url="{{ route('customer.edit', ['customer' => $customer['id'], 'main_type' => request()->query('main_type', 1)]) }}"
                                href="#" title="{{ __('Edit') }}">
                                <i class="ti ti-pencil text-white"></i>
                              </a>
                            </div>
                          @endcan

                          @can('delete customer')
                            <div class="action-btn bg-danger ms-2">
                              {!! Form::open([
                                  'method' => 'DELETE',
                                  'url' => route('customer.destroy', [
                                      'customer' => $customer['id'],
                                      'main_type' => request()->query('main_type', 1),
                                  ]),
                                  'id' => 'delete-form-' . $customer['id'],
                              ]) !!}
                              <a class="mx-3 btn btn-sm  align-items-center bs-pass-para" data-bs-toggle="tooltip"
                                href="#" title="{{ __('Delete') }}"><i
                                  class="ti ti-trash text-white text-white"></i></a>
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
