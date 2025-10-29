@php
  $users = \Auth::user();
  //$profile=asset(Storage::url('uploads/avatar/'));
  $profile = \App\Models\Utility::get_file('uploads/avatar');
  $languages = \App\Models\Utility::languages();
  $lang = isset($users->lang) ? $users->lang : 'en';
  $setting = \App\Models\Utility::colorset();
  $mode_setting = \App\Models\Utility::mode_layout();

  $unseenCounter = App\Models\ChMessage::where('to_id', Auth::user()->id)
      ->where('seen', 0)
      ->count();
@endphp

{{-- <header class="dash-header  {{(isset($mode_setting['cust_theme_bg']) && $mode_setting['cust_theme_bg'] == 'on')?'transprent-bg':''}}"> --}}

@if (isset($setting['cust_theme_bg']) && $setting['cust_theme_bg'] == 'on')
  <header class="dash-header transprent-bg">
  @else
    <header class="dash-header">
@endif

<div class="header-wrapper">
  <div class="me-auto dash-mob-drp">
    <ul class="list-unstyled">
      <li class="dash-h-item mob-hamburger">
        <a class="dash-head-link" href="#!" id="mobile-collapse">
          <div class="hamburger hamburger--arrowturn">
            <div class="hamburger-box">
              <div class="hamburger-inner"></div>
            </div>
          </div>
        </a>
      </li>

      <li class="dropdown dash-h-item drp-company">
        <a aria-expanded="false" aria-haspopup="false" class="dash-head-link dropdown-toggle arrow-none me-0"
          data-bs-toggle="dropdown" href="#" role="button">
          <span class="theme-avtar">
            <img class="img-fluid rounded-circle"
              src="{{ !empty(\Auth::user()->avatar) ? asset(Storage::url('uploads/avatar/' . \Auth::user()->avatar)) : asset(Storage::url('uploads/avatar/avatar.png')) }}">
          </span>
          <span class="hide-mob ms-2">{{ __('Hi, ') }}
            @if (!session()->has('applyBranch'))
              {{ \Auth::user()->name }}
            @else
              @php
                $name =
                    \Auth::user()->lang == 'ar'
                        ? __('Branch') . ' ' . FindBranch(session()->get('applyBranch'))->name_ar
                        : FindBranch(session()->get('applyBranch'))->name . ' ' . __('Branch');
              @endphp

              {{ $name }}
            @endif
            !
          </span>
          <i class="ti ti-chevron-down drp-arrow nocolor hide-mob"></i>
        </a>
        <div class="dropdown-menu dash-h-dropdown">

          <!-- <a class="dropdown-item" href="{{ route('change.mode') }}">
                            <i class="ti ti-circle-plus"></i>
                            <span>{{ Auth::user()->mode == 'light' ? __('Dark Mode') : __('Light Mode') }}</span>
                        </a> -->

          <a class="dropdown-item" href="{{ route('profile') }}">
            <i class="ti ti-user"></i>
            <span>{{ __('Profile') }}</span>
          </a>

          {{-- <a class="dropdown-item" href="{{ url('/applyBranch/0') }}">
            <i class="ti ti-user"></i>
            <span>{{ __('Main Branch') }}</span>
          </a>

          @foreach (GetBranchesForMenu() as $key => $branch)
            <a class="dropdown-item" href="{{ url('/applyBranch/' . $key) }}">
              <i class="ti ti-user"></i>
              <span>{{ $branch }}</span>
            </a>
          @endforeach --}}

          <a class="dropdown-item" href="{{ route('logout') }}"
            onclick="event.preventDefault(); document.getElementById('frm-logout').submit();">
            <i class="ti ti-power"></i>
            <span>{{ __('Logout') }}</span>
          </a>
          <form action="{{ route('logout') }}" class="d-none" id="frm-logout" method="POST">
            {{ csrf_field() }}
          </form>

        </div>
      </li>

      @if (session()->has('company_id'))
        <li class="dash-h-item " style="margin-inline: 2em">
          @php
            $companyName = \App\Models\Company::find(session('company_id'))->name_en;
          @endphp
          <p class="text-dark dash-head-link">You are viewing: {{ $companyName }}</p>
        </li>
      @endif

      @if (session()->has('main_id') && auth()->user()->type != 'Main')
        <li class="dropdown dash-h-item drp-company">
          <a aria-expanded="false" aria-haspopup="false" class="dash-head-link dropdown-toggle arrow-none me-0"
            href="{{ route('company.login', \Crypt::encrypt(session()->get('main_id'))) }}" role="button">
            {{ __('Switch To Master Account') }}
          </a>
        </li>
      @endif

    </ul>
  </div>
  <div class="ms-auto">
    <ul class="list-unstyled">
      {{-- @if (\Auth::user()->type != 'client' && \Auth::user()->type != 'super admin')
                        <li class="dropdown dash-h-item drp-notification">
                            <a class="dash-head-link arrow-none me-0" href="{{ url('chats') }}" aria-haspopup="false"
                               aria-expanded="false">
                                <i class="ti ti-brand-hipchat"></i>
                                <span class="bg-danger dash-h-badge message-toggle-msg  message-counter custom_messanger_counter beep"> {{ $unseenCounter }}<span
                                        class="sr-only"></span></span>
                            </a>

                        </li>
                    @endif --}}

      {{-- <li class="dropdown dash-h-item drp-language">
        <a class="dash-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
          role="button" aria-haspopup="false" aria-expanded="false">
          <i class="ti ti-world nocolor"></i>
          <span class="drp-text hide-mob">{{ Str::upper(isset($lang) ? $lang : 'en') }}</span>
          <i class="ti ti-chevron-down drp-arrow nocolor"></i>
        </a>
        <div class="dropdown-menu dash-h-dropdown dropdown-menu-end">

          @foreach (['ar', 'en'] as $language)
            <a href="{{ route('change.language', $language) }}"
              class="dropdown-item @if ($language == $lang) text-danger @endif">
              <span>{{ Str::upper($language) }}</span>
            </a>
          @endforeach
          <h></h>

          <!--<a class="dropdown-item text-primary"-->
          <!--  href="{{ route('manage.language', [isset($lang) ? $lang : 'en']) }}">{{ __('Manage Language ') }}</a>-->

        </div>
      </li> --}}
    </ul>
  </div>
</div>
</header>
