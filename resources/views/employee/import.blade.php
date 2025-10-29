@extends('layouts.admin')
@section('page-title')
  {{ __('Import Employees') }}
@endsection
@section('content')
  <div class="row">
    {{ Form::open(['route' => ['importemployees'], 'method' => 'post', 'enctype' => 'multipart/form-data']) }}
    @csrf
  </div>
  <div class="row">
    <div class="col-md-12 ">
      <div class="card card-fluid">
        <div class="card-header">
          <h6 class="mb-0">{{ __('Excel Sheet') }}</h6>
        </div>
        <div class="card-body ">
          <div class="row">
            <div class="form-group col-md-12">
              {!! Form::label('file', __('File'), ['class' => 'form-label']) !!}<span class="text-danger pl-1">*</span>
              {!! Form::file('file', ['class' => 'form-control', 'required' => 'required']) !!}
            </div>
          </div>

        </div>
      </div>
    </div>

  </div>

  <div class="row">
    <div class="col-12">
      <input class="btn btn-primary float-end" type="submit" value="{{ __('Save') }}">
    </div>
  </div>
  {{ Form::close() }}
@endsection
