<?php
  $logo = asset(Storage::url('uploads/logo/'));

  $company_favicon = Utility::getValByName('company_favicon');

  $SITE_RTL = Utility::getValByName('SITE_RTL');
  $setting = \App\Models\Utility::colorset();
  $color = 'theme-3';
  if (!empty($setting['color'])) {
      $color = $setting['color'];
  }
  $mode_setting = \App\Models\Utility::mode_layout();

?>
<!DOCTYPE html>
<html dir="<?php echo e($SITE_RTL == 'on' || app()->getLocale() == 'ar' ? 'rtl' : ''); ?>" lang="<?php echo e(app()->getLocale() == 'ar'); ?>">
  <meta content="<?php echo e(csrf_token()); ?>" id="csrf-token" name="csrf-token">

  <head>
    <title>
      <?php echo e(Utility::getValByName('title_text') ? Utility::getValByName('title_text') : config('app.name', 'ERPGO')); ?> -
      <?php echo $__env->yieldContent('page-title'); ?></title>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

    <!-- Meta -->
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" name="viewport" />
    <meta content="IE=edge" http-equiv="X-UA-Compatible" />
    <meta content="<?php echo e(url('') . '/' . config('chatify.path')); ?>" data-user="<?php echo e(Auth::user()->id); ?>" name="url">
    <link
      href="<?php echo e($logo . '/' . (isset($company_favicon) && !empty($company_favicon) ? $company_favicon : 'favicon.png')); ?>"
      rel="icon" sizes="16x16" type="image">

    <!-- Favicon icon -->
    
    <!-- Calendar-->
    <link href="<?php echo e(asset('assets/css/plugins/main.css')); ?>" rel="stylesheet">

    <link href="<?php echo e(asset('assets/css/plugins/style.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/css/plugins/flatpickr.min.css')); ?>" rel="stylesheet">

    <link href="<?php echo e(asset('assets/css/plugins/animate.min.css')); ?>" rel="stylesheet">

    <!-- font css -->
    <link href="<?php echo e(asset('assets/fonts/tabler-icons.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/fonts/feather.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/fonts/fontawesome.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('assets/fonts/material.css')); ?>" rel="stylesheet">

    <!--bootstrap switch-->
    <link href="<?php echo e(asset('assets/css/plugins/bootstrap-switch-button.min.css')); ?>" rel="stylesheet">

    <!-- vendor css -->
    <?php if($SITE_RTL == 'on' || app()->getLocale() == 'ar'): ?>
      <link href="<?php echo e(asset('assets/css/style-rtl.css')); ?>" rel="stylesheet">
    <?php endif; ?>
    <?php if($setting['cust_darklayout'] == 'on'): ?>
      <link href="<?php echo e(asset('assets/css/style-dark.css')); ?>" rel="stylesheet">
    <?php else: ?>
      <link href="<?php echo e(asset('assets/css/style.css')); ?>" id="main-style-link" rel="stylesheet">
    <?php endif; ?>

    <link href="<?php echo e(asset('assets/css/customizer.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/custom.css')); ?>" id="main-style-link" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet">

    <link href="https://code.jquery.com/ui/1.13.0/themes/smoothness/jquery-ui.css" rel="stylesheet">

    <?php echo $__env->yieldPushContent('css-page'); ?>
  </head>

  <body class="<?php echo e($color); ?>">
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
      <div class="loader-track">
        <div class="loader-fill"></div>
      </div>
    </div>

    <?php echo $__env->make('partials.admin.menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <!-- [ navigation menu ] end -->
    <!-- [ Header ] start -->
    <?php echo $__env->make('partials.admin.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- Modal -->
    <div aria-hidden="true" class="modal notification-modal fade" id="notification-modal" role="dialog" tabindex="-1">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-body">
            <button aria-label="Close" class="btn-close float-end" data-bs-dismiss="modal" type="button"></button>
            <h6 class="mt-2">
              <i class="me-2" data-feather="monitor"></i>Desktop settings
            </h6>
            <hr />
            <div class="form-check form-switch">
              <input checked class="form-check-input" id="pcsetting1" type="checkbox" />
              <label class="form-check-label f-w-600 pl-1" for="pcsetting1">Allow desktop notification</label>
            </div>
            <p class="text-muted ms-5">
              you get lettest content at a time when data will updated
            </p>
            <div class="form-check form-switch">
              <input class="form-check-input" id="pcsetting2" type="checkbox" />
              <label class="form-check-label f-w-600 pl-1" for="pcsetting2">Store Cookie</label>
            </div>
            <h6 class="mb-0 mt-5">
              <i class="me-2" data-feather="save"></i>Application settings
            </h6>
            <hr />
            <div class="form-check form-switch">
              <input class="form-check-input" id="pcsetting3" type="checkbox" />
              <label class="form-check-label f-w-600 pl-1" for="pcsetting3">Backup Storage</label>
            </div>
            <p class="text-muted mb-4 ms-5">
              Automaticaly take backup as par schedule
            </p>
            <div class="form-check form-switch">
              <input class="form-check-input" id="pcsetting4" type="checkbox" />
              <label class="form-check-label f-w-600 pl-1" for="pcsetting4">Allow guest to print file</label>
            </div>
            <h6 class="mb-0 mt-5">
              <i class="me-2" data-feather="cpu"></i>System settings
            </h6>
            <hr />
            <div class="form-check form-switch">
              <input checked class="form-check-input" id="pcsetting5" type="checkbox" />
              <label class="form-check-label f-w-600 pl-1" for="pcsetting5">View other user chat</label>
            </div>
            <p class="text-muted ms-5">Allow to show public user message</p>
          </div>
          <div class="modal-footer">
            <button class="btn btn-light-danger btn-sm" data-bs-dismiss="modal" type="button">
              Close
            </button>
            <button class="btn btn-light-primary btn-sm" type="button">
              Save changes
            </button>
          </div>
        </div>
      </div>
    </div>
    <!-- [ Header ] end -->

    <!-- [ Main Content ] start -->
    <div class="dash-container">
      <div class="dash-content">
        <div class="page-header">
          <div class="page-block">
            <div class="row align-items-center">
              <div class="col-auto">
                <div class="page-header-title">
                  <h4 class="m-b-10"><?php echo $__env->yieldContent('page-title'); ?></h4>
                </div>
                <ul class="breadcrumb">
                  <?php echo $__env->yieldContent('breadcrumb'); ?>
                </ul>
              </div>
              <div class="col">
                <?php echo $__env->yieldContent('action-btn'); ?>
              </div>
            </div>
          </div>
        </div>
        <?php echo $__env->yieldContent('content'); ?>
        <!-- [ Main Content ] end -->
      </div>
    </div>
    <div aria-hidden="true" aria-labelledby="exampleModalLabel" class="modal fade" id="commonModal" role="dialog"
      tabindex="-1">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel"></h5>
            <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>
          </div>
          <div class="body">
          </div>
        </div>
      </div>
    </div>
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 99999">
      <div aria-atomic="true" aria-live="assertive" class="toast text-white  fade" id="liveToast" role="alert">
        <div class="d-flex">
          <div class="toast-body"> </div>
          <button aria-label="Close" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
            type="button"></button>
        </div>
      </div>
    </div>

    <?php echo $__env->make('partials.admin.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('Chatify::layouts.footerLinks', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </body>

</html>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/accounting/resources/views/layouts/admin.blade.php ENDPATH**/ ?>