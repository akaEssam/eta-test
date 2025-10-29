@extends('layouts.admin')

@section('page-title')
  {{ __('Loan') }}
@endsection
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ __('Loan') }}</li>
@endsection

@section('action-btn')
  <div class="float-end">
    {{-- @can('create leave')
      <a href="#" data-size="lg" data-url="{{ route('leave.create') }}" data-ajax-popup="true" data-bs-toggle="tooltip"
        title="{{ __('Create') }}" data-title="{{ __('Create Leave') }}" class="btn btn-sm btn-primary">
        <i class="ti ti-plus"></i>
      </a>
    @endcan --}}
  </div>
@endsection

@section('content')
  <div class="row">
    <div class="col-xl-12">
      <div class="card">
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>
                  <th>{{ __('Employee') }}</th>
                  <th>{{ __('Amount') }}</th>
                  <th>{{ __('status') }}</th>
                  <th>{{ __('acceptedBy') }}</th>
                  <th width="200px">{{ __('Action') }}</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($loans as $loan)
                  <tr>
                    <td>{{ $loan->employee->name }}</td>
                    <td>{{ $loan->amount }}</td>
                    <td>{{ $loan->status == 2 ? __('Pending') : ($loan->status == 1 ? __('Approved') : __('Declined')) }}
                    </td>
                    <td>
                      {{ $loan->acceptedBy->name }}
                    </td>
                    <td>
                      @if ($loan->status == 2)
                        <a class="btn btn-primary" href="{{ url('approve-loan/' . $loan->id) }}">{{ __('approve') }}</a>
                        <a class="btn btn-danger" href="{{ url('decline-loan/' . $loan->id) }}">{{ __('decline') }}</a>
                      @endif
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

@push('script-page')
@endpush
