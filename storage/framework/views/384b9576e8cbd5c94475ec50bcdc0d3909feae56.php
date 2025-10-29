
<?php $__env->startSection('page-title'); ?>
<?php echo e(__('Manage KPIS Report')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
<li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
<li class="breadcrumb-item"><?php echo e(__('KPIS Report')); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('action-btn'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('css-page'); ?>
<?php $__env->stopPush(); ?>
<?php $__env->startPush('script-page'); ?>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<?php
$years = [];
?>
<div class="row">
  <div class="col-sm-12">
    <div class=" mt-2 " id="multiCollapseExample1">
      <div class="card">
        <div class="card-body">

          <?php echo e(Form::open(['route' => ['report.kpis'], 'method' => 'GET', 'id' => 'frm_submit'])); ?>

          <div class="d-flex align-items-center justify-content-end">

            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12 me-2">

              <div class="btn-box">
                <?php echo e(Form::label('date', __('Date'), ['class' => 'form-label'])); ?>

                <?php echo e(Form::date('date', Request()->get('date') ?? null, ['class' => 'form-control '])); ?>

              </div>
              <div class="btn-box">
                <?php echo e(Form::label('date', __('Date To'), ['class' => 'form-label'])); ?>

                <?php echo e(Form::date('date_to', Request()->get('date_to') ?? null, ['class' => 'form-control '])); ?>

              </div>
            </div>


            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12 me-2">
              <div class="btn-box">
                <?php echo e(Form::label('Branches', __('Branches'), ['class' => 'form-label'])); ?>

                <?php echo e(Form::select('branch', $branches, Request()->get('branch') ?? null, ['class' => 'form-control  select2', 'placeholder' => __('Select Branch')])); ?>

              </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12 me-2">
              <div class="btn-box">
                <?php echo e(Form::label('Department', __('Department'), ['class' => 'form-label'])); ?>

                <?php echo e(Form::select('departments[]', [], Request()->get('departments') ?? null, ['class' => 'form-control  select2', 'multiple', 'placeholder' => __('Select department')])); ?>

              </div>
            </div>

            <div class="col-auto float-end ms-2 mt-4">

              <button type="submit" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" data-original-title="<?php echo e(__('Export')); ?>">
                <span class="btn-inner--icon"><i class="ti ti-file-export"><?php echo e(__('Search')); ?></i></span>
              </button>
              <a href="<?php echo e(route('report.kpis')); ?>" class="btn btn-sm btn-danger" data-bs-toggle="tooltip" title="<?php echo e(__('Reset')); ?>">
                <span class="btn-inner--icon"><i class="ti ti-trash-off text-white "></i></span>
              </a>

              <?php
              $params = explode('?',Request()->fullUrl());
              $params = end($params);

              ?>
              <?php if(count($data)): ?>
              <a href="<?php echo e(route('report.kpis.export').'?'.$params); ?>" class="btn btn-sm btn-primary" data-bs-toggle="tooltip">
                <span class="btn-inner--icon"><i class="ti ti-file-export"><?php echo e(__('Generate')); ?></i></span>
              </a>
              <?php endif; ?>

            </div>

          </div>
          <?php echo e(Form::close()); ?>

        </div>
      </div>
    </div>
  </div>


  <div class="col-md-12">
    <div class="card">
      <div class="card-body table-border-style">
        <div class="table-responsive">
          <table class="table datatable">
            <thead>
              <tr>
                <th><?php echo e(__('ID')); ?></th>
                <th><?php echo e(__('Name')); ?></th>
                <th><?php echo e(__('Absence Days')); ?></th>
                <th><?php echo e(__('Attendance Days')); ?></th>
                <th><?php echo e(__('Working Hours')); ?></th>
                <th><?php echo e(__('# Requests')); ?></th>
                <th><?php echo e(__('# paid Vacations')); ?></th>
                <th><?php echo e(__('# Unpaid Vacations')); ?></th>

              </tr>
            </thead>
            <tbody>

              <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $raw): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <tr>
                <td class="font-style"><?php echo e($raw['id']); ?></td>
                <td class="font-style"><?php echo e($raw['name']); ?></td>
                <td class="font-style"><?php echo e($raw['absentDays']); ?></td>
                <td class="font-style"><?php echo e($raw['AttendanceDays']); ?></td>
                <td class="font-style"><?php echo e($raw['WorkHourse']); ?></td>
                <td class="font-style"><?php echo e($raw['empRequests']); ?></td>
                <td class="font-style"><?php echo e($raw['paidVacations']); ?></td>
                <td class="font-style"><?php echo e($raw['UnpaidVacations']); ?></td>
              </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>


</div>
<?php $__env->stopSection(); ?>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
  $(document).ready(function() {
    // Get the "Branches" select input
    var branchSelect = $('select[name="branch"]');

    // Add an event listener for when the select input is changed
    branchSelect.change(function() {
      // Get the selected branch value
      var branchValue = branchSelect.val();

      // Make an AJAX request to fetch the department options for the selected branch
      $.ajax({
        type: 'GET',
        url: "<?php echo e(url('getdepartmentsbyBranch/')); ?>" + '/' + branchValue,
        success: function(data) {
          // Update the "Department" select input options with the fetched data
          $('select[name="departments[]"]').html(data);
        }
      });
    });
  });
</script>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/report/kpis.blade.php ENDPATH**/ ?>