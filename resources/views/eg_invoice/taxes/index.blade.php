@extends('layouts.admin')
@section('page-title')
    {{ __('Manage Taxes') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item">{{ __('Taxes') }}</li>
@endsection
@push('script-page')
@endpush

@section('action-btn')
    <div class="float-end">
        @can('create meeting')
            <a href="#" data-url="{{ route('e_invoice.tax.create') }}" data-size="lg" data-ajax-popup="true" data-title="{{__('Create New Tax')}}" data-bs-toggle="tooltip" title="{{__('Create')}}"  class="btn btn-sm btn-primary">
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
                                    <th> {{ __('Id') }}</th>
                                    <th>{{ __('Title Ar') }}</th>
                                    <th>{{ __('Title En') }}</th>
                                    <th>{{ __('Sub Taxes') }}</th>
                                    <th width="10%"> {{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($data as $item)
                                    <tr class="font-style">
                                        <td class="Id">{{ $item->id }}</td>
                                        <th>{{ $item->title_ar }}</th>
                                        <th>{{ $item->title_en }}</th>
                                        <th>
                                            <div class="action-btn bg-primary ms-2">
                                                <a href="{{ route('einvoice.load.subTax', $item->id)  }}" class="mx-3 btn btn-sm align-items-center"
                                                    data-ajax-popup="true" data-title="{{ __('Show') }}"
                                                    data-original-title="{{ __('Show') }}">
                                                    <i class="ti ti-eye text-white"></i>
                                                </a>
                                            </div>
                                        </th>
                                             <td class="Action">
                                                <span>
                                                    @php $invoiceID= Crypt::encrypt($item->id); @endphp

                                                         <div class="action-btn bg-primary ms-2">
                                                            <a href="#" class="mx-3 btn btn-sm align-items-center"
                                                                data-url="{{ route('e_invoice.tax.edit', $item->id) }}"
                                                                data-ajax-popup="true" data-title="{{ __('Edit') }}"
                                                                data-toggle="tooltip"
                                                                data-original-title="{{ __('Edit') }}">
                                                                <i class="ti ti-pencil text-white"></i>
                                                            </a>
                                                          </div>
                                                         <div class="action-btn bg-danger ms-2">
                                                            {!! Form::open([
                                                                'method' => 'DELETE',
                                                                'route' => ['e_invoice.tax.destroy', $item->id],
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
