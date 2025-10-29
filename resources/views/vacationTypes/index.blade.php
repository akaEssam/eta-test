@extends('layouts.admin')

@section('page-title')
  {{ __('Manage Vacations Types') }}
@endsection
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ __('VacationTypes') }}</li>
@endsection

@section('action-btn')
  {{-- @can('create employees Vacations Types') --}}

  <div class="float-end">
    {{--        <a class="btn btn-sm btn-primary" data-bs-toggle="collapse" href="#multiCollapseExample1" role="button" aria-expanded="false" aria-controls="multiCollapseExample1" data-bs-toggle="tooltip" title="{{__('Filter')}}"> --}}
    {{--            <i class="ti ti-filter"></i> --}}
    {{--        </a> --}}



    {{-- <a href="#" data-size="lg" data-url="{{ route('vacationTypes.create') }}" data-ajax-popup="true" data-bs-toggle="tooltip" title="{{__('Create')}}" data-title="{{__('Create New Vacation Type')}}" class="btn btn-sm btn-primary">
                <i class="ti ti-plus"></i>
            </a> --}}
  </div>
  {{-- @endcan --}}
@endsection


@section('content')
  {{-- @can('create Vacation')
        <div class="row">
            <div class="col-sm-12">
                <div class=" mt-2 " id="multiCollapseExample1">
                    <div class="card">
                        <div class="card-body">
                            {{ Form::open(array('route' => array('Vacation.calender'),'method'=>'get','id'=>'Vacation_filter')) }}
                            <div class="row align-items-center justify-content-end">
                                <div class="col-xl-10">
                                    <div class="row">

                                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                            <div class="btn-box">
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                            <div class="btn-box">
                                            </div>
                                        </div>

                                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                            <div class="btn-box">
                                                {{Form::label('start_date',__('Start Date'),['class'=>'form-label'])}}
                                                {{Form::date('start_date',isset($_GET['start_date'])?$_GET['start_date']:'',array('class'=>'month-btn form-control'))}}
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                            <div class="btn-box">
                                                {{Form::label('end_date',__('End Date'),['class'=>'form-label'])}}
                                                {{Form::date('end_date',isset($_GET['end_date'])?$_GET['end_date']:'',array('class'=>'month-btn form-control '))}}                                        </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-auto">
                                    <div class="row">
                                        <div class="col-auto mt-4">

                                            <a href="#" class="btn btn-sm btn-primary" onclick="document.getElementById('Vacation_filter').submit(); return false;" data-bs-toggle="tooltip" title="{{__('Apply')}}" data-original-title="{{__('apply')}}">
                                                <span class="btn-inner--icon"><i class="ti ti-search"></i></span>
                                            </a>

                                            <a href="{{route('Vacation.calender')}}" class="btn btn-sm btn-danger " data-bs-toggle="tooltip"  title="{{ __('Reset') }}" data-original-title="{{__('Reset')}}">
                                                <span class="btn-inner--icon"><i class="ti ti-trash-off text-white-off "></i></span>
                                            </a>


                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        {{ Form::close() }}
                    </div>
                </div>
            </div>
        </div>
    @endcan --}}

  <div class="row mt-1">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>

                  <th>{{ __('Title') }}</th>
                  <th>{{ __('Created By') }}</th>
                  <th>{{ __('Icon') }}</th>

                  @if (Gate::check('edit employees Vacations') || Gate::check('delete employees Vacations'))
                    {{-- <th>{{__('Action')}}</th> --}}
                  @endif
                </tr>
              </thead>
              <tbody class="font-style">
                @foreach ($VacationsTypes as $Type)
                  <tr>

                    <td>{{ ucfirst($Type->title) }}</td>
                    <td>{{ ucfirst($Type->creator->name) }}</td>
                    <td><img src="{{ url('storage/uploads/VacationsTypes/' . $Type->icon) }}" alt="vacationTypeIcon"
                        title="icon" /></td>

                    {{-- @if (Gate::check('edit employees Vacations Types') || Gate::check('delete employees Vacations Types') || true)
                                        <td class="Action">
                                            <span>

                                                @can('edit employees Vacations')
                                                    <div class="action-btn bg-primary ms-2">

                                                    <a href="#" class="mx-3 btn btn-sm align-items-center" data-url="{{ route('vacationTypes.edit',$Type->id) }}" data-ajax-popup="true" data-title="{{__('Edit Vacation Type')}}" data-bs-toggle="tooltip" title="{{__('Edit')}}" data-original-title="{{__('Edit')}}">
                                                        <i class="ti ti-pencil text-white"></i>
                                                    </a>
                                                    </div>
                                                @endcan
                                                @if ($Type->id > 9)
                                                @can('delete employees Vacations')
                                                    <div class="action-btn bg-danger ms-2">

                                                    {!! Form::open(['method' => 'DELETE', 'route' => ['vacationTypes.destroy', $Type->id],'id'=>'delete-form-'.$Type->id]) !!}

                                                    <a href="#" class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip"  title="{{__('Delete')}}" data-original-title="{{__('Delete')}}" data-confirm="{{__('Are You Sure?').'|'.__('This action can not be undone. Do you want to continue?')}}" data-confirm-yes="document.getElementById('delete-form-{{$Type->id}}').submit();">
                                                        <i class="ti ti-trash text-white"></i>
                                                    </a>
                                                    {!! Form::close() !!}
                                                    </div>
                                                @endcan
                                                @endif
                                            </span>
                                        </td>
                                    @endif --}}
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
