<div class="row mb-4">
  <div class="col-12 mb-4">
    <div class="card">
      <div class="card-body table-border-style">
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th> #</th>
                <th> {{ __('Transaction Date') }}</th>
                <th> {{ __('Create At') }}</th>
                <th> {{ __('Description') }}</th>
                <th> {{ __('Debit') }}</th>
                <th> {{ __('Credit') }}</th>
                <th> {{ __('Balance') }}</th>
              </tr>
            </thead>
            <tbody>
              @php
                $balance = 0;
                $debit = 0;
                $credit = 0;
              @endphp
              @foreach ($journalItems as $item)
                <tr>
                  <td class="Id">
                    <a class="btn btn-outline-primary"
                      href="{{ route('journal-entry.show', $item->journal) }}">{{ Auth::user()->journalNumberFormat($item->journal_id, \Carbon\Carbon::parse($journalEntry->date)->format('Y')) }}</a>
                  </td>

                  <td>{{ \Auth::user()->dateFormat($item->transaction_date) }}
                  </td>
                  <td>{{ \Auth::user()->dateFormat($item->created_at) }}</td>
                  <td>
                    {{ !empty($item->description) ? $item->description : '-' }}
                  </td>
                  <td>{{ \Auth::user()->priceFormat($item->debit) }}</td>
                  <td>{{ \Auth::user()->priceFormat($item->credit) }}</td>
                  <td>
                    @if ($item->debit > 0)
                      @php $debit+=$item->debit @endphp
                    @else
                      @php $credit+=$item->credit @endphp
                    @endif

                    @php $balance= $credit-$debit @endphp
                    @if ($balance > 0)
                      {{ __('Cr') . '. ' . \Auth::user()->priceFormat($balance) }}
                    @elseif($balance < 0)
                      {{ __('Dr') . '. ' . \Auth::user()->priceFormat(abs($balance)) }}
                    @else
                      {{ \Auth::user()->priceFormat(0) }}
                    @endif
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
