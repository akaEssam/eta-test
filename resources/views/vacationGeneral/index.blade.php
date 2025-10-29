@extends('layouts.admin')

@section('page-title')
  {{ __('Manage General Vacations') }}
@endsection
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ __('General Vacations') }}</li>
@endsection

@section('action-btn')
  {{-- @can('create employees Vacations Types') --}}

  <div class="float-end">
    {{--        <a class="btn btn-sm btn-primary" data-bs-toggle="collapse" href="#multiCollapseExample1" role="button" aria-expanded="false" aria-controls="multiCollapseExample1" data-bs-toggle="tooltip" title="{{__('Filter')}}"> --}}
    {{--            <i class="ti ti-filter"></i> --}}
    {{--        </a> --}}

    <a class="btn btn-sm btn-primary" data-ajax-popup="true" data-bs-toggle="tooltip" data-size="lg"
      data-title="{{ __('Create New General Vacation') }}" data-url="{{ route('vacationGeneral.create') }}" href="#"
      title="{{ __('Create') }}">
      <i class="ti ti-plus"></i>
    </a>
  </div>
  {{-- @endcan --}}
@endsection

@section('content')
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
                  <th>{{ __('# Days') }}</th>

                  @if (Gate::check('edit employees Vacations General') || Gate::check('delete employees Vacations General') || true)
                    <th>{{ __('Action') }}</th>
                  @endif
                </tr>
              </thead>
              <tbody class="font-style">
                @foreach ($VacationGeneral as $item)
                  <tr>

                    <td>{{ ucfirst($item->title) }}</td>
                    <td>{{ $item->creator?->name ? ucfirst($item->creator->name) : '' }}</td>
                    <td>{{ $item->days }}</td>

                    @if (Gate::check('edit employees Vacations Types') || Gate::check('delete employees Vacations Types') || true)
                      <td class="Action">
                        <span>

                          @can('edit employees Vacations')
                            <div class="action-btn bg-primary ms-2">

                              <a class="mx-3 btn btn-sm align-items-center" data-ajax-popup="true" data-bs-toggle="tooltip"
                                data-original-title="{{ __('Edit') }}" data-title="{{ __('Edit General Vacation') }}"
                                data-url="{{ route('vacationGeneral.edit', $item->id) }}" href="#"
                                title="{{ __('Edit') }}">
                                <i class="ti ti-pencil text-white"></i>
                              </a>
                            </div>
                          @endcan
                          @can('delete employees Vacations')
                            <div class="action-btn bg-danger ms-2">

                              {!! Form::open([
                                  'method' => 'DELETE',
                                  'route' => ['vacationGeneral.destroy', $item->id],
                                  'id' => 'delete-form-' . $item->id,
                              ]) !!}

                              <a class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip"
                                data-confirm-yes="document.getElementById('delete-form-{{ $item->id }}').submit();"
                                data-confirm="{{ __('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?') }}"
                                data-original-title="{{ __('Delete') }}" href="#" title="{{ __('Delete') }}">
                                <i class="ti ti-trash text-white"></i>
                              </a>
                              {!! Form::close() !!}
                            </div>
                          @endcan
                        </span>
                      </td>
                    @endif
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
