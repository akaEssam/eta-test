@extends('layouts.admin')
@section('page-title')
    {{__('Manage Income Report')}}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('Dashboard')}}</a></li>
    <li class="breadcrumb-item">{{__('Income Report')}}</li>
@endsection

@section('action-btn')

@endsection
@push('css-page')

@endpush
@push('script-page')

@endpush
@section('content')

    <div class="row">
        <div class="col-sm-12">
            <div class=" mt-2 " id="multiCollapseExample1">
                <div class="card">
                    <div class="card-body">

                            {{ Form::open(array('route' => array('General-incomeMenu.index'),'method' => 'GET','id'=>'frm_submit')) }}
                         <div class="d-flex align-items-center justify-content-end">

                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12 me-2">
                                <div class="btn-box">
                                    {{ Form::label('year', __('Select Year'), ['class' => 'form-label']) }}
                                    {{ Form::select('year', $years, Request()->get('year') ?? null, ['class' => 'form-control select year_date', 'placeholder' => __('Select Year')]) }}
                                </div>
                            </div>

                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12 me-2">
                                <div class="btn-box">
                                    {{ Form::label('Branches', __('Branches'),['class'=>'form-label']) }}
                                    {{ Form::select('branch', $branches,Request()->get('branch') ?? null, array('class' => 'form-control  select2'  , 'placeholder' => __('Select Branch'))) }}
                                </div>
                            </div>

                            <div class="col-auto float-end ms-2 mt-4">

                                <button type="submit" class="btn btn-sm btn-primary"  data-bs-toggle="tooltip" data-original-title="{{__('Export')}}">
                                    <span class="btn-inner--icon"><i class="ti ti-file-export"></i></span>
                                </button>
                                <a href="{{ route('General-incomeMenu.index') }}" class="btn btn-sm btn-danger" data-bs-toggle="tooltip"
                                   title="{{ __('Reset') }}">
                                    <span class="btn-inner--icon"><i class="ti ti-trash-off text-white "></i></span>
                                </a>

                                @if(count($data))
                                <a href="{{ route('General-incomeMenu.export',Request()->get('year') ) }}" class="btn btn-sm btn-primary"
                                    data-bs-toggle="tooltip" >
                                    <span class="btn-inner--icon"><i
                                        class="ti ti-file-export">{{ __('Generate') }}</i></span>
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
                                    <th>{{ __('Key') }}</th>
                                    <th>{{ __('Value') }}</th>

                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($data as $key => $value )
                                     <tr>
                                        <td class="font-style">{{ $key }}</td>
                                        <td class="font-style">{{ $value }}</td>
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
