<?php
  // $logo=asset(Storage::url('uploads/logo/'));
  $logo = \App\Models\Utility::get_file('uploads/logo/');

  $company_logo = Utility::getValByName('company_logo_dark');
  $company_logos = Utility::getValByName('company_logo_light');
  $setting = \App\Models\Utility::colorset();
  $mode_setting = \App\Models\Utility::mode_layout();
  $emailTemplate = \App\Models\EmailTemplate::first();
  $lang = Auth::user()->lang;
  $branches = Utility::getBranches();

?>



<?php if(isset($setting['cust_theme_bg']) && $setting['cust_theme_bg'] == 'on'): ?>
  <nav class="dash-sidebar light-sidebar transprent-bg">
  <?php else: ?>
    <nav class="dash-sidebar light-sidebar">
<?php endif; ?>
<div class="navbar-wrapper">
  <div class="m-header main-logo">
    <a class="b-brand" href="<?php echo e(url('/')); ?>">
      <?php if($setting['cust_darklayout'] && $setting['cust_darklayout'] == 'on'): ?>
        <img alt="<?php echo e(config('app.name', 'ERPGo')); ?>" class="logo logo-lg"
          src="<?php echo e($logo . '/' . (isset($company_logos) && !empty($company_logos) ? $company_logos : 'logo-dark.png')); ?>">
      <?php else: ?>
        <img alt="<?php echo e(config('app.name', 'ERPGo')); ?>" class="logo logo-lg"
          src="<?php echo e($logo . '/' . (isset($company_logo) && !empty($company_logo) ? $company_logo : 'logo-dark.png')); ?>">
      <?php endif; ?>
    </a>
  </div>
  <div class="navbar-content">
    <?php if(\Auth::user()->type != 'client' || true): ?>
      <ul class="dash-navbar">

        <!------------------- Start Dashboard ------------------->

        <?php if(Gate::check('show hrm dashboard') || Gate::check('show project dashboard') || Gate::check('show account dashboard')): ?>
          <li
            class="dash-item dash-hasmenu
                                <?php echo e(Request::segment(1) == null ||
                                Request::segment(1) == 'account-dashboard' ||
                                Request::segment(1) == 'income report' ||
                                Request::segment(1) == 'report' ||
                                Request::segment(1) == 'reports-payroll' ||
                                Request::segment(1) == 'reports-leave' ||
                                Request::segment(1) == 'reports-monthly-attendance'
                                    ? 'active dash-trigger'
                                    : ''); ?>">
            <a class="dash-link " href="<?php echo e(url('/')); ?>"><span class="dash-micon"><i
                  class="ti ti-home"></i></span><span class="dash-mtext"><?php echo e(__('Dashboard')); ?></span>
            </a>
            <ul class="dash-submenu">
              <?php if(\Auth::user()->show_account() == 1 && Gate::check('show account dashboard')): ?>
                <li
                  class="dash-item dash-hasmenu <?php echo e(Request::segment(1) == null || Request::segment(1) == 'report' ? ' active dash-trigger' : ''); ?>">
                  <a class="dash-link" href="#"><?php echo e(__('Accounting ')); ?><span class="dash-arrow"><i
                        data-feather="chevron-right"></i></span></a>
                  <ul class="dash-submenu">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('show account dashboard')): ?>
                      <li
                        class="dash-item <?php echo e(Request::segment(1) == null || Request::segment(1) == 'account-dashboard' ? ' active' : ''); ?>">
                        <a class="dash-link" href="<?php echo e(route('dashboard')); ?>"><?php echo e(__(' Overview')); ?></a>
                      </li>
                    <?php endif; ?>
                    <?php if(Gate::check('income report') ||
                            Gate::check('expense report') ||
                            Gate::check('income vs expense report') ||
                            Gate::check('tax report') ||
                            Gate::check('loss & profit report') ||
                            Gate::check('invoice report') ||
                            Gate::check('bill report') ||
                            Gate::check('stock report') ||
                            Gate::check('invoice report') ||
                            Gate::check('manage transaction') ||
                            Gate::check('statement report')): ?>
                      <li
                        class="dash-item dash-hasmenu
                                                              <?php echo e(Request::segment(1) == 'report' ? 'active dash-trigger ' : ''); ?>">

                        <a class="dash-link" href="#"><?php echo e(__('Reports')); ?><span class="dash-arrow"><i
                              data-feather="chevron-right"></i></span></a>
                        <ul class="dash-submenu">
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('expense report')): ?>
                            <li
                              class="dash-item <?php echo e(Request::route()->getName() == 'report.expense.summary' ? ' active' : ''); ?>">
                              <a class="dash-link"
                                href="<?php echo e(route('report.expense.summary')); ?>"><?php echo e(__('Expense Summary')); ?></a>
                            </li>
                          <?php endif; ?>
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('income vs expense report')): ?>
                            <li
                              class="dash-item <?php echo e(Request::route()->getName() == 'report.income.vs.expense.summary' ? ' active' : ''); ?>">
                              <a class="dash-link"
                                href="<?php echo e(route('report.income.vs.expense.summary')); ?>"><?php echo e(__('Income VS Expense')); ?></a>
                            </li>
                          <?php endif; ?>
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('statement report')): ?>
                            <li
                              class="dash-item <?php echo e(Request::route()->getName() == 'report.account.statement' ? ' active' : ''); ?>">
                              <a class="dash-link"
                                href="<?php echo e(route('report.account.statement')); ?>"><?php echo e(__('Account Statement')); ?></a>
                            </li>
                          <?php endif; ?>
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('invoice report')): ?>
                            <li
                              class="dash-item <?php echo e(Request::route()->getName() == 'report.invoice.summary' ? ' active' : ''); ?>">
                              <a class="dash-link"
                                href="<?php echo e(route('report.invoice.summary')); ?>"><?php echo e(__('Invoice Summary')); ?></a>
                            </li>
                          <?php endif; ?>
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('bill report')): ?>
                            <li
                              class="dash-item <?php echo e(Request::route()->getName() == 'report.bill.summary' ? ' active' : ''); ?>">
                              <a class="dash-link"
                                href="<?php echo e(route('report.bill.summary')); ?>"><?php echo e(__('Bill Summary')); ?></a>
                            </li>
                          <?php endif; ?>

                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('stock report')): ?>
                            <li
                              class="dash-item <?php echo e(Request::route()->getName() == 'report.product.stock.report' ? ' active' : ''); ?>">
                              <a class="dash-link"
                                href="<?php echo e(route('report.product.stock.report')); ?>"><?php echo e(__('Product Stock')); ?></a>
                            </li>
                          <?php endif; ?>
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('loss & profit report')): ?>
                            <li
                              class="dash-item <?php echo e(Request::route()->getName() == 'report.profit.loss.summary' ? ' active' : ''); ?>">
                              <a class="dash-link"
                                href="<?php echo e(route('report.profit.loss.summary')); ?>"><?php echo e(__('Profit & Loss')); ?></a>
                            </li>
                          <?php endif; ?>
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage transaction')): ?>
                            <li
                              class="dash-item <?php echo e(Request::route()->getName() == 'transaction.index' || Request::route()->getName() == 'transfer.create' || Request::route()->getName() == 'transaction.edit' ? ' active' : ''); ?>">
                              <a class="dash-link" href="<?php echo e(route('transaction.index')); ?>"><?php echo e(__('Transaction')); ?></a>
                            </li>
                          <?php endif; ?>
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('income report')): ?>
                            <li
                              class="dash-item <?php echo e(Request::route()->getName() == 'report.income.summary' ? ' active' : ''); ?>">
                              <a class="dash-link"
                                href="<?php echo e(route('report.income.summary')); ?>"><?php echo e(__('Income Summary')); ?></a>
                            </li>
                          <?php endif; ?>
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('tax report')): ?>
                            <li
                              class="dash-item <?php echo e(Request::route()->getName() == 'report.tax.summary' ? ' active' : ''); ?>">
                              <a class="dash-link" href="<?php echo e(route('report.tax.summary')); ?>"><?php echo e(__('Tax Summary')); ?></a>
                            </li>
                          <?php endif; ?>
                        </ul>
                      </li>
                    <?php endif; ?>
                  </ul>
                </li>
              <?php endif; ?>

              

            </ul>
          </li>
        <?php endif; ?>

        <!------------------- End Dashboard ------------------->

        <!------------------- Start Account ------------------->

        <li
          class="dash-item dash-hasmenu <?php echo e((Request::route()->getName() == 'print-setting' ||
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
              : ''); ?>">
          <a class="dash-link " href="#!">
            <span class="dash-micon"><i class="ti ti-shopping-cart"></i></span><span
              class="dash-mtext"><?php echo e(__('LA7 Gym')); ?></span><span class="dash-arrow">
              <i data-feather="chevron-right"></i></span>
          </a>
          <ul class="dash-submenu">

            <?php if(Gate::check('manage customer')): ?>
              <li class="dash-item <?php echo e(Request::segment(1) == 'customer' ? 'active' : ''); ?>">
                <a class="dash-link" href="<?php echo e(route('customer.index', ['main_type' => 1])); ?>"><?php echo e(__('Customer')); ?></a>
              </li>
            <?php endif; ?>
            <?php if(Gate::check('manage client')): ?>
              <li
                class="dash-item <?php echo e(Request::segment(1) == 'client' || Request::segment(1) == 'clients' ? 'active' : ''); ?>">
                <a class="dash-link" href="<?php echo e(route('clients.index', ['main_type' => 1])); ?>"><?php echo e(__('Clients')); ?></a>
              </li>
            <?php endif; ?>
            <?php if(Gate::check('manage vender')): ?>
              <li class="dash-item <?php echo e(Request::segment(1) == 'vender' ? 'active' : ''); ?>">
                <a class="dash-link" href="<?php echo e(route('vender.index', ['main_type' => 1])); ?>"><?php echo e(__('Vendor')); ?></a>
              </li>
            <?php endif; ?>

            <?php if(Gate::check('manage bank account') || Gate::check('manage bank transfer')): ?>
              <li
                class="dash-item dash-hasmenu <?php echo e(Request::segment(1) == 'bank-account' || Request::segment(1) == 'bank-transfer' ? 'active dash-trigger' : ''); ?>">
                <a class="dash-link" href="#"><?php echo e(__('Banking')); ?><span class="dash-arrow"><i
                      data-feather="chevron-right"></i></span></a>
                <ul class="dash-submenu">
                  <li
                    class="dash-item <?php echo e(Request::route()->getName() == 'bank-account.index' || Request::route()->getName() == 'bank-account.create' || Request::route()->getName() == 'bank-account.edit' ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('bank-account.index', ['main_type' => 1])); ?>"><?php echo e(__('Account')); ?></a>
                  </li>
                  <li
                    class="dash-item <?php echo e(Request::route()->getName() == 'bank-transfer.index' || Request::route()->getName() == 'bank-transfer.create' || Request::route()->getName() == 'bank-transfer.edit' ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('bank-transfer.index', ['main_type' => 1])); ?>"><?php echo e(__('Transfer')); ?></a>
                  </li>
                </ul>
              </li>
            <?php endif; ?>
            <?php if(Gate::check('manage invoice') ||
                    Gate::check('manage revenue') ||
                    Gate::check('manage credit note') ||
                    Gate::check('manage investments')): ?>
              <li
                class="dash-item dash-hasmenu <?php echo e(Request::segment(1) == 'invoice' || Request::segment(1) == 'revenue' || Request::segment(1) == 'credit-note' ? 'active dash-trigger' : ''); ?>">
                <a class="dash-link" href="#"><?php echo e(__('Income')); ?><span class="dash-arrow"><i
                      data-feather="chevron-right"></i></span></a>
                <ul class="dash-submenu">
                  <li
                    class="dash-item <?php echo e((Request::route()->getName() == 'invoice.index' || Request::route()->getName() == 'invoice.create' || Request::route()->getName() == 'invoice.edit' || Request::route()->getName() == 'invoice.show') && request()->filled('customer_type', 1) ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('invoice.index', ['main_type' => 1, 'customer_type' => 1])); ?>"><?php echo e(__('Customer Invoices')); ?></a>
                  </li>
                  <li
                    class="dash-item <?php echo e((Request::route()->getName() == 'invoice.index' || Request::route()->getName() == 'invoice.create' || Request::route()->getName() == 'invoice.edit' || Request::route()->getName() == 'invoice.show') && request()->filled('customer_type', 2) ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('invoice.index', ['main_type' => 1, 'customer_type' => 2])); ?>"><?php echo e(__('Company Invoices')); ?></a>
                  </li>
                  <li class="dash-item <?php echo e(Request::route()->getName() == 'etaInvoices' ? ' active' : ''); ?>">
                    <a class="dash-link" href="<?php echo e(route('etaInvoices')); ?>"><?php echo e(__('ETA Invoices')); ?></a>
                  </li>
                  <li
                    class="dash-item <?php echo e(Request::route()->getName() == 'revenue.index' || Request::route()->getName() == 'revenue.create' || Request::route()->getName() == 'revenue.edit' ? ' active' : ''); ?>">
                    <a class="dash-link" href="<?php echo e(route('revenue.index', ['main_type'])); ?>"><?php echo e(__('Revenue')); ?></a>
                  </li>
                  <li class="dash-item <?php echo e(Request::route()->getName() == 'credit.note' ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('credit.note', ['main_type' => 1])); ?>"><?php echo e(__('Credit Note')); ?></a>
                  </li>

                </ul>
              </li>
            <?php endif; ?>

            <li
              class="dash-item dash-hasmenu <?php echo e(Request::fullurl() == url('bill') || Request::fullurl() == url('payment') || Request::fullurl() == url('debit-note') ? 'active dash-trigger' : ''); ?>">
              <a class="dash-link" href="#"><?php echo e(__('Expenses')); ?><span class="dash-arrow"><i
                    data-feather="chevron-right"></i></span></a>
              <ul class="dash-submenu">

                <li class="dash-item <?php echo e(Request::fullurl() == url('bill') ? 'active' : ''); ?>">
                  <a class="dash-link" href="<?php echo e(route('bill.index', ['main_type' => 1])); ?>"><?php echo e(__('Bills')); ?>

                  </a>
                </li>

                

              </ul>
            </li>

            <?php if(Gate::check('manage chart of account') ||
                    Gate::check('manage journal entry') ||
                    Gate::check('balance sheet report') ||
                    Gate::check('ledger report') ||
                    Gate::check('trial balance report') ||
                    Gate::check('manage customJournalsSettings')): ?>

              <li
                class="dash-item dash-hasmenu <?php echo e(Request::segment(1) == 'chart-of-account' || Request::segment(1) == 'journal-entry' || Request::segment(2) == 'ledger' || Request::segment(2) == 'balance-sheet' || Request::segment(2) == 'trial-balance' ? 'active dash-trigger' : ''); ?>">
                <a class="dash-link" href="#"><?php echo e(__('Double Entry')); ?><span class="dash-arrow"><i
                      data-feather="chevron-right"></i></span></a>
                <ul class="dash-submenu">
                  <li
                    class="dash-item <?php echo e(Request::route()->getName() == 'chart-of-account.index' ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('chart-of-account.index', ['main_type' => 1])); ?>"><?php echo e(__('Chart of Accounts')); ?></a>
                  </li>
                  <li
                    class="dash-item <?php echo e(Request::route()->getName() == 'journal-entry.edit' || Request::route()->getName() == 'journal-entry.create' || Request::route()->getName() == 'journal-entry.index' || Request::route()->getName() == 'journal-entry.show' ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('journal-entry.index', ['main_type' => 1])); ?>"><?php echo e(__('Journal Account')); ?></a>
                  </li>
                  <li class="dash-item <?php echo e(Request::route()->getName() == 'report.ledger' ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('report.ledger', ['main_type' => 1])); ?>"><?php echo e(__('Ledger Summary')); ?></a>
                  </li>
                  <li class="dash-item <?php echo e(Request::route()->getName() == 'report.balance.sheet' ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('report.balance.sheet', ['main_type' => 1])); ?>"><?php echo e(__('Balance Sheet')); ?></a>
                  </li>

                  <li class="dash-item <?php echo e(Request::route()->getName() == 'report.income.sheet' ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('report.income.sheet', ['main_type' => 1])); ?>"><?php echo e(__('Income Statement Sheet')); ?></a>
                  </li>

                  <li class="dash-item <?php echo e(Request::route()->getName() == 'trial.balance' ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('trial.balance', ['main_type' => 1])); ?>"><?php echo e(__('Trial Balance')); ?></a>
                  </li>

                  <?php if(Gate::check('manage customJournalsSettings')): ?>
                    <li
                      class="dash-item <?php echo e(Request::route()->getName() == 'customJournalSettings.index' ? ' active' : ''); ?>">
                      <a class="dash-link"
                        href="<?php echo e(route('customJournalSettings.index', ['main_type' => 1])); ?>"><?php echo e(__('Custom Journal Settings')); ?></a>
                    </li>
                  <?php endif; ?>

                </ul>
              </li>
            <?php endif; ?>
            <?php if(\Auth::user()->type == 'company'): ?>
              <li class="dash-item <?php echo e(Request::segment(1) == 'budget' ? 'active' : ''); ?>">
                <a class="dash-link"
                  href="<?php echo e(route('budget.index', ['main_type' => 1])); ?>"><?php echo e(__('Budget Planner')); ?></a>
              </li>
            <?php endif; ?>
            <?php if(Gate::check('manage goal')): ?>
              <li class="dash-item <?php echo e(Request::segment(1) == 'goal' ? 'active' : ''); ?>">
                <a class="dash-link"
                  href="<?php echo e(route('goal.index', ['main_type' => 1])); ?>"><?php echo e(__('Financial Goal')); ?></a>
              </li>
            <?php endif; ?>
            <?php if(Gate::check('manage constant tax') ||
                    Gate::check('manage constant branch') ||
                    Gate::check('manage branch') ||
                    Gate::check('manage constant unit') ||
                    Gate::check('manage constant payment method') ||
                    Gate::check('manage constant custom field')): ?>
              <li
                class="dash-item dash-hasmenu <?php echo e(Request::segment(1) == 'taxes' || Request::segment(1) == 'branch' || Request::segment(1) == 'product-category' || Request::segment(1) == 'product-category-sub' || Request::segment(1) == 'product-unit' || Request::segment(1) == 'payment-method' || Request::segment(1) == 'custom-field' || Request::segment(1) == 'chart-of-account-type' ? 'active dash-trigger' : ''); ?>">

                <a class="dash-link" href="#"><?php echo e(__('Accounting Setup')); ?> <i
                    class="ti ti-chevron-right"></i></a>
                <ul class="dash-submenu">
                  <li class="dash-item">
                    <a class="dash-link <?php echo e(Request::route()->getName() == 'taxes.index' ? ' active' : ''); ?>"
                      href="<?php echo e(route('taxes.index', ['main_type' => 1])); ?>"><?php echo e(__('Taxes')); ?>

                      <div class="float-end"></div>
                    </a>
                  </li>
                  <li class="dash-item">
                    <a class="dash-link <?php echo e(request()->is('branch*') ? 'active' : ''); ?>"
                      href="<?php echo e(route('branch.index', ['main_type' => 1])); ?>"><?php echo e(__('Cost Centers')); ?>

                      <div class="float-end"></div>
                    </a>
                  </li>
                  <li class="dash-item">
                    <a class="dash-link <?php echo e(Request::route()->getName() == 'product-category.index' ? 'active' : ''); ?>"
                      href="<?php echo e(route('product-category.index', ['main_type' => 1])); ?>"><?php echo e(__('Category')); ?>

                      <div class="float-end"></div>
                    </a>
                  </li>

                  <li class="dash-item">
                    <a class="dash-link<?php echo e(Request::route()->getName() == 'product-unit.index' ? ' active' : ''); ?>"
                      href="<?php echo e(route('product-unit.index', ['main_type' => 1])); ?>"><?php echo e(__('Unit')); ?>

                      <div class="float-end"> </div>
                    </a>
                  </li>

                </ul>
              </li>
            <?php endif; ?>

            <?php if(auth()->user()->can('manage pay slip')): ?>
              <li class="dash-item <?php echo e(request()->is('payslip*') ? 'active' : ''); ?>">
                <a class="dash-link"
                  href="<?php echo e(route('payslip.index', ['main_type' => 1])); ?>"><?php echo e(__('Payslip')); ?></a>
              </li>
            <?php endif; ?>

            <?php if(auth()->user()->can('manage employees salaryOnDemand')): ?>
              <li class="dash-item <?php echo e(request()->is('payslip*') ? 'active' : ''); ?>">
                <a class="dash-link" href="<?php echo e(route('loan.index', ['main_type' => 1])); ?>"><?php echo e(__('Loan')); ?></a>
              </li>
            <?php endif; ?>

            
            <li class="dash-item <?php echo e(request()->is('invoice-types.*') ? 'active' : ''); ?>">
              <a class="dash-link"
                href="<?php echo e(route('invoice-types.index', ['main_type' => 1])); ?>"><?php echo e(__('Invoice Types')); ?></a>
            </li>
            

            <?php if(auth()->user()->can('manage invoices system')): ?>
              <li class="dash-item <?php echo e(request()->is('invoices-system.*') ? 'active' : ''); ?>">
                <a class="dash-link"
                  href="<?php echo e(route('invoices-system.index')); ?>"><?php echo e(__('Invoices System', ['main_type' => 1])); ?></a>
              </li>
            <?php endif; ?>

            <li class="dash-item <?php echo e(Request::route()->getName() == 'egInvoice.settings' ? 'active' : ''); ?>">
              <a class="dash-link"
                href="<?php echo e(route('egInvoice.settings', ['main_type' => 1])); ?>"><?php echo e(__('ETA Settings')); ?>

              </a>
            </li>

            <?php if(Gate::check('manage product & service')): ?>
              <li class="dash-item <?php echo e(Request::segment(1) == 'productservice' ? 'active' : ''); ?>">
                <a class="dash-link"
                  href="<?php echo e(route('productservice.index', ['main_type' => 1])); ?>"><?php echo e(__('Product & Services')); ?>

                </a>
              </li>
            <?php endif; ?>

            <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li
                class="dash-item <?php echo e(request()->url() == route('viewBranchInvoice.show', $branch->id) ? 'active dash-trigger' : ''); ?>">
                <a class="dash-link " href="<?php echo e(route('viewBranchInvoice.show', $branch->id)); ?>">
                  <span class="dash-mtext"><?php echo e($branch->name); ?></span>
                </a>
              </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

          </ul>
        </li>

        <li
          class="dash-item dash-hasmenu <?php echo e((Request::route()->getName() == 'print-setting' ||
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
              : ''); ?>">
          <a class="dash-link " href="#!">
            <span class="dash-micon"><i class="ti ti-shopping-cart"></i></span><span
              class="dash-mtext"><?php echo e(__('LA7 Wear')); ?></span><span class="dash-arrow">
              <i data-feather="chevron-right"></i></span>
          </a>
          <ul class="dash-submenu">

            <?php if(Gate::check('manage customer')): ?>
              <li class="dash-item <?php echo e(Request::segment(1) == 'customer' ? 'active' : ''); ?>">
                <a class="dash-link"
                  href="<?php echo e(route('customer.index', ['main_type' => 2])); ?>"><?php echo e(__('Customer')); ?></a>
              </li>
            <?php endif; ?>
            <?php if(Gate::check('manage client')): ?>
              <li
                class="dash-item <?php echo e(Request::segment(1) == 'client' || Request::segment(1) == 'clients' ? 'active' : ''); ?>">
                <a class="dash-link"
                  href="<?php echo e(route('clients.index', ['main_type' => 2])); ?>"><?php echo e(__('Clients')); ?></a>
              </li>
            <?php endif; ?>
            <?php if(Gate::check('manage vender')): ?>
              <li class="dash-item <?php echo e(Request::segment(1) == 'vender' ? 'active' : ''); ?>">
                <a class="dash-link"
                  href="<?php echo e(route('vender.index', ['main_type' => 2])); ?>"><?php echo e(__('Vendor')); ?></a>
              </li>
            <?php endif; ?>

            <?php if(Gate::check('manage bank account') || Gate::check('manage bank transfer')): ?>
              <li
                class="dash-item dash-hasmenu <?php echo e(Request::segment(1) == 'bank-account' || Request::segment(1) == 'bank-transfer' ? 'active dash-trigger' : ''); ?>">
                <a class="dash-link" href="#"><?php echo e(__('Banking')); ?><span class="dash-arrow"><i
                      data-feather="chevron-right"></i></span></a>
                <ul class="dash-submenu">
                  <li
                    class="dash-item <?php echo e(Request::route()->getName() == 'bank-account.index' || Request::route()->getName() == 'bank-account.create' || Request::route()->getName() == 'bank-account.edit' ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('bank-account.index', ['main_type' => 2])); ?>"><?php echo e(__('Account')); ?></a>
                  </li>
                  <li
                    class="dash-item <?php echo e(Request::route()->getName() == 'bank-transfer.index' || Request::route()->getName() == 'bank-transfer.create' || Request::route()->getName() == 'bank-transfer.edit' ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('bank-transfer.index', ['main_type' => 2])); ?>"><?php echo e(__('Transfer')); ?></a>
                  </li>
                </ul>
              </li>
            <?php endif; ?>
            <?php if(Gate::check('manage invoice') ||
                    Gate::check('manage revenue') ||
                    Gate::check('manage credit note') ||
                    Gate::check('manage investments')): ?>
              <li
                class="dash-item dash-hasmenu <?php echo e(Request::segment(1) == 'invoice' || Request::segment(1) == 'revenue' || Request::segment(1) == 'credit-note' ? 'active dash-trigger' : ''); ?>">
                <a class="dash-link" href="#"><?php echo e(__('Income')); ?><span class="dash-arrow"><i
                      data-feather="chevron-right"></i></span></a>
                <ul class="dash-submenu">
                  <li
                    class="dash-item <?php echo e((Request::route()->getName() == 'invoice.index' || Request::route()->getName() == 'invoice.create' || Request::route()->getName() == 'invoice.edit' || Request::route()->getName() == 'invoice.show') && request()->filled('customer_type', 1) ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('invoice.index', ['main_type' => 2, 'customer_type' => 1])); ?>"><?php echo e(__('Customer Invoices')); ?></a>
                  </li>
                  <li
                    class="dash-item <?php echo e((Request::route()->getName() == 'invoice.index' || Request::route()->getName() == 'invoice.create' || Request::route()->getName() == 'invoice.edit' || Request::route()->getName() == 'invoice.show') && request()->filled('customer_type', 2) ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('invoice.index', ['main_type' => 2, 'customer_type' => 2])); ?>"><?php echo e(__('Company Invoices')); ?></a>
                  </li>
                  <li
                    class="dash-item <?php echo e(Request::route()->getName() == 'revenue.index' || Request::route()->getName() == 'revenue.create' || Request::route()->getName() == 'revenue.edit' ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('revenue.index', ['main_type' => 2])); ?>"><?php echo e(__('Revenue')); ?></a>
                  </li>
                  <li class="dash-item <?php echo e(Request::route()->getName() == 'credit.note' ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('credit.note', ['main_type' => 2])); ?>"><?php echo e(__('Credit Note')); ?></a>
                  </li>

                </ul>
              </li>
            <?php endif; ?>

            <li
              class="dash-item dash-hasmenu <?php echo e(Request::fullurl() == url('bill') || Request::fullurl() == url('payment') || Request::fullurl() == url('debit-note') ? 'active dash-trigger' : ''); ?>">
              <a class="dash-link" href="#"><?php echo e(__('Expenses')); ?><span class="dash-arrow"><i
                    data-feather="chevron-right"></i></span></a>
              <ul class="dash-submenu">

                <li class="dash-item <?php echo e(Request::fullurl() == url('bill') ? 'active' : ''); ?>">
                  <a class="dash-link" href="<?php echo e(route('bill.index', ['main_type' => 2])); ?>"><?php echo e(__('Bills')); ?>

                  </a>
                </li>

                

              </ul>
            </li>

            <?php if(Gate::check('manage chart of account') ||
                    Gate::check('manage journal entry') ||
                    Gate::check('balance sheet report') ||
                    Gate::check('ledger report') ||
                    Gate::check('trial balance report') ||
                    Gate::check('manage customJournalsSettings')): ?>

              <li
                class="dash-item dash-hasmenu <?php echo e(Request::segment(1) == 'chart-of-account' || Request::segment(1) == 'journal-entry' || Request::segment(2) == 'ledger' || Request::segment(2) == 'balance-sheet' || Request::segment(2) == 'trial-balance' ? 'active dash-trigger' : ''); ?>">
                <a class="dash-link" href="#"><?php echo e(__('Double Entry')); ?><span class="dash-arrow"><i
                      data-feather="chevron-right"></i></span></a>
                <ul class="dash-submenu">
                  <li
                    class="dash-item <?php echo e(Request::route()->getName() == 'chart-of-account.index' ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('chart-of-account.index', ['main_type' => 2])); ?>"><?php echo e(__('Chart of Accounts')); ?></a>
                  </li>
                  <li
                    class="dash-item <?php echo e(Request::route()->getName() == 'journal-entry.edit' || Request::route()->getName() == 'journal-entry.create' || Request::route()->getName() == 'journal-entry.index' || Request::route()->getName() == 'journal-entry.show' ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('journal-entry.index', ['main_type' => 2])); ?>"><?php echo e(__('Journal Account')); ?></a>
                  </li>
                  <li class="dash-item <?php echo e(Request::route()->getName() == 'report.ledger' ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('report.ledger', ['main_type' => 2])); ?>"><?php echo e(__('Ledger Summary')); ?></a>
                  </li>
                  <li class="dash-item <?php echo e(Request::route()->getName() == 'report.balance.sheet' ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('report.balance.sheet', ['main_type' => 2])); ?>"><?php echo e(__('Balance Sheet')); ?></a>
                  </li>

                  <li class="dash-item <?php echo e(Request::route()->getName() == 'report.income.sheet' ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('report.income.sheet', ['main_type' => 2])); ?>"><?php echo e(__('Income Statement Sheet')); ?></a>
                  </li>

                  <li class="dash-item <?php echo e(Request::route()->getName() == 'trial.balance' ? ' active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('trial.balance', ['main_type' => 2])); ?>"><?php echo e(__('Trial Balance')); ?></a>
                  </li>

                  <?php if(Gate::check('manage customJournalsSettings')): ?>
                    <li
                      class="dash-item <?php echo e(Request::route()->getName() == 'customJournalSettings.index' ? ' active' : ''); ?>">
                      <a class="dash-link"
                        href="<?php echo e(route('customJournalSettings.index', ['main_type' => 2])); ?>"><?php echo e(__('Custom Journal Settings')); ?></a>
                    </li>
                  <?php endif; ?>

                </ul>
              </li>
            <?php endif; ?>
            <?php if(\Auth::user()->type == 'company'): ?>
              <li class="dash-item <?php echo e(Request::segment(1) == 'budget' ? 'active' : ''); ?>">
                <a class="dash-link"
                  href="<?php echo e(route('budget.index', ['main_type' => 2])); ?>"><?php echo e(__('Budget Planner')); ?></a>
              </li>
            <?php endif; ?>
            <?php if(Gate::check('manage goal')): ?>
              <li class="dash-item <?php echo e(Request::segment(1) == 'goal' ? 'active' : ''); ?>">
                <a class="dash-link"
                  href="<?php echo e(route('goal.index', ['main_type' => 2])); ?>"><?php echo e(__('Financial Goal')); ?></a>
              </li>
            <?php endif; ?>
            <?php if(Gate::check('manage constant tax') ||
                    Gate::check('manage constant branch') ||
                    Gate::check('manage branch') ||
                    Gate::check('manage constant unit') ||
                    Gate::check('manage constant payment method') ||
                    Gate::check('manage constant custom field')): ?>
              <li
                class="dash-item dash-hasmenu <?php echo e(Request::segment(1) == 'taxes' || Request::segment(1) == 'branch' || Request::segment(1) == 'product-category' || Request::segment(1) == 'product-category-sub' || Request::segment(1) == 'product-unit' || Request::segment(1) == 'payment-method' || Request::segment(1) == 'custom-field' || Request::segment(1) == 'chart-of-account-type' ? 'active dash-trigger' : ''); ?>">

                <a class="dash-link" href="#"><?php echo e(__('Accounting Setup')); ?> <i
                    class="ti ti-chevron-right"></i></a>
                <ul class="dash-submenu">
                  <li class="dash-item">
                    <a class="dash-link <?php echo e(Request::route()->getName() == 'taxes.index' ? ' active' : ''); ?>"
                      href="<?php echo e(route('taxes.index', ['main_type' => 2])); ?>"><?php echo e(__('Taxes')); ?>

                      <div class="float-end"></div>
                    </a>
                  </li>
                  <li class="dash-item">
                    <a class="dash-link <?php echo e(request()->is('branch*') ? 'active' : ''); ?>"
                      href="<?php echo e(route('branch.index', ['main_type' => 2])); ?>"><?php echo e(__('Cost Centers')); ?>

                      <div class="float-end"></div>
                    </a>
                  </li>
                  <li class="dash-item">
                    <a class="dash-link <?php echo e(Request::route()->getName() == 'product-category.index' ? 'active' : ''); ?>"
                      href="<?php echo e(route('product-category.index', ['main_type' => 2])); ?>"><?php echo e(__('Category')); ?>

                      <div class="float-end"></div>
                    </a>
                  </li>

                  <li class="dash-item">
                    <a class="dash-link<?php echo e(Request::route()->getName() == 'product-unit.index' ? ' active' : ''); ?>"
                      href="<?php echo e(route('product-unit.index', ['main_type' => 2])); ?>"><?php echo e(__('Unit')); ?>

                      <div class="float-end"> </div>
                    </a>
                  </li>

                </ul>
              </li>
            <?php endif; ?>

            <?php if(auth()->user()->can('manage pay slip')): ?>
              <li class="dash-item <?php echo e(request()->is('payslip*') ? 'active' : ''); ?>">
                <a class="dash-link"
                  href="<?php echo e(route('payslip.index', ['main_type' => 2])); ?>"><?php echo e(__('Payslip')); ?></a>
              </li>
            <?php endif; ?>

            <?php if(auth()->user()->can('manage employees salaryOnDemand')): ?>
              <li class="dash-item <?php echo e(request()->is('payslip*') ? 'active' : ''); ?>">
                <a class="dash-link" href="<?php echo e(route('loan.index', ['main_type' => 2])); ?>"><?php echo e(__('Loan')); ?></a>
              </li>
            <?php endif; ?>

            <?php if(auth()->user()->can('manage invoice types')): ?>
              <li class="dash-item <?php echo e(request()->is('invoice-types.*') ? 'active' : ''); ?>">
                <a class="dash-link"
                  href="<?php echo e(route('invoice-types.index', ['main_type' => 2])); ?>"><?php echo e(__('Invoice Types')); ?></a>
              </li>
            <?php endif; ?>

            <?php if(auth()->user()->can('manage invoices system')): ?>
              <li class="dash-item <?php echo e(request()->is('invoices-system.*') ? 'active' : ''); ?>">
                <a class="dash-link"
                  href="<?php echo e(route('invoices-system.index')); ?>"><?php echo e(__('Invoices System', ['main_type' => 2])); ?></a>
              </li>
            <?php endif; ?>

            <li class="dash-item <?php echo e(Request::route()->getName() == 'egInvoice.settings' ? 'active' : ''); ?>">
              <a class="dash-link"
                href="<?php echo e(route('egInvoice.settings', ['main_type' => 2])); ?>"><?php echo e(__('ETA Settings')); ?>

              </a>
            </li>

            <?php if(Gate::check('manage product & service')): ?>
              <li class="dash-item <?php echo e(Request::segment(1) == 'productservice' ? 'active' : ''); ?>">
                <a class="dash-link"
                  href="<?php echo e(route('productservice.index', ['main_type' => 2])); ?>"><?php echo e(__('Product & Services')); ?>

                </a>
              </li>
            <?php endif; ?>

          </ul>
        </li>

        

        <!------------------- End Account ------------------->

        <!------------------- Start User Managaement System ------------------->

        <!------------------- End User Managaement System------------------->

        <!------------------- Start Products System ------------------->
        
        
        

        <!------------------- End Products System ------------------->

        <!------------------- Start ETA Products System ------------------->
        

        <!------------------- End ETA Products System ------------------->

        <!------------------- Start ETA Products System ------------------->

        

        
        
        

        
        

        
        

        <!------------------- End Products System ------------------->

        <!------------------- Start  mangae api invoice  ------------------->

        <!------------------- Start  mangae api invoice  ------------------->

        
        
        
        
        
        
        
        

        
        
        
        
        
        
        
        
        
        
        
        

        
        
        
        

        
        
        
        

        
        
        
        

        
        
        
        

        
        
        
        

        

        
        
        <!------------------- End Products System ------------------->
        
        <!------------------- Start  mangae api invoice  ------------------->

        <!--<?php if(Gate::check('manage invoice') || Gate::check('manage invoice')): ?>
-->
        <!--<li class="dash-item dash-hasmenu">-->
        <!--  <a class="dash-link " href="#!">-->
        <!--    <span class="dash-micon"><i class="ti ti-shopping-cart"></i></span><span class="dash-mtext"><?php echo e(__('Invoices Api')); ?></span><span class="dash-arrow">-->
        <!--      <i data-feather="chevron-right"></i></span>-->
        <!--  </a>-->
        <!--  <ul class="dash-submenu">-->
        <!--    <?php if(Gate::check('manage invoice')): ?>
-->
        <!--    <li class="dash-item <?php echo e(Request::segment(1) == 'Invoice-Api' ? 'active' : ''); ?>">-->
        <!--      <a class="dash-link" href="<?php echo e(url('Invoice-Api')); ?>"><?php echo e(__('External Invoices')); ?>-->
        <!--      </a>-->
        <!--    </li>-->
        <!--    <li class="dash-item <?php echo e(Request::segment(1) == 'Packages-Api' ? 'active' : ''); ?>">-->
        <!--        <a class="dash-link" href="<?php echo e(url('Packages-Api')); ?>"><?php echo e(__('External Packages')); ?>-->
        <!--        </a>-->
        <!--      </li>-->
        <!--      <li class="dash-item <?php echo e(Request::segment(1) == 'Plans-Api' ? 'active' : ''); ?>">-->
        <!--        <a class="dash-link" href="<?php echo e(url('Plans-Api')); ?>"><?php echo e(__('External Plans')); ?>-->
        <!--        </a>-->
        <!--      </li>-->

        <!--      <li class="dash-item <?php echo e(in_array(Request::segment(1), ['Invoice-Api-Customer-report', 'Invoice-Api-Customer-details-report']) ? 'active' : ''); ?>">-->
        <!--        <a class="dash-link" href="<?php echo e(url('Invoice-Api-Customer-report')); ?>"><?php echo e(__('Customer Report')); ?>-->
        <!--        </a>-->
        <!--      </li>-->

        <!--      <li class="dash-item <?php echo e(in_array(Request::segment(1), ['Invoice-Api-Creator-report', 'Invoice-Api-Creator-details-report']) ? 'active' : ''); ?>">-->
        <!--        <a class="dash-link" href="<?php echo e(url('Invoice-Api-Creator-report')); ?>"><?php echo e(__('Creator Report')); ?>-->
        <!--        </a>-->
        <!--      </li>-->

        <!--      <li class="dash-item <?php echo e(in_array(Request::segment(1), ['Invoice-Api-Package-report', 'Invoice-Api-Package-details-report']) ? 'active' : ''); ?>">-->
        <!--        <a class="dash-link" href="<?php echo e(url('Invoice-Api-Package-report')); ?>"><?php echo e(__('Package Report')); ?>-->
        <!--        </a>-->
        <!--      </li>-->

        <!--      <li class="dash-item <?php echo  (in_array(Request::segment(1),['Invoice-Api-Plan-report' , 'Invoice-Api-Plan-details-report'])) ? 'active' : '' ?>">-->
        <!--        <a class="dash-link" href="<?php echo e(url('Invoice-Api-Plan-report')); ?>"><?php echo e(__('Plan Report')); ?>-->
        <!--        </a>-->
        <!--      </li>-->

        <!--
<?php endif; ?>-->
        <!--  </ul>-->
        <!--</li>-->
        <!--
<?php endif; ?>-->
        <!------------------- End Products System ------------------->

        <!------------------- Start System Setup ------------------->

        

        <!------------------- End System Setup ------------------->

        <!------------------- Start HRM ------------------->

        <?php if(\Auth::user()->show_hrm() == 1): ?>
          <?php if(Gate::check('manage employee') ||
                  Gate::check('manage setsalary') ||
                  Gate::check('manage employees Vacations') ||
                  Gate::check('create employees Vacations') ||
                  Gate::check('accept employees Vacations')): ?>
            <li
              class="dash-item dash-hasmenu <?php echo e(Request::segment(1) == 'holiday-calender' ||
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
                  : ''); ?>">
              <a class="dash-link " href="#!"><span class="dash-micon"><i class="ti ti-user"></i></span><span
                  class="dash-mtext"><?php echo e(__('HRM System')); ?></span><span class="dash-arrow">
                  <i data-feather="chevron-right"></i></span>
              </a>
              <ul class="dash-submenu">

                <li class="dash-item  <?php echo e(Request::segment(1) == 'user' ? 'active dash-trigger' : ''); ?>">

                  <a class="dash-link" href="<?php echo e(route('user.index')); ?>"><?php echo e(__('User Management')); ?></a>

                </li>

                <li class="dash-item  <?php echo e(Request::segment(1) == 'employee' ? 'active dash-trigger' : ''); ?>">
                  <?php if(\Auth::user()->type == 'Employee'): ?>
                    <?php
                      $employee = App\Models\Employee::where('user_id', \Auth::user()->id)->first();
                    ?>
                    <a class="dash-link"
                      href="<?php echo e(route('employee.show', \Illuminate\Support\Facades\Crypt::encrypt($employee->id))); ?>"><?php echo e(__('Employee')); ?></a>
                  <?php else: ?>
                    <a class="dash-link" href="<?php echo e(route('employee.index')); ?>">
                      <?php echo e(__('Employee Managment')); ?>

                    </a>
                  <?php endif; ?>
                </li>

                <?php if(Gate::check('manage employees Vacations Types') ||
                        Gate::check('create employees Vacations Types') ||
                        Gate::check('accept employees Vacations Types') ||
                        true): ?>
                  <li
                    class="dash-item  <?php echo e(in_array(Request::segment(1), ['vacationTypes', 'vacation-calender']) ? 'active dash-trigger' : ''); ?>   ">
                    <a class="dash-link" href="<?php echo e(route('vacationTypes.index')); ?>">
                      <?php echo e(__('Vacations Types')); ?>

                    </a>
                  </li>
                <?php endif; ?>

                <?php if(Gate::check('manage employees Vacations') ||
                        Gate::check('create employees Vacations') ||
                        Gate::check('accept employees Vacations')): ?>
                  <li
                    class="dash-item  <?php echo e(in_array(Request::segment(1), ['vacation', 'vacation-calender']) ? 'active dash-trigger' : ''); ?>   ">
                    <a class="dash-link" href="<?php echo e(route('vacation.index')); ?>">
                      <?php echo e(__('Vacations Requests')); ?>

                    </a>
                  </li>
                <?php endif; ?>

                <?php if(Gate::check('manage employees Vacations General') ||
                        Gate::check('create employees Vacations General') ||
                        Gate::check('accept employees Vacations General') ||
                        true): ?>
                  <li
                    class="dash-item  <?php echo e(in_array(Request::segment(1), ['vacationGeneral', 'vacation-calender']) ? 'active dash-trigger' : ''); ?>   ">
                    <a class="dash-link" href="<?php echo e(route('vacationGeneral.index')); ?>">
                      <?php echo e(__('General Vacations')); ?>

                    </a>
                  </li>
                <?php endif; ?>

                <?php if(Gate::check('manage employees Report') || true): ?>
                  <li
                    class="dash-item  <?php echo e(in_array(Request::segment(1), ['report_Employee']) ? 'active dash-trigger' : ''); ?>   ">
                    <a class="dash-link" href="<?php echo e(route('report.employee')); ?>">
                      <?php echo e(__('Employee Report')); ?>

                    </a>
                  </li>
                <?php endif; ?>

                <?php if(Gate::check('manage employees Report') || true): ?>
                  <li
                    class="dash-item  <?php echo e(in_array(Request::segment(1), ['report_kpis']) ? 'active dash-trigger' : ''); ?>   ">
                    <a class="dash-link" href="<?php echo e(route('report.kpis')); ?>">
                      <?php echo e(__('KPIS Report')); ?>

                    </a>
                  </li>
                <?php endif; ?>

                <?php if(Gate::check('manage Employee Requests') || Gate::check('create Employee Requests') || true): ?>
                  <li
                    class="dash-item  <?php echo e(Request::segment(1) == 'Employee-Permissions-Requests' ? 'active dash-trigger' : ''); ?>   ">
                    <a class="dash-link" href="<?php echo e(route('requests.Employee-Permissions-Requests.index')); ?>">
                      <?php echo e(__('Attendance Requests')); ?>

                    </a>
                  </li>
                <?php endif; ?>

                <?php if(auth()->user()->type == 'Hr manager'): ?>
                  <li
                    class="dash-item  <?php echo e(Route::currentRouteName() == 'resignations.index' ? 'active dash-trigger' : ''); ?>   ">
                    <a class="dash-link" href="<?php echo e(route('resignations.index')); ?>">
                      <?php echo e(__('Resignations')); ?>

                    </a>
                  </li>
                <?php endif; ?>

                <?php if(Gate::check('manage notifications') || Gate::check('create notifications') || true): ?>
                  <li
                    class="dash-item  <?php echo e(in_array(Request::segment(1), ['messagesToUsers']) ? 'active dash-trigger' : ''); ?>">
                    <a class="dash-link" href="<?php echo e(route('messagesToUsers.index')); ?>">
                      <?php echo e(__('Employee notifications')); ?>

                    </a>
                  </li>
                <?php endif; ?>

                <?php if(Gate::check('manage Bounes') || Gate::check('create Bounes')): ?>
                  <li
                    class="dash-item  <?php echo e(in_array(Request::segment(1), ['Bounes']) ? 'active dash-trigger' : ''); ?>   ">
                    <a class="dash-link" href="<?php echo e(route('Bounes.index')); ?>">
                      <?php echo e(__('Employees Bounes')); ?>

                    </a>
                  </li>
                <?php endif; ?>

                <?php if(Gate::check('manage Discount') || Gate::check('create Discount')): ?>
                  <li
                    class="dash-item  <?php echo e(in_array(Request::segment(1), ['Discount']) ? 'active dash-trigger' : ''); ?>   ">
                    <a class="dash-link" href="<?php echo e(route('Discount.index')); ?>">
                      <?php echo e(__('Cutting Days')); ?>

                    </a>
                  </li>
                <?php endif; ?>

                <?php if(Gate::check('manage set salary') || Gate::check('manage pay slip')): ?>
                  <li
                    class="dash-item dash-hasmenu  <?php echo e(Request::segment(1) == 'setsalary' || Request::segment(1) == 'payslip' ? 'active dash-trigger' : ''); ?>">
                    <a class="dash-link" href="#"><?php echo e(__('Payroll Setup')); ?><span class="dash-arrow"><i
                          data-feather="chevron-right"></i></span></a>
                    <ul class="dash-submenu">
                      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage set salary')): ?>
                        <li class="dash-item <?php echo e(request()->is('setsalary*') ? 'active' : ''); ?>">
                          <a class="dash-link" href="<?php echo e(route('setsalary.index')); ?>"><?php echo e(__('Set salary')); ?></a>
                        </li>
                      <?php endif; ?>
                      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage pay slip')): ?>
                        <li class="dash-item <?php echo e(request()->is('payslip*') ? 'active' : ''); ?>">
                          <a class="dash-link" href="<?php echo e(route('payslip.index')); ?>"><?php echo e(__('Payslip')); ?></a>
                        </li>
                      <?php endif; ?>
                    </ul>
                  </li>
                <?php endif; ?>

                <?php if(Gate::check('manage leave') || Gate::check('manage attendance')): ?>
                  <li
                    class="dash-item dash-hasmenu  <?php echo e(Request::segment(1) == 'leave' || Request::segment(1) == 'attendanceemployee' ? 'active dash-trigger' : ''); ?>">
                    <a class="dash-link" href="#"><?php echo e(__('Attendance & Leave Management Setup')); ?><span
                        class="dash-arrow"><i data-feather="chevron-right"></i></span></a>
                    <ul class="dash-submenu">
                      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage leave')): ?>
                        <li class="dash-item <?php echo e(Request::route()->getName() == 'leave.index' ? 'active' : ''); ?>">
                          <a class="dash-link" href="<?php echo e(route('leave.index')); ?>"><?php echo e(__('Manage Leave')); ?></a>
                        </li>
                      <?php endif; ?>
                      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage attendance')): ?>
                        <li aria-expanded="<?php echo e(Request::segment(1) == 'attendanceemployee' ? 'true' : 'false'); ?>"
                          class="dash-item dash-hasmenu <?php echo e(Request::segment(1) == 'attendanceemployee' ? 'active dash-trigger' : ''); ?>"
                          data-toggle="collapse" href="#navbar-attendance" role="button">
                          <a class="dash-link" href="#"><?php echo e(__('Attendance')); ?><span class="dash-arrow"><i
                                data-feather="chevron-right"></i></span></a>
                          <ul class="dash-submenu">
                            <li
                              class="dash-item <?php echo e(Request::route()->getName() == 'attendanceemployee.index' ? 'active' : ''); ?>">
                              <a class="dash-link"
                                href="<?php echo e(route('attendanceemployee.index')); ?>"><?php echo e(__('Mark Attendance')); ?></a>
                            </li>
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create attendance')): ?>
                              <li
                                class="dash-item <?php echo e(Request::route()->getName() == 'attendanceemployee.bulkattendance' ? 'active' : ''); ?>">
                                <a class="dash-link"
                                  href="<?php echo e(route('attendanceemployee.bulkattendance')); ?>"><?php echo e(__('Bulk Attendance')); ?></a>
                              </li>
                            <?php endif; ?>
                          </ul>
                        </li>
                      <?php endif; ?>
                    </ul>
                  </li>
                <?php endif; ?>

                <?php if(Gate::check('manage indicator') || Gate::check('manage appraisal') || Gate::check('manage goal tracking')): ?>
                <?php endif; ?>

                <?php if(Gate::check('manage training') || Gate::check('manage trainer')): ?>
                <?php endif; ?>

                <?php if(Gate::check('manage job') ||
                        Gate::check('create job') ||
                        Gate::check('manage job application') ||
                        Gate::check('manage custom question') ||
                        Gate::check('show interview schedule') ||
                        Gate::check('show career')): ?>
                <?php endif; ?>

                <?php if(Gate::check('manage award') ||
                        Gate::check('manage transfer') ||
                        Gate::check('manage resignation') ||
                        Gate::check('manage travel') ||
                        Gate::check('manage promotion') ||
                        Gate::check('manage complaint') ||
                        Gate::check('manage warning') ||
                        Gate::check('manage termination') ||
                        Gate::check('manage announcement') ||
                        Gate::check('manage holiday')): ?>
                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage event')): ?>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage meeting')): ?>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage assets')): ?>
                  <li class="dash-item <?php echo e(request()->is('account-assets*') ? 'active' : ''); ?>">
                    <a class="dash-link"
                      href="<?php echo e(route('account-assets.index')); ?>"><?php echo e(__('Employees Asset Setup ')); ?></a>
                  </li>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage document')): ?>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage company policy')): ?>
                <?php endif; ?>

                <li class="dash-item <?php echo e(request()->is('branch*') ? 'active' : ''); ?>">
                  <a class="dash-link" href="<?php echo e(route('branch.index')); ?>"><?php echo e(__('Branches')); ?></a>
                </li>

                <li class="dash-item <?php echo e(request()->is('companies*') ? 'active' : ''); ?>">
                  <a class="dash-link" href="<?php echo e(route('companies.index')); ?>"><?php echo e(__('Companies')); ?></a>
                </li>
                <li class="dash-item <?php echo e(request()->is('department*') ? 'active' : ''); ?>">
                  <a class="dash-link" href="<?php echo e(route('department.index')); ?>"><?php echo e(__('Department')); ?></a>
                </li>
                <li class="dash-item <?php echo e(request()->is('paysliptype*') ? 'active' : ''); ?>">
                  <a class="dash-link" href="<?php echo e(route('paysliptype.index')); ?>"><?php echo e(__('Payslip Type')); ?></a>
                </li>
              </ul>
            </li>
          <?php endif; ?>
        <?php endif; ?>

        <!------------------- End HRM ------------------->

        <!------------------- Start CRM ------------------->

        

        <!------------------- End CRM ------------------->

        <!------------------- Start Project ------------------->

        

        <!------------------- End Project ------------------->

        <!------------------- Start POs System ------------------->

        

        <!------------------- End POs System ------------------->

        

        

      </ul>
    <?php endif; ?>
    
  </div>
</div>
</nav>
<?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/partials/admin/menu.blade.php ENDPATH**/ ?>