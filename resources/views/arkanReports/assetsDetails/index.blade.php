@extends('layouts.admin')
@section('page-title')
    {{ __('General Assets Report') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item">{{ __('Assets') }}</li>
@endsection


@section('action-btn')
    {{-- <div class="float-end">

    @can('manage assets')
        <a href="{{ route('assets.export') }}" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="{{__('Export')}}">
            <i class="ti ti-file-export"></i>
        </a>
    @endcan


    @can('create assets')
            <a href="#" data-url="{{ route('account-assets.create') }}" data-size="lg" data-ajax-popup="true" data-title="{{__('Create New Assets')}}" data-bs-toggle="tooltip" title="{{__('Create')}}"  class="btn btn-sm btn-primary">
                <i class="ti ti-plus"></i>
            </a>
    @endcan
</div> --}}
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class=" mt-2 " id="multiCollapseExample1">
                <div class="card">
                    <div class="card-body">

                        {{ Form::open(['url' => 'General-Assets-Report', 'method' => 'GET', 'id' => 'frm_submit']) }}
                        <div class="d-flex align-items-center justify-content-end">

                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12 me-2">
                                <div class="btn-box">
                                    {{ Form::label('year', __('Select Year'), ['class' => 'form-label']) }}
                                    {{ Form::select('year', $years, session()->get('assets_year') ?? null, ['class' => 'form-control select year_date', 'placeholder' => __('Select Year')]) }}

                                </div>
                            </div>


                            <div class="col-auto float-end ms-2 mt-4">

                                <button type="submit" class="btn btn-sm btn-primary" data-bs-toggle="tooltip"
                                    data-original-title="{{ __('Search') }}">
                                    <span class="btn-inner--icon">{{ __('Search') }}</span>
                                </button>
                                <a href="{{ route('General-Assets-Report.reset') }}" class="btn btn-sm btn-danger"
                                    data-bs-toggle="tooltip" title="{{ __('Reset') }}">
                                    <span class="btn-inner--icon"><i class="ti ti-trash-off text-white "></i></span>
                                </a>

                                @if(count($assets))
                                    <a href="{{ route('General-Assets-Export.export') }}" class="btn btn-sm btn-primary"
                                        data-bs-toggle="tooltip" >
                                        <span class="btn-inner--icon"><i
                                            class="ti ti-file-export">{{ __('Export') }}</i></span>
                                    </a>
                                @endif

                            </div>

                        </div>
                        {{ Form::close() }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="card">
                <div class="card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>{{ __('Amount') }}</th>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Cost') }}</th>
                                    <th>{{ __('Extra Fees') }}</th>
                                    <th>{{ __('Remove Fees') }}</th>
                                    <th>{{ __('Total of origin Cost') }}</th>
                                    <th>{{ __('Sum Of Period') }}</th>
                                    <th>{{ __('Depreciation Of Year') }}</th>
                                    <th>{{ __('Depreciation Of All') }}</th>
                                    <th>{{ __('Total') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($assets as $asset)
                                {{-- @dd(CalculateDeprecation($asset->purchase_date, session()->get('assets_year'), $asset->amount, $asset->percentage) ) --}}
                                    <tr>
                                        <td class="font-style">{{ $asset->percentage ?? 0 }}%</td>
                                        <td class="font-style">{{ $asset->name }}</td>
                                        <td class="font-style">{{ \Auth::user()->priceFormat($asset->amount) }}</td>
                                        @php
                                        $remove = ($asset->details->remove)??0;
                                        $extra = ($asset->details->extra)??0;

                                        $previousYearsDepr = CalculateDeprecation($asset->purchase_date, session()->get('assets_year'), $asset->amount, $asset->percentage);
                                        $currentYearsDepr =  $asset->amount * ($asset->percentage / 100);
                                        $originCost = ($asset->amount + $extra+$remove);
                                        $totalDepr  = $previousYearsDepr + $currentYearsDepr;
                                        @endphp

                                        <td class="font-style">
                                            {{ Form::open(['url' => 'General-Assets-Report']) }}
                                            {{ Form::hidden('asset_id',$asset->id) }}
                                            {{ Form::hidden('year', session()->get('assets_year')) }}
                                            {{ Form::text('extra', $extra, ['class' => 'form-control']) }}
                                            {{ Form::close() }}
                                        </td>
                                        <td class="font-style">
                                            {{ Form::open(['url' => 'General-Assets-Report']) }}
                                            {{ Form::hidden('asset_id',$asset->id) }}
                                            {{ Form::hidden('year', session()->get('assets_year')) }}
                                            {{ Form::text('remove', $remove, ['class' => 'form-control']) }}
                                            {{ Form::close() }}
                                        </td>
                                        <td class="font-style"> {{   \Auth::user()->priceFormat($originCost) }}</td>
                                        <td class="font-style">{{ \Auth::user()->priceFormat($previousYearsDepr ) }}</td>
                                        <td class="font-style">  {{\Auth::user()->priceFormat( $currentYearsDepr) }}</td>
                                        <td class="font-style">{{ \Auth::user()->priceFormat( $totalDepr) }}</td>
                                        <td class="font-style">{{ \Auth::user()->priceFormat( $originCost - $totalDepr ) }}</td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
{{--

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>

    <script>
        $(document).ready(function() {

            // Attach a click event handler to each table cell
            $('.td').on('change', function() {
                alert(1);
                // Get the current cell content
                const content = $(this).text();

                // Turn the cell into an input field
                const $input = $('<input type="text">');
                $input.val(content);
                $(this).html($input);

                // Attach a change event handler to the input field
                $input.on('change', function() {
                    // Get the new input value
                    const newValue = $(this).val();

                    // Get the cell ID
                    const cellId = $(this).parent().attr('id');

                    // Make an AJAX request
                    $.ajax({
                        url: 'https://example.com/update-cell',
                        method: 'POST',
                        data: {
                            id: cellId,
                            value: newValue
                        },
                        success: function(response) {
                            console.log(response);
                        },
                        error: function(xhr, status, error) {
                            console.log('Request failed. Returned status of ' + xhr
                                .status + ' ' + error);
                        }
                    });

                    // Turn the input field back into a cell
                    $(this).parent().html(newValue);
                });

                // Focus the input field
                $input.focus();
            });
        });
    </script> --}}
@endsection
