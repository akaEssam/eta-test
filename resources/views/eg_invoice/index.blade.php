@extends('layouts.admin')
@section('page-title')
{{ __('Manage Products Codes') }}
@endsection
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
<li class="breadcrumb-item">{{ __('Products Codes') }}</li>
@endsection
@push('script-page')
@endpush

@section('action-btn')
<div class="float-end">
    {{-- <!-- @can('create product code') --> --}}
    <a href="#" data-url="{{ url('EG-Invoice/Codes/Create') }}" data-ajax-popup="true" data-title="{{ __('Create New EGS-CODE') }}" data-bs-toggle="tooltip" title="{{ __('Create') }}" class="btn btn-sm btn-primary">
        <i class="ti ti-plus"></i>
    </a>
    {{-- <!-- @endcan --> --}}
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
                                <th> {{ __('Code Usage Request ID') }}</th>
                                <th> {{ __('Item Code') }}</th>
                                <th> {{ __('Code Name') }}</th>
                                <th> {{ __('Code Name (ع)') }}</th>
                                <th> {{ __('Product Category (ع)') }}</th>
                                <th> {{ __('Status') }}</th>
                                <th width="10%"> {{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($codes as $code)
                            <tr class="font-style">
                                <td class="Id">
                                    {{ $code['codeUsageRequestID'] }}
                                </td>
                                <td>{{ $code['itemCode'] }}</td>
                                <td>{{ $code['codeNamePrimaryLang'] }}</td>
                                <td>{{ $code['codeNameSecondaryLang'] }} </td>
                                <td>{{ $code['parentCodeNameSecondaryLang'] }} </td>
                                <td> {{ __(strtolower($code['status'])) }} </td>


                                <td class="Action">
                                    <span>

                                        <div class="action-btn bg-primary ms-2">
                                            <a data-url="{{ url('EG-Invoice/Codes/update-code/' . $code['codeTypeName'] . '/' . $code['itemCode'] . '/' . $code['codeUsageRequestID']) }}" data-ajax-popup="true" data-title="{{ __('Edit') }}" href="#" class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip" title="{{ __('Edit') }}" data-original-title="{{ __('Edit') }}">
                                                <i class="ti ti-pencil text-white"></i>
                                            </a>
                                        </div>


                                    </span>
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
<script src="{{ asset('js/jquery.min.js') }}"></script>

<script async>
    $(document).ready(function() {
        $('.select2-single').select2();
    });
</script>
@endsection
