

<?php $__env->startSection('page-title'); ?>
  <?php echo e(__('Manage General Vacations')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
  <li class="breadcrumb-item"><?php echo e(__('General Vacations')); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('action-btn'); ?>
  

  <div class="float-end">
    
    
    

    <a class="btn btn-sm btn-primary" data-ajax-popup="true" data-bs-toggle="tooltip" data-size="lg"
      data-title="<?php echo e(__('Create New General Vacation')); ?>" data-url="<?php echo e(route('vacationGeneral.create')); ?>" href="#"
      title="<?php echo e(__('Create')); ?>">
      <i class="ti ti-plus"></i>
    </a>
  </div>
  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="row mt-1">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>

                  <th><?php echo e(__('Title')); ?></th>
                  <th><?php echo e(__('Created By')); ?></th>
                  <th><?php echo e(__('# Days')); ?></th>

                  <?php if(Gate::check('edit employees Vacations General') || Gate::check('delete employees Vacations General') || true): ?>
                    <th><?php echo e(__('Action')); ?></th>
                  <?php endif; ?>
                </tr>
              </thead>
              <tbody class="font-style">
                <?php $__currentLoopData = $VacationGeneral; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>

                    <td><?php echo e(ucfirst($item->title)); ?></td>
                    <td><?php echo e($item->creator?->name ? ucfirst($item->creator->name) : ''); ?></td>
                    <td><?php echo e($item->days); ?></td>

                    <?php if(Gate::check('edit employees Vacations Types') || Gate::check('delete employees Vacations Types') || true): ?>
                      <td class="Action">
                        <span>

                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit employees Vacations')): ?>
                            <div class="action-btn bg-primary ms-2">

                              <a class="mx-3 btn btn-sm align-items-center" data-ajax-popup="true" data-bs-toggle="tooltip"
                                data-original-title="<?php echo e(__('Edit')); ?>" data-title="<?php echo e(__('Edit General Vacation')); ?>"
                                data-url="<?php echo e(route('vacationGeneral.edit', $item->id)); ?>" href="#"
                                title="<?php echo e(__('Edit')); ?>">
                                <i class="ti ti-pencil text-white"></i>
                              </a>
                            </div>
                          <?php endif; ?>
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete employees Vacations')): ?>
                            <div class="action-btn bg-danger ms-2">

                              <?php echo Form::open([
                                  'method' => 'DELETE',
                                  'route' => ['vacationGeneral.destroy', $item->id],
                                  'id' => 'delete-form-' . $item->id,
                              ]); ?>


                              <a class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip"
                                data-confirm-yes="document.getElementById('delete-form-<?php echo e($item->id); ?>').submit();"
                                data-confirm="<?php echo e(__('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?')); ?>"
                                data-original-title="<?php echo e(__('Delete')); ?>" href="#" title="<?php echo e(__('Delete')); ?>">
                                <i class="ti ti-trash text-white"></i>
                              </a>
                              <?php echo Form::close(); ?>

                            </div>
                          <?php endif; ?>
                        </span>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/vacationGeneral/index.blade.php ENDPATH**/ ?>