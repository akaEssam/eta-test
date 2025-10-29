@extends('layouts.admin')
@php
  // $profile=asset(Storage::url('uploads/avatar/'));
  $profile = \App\Models\Utility::get_file('uploads/avatar');
@endphp
@section('page-title')
  {{ __('Invoice Settings') }}
@endsection
@push('script-page')
  <script>
    var scrollSpy = new bootstrap.ScrollSpy(document.body, {
      target: '#useradd-sidenav',
      offset: 300,
    })
    $(".list-group-item").click(function() {
      $('.list-group-item').filter(function() {
        return this.href == id;
      }).parent().removeClass('text-primary');
    });
  </script>
@endpush
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ __('Settings') }}</li>
@endsection
@section('content')
  <div class="row">
    <div class="col-xl-3">
      <div class="card sticky-top" style="top:30px">
        <div class="list-group list-group-flush" id="useradd-sidenav">
          <a class="list-group-item list-group-item-action border-0" href="#personal_info">{{ __('Settings') }} <div
              class="float-end"><i class="ti ti-chevron-right"></i></div></a>
        </div>
      </div>
    </div>
    <div class="col-xl-9">
      <div class="card" id="personal_info">
        <div class="card-header">
          <h5>{{ __('Settings Info') }}</h5>
        </div>
        <div class="card-body">
          {{ Form::open(['url' => route('egInvoice.settings.edit', ['main_type' => request()->query('main_type', 1)]), 'method' => 'post', 'enctype' => 'multipart/form-data']) }}
          @csrf
          <div class="row">

            @foreach ($data as $key => $raw)
              @if ($raw->key == 'logo')
                <div class="col-lg-6 col-md-6">
                  <div class="form-group">
                    <div class="choose-files">
                      <label for="avatar">
                        <div class=" bg-primary profile_update"> <i
                            class="ti ti-upload px-1"></i>{{ __('Choose file here') }}</div>
                        <input class="form-control file" data-filename="profile_update" id="avatar" name="logo"
                          type="file">
                      </label>

                      <img height="100px" src="{{ asset('/storage/' . $raw->value) }}" width="100px">
                    </div>
                    <span
                      class="text-xs text-muted">{{ __('Please upload a valid image file. Size of image should not be more than 2MB.') }}</span>
                    @error('avatar')
                      <span class="invalid-feedback text-danger text-xs" role="alert">{{ '' }}</span>
                    @enderror
                  </div>
                </div>
                @continue
              @endif
              <div class="col-lg-6 col-sm-6">
                <div class="form-group">
                  <label class="col-form-label text-dark">{{ __($raw->key) }}</label>
                  <input class="form-control @error('name') is-invalid @enderror" name="{{ $raw->key }}"
                    placeholder="{{ __('Enter ' . $raw->key) }}" required
                    type="{{ app(\App\Http\Controllers\EG_Invoice\SettingsMapper::class)->__invoke($raw->key) }}"
                    value="{{ $raw->value }}">
                  @error('name')
                    <span class="invalid-feedback text-danger text-xs" role="alert">{{ $message }}</span>
                  @enderror
                </div>
              </div>
            @endforeach

          </div>

          <div class="col-lg-12 text-end">
            <input class="btn btn-print-invoice  btn-primary m-r-10" type="submit" value="{{ __('Save Changes') }}">
          </div>
        </div>
        </form>

      </div>

    </div>

  </div>
@endsection
