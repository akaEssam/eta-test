@extends('layouts.admin')
@section('page-title')
    {{ __('Manage Invoices') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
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

                        <div class="x_content">
                            {!! Str::ucfirst('submissionid') . ':' . $data->submissionid . '<br>' !!}
                            {!! Str::ucfirst('documentCount  ') . ':' . $data->documentCount . '<br>' !!}
                            {!! Str::ucfirst('dateTimeReceived') . ':' . $data->dateTimeReceived . '<br>' !!}
                            {!! Str::ucfirst('overallStatus') . ':' . $data->overallStatus . '<br>' !!}


                            @foreach ($data->documentSummary[0] as $key => $value)
                              @if ($key == 'freezeStatus')
                                @foreach ($value as $sub_key => $sub_value)
                                  {!! Str::ucfirst($key) . ':' . $sub_value . '<br>' !!}
                                @endforeach
                              @else
                                {!! Str::ucfirst($key) . ':' . $value . '<br>' !!}
                              @endif
                            @endforeach

                          </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
