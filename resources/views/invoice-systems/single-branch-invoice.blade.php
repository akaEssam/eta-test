@extends('layouts.admin')

@section('page-title')
  {{ __('Invoice') }}: {{ $data->invoice_number }}
@endsection
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item"><a href="{{ route('viewBranchInvoice.show', $branchId) }}">{{ __('Invoices System') }}</a>
  </li>
  <li class="breadcrumb-item">{{ __('Invoice') }}: {{ $data->invoice_number }}</li>
@endsection

@section('action-btn')
  @if ($data->status == 1)
    <a class="mx-3 btn btn-sm align-items-center btn-success" data-original-title="{{ __('Send') }}"
      data-title="{{ __('Show Invoice') }}" href="{{ route('viewBranchInvoice.send', ['invoiceId' => $data->id]) }}"
      title="{{ __('send to eta') }}">
      <i class="ti ti-send text-white"></i>
    </a>
  @endif
@endsection

@section('content')
  <div class="row mt-1">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table">
              <tbody>
                <tr>
                  <th>#</th>
                  <td>{{ $data->id }}</td>
                </tr>
                <tr>
                  <th>{{ __('Invoice Number') }}</th>
                  <td>{{ $data->invoice_number }}</td>
                </tr>
                <tr>
                  <th>{{ __('Date') }}</th>
                  <td>{{ \Carbon\Carbon::parse($data->invoice_date)->format('Y-m-d H:i:s') }}</td>
                </tr>
                <tr>
                  <th>{{ __('Subtotal') }}</th>
                  <td>{{ $data->invoice_subtotal }}</td>
                </tr>
                <tr>
                  <th>{{ __('Tax') }}</th>
                  <td>{{ $data->tax }}</td>
                </tr>
                <tr>
                  <th>{{ __('Service') }}</th>
                  <td>{{ $data->service }}</td>
                </tr>
                <tr>
                  <th>{{ __('Client') }}</th>
                  <td>{{ $data->user_name }}</td>
                </tr>
                <tr>
                  <th>{{ __('Discount') }}</th>
                  <td>{{ $data->discount }}</td>
                </tr>
                <tr>
                  <th>{{ __('Total') }}</th>
                  <td>{{ $data->invoice_total }}</td>
                </tr>
                <tr>
                  <th>{{ __('Refunded Amount') }}</th>
                  <td>{{ $data->refunded_amount }}</td>
                </tr>

              </tbody>
            </table>
          </div>

        </div>
      </div>
    </div>
  </div>
@endsection
