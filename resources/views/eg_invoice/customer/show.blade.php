@extends('layouts.admin')
@push('script-page')
@endpush
@section('page-title')
    {{__('Manage Customer-Detail')}}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('Dashboard')}}</a></li>
    <li class="breadcrumb-item"><a href="{{route('einvoice.customer.index')}}">{{__('Customer')}}</a></li>
    <li class="breadcrumb-item">{{$customer['receiver_name']}}</li>
@endsection

@section('action-btn')
    <div class="float-end">
       

        @can('edit customer')
            <a href="#" data-size="lg" data-url="{{ route('einvoice.customer.edit',$customer['id']) }}" data-ajax-popup="true" title="{{__('Edit Customer')}}" data-bs-toggle="tooltip" data-original-title="{{__('Edit')}}" class="btn btn-sm btn-primary">
                <i class="ti ti-pencil"></i>
            </a>
        @endcan


        @can('delete customer')
            {!! Form::open(['method' => 'DELETE','class' => 'delete-form-btn', 'route' => ['einvoice.customer.destroy', $customer['id']]]) !!}

            <a href="#" data-bs-toggle="tooltip" title="{{__('Delete Customer')}}" data-confirm="{{__('Are You Sure?').'|'.__('This action can not be undone. Do you want to continue?')}}" data-confirm-yes="document.getElementById('delete-form-{{ $customer['id']}}').submit();" class="btn btn-sm btn-danger bs-pass-para">
                <i class="ti ti-trash text-white"></i>
            </a>
            {!! Form::close() !!}

        @endcan
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-4 col-lg-4 col-xl-4">
            <div class="card customer-detail-box customer_card">
                <div class="card-body">
                    <h5 class="card-title">{{__('Customer Info')}}</h5>
                    <p class="card-text mb-0">{{$customer['receiver_name']}}</p>
                    <p class="card-text mb-0">{{$customer['client_type']}}</p>
                    <p class="card-text mb-0">{{$customer['identity_id']}}</p>
                    <p class="card-text mb-0">{{$customer['commercial_register']}}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg-4 col-xl-4">
            <div class="card customer-detail-box customer_card">
                <div class="card-body">
                    <h5 class="card-title">{{__('Address Info')}}</h5>
                    <p class="card-text mb-0">{{$customer['region_city']}}</p>
                    <p class="card-text mb-0">{{$customer['street']}}</p>
                    <p class="card-text mb-0">{{$customer['building_number']}}</p>
                    <p class="card-text mb-0">{{$customer['room'].', '. $customer['floor']. $customer['landmark'].$customer['additionalInformation'] }}</p>

                </div>
            </div>

        </div>
 
    </div>
 
@endsection
