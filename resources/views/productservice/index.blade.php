@extends('layouts.admin')
@section('page-title')
  {{ __('Manage Product & Services') }}
@endsection
@push('script-page')
@endpush
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ __('Product & Services') }}</li>
@endsection
@section('action-btn')
  <div class="float-end">
    {{--        <a class="btn btn-sm btn-primary" data-bs-toggle="collapse" href="#multiCollapseExample1" role="button" aria-expanded="false" aria-controls="multiCollapseExample1" data-bs-toggle="tooltip" title="{{__('Filter')}}"> --}}
    {{--            <i class="ti ti-filter"></i> --}}
    {{--        </a> --}}
    <a class="btn btn-sm btn-primary" data-ajax-popup="true" data-bs-toggle="tooltip" data-size="md"
      data-title="{{ __('Import product CSV file') }}" data-url="{{ route('productservice.file.import') }}" href="#"
      title="{{ __('Import') }}">
      <i class="ti ti-file-import"></i>
    </a>
    <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip" href="{{ route('productservice.export') }}"
      title="{{ __('Export') }}">
      <i class="ti ti-file-export"></i>
    </a>

    <a class="btn btn-sm btn-primary" data-ajax-popup="true" data-bs-toggle="tooltip" data-size="lg"
      data-url="{{ route('productservice.create') }}" href="#" title="{{ __('Create New Product') }}">
      <i class="ti ti-plus"></i>
    </a>

  </div>
@endsection

@section('content')
  <div class="row">
    <div class="col-sm-12">
      <div class=" mt-2 {{ isset($_GET['category']) ? 'show' : '' }}" id="multiCollapseExample1">
        <div class="card">
          <div class="card-body">
            {{ Form::open(['route' => ['productservice.index'], 'method' => 'GET', 'id' => 'product_service']) }}
            <div class="d-flex align-items-center justify-content-end">
              <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                <div class="btn-box">
                  {{ Form::label('category', __('Category'), ['class' => 'form-label']) }}
                  {{ Form::select('category', $category, null, ['class' => 'form-control select', 'id' => 'choices-multiple', 'required' => 'required']) }}
                </div>
              </div>
              <div class="col-auto float-end ms-2 mt-4">
                <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip" href="#"
                  onclick="document.getElementById('product_service').submit(); return false;"
                  title="{{ __('apply') }}">
                  <span class="btn-inner--icon"><i class="ti ti-search"></i></span>
                </a>
                <a class="btn btn-sm btn-danger" data-bs-toggle="tooltip" href="{{ route('productservice.index') }}"
                  title="{{ __('Reset') }}">
                  <span class="btn-inner--icon"><i class="ti ti-trash-off "></i></span>
                </a>
              </div>

            </div>
            {{ Form::close() }}
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-xl-12">
      <div class="card">
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>
                  <th>{{ __('Name') }}</th>
                  <th>{{ __('Sku') }}</th>
                  <th>{{ __('Tax Code') }}</th>
                  <th>{{ __('Sale Price') }}</th>
                  <th>{{ __('Purchase Price') }}</th>
                  <th>{{ __('Tax') }}</th>
                  <th>{{ __('Branch') }}</th>
                  <th>{{ __('Category') }}</th>
                  <th>{{ __('Sub Category') }}</th>
                  <th>{{ __('Unit') }}</th>
                  <th>{{ __('Quantity') }}</th>
                  <th>{{ __('Type') }}</th>
                  <th>{{ __('Action') }}</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($productServices as $productService)
                  <tr class="font-style">
                    <td>{{ $productService->name }}</td>
                    <td>{{ $productService->sku }}</td>
                    <td>{{ $productService->tax_code }}</td>
                    <td>{{ \Auth::user()->priceFormat($productService->sale_price) }}</td>
                    <td>{{ \Auth::user()->priceFormat($productService->purchase_price) }}</td>
                    <td>
                      @if (!empty($productService->tax_id))
                        @php
                          $taxes = \Utility::tax($productService->tax_id);
                        @endphp

                        @foreach ($taxes as $tax)
                          {{ !empty($tax) ? $tax->name : '' }}<br>
                        @endforeach
                      @else
                        -
                      @endif
                    </td>
                    <td>{{ !empty($productService->branch) ? $productService->branch->name : '' }}</td>
                    <td>{{ !empty($productService->category) ? $productService->category->name : '' }}</td>
                    <td>{{ !empty($productService->subCategory) ? $productService->subCategory->name : '' }}</td>
                    <td>{{ !empty($productService->unit()) ? $productService->unit()->name : '' }}</td>
                    <td>{{ $productService->quantity }}</td>
                    <td>{{ $productService->type }}</td>

                    @if (Gate::check('edit product & service') || Gate::check('delete product & service'))
                      <td class="Action">
                        <div class="action-btn bg-warning ms-2">
                          <a class="mx-3 btn btn-sm align-items-center" data-ajax-popup="true" data-bs-toggle="tooltip"
                            data-title="{{ __('Warehouse Details') }}"
                            data-url="{{ route('productservice.detail', $productService->id) }}" href="#"
                            title="{{ __('Warehouse Details') }}">
                            <i class="ti ti-eye text-white"></i>
                          </a>
                        </div>

                        @can('edit product & service')
                          <div class="action-btn bg-info ms-2">
                            <a class="mx-3 btn btn-sm  align-items-center" data-ajax-popup="true" data-bs-toggle="tooltip"
                              data-size="lg " data-title="{{ __('Product Edit') }}"
                              data-url="{{ route('productservice.edit', $productService->id) }}" href="#"
                              title="{{ __('Edit') }}">
                              <i class="ti ti-pencil text-white"></i>
                            </a>
                          </div>
                        @endcan
                        @can('delete product & service')
                          <div class="action-btn bg-danger ms-2">
                            {!! Form::open([
                                'method' => 'DELETE',
                                'route' => ['productservice.destroy', $productService->id],
                                'id' => 'delete-form-' . $productService->id,
                            ]) !!}
                            <a class="mx-3 btn btn-sm  align-items-center bs-pass-para" data-bs-toggle="tooltip"
                              href="#" title="{{ __('Delete') }}"><i class="ti ti-trash text-white"></i></a>
                            {!! Form::close() !!}
                          </div>
                        @endcan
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
