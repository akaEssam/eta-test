@extends('layouts.admin')
@section('page-title')
  {{ __('Manage Invoices') }}
@endsection
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ $title }}</li>
@endsection
@push('script-page')
@endpush

@section('action-btn')
  <div class="float-end">
    {{-- @can('create eta invoices') --}}
    <a class="btn btn-sm btn-primary" data-ajax-popup="true" data-bs-toggle="tooltip"
      data-title="{{ __('Create New Invoice') }}" data-url="{{ url('EG-Invoice/invoices/create/Invoice') }}" href="#"
      title="{{ __('Create') }}">
      <i class="ti ti-plus"></i>
    </a>
    {{-- @endcan --}}
  </div>
@endsection

@php
  use Carbon\Carbon;
@endphp

@section('content')
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>
                  <th> {{ __('Id') }}</th>
                  <th> {{ __('Customer Name') }}</th>
                  <th> {{ __('Creation Date') }}</th>
                  <th> {{ __('Total') }}</th>
                  <th>{{ __('Reviewed') }}</th>
                  <th> {{ __('Status') }}</th>
                  <th width="10%"> {{ __('Action') }}</th>
                </tr>
              </thead>
              <tbody>

                @foreach ($data as $invoice)
                  @php
                    $invoiceObj = json_decode($invoice->invoice_body, 1);
                  @endphp

                  <tr class="font-style">
                    <td class="Id">{{ $invoice->id }}</td>
                    <td>{{ $invoiceObj['documents'][0]['receiver']['name'] ?? '' }}</td>
                    <td>{{ Carbon::parse($invoice->created_at)->format('Y-m-d h:i A') }} </td>
                    <td>{{ $invoice->totalAmount }} </td>
                    <td>{{ $invoice->is_reviewed ? __('Reviewed') : __('Waiting Review') }}</td>
                    <td>{{ $invoice->status == 0 ? __('Pending') : __('Sended') }}</td>

                    <td class="Action">
                      <span>
                        <div class="action-btn bg-info ms-2">
                          <a class="mx-3 btn btn-sm align-items-center"
                            href="{{ url('EG-Invoice/invoices/' . $invoice->id) }}" target="_blank">
                            <i class="ti ti-eye text-dark"></i>
                          </a>
                        </div>

                        @if ($invoice->is_reviewed)
                          <div class="action-btn bg-primary ms-2 text-white px-5">
                            <a class="mx-3 btn align-items-center text-white"
                              href="{{ url('EG-Invoice/submit-invoice/' . $invoice->id) }}">
                              {{ __('Submit') }}
                            </a>
                          </div>
                        @endif

                        <div class="action-btn bg-danger ms-2">
                          {!! Form::open([
                              'method' => 'DELETE',
                              'route' => ['e_invoice.invoices.destroy', $invoice->id],
                              'id' => 'delete-expense-' . $invoice->id,
                          ]) !!}

                          <a class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip"
                            data-confirm-yes="document.getElementById('delete-expense-{{ $invoice->id }}').submit();"
                            data-confirm="{{ __('Are You Sure?') }}|{{ __('This action can not be undone. Do you want to continue?') }}"
                            data-original-title="{{ __('Delete') }}" href="#" title="{{ __('Delete') }}">
                            <i class="ti ti-trash text-white"></i>
                          </a>
                        </div>

                      </span>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
            {{ $data->links() }}
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
