@extends('layouts.admin')
@section('page-title')
    {{__('CUstom Journal Settings')}}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('Dashboard')}}</a></li>
    <li class="breadcrumb-item">{{__('CUstom Journal Settings')}}</li>
@endsection


@section('action-btn')
    <div class="float-end">


    @can('create customJournalsSettings')
            <a href="#" data-url="{{ route('customJournalSettings.create') }}" data-size="lg" data-ajax-popup="true" data-title="{{__('Create New Customers Papers')}}" data-bs-toggle="tooltip" title="{{__('Create')}}"  class="btn btn-sm btn-primary">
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
                                <th>{{__('Employee Name')}}</th>
                                <th>{{__('Month')}}</th>
                                <th>{{__('Count')}}</th>
                                <th>{{__('Branch')}}</th>
                                <th>{{__('Status')}}</th>
                                <th>{{__('Chnage Status')}}</th>
                                <th>{{__('Action')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($data as $item)
                                <tr>
                                    <td class="font-style">{{ $item->users->name??'' }}</td>
                                    <td class="font-style">{{ $item->from}}</td>
                                    <td class="font-style">{{ $item->count}}</td>
                                     <td>{{ $item->Branchs->name ?? '' }}</td>
                                     <td class="font-style">@php echo ($item->status==0)?__('disabled'):__('enabled'); @endphp</td>
                                     <td>
                                     @can('edit customJournalsSettings')
                                     <div class="action-btn bg-primary ms-2">
                                        <a href="{{ route('journal_custom_settings.changeStatus',$item->id) }}" class="mx-3 btn btn-sm align-items-center" data-title="{{__('change status')}}" data-bs-toggle="tooltip" title="{{__('change status')}}" data-original-title="{{__('change status')}}">
                                        <i class="ti ti-pencil text-white"></i>
                                    </a>
                                    </div>
                                    @endcan
                                    </td>
                                     <td class="Action">
                                        <span>

                                            @can('delete customJournalsSettings')
                                            <div class="action-btn bg-danger ms-2">
                                            {!! Form::open(['method' => 'DELETE', 'route' => ['customJournalSettings.destroy', $item->id],'id'=>'delete-form-'.$item->id]) !!}

                                                <a href="#" class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip" title="{{__('Delete')}}" data-original-title="{{__('Delete')}}" data-confirm="{{__('Are You Sure?').'|'.__('This action can not be undone. Do you want to continue?')}}" data-confirm-yes="document.getElementById('delete-form-{{$item->id}}').submit();">
                                                    <i class="ti ti-trash text-white text-white"></i>
                                                </a>
                                                {!! Form::close() !!}
                                            @endcan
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
