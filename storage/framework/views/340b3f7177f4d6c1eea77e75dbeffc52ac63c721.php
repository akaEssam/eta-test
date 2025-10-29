
<?php
  //   $profile=asset(Storage::url('uploads/avatar/'));
  $profile = \App\Models\Utility::get_file('uploads/avatar');
?>
<?php $__env->startSection('page-title'); ?>
  <?php echo e(__('Manage User')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startPush('script-page'); ?>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
  <li class="breadcrumb-item"><?php echo e(__('Client')); ?></li>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('action-btn'); ?>
  <div class="float-end">
    <a href="#" data-size="lg" data-url="<?php echo e(route('users.create')); ?>" data-ajax-popup="true" data-bs-toggle="tooltip"
      title="<?php echo e(__('Create New User')); ?>" class="btn btn-sm btn-primary">
      <i class="ti ti-plus"></i>
    </a>
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
  <div class="row">
    <div class="col-xl-12">
      <div class="card">
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>
                  <th><?php echo e(__('Employee ID')); ?></th>
                  <th><?php echo e(__('Name')); ?></th>
                  <th><?php echo e(__('Email')); ?></th>
                  
                  
                  
                  
                  

                </tr>
              </thead>
              <tbody>
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>
                    <td class="Id">
                      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('show employee profile')): ?>

                        <a class="btn btn-outline-primary"
                           <?php if($employee->employee): ?>
                          href="<?php echo e(route('employee.show', \Illuminate\Support\Facades\Crypt::encrypt(optional($employee->employee)->id) )); ?>"
                          <?php else: ?>
                          href="#"
                          <?php endif; ?>
                          ><?php echo e(\Auth::user()->employeeIdFormat( optional($employee->employee)->employee_id ?? $employee->id)); ?></a>
                      <?php else: ?>
                        <a class="btn btn-outline-primary"
                          href="#"><?php echo e(\Auth::user()->employeeIdFormat( optional($employee->employee)->employee_id) ?? $employee->id); ?></a>
                      <?php endif; ?>
                    </td>
                    <td class="font-style"><?php echo e($employee->name); ?></td>
                    <td><?php echo e($employee->email); ?></td>
                    
                    

                    <?php if(Gate::check('edit employee') || Gate::check('delete employee')): ?>
                      
                    <?php endif; ?>
                  </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/user/index.blade.php ENDPATH**/ ?>