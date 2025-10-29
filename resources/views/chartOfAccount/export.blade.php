@foreach ($data as $key => $chartOfAccountType)
  <div class="col-md-12">
    <div class="card">
      <div class="card-header alert alert-primary ">
        <h4>>{{ $chartOfAccountType->name }}</h4>
      </div>

      @foreach ($chartOfAccountType->getSubTypes as $key2 => $subAccount)
        <div class="card-header alert alert-info ">
          <h5>>>{{ $subAccount->name }}</h5>
        </div>
        @foreach ($subAccount->childTypes as $key2 => $chieldSubAccount)
          <div class="card-header alert alert-success">
            <h6>>>>{{ $chieldSubAccount->name }}</h6>
          </div>

          <div class="card-body table-border-style">
            <div class="table-responsive">
              <table class="table">
                <thead>
                  <tr>
                    <th> {{ __('Code') }}</th>
                    <th> {{ __('Name') }}</th>
                    <th> {{ __('Type') }}</th>
                    <th> {{ __('Sub Type') }}</th>
                    {{-- <th> {{__('Balance')}}</th> --}}
                    <th> {{ __('Status') }}</th>
                    <th width="10%"> {{ __('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($chieldSubAccount->getChartsOfAccounts as $account)
                    <tr>
                      <td>{{ $account->code }}</td>
                      <td><a
                          href="{{ route('report.ledger') }}?account={{ $account->id }}">{{ $account->name }}</a>
                      </td>
                      <td>
                        {{ !empty($account->subType) ? $account->subType->name : '-' }}
                      </td>
                      <td>
                        {{ !empty($account->chieldSubType) ? $account->chieldSubType->name : '-' }}
                      </td>

                      {{-- <td>
                                            @if (!empty($account->balance()) && $account->balance()['netAmount'] < 0)
                                                {{__('Dr').'. '.\Auth::user()->priceFormat(abs($account->balance()['netAmount']))}}
                                            @elseif(!empty($account->balance()) && $account->balance()['netAmount']>0)
                                                {{__('Cr').'. '.\Auth::user()->priceFormat($account->balance()['netAmount'])}}
                                            @else
                                                -
                                            @endif
                                        </td> --}}
                      <td>
                        @if ($account->is_enabled == 1)
                          <span
                            class="badge bg-success p-2 px-3 rounded">{{ __('Enabled') }}</span>
                        @else
                          <span
                            class="badge bg-danger p-2 px-3 rounded">{{ __('Disabled') }}</span>
                        @endif
                      </td>

                      <td class="Action">
                        <div class="action-btn bg-info ms-2">
                          <a class="mx-3 btn btn-sm align-items-center"
                            data-bs-toggle="tooltip"
                            data-original-title="{{ __('Ledger Summary') }}"
                            href="{{ route('report.ledger') }}?account={{ $account->id }}"
                            title="{{ __('View') }}">
                            <i class="ti ti-eye text-white"></i>
                          </a>
                        </div>
                        @can('edit chart of account')
                          <div class="action-btn bg-primary ms-2">
                            <a class="mx-3 btn btn-sm align-items-center"
                              data-ajax-popup="true" data-bs-toggle="tooltip"
                              data-original-title="{{ __('Edit') }}"
                              data-title="{{ __('Edit Account') }}"
                              data-url="{{ route('chart-of-account.edit', $account->id) }}"
                              href="#" title="{{ __('Edit') }}">
                              <i class="ti ti-pencil text-white"></i>
                            </a>
                          </div>
                        @endcan
                        @can('delete chart of account')
                          <div class="action-btn bg-danger ms-2">
                            {!! Form::open([
                                'method' => 'DELETE',
                                'route' => ['chart-of-account.destroy', $account->id],
                                'id' => 'delete-form-' . $account->id,
                            ]) !!}
                            <a class="mx-3 btn btn-sm align-items-center bs-pass-para"
                              data-bs-toggle="tooltip"
                              data-confirm-yes="document.getElementById('delete-form-{{ $account->id }}').submit();"
                              data-confirm="{{ __('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?') }}"
                              data-original-title="{{ __('Delete') }}"
                              href="#" title="{{ __('Delete') }}">
                              <i class="ti ti-trash text-white"></i>
                            </a>
                            {!! Form::close() !!}
                          </div>
                        @endcan
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        @endforeach
      @endforeach

    </div>
  </div>
@endforeach
