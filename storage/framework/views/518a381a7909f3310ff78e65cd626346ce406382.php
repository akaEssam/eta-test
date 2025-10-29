<?php
  // $profile=asset(Storage::url('uploads/avatar/'));
  $profile = \App\Models\Utility::get_file('uploads/avatar');
?>
<?php $__env->startSection('page-title'); ?>
  <?php echo e(__('Invoice Settings')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startPush('script-page'); ?>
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
<?php $__env->stopPush(); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
  <li class="breadcrumb-item"><?php echo e(__('Settings')); ?></li>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
  <div class="row">
    <div class="col-xl-3">
      <div class="card sticky-top" style="top:30px">
        <div class="list-group list-group-flush" id="useradd-sidenav">
          <a class="list-group-item list-group-item-action border-0" href="#personal_info"><?php echo e(__('Settings')); ?> <div
              class="float-end"><i class="ti ti-chevron-right"></i></div></a>
        </div>
      </div>
    </div>
    <div class="col-xl-9">
      <div class="card" id="personal_info">
        <div class="card-header">
          <h5><?php echo e(__('Settings Info')); ?></h5>
        </div>
        <div class="card-body">
          <?php echo e(Form::open(['url' => route('egInvoice.settings.edit', ['main_type' => request()->query('main_type', 1)]), 'method' => 'post', 'enctype' => 'multipart/form-data'])); ?>

          <?php echo csrf_field(); ?>
          <div class="row">

            <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $raw): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php if($raw->key == 'logo'): ?>
                <div class="col-lg-6 col-md-6">
                  <div class="form-group">
                    <div class="choose-files">
                      <label for="avatar">
                        <div class=" bg-primary profile_update"> <i
                            class="ti ti-upload px-1"></i><?php echo e(__('Choose file here')); ?></div>
                        <input class="form-control file" data-filename="profile_update" id="avatar" name="logo"
                          type="file">
                      </label>

                      <img height="100px" src="<?php echo e(asset('/storage/' . $raw->value)); ?>" width="100px">
                    </div>
                    <span
                      class="text-xs text-muted"><?php echo e(__('Please upload a valid image file. Size of image should not be more than 2MB.')); ?></span>
                    <?php $__errorArgs = ['avatar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                      <span class="invalid-feedback text-danger text-xs" role="alert"><?php echo e(''); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                  </div>
                </div>
                <?php continue; ?>
              <?php endif; ?>
              <div class="col-lg-6 col-sm-6">
                <div class="form-group">
                  <label class="col-form-label text-dark"><?php echo e(__($raw->key)); ?></label>
                  <input class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="<?php echo e($raw->key); ?>"
                    placeholder="<?php echo e(__('Enter ' . $raw->key)); ?>" required
                    type="<?php echo e(app(\App\Http\Controllers\EG_Invoice\SettingsMapper::class)->__invoke($raw->key)); ?>"
                    value="<?php echo e($raw->value); ?>">
                  <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback text-danger text-xs" role="alert"><?php echo e($message); ?></span>
                  <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

          </div>

          <div class="col-lg-12 text-end">
            <input class="btn btn-print-invoice  btn-primary m-r-10" type="submit" value="<?php echo e(__('Save Changes')); ?>">
          </div>
        </div>
        </form>

      </div>

    </div>

  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/accounting/resources/views/eg_invoice/settings/settings.blade.php ENDPATH**/ ?>