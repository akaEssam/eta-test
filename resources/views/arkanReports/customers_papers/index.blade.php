@extends('layouts.admin')
@section('page-title')
    {{__('Customers Papers')}}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('Dashboard')}}</a></li>
    <li class="breadcrumb-item">{{__('Customers Papers')}}</li>
@endsection


@section('action-btn')
    <div class="float-end">


    {{-- @can('manage CustomerPapers') --}}
    <a href="{{ route('customers-papers.export') }}" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="{{__('Export')}}">
        <i class="ti ti-file-export"></i>
    </a>
    {{-- @endcan --}}

    {{-- @can('create CustomerPapers') --}}
            <a href="#" data-url="{{ route('customers-papers.create') }}" data-size="lg" data-ajax-popup="true" data-title="{{__('Create New Customers Papers')}}" data-bs-toggle="tooltip" title="{{__('Create')}}"  class="btn btn-sm btn-primary">
                <i class="ti ti-plus"></i>
            </a>

        {{-- @endcan --}}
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
                                <th>{{__('Name')}}</th>
                                <th>{{__('Amount')}}</th>
                                <th>{{__('Description')}}</th>
                                <th>{{__('Branch')}}</th>
                                <th>{{__('Action')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($CustomerPaperss as $item)
                                <tr>
                                    <td class="font-style">{{ $item->name }}</td>
                                    <td class="font-style">{{ \Auth::user()->priceFormat($item->amount) }}</td>
                                    <td class="font-style">{{ !empty($item->description)?$item->description:'-' }}</td>
                                    <td>{{ $item->Branchs->name ?? '' }}</td>
                                    <td class="Action">
                                        <span>
                                        {{-- @can('edit CustomerPapers') --}}
                                            <div class="action-btn bg-primary ms-2">
                                                <a href="#" class="mx-3 btn btn-sm align-items-center" data-url="{{ route('customers-papers.edit',$item->id) }}" data-ajax-popup="true" data-size="lg" data-title="{{__('Edit')}}" data-bs-toggle="tooltip" title="{{__('Edit')}}" data-original-title="{{__('Edit')}}">
                                                <i class="ti ti-pencil text-white"></i>
                                            </a>
                                            </div>
                                            {{-- @endcan --}}
                                            {{-- @can('delete CustomerPapers') --}}
                                            <div class="action-btn bg-danger ms-2">
                                            {!! Form::open(['method' => 'DELETE', 'route' => ['customers-papers.destroy', $item->id],'id'=>'delete-form-'.$item->id]) !!}

                                                <a href="#" class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip" title="{{__('Delete')}}" data-original-title="{{__('Delete')}}" data-confirm="{{__('Are You Sure?').'|'.__('This action can not be undone. Do you want to continue?')}}" data-confirm-yes="document.getElementById('delete-form-{{$item->id}}').submit();">
                                                    <i class="ti ti-trash text-white text-white"></i>
                                                </a>
                                                {!! Form::close() !!}
                                            {{-- @endcan --}}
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
@endsection
