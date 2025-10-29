@php
  // $logo=asset(Storage::url('uploads/logo/'));
  $logo = \App\Models\Utility::get_file('uploads/logo/');

  $company_logo = Utility::getValByName('company_logo_dark');
  $company_logos = Utility::getValByName('company_logo_light');
  $setting = \App\Models\Utility::colorset();
  $mode_setting = \App\Models\Utility::mode_layout();
  $emailTemplate = \App\Models\EmailTemplate::first();
  $lang = Auth::user()->lang;
  $branches = Utility::getBranches();

@endphp

{{-- <nav class="dash-sidebar light-sidebar {{(isset($mode_setting['cust_theme_bg']) && $mode_setting['cust_theme_bg'] == 'on')?'transprent-bg':''}}"> --}}

@if (isset($setting['cust_theme_bg']) && $setting['cust_theme_bg'] == 'on')
  <nav class="dash-sidebar light-sidebar transprent-bg">
  @else
    <nav class="dash-sidebar light-sidebar">
@endif
<div class="navbar-wrapper">
  <div class="m-header main-logo">
    <a class="b-brand" href="{{ url('/') }}">
      @if ($setting['cust_darklayout'] && $setting['cust_darklayout'] == 'on')
        <img alt="{{ config('app.name', 'ERPGo') }}" class="logo logo-lg"
          src="{{ $logo . '/' . (isset($company_logos) && !empty($company_logos) ? $company_logos : 'logo-dark.png') }}">
      @else
        <img alt="{{ config('app.name', 'ERPGo') }}" class="logo logo-lg"
          src="{{ $logo . '/' . (isset($company_logo) && !empty($company_logo) ? $company_logo : 'logo-dark.png') }}">
      @endif
    </a>
  </div>
  <div class="navbar-content">
    @if (\Auth::user()->type != 'client' || true)
      <ul class="dash-navbar">

        <!------------------- Start Dashboard ------------------->

        @if (Gate::check('show hrm dashboard') || Gate::check('show project dashboard') || Gate::check('show account dashboard'))
          <li
            class="dash-item dash-hasmenu
                                {{ Request::segment(1) == null ||
                                Request::segment(1) == 'account-dashboard' ||
                                Request::segment(1) == 'income report' ||
                                Request::segment(1) == 'report' ||
                                Request::segment(1) == 'reports-payroll' ||
                                Request::segment(1) == 'reports-leave' ||
                                Request::segment(1) == 'reports-monthly-attendance'
                                    ? 'active dash-trigger'
                                    : '' }}">
            <a class="dash-link " href="{{ url('/') }}"><span class="dash-micon"><i
                  class="ti ti-home"></i></span><span class="dash-mtext">{{ __('Dashboard') }}</span>
            </a>
            <ul class="dash-submenu">
              @if (\Auth::user()->show_account() == 1 && Gate::check('show account dashboard'))
                <li
                  class="dash-item dash-hasmenu {{ Request::segment(1) == null || Request::segment(1) == 'report' ? ' active dash-trigger' : '' }}">
                  <a class="dash-link" href="#">{{ __('Accounting ') }}<span class="dash-arrow"><i
                        data-feather="chevron-right"></i></span></a>
                  <ul class="dash-submenu">
                    @can('show account dashboard')
                      <li
                        class="dash-item {{ Request::segment(1) == null || Request::segment(1) == 'account-dashboard' ? ' active' : '' }}">
                        <a class="dash-link" href="{{ route('dashboard') }}">{{ __(' Overview') }}</a>
                      </li>
                    @endcan
                    @if (Gate::check('income report') ||
                            Gate::check('expense report') ||
                            Gate::check('income vs expense report') ||
                            Gate::check('tax report') ||
                            Gate::check('loss & profit report') ||
                            Gate::check('invoice report') ||
                            Gate::check('bill report') ||
                            Gate::check('stock report') ||
                            Gate::check('invoice report') ||
                            Gate::check('manage transaction') ||
                            Gate::check('statement report'))
                      <li
                        class="dash-item dash-hasmenu
                                                              {{ Request::segment(1) == 'report' ? 'active dash-trigger ' : '' }}">

                        <a class="dash-link" href="#">{{ __('Reports') }}<span class="dash-arrow"><i
                              data-feather="chevron-right"></i></span></a>
                        <ul class="dash-submenu">
                          @can('expense report')
                            <li
                              class="dash-item {{ Request::route()->getName() == 'report.expense.summary' ? ' active' : '' }}">
                              <a class="dash-link"
                                href="{{ route('report.expense.summary') }}">{{ __('Expense Summary') }}</a>
                            </li>
                          @endcan
                          @can('income vs expense report')
                            <li
                              class="dash-item {{ Request::route()->getName() == 'report.income.vs.expense.summary' ? ' active' : '' }}">
                              <a class="dash-link"
                                href="{{ route('report.income.vs.expense.summary') }}">{{ __('Income VS Expense') }}</a>
                            </li>
                          @endcan
                          @can('statement report')
                            <li
                              class="dash-item {{ Request::route()->getName() == 'report.account.statement' ? ' active' : '' }}">
                              <a class="dash-link"
                                href="{{ route('report.account.statement') }}">{{ __('Account Statement') }}</a>
                            </li>
                          @endcan
                          @can('invoice report')
                            <li
                              class="dash-item {{ Request::route()->getName() == 'report.invoice.summary' ? ' active' : '' }}">
                              <a class="dash-link"
                                href="{{ route('report.invoice.summary') }}">{{ __('Invoice Summary') }}</a>
                            </li>
                          @endcan
                          @can('bill report')
                            <li
                              class="dash-item {{ Request::route()->getName() == 'report.bill.summary' ? ' active' : '' }}">
                              <a class="dash-link"
                                href="{{ route('report.bill.summary') }}">{{ __('Bill Summary') }}</a>
                            </li>
                          @endcan

                          @can('stock report')
                            <li
                              class="dash-item {{ Request::route()->getName() == 'report.product.stock.report' ? ' active' : '' }}">
                              <a class="dash-link"
                                href="{{ route('report.product.stock.report') }}">{{ __('Product Stock') }}</a>
                            </li>
                          @endcan
                          @can('loss & profit report')
                            <li
                              class="dash-item {{ Request::route()->getName() == 'report.profit.loss.summary' ? ' active' : '' }}">
                              <a class="dash-link"
                                href="{{ route('report.profit.loss.summary') }}">{{ __('Profit & Loss') }}</a>
                            </li>
                          @endcan
                          @can('manage transaction')
                            <li
                              class="dash-item {{ Request::route()->getName() == 'transaction.index' || Request::route()->getName() == 'transfer.create' || Request::route()->getName() == 'transaction.edit' ? ' active' : '' }}">
                              <a class="dash-link" href="{{ route('transaction.index') }}">{{ __('Transaction') }}</a>
                            </li>
                          @endcan
                          @can('income report')
                            <li
                              class="dash-item {{ Request::route()->getName() == 'report.income.summary' ? ' active' : '' }}">
                              <a class="dash-link"
                                href="{{ route('report.income.summary') }}">{{ __('Income Summary') }}</a>
                            </li>
                          @endcan
                          @can('tax report')
                            <li
                              class="dash-item {{ Request::route()->getName() == 'report.tax.summary' ? ' active' : '' }}">
                              <a class="dash-link" href="{{ route('report.tax.summary') }}">{{ __('Tax Summary') }}</a>
                            </li>
                          @endcan
                        </ul>
                      </li>
                    @endif
                  </ul>
                </li>
              @endif

              {{-- @if (\Auth::user()->show_hrm() == 1)
                <li class="dash-item dash-hasmenu">
                  <a class="dash-link" href="#">{{ __('HRM') }}<span class="dash-arrow"><i data-feather="chevron-right"></i></span></a>
                            <ul class="dash-submenu">
                                @can('show hrm dashboard')
                                <li class="dash-item {{ \Request::route()->getName() == 'hrm.dashboard' ? ' active' : '' }}">
                                    <a class="dash-link" href="{{ route('hrm.dashboard') }}">{{ __(' Overview') }}</a>
                                </li>
                                @endcan

                                @can('manage report')
                                <li aria-expanded="{{ Request::segment(1) == 'reports-monthly-attendance' || Request::segment(1) == 'reports-leave' || Request::segment(1) == 'reports-payroll' ? 'true' : 'false' }}" class="dash-item dash-hasmenu {{ Request::segment(1) == 'reports-monthly-attendance' || Request::segment(1) == 'reports-leave' || Request::segment(1) == 'reports-payroll' ? 'active dash-trigger' : '' }}" data-toggle="collapse" href="#hr-report" role="button">
                                    <a class="dash-link" href="#">{{ __('Reports') }}<span class="dash-arrow"><i data-feather="chevron-right"></i></span></a>
                                    <ul class="dash-submenu">
                                        <li class="dash-item {{ request()->is('reports-payroll') ? 'active' : '' }}">
                                            <a class="dash-link" href="{{ route('report.payroll') }}">{{ __('Payroll') }}</a>
                                        </li>
                                        <li class="dash-item {{ request()->is('reports-leave') ? 'active' : '' }}">
                                            <a class="dash-link" href="{{ route('report.leave') }}">{{ __('Leave') }}</a>
                                        </li>
                                        <li class="dash-item {{ request()->is('reports-monthly-attendance') ? 'active' : '' }}">
                                            <a class="dash-link" href="{{ route('report.monthly.attendance') }}">{{ __('Monthly Attendance') }}</a>
                                        </li>

                                    </ul>
                                </li>
                                @endcan
                            </ul>
                    </li>
                    @endif

                    @if (\Auth::user()->show_project() == 1)
                    @can('show project dashboard')
                    <li class="dash-item {{ Request::route()->getName() == 'project.dashboard' ? ' active' : '' }}">
                        <a class="dash-link" href="{{ route('project.dashboard') }}">{{ __('Project') }}</a>
                    </li>
                    @endcan
                    @endif --}}

            </ul>
          </li>
        @endif

        <!------------------- End Dashboard ------------------->

        <!------------------- Start Account ------------------->

        <li
          class="dash-item dash-hasmenu {{ (Request::route()->getName() == 'print-setting' ||
              Request::segment(1) == 'customer' ||
              Request::segment(1) == 'vender' ||
              Request::segment(1) == 'proposal' ||
              Request::segment(1) == 'bank-account' ||
              Request::segment(1) == 'bank-transfer' ||
              Request::segment(1) == 'invoice' ||
              Request::segment(1) == 'revenue' ||
              Request::segment(1) == 'credit-note' ||
              Request::segment(1) == 'taxes' ||
              Request::segment(1) == 'branch' ||
              Request::segment(1) == 'product-category' ||
              Request::segment(1) == 'product-category-sub' ||
              Request::segment(1) == 'product-unit' ||
              Request::segment(1) == 'payment-method' ||
              Request::segment(1) == 'custom-field' ||
              Request::segment(1) == 'chart-of-account-type' ||
              (Request::segment(1) == 'transaction' &&
                  Request::segment(2) != 'ledger' &&
                  Request::segment(2) != 'balance-sheet' &&
                  Request::segment(2) != 'trial-balance') ||
              Request::segment(1) == 'goal' ||
              Request::segment(1) == 'budget' ||
              Request::segment(1) == 'chart-of-account' ||
              Request::segment(1) == 'journal-entry' ||
              Request::segment(2) == 'ledger' ||
              Request::segment(2) == 'balance-sheet' ||
              Request::segment(2) == 'trial-balance' ||
              Request::segment(1) == 'client' ||
              Request::segment(1) == 'clients' ||
              Request::route()->getName() == 'egInvoice.settings' ||
              Request::segment(1) == 'productservice') &&
          (request()->query('main_type') == null || request()->query('main_type') == 1)
              ? ' active dash-trigger'
              : '' }}">
          <a class="dash-link " href="#!">
            <span class="dash-micon"><i class="ti ti-shopping-cart"></i></span><span
              class="dash-mtext">{{ __('LA7 Gym') }}</span><span class="dash-arrow">
              <i data-feather="chevron-right"></i></span>
          </a>
          <ul class="dash-submenu">

            @if (Gate::check('manage customer'))
              <li class="dash-item {{ Request::segment(1) == 'customer' ? 'active' : '' }}">
                <a class="dash-link" href="{{ route('customer.index', ['main_type' => 1]) }}">{{ __('Customer') }}</a>
              </li>
            @endif
            @if (Gate::check('manage client'))
              <li
                class="dash-item {{ Request::segment(1) == 'client' || Request::segment(1) == 'clients' ? 'active' : '' }}">
                <a class="dash-link" href="{{ route('clients.index', ['main_type' => 1]) }}">{{ __('Clients') }}</a>
              </li>
            @endif
            @if (Gate::check('manage vender'))
              <li class="dash-item {{ Request::segment(1) == 'vender' ? 'active' : '' }}">
                <a class="dash-link" href="{{ route('vender.index', ['main_type' => 1]) }}">{{ __('Vendor') }}</a>
              </li>
            @endif

            @if (Gate::check('manage bank account') || Gate::check('manage bank transfer'))
              <li
                class="dash-item dash-hasmenu {{ Request::segment(1) == 'bank-account' || Request::segment(1) == 'bank-transfer' ? 'active dash-trigger' : '' }}">
                <a class="dash-link" href="#">{{ __('Banking') }}<span class="dash-arrow"><i
                      data-feather="chevron-right"></i></span></a>
                <ul class="dash-submenu">
                  <li
                    class="dash-item {{ Request::route()->getName() == 'bank-account.index' || Request::route()->getName() == 'bank-account.create' || Request::route()->getName() == 'bank-account.edit' ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('bank-account.index', ['main_type' => 1]) }}">{{ __('Account') }}</a>
                  </li>
                  <li
                    class="dash-item {{ Request::route()->getName() == 'bank-transfer.index' || Request::route()->getName() == 'bank-transfer.create' || Request::route()->getName() == 'bank-transfer.edit' ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('bank-transfer.index', ['main_type' => 1]) }}">{{ __('Transfer') }}</a>
                  </li>
                </ul>
              </li>
            @endif
            @if (Gate::check('manage invoice') ||
                    Gate::check('manage revenue') ||
                    Gate::check('manage credit note') ||
                    Gate::check('manage investments'))
              <li
                class="dash-item dash-hasmenu {{ Request::segment(1) == 'invoice' || Request::segment(1) == 'revenue' || Request::segment(1) == 'credit-note' ? 'active dash-trigger' : '' }}">
                <a class="dash-link" href="#">{{ __('Income') }}<span class="dash-arrow"><i
                      data-feather="chevron-right"></i></span></a>
                <ul class="dash-submenu">
                  <li
                    class="dash-item {{ (Request::route()->getName() == 'invoice.index' || Request::route()->getName() == 'invoice.create' || Request::route()->getName() == 'invoice.edit' || Request::route()->getName() == 'invoice.show') && request()->filled('customer_type', 1) ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('invoice.index', ['main_type' => 1, 'customer_type' => 1]) }}">{{ __('Customer Invoices') }}</a>
                  </li>
                  <li
                    class="dash-item {{ (Request::route()->getName() == 'invoice.index' || Request::route()->getName() == 'invoice.create' || Request::route()->getName() == 'invoice.edit' || Request::route()->getName() == 'invoice.show') && request()->filled('customer_type', 2) ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('invoice.index', ['main_type' => 1, 'customer_type' => 2]) }}">{{ __('Company Invoices') }}</a>
                  </li>
                  <li class="dash-item {{ Request::route()->getName() == 'etaInvoices' ? ' active' : '' }}">
                    <a class="dash-link" href="{{ route('etaInvoices') }}">{{ __('ETA Invoices') }}</a>
                  </li>
                  <li
                    class="dash-item {{ Request::route()->getName() == 'revenue.index' || Request::route()->getName() == 'revenue.create' || Request::route()->getName() == 'revenue.edit' ? ' active' : '' }}">
                    <a class="dash-link" href="{{ route('revenue.index', ['main_type']) }}">{{ __('Revenue') }}</a>
                  </li>
                  <li class="dash-item {{ Request::route()->getName() == 'credit.note' ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('credit.note', ['main_type' => 1]) }}">{{ __('Credit Note') }}</a>
                  </li>

                </ul>
              </li>
            @endif

            <li
              class="dash-item dash-hasmenu {{ Request::fullurl() == url('bill') || Request::fullurl() == url('payment') || Request::fullurl() == url('debit-note') ? 'active dash-trigger' : '' }}">
              <a class="dash-link" href="#">{{ __('Expenses') }}<span class="dash-arrow"><i
                    data-feather="chevron-right"></i></span></a>
              <ul class="dash-submenu">

                <li class="dash-item {{ Request::fullurl() == url('bill') ? 'active' : '' }}">
                  <a class="dash-link" href="{{ route('bill.index', ['main_type' => 1]) }}">{{ __('Bills') }}
                  </a>
                </li>

                {{-- <li class="dash-item {{ Request::fullurl() == url('payment') ? 'active' : '' }}">
                  <a class="dash-link" href="{{ url('payment') }}">{{ __('payment') }}
                  </a>
                </li>

                <li class="dash-item {{ Request::fullurl() == url('debit-note') ? 'active' : '' }}">
                  <a class="dash-link" href="{{ url('debit-note') }}">{{ __('Debit Note') }}
                  </a>
                </li> --}}

              </ul>
            </li>

            @if (Gate::check('manage chart of account') ||
                    Gate::check('manage journal entry') ||
                    Gate::check('balance sheet report') ||
                    Gate::check('ledger report') ||
                    Gate::check('trial balance report') ||
                    Gate::check('manage customJournalsSettings'))

              <li
                class="dash-item dash-hasmenu {{ Request::segment(1) == 'chart-of-account' || Request::segment(1) == 'journal-entry' || Request::segment(2) == 'ledger' || Request::segment(2) == 'balance-sheet' || Request::segment(2) == 'trial-balance' ? 'active dash-trigger' : '' }}">
                <a class="dash-link" href="#">{{ __('Double Entry') }}<span class="dash-arrow"><i
                      data-feather="chevron-right"></i></span></a>
                <ul class="dash-submenu">
                  <li
                    class="dash-item {{ Request::route()->getName() == 'chart-of-account.index' ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('chart-of-account.index', ['main_type' => 1]) }}">{{ __('Chart of Accounts') }}</a>
                  </li>
                  <li
                    class="dash-item {{ Request::route()->getName() == 'journal-entry.edit' || Request::route()->getName() == 'journal-entry.create' || Request::route()->getName() == 'journal-entry.index' || Request::route()->getName() == 'journal-entry.show' ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('journal-entry.index', ['main_type' => 1]) }}">{{ __('Journal Account') }}</a>
                  </li>
                  <li class="dash-item {{ Request::route()->getName() == 'report.ledger' ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('report.ledger', ['main_type' => 1]) }}">{{ __('Ledger Summary') }}</a>
                  </li>
                  <li class="dash-item {{ Request::route()->getName() == 'report.balance.sheet' ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('report.balance.sheet', ['main_type' => 1]) }}">{{ __('Balance Sheet') }}</a>
                  </li>

                  <li class="dash-item {{ Request::route()->getName() == 'report.income.sheet' ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('report.income.sheet', ['main_type' => 1]) }}">{{ __('Income Statement Sheet') }}</a>
                  </li>

                  <li class="dash-item {{ Request::route()->getName() == 'trial.balance' ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('trial.balance', ['main_type' => 1]) }}">{{ __('Trial Balance') }}</a>
                  </li>

                  @if (Gate::check('manage customJournalsSettings'))
                    <li
                      class="dash-item {{ Request::route()->getName() == 'customJournalSettings.index' ? ' active' : '' }}">
                      <a class="dash-link"
                        href="{{ route('customJournalSettings.index', ['main_type' => 1]) }}">{{ __('Custom Journal Settings') }}</a>
                    </li>
                  @endif

                </ul>
              </li>
            @endif
            @if (\Auth::user()->type == 'company')
              <li class="dash-item {{ Request::segment(1) == 'budget' ? 'active' : '' }}">
                <a class="dash-link"
                  href="{{ route('budget.index', ['main_type' => 1]) }}">{{ __('Budget Planner') }}</a>
              </li>
            @endif
            @if (Gate::check('manage goal'))
              <li class="dash-item {{ Request::segment(1) == 'goal' ? 'active' : '' }}">
                <a class="dash-link"
                  href="{{ route('goal.index', ['main_type' => 1]) }}">{{ __('Financial Goal') }}</a>
              </li>
            @endif
            @if (Gate::check('manage constant tax') ||
                    Gate::check('manage constant branch') ||
                    Gate::check('manage branch') ||
                    Gate::check('manage constant unit') ||
                    Gate::check('manage constant payment method') ||
                    Gate::check('manage constant custom field'))
              <li
                class="dash-item dash-hasmenu {{ Request::segment(1) == 'taxes' || Request::segment(1) == 'branch' || Request::segment(1) == 'product-category' || Request::segment(1) == 'product-category-sub' || Request::segment(1) == 'product-unit' || Request::segment(1) == 'payment-method' || Request::segment(1) == 'custom-field' || Request::segment(1) == 'chart-of-account-type' ? 'active dash-trigger' : '' }}">

                <a class="dash-link" href="#">{{ __('Accounting Setup') }} <i
                    class="ti ti-chevron-right"></i></a>
                <ul class="dash-submenu">
                  <li class="dash-item">
                    <a class="dash-link {{ Request::route()->getName() == 'taxes.index' ? ' active' : '' }}"
                      href="{{ route('taxes.index', ['main_type' => 1]) }}">{{ __('Taxes') }}
                      <div class="float-end"></div>
                    </a>
                  </li>
                  <li class="dash-item">
                    <a class="dash-link {{ request()->is('branch*') ? 'active' : '' }}"
                      href="{{ route('branch.index', ['main_type' => 1]) }}">{{ __('Cost Centers') }}
                      <div class="float-end"></div>
                    </a>
                  </li>
                  <li class="dash-item">
                    <a class="dash-link {{ Request::route()->getName() == 'product-category.index' ? 'active' : '' }}"
                      href="{{ route('product-category.index', ['main_type' => 1]) }}">{{ __('Category') }}
                      <div class="float-end"></div>
                    </a>
                  </li>

                  <li class="dash-item">
                    <a class="dash-link{{ Request::route()->getName() == 'product-unit.index' ? ' active' : '' }}"
                      href="{{ route('product-unit.index', ['main_type' => 1]) }}">{{ __('Unit') }}
                      <div class="float-end"> </div>
                    </a>
                  </li>

                </ul>
              </li>
            @endif

            @if (auth()->user()->can('manage pay slip'))
              <li class="dash-item {{ request()->is('payslip*') ? 'active' : '' }}">
                <a class="dash-link"
                  href="{{ route('payslip.index', ['main_type' => 1]) }}">{{ __('Payslip') }}</a>
              </li>
            @endif

            @if (auth()->user()->can('manage employees salaryOnDemand'))
              <li class="dash-item {{ request()->is('payslip*') ? 'active' : '' }}">
                <a class="dash-link" href="{{ route('loan.index', ['main_type' => 1]) }}">{{ __('Loan') }}</a>
              </li>
            @endif

            {{-- @if (auth()->user()->can('manage invoice types')) --}}
            <li class="dash-item {{ request()->is('invoice-types.*') ? 'active' : '' }}">
              <a class="dash-link"
                href="{{ route('invoice-types.index', ['main_type' => 1]) }}">{{ __('Invoice Types') }}</a>
            </li>
            {{-- @endif --}}

            @if (auth()->user()->can('manage invoices system'))
              <li class="dash-item {{ request()->is('invoices-system.*') ? 'active' : '' }}">
                <a class="dash-link"
                  href="{{ route('invoices-system.index') }}">{{ __('Invoices System', ['main_type' => 1]) }}</a>
              </li>
            @endif

            <li class="dash-item {{ Request::route()->getName() == 'egInvoice.settings' ? 'active' : '' }}">
              <a class="dash-link"
                href="{{ route('egInvoice.settings', ['main_type' => 1]) }}">{{ __('ETA Settings') }}
              </a>
            </li>

            @if (Gate::check('manage product & service'))
              <li class="dash-item {{ Request::segment(1) == 'productservice' ? 'active' : '' }}">
                <a class="dash-link"
                  href="{{ route('productservice.index', ['main_type' => 1]) }}">{{ __('Product & Services') }}
                </a>
              </li>
            @endif

            @foreach ($branches as $branch)
              <li
                class="dash-item {{ request()->url() == route('viewBranchInvoice.show', $branch->id) ? 'active dash-trigger' : '' }}">
                <a class="dash-link " href="{{ route('viewBranchInvoice.show', $branch->id) }}">
                  <span class="dash-mtext">{{ $branch->name }}</span>
                </a>
              </li>
            @endforeach

          </ul>
        </li>

        <li
          class="dash-item dash-hasmenu {{ (Request::route()->getName() == 'print-setting' ||
              Request::segment(1) == 'customer' ||
              Request::segment(1) == 'vender' ||
              Request::segment(1) == 'proposal' ||
              Request::segment(1) == 'bank-account' ||
              Request::segment(1) == 'bank-transfer' ||
              Request::segment(1) == 'invoice' ||
              Request::segment(1) == 'revenue' ||
              Request::segment(1) == 'credit-note' ||
              Request::segment(1) == 'taxes' ||
              Request::segment(1) == 'branch' ||
              Request::segment(1) == 'product-category' ||
              Request::segment(1) == 'product-category-sub' ||
              Request::segment(1) == 'product-unit' ||
              Request::segment(1) == 'payment-method' ||
              Request::segment(1) == 'custom-field' ||
              Request::segment(1) == 'chart-of-account-type' ||
              (Request::segment(1) == 'transaction' &&
                  Request::segment(2) != 'ledger' &&
                  Request::segment(2) != 'balance-sheet' &&
                  Request::segment(2) != 'trial-balance') ||
              Request::segment(1) == 'goal' ||
              Request::segment(1) == 'budget' ||
              Request::segment(1) == 'chart-of-account' ||
              Request::segment(1) == 'journal-entry' ||
              Request::segment(2) == 'ledger' ||
              Request::segment(2) == 'balance-sheet' ||
              Request::segment(2) == 'trial-balance' ||
              Request::segment(1) == 'client' ||
              Request::segment(1) == 'clients' ||
              Request::route()->getName() == 'egInvoice.settings' ||
              Request::segment(1) == 'productservice') &&
          request()->query('main_type') == 2
              ? ' active dash-trigger'
              : '' }}">
          <a class="dash-link " href="#!">
            <span class="dash-micon"><i class="ti ti-shopping-cart"></i></span><span
              class="dash-mtext">{{ __('LA7 Wear') }}</span><span class="dash-arrow">
              <i data-feather="chevron-right"></i></span>
          </a>
          <ul class="dash-submenu">

            @if (Gate::check('manage customer'))
              <li class="dash-item {{ Request::segment(1) == 'customer' ? 'active' : '' }}">
                <a class="dash-link"
                  href="{{ route('customer.index', ['main_type' => 2]) }}">{{ __('Customer') }}</a>
              </li>
            @endif
            @if (Gate::check('manage client'))
              <li
                class="dash-item {{ Request::segment(1) == 'client' || Request::segment(1) == 'clients' ? 'active' : '' }}">
                <a class="dash-link"
                  href="{{ route('clients.index', ['main_type' => 2]) }}">{{ __('Clients') }}</a>
              </li>
            @endif
            @if (Gate::check('manage vender'))
              <li class="dash-item {{ Request::segment(1) == 'vender' ? 'active' : '' }}">
                <a class="dash-link"
                  href="{{ route('vender.index', ['main_type' => 2]) }}">{{ __('Vendor') }}</a>
              </li>
            @endif

            @if (Gate::check('manage bank account') || Gate::check('manage bank transfer'))
              <li
                class="dash-item dash-hasmenu {{ Request::segment(1) == 'bank-account' || Request::segment(1) == 'bank-transfer' ? 'active dash-trigger' : '' }}">
                <a class="dash-link" href="#">{{ __('Banking') }}<span class="dash-arrow"><i
                      data-feather="chevron-right"></i></span></a>
                <ul class="dash-submenu">
                  <li
                    class="dash-item {{ Request::route()->getName() == 'bank-account.index' || Request::route()->getName() == 'bank-account.create' || Request::route()->getName() == 'bank-account.edit' ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('bank-account.index', ['main_type' => 2]) }}">{{ __('Account') }}</a>
                  </li>
                  <li
                    class="dash-item {{ Request::route()->getName() == 'bank-transfer.index' || Request::route()->getName() == 'bank-transfer.create' || Request::route()->getName() == 'bank-transfer.edit' ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('bank-transfer.index', ['main_type' => 2]) }}">{{ __('Transfer') }}</a>
                  </li>
                </ul>
              </li>
            @endif
            @if (Gate::check('manage invoice') ||
                    Gate::check('manage revenue') ||
                    Gate::check('manage credit note') ||
                    Gate::check('manage investments'))
              <li
                class="dash-item dash-hasmenu {{ Request::segment(1) == 'invoice' || Request::segment(1) == 'revenue' || Request::segment(1) == 'credit-note' ? 'active dash-trigger' : '' }}">
                <a class="dash-link" href="#">{{ __('Income') }}<span class="dash-arrow"><i
                      data-feather="chevron-right"></i></span></a>
                <ul class="dash-submenu">
                  <li
                    class="dash-item {{ (Request::route()->getName() == 'invoice.index' || Request::route()->getName() == 'invoice.create' || Request::route()->getName() == 'invoice.edit' || Request::route()->getName() == 'invoice.show') && request()->filled('customer_type', 1) ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('invoice.index', ['main_type' => 2, 'customer_type' => 1]) }}">{{ __('Customer Invoices') }}</a>
                  </li>
                  <li
                    class="dash-item {{ (Request::route()->getName() == 'invoice.index' || Request::route()->getName() == 'invoice.create' || Request::route()->getName() == 'invoice.edit' || Request::route()->getName() == 'invoice.show') && request()->filled('customer_type', 2) ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('invoice.index', ['main_type' => 2, 'customer_type' => 2]) }}">{{ __('Company Invoices') }}</a>
                  </li>
                  <li
                    class="dash-item {{ Request::route()->getName() == 'revenue.index' || Request::route()->getName() == 'revenue.create' || Request::route()->getName() == 'revenue.edit' ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('revenue.index', ['main_type' => 2]) }}">{{ __('Revenue') }}</a>
                  </li>
                  <li class="dash-item {{ Request::route()->getName() == 'credit.note' ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('credit.note', ['main_type' => 2]) }}">{{ __('Credit Note') }}</a>
                  </li>

                </ul>
              </li>
            @endif

            <li
              class="dash-item dash-hasmenu {{ Request::fullurl() == url('bill') || Request::fullurl() == url('payment') || Request::fullurl() == url('debit-note') ? 'active dash-trigger' : '' }}">
              <a class="dash-link" href="#">{{ __('Expenses') }}<span class="dash-arrow"><i
                    data-feather="chevron-right"></i></span></a>
              <ul class="dash-submenu">

                <li class="dash-item {{ Request::fullurl() == url('bill') ? 'active' : '' }}">
                  <a class="dash-link" href="{{ route('bill.index', ['main_type' => 2]) }}">{{ __('Bills') }}
                  </a>
                </li>

                {{-- <li class="dash-item {{ Request::fullurl() == url('payment') ? 'active' : '' }}">
                  <a class="dash-link" href="{{ url('payment') }}">{{ __('payment') }}
                  </a>
                </li>

                <li class="dash-item {{ Request::fullurl() == url('debit-note') ? 'active' : '' }}">
                  <a class="dash-link" href="{{ url('debit-note') }}">{{ __('Debit Note') }}
                  </a>
                </li> --}}

              </ul>
            </li>

            @if (Gate::check('manage chart of account') ||
                    Gate::check('manage journal entry') ||
                    Gate::check('balance sheet report') ||
                    Gate::check('ledger report') ||
                    Gate::check('trial balance report') ||
                    Gate::check('manage customJournalsSettings'))

              <li
                class="dash-item dash-hasmenu {{ Request::segment(1) == 'chart-of-account' || Request::segment(1) == 'journal-entry' || Request::segment(2) == 'ledger' || Request::segment(2) == 'balance-sheet' || Request::segment(2) == 'trial-balance' ? 'active dash-trigger' : '' }}">
                <a class="dash-link" href="#">{{ __('Double Entry') }}<span class="dash-arrow"><i
                      data-feather="chevron-right"></i></span></a>
                <ul class="dash-submenu">
                  <li
                    class="dash-item {{ Request::route()->getName() == 'chart-of-account.index' ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('chart-of-account.index', ['main_type' => 2]) }}">{{ __('Chart of Accounts') }}</a>
                  </li>
                  <li
                    class="dash-item {{ Request::route()->getName() == 'journal-entry.edit' || Request::route()->getName() == 'journal-entry.create' || Request::route()->getName() == 'journal-entry.index' || Request::route()->getName() == 'journal-entry.show' ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('journal-entry.index', ['main_type' => 2]) }}">{{ __('Journal Account') }}</a>
                  </li>
                  <li class="dash-item {{ Request::route()->getName() == 'report.ledger' ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('report.ledger', ['main_type' => 2]) }}">{{ __('Ledger Summary') }}</a>
                  </li>
                  <li class="dash-item {{ Request::route()->getName() == 'report.balance.sheet' ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('report.balance.sheet', ['main_type' => 2]) }}">{{ __('Balance Sheet') }}</a>
                  </li>

                  <li class="dash-item {{ Request::route()->getName() == 'report.income.sheet' ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('report.income.sheet', ['main_type' => 2]) }}">{{ __('Income Statement Sheet') }}</a>
                  </li>

                  <li class="dash-item {{ Request::route()->getName() == 'trial.balance' ? ' active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('trial.balance', ['main_type' => 2]) }}">{{ __('Trial Balance') }}</a>
                  </li>

                  @if (Gate::check('manage customJournalsSettings'))
                    <li
                      class="dash-item {{ Request::route()->getName() == 'customJournalSettings.index' ? ' active' : '' }}">
                      <a class="dash-link"
                        href="{{ route('customJournalSettings.index', ['main_type' => 2]) }}">{{ __('Custom Journal Settings') }}</a>
                    </li>
                  @endif

                </ul>
              </li>
            @endif
            @if (\Auth::user()->type == 'company')
              <li class="dash-item {{ Request::segment(1) == 'budget' ? 'active' : '' }}">
                <a class="dash-link"
                  href="{{ route('budget.index', ['main_type' => 2]) }}">{{ __('Budget Planner') }}</a>
              </li>
            @endif
            @if (Gate::check('manage goal'))
              <li class="dash-item {{ Request::segment(1) == 'goal' ? 'active' : '' }}">
                <a class="dash-link"
                  href="{{ route('goal.index', ['main_type' => 2]) }}">{{ __('Financial Goal') }}</a>
              </li>
            @endif
            @if (Gate::check('manage constant tax') ||
                    Gate::check('manage constant branch') ||
                    Gate::check('manage branch') ||
                    Gate::check('manage constant unit') ||
                    Gate::check('manage constant payment method') ||
                    Gate::check('manage constant custom field'))
              <li
                class="dash-item dash-hasmenu {{ Request::segment(1) == 'taxes' || Request::segment(1) == 'branch' || Request::segment(1) == 'product-category' || Request::segment(1) == 'product-category-sub' || Request::segment(1) == 'product-unit' || Request::segment(1) == 'payment-method' || Request::segment(1) == 'custom-field' || Request::segment(1) == 'chart-of-account-type' ? 'active dash-trigger' : '' }}">

                <a class="dash-link" href="#">{{ __('Accounting Setup') }} <i
                    class="ti ti-chevron-right"></i></a>
                <ul class="dash-submenu">
                  <li class="dash-item">
                    <a class="dash-link {{ Request::route()->getName() == 'taxes.index' ? ' active' : '' }}"
                      href="{{ route('taxes.index', ['main_type' => 2]) }}">{{ __('Taxes') }}
                      <div class="float-end"></div>
                    </a>
                  </li>
                  <li class="dash-item">
                    <a class="dash-link {{ request()->is('branch*') ? 'active' : '' }}"
                      href="{{ route('branch.index', ['main_type' => 2]) }}">{{ __('Cost Centers') }}
                      <div class="float-end"></div>
                    </a>
                  </li>
                  <li class="dash-item">
                    <a class="dash-link {{ Request::route()->getName() == 'product-category.index' ? 'active' : '' }}"
                      href="{{ route('product-category.index', ['main_type' => 2]) }}">{{ __('Category') }}
                      <div class="float-end"></div>
                    </a>
                  </li>

                  <li class="dash-item">
                    <a class="dash-link{{ Request::route()->getName() == 'product-unit.index' ? ' active' : '' }}"
                      href="{{ route('product-unit.index', ['main_type' => 2]) }}">{{ __('Unit') }}
                      <div class="float-end"> </div>
                    </a>
                  </li>

                </ul>
              </li>
            @endif

            @if (auth()->user()->can('manage pay slip'))
              <li class="dash-item {{ request()->is('payslip*') ? 'active' : '' }}">
                <a class="dash-link"
                  href="{{ route('payslip.index', ['main_type' => 2]) }}">{{ __('Payslip') }}</a>
              </li>
            @endif

            @if (auth()->user()->can('manage employees salaryOnDemand'))
              <li class="dash-item {{ request()->is('payslip*') ? 'active' : '' }}">
                <a class="dash-link" href="{{ route('loan.index', ['main_type' => 2]) }}">{{ __('Loan') }}</a>
              </li>
            @endif

            @if (auth()->user()->can('manage invoice types'))
              <li class="dash-item {{ request()->is('invoice-types.*') ? 'active' : '' }}">
                <a class="dash-link"
                  href="{{ route('invoice-types.index', ['main_type' => 2]) }}">{{ __('Invoice Types') }}</a>
              </li>
            @endif

            @if (auth()->user()->can('manage invoices system'))
              <li class="dash-item {{ request()->is('invoices-system.*') ? 'active' : '' }}">
                <a class="dash-link"
                  href="{{ route('invoices-system.index') }}">{{ __('Invoices System', ['main_type' => 2]) }}</a>
              </li>
            @endif

            <li class="dash-item {{ Request::route()->getName() == 'egInvoice.settings' ? 'active' : '' }}">
              <a class="dash-link"
                href="{{ route('egInvoice.settings', ['main_type' => 2]) }}">{{ __('ETA Settings') }}
              </a>
            </li>

            @if (Gate::check('manage product & service'))
              <li class="dash-item {{ Request::segment(1) == 'productservice' ? 'active' : '' }}">
                <a class="dash-link"
                  href="{{ route('productservice.index', ['main_type' => 2]) }}">{{ __('Product & Services') }}
                </a>
              </li>
            @endif

          </ul>
        </li>

        {{-- @if (\Auth::user()->show_account() == 1)
          @if (Gate::check('manage customer') || Gate::check('manage vender') || Gate::check('manage customer') || Gate::check('manage vender') || Gate::check('manage proposal') || Gate::check('manage bank account') || Gate::check('manage bank transfer') || Gate::check('manage invoice') || Gate::check('manage revenue') || Gate::check('manage credit note') || Gate::check('manage bill') || Gate::check('manage payment') || Gate::check('manage debit note') || Gate::check('manage chart of account') || Gate::check('manage journal entry') || Gate::check('balance sheet report') || Gate::check('Income Statement report') || Gate::check('ledger report') || Gate::check('trial balance report'))
            <li
              class="dash-item dash-hasmenu {{ Request::route()->getName() == 'print-setting' ||
              Request::segment(1) == 'customer' ||
              Request::segment(1) == 'vender' ||
              Request::segment(1) == 'proposal' ||
              Request::segment(1) == 'bank-account' ||
              Request::segment(1) == 'bank-transfer' ||
              Request::segment(1) == 'invoice' ||
              Request::segment(1) == 'revenue' ||
              Request::segment(1) == 'credit-note' ||
              Request::segment(1) == 'taxes' ||
              Request::segment(1) == 'branch' ||
              Request::segment(1) == 'product-category' ||
              Request::segment(1) == 'product-category-sub' ||
              Request::segment(1) == 'product-unit' ||
              Request::segment(1) == 'payment-method' ||
              Request::segment(1) == 'custom-field' ||
              Request::segment(1) == 'chart-of-account-type' ||
              (Request::segment(1) == 'transaction' &&
                  Request::segment(2) != 'ledger' &&
                  Request::segment(2) != 'balance-sheet' &&
                  Request::segment(2) != 'trial-balance') ||
              Request::segment(1) == 'goal' ||
              Request::segment(1) == 'budget' ||
              Request::segment(1) == 'chart-of-account' ||
              Request::segment(1) == 'journal-entry' ||
              Request::segment(2) == 'ledger' ||
              Request::segment(2) == 'balance-sheet' ||
              Request::segment(2) == 'trial-balance' ||
              Request::segment(1) == 'client' ||
              Request::segment(1) == 'clients'
                  ? ' active dash-trigger'
                  : '' }}">
              <a class="dash-link" href="#!"><span class="dash-micon"><i class="ti ti-box"></i></span><span
                  class="dash-mtext">{{ __('Accounting System ') }}</span><span class="dash-arrow">
                  <i data-feather="chevron-right"></i></span>
              </a>
              <ul class="dash-submenu">
                @if (Gate::check('manage customer'))
                  <li class="dash-item {{ Request::segment(1) == 'customer' ? 'active' : '' }}">
                    <a class="dash-link" href="{{ route('customer.index') }}">{{ __('Customer') }}</a>
                  </li>
                @endif
                @if (Gate::check('manage client'))
                  <li
                    class="dash-item {{ Request::segment(1) == 'client' || Request::segment(1) == 'clients' ? 'active' : '' }}">
                    <a class="dash-link" href="{{ route('clients.index') }}">{{ __('Clients') }}</a>
                  </li>
                @endif
                @if (Gate::check('manage vender'))
                  <li class="dash-item {{ Request::segment(1) == 'vender' ? 'active' : '' }}">
                    <a class="dash-link" href="{{ route('vender.index') }}">{{ __('Vendor') }}</a>
                  </li>
                @endif

                @if (Gate::check('manage bank account') || Gate::check('manage bank transfer'))
                  <li
                    class="dash-item dash-hasmenu {{ Request::segment(1) == 'bank-account' || Request::segment(1) == 'bank-transfer' ? 'active dash-trigger' : '' }}">
                    <a class="dash-link" href="#">{{ __('Banking') }}<span class="dash-arrow"><i
                          data-feather="chevron-right"></i></span></a>
                    <ul class="dash-submenu">
                      <li
                        class="dash-item {{ Request::route()->getName() == 'bank-account.index' || Request::route()->getName() == 'bank-account.create' || Request::route()->getName() == 'bank-account.edit' ? ' active' : '' }}">
                        <a class="dash-link" href="{{ route('bank-account.index') }}">{{ __('Account') }}</a>
                      </li>
                      <li
                        class="dash-item {{ Request::route()->getName() == 'bank-transfer.index' || Request::route()->getName() == 'bank-transfer.create' || Request::route()->getName() == 'bank-transfer.edit' ? ' active' : '' }}">
                        <a class="dash-link" href="{{ route('bank-transfer.index') }}">{{ __('Transfer') }}</a>
                      </li>
                    </ul>
                  </li>
                @endif
                @if (Gate::check('manage invoice') || Gate::check('manage revenue') || Gate::check('manage credit note') || Gate::check('manage investments'))
                  <li
                    class="dash-item dash-hasmenu {{ Request::segment(1) == 'invoice' || Request::segment(1) == 'revenue' || Request::segment(1) == 'credit-note' ? 'active dash-trigger' : '' }}">
                    <a class="dash-link" href="#">{{ __('Income') }}<span class="dash-arrow"><i
                          data-feather="chevron-right"></i></span></a>
                    <ul class="dash-submenu">
                      <li
                        class="dash-item {{ Request::route()->getName() == 'invoice.index' || Request::route()->getName() == 'invoice.create' || Request::route()->getName() == 'invoice.edit' || Request::route()->getName() == 'invoice.show' ? ' active' : '' }}">
                        <a class="dash-link" href="{{ route('invoice.index') }}">{{ __('Invoice') }}</a>
                      </li>
                      <li
                        class="dash-item {{ Request::route()->getName() == 'revenue.index' || Request::route()->getName() == 'revenue.create' || Request::route()->getName() == 'revenue.edit' ? ' active' : '' }}">
                        <a class="dash-link" href="{{ route('revenue.index') }}">{{ __('Revenue') }}</a>
                      </li>
                      <li class="dash-item {{ Request::route()->getName() == 'credit.note' ? ' active' : '' }}">
                        <a class="dash-link" href="{{ route('credit.note') }}">{{ __('Credit Note') }}</a>
                      </li>

                    </ul>
                  </li>
                @endif

                @if (Gate::check('manage chart of account') || Gate::check('manage journal entry') || Gate::check('balance sheet report') || Gate::check('ledger report') || Gate::check('trial balance report') || Gate::check('manage customJournalsSettings'))

                  <li
                    class="dash-item dash-hasmenu {{ Request::segment(1) == 'chart-of-account' || Request::segment(1) == 'journal-entry' || Request::segment(2) == 'ledger' || Request::segment(2) == 'balance-sheet' || Request::segment(2) == 'trial-balance' ? 'active dash-trigger' : '' }}">
                    <a class="dash-link" href="#">{{ __('Double Entry') }}<span class="dash-arrow"><i
                          data-feather="chevron-right"></i></span></a>
                    <ul class="dash-submenu">
                      <li
                        class="dash-item {{ Request::route()->getName() == 'chart-of-account.index' ? ' active' : '' }}">
                        <a class="dash-link"
                          href="{{ route('chart-of-account.index') }}">{{ __('Chart of Accounts') }}</a>
                      </li>
                      <li
                        class="dash-item {{ Request::route()->getName() == 'journal-entry.edit' || Request::route()->getName() == 'journal-entry.create' || Request::route()->getName() == 'journal-entry.index' || Request::route()->getName() == 'journal-entry.show' ? ' active' : '' }}">
                        <a class="dash-link"
                          href="{{ route('journal-entry.index') }}">{{ __('Journal Account') }}</a>
                      </li>
                      <li class="dash-item {{ Request::route()->getName() == 'report.ledger' ? ' active' : '' }}">
                        <a class="dash-link" href="{{ route('report.ledger') }}">{{ __('Ledger Summary') }}</a>
                      </li>
                      <li
                        class="dash-item {{ Request::route()->getName() == 'report.balance.sheet' ? ' active' : '' }}">
                        <a class="dash-link"
                          href="{{ route('report.balance.sheet') }}">{{ __('Balance Sheet') }}</a>
                      </li>

                      <li
                        class="dash-item {{ Request::route()->getName() == 'report.income.sheet' ? ' active' : '' }}">
                        <a class="dash-link"
                          href="{{ route('report.income.sheet') }}">{{ __('Income Statement Sheet') }}</a>
                      </li>

                      <li class="dash-item {{ Request::route()->getName() == 'trial.balance' ? ' active' : '' }}">
                        <a class="dash-link" href="{{ route('trial.balance') }}">{{ __('Trial Balance') }}</a>
                      </li>

                      @if (Gate::check('manage customJournalsSettings'))
                        <li
                          class="dash-item {{ Request::route()->getName() == 'customJournalSettings.index' ? ' active' : '' }}">
                          <a class="dash-link"
                            href="{{ route('customJournalSettings.index') }}">{{ __('Custom Journal Settings') }}</a>
                        </li>
                      @endif

                    </ul>
                  </li>
                @endif
                @if (\Auth::user()->type == 'company')
                  <li class="dash-item {{ Request::segment(1) == 'budget' ? 'active' : '' }}">
                    <a class="dash-link" href="{{ route('budget.index') }}">{{ __('Budget Planner') }}</a>
                  </li>
                @endif
                @if (Gate::check('manage goal'))
                  <li class="dash-item {{ Request::segment(1) == 'goal' ? 'active' : '' }}">
                    <a class="dash-link" href="{{ route('goal.index') }}">{{ __('Financial Goal') }}</a>
                  </li>
                @endif
                @if (Gate::check('manage constant tax') || Gate::check('manage constant branch') || Gate::check('manage branch') || Gate::check('manage constant unit') || Gate::check('manage constant payment method') || Gate::check('manage constant custom field'))
                  <li
                    class="dash-item dash-hasmenu {{ Request::segment(1) == 'taxes' || Request::segment(1) == 'branch' || Request::segment(1) == 'product-category' || Request::segment(1) == 'product-category-sub' || Request::segment(1) == 'product-unit' || Request::segment(1) == 'payment-method' || Request::segment(1) == 'custom-field' || Request::segment(1) == 'chart-of-account-type' ? 'active dash-trigger' : '' }}">

                    <a class="dash-link" href="#">{{ __('Accounting Setup') }} <i
                        class="ti ti-chevron-right"></i></a>
                    <ul class="dash-submenu">
                      <li class="dash-item">
                        <a class="dash-link {{ Request::route()->getName() == 'taxes.index' ? ' active' : '' }}"
                          href="{{ route('taxes.index') }}">{{ __('Taxes') }}
                          <div class="float-end"></div>
                        </a>
                      </li>
                      <li class="dash-item">
                        <a class="dash-link {{ request()->is('branch*') ? 'active' : '' }}"
                          href="{{ route('branch.index') }}">{{ __('Cost Centers') }}
                          <div class="float-end"></div>
                        </a>
                      </li>
                      <li class="dash-item">
                        <a class="dash-link {{ Request::route()->getName() == 'product-category.index' ? 'active' : '' }}"
                          href="{{ route('product-category.index') }}">{{ __('Category') }}
                          <div class="float-end"></div>
                        </a>
                      </li>

                      <li class="dash-item">
                        <a class="dash-link{{ Request::route()->getName() == 'product-unit.index' ? ' active' : '' }}"
                          href="{{ route('product-unit.index') }}">{{ __('Unit') }}
                          <div class="float-end"> </div>
                        </a>
                      </li>

                    </ul>
                  </li>
                @endif

                @if (auth()->user()->can('manage pay slip'))
                  <li class="dash-item {{ request()->is('payslip*') ? 'active' : '' }}">
                    <a class="dash-link" href="{{ route('payslip.index') }}">{{ __('Payslip') }}</a>
                  </li>
                @endif

                @if (auth()->user()->can('manage employees salaryOnDemand'))
                  <li class="dash-item {{ request()->is('payslip*') ? 'active' : '' }}">
                    <a class="dash-link" href="{{ url('loan') }}">{{ __('Loan') }}</a>
                  </li>
                @endif

                @if (auth()->user()->can('manage invoice types'))
                  <li class="dash-item {{ request()->is('invoice-types.*') ? 'active' : '' }}">
                    <a class="dash-link" href="{{ route('invoice-types.index') }}">{{ __('Invoice Types') }}</a>
                  </li>
                @endif

                @if (auth()->user()->can('manage invoices system'))
                  <li class="dash-item {{ request()->is('invoices-system.*') ? 'active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('invoices-system.index') }}">{{ __('Invoices System') }}</a>
                  </li>
                @endif

              </ul>
            </li>
          @endif
        @endif --}}

        <!------------------- End Account ------------------->

        <!------------------- Start User Managaement System ------------------->

        <!------------------- End User Managaement System------------------->

        <!------------------- Start Products System ------------------->
        {{-- 
        @if (Gate::check('manage product & service') || Gate::check('manage product & service'))
          <li class="dash-item dash-hasmenu">
            <a class="dash-link " href="#!">
              <span class="dash-micon"><i class="ti ti-shopping-cart"></i></span><span
                class="dash-mtext">{{ __('Products System') }}</span><span class="dash-arrow">
                <i data-feather="chevron-right"></i></span>
            </a>
            <ul class="dash-submenu">
              @if (Gate::check('manage product & service'))
                <li class="dash-item {{ Request::segment(1) == 'productservice' ? 'active' : '' }}">
                  <a class="dash-link" href="{{ route('productservice.index') }}">{{ __('Product & Services') }}
                  </a>
                </li>
              @endif --}}
        {{-- @if (Gate::check('manage product & service'))
                  <li class="dash-item {{ Request::segment(1) == 'productstock' ? 'active' : '' }}">
                        <a href="{{ route('productstock.index') }}" class="dash-link">{{ __('Product Stock') }}
                        </a>
                </li>
                @endif --}}
        {{-- </ul>
          </li>
        @endif --}}

        <!------------------- End Products System ------------------->

        <!------------------- Start ETA Products System ------------------->
        {{--
        @if (Gate::check('manage product code') || Gate::check('manage product code'))
        <li class="dash-item dash-hasmenu">
          <a href="#!" class="dash-link ">
            <span class="dash-micon"><i class="ti ti-shopping-cart"></i></span><span class="dash-mtext">{{ __('ETA Codes') }}</span><span class="dash-arrow">
                    <i data-feather="chevron-right"></i></span>
                </a>
                <ul class="dash-submenu">
                    @if (Gate::check('manage product code'))
                    <li class="dash-item {{ Request::segment(1) == 'Codes' ? 'active' : '' }}">
                        <a href="{{ url('EG-Invoice/Codes') }}" class="dash-link">{{ __('ETA Codes') }}
                        </a>
                    </li>
                    @endif
                </ul>
                </li>
                @endif --}}

        <!------------------- End ETA Products System ------------------->

        <!------------------- Start ETA Products System ------------------->

        {{-- @if (Gate::check('manage invoice') || Gate::check('manage invoice'))
          <li class="dash-item dash-hasmenu">
            <a class="dash-link " href="#!">
              <span class="dash-micon"><i class="ti ti-shopping-cart"></i></span><span
                class="dash-mtext">{{ __('E-Invoice') }}</span><span class="dash-arrow">
                <i data-feather="chevron-right"></i></span>
            </a>
            <ul class="dash-submenu"> --}}

        {{-- @if (Gate::check('manage product code')) --}}
        {{-- <li class="dash-item {{ Request::segment(1) == 'Codes' ? 'active' : '' }}">
                <a class="dash-link" href="{{ url('EG-Invoice/Codes') }}">{{ __('Products Codes') }}
                </a>
              </li> --}}
        {{-- @endif --}}

        {{-- @if (Gate::check('manage invoice')) --}}
        {{-- <li class="dash-item {{ Request::segment(1) == 'invoices' ? 'active' : '' }}">
                        <a href="{{ url('EG-Invoice/invoices') }}" class="dash-link">{{ __('E-Invoices') }}
                        </a>
                </li>

                <li class="dash-item {{ Request::segment(1) == 'invoices' ? 'active' : '' }}">
                    <a href="{{ url('EG-Invoice/invoices-debit-invoices') }}" class="dash-link">{{ __('E-Invoices_debit') }}
                    </a>
                </li>

                <li class="dash-item {{ Request::segment(1) == 'invoices' ? 'active' : '' }}">
                    <a href="{{ url('EG-Invoice/invoices-credit-invoices') }}" class="dash-link">{{ __('E-Invoices_credit') }}
                    </a>
                </li> --}}

        {{-- <li
                  class="dash-item {{ Request::segment(2) == 'Taxes' || Request::segment(2) == 'LoadSubTaxes' ? 'active' : '' }}">
                  <a class="dash-link" href="{{ url('EG-Invoice/Taxes') }}">{{ __('Taxes') }}
                  </a>
                </li>
                <li class="dash-item {{ Request::segment(1) == 'EG-Invoice/Customers' ? 'active' : '' }}">
                  <a class="dash-link" href="{{ url('EG-Invoice/Customers') }}">{{ __('Customers') }}
                  </a>
                </li> --}}
        {{-- <li class="dash-item {{ Request::segment(1) == 'EG-Invoice/Customers' ? 'active' : '' }}">
                  <a class="dash-link" href="{{ url('EG-Invoice/Settings') }}">{{ __('Settings') }}
                  </a>
                </li>
              @endif
            </ul>
          </li>
        @endif --}}

        <!------------------- End Products System ------------------->

        <!------------------- Start  mangae api invoice  ------------------->

        <!------------------- Start  mangae api invoice  ------------------->

        {{-- @if (Gate::check('manage invoice') || Gate::check('manage invoice')) --}}
        {{-- <li class="dash-item dash-hasmenu @if (request()->has('branch') == 'giza')  {{ 'active dash-trigger' }} @endif"> --}}
        {{-- <a href="#!" class="dash-link "> --}}
        {{-- <span class="dash-micon"><i class="ti ti-shopping-cart"></i></span><span class="dash-mtext">{{ __('Giza Branch Invoices') }}</span><span class="dash-arrow"> --}}
        {{-- <i data-feather="chevron-right"></i></span> --}}
        {{-- </a> --}}
        {{-- <ul class="dash-submenu"> --}}
        {{-- @if (Gate::check('manage invoice')) --}}

        {{-- <li class="dash-item  {{ Request::segment(1) == 'Invoice-Giza' ? 'active' : '' }}"> --}}
        {{-- <a href="{{ url('Invoice-Giza?branch=giza') }}" class="dash-link">{{ __('External Invoices') }} --}}
        {{-- </a> --}}
        {{-- </li> --}}
        {{-- <li class="dash-item {{ Request::segment(1) == 'Packages-Api' ? 'active' : '' }}"> --}}
        {{-- <a href="{{ url('Packages-Api?branch=giza') }}" class="dash-link">{{ __('External Packages') }} --}}
        {{-- </a> --}}
        {{-- </li> --}}
        {{-- <li class="dash-item {{ Request::segment(1) == 'Plans-Api' ? 'active' : '' }}"> --}}
        {{-- <a href="{{ url('Plans-Api?branch=giza') }}" class="dash-link">{{ __('External Plans') }} --}}
        {{-- </a> --}}
        {{-- </li> --}}

        {{-- <li class="dash-item {{ (in_array(Request::segment(1),['Invoice-Api-Customer-report' , 'Invoice-Api-Customer-details-report']))  ? 'active' : '' }}"> --}}
        {{-- <a href="{{ url('Invoice-Api-Customer-report?branch=giza') }}" class="dash-link">{{ __('Customer Report') }} --}}
        {{-- </a> --}}
        {{-- </li> --}}

        {{-- <li class="dash-item {{ (in_array(Request::segment(1),['Invoice-Api-Creator-report' , 'Invoice-Api-Creator-details-report']))  ? 'active' : '' }}"> --}}
        {{-- <a href="{{ url('Invoice-Api-Creator-report?branch=giza') }}" class="dash-link">{{ __('Creator Report') }} --}}
        {{-- </a> --}}
        {{-- </li> --}}

        {{-- <li class="dash-item {{  (in_array(Request::segment(1),['Invoice-Api-Package-report' , 'Invoice-Api-Package-details-report'])) ? 'active' : '' }}"> --}}
        {{-- <a href="{{ url('Invoice-Api-Package-report?branch=giza') }}" class="dash-link">{{ __('Package Report') }} --}}
        {{-- </a> --}}
        {{-- </li> --}}

        {{-- <li class="dash-item @php echo  (in_array(Request::segment(1),['Invoice-Api-Plan-report' , 'Invoice-Api-Plan-details-report'])) ? 'active' : '' @endphp"> --}}
        {{-- <a href="{{ url('Invoice-Api-Plan-report?branch=giza') }}" class="dash-link">{{ __('Plan Report') }} --}}
        {{-- </a> --}}
        {{-- </li> --}}

        {{-- @endif --}}
        {{-- </ul> --}}
        {{-- </li> --}}
        {{-- @endif --}}

        {{-- @foreach ($branches as $branch)
          <li
            class="dash-item {{ request()->url() == route('viewBranchInvoice.show', $branch->id) ? 'active dash-trigger' : '' }}">
            <a class="dash-link " href="{{ route('viewBranchInvoice.show', $branch->id) }}">
              <span class="dash-micon">
                <i class="ti ti-shopping-cart"></i>
              </span>
              <span class="dash-mtext">{{ $branch->name }}</span>
            </a>
          </li>
        @endforeach --}}

        {{-- Old Branches Start --}}
        {{-- @if (Gate::check('manage invoice') || Gate::check('manage invoice'))
          <li
            class="dash-item dash-hasmenu  @if ((!request()->has('branch') && Request::segment(1) == 'invoice-Api') || Request::fullUrl() == url('Branch-income-summary?branch=arkan') || Request::fullurl() === url('EG-Invoice/invoices') || Request::fullurl() == url('EG-Invoice/invoices-debit-invoices') || Request::fullurl() == url('EG-Invoice/invoices-credit-invoices') || Request::fullurl() == url('bill?branch=arkan') || Request::fullurl() == url('payment?branch=arkan') || Request::fullurl() == url('debit-note?branch=arkan')) {{ 'active dash-trigger' }} @else {{ '' }} @endif">
            <a class="dash-link " href="#!">
              <span class="dash-micon"><i class="ti ti-shopping-cart"></i></span><span
                class="dash-mtext">{{ __('Arkan Invoices') }}</span><span class="dash-arrow">
                <i data-feather="chevron-right"></i></span>
            </a>
            <ul class="dash-submenu">
              @if (Gate::check('manage invoice'))
                <li class="dash-item ">
                  <a class="dash-link" href="{{ url('Invoice-Api') }}">{{ __('External Invoices') }}
                  </a>
                </li>

                <li class="dash-item {{ Request::fullurl() === url('EG-Invoice/invoices') ? 'active' : '' }}">
                  <a class="dash-link" href="{{ url('EG-Invoice/invoices') }}">{{ __('E-Invoices') }}
                  </a>
                </li>

                <li
                  class="dash-item {{ Request::fullurl() == url('EG-Invoice/invoices-debit-invoices') ? 'active' : '' }}">
                  <a class="dash-link"
                    href="{{ url('EG-Invoice/invoices-debit-invoices') }}">{{ __('E-Invoices_debit') }}
                  </a>
                </li>

                <li
                  class="dash-item {{ Request::fullurl() == url('EG-Invoice/invoices-credit-invoices') ? 'active' : '' }}">
                  <a class="dash-link"
                    href="{{ url('EG-Invoice/invoices-credit-invoices') }}">{{ __('E-Invoices_credit') }}
                  </a>
                </li>

                <li
                  class="dash-item dash-hasmenu {{ Request::fullurl() == url('bill?branch=arkan') || Request::fullurl() == url('payment?branch=arkan') || Request::fullurl() == url('debit-note?branch=arkan') ? 'active dash-trigger' : '' }}">
                  <a class="dash-link" href="#">{{ __('Expense') }}<span class="dash-arrow"><i
                        data-feather="chevron-right"></i></span></a>
                  <ul class="dash-submenu">

                    <li class="dash-item {{ Request::fullurl() == url('bill?branch=arkan') ? 'active' : '' }}">
                      <a class="dash-link" href="{{ url('bill?branch=arkan') }}">{{ __('bill') }}
                      </a>
                    </li>

                    <li class="dash-item {{ Request::fullurl() == url('payment?branch=arkan') ? 'active' : '' }}">
                      <a class="dash-link" href="{{ url('payment?branch=arkan') }}">{{ __('payment') }}
                      </a>
                    </li>

                    <li class="dash-item {{ Request::fullurl() == url('debit-note?branch=arkan') ? 'active' : '' }}">
                      <a class="dash-link" href="{{ url('debit-note?branch=arkan') }}">{{ __('Debit Note') }}
                      </a>
                    </li>

                  </ul>
                </li>

                <li class="dash-item {{ Request::segment(1) == 'Packages-Api' ? 'active' : '' }}">
                  <a class="dash-link" href="{{ url('Packages-Api') }}">{{ __('Packages') }}
                  </a>
                </li>
                <li class="dash-item {{ Request::segment(1) == 'Plans-Api' ? 'active' : '' }}">
                  <a class="dash-link" href="{{ url('Plans-Api') }}">{{ __('Plans') }}
                  </a>
                </li>

                <li
                  class="dash-item dash-hasmenu {{ Request::segment(1) == 'Invoice-Api-Customer-report' || Request::segment(1) == 'Invoice-Api-Creator-report' || Request::fullUrl() == url('Branch-income-summary?branch=arkan') ? 'active dash-trigger' : '' }}">
                  <a class="dash-link" href="#">{{ __('Reports') }}<span class="dash-arrow"><i
                        data-feather="chevron-right"></i></span></a>
                  <ul class="dash-submenu">

                    <li
                      class="dash-item {{ in_array(Request::segment(1), ['Invoice-Api-Customer-report', 'Invoice-Api-Customer-details-report']) ? 'active' : '' }}">
                      <a class="dash-link"
                        href="{{ url('Invoice-Api-Customer-report') }}">{{ __('Customer Report') }}
                      </a>
                    </li>

                    <li
                      class="dash-item {{ in_array(Request::segment(1), ['Invoice-Api-Creator-report', 'Invoice-Api-Creator-details-report']) ? 'active' : '' }}">
                      <a class="dash-link"
                        href="{{ url('Invoice-Api-Creator-report') }}">{{ __('Creator Report') }}
                      </a>
                    </li>

                    <li
                      class="dash-item {{ in_array(Request::segment(1), ['Invoice-Api-Package-report', 'Invoice-Api-Package-details-report']) ? 'active' : '' }}">
                      <a class="dash-link"
                        href="{{ url('Invoice-Api-Package-report') }}">{{ __('Package Report') }}
                      </a>
                    </li>

                    <li
                      class="dash-item @php echo  (in_array(Request::segment(1),['Invoice-Api-Plan-report' , 'Invoice-Api-Plan-details-report'])) ? 'active' : '' @endphp">
                      <a class="dash-link" href="{{ url('Invoice-Api-Plan-report') }}">{{ __('Plan Report') }}
                      </a>
                    </li>

                    <li
                      class="dash-item @php echo  (Request::fullUrl() == url('Branch-income-summary?branch=arkan')) ? 'active' : '' @endphp">
                      <a class="dash-link"
                        href="{{ url('Branch-income-summary?branch=arkan') }}">{{ __('Income Report') }}
                      </a>
                    </li>

                  </ul>
                </li>
              @endif
            </ul>
          </li>
        @endif
        <!------------------- End Products System ------------------->

        @if (Gate::check('manage invoice') || Gate::check('manage invoice'))
          <li
            class="dash-item dash-hasmenu  @if ((!request()->has('branch') && Request::segment(1) == 'New-Giza-Invoices') || Request::fullUrl() == url('Branch-income-summary?branch=giza') || Request::fullurl() === url('EG-Invoice/invoices?branch=giza') || Request::fullurl() == url('EG-Invoice/invoices-debit-invoices?branch=giza') || Request::fullurl() == url('EG-Invoice/invoices-credit-invoices?branch=giza') || Request::fullurl() == url('bill?branch=giza') || Request::fullurl() == url('payment?branch=giza') || Request::fullurl() == url('debit-note?branch=giza')) {{ 'active dash-trigger' }} @else {{ '' }} @endif">
            <a class="dash-link " href="#!">
              <span class="dash-micon"><i class="ti ti-shopping-cart"></i></span><span
                class="dash-mtext">{{ __('New Giza Invoices') }}</span><span class="dash-arrow">
                <i data-feather="chevron-right"></i></span>
            </a>
            <ul class="dash-submenu">
              @if (Gate::check('manage invoice'))
                <li class="dash-item ">
                  <a class="dash-link" href="{{ url('New-Giza-Invoices') }}">{{ __('External Invoices') }}
                  </a>
                </li>

                <li
                  class="dash-item {{ Request::fullurl() == url('EG-Invoice/invoices?branch=giza') ? 'active' : '' }}">
                  <a class="dash-link" href="{{ url('EG-Invoice/invoices?branch=giza') }}">{{ __('E-Invoices') }}
                  </a>
                </li>

                <li
                  class="dash-item {{ Request::fullurl() == url('EG-Invoice/invoices-debit-invoices?branch=giza') ? 'active' : '' }}">
                  <a class="dash-link"
                    href="{{ url('EG-Invoice/invoices-debit-invoices?branch=giza') }}">{{ __('E-Invoices_debit') }}
                  </a>
                </li>

                <li
                  class="dash-item {{ Request::fullurl() == url('EG-Invoice/invoices-credit-invoices?branch=giza') ? 'active' : '' }}">
                  <a class="dash-link"
                    href="{{ url('EG-Invoice/invoices-credit-invoices?branch=giza') }}">{{ __('E-Invoices_credit') }}
                  </a>
                </li>

                <li
                  class="dash-item dash-hasmenu {{ Request::fullurl() == url('bill?branch=giza') || Request::fullurl() == url('payment?branch=giza') || Request::fullurl() == url('debit-note?branch=giza') ? 'active dash-trigger' : '' }}">
                  <a class="dash-link" href="#">{{ __('Expense') }}<span class="dash-arrow"><i
                        data-feather="chevron-right"></i></span></a>
                  <ul class="dash-submenu">

                    <li class="dash-item {{ Request::fullurl() == url('bill?branch=giza') ? 'active' : '' }}">
                      <a class="dash-link" href="{{ url('bill?branch=giza') }}">{{ __('bill') }}
                      </a>
                    </li>

                    <li class="dash-item {{ Request::fullurl() == url('payment?branch=giza') ? 'active' : '' }}">
                      <a class="dash-link" href="{{ url('payment?branch=giza') }}">{{ __('payment') }}
                      </a>
                    </li>

                    <li class="dash-item {{ Request::fullurl() == url('debit-note?branch=giza') ? 'active' : '' }}">
                      <a class="dash-link" href="{{ url('debit-note?branch=giza') }}">{{ __('Debit Note') }}
                      </a>
                    </li>

                  </ul>
                </li>

                <li class="dash-item {{ Request::segment(1) == 'Packages-Api' ? 'active' : '' }}">
                  <a class="dash-link" href="{{ url('New-Giza-Packages') }}">{{ __('Packages') }}
                  </a>
                </li>

                <li class="dash-item {{ Request::segment(1) == 'Plans-Api' ? 'active' : '' }}">
                  <a class="dash-link" href="{{ url('New-Giza-Plans') }}">{{ __('Plans') }}
                  </a>
                </li>

                <li
                  class="dash-item dash-hasmenu {{ Request::segment(1) == 'Invoice-Giza-Customer-report' || Request::segment(1) == 'Invoice-Giza-Creator-report' || Request::fullUrl() == url('Branch-income-summary?branch=giza') ? 'active dash-trigger' : '' }}">
                  <a class="dash-link" href="#">{{ __('Reports') }}<span class="dash-arrow"><i
                        data-feather="chevron-right"></i></span></a>
                  <ul class="dash-submenu">

                    <li
                      class="dash-item {{ in_array(Request::segment(1), ['Invoice-Giza-Customer-report', 'Invoice-Giza-Customer-details-report']) ? 'active' : '' }}">
                      <a class="dash-link"
                        href="{{ url('Invoice-Giza-Customer-report') }}">{{ __('Customer Report') }}
                      </a>
                    </li>

                    <li
                      class="dash-item {{ in_array(Request::segment(1), ['Invoice-Giza-Creator-report', 'Invoice-Giza-Creator-details-report']) ? 'active' : '' }}">
                      <a class="dash-link"
                        href="{{ url('Invoice-Giza-Creator-report') }}">{{ __('Creator Report') }}
                      </a>
                    </li>

                    <li
                      class="dash-item {{ in_array(Request::segment(1), ['Invoice-Giza-Package-report', 'Invoice-Giza-Package-details-report']) ? 'active' : '' }}">
                      <a class="dash-link"
                        href="{{ url('Invoice-Giza-Package-report') }}">{{ __('Package Report') }}
                      </a>
                    </li>

                    <li
                      class="dash-item @php echo  (in_array(Request::segment(1),['Invoice-Giza-Plan-report' , 'Invoice-Giza-Plan-details-report'])) ? 'active' : '' @endphp">
                      <a class="dash-link" href="{{ url('Invoice-Giza-Plan-report') }}">{{ __('Plan Report') }}
                      </a>
                    </li>

                    <li
                      class="dash-item @php echo  (Request::fullUrl() == url('Branch-income-summary?branch=giza')) ? 'active' : '' @endphp">
                      <a class="dash-link"
                        href="{{ url('Branch-income-summary?branch=giza') }}">{{ __('Income Report') }}
                      </a>
                    </li>

                  </ul>
                </li>
              @endif
            </ul>
          </li>
        @endif

        <!------------------- End Products System ------------------->
        @if (Gate::check('manage invoice') || Gate::check('manage invoice'))
          <li
            class="dash-item dash-hasmenu  @if ((!request()->has('branch') && Request::segment(1) == 'DownTown-Invoices') || Request::fullUrl() == url('Branch-income-summary?branch=downtwon') || Request::fullurl() === url('EG-Invoice/invoices?branch=downtwon') || Request::fullurl() == url('EG-Invoice/invoices-debit-invoices?branch=downtwon') || Request::fullurl() == url('EG-Invoice/invoices-credit-invoices?branch=downtwon') || Request::fullurl() == url('bill?branch=downtwon') || Request::fullurl() == url('payment?branch=downtwon') || Request::fullurl() == url('debit-note?branch=downtwon')) {{ 'active dash-trigger' }} @else {{ '' }} @endif">
            <a class="dash-link " href="#!">
              <span class="dash-micon"><i class="ti ti-shopping-cart"></i></span><span
                class="dash-mtext">{{ __('Down Town Invoices') }}</span><span class="dash-arrow">
                <i data-feather="chevron-right"></i></span>
            </a>
            <ul class="dash-submenu">
              @if (Gate::check('manage invoice'))
                <li class="dash-item ">
                  <a class="dash-link" href="{{ url('DownTown-Invoices') }}">{{ __('External Invoices') }}
                  </a>
                </li>

                <li
                  class="dash-item {{ Request::fullurl() == url('EG-Invoice/invoices?branch=downtwon') ? 'active' : '' }}">
                  <a class="dash-link"
                    href="{{ url('EG-Invoice/invoices?branch=downtwon') }}">{{ __('E-Invoices') }}
                  </a>
                </li>

                <li
                  class="dash-item {{ Request::fullurl() == url('EG-Invoice/invoices-debit-invoices?branch=downtwon') ? 'active' : '' }}">
                  <a class="dash-link"
                    href="{{ url('EG-Invoice/invoices-debit-invoices?branch=downtwon') }}">{{ __('E-Invoices_debit') }}
                  </a>
                </li>

                <li
                  class="dash-item {{ Request::fullurl() == url('EG-Invoice/invoices-credit-invoices?branch=downtwon') ? 'active' : '' }}">
                  <a class="dash-link"
                    href="{{ url('EG-Invoice/invoices-credit-invoices?branch=downtwon') }}">{{ __('E-Invoices_credit') }}
                  </a>
                </li>

                <li
                  class="dash-item dash-hasmenu {{ Request::fullurl() == url('bill?branch=downtwon') || Request::fullurl() == url('payment?branch=downtwon') || Request::fullurl() == url('debit-note?branch=downtwon') ? 'active dash-trigger' : '' }}">
                  <a class="dash-link" href="#">{{ __('Expense') }}<span class="dash-arrow"><i
                        data-feather="chevron-right"></i></span></a>
                  <ul class="dash-submenu">

                    <li class="dash-item {{ Request::fullurl() == url('bill?branch=downtwon') ? 'active' : '' }}">
                      <a class="dash-link" href="{{ url('bill?branch=downtwon') }}">{{ __('bill') }}
                      </a>
                    </li>

                    <li class="dash-item {{ Request::fullurl() == url('payment?branch=downtwon') ? 'active' : '' }}">
                      <a class="dash-link" href="{{ url('payment?branch=downtwon') }}">{{ __('payment') }}
                      </a>
                    </li>

                    <li
                      class="dash-item {{ Request::fullurl() == url('debit-note?branch=downtwon') ? 'active' : '' }}">
                      <a class="dash-link" href="{{ url('debit-note?branch=downtwon') }}">{{ __('Debit Note') }}
                      </a>
                    </li>

                  </ul>
                </li>

                <li class="dash-item {{ Request::segment(1) == 'Packages-Api' ? 'active' : '' }}">
                  <a class="dash-link" href="{{ url('DownTown-Packages') }}">{{ __('Packages') }}
                  </a>
                </li>
                <li class="dash-item {{ Request::segment(1) == 'Plans-Api' ? 'active' : '' }}">
                  <a class="dash-link" href="{{ url('DownTown-Plans') }}">{{ __('Plans') }}
                  </a>
                </li>

                <li
                  class="dash-item dash-hasmenu {{ Request::segment(1) == 'Invoice-DownTown-Customer-report' || Request::segment(1) == 'Invoice-DownTown-Creator-report' || Request::fullUrl() == url('Branch-income-summary?branch=downtwon') ? 'active dash-trigger' : '' }}">
                  <a class="dash-link" href="#">{{ __('Reports') }}<span class="dash-arrow"><i
                        data-feather="chevron-right"></i></span></a>
                  <ul class="dash-submenu">

                    <li
                      class="dash-item {{ in_array(Request::segment(1), ['Invoice-DownTown-Customer-report', 'Invoice-DownTown-Customer-details-report']) ? 'active' : '' }}">
                      <a class="dash-link"
                        href="{{ url('Invoice-DownTown-Customer-report') }}">{{ __('Customer Report') }}
                      </a>
                    </li>

                    <li
                      class="dash-item {{ in_array(Request::segment(1), ['Invoice-DownTown-Creator-report', 'Invoice-DownTown-Creator-details-report']) ? 'active' : '' }}">
                      <a class="dash-link"
                        href="{{ url('Invoice-DownTown-Creator-report') }}">{{ __('Creator Report') }}
                      </a>
                    </li>

                    <li
                      class="dash-item {{ in_array(Request::segment(1), ['Invoice-DownTown-Package-report', 'Invoice-DownTown-Package-details-report']) ? 'active' : '' }}">
                      <a class="dash-link"
                        href="{{ url('Invoice-DownTown-Package-report') }}">{{ __('Package Report') }}
                      </a>
                    </li>

                    <li
                      class="dash-item @php echo  (in_array(Request::segment(1),['Invoice-DownTown-Plan-report' , 'Invoice-DownTown-Plan-details-report'])) ? 'active' : '' @endphp">
                      <a class="dash-link"
                        href="{{ url('Invoice-DownTown-Plan-report') }}">{{ __('Plan Report') }}
                      </a>
                    </li>

                    <li
                      class="dash-item @php echo  (Request::fullUrl() == url('Branch-income-summary?branch=downtwon')) ? 'active' : '' @endphp">
                      <a class="dash-link"
                        href="{{ url('Branch-income-summary?branch=downtwon') }}">{{ __('Income Report') }}
                      </a>
                    </li>

                  </ul>
                </li>
              @endif
            </ul>
          </li>
        @endif --}}
        <!------------------- End Products System ------------------->
        {{-- Old Branches End --}}
        <!------------------- Start  mangae api invoice  ------------------->

        <!--@if (Gate::check('manage invoice') || Gate::check('manage invoice'))
-->
        <!--<li class="dash-item dash-hasmenu">-->
        <!--  <a class="dash-link " href="#!">-->
        <!--    <span class="dash-micon"><i class="ti ti-shopping-cart"></i></span><span class="dash-mtext">{{ __('Invoices Api') }}</span><span class="dash-arrow">-->
        <!--      <i data-feather="chevron-right"></i></span>-->
        <!--  </a>-->
        <!--  <ul class="dash-submenu">-->
        <!--    @if (Gate::check('manage invoice'))
-->
        <!--    <li class="dash-item {{ Request::segment(1) == 'Invoice-Api' ? 'active' : '' }}">-->
        <!--      <a class="dash-link" href="{{ url('Invoice-Api') }}">{{ __('External Invoices') }}-->
        <!--      </a>-->
        <!--    </li>-->
        <!--    <li class="dash-item {{ Request::segment(1) == 'Packages-Api' ? 'active' : '' }}">-->
        <!--        <a class="dash-link" href="{{ url('Packages-Api') }}">{{ __('External Packages') }}-->
        <!--        </a>-->
        <!--      </li>-->
        <!--      <li class="dash-item {{ Request::segment(1) == 'Plans-Api' ? 'active' : '' }}">-->
        <!--        <a class="dash-link" href="{{ url('Plans-Api') }}">{{ __('External Plans') }}-->
        <!--        </a>-->
        <!--      </li>-->

        <!--      <li class="dash-item {{ in_array(Request::segment(1), ['Invoice-Api-Customer-report', 'Invoice-Api-Customer-details-report']) ? 'active' : '' }}">-->
        <!--        <a class="dash-link" href="{{ url('Invoice-Api-Customer-report') }}">{{ __('Customer Report') }}-->
        <!--        </a>-->
        <!--      </li>-->

        <!--      <li class="dash-item {{ in_array(Request::segment(1), ['Invoice-Api-Creator-report', 'Invoice-Api-Creator-details-report']) ? 'active' : '' }}">-->
        <!--        <a class="dash-link" href="{{ url('Invoice-Api-Creator-report') }}">{{ __('Creator Report') }}-->
        <!--        </a>-->
        <!--      </li>-->

        <!--      <li class="dash-item {{ in_array(Request::segment(1), ['Invoice-Api-Package-report', 'Invoice-Api-Package-details-report']) ? 'active' : '' }}">-->
        <!--        <a class="dash-link" href="{{ url('Invoice-Api-Package-report') }}">{{ __('Package Report') }}-->
        <!--        </a>-->
        <!--      </li>-->

        <!--      <li class="dash-item @php echo  (in_array(Request::segment(1),['Invoice-Api-Plan-report' , 'Invoice-Api-Plan-details-report'])) ? 'active' : '' @endphp">-->
        <!--        <a class="dash-link" href="{{ url('Invoice-Api-Plan-report') }}">{{ __('Plan Report') }}-->
        <!--        </a>-->
        <!--      </li>-->

        <!--
@endif-->
        <!--  </ul>-->
        <!--</li>-->
        <!--
@endif-->
        <!------------------- End Products System ------------------->

        <!------------------- Start System Setup ------------------->

        {{-- @if (Gate::check('manage company plan') || Gate::check('manage order') || Gate::check('manage company settings'))
          <li class="dash-item dash-hasmenu">
            <a class="dash-link " href="#!">
              <span class="dash-micon"><i class="ti ti-settings"></i></span><span
                class="dash-mtext">{{ __('System Setup') }}
                </span><span class="dash-arrow">
                    <i data-feather="chevron-right"></i></span>
                </a>
                <ul class="dash-submenu">
                    @if (Gate::check('manage company settings'))
                    <li class="dash-item dash-hasmenu {{ Request::segment(1) == 'company-setting' ? ' active' : '' }}">
                        <a class="dash-link" href="{{ route('company.setting') }}">{{ __('System Settings') }}</a>
                    </li>
                    @endif
                </ul>
                </li>
                @endif --}}

        <!------------------- End System Setup ------------------->

        <!------------------- Start HRM ------------------->

        @if (\Auth::user()->show_hrm() == 1)
          @if (Gate::check('manage employee') ||
                  Gate::check('manage setsalary') ||
                  Gate::check('manage employees Vacations') ||
                  Gate::check('create employees Vacations') ||
                  Gate::check('accept employees Vacations'))
            <li
              class="dash-item dash-hasmenu {{ Request::segment(1) == 'holiday-calender' ||
              Request::segment(1) == 'reports-monthly-attendance' ||
              Request::segment(1) == 'reports-leave' ||
              Request::segment(1) == 'reports-payroll' ||
              Request::segment(1) == 'leavetype' ||
              Request::segment(1) == 'leave' ||
              Request::segment(1) == 'attendanceemployee' ||
              Request::segment(1) == 'document-upload' ||
              Request::segment(1) == 'document' ||
              Request::segment(1) == 'performanceType' ||
              Request::segment(1) == 'branch' ||
              Request::segment(1) == 'department' ||
              Request::segment(1) == 'designation' ||
              Request::segment(1) == 'employee' ||
              Request::segment(1) == 'leave_requests' ||
              Request::segment(1) == 'holidays' ||
              Request::segment(1) == 'policies' ||
              Request::segment(1) == 'leave_calender' ||
              Request::segment(1) == 'award' ||
              Request::segment(1) == 'transfer' ||
              Request::segment(1) == 'resignation' ||
              Request::segment(1) == 'training' ||
              Request::segment(1) == 'travel' ||
              Request::segment(1) == 'promotion' ||
              Request::segment(1) == 'complaint' ||
              Request::segment(1) == 'warning' ||
              Request::segment(1) == 'termination' ||
              Request::segment(1) == 'announcement' ||
              Request::segment(1) == 'job' ||
              Request::segment(1) == 'job-application' ||
              Request::segment(1) == 'candidates-job-applications' ||
              Request::segment(1) == 'job-onboard' ||
              Request::segment(1) == 'custom-question' ||
              Request::segment(1) == 'interview-schedule' ||
              Request::segment(1) == 'career' ||
              Request::segment(1) == 'holiday' ||
              Request::segment(1) == 'setsalary' ||
              Request::segment(1) == 'payslip' ||
              Request::segment(1) == 'paysliptype' ||
              Request::segment(1) == 'company-policy' ||
              Request::segment(1) == 'job-stage' ||
              Request::segment(1) == 'job-category' ||
              Request::segment(1) == 'terminationtype' ||
              Request::segment(1) == 'awardtype' ||
              Request::segment(1) == 'trainingtype' ||
              Request::segment(1) == 'goaltype' ||
              Request::segment(1) == 'paysliptype' ||
              Request::segment(1) == 'allowanceoption' ||
              Request::segment(1) == 'competencies' ||
              Request::segment(1) == 'loanoption' ||
              Request::segment(1) == 'deductionoption'
                  ? 'active dash-trigger'
                  : '' }}">
              <a class="dash-link " href="#!"><span class="dash-micon"><i class="ti ti-user"></i></span><span
                  class="dash-mtext">{{ __('HRM System') }}</span><span class="dash-arrow">
                  <i data-feather="chevron-right"></i></span>
              </a>
              <ul class="dash-submenu">

                <li class="dash-item  {{ Request::segment(1) == 'user' ? 'active dash-trigger' : '' }}">

                  <a class="dash-link" href="{{ route('user.index') }}">{{ __('User Management') }}</a>

                </li>

                <li class="dash-item  {{ Request::segment(1) == 'employee' ? 'active dash-trigger' : '' }}">
                  @if (\Auth::user()->type == 'Employee')
                    @php
                      $employee = App\Models\Employee::where('user_id', \Auth::user()->id)->first();
                    @endphp
                    <a class="dash-link"
                      href="{{ route('employee.show', \Illuminate\Support\Facades\Crypt::encrypt($employee->id)) }}">{{ __('Employee') }}</a>
                  @else
                    <a class="dash-link" href="{{ route('employee.index') }}">
                      {{ __('Employee Managment') }}
                    </a>
                  @endif
                </li>

                @if (Gate::check('manage employees Vacations Types') ||
                        Gate::check('create employees Vacations Types') ||
                        Gate::check('accept employees Vacations Types') ||
                        true)
                  <li
                    class="dash-item  {{ in_array(Request::segment(1), ['vacationTypes', 'vacation-calender']) ? 'active dash-trigger' : '' }}   ">
                    <a class="dash-link" href="{{ route('vacationTypes.index') }}">
                      {{ __('Vacations Types') }}
                    </a>
                  </li>
                @endif

                @if (Gate::check('manage employees Vacations') ||
                        Gate::check('create employees Vacations') ||
                        Gate::check('accept employees Vacations'))
                  <li
                    class="dash-item  {{ in_array(Request::segment(1), ['vacation', 'vacation-calender']) ? 'active dash-trigger' : '' }}   ">
                    <a class="dash-link" href="{{ route('vacation.index') }}">
                      {{ __('Vacations Requests') }}
                    </a>
                  </li>
                @endif

                @if (Gate::check('manage employees Vacations General') ||
                        Gate::check('create employees Vacations General') ||
                        Gate::check('accept employees Vacations General') ||
                        true)
                  <li
                    class="dash-item  {{ in_array(Request::segment(1), ['vacationGeneral', 'vacation-calender']) ? 'active dash-trigger' : '' }}   ">
                    <a class="dash-link" href="{{ route('vacationGeneral.index') }}">
                      {{ __('General Vacations') }}
                    </a>
                  </li>
                @endif

                @if (Gate::check('manage employees Report') || true)
                  <li
                    class="dash-item  {{ in_array(Request::segment(1), ['report_Employee']) ? 'active dash-trigger' : '' }}   ">
                    <a class="dash-link" href="{{ route('report.employee') }}">
                      {{ __('Employee Report') }}
                    </a>
                  </li>
                @endif

                @if (Gate::check('manage employees Report') || true)
                  <li
                    class="dash-item  {{ in_array(Request::segment(1), ['report_kpis']) ? 'active dash-trigger' : '' }}   ">
                    <a class="dash-link" href="{{ route('report.kpis') }}">
                      {{ __('KPIS Report') }}
                    </a>
                  </li>
                @endif

                @if (Gate::check('manage Employee Requests') || Gate::check('create Employee Requests') || true)
                  <li
                    class="dash-item  {{ Request::segment(1) == 'Employee-Permissions-Requests' ? 'active dash-trigger' : '' }}   ">
                    <a class="dash-link" href="{{ route('requests.Employee-Permissions-Requests.index') }}">
                      {{ __('Attendance Requests') }}
                    </a>
                  </li>
                @endif

                @if (auth()->user()->type == 'Hr manager')
                  <li
                    class="dash-item  {{ Route::currentRouteName() == 'resignations.index' ? 'active dash-trigger' : '' }}   ">
                    <a class="dash-link" href="{{ route('resignations.index') }}">
                      {{ __('Resignations') }}
                    </a>
                  </li>
                @endif

                @if (Gate::check('manage notifications') || Gate::check('create notifications') || true)
                  <li
                    class="dash-item  {{ in_array(Request::segment(1), ['messagesToUsers']) ? 'active dash-trigger' : '' }}">
                    <a class="dash-link" href="{{ route('messagesToUsers.index') }}">
                      {{ __('Employee notifications') }}
                    </a>
                  </li>
                @endif

                @if (Gate::check('manage Bounes') || Gate::check('create Bounes'))
                  <li
                    class="dash-item  {{ in_array(Request::segment(1), ['Bounes']) ? 'active dash-trigger' : '' }}   ">
                    <a class="dash-link" href="{{ route('Bounes.index') }}">
                      {{ __('Employees Bounes') }}
                    </a>
                  </li>
                @endif

                @if (Gate::check('manage Discount') || Gate::check('create Discount'))
                  <li
                    class="dash-item  {{ in_array(Request::segment(1), ['Discount']) ? 'active dash-trigger' : '' }}   ">
                    <a class="dash-link" href="{{ route('Discount.index') }}">
                      {{ __('Cutting Days') }}
                    </a>
                  </li>
                @endif

                @if (Gate::check('manage set salary') || Gate::check('manage pay slip'))
                  <li
                    class="dash-item dash-hasmenu  {{ Request::segment(1) == 'setsalary' || Request::segment(1) == 'payslip' ? 'active dash-trigger' : '' }}">
                    <a class="dash-link" href="#">{{ __('Payroll Setup') }}<span class="dash-arrow"><i
                          data-feather="chevron-right"></i></span></a>
                    <ul class="dash-submenu">
                      @can('manage set salary')
                        <li class="dash-item {{ request()->is('setsalary*') ? 'active' : '' }}">
                          <a class="dash-link" href="{{ route('setsalary.index') }}">{{ __('Set salary') }}</a>
                        </li>
                      @endcan
                      @can('manage pay slip')
                        <li class="dash-item {{ request()->is('payslip*') ? 'active' : '' }}">
                          <a class="dash-link" href="{{ route('payslip.index') }}">{{ __('Payslip') }}</a>
                        </li>
                      @endcan
                    </ul>
                  </li>
                @endif

                @if (Gate::check('manage leave') || Gate::check('manage attendance'))
                  <li
                    class="dash-item dash-hasmenu  {{ Request::segment(1) == 'leave' || Request::segment(1) == 'attendanceemployee' ? 'active dash-trigger' : '' }}">
                    <a class="dash-link" href="#">{{ __('Attendance & Leave Management Setup') }}<span
                        class="dash-arrow"><i data-feather="chevron-right"></i></span></a>
                    <ul class="dash-submenu">
                      @can('manage leave')
                        <li class="dash-item {{ Request::route()->getName() == 'leave.index' ? 'active' : '' }}">
                          <a class="dash-link" href="{{ route('leave.index') }}">{{ __('Manage Leave') }}</a>
                        </li>
                      @endcan
                      @can('manage attendance')
                        <li aria-expanded="{{ Request::segment(1) == 'attendanceemployee' ? 'true' : 'false' }}"
                          class="dash-item dash-hasmenu {{ Request::segment(1) == 'attendanceemployee' ? 'active dash-trigger' : '' }}"
                          data-toggle="collapse" href="#navbar-attendance" role="button">
                          <a class="dash-link" href="#">{{ __('Attendance') }}<span class="dash-arrow"><i
                                data-feather="chevron-right"></i></span></a>
                          <ul class="dash-submenu">
                            <li
                              class="dash-item {{ Request::route()->getName() == 'attendanceemployee.index' ? 'active' : '' }}">
                              <a class="dash-link"
                                href="{{ route('attendanceemployee.index') }}">{{ __('Mark Attendance') }}</a>
                            </li>
                            @can('create attendance')
                              <li
                                class="dash-item {{ Request::route()->getName() == 'attendanceemployee.bulkattendance' ? 'active' : '' }}">
                                <a class="dash-link"
                                  href="{{ route('attendanceemployee.bulkattendance') }}">{{ __('Bulk Attendance') }}</a>
                              </li>
                            @endcan
                          </ul>
                        </li>
                      @endcan
                    </ul>
                  </li>
                @endif

                @if (Gate::check('manage indicator') || Gate::check('manage appraisal') || Gate::check('manage goal tracking'))
                @endif

                @if (Gate::check('manage training') || Gate::check('manage trainer'))
                @endif

                @if (Gate::check('manage job') ||
                        Gate::check('create job') ||
                        Gate::check('manage job application') ||
                        Gate::check('manage custom question') ||
                        Gate::check('show interview schedule') ||
                        Gate::check('show career'))
                @endif

                @if (Gate::check('manage award') ||
                        Gate::check('manage transfer') ||
                        Gate::check('manage resignation') ||
                        Gate::check('manage travel') ||
                        Gate::check('manage promotion') ||
                        Gate::check('manage complaint') ||
                        Gate::check('manage warning') ||
                        Gate::check('manage termination') ||
                        Gate::check('manage announcement') ||
                        Gate::check('manage holiday'))
                @endif

                @can('manage event')
                @endcan
                @can('manage meeting')
                @endcan
                @can('manage assets')
                  <li class="dash-item {{ request()->is('account-assets*') ? 'active' : '' }}">
                    <a class="dash-link"
                      href="{{ route('account-assets.index') }}">{{ __('Employees Asset Setup ') }}</a>
                  </li>
                @endcan
                @can('manage document')
                @endcan
                @can('manage company policy')
                @endcan

                <li class="dash-item {{ request()->is('branch*') ? 'active' : '' }}">
                  <a class="dash-link" href="{{ route('branch.index') }}">{{ __('Branches') }}</a>
                </li>

                <li class="dash-item {{ request()->is('companies*') ? 'active' : '' }}">
                  <a class="dash-link" href="{{ route('companies.index') }}">{{ __('Companies') }}</a>
                </li>
                <li class="dash-item {{ request()->is('department*') ? 'active' : '' }}">
                  <a class="dash-link" href="{{ route('department.index') }}">{{ __('Department') }}</a>
                </li>
                <li class="dash-item {{ request()->is('paysliptype*') ? 'active' : '' }}">
                  <a class="dash-link" href="{{ route('paysliptype.index') }}">{{ __('Payslip Type') }}</a>
                </li>
              </ul>
            </li>
          @endif
        @endif

        <!------------------- End HRM ------------------->

        <!------------------- Start CRM ------------------->

        {{-- @if (\Auth::user()->show_crm() == 1)
            @if (Gate::check('manage lead') || Gate::check('manage deal') || Gate::check('manage form builder') || Gate::check('manage contract'))
              <li
                class="dash-item dash-hasmenu {{ Request::segment(1) == 'stages' || Request::segment(1) == 'labels' || Request::segment(1) == 'sources' || Request::segment(1) == 'lead_stages' || Request::segment(1) == 'pipelines' || Request::segment(1) == 'deals' || Request::segment(1) == 'leads' || Request::segment(1) == 'form_builder' || Request::segment(1) == 'form_response' || Request::segment(1) == 'contract' ? ' active dash-trigger' : '' }}">
                <a href="#!" class="dash-link"><span class="dash-micon"><i class="ti ti-layers-difference"></i></span><span class="dash-mtext">{{ __('CRM System') }}</span><span class="dash-arrow"><i data-feather="chevron-right"></i></span></a>
                <ul class="dash-submenu {{ Request::segment(1) == 'stages' || Request::segment(1) == 'labels' || Request::segment(1) == 'sources' || Request::segment(1) == 'lead_stages' || Request::segment(1) == 'leads' || Request::segment(1) == 'form_builder' || Request::segment(1) == 'form_response' || Request::segment(1) == 'deals' || Request::segment(1) == 'pipelines' ? 'show' : '' }}">
                    @can('manage lead')
                    <li class="dash-item {{ Request::route()->getName() == 'leads.list' || Request::route()->getName() == 'leads.index' || Request::route()->getName() == 'leads.show' ? ' active' : '' }}">
                        <a class="dash-link" href="{{ route('leads.index') }}">{{ __('Leads') }}</a>
                    </li>
                    @endcan
                    @can('manage deal')
                    <li class="dash-item {{ Request::route()->getName() == 'deals.list' || Request::route()->getName() == 'deals.index' || Request::route()->getName() == 'deals.show' ? ' active' : '' }}">
                        <a class="dash-link" href="{{ route('deals.index') }}">{{ __('Deals') }}</a>
                    </li>
                    @endcan
                    @can('manage form builder')
                    <li class="dash-item {{ Request::segment(1) == 'form_builder' || Request::segment(1) == 'form_response' ? 'active open' : '' }}">
                        <a class="dash-link" href="{{ route('form_builder.index') }}">{{ __('Form Builder') }}</a>
                    </li>
                    @endcan
                    @if (\Auth::user()->type == 'company' || \Auth::user()->type == 'client')
                    <li class="dash-item  {{ Request::segment(1) == 'contract' ? 'active' : '' }}">
                        <a class="dash-link" href="{{ route('contract.index') }}">{{ __('Contract') }}</a>
                    </li>
                    @endif
                    @if (Gate::check('manage lead stage') || Gate::check('manage pipeline') || Gate::check('manage source') || Gate::check('manage label') || Gate::check('manage stage'))
                    <li class="dash-item  {{ Request::segment(1) == 'stages' || Request::segment(1) == 'labels' || Request::segment(1) == 'sources' || Request::segment(1) == 'lead_stages' || Request::segment(1) == 'pipelines' || Request::segment(1) == 'product-category' || Request::segment(1) == 'product-unit' || Request::segment(1) == 'payment-method' || Request::segment(1) == 'custom-field' || Request::segment(1) == 'chart-of-account-type' ? 'active dash-trigger' : '' }}">
                        <a class="dash-link" href="{{ route('pipelines.index') }}   ">{{ __('CRM System Setup') }}</a>
                    </li>
                    @endif
                </ul>
                </li>
                @endif
                @endif --}}

        <!------------------- End CRM ------------------->

        <!------------------- Start Project ------------------->

        {{-- @if (\Auth::user()->show_project() == 1)
            @if (Gate::check('manage project'))
              <li
                class="dash-item dash-hasmenu {{ Request::segment(1) == 'project' ||
                Request::segment(1) == 'bugs-report' ||
                Request::segment(1) == 'bugstatus' ||
                Request::segment(1) == 'project-task-stages' ||
                Request::segment(1) == 'calendar' ||
                Request::segment(1) == 'timesheet-list' ||
                Request::segment(1) == 'taskboard' ||
                Request::segment(1) == 'timesheet-list' ||
                Request::segment(1) == 'taskboard' ||
                Request::segment(1) == 'project' ||
                Request::segment(1) == 'projects'
                    ? 'active dash-trigger'
                    : '' }}">
                <a href="#!" class="dash-link"><span class="dash-micon"><i class="ti ti-share"></i></span><span class="dash-mtext">{{ __('Project System') }}</span><span class="dash-arrow"><i data-feather="chevron-right"></i></span></a>
                <ul class="dash-submenu">
                    @can('manage project')
                    <li class="dash-item  {{ Request::segment(1) == 'project' || Request::route()->getName() == 'projects.list' || Request::route()->getName() == 'projects.list' || Request::route()->getName() == 'projects.index' || Request::route()->getName() == 'projects.show' || request()->is('projects/*') ? 'active' : '' }}">
                        <a class="dash-link" href="{{ route('projects.index') }}">{{ __('Projects') }}</a>
                    </li>
                    @endcan
                    @can('manage project task')
                    <li class="dash-item {{ request()->is('taskboard*') ? 'active' : '' }}">
                        <a class="dash-link" href="{{ route('taskBoard.view', 'list') }}">{{ __('Tasks') }}</a>
                    </li>
                    @endcan
                    @can('manage timesheet')
                    <li class="dash-item {{ request()->is('timesheet-list*') ? 'active' : '' }}">
                        <a class="dash-link" href="{{ route('timesheet.list') }}">{{ __('Timesheet') }}</a>
                    </li>
                    @endcan
                    @can('manage bug report')
                    <li class="dash-item {{ request()->is('bugs-report*') ? 'active' : '' }}">
                        <a class="dash-link" href="{{ route('bugs.view', 'list') }}">{{ __('Bug') }}</a>
                    </li>
                    @endcan
                    @can('manage project task')
                    <li class="dash-item {{ request()->is('calendar*') ? 'active' : '' }}">
                        <a class="dash-link" href="{{ route('task.calendar', ['all']) }}">{{ __('Task Calendar') }}</a>
                    </li>
                    @endcan
                    @if (\Auth::user()->type != 'super admin')
                    <li class="dash-item  {{ Request::segment(1) == 'time-tracker' ? 'active open' : '' }}">
                        <a class="dash-link" href="{{ route('time.tracker') }}">{{ __('Tracker') }}</a>
                    </li>
                    @endif
                    @if (Gate::check('manage project task stage') || Gate::check('manage bug status'))
                    <li class="dash-item dash-hasmenu {{ Request::segment(1) == 'bugstatus' || Request::segment(1) == 'project-task-stages' ? 'active dash-trigger' : '' }}">
                        <a class="dash-link" href="#">{{ __('Project System Setup') }}<span class="dash-arrow"><i data-feather="chevron-right"></i></span></a>
                        <ul class="dash-submenu">
                            @can('manage project task stage')
                            <li class="dash-item  {{ Request::route()->getName() == 'project-task-stages.index' ? 'active' : '' }}">
                                <a class="dash-link" href="{{ route('project-task-stages.index') }}">{{ __('Project Task Stages') }}</a>
                            </li>
                            @endcan
                            @can('manage bug status')
                            <li class="dash-item {{ Request::route()->getName() == 'bugstatus.index' ? 'active' : '' }}">
                                <a class="dash-link" href="{{ route('bugstatus.index') }}">{{ __('Bug Status') }}</a>
                            </li>
                            @endcan
                        </ul>
                    </li>
                    @endif
                </ul>
                </li>
                @endif
                @endif --}}

        <!------------------- End Project ------------------->

        <!------------------- Start POs System ------------------->

        {{-- @if (Gate::check('manage warehouse') || Gate::check('manage purchase') || Gate::check('manage pos') || Gate::check('manage print settings'))
            <li
              class="dash-item dash-hasmenu {{ Request::segment(1) == 'warehouse' || Request::segment(1) == 'purchase' ? ' active dash-trigger' : '' }}">
                <a href="#!" class="dash-link"><span class="dash-micon"><i class="ti ti-layers-difference"></i></span><span class="dash-mtext">{{ __('POS System') }}</span><span class="dash-arrow"><i data-feather="chevron-right"></i></span></a>
                <ul class="dash-submenu {{ Request::segment(1) == 'warehouse' || Request::segment(1) == 'purchase' ? 'show' : '' }}">
                    @can('manage warehouse')
                    <li class="dash-item {{ Request::route()->getName() == 'warehouse.index' || Request::route()->getName() == 'warehouse.show' ? ' active' : '' }}">
                        <a class="dash-link" href="{{ route('warehouse.index') }}">{{ __('Warehouse') }}</a>
                    </li>
                    @endcan
                    @can('manage purchase')
                    <li class="dash-item {{ Request::route()->getName() == 'purchase.index' || Request::route()->getName() == 'purchase.create' || Request::route()->getName() == 'purchase.edit' || Request::route()->getName() == 'purchase.show' ? ' active' : '' }}">
                        <a class="dash-link" href="{{ route('purchase.index') }}">{{ __('Purchase') }}</a>
                    </li>
                    @endcan
                    @can('manage pos')
                    <li class="dash-item {{ Request::route()->getName() == 'pos.index' ? ' active' : '' }}">
                        <a class="dash-link" href="{{ route('pos.index') }}">{{ __(' Add POS') }}</a>
                    </li>

                    <li class="dash-item {{ Request::route()->getName() == 'pos.report' ? ' active' : '' }}">
                        <a class="dash-link" href="{{ route('pos.report') }}">{{ __('POS') }}</a>
                    </li>
                    @endcan


                    @if (Gate::check('manage print settings'))
                    <li class="dash-item {{ Request::route()->getName() == 'pos-print-setting' ? ' active' : '' }}">
                        <a class="dash-link" href="{{ route('pos.print.setting') }}">{{ __('Print Settings') }}</a>
                    </li>
                    @endif

                </ul>
                </li>
                @endif --}}

        <!------------------- End POs System ------------------->

        {{--
          <li class="dash-item dash-hasmenu {{ Request::segment(1) == 'support' ? 'active' : '' }}">
                <a href="{{ route('support.index') }}" class="dash-link">
                    <span class="dash-micon"><i class="ti ti-headphones"></i></span><span class="dash-mtext">{{ __('Support System') }}</span>
                </a>
                </li>

                <li class="dash-item dash-hasmenu {{ Request::segment(1) == 'zoom-meeting' || Request::segment(1) == 'zoom-meeting-calender' ? 'active' : '' }}">
                    <a href="{{ route('zoom-meeting.index') }}" class="dash-link">
                        <span class="dash-micon"><i class="ti ti-user-check"></i></span><span class="dash-mtext">{{ __('Zoom Meeting') }}</span>
                    </a>
                </li>

                <li class="dash-item dash-hasmenu {{ Request::segment(1) == 'chats' ? 'active' : '' }}">
                    <a href="{{ url('chats') }}" class="dash-link">
                        <span class="dash-micon"><i class="ti ti-message-circle"></i></span><span class="dash-mtext">{{ __('Messenger') }}</span>
                    </a>
                </li> --}}

        {{-- @if (\Auth::user()->type == 'company')
            <li
              class="dash-item dash-hasmenu {{ Request::segment(1) == 'email_template' || Request::route()->getName() == 'manage.email.language' ? ' active dash-trigger' : 'collapsed' }}">
                <a href="{{ route('manage.email.language', [$emailTemplate->id, \Auth::user()->lang]) }}" class="dash-link">
                    <span class="dash-micon"><i class="ti ti-template"></i></span>
                    <span class="dash-mtext">{{ __('Email Template') }}</span></a>
                </li>
                @endif --}}

      </ul>
    @endif
    {{-- @if (\Auth::user()->type == 'client')
      <ul class="dash-navbar">
        @if (Gate::check('manage client dashboard'))
          <li class="dash-item dash-hasmenu {{ Request::segment(1) == 'dashboard' ? ' active' : '' }}">
                <a href="{{ route('client.dashboard.view') }}" class="dash-link">
                    <span class="dash-micon"><i class="ti ti-home"></i></span><span class="dash-mtext">{{ __('Dashboard') }}</span>
                </a>
                </li>
                @endif

                @if (Gate::check('manage deal'))
                <li class="dash-item dash-hasmenu {{ Request::segment(1) == 'deals' ? ' active' : '' }}">
                    <a href="{{ route('deals.index') }}" class="dash-link">
                        <span class="dash-micon"><i class="ti ti-rocket"></i></span><span class="dash-mtext">{{ __('Deals') }}</span>
                    </a>
                </li>
                @endif
                @if (Gate::check('manage contract'))
                <li class="dash-item dash-hasmenu {{ Request::route()->getName() == 'contract.index' || Request::route()->getName() == 'contract.show' ? 'active' : '' }}">
                    <a href="{{ route('contract.index') }}" class="dash-link">
                        <span class="dash-micon"><i class="ti ti-rocket"></i></span><span class="dash-mtext">{{ __('Contract') }}</span>
                    </a>
                </li>
                @endif


                @if (Gate::check('manage project'))
                <li class="dash-item dash-hasmenu  {{ Request::segment(1) == 'projects' ? ' active' : '' }}">
                    <a href="{{ route('projects.index') }}" class="dash-link">
                        <span class="dash-micon"><i class="ti ti-share"></i></span><span class="dash-mtext">{{ __('Project') }}</span>
                    </a>
                </li>
                @endif

                @if (Gate::check('manage project task'))
                <li class="dash-item dash-hasmenu  {{ Request::segment(1) == 'taskboard' ? ' active' : '' }}">
                    <a href="{{ route('taskBoard.view', 'list') }}" class="dash-link">
                        <span class="dash-micon"><i class="ti ti-list-check"></i></span><span class="dash-mtext">{{ __('Tasks') }}</span>
                    </a>
                </li>
                @endif

                @if (Gate::check('manage bug report'))
                <li class="dash-item dash-hasmenu {{ Request::segment(1) == 'bugs-report' ? ' active' : '' }}">
                    <a href="{{ route('bugs.view', 'list') }}" class="dash-link">
                        <span class="dash-micon"><i class="ti ti-bug"></i></span><span class="dash-mtext">{{ __('Bugs') }}</span>
                    </a>
                </li>
                @endif

                @if (Gate::check('manage timesheet'))
                <li class="dash-item dash-hasmenu {{ Request::segment(1) == 'timesheet-list' ? ' active' : '' }}">
                    <a href="{{ route('timesheet.list') }}" class="dash-link">
                        <span class="dash-micon"><i class="ti ti-clock"></i></span><span class="dash-mtext">{{ __('Timesheet') }}</span>
                    </a>
                </li>
                @endif

                @if (Gate::check('manage project task'))
                <li class="dash-item dash-hasmenu {{ Request::segment(1) == 'calendar' ? ' active' : '' }}">
                    <a href="{{ route('task.calendar', ['all']) }}" class="dash-link">
                        <span class="dash-micon"><i class="ti ti-calendar"></i></span><span class="dash-mtext">{{ __('Task Calender') }}</span>
                    </a>
                </li>
                @endif

                <li class="dash-item dash-hasmenu">
                    <a href="{{ route('support.index') }}" class="dash-link {{ Request::segment(1) == 'support' ? 'active' : '' }}">
                        <span class="dash-micon"><i class="ti ti-headphones"></i></span><span class="dash-mtext">{{ __('Support') }}</span>
                    </a>
                </li>

                </ul>
                @endif --}}
  </div>
</div>
</nav>
