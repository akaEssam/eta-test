@extends('layouts.admin')
@section('page-title')
  {{ __('Trial Balance') }}
@endsection
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ __('Trial Balance') }}</li>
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

  </div>
@endsection

@section('content')
  <div class="row">
    <div class="col-sm-12">
      <div class="mt-2 " id="multiCollapseExample1">
        <div class="card">
          <div class="card-body">
            {{ Form::open(['route' => ['trial.balance'], 'method' => 'GET', 'id' => 'report_trial_balance']) }}
            <div class="row align-items-center justify-content-end">
              <div class="col-xl-10">
                <div class="row">
                  <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                    <div class="btn-box">
                    </div>
                  </div>
                  {{--
                  <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                    <div class="btn-box">
                    </div>
                  </div> --}}
                  <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                    <div class="btn-box">
                      {{ Form::label('start_date', __('Start Date'), ['class' => 'form-label']) }}
                      {{ Form::date('start_date', $filter['startDateRange'], ['class' => 'month-btn form-control']) }}
                    </div>
                  </div>

                  {{-- <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12 me-2">
                                        <div class="btn-box">
                                            {{ Form::label('year', __('Select Year'), ['class' => 'form-label']) }}
                                            {{ Form::select('year', $years, Request()->year ?? date('Y'), ['class' => 'form-control select year_date', 'placeholder' => __('Select Year')]) }}

                                        </div>
                                    </div> --}}

                  <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                    <div class="btn-box">
                      {{ Form::label('end_date', __('End Date'), ['class' => 'form-label']) }}
                      {{ Form::date('end_date', $filter['endDateRange'], ['class' => 'month-btn form-control']) }}
                    </div>
                  </div>
                  {{--
                  <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                    <div class="btn-box">
                      {{ Form::label('account', __('Company'), ['class' => 'form-label']) }}
                      {{ Form::select('company_id', $companies, isset($_GET['company_id']) ? $_GET['company_id'] : '', ['class' => 'form-control select']) }}
                    </div>
                  </div> --}}

                </div>
              </div>
              <div class="col-auto mt-4">
                <div class="row">
                  <div class="col-auto">

                    <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip" data-original-title="{{ __('apply') }}"
                      href="#" onclick="document.getElementById('report_trial_balance').submit(); return false;"
                      title="{{ __('Apply') }}">
                      <span class="btn-inner--icon"><i class="ti ti-search"></i></span>
                    </a>

                    <a class="btn btn-sm btn-danger " data-bs-toggle="tooltip" data-original-title="{{ __('Reset') }}"
                      href="{{ route('trial.balance') }}" title="{{ __('Reset') }}">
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
          value="{{ __('Trial Balance') . ' ' . 'Report of' . ' ' . $filter['startDateRange'] . ' to ' . $filter['endDateRange'] }}">
        <div class="card p-4 mb-4">
          <h6 class="mb-0">{{ __('Report') }} :</h6>
          <h7 class="text-sm mb-0">{{ __('Trial Balance Summary') }}</h7>
        </div>
      </div>

      <div class="col">
        <div class="card p-4 mb-4">
          <h6 class="mb-0">{{ __('Duration') }} :</h6>
          <h7 class="text-sm mb-0">{{ $filter['startDateRange'] . ' to ' . $filter['endDateRange'] }}</h7>
        </div>
      </div>
    </div>
    @if (!empty($account))
      <div class="row mt-4">
        <div class="col">
          <div class="card p-4 mb-4">
            <h6 class="mb-0">{{ __('Total Credit') }} :</h6>
            <h7 class="text-sm mb-0">0</h7>
          </div>
        </div>
        <div class="col">
          <div class="card p-4 mb-4">
            <h6 class="mb-0">{{ __('Total Debit') }} :</h6>
            <h7 class="text-sm mb-0">0</h7>
          </div>
        </div>
      </div>
    @endif
    <div class="row mb-4">
      <div class="col-12 mb-4">
        <div class="card">
          <div class="card-body table-border-style">
            <div class="table-responsive">
              <table class="table table-bordered text-center">
                <thead>
                  <tr>
                    <th rowspan="2"> {{ __('Account Code') }}</th>
                    <th rowspan="2"> {{ __('Account Name') }}</th>
                    <th class="text-center" colspan="2"> {{ __('Begining Balance') }} {!! '( 1/1/' . $year . ')' !!}</th>
                    <th colspan="2"> {{ __('Movement During the Year') }}</th>
                    <th colspan="3"> {{ __('Ending Balance') }}</th>
                    <th rowspan="2"> {{ __('Account Natural') }}</th>

                  </tr>
                  <tr>

                    <th> {{ __('Debit') }}</th>
                    <th> {{ __('Credit') }}</th>
                    <th> {{ __('Debit') }}</th>
                    <th> {{ __('Credit') }}</th>
                    <th> {{ __('Debit') }}</th>
                    <th> {{ __('Credit') }}</th>
                    <th> {{ __('Ending Balance') }}</th>

                  </tr>
                </thead>
                <tbody>
                  @php
                    $debitTotal = 0;
                    $creditTotal = 0;
                    $debitTotalLast = 0;
                    $creditTotalLast = 0;
                  @endphp
                  @foreach ($journalItem as $item)
                    @php
                      $debitCurrentTotal = 0;
                      $creditCurrentTotal = 0;
                      $debitCurrentTotalLast = 0;
                      $creditCurrentTotalLast = 0;

                      $totalCredititem = 0;
                      $totalDebititem = 0;

                      $totalCredititemLast = 0;
                      $totalDebititemLast = 0;
                    @endphp

                    <tr>
                      <td>{{ $item['code'] }}</td>
                      <td>{{ $item['name'] }}</td>

                      @php
                        $lastYear = getTrialBalanceForPreviousYear($item['id'], $year, $startDate);
                      @endphp
                      <td>
                        @php   $totalDebititemLast = $lastYear['totalDebit']; @endphp
                        @if ($lastYear['netAmount'] < 0)
                          @php
                            $debitTotalLast += abs($lastYear['netAmount']);
                            $debitCurrentTotalLast = abs($lastYear['netAmount']);

                          @endphp
                          {{-- {{ \Auth::user()->priceFormat(abs($lastYear['netAmount'])) }} --}}
                          {{ \Auth::user()->priceFormat($lastYear['totalDebit']) }}
                        @else
                          {{ \Auth::user()->priceFormat($lastYear['totalDebit']) }}
                        @endif
                      </td>
                      <td>
                        @php     $totalCredititemLast = $lastYear['totalCredit']; @endphp

                        @if ($item['netAmount'] > 0)
                          @php
                            $creditTotalLast += $lastYear['netAmount'];
                            $creditCurrentTotalLast = $lastYear['netAmount'];

                          @endphp
                          {{-- {{ \Auth::user()->priceFormat($lastYear['netAmount']) }} --}}
                          {{ \Auth::user()->priceFormat($lastYear['totalCredit']) }}
                        @else
                          {{ \Auth::user()->priceFormat($lastYear['totalCredit']) }}
                        @endif
                      </td>

                      <td>
                        @php
                          $totalDebititem = $item['totalDebit'];
                        @endphp
                        @if ($item['netAmount'] < 0)
                          @php
                            $debitTotal += abs($item['netAmount']);
                            $debitCurrentTotal = abs($item['netAmount']);
                          @endphp
                          {{-- {{ \Auth::user()->priceFormat(abs($item['netAmount'])) }} --}}
                          {{ \Auth::user()->priceFormat($item['totalDebit']) }}
                        @else
                          {{ \Auth::user()->priceFormat($item['totalDebit']) }}
                        @endif
                      </td>
                      <td>
                        @php
                          $totalCredititem = $item['totalCredit'];
                          $totalDebititemLast = $lastYear['totalDebit'];
                        @endphp
                        @if ($item['netAmount'] > 0)
                          @php
                            $creditTotal += $item['netAmount'];
                            $creditCurrentTotal = $item['netAmount'];
                          @endphp
                          {{ \Auth::user()->priceFormat($item['totalCredit']) }}
                        @else
                          {{ \Auth::user()->priceFormat($item['totalCredit']) }}
                        @endif
                      </td>

                      @php
                        $tmpDebitSingle = 0;
                        $tmpCreditSingle = 0;
                        $tmpDebitSingle = $totalDebititemLast + $totalDebititem;
                        $tmpCreditSingle = $totalCredititemLast + $totalCredititem;

                        $tmpDebit = 0;
                        $tmpCredit = 0;
                        $totalBalance = 0;
                        $operation = '';
                        $tmpDebit = $debitCurrentTotalLast + $debitCurrentTotal;
                        $tmpCredit = $creditCurrentTotalLast + $creditCurrentTotal;

                        if ($tmpDebit > $tmpCredit) {
                            $totalBalance = $tmpDebit - $tmpCredit;
                            $operation = __('Debit');
                        } else {
                            $totalBalance = $tmpCredit - $tmpDebit;
                            $operation = __('Credit');
                        }
                      @endphp

                      <td>
                        @php
                          echo \Auth::user()->priceFormat($tmpDebitSingle);

                        @endphp
                      </td>

                      <td>
                        @php
                          echo \Auth::user()->priceFormat($tmpCreditSingle);

                        @endphp
                      </td>

                      <td>
                        {{ \Auth::user()->priceFormat($totalBalance) }}
                      </td>

                      <td>
                        {{ $operation }}
                      </td>

                    </tr>
                  @endforeach
                </tbody>
                {{-- <tfooter>
                                    <td class="text-dark">{{__('Total')}}</td>
                                    <td  class="text-dark">{{\Auth::user()->priceFormat($debitTotalLast)}} </td>
                                    <td  class="text-dark"> {{\Auth::user()->priceFormat($creditTotalLast)}}</td>
                                    <td  class="text-dark">{{\Auth::user()->priceFormat($debitTotal)}}</td>
                                    <td  class="text-dark">{{\Auth::user()->priceFormat($creditTotal)}}</td>
                                </tfooter> --}}
              </table>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
