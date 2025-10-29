

<?php $__env->startSection('page-title'); ?>
  <?php echo e(__('Manage Vacations Types')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
  <li class="breadcrumb-item"><?php echo e(__('VacationTypes')); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('action-btn'); ?>
  

  <div class="float-end">
    
    
    



    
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
                  <th><?php echo e(__('Icon')); ?></th>

                  <?php if(Gate::check('edit employees Vacations') || Gate::check('delete employees Vacations')): ?>
                    
                  <?php endif; ?>
                </tr>
              </thead>
              <tbody class="font-style">
                <?php $__currentLoopData = $VacationsTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>

                    <td><?php echo e(ucfirst($Type->title)); ?></td>
                    <td><?php echo e(ucfirst($Type->creator->name)); ?></td>
                    <td><img src="<?php echo e(url('storage/uploads/VacationsTypes/' . $Type->icon)); ?>" alt="vacationTypeIcon"
                        title="icon" /></td>

                    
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

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/vacationTypes/index.blade.php ENDPATH**/ ?>