@extends('layouts.admin')
@section('page-title')
    {{ __('Manage External Invoices') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item">{{ __('Invoice') }}</li>
@endsection
@push('script-page')
@endpush

{{-- @section('action-btn')
    <div class="float-end">
        @can('create meeting')
            <a href="#" data-url="{{ route('invoice.Invoice-Api.create') }}" data-size="lg" data-ajax-popup="true"
                data-title="{{ __('Create New Invoice') }}" data-bs-toggle="tooltip" title="{{ __('Create') }}"
                class="btn btn-sm btn-primary">
                <i class="ti ti-plus"></i>
            </a>
        @endcan
    </div>
@endsection --}}

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th> {{ __('Item Id') }}</th>
                                    <th>{{ __('plan') }}</th>
                                    <th>{{ __('bill_created') }}</th>
                                    <th>{{ __('bill_subtotal') }}</th>
                                    <th>{{ __('bill_discount_type') }}</th>
                                    <th>{{ __('bill_status') }}</th>
                                    <th>{{ __('Invoice included Status') }}</th>
                                    <th width="10%"> {{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($data as $item)
                                    <tr class="font-style">
                                        <td class="Id">
                                            <a href="{{ url('/Invoice-Api/' . Crypt::encrypt($item->bill_invoiceid)) }}"
                                                class="btn btn-outline-primary">{{ auth()->user()->invoiceNumberFormat($item->bill_invoiceid) }}</a>
                                        </td>
                                        <td>{{ $item->leadPlan->name ?? 'no plan ' }}</td>
                                        <td>{{ $item->bill_created }}</td>
                                        <td>{{ $item->bill_subtotal }}</td>
                                        <td>{{ $item->bill_discount_type }}</td>
                                        <td>{{ $item->bill_status }}</td>

                                        <td>
                                            @can('edit invoice')
                                                <div class=" ">

                                                    @if (is_null($item->partial_included))
                                                        <a href="#" class="btn btn-sm btn-success align-items-center"
                                                            data-url="{{ url('/Invoice-included/' . $item->id . '/arkan') }}"
                                                            data-ajax-popup="true"
                                                            data-title="{{ __('Change Invoice Included Status') . '(Arkan)' }}"
                                                            data-bs-toggle="tooltip" title="{{ __('Change') }}"
                                                            data-original-title="{{ __('Make invoice partaily Included') }}"><i
                                                                class="ti ti-pencil text-white">{{ __('Make partaily Included') }}</i>
                                                        </a> ||
                                                        <a href="{{ url('/Invoice-fully-included/' . $item->id . '/arkan') }}"
                                                            class="btn btn-sm btn-primary align-items-center"
                                                            title="{{ __('Change') }}"
                                                            data-original-title="{{ __('Make invoice Fully Included') }}"><i
                                                                class="ti ti-pencil text-white">{{ __('Make fully Included') }}</i>
                                                        </a>
                                                    @else
                                                        @if ($item->partial_included == 1)
                                                            <span
                                                                class="btn-success align-items-center">{{ __('Partially Included & Value = ' . $item->included_value) }}</span>
                                                        @else
                                                            <span class="btn-primary align-items-center">
                                                                {{ __('Fully Included.') }}</span>
                                                        @endif
                                                    @endif


                                                </div>
                                            @endcan
                                        </td>

                                        <td class="Action">
                                            <span>
                                                @can('edit invoice')
                                                    <div class="action-btn bg-primary ms-2">
                                                        <a href="#" class="mx-3 btn btn-sm align-items-center"
                                                            data-url="{{ route('invoice.Invoice-Api.edit', $item->bill_invoiceid) }}"
                                                            data-ajax-popup="true" data-title="{{ __('Edit Invoice') }}"
                                                            data-toggle="tooltip" data-original-title="{{ __('Edit') }}">
                                                            <i class="ti ti-pencil text-white"></i>
                                                        </a>
                                                    </div>
                                                @endcan




                                                @can('delete invoice')
                                                    <div class="action-btn bg-danger ms-2">
                                                        {!! Form::open([
                                                            'method' => 'DELETE',
                                                            'route' => ['invoice.Invoice-Api.destroy', $item->bill_invoiceid],
                                                            'id' => 'delete-form-' . $item->id,
                                                        ]) !!}
                                                        <a href="#"
                                                            class="mx-3 btn btn-sm align-items-center bs-pass-para "
                                                            data-bs-toggle="tooltip" title="{{ __('Delete') }}"
                                                            data-original-title="{{ __('Delete') }}"
                                                            data-confirm="{{ __('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?') }}"
                                                            data-confirm-yes="document.getElementById('delete-form-{{ $item->id }}').submit();">
                                                            <i class="ti ti-trash text-white"></i>
                                                        </a>
                                                        {!! Form::close() !!}
                                                    </div>
                                                @endcan
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $data->links() }}

                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/jquery.min.js') }}"></script>

    <script async>
        $(document).ready(function() {
            $('.select2-single').select2();
        });
    </script>
@endsection
