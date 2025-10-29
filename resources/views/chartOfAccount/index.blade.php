@extends('layouts.admin')
@section('page-title')
  {{ __('Manage Chart of Accounts') }}
@endsection
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ __('Chart of Account') }}</li>
@endsection
@push('script-page')
  <script>
    $(document).on('change', '#type', function() {
      var type = $(this).val();
      $.ajax({
        url: '{{ route('charofAccount.subType') }}',
        type: 'POST',
        data: {
          "type": type,
          "_token": "{{ csrf_token() }}",
        },
        success: function(data) {
          $('#sub_type').empty();
          $.each(data, function(key, value) {
            $('#sub_type').append('<option value="' + key + '">' + value +
              '</option>');
          });
        }
      });
    });
  </script>
@endpush

@section('action-btn')
  <div class="float-end">
    @can('create chart of account')
      <a class="btn btn-sm btn-primary" data-ajax-popup="true" data-bs-toggle="tooltip" data-size="lg"
        data-title="{{ __('Create New Account') }}"
        data-url="{{ route('chart-of-account.create', ['main_type' => request()->query('main_type', 1)]) }}" href="#"
        title="{{ __('Create') }}">
        <i class="ti ti-plus"></i>
      </a>
    @endcan
  </div>
@endsection
@section('content')
  <div class="row">
    {{-- @foreach ($chartAccounts as $type => $accounts) --}}
    <div class="card-body table-border-style">
      <div class="table-responsive">
        <table class="table table-bordered">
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
            @foreach (getChartsOfAccountType() as $key => $chartOfAccountType)
              <tr class="table-primary">
                <td>{{ $chartOfAccountType->id }}00000000</td>
                <td colspan="6">{{ $chartOfAccountType->name }}</td>
              </tr>
              @foreach ($chartOfAccountType->getSubTypes as $key2 => $subAccount)
                <tr class="table-info">
                  <td>{{ $chartOfAccountType->id }}0{{ $loop->index + 1 }}000000</td>

                  <td colspan="6">{{ $subAccount->name }}</td>
                </tr>
                @foreach ($subAccount->childTypes as $key2 => $chieldSubAccount)
                  <tr class="table-success">
                    <td>{{ $chieldSubAccount->code }} </td>
                    <td colspan="6">{{ $chieldSubAccount->name }}</td>
                  </tr>

                  @foreach ($chieldSubAccount->getChartsOfAccounts as $account)
                    <tr>
                      <td>{{ $account->code }}</td>
                      <td><a href="{{ route('report.ledger') }}?account={{ $account->id }}">{{ $account->name }}</a>
                      </td>
                      <td>{{ !empty($account->subType) ? $account->subType->name : '-' }}</td>
                      <td>{{ !empty($account->chieldSubType) ? $account->chieldSubType->name : '-' }}
                      </td>
                      <td>
                        @if ($account->is_enabled == 1)
                          <span class="badge bg-success p-2 px-3 rounded">{{ __('Enabled') }}</span>
                        @else
                          <span class="badge bg-danger p-2 px-3 rounded">{{ __('Disabled') }}</span>
                        @endif
                      </td>
                      <td class="Action">
                        <div class="action-btn bg-info ms-2">
                          <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                            data-original-title="{{ __('Ledger Summary') }}"
                            href="{{ route('report.ledger') }}?account={{ $account->id }}&main_type={{ request()->query('main_type', 1) }}"
                            title="{{ __('View') }}">
                            <i class="ti ti-eye text-white"></i>
                          </a>
                        </div>
                        @can('edit chart of account')
                          <div class="action-btn bg-primary ms-2">
                            <a class="mx-3 btn btn-sm align-items-center" data-ajax-popup="true" data-bs-toggle="tooltip"
                              data-original-title="{{ __('Edit') }}" data-title="{{ __('Edit Account') }}"
                              data-url="{{ route('chart-of-account.edit', ['chart_of_account' => $account->id, 'main_type' => request()->query('main_type')]) }}"
                              href="#" title="{{ __('Edit') }}">
                              <i class="ti ti-pencil text-white"></i>
                            </a>
                          </div>
                        @endcan
                        @can('delete chart of account')
                          <div class="action-btn bg-danger ms-2">
                            {!! Form::open([
                                'method' => 'DELETE',
                                'route' => [
                                    'chart-of-account.destroy',
                                    ['chart_of_account' => $account->id, 'main_type' => request()->query('main_type')],
                                ],
                                'id' => 'delete-form-' . $account->id,
                            ]) !!}
                            <a class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip"
                              data-confirm-yes="document.getElementById('delete-form-{{ $account->id }}').submit();"
                              data-confirm="{{ __('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?') }}"
                              data-original-title="{{ __('Delete') }}" href="#" title="{{ __('Delete') }}">
                              <i class="ti ti-trash text-white"></i>
                            </a>
                            {!! Form::close() !!}
                          </div>
                        @endcan
                      </td>
                    </tr>
                  @endforeach
                @endforeach
              @endforeach
            @endforeach

          </tbody>
        </table>
      </div>
    </div>

  </div>
@endsection
