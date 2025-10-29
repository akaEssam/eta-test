@extends('layouts.admin')
@section('page-title')
    {{__('Manage Investments')}}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('Dashboard')}}</a></li>
    <li class="breadcrumb-item">{{__('Investments')}}</li>
@endsection
@section('action-btn')
    <div class="float-end">
        @can('create investments')
            <a href="#" data-url="{{ route('investments.create') }}" data-ajax-popup="true" data-title="{{__('Create Investment')}}" data-bs-toggle="tooltip" title="{{__('Create')}}"  class="btn btn-sm btn-primary">
                <i class="ti ti-plus"></i>
            </a>
        @endcan
    </div>
@endsection

@section('content')

<div class="col-sm-12 col-lg-12 col-xl-12 col-md-12 mt-4">

    <div class="card">
        <div class="card-body">
            {{ Form::open(['route' => ['investments.index'], 'method' => 'GET']) }}
            <div class="d-flex align-items-center justify-content-end">

                <div class="col-xl-2 col-lg-3 col-md-6 col-sm-12 col-12 mx-2">
                    <div class="btn-box">
                        {{ Form::label('Name', __('Name'), ['class' => 'form-label']) }}
                        {{ Form::select('name', $names, Request()->name??'', ['class' => 'form-control select month_date', 'id' => 'month' , 'placeholder' => __('Select  Name')]) }}
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-6 col-sm-12 col-12 mx-2">
                    <div class="btn-box">
                        {{ Form::label('start_date', __('From'),['class'=>'form-label']) }}
                        {{ Form::date('from',Request()->from??null, array('class' => 'month-btn form-control')) }}
                    </div>
                </div>

                <div class="col-xl-2 col-lg-3 col-md-6 col-sm-12 col-12 mx-2">
                    <div class="btn-box">
                        {{ Form::label('end_date', __('To'),['class'=>'form-label']) }}
                        {{ Form::date('to',Request()->to??null, array('class' => 'month-btn form-control ')) }}
                    </div>
                </div>

                <div class="col-auto float-end ms-2 mt-4">
                    <input type="submit" value="{{__('Search')}}" class="btn  btn-primary">
                    <a href="{{ route('investments.index') }}"  class="btn  btn-primary">{{__('Reset')}}</a>

                </div>
            </div>
        </div>
        {{ Form::close() }}
    </div>

</div>


    <div class="row">
        <div class="col-3">
            {{-- @include('layouts.account_setup') --}}
        </div>
        <div class="col-12">
            <div class="card">
                <div class="card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table datatable">
                            <thead>
                            <tr>
                                <th> {{__('Name')}}</th>
                                <th> {{__('price')}}</th>
                                <th> {{__('Date')}}</th>
                                <th> {{__('Branch')}}</th>
                                <th width="10%"> {{__('Action')}}</th>
                            </tr>
                            </thead>

                            <tbody>
                            @foreach ($investments as $raw)
                                <tr class="font-style">
                                    <td>{{ $raw->name }}</td>
                                    <td>{{ $raw->price }}</td>
                                    <td>{{ $raw->date }}</td>
                                    <td>{{ $raw->Branchs->name ?? '' }}</td>
                                    <td class="Action">
                                        <span>
                                        @can('edit investments')
                                                <div class="action-btn bg-primary ms-2">
                                                    <a href="#" class="mx-3 btn btn-sm align-items-center" data-url="{{ route('investments.edit',$raw->id) }}" data-ajax-popup="true" data-title="{{__('Edit investment')}}" data-bs-toggle="tooltip" title="{{__('Edit')}}" data-original-title="{{__('Edit')}}">
                                                    <i class="ti ti-pencil text-white"></i>
                                                </a>
                                                </div>
                                            @endcan
                                            @can('delete investments')
                                                <div class="action-btn bg-danger ms-2">
                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['investments.destroy', $raw->id],'id'=>'delete-form-'.$raw->id]) !!}
                                                        <a href="#" class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip" title="{{__('Delete')}}" data-original-title="{{__('Delete')}}" data-confirm="{{__('Are You Sure?').'|'.__('This action can not be undone. Do you want to continue?')}}" data-confirm-yes="document.getElementById('delete-form-{{$raw->id}}').submit();">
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
                </div>
            </div>
        </div>
    </div>

{{-- <script src="{{ asset('js/jquery.min.js') }}"></script>


    <script>
        $(function() {
            var names = {!! json_encode($names??[]) !!};
            $('#name').autocomplete({
                source: names
            });
        });
    </script> --}}
@endsection
