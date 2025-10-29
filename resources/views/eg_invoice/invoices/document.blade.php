@extends('layouts.admin')
@section('page-title')
  {{ __('Manage Invoices') }}
@endsection
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item"><a href="{{ url('EG-Invoice/invoices') }}">{{ __('Invoices') }}</a></li>
  <li class="breadcrumb-item">{{ $title }}</li>
@endsection
@push('script-page')
@endpush

@section('content')
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body table-border-style">
          <div class="table-responsive">

            <div class="col-12 p-3">
              <p><strong>{{ __('InternalID') }}</strong> : {{ $data->id }}</p>
              <p><strong>{{ __('Date Added') }}</strong> :
                {{ $data->created_at }}</p>
              <p><strong>{{ __('Amount') }}</strong> : {{ ceil($data->totalAmount) . ' EGP' }}</p>
            </div>

            <div class="col-12 p-3">
              <div class="table-responsive">
                <table class="table">
                  <thead>
                    <tr>
                      <th> {{ __('Id') }}</th>
                      <th> {{ __('Product Name') }}</th>
                      <th> {{ __('Quantity') }}</th>
                      <th> {{ __('Total') }}</th>
                    </tr>
                  </thead>
                  <tbody>

                    @php
                      $invoiceObj = json_decode($data->invoice_body, 1);
                      
                    @endphp

                    @foreach ($invoiceObj['documents'][0]['invoiceLines'] as $product)
                      <tr class="font-style">
                        <td class="Id">{{ $product['itemCode'] }}</td>
                        <td>{{ $product['description'] }}</td>
                        <td>{{ $product['quantity'] }}</td>
                        <td>{{ $product['salesTotal'] }} EGP </td>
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
@endsection
