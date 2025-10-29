@php
  $logo = asset(Storage::url('uploads/logo/'));
  
  $company_favicon = Utility::getValByName('company_favicon');
  
  $SITE_RTL = Utility::getValByName('SITE_RTL');
  $setting = \App\Models\Utility::colorset();
  $color = 'theme-3';
  if (!empty($setting['color'])) {
      $color = $setting['color'];
  }
  $mode_setting = \App\Models\Utility::mode_layout();
  
@endphp
<!DOCTYPE html>
<html dir="{{ $SITE_RTL == 'on' ? 'rtl' : '' }}" lang="en">
  <meta content="{{ csrf_token() }}" id="csrf-token" name="csrf-token">

  <head>
    <title>
      {{ Utility::getValByName('title_text') ? Utility::getValByName('title_text') : config('app.name', 'ERPGO') }} -
      @yield('page-title')</title>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

    <!-- Meta -->
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" name="viewport" />
    <meta content="IE=edge" http-equiv="X-UA-Compatible" />
    <meta content="{{ url('') . '/' . config('chatify.path') }}" data-user="{{ Auth::user()->id }}" name="url">
    <link
      href="{{ $logo . '/' . (isset($company_favicon) && !empty($company_favicon) ? $company_favicon : 'favicon.png') }}"
      rel="icon" sizes="16x16" type="image">

    <!-- Favicon icon -->
    {{-- <link rel="icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/x-icon"/> --}}
    <!-- Calendar-->
    <link href="{{ asset('assets/css/plugins/main.css') }}" rel="stylesheet">

    <link href="{{ asset('assets/css/plugins/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/plugins/flatpickr.min.css') }}" rel="stylesheet">

    <link href="{{ asset('assets/css/plugins/animate.min.css') }}" rel="stylesheet">

    <!-- font css -->
    <link href="{{ asset('assets/fonts/tabler-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/fonts/feather.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/fonts/fontawesome.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/fonts/material.css') }}" rel="stylesheet">

    <!--bootstrap switch-->
    <link href="{{ asset('assets/css/plugins/bootstrap-switch-button.min.css') }}" rel="stylesheet">

    <!-- vendor css -->
    @if ($SITE_RTL == 'on')
      <link href="{{ asset('assets/css/style-rtl.css') }}" rel="stylesheet">
    @endif
    @if ($setting['cust_darklayout'] == 'on')
      <link href="{{ asset('assets/css/style-dark.css') }}" rel="stylesheet">
    @else
      <link href="{{ asset('assets/css/style.css') }}" id="main-style-link" rel="stylesheet">
    @endif

    <link href="{{ asset('assets/css/customizer.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" id="main-style-link" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet">

    <link href="https://code.jquery.com/ui/1.13.0/themes/smoothness/jquery-ui.css" rel="stylesheet">

    @stack('css-page')
  </head>

  <body class="{{ $color }}">
    <div class="row">
      <div class="col-xs-12">
        <div class="d-flex justify-content-center align-items-center p-5">
          @foreach (\App\Models\Company::all() as $company)
            <a href="{{ route('set-company', $company->id) }}">
              <div class="px-5 py-3 bg-primary text-white" style="margin-inline-end: 2em">{{ $company->name_en }}</div>
            </a>
          @endforeach
        </div>
      </div>
  </body>

</html>
