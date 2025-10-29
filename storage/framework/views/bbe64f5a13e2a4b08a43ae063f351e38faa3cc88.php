<?php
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
?>



<?php if(isset($setting['cust_theme_bg']) && $setting['cust_theme_bg'] == 'on'): ?>
  <header class="dash-header transprent-bg">
  <?php else: ?>
    <header class="dash-header">
<?php endif; ?>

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
              src="<?php echo e(!empty(\Auth::user()->avatar) ? asset(Storage::url('uploads/avatar/' . \Auth::user()->avatar)) : asset(Storage::url('uploads/avatar/avatar.png'))); ?>">
          </span>
          <span class="hide-mob ms-2"><?php echo e(__('Hi, ')); ?>

            <?php if(!session()->has('applyBranch')): ?>
              <?php echo e(\Auth::user()->name); ?>

            <?php else: ?>
              <?php
                $name =
                    \Auth::user()->lang == 'ar'
                        ? __('Branch') . ' ' . FindBranch(session()->get('applyBranch'))->name_ar
                        : FindBranch(session()->get('applyBranch'))->name . ' ' . __('Branch');
              ?>

              <?php echo e($name); ?>

            <?php endif; ?>
            !
          </span>
          <i class="ti ti-chevron-down drp-arrow nocolor hide-mob"></i>
        </a>
        <div class="dropdown-menu dash-h-dropdown">

          <!-- <a class="dropdown-item" href="<?php echo e(route('change.mode')); ?>">
                            <i class="ti ti-circle-plus"></i>
                            <span><?php echo e(Auth::user()->mode == 'light' ? __('Dark Mode') : __('Light Mode')); ?></span>
                        </a> -->

          <a class="dropdown-item" href="<?php echo e(route('profile')); ?>">
            <i class="ti ti-user"></i>
            <span><?php echo e(__('Profile')); ?></span>
          </a>

          <a class="dropdown-item" href="<?php echo e(url('/applyBranch/0')); ?>">
            <i class="ti ti-user"></i>
            <span><?php echo e(__('Main Branch')); ?></span>
          </a>

          <?php $__currentLoopData = GetBranchesForMenu(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a class="dropdown-item" href="<?php echo e(url('/applyBranch/' . $key)); ?>">
              <i class="ti ti-user"></i>
              <span><?php echo e($branch); ?></span>
            </a>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

          <a class="dropdown-item" href="<?php echo e(route('logout')); ?>"
            onclick="event.preventDefault(); document.getElementById('frm-logout').submit();">
            <i class="ti ti-power"></i>
            <span><?php echo e(__('Logout')); ?></span>
          </a>
          <form action="<?php echo e(route('logout')); ?>" class="d-none" id="frm-logout" method="POST">
            <?php echo e(csrf_field()); ?>

          </form>

        </div>
      </li>

      <?php if(session()->has('company_id')): ?>
        <li class="dash-h-item " style="margin-inline: 2em">
          <?php
            $companyName = \App\Models\Company::find(session('company_id'))->name_en;
          ?>
          <p class="text-dark dash-head-link">You are viewing: <?php echo e($companyName); ?></p>
        </li>
      <?php endif; ?>

      <?php if(session()->has('main_id') && auth()->user()->type != 'Main'): ?>
        <li class="dropdown dash-h-item drp-company">
          <a aria-expanded="false" aria-haspopup="false" class="dash-head-link dropdown-toggle arrow-none me-0"
            href="<?php echo e(route('company.login', \Crypt::encrypt(session()->get('main_id')))); ?>" role="button">
            <?php echo e(__('Switch To Master Account')); ?>

          </a>
        </li>
      <?php endif; ?>

    </ul>
  </div>
  <div class="ms-auto">
    <ul class="list-unstyled">
      

      
    </ul>
  </div>
</div>
</header>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/accounting/resources/views/partials/admin/header.blade.php ENDPATH**/ ?>