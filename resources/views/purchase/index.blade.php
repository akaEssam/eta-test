@extends('layouts.admin')
@section('page-title')
  {{ __('Manage Purchase') }}
@endsection
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ __('Purchase') }}</li>
@endsection
@push('script-page')
  <script>
    $('.copy_link').click(function(e) {
      e.preventDefault();
      var copyText = $(this).attr('href');

      document.addEventListener('copy', function(e) {
        e.clipboardData.setData('text/plain', copyText);
        e.preventDefault();
      }, true);

      document.execCommand('copy');
      show_toastr('Success', "{{ __('Url copied to clipboard') }}", 'success');
    });
  </script>
@endpush

@section('action-btn')
  <div class="float-end">

    {{--        <a href="{{ route('bill.export') }}" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="{{__('Export')}}"> --}}
    {{--            <i class="ti ti-file-export"></i> --}}
    {{--        </a> --}}

    @can('create purchase')
      <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip" href="{{ route('purchase.create', 0) }}"
        title="{{ __('Create') }}">
        <i class="ti ti-plus"></i>
      </a>
    @endcan
  </div>
@endsection

@section('content')
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>
                  <th> {{ __('Purchase') }}</th>
                  <th> {{ __('Vendor') }}</th>
                  <th> {{ __('Category') }}</th>
                  <th> {{ __('Purchase Date') }}</th>
                  <th>{{ __('Status') }}</th>
                  @if (Gate::check('edit purchase') || Gate::check('delete purchase') || Gate::check('show purchase'))
                    <th> {{ __('Action') }}</th>
                  @endif
                </tr>
              </thead>
              <tbody>

                @foreach ($purchases as $purchase)
                  <tr>
                    <td class="Id">
                      <a class="btn btn-outline-primary"
                        href="{{ route('purchase.show', \Crypt::encrypt($purchase->id)) }}">{{ Auth::user()->purchaseNumberFormat($purchase->purchase_id) }}</a>

                    </td>

                    <td> {{ !empty($purchase->vender) ? $purchase->vender->name : '' }} </td>

                    <td>{{ !empty($purchase->category) ? $purchase->category->name : '' }}</td>
                    <td>{{ Auth::user()->dateFormat($purchase->purchase_date) }}</td>

                    <td>
                      @if ($purchase->status == 0)
                        <span
                          class="purchase_status badge bg-secondary p-2 px-3 rounded">{{ __(\App\Models\Purchase::$statues[$purchase->status]) }}</span>
                      @elseif($purchase->status == 1)
                        <span
                          class="purchase_status badge bg-warning p-2 px-3 rounded">{{ __(\App\Models\Purchase::$statues[$purchase->status]) }}</span>
                      @elseif($purchase->status == 2)
                        <span
                          class="purchase_status badge bg-danger p-2 px-3 rounded">{{ __(\App\Models\Purchase::$statues[$purchase->status]) }}</span>
                      @elseif($purchase->status == 3)
                        <span
                          class="purchase_status badge bg-info p-2 px-3 rounded">{{ __(\App\Models\Purchase::$statues[$purchase->status]) }}</span>
                      @elseif($purchase->status == 4)
                        <span
                          class="purchase_status badge bg-primary p-2 px-3 rounded">{{ __(\App\Models\Purchase::$statues[$purchase->status]) }}</span>
                      @endif
                    </td>

                    @if (Gate::check('edit purchase') || Gate::check('delete purchase') || Gate::check('show purchase'))
                      <td class="Action">
                        <span>

                          @can('show purchase')
                            <div class="action-btn bg-info ms-2">
                              <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                                data-original-title="{{ __('Detail') }}"
                                href="{{ route('purchase.show', \Crypt::encrypt($purchase->id)) }}"
                                title="{{ __('Show') }}">
                                <i class="ti ti-eye text-white"></i>
                              </a>
                            </div>
                          @endcan
                          @can('edit purchase')
                            <div class="action-btn bg-primary ms-2">
                              <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                                data-original-title="{{ __('Edit') }}"
                                href="{{ route('purchase.edit', \Crypt::encrypt($purchase->id)) }}" title="Edit">
                                <i class="ti ti-pencil text-white"></i>
                              </a>
                            </div>
                          @endcan
                          @can('delete purchase')
                            <div class="action-btn bg-danger ms-2">
                              {!! Form::open([
                                  'method' => 'DELETE',
                                  'route' => ['purchase.destroy', $purchase->id],
                                  'class' => 'delete-form-btn',
                                  'id' => 'delete-form-' . $purchase->id,
                              ]) !!}
                              <a class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip"
                                data-confirm-yes="document.getElementById('delete-form-{{ $purchase->id }}').submit();"
                                data-confirm="{{ __('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?') }}"
                                data-original-title="{{ __('Delete') }}" href="#" title="{{ __('Delete') }}">
                                <i class="ti ti-trash text-white"></i>
                              </a>
                              {!! Form::close() !!}
                            </div>
                          @endcan
                        </span>
                      </td>
                    @endif
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
