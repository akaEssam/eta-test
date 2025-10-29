@extends('layouts.admin')
@section('page-title')
    {{ __('Manage Invoices') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ url('EG-Invoice/invoices') }}">{{ __('Invoices') }}</a></li>
    <li class="breadcrumb-item">{{ $title }}</li>
@endsection
@push('script-page')
@endpush

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body table-border-style">
                    <div class="table-responsive">

                        <div class="col-12">
                            <p>{{ __('InternalID') }} : {{ $data->internalID }}</p>
                            <p>{{ __('Date_recieved') }} :
                                {{ \Carbon\Carbon::parse($data->dateTimeRecevied) }}</p>
                            <p>{{ __('Amount') }} : {{ $data->totalAmount . ' EGP' }}</p>
                        </div>

                        <ul class="nav navbar-right panel_toolbox">
                            <li class="col-3"><a href="{{ $data->publicUrl }}" target="_blank"
                                    class="btn btn-primary">{{ __('show') }}</a>
                            </li>

                            @if ($data->issuer->id != $settings[15]->value)
                                <li class="col-3">
                                    <a href="{{ url('EG-Invoice/reject-invoice/' . $data->uuid) }}"
                                        class="btn btn-danger">{{ __('Reject') }}</a>
                                </li>
                            @endif

                            @if ($data->issuer->id != $settings[15]->value)
                                <li class="col-3">
                                    <a href="{{ url('EG-Invoice/cancel-invoice/' . $data->uuid) }}"
                                        class="btn btn-info">{{ __('cancel') }}</a>
                                </li>
                            @endif

                            <li class="col-3">
                                <a href="{{ url('EG-Invoice/get-documnet-submissions/' . $data->submissionUUID) }}"
                                    class="btn btn-info">{{ __('documentSubmission') }}</a>
                            </li>

                            <li class="col-3">
                                <a href="{{ url('EG-Invoice/get-documnetPdf/' . $data->uuid) }}"
                                    class="btn btn-info">{{ __('GetDocumnetPDF') }}</a>
                            </li>

                            @if ($data->issuer->id == $settings[15]->value)
                                <li class="col-3">
                                    <a href="{{ url('EG-Invoice/decline-cancel/' . $data->uuid) }}"
                                        class="btn btn-info">{{ __('Decline Cancel') }}</a>
                                </li>
                            @endif

                            @if ($data->issuer->id == $settings[15]->value)
                                <li class="col-3">
                                    <a href="{{ url('EG-Invoice/decline-reject/' . $data->uuid) }}"
                                        class="btn btn-info">{{ __('Reject') }}</a>
                                </li>
                            @endif

                        </ul>



                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
