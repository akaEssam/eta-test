<div class="row mb-4">
  <div class="col-12 mb-4">
    <div class="card">
      <div class="card-body table-border-style">
        <div class="table-responsive">
          <table class="table table-flush">
            <thead>
              <tr>
                <th> {{ __('Account Code') }}</th>
                <th> {{ __('Account Name') }}</th>
                <th> {{ __('Debit Total') }} {!! '(' . ($year - 1) . ')' !!}</th>
                <th> {{ __('Credit Total') }} {!! '(' . ($year - 1) . ')' !!}</th>
                <th> {{ __('Debit Total') }}</th>
                <th> {{ __('Credit Total') }}</th>
                <th> {{ __('Debit Total') }} {{ __('Ending Balance') }}</th>
                <th> {{ __('Credit Total') }} {{ __('Ending Balance') }}
                </th>
                <th> {{ __('Ending Balance') }}</th>
                <th> {{ __('Account Natural') }}</th>
                <th> {{ __('Statment Name') }}</th>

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
                    $lastYear = getTrialBalanceForPreviousYear($item['id'], $year);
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

                  <td>
                    {{ __('Balance Sheet') }}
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
