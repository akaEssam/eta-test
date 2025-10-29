@extends('layouts.admin')

@section('page-title')
    {{ __('Manage Fake Vacation') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item">{{ __('Fake Vacation') }}</li>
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
                                    <th>{{ __('Id') }}</th>
                                    <th>{{ __('Employee Name') }}</th>
                                    <th>{{ __('Employee Email') }}</th>
                                    <th>{{ __('Vacation Count') }}</th>
                                    <th>{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody class="font-style">
                                @foreach ($data as $raw)
                                    <tr>

                                        <td>{{ $raw->employee_id }}</td>
                                        <td>{{ $raw->name }}</td>
                                        <td>{{ $raw->email }}</td>
                                        <td>{{ $raw->vacation_count }}</td>

                                        <td class="Action">
                                            <span>

                                                <div class="action-btn bg-primary ms-2">
                                                    <a href="#" class="mx-3 btn btn-sm align-items-center"
                                                        data-url="{{ route('faker.create', $raw->employee_id) }}"
                                                        data-ajax-popup="true" data-title="{{ __('Add Vacation') }}"
                                                        data-bs-toggle="tooltip" title="{{ __('Add') }}"
                                                        data-original-title="{{ __('Add') }}">
                                                        <i class="ti ti-pencil text-white"></i>
                                                    </a>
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
