@extends('layouts.auth')
@php
  $logo = asset(Storage::url('uploads/logo/'));
  $company_logo = Utility::getValByName('company_logo');
  $settings = Utility::settings();

@endphp
@push('custom-scripts')
  @if (env('RECAPTCHA_MODULE') == 'on')
    {!! NoCaptcha::renderJs() !!}
  @endif
@endpush
@section('page-title')
  {{ __('Login') }}
@endsection

<!--Utility::languages()-->

@section('auth-topbar')
  {{-- <li class="nav-item ">
        <select class="btn btn-primary my-1 me-2 " onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);" id="language">
            @foreach (['ar', 'en'] as $language)


                <option class="" @if ($lang == $language) selected @endif value="{{ route('login',$language) }}">{{Str::upper($language)}}</option>
            @endforeach
        </select>
    </li> --}}
@endsection
@section('content')
  <div class="">
    <h2 class="mb-3 f-w-600">{{ __('Login') }}</h2>
  </div>
  {{ Form::open(['route' => 'login', 'method' => 'post', 'id' => 'loginForm']) }}
  @csrf
  <div class="">
    <div class="form-group mb-3">
      <label class="form-label" for="email">{{ __('Email') }}</label>
      <input autocomplete="email" autofocus class="form-control @error('email') is-invalid @enderror" id="email"
        name="email" required type="email" value="{{ old('email') }}">
      @error('email')
        <div class="invalid-feedback" role="alert">{{ $message }}</div>
      @enderror
    </div>
    <div class="form-group mb-3">
      <label class="form-label" for="password">{{ __('Password') }}</label>
      <input autocomplete="current-password" class="form-control @error('password') is-invalid @enderror" id="password"
        name="password" required type="password">
      @error('password')
        <div class="invalid-feedback" role="alert">{{ $message }}</div>
      @enderror

    </div>

    @if (env('RECAPTCHA_MODULE') == 'on')
      <div class="form-group mb-3">
        {!! NoCaptcha::display() !!}
        @error('g-recaptcha-response')
          <span class="small text-danger" role="alert">
            <strong>{{ $message }}</strong>
          </span>
        @enderror
      </div>
    @endif
    <div class="form-group mb-4">

      @if (Route::has('password.request'))
        <a class="text-xs" href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a>
      @endif

    </div>
    <div class="d-grid">
      <button class="btn-login btn btn-primary btn-block mt-2" id="login_button"
        type="submit">{{ __('Login') }}</button>
    </div>

  </div>
  {{ Form::close() }}
@endsection

<script src="{{ asset('js/jquery.min.js') }}"></script>
<script>
  $(document).ready(function() {
    $("#form_data").submit(function(e) {
      $("#login_button").attr("disabled", true);
      return true;
    });
  });
</script>
