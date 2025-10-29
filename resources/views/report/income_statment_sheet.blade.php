@extends('layouts.admin')
@section('page-title')
  {{ __('Balance Sheet') }}
@endsection
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ __('Income Statement Sheet') }}</li>
@endsection
@push('script-page')
  <script type="text/javascript" src="{{ asset('js/html2pdf.bundle.min.js') }}"></script>
  <script>
    var filename = $('#filename').val();

    function saveAsPDF() {
      var element = document.getElementById('printableArea');
      var opt = {
        margin: 0.3,
        filename: filename,
        image: {
          type: 'jpeg',
          quality: 1
        },
        html2canvas: {
          scale: 4,
          dpi: 72,
          letterRendering: true
        },
        jsPDF: {
          unit: 'in',
          format: 'A2'
        }
      };
      html2pdf().set(opt).from(element).save();
    }
  </script>
@endpush

@section('action-btn')
  <div class="float-end">

    <a class="btn btn-sm btn-primary" data-original-title="{{ __('Download') }}" href="#"
      onclick="saveAsPDF()"data-bs-toggle="tooltip" title="{{ __('Download') }}">
      <span class="btn-inner--icon"><i class="ti ti-download"></i></span>
    </a>

    <a class="btn btn-sm btn-primary" href="{{ route('exportIncomeSheet') }}" title="{{ __('Export') }}">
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
    <div class="col-sm-12">
      <div class=" mt-2 " id="multiCollapseExample1">
        <div class="card">
          <div class="card-body">
            {{ Form::open(['route' => ['report.income.sheet'], 'method' => 'GET', 'id' => 'report_bill_summary']) }}
            <div class="row align-items-center justify-content-end">
              <div class="col-xl-10">
                <div class="row">

                  <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                    <div class="btn-box">
                    </div>
                  </div>

                  {{-- <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                    <div class="btn-box">
                    </div>
                  </div> --}}

                  <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                    <div class="btn-box">
                      {{ Form::label('start_date', __('Start Date'), ['class' => 'form-label']) }}
                      {{ Form::date('start_date', $filter['startDateRange'], ['class' => 'month-btn form-control']) }}
                    </div>
                  </div>
                  <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                    <div class="btn-box">
                      {{ Form::label('end_date', __('End Date'), ['class' => 'form-label']) }}
                      {{ Form::date('end_date', $filter['endDateRange'], ['class' => 'month-btn form-control']) }}
                    </div>
                  </div>

                  {{-- <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                    <div class="btn-box">
                      {{ Form::label('account', __('Company'), ['class' => 'form-label']) }}
                      {{ Form::select('company_id', $companies, isset($_GET['company_id']) ? $_GET['company_id'] : '', ['class' => 'form-control select']) }}
                    </div>
                  </div> --}}

                </div>
              </div>
              <div class="col-auto">
                <div class="row">
                  <div class="col-auto mt-4">

                    <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip" data-original-title="{{ __('apply') }}"
                      href="#" onclick="document.getElementById('report_bill_summary').submit(); return false;"
                      title="{{ __('Apply') }}">
                      <span class="btn-inner--icon"><i class="ti ti-search"></i></span>
                    </a>

                    <a class="btn btn-sm btn-danger " data-bs-toggle="tooltip" data-original-title="{{ __('Reset') }}"
                      href="{{ route('report.income.sheet') }}" title="{{ __('Reset') }}">
                      <span class="btn-inner--icon"><i class="ti ti-trash-off text-white-off "></i></span>
                    </a>

                  </div>

                </div>
              </div>
            </div>
          </div>
          {{ Form::close() }}
        </div>
      </div>
    </div>
  </div>

  <div id="printableArea">
    <div class="row mt-2">
      <div class="col">
        <input id="filename" type="hidden"
          value="{{ __('Income Statement Sheet') . ' ' . 'Report of' . ' ' . $filter['startDateRange'] . ' to ' . $filter['endDateRange'] }}">
        <div class="card p-4 mb-4">
          <h6 class="mb-0">{{ __('Report') }} :</h6>
          <h7 class="text-sm mb-0">{{ __('Balance Sheet') }}</h7>
        </div>
      </div>

      <div class="col">
        <div class="card p-4 mb-4">
          <h6 class="mb-0">{{ __('Duration') }} :</h6>
          <h7 class="text-sm mb-0">{{ $filter['startDateRange'] . ' to ' . $filter['endDateRange'] }}</h7>
        </div>
      </div>
    </div>

    <div class="row">
      @foreach ($chartAccounts as $type => $accounts)
        @php $totalNetAmount=0; @endphp

        @foreach ($accounts as $accountData)
          @foreach ($accountData['account'] as $account)
            @php $totalNetAmount+=$account['netAmount']; @endphp
          @endforeach
        @endforeach
        <div class="col">
          <div class="card p-4 mb-4">
            <h6 class="mb-0">{{ __('Total' . ' ' . $type) }}</h6>
            <h7 class="text-sm mb-0">
              @if ($totalNetAmount < 0)
                {{ __('Dr') . '. ' . \Auth::user()->priceFormat(abs($totalNetAmount)) }}
              @elseif($totalNetAmount > 0)
                {{ __('Cr') . '. ' . \Auth::user()->priceFormat($totalNetAmount) }}
              @else
                {{ \Auth::user()->priceFormat(0) }}
              @endif
            </h7>
          </div>
        </div>
      @endforeach
    </div>

    <div class="row mb-4">
      @foreach ($chartAccounts as $type => $accounts)
        <div class="col-lg-12 mb-4">
          <h5 class="text-muted">{{ __($type) }}</h5>
          <div class="row">
            @foreach ($accounts as $account)
              <div class="col-lg-12 mb-4">
                <div class="card">
                  <table class="table">
                    <thead>
                      <tr>
                        <th colspan="2" width="80%">
                          <h6> {{ __($account['subType']) }}</h6>
                        </th>
                      </tr>
                      <tr>
                        <th width="80%"> {{ __('Account') }}</th>
                        <th> {{ __('Amount') }}</th>
                      </tr>
                    </thead>
                    <tbody class="balance-sheet-body">
                      @php
                        $totalCredit = 0;
                        $totalDebit = 0;
                      @endphp
                      @foreach ($account['account'] as $record)
                        @php
                          $totalCredit += $record['totalCredit'];
                          $totalDebit += $record['totalDebit'];
                        @endphp
                        <tr>
                          <td>{{ $record['account_name'] }}</td>
                          <td>
                            @if ($record['netAmount'] < 0)
                              {{ __('Dr') . '. ' . \Auth::user()->priceFormat(abs($record['netAmount'])) }}
                            @elseif($record['netAmount'] > 0)
                              {{ __('Cr') . '. ' . \Auth::user()->priceFormat($record['netAmount']) }}
                            @else
                              {{ \Auth::user()->priceFormat(0) }}
                            @endif
                          </td>
                        </tr>
                      @endforeach

                    </tbody>
                    <thead>
                      <tr>
                        <th>{{ __('Total') . ' ' . __($account['subType']) }}</th>
                        <th>
                          @php $total= $totalCredit-$totalDebit; @endphp
                          @if ($total < 0)
                            {{ __('Dr') . '. ' . \Auth::user()->priceFormat(abs($total)) }}
                          @elseif($total > 0)
                            {{ __('Cr') . '. ' . \Auth::user()->priceFormat($total) }}
                          @else
                            {{ \Auth::user()->priceFormat(0) }}
                          @endif
                        </th>
                      </tr>
                    </thead>
                  </table>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      @endforeach
    </div>
  </div>
@endsection
