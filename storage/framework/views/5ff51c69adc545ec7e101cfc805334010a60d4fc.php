
<?php $__env->startSection('page-title'); ?>
  <?php echo e(__('Manage Invoice Types')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
  <li class="breadcrumb-item"><?php echo e(__('Invoice Types')); ?></li>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('action-btn'); ?>
  <div class="float-end">
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create invoice types')): ?>
      <a class="btn btn-sm btn-primary" data-ajax-popup="true" data-bs-toggle="tooltip"
        data-title="<?php echo e(__('Create Invoice Type')); ?>" data-url="<?php echo e(route('invoice-types.create')); ?>" href="#"
        title="<?php echo e(__('Create')); ?>">
        <i class="ti ti-plus"></i>
      </a>
    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="row">
    <div class="col-3">
      
    </div>
    <div class="col-12">
      <div class="card">
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>
                  <th> <?php echo e(__('Name')); ?></th>
                  <th> <?php echo e(__('From Account')); ?></th>
                  <th> <?php echo e(__('To Account')); ?></th>
                  <th width="10%"> <?php echo e(__('Action')); ?></th>
                </tr>
              </thead>

              <tbody>
                <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr class="font-style">
                    <td><?php echo e($type->name); ?></td>
                    <td><?php echo e($type->fromAccount?->name ?? ''); ?></td>
                    <td><?php echo e($type->toAccount?->name ?? ''); ?></td>

                    <td class="Action">
                      <span>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit invoice types')): ?>
                          <div class="action-btn bg-primary ms-2">
                            <a class="mx-3 btn btn-sm align-items-center" data-ajax-popup="true" data-bs-toggle="tooltip"
                              data-original-title="<?php echo e(__('Edit')); ?>" data-title="<?php echo e(__('Edit Invoice Types')); ?>"
                              data-url="<?php echo e(route('invoice-types.edit', $type->id)); ?>" href="#"
                              title="<?php echo e(__('Edit')); ?>">
                              <i class="ti ti-pencil text-white"></i>
                            </a>
                          </div>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete invoice types')): ?>
                          <div class="action-btn bg-danger ms-2">
                            <?php echo Form::open([
                                'method' => 'DELETE',
                                'route' => ['invoice-types.destroy', $type->id],
                                'id' => 'delete-form-' . $type->id,
                            ]); ?>

                            <a class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip"
                              data-confirm-yes="document.getElementById('delete-form-<?php echo e($type->id); ?>').submit();"
                              data-confirm="<?php echo e(__('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?')); ?>"
                              data-original-title="<?php echo e(__('Delete')); ?>" href="#" title="<?php echo e(__('Delete')); ?>">
                              <i class="ti ti-trash text-white"></i>
                            </a>
                            <?php echo Form::close(); ?>

                          </div>
                        <?php endif; ?>
                      </span>
                    </td>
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

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/invoice-types/index.blade.php ENDPATH**/ ?>