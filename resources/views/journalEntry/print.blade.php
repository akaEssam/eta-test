@extends('layouts.admin')
@section('page-title')
  {{ __('Journal Detail') }}
@endsection

@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item"><a href="{{ route('journal-entry.index') }}">{{ __('Journal Entry') }}</a></li>
  <li class="breadcrumb-item">
    {{ AUth::user()->journalNumberFormat($journalEntry->journal_id, \Carbon\Carbon::parse($journalEntry->date)->format('Y')) }}
  </li>
@endsection

@section('content')
  <div class="row" id="boxes">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <div class="invoice">
            <div class="invoice-print">
              <div class="row invoice-title mt-2">
                <div class="col-xs-12 col-sm-12 col-nd-6 col-lg-6 col-12">
                  <h2>{{ __('View Journal No') }}
                    {{ \AUth::user()->journalNumberFormat($journalEntry->journal_id, \Carbon\Carbon::parse($journalEntry->date)->format('Y')) }}
                  </h2>
                </div>
                <div class="col-xs-12 col-sm-12 col-nd-6 col-lg-6 col-12 d-flex justify-content-center">

                  <img src="{{ $img }}" width="100">
                </div>
                <div class="col-12">
                  <hr>
                </div>
              </div>
              <div class="row">

                <div class="col-md-6 text-end">
                  <small>
                    <strong>{{ __('Journal No') }} :</strong>
                    {{ \Auth::user()->journalNumberFormat($journalEntry->journal_id, \Carbon\Carbon::parse($journalEntry->date)->format('Y')) }}
                  </small><br>
                  <small>
                    <strong>{{ __('Journal Ref') }} :</strong>
                    {{ $journalEntry->reference }}
                  </small> <br>
                  <small>
                    <strong>{{ __('Journal Date') }} :</strong>
                    {{ \Auth::user()->dateFormat($journalEntry->date) }}
                  </small>
                </div>
              </div>

              <div class="row mt-4">
                <div class="col-md-12">
                  <div class="font-weight-bold">{{ __('Journal Account Summary') }}</div>
                  <div class="table-responsive mt-2">
                    <table class="table mb-0 ">
                      <tr>
                        <th class="text-dark" data-width="40">#</th>
                        <th class="text-dark">{{ __('Account') }}</th>
                        <th class="text-dark" width="25%">{{ __('Description') }}</th>
                        <th class="text-dark">{{ __('Debit') }}</th>
                        <th class="text-dark">{{ __('Credit') }}</th>
                        <th class="text-dark text-end">{{ __('Amount') }}</th>
                      </tr>

                      @foreach ($accounts as $key => $account)
                        <tr>
                          <td>{{ $key + 1 }}</td>
                          <td>
                            {{ !empty($account->accounts) ? $account->accounts->code . ' - ' . $account->accounts->name : '' }}
                          </td>
                          <td>{{ !empty($account->description) ? $account->description : '-' }}</td>
                          <td>{{ \Auth::user()->priceFormat($account->debit) }}</td>
                          <td>{{ \Auth::user()->priceFormat($account->credit) }}</td>
                          <td class="text-end">
                            @if ($account->debit != 0)
                              {{ \Auth::user()->priceFormat($account->debit) }}
                            @else
                              {{ \Auth::user()->priceFormat($account->credit) }}
                            @endif
                          </td>
                        </tr>
                      @endforeach

                      <tfoot>

                        <tr>
                          <td colspan="4"></td>
                          <td class="text-end"><b>{{ __('Total Credit') }}</b></td>
                          <td class="text-end">{{ \Auth::user()->priceFormat($journalEntry->totalCredit()) }}</td>
                        </tr>
                        <tr>
                          <td colspan="4"></td>
                          <td class="text-end"><b>{{ __('Total Debit') }}</b></td>
                          <td class="text-end">{{ \Auth::user()->priceFormat($journalEntry->totalDebit()) }}</td>
                        </tr>
                      </tfoot>
                    </table>
                  </div>
                  <div class="font-weight-bold">
                    {{ __('Description') }} : <br>
                  </div>
                  <small>{{ $journalEntry->description }}</small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

  <script src="{{ asset('js/jquery.min.js') }} "></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"
    integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

  <script>
    function closeScript() {
      setTimeout(function() {
        window.open(window.location, '_self').close();
      }, 1000);
    }

    $(window).on('load', function() {
      var element = document.getElementById('boxes');
      var opt = {
        filename: '{{ AUth::user()->journalNumberFormat($journalEntry->journal_id, \Carbon\Carbon::parse($journalEntry->date)->format('Y')) }}',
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
          format: 'A4'
        }
      };
      html2pdf().set(opt).from(element).save().then(closeScript);
    });
  </script>
@endsection
