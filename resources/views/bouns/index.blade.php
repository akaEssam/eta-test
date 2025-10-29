@extends('layouts.admin')
@section('page-title')
    {{ __('Bouns') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item">{{ __('Bouns') }}</li>
@endsection


@section('action-btn')
    <div class="float-end">
        {{-- @can('create Bouns') --}}
            <a href="#" data-url="{{ route('Bounes.create') }}" data-size="lg" data-ajax-popup="true"
                data-title="{{ __('Create New Bouns') }}" data-bs-toggle="tooltip" title="{{ __('Create') }}"
                class="btn btn-sm btn-primary">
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
                                    <th>{{ __('Description') }}</th>
                                    <th>{{ __('Employee') }}</th>
                                    <th>{{ __('Amount') }}</th>
                                    <th>{{ __('Days') }}</th>
                                    <th>{{ __('Branch') }}</th>
                                    <th>{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($Bouns as $bouns)
                                    <tr>
                                        <td class="font-style">{{ $bouns->title }}</td>
                                        <td class="font-style">{{ $bouns->employee->name }}</td>
                                        <td class="font-style">{{ $bouns->amount }}</td>
                                        <td class="font-style"> @if($bouns->days != 0){{ $bouns->days }}@else -  @endif</td>
                                        <td class="font-style">@php echo ($bouns->branch->name)?? __('Main Branch') @endphp </td>

                                        <td class="Action">
                                            <span>
                                                {{-- @can('edit Bouns') --}}
                                                    <div class="action-btn bg-primary ms-2">
                                                        <a href="#" class="mx-3 btn btn-sm align-items-center"
                                                            data-url="{{ route('Bounes.edit', $bouns->id) }}"
                                                            data-ajax-popup="true" data-size="lg"
                                                            data-title="{{ __('Edit Bouns') }}" data-bs-toggle="tooltip"
                                                            title="{{ __('Edit') }}"
                                                            data-original-title="{{ __('Edit') }}">
                                                            <i class="ti ti-pencil text-white"></i>
                                                        </a>
                                                    </div>
                                                {{-- @endcan
                                                @can('delete Bouns') --}}
                                                    <div class="action-btn bg-danger ms-2">
                                                        {!! Form::open([
                                                            'method' => 'DELETE',
                                                            'route' => ['Bounes.destroy', $bouns->id],
                                                            'id' => 'delete-form-' . $bouns->id,
                                                        ]) !!}

                                                        <a href="#"
                                                            class="mx-3 btn btn-sm align-items-center bs-pass-para"
                                                            data-bs-toggle="tooltip" title="{{ __('Delete') }}"
                                                            data-original-title="{{ __('Delete') }}"
                                                            data-confirm="{{ __('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?') }}"
                                                            data-confirm-yes="document.getElementById('delete-form-{{ $bouns->id }}').submit();">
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
