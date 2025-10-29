<div class="row mb-4">
  @foreach ($chartAccounts as $type => $accounts)
    <div class="col-lg-12 mb-4">
      <h5 class="text-muted">{{ $type }}</h5>
      <div class="row">
        @foreach ($accounts as $account)
          <div class="col-lg-12 mb-4">
            <div class="card">
              <table class="table">
                <thead>
                  <tr>
                    <th colspan="2" width="80%">
                      <h6> {{ $account['subType'] }}</h6>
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
                    <th>{{ __('Total') . ' ' . $account['subType'] }}</th>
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
