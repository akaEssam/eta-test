
<?php $__env->startSection('page-title'); ?>
  <?php echo e(__('Manage Employee')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
  <li class="breadcrumb-item"><?php echo e(__('Employee')); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('action-btn'); ?>
  

  <div class="float-end">
    <a class="btn btn-sm btn-primary" data-ajax-popup="false" data-bs-toggle="tooltip" data-size="lg"
      data-title="<?php echo e(__('Create New Employee')); ?>" href="<?php echo e(route('employee.create')); ?>" title="<?php echo e(__('Create')); ?>">
      <i class="ti ti-plus"></i>
    </a>

    <a class="btn btn-sm btn-primary" data-ajax-popup="false" data-bs-toggle="tooltip" data-size="lg"
      data-title="<?php echo e(__('Import Employees')); ?>" href="<?php echo e(url('import-employees')); ?>"
      title="<?php echo e(__('Import')); ?>"><?php echo app('translator')->get('Import'); ?>
      <i class="ti ti-plus"></i>
    </a>

    <a class="btn btn-sm btn-primary" data-ajax-popup="false" data-size="lg"
      data-title="<?php echo e(__('Import Employees Sample')); ?>" download href="<?php echo e(asset('assets/employees-sample.xlsx')); ?>"
      title="<?php echo e(__('Import')); ?>"><?php echo app('translator')->get('Import Sample'); ?>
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
                  <th><?php echo e(__('Branch')); ?></th>
                  <th><?php echo e(__('Department')); ?></th>
                  <th><?php echo e(__('Attendance')); ?></th>
                  
                  
                  <th width="200px"><?php echo e(__('Action')); ?></th>

                </tr>
              </thead>
              <tbody>
                <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>
                    <td class="Id">
                      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('show employee profile')): ?>
                        <a class="btn btn-outline-primary"
                          href="<?php echo e(route('employee.show', \Illuminate\Support\Facades\Crypt::encrypt($employee->id))); ?>"><?php echo e(\Auth::user()->employeeIdFormat($employee->employee_id)); ?></a>
                      <?php else: ?>
                        <a class="btn btn-outline-primary"
                          href="#"><?php echo e(\Auth::user()->employeeIdFormat($employee->employee_id)); ?></a>
                      <?php endif; ?>
                    </td>
                    <td class="font-style"><?php echo e($employee->name); ?></td>
                    <td><?php echo e($employee->email); ?></td>
                    <?php if($employee->branch_id): ?>
                      <td class="font-style">
                        <?php echo e(!empty(\Auth::user()->getBranch($employee->branch_id)) ? \Auth::user()->getBranch($employee->branch_id)->name : ''); ?>

                      </td>
                    <?php else: ?>
                      <td>-</td>
                    <?php endif; ?>
                    <?php if($employee->department_id): ?>
                      <td class="font-style">
                        <?php echo e(!empty(\Auth::user()->getDepartment($employee->department_id)) ? \Auth::user()->getDepartment($employee->department_id)->name : ''); ?>

                      </td>
                    <?php else: ?>
                      <td>-</td>
                    <?php endif; ?>
                    <td>
                      <a class="mx-3 btn btn-primary btn-sm align-items-center" data-bs-toggle="tooltip"
                        data-original-title="<?php echo e(__('Attendance')); ?>"
                        href="<?php echo e(route('employee.attendance', $employee->id)); ?>"
                        title="<?php echo e(__('Attendance')); ?>"><?php echo e(__('Attendance')); ?></a>
                    </td>
                    
                    
                    
                    <?php if(Gate::check('edit employee') || Gate::check('delete employee')): ?>
                      <td>
                        <?php if($employee->is_active == 1): ?>
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit employee')): ?>
                            <div class="action-btn bg-primary ms-2">
                              <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                                data-original-title="<?php echo e(__('Edit')); ?>"
                                href="<?php echo e(route('employee.edit', \Illuminate\Support\Facades\Crypt::encrypt($employee->id))); ?>"
                                title="<?php echo e(__('Edit')); ?>"><i class="ti ti-pencil text-white"></i></a>
                            </div>
                          <?php endif; ?>
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete employee')): ?>
                            <div class="action-btn bg-danger ms-2">
                              <?php echo Form::open([
                                  'method' => 'DELETE',
                                  'route' => ['employee.destroy', $employee->id],
                                  'id' => 'delete-form-' . $employee->id,
                              ]); ?>


                              <a class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip"
                                data-confirm-yes="document.getElementById('delete-form-<?php echo e($employee->id); ?>').submit();"
                                data-confirm="<?php echo e(__('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?')); ?>"
                                data-original-title="<?php echo e(__('Delete')); ?>" href="#" title="<?php echo e(__('Delete')); ?>"><i
                                  class="ti ti-trash text-white"></i></a>
                              <?php echo Form::close(); ?>

                            </div>
                          <?php endif; ?>
                        <?php else: ?>
                          <i class="ti ti-lock"></i>
                        <?php endif; ?>
                      </td>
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

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/employee/index.blade.php ENDPATH**/ ?>