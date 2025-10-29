

<?php $__env->startSection('page-title'); ?>
  <?php echo e(__('Manage Vacation')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
  <li class="breadcrumb-item"><?php echo e(__('Vacation')); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('action-btn'); ?>
  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create employees Vacations')): ?>
    <div class="float-end">
      
      
      

      
    </div>
  <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create Vacation')): ?>
    <div class="row">
      <div class="col-sm-12">
        <div class=" mt-2 " id="multiCollapseExample1">
          <div class="card">
            <div class="card-body">
              <?php echo e(Form::open(['route' => ['Vacation.calender'], 'method' => 'get', 'id' => 'Vacation_filter'])); ?>

              <div class="row align-items-center justify-content-end">
                <div class="col-xl-10">
                  <div class="row">

                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                      <div class="btn-box">
                      </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                      <div class="btn-box">
                      </div>
                    </div>

                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                      <div class="btn-box">
                        <?php echo e(Form::label('start_date', __('Start Date'), ['class' => 'form-label'])); ?>

                        <?php echo e(Form::date('start_date', isset($_GET['start_date']) ? $_GET['start_date'] : '', ['class' => 'month-btn form-control'])); ?>

                      </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                      <div class="btn-box">
                        <?php echo e(Form::label('end_date', __('End Date'), ['class' => 'form-label'])); ?>

                        <?php echo e(Form::date('end_date', isset($_GET['end_date']) ? $_GET['end_date'] : '', ['class' => 'month-btn form-control '])); ?>

                      </div>
                    </div>

                  </div>
                </div>
                <div class="col-auto">
                  <div class="row">
                    <div class="col-auto mt-4">

                      <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip" data-original-title="<?php echo e(__('apply')); ?>"
                        href="#" onclick="document.getElementById('Vacation_filter').submit(); return false;"
                        title="<?php echo e(__('Apply')); ?>">
                        <span class="btn-inner--icon"><i class="ti ti-search"></i></span>
                      </a>

                      <a class="btn btn-sm btn-danger " data-bs-toggle="tooltip" data-original-title="<?php echo e(__('Reset')); ?>"
                        href="<?php echo e(route('Vacation.calender')); ?>" title="<?php echo e(__('Reset')); ?>">
                        <span class="btn-inner--icon"><i class="ti ti-trash-off text-white-off "></i></span>
                      </a>

                    </div>

                  </div>
                </div>
              </div>
            </div>
            <?php echo e(Form::close()); ?>

          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <div class="row mt-1">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>

                  <th><?php echo e(__('Occasion')); ?></th>
                  <th><?php echo e(__('Start Date')); ?></th>
                  <th><?php echo e(__('End Date')); ?></th>
                  <th><?php echo e(__('Request Owner')); ?></th>
                  <th><?php echo e(__('Request Status')); ?></th>
                  <th><?php echo e(__('Approved By')); ?></th>
                  <?php if(Gate::check('accept employees Vacations')): ?>
                    <th><?php echo e(__('Change Vacations Status')); ?></th>
                  <?php endif; ?>
                  <?php if(Gate::check('edit employees Vacations') || Gate::check('delete employees Vacations')): ?>
                    <th><?php echo e(__('Action')); ?></th>
                  <?php endif; ?>
                </tr>
              </thead>
              <tbody class="font-style">
                <?php $__currentLoopData = $Vacations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Vacation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>

                    <td><?php echo e($Vacation->occasion); ?></td>
                    <td><?php echo e(\Auth::user()->dateFormat($Vacation->date)); ?></td>
                    <td><?php echo e(\Auth::user()->dateFormat($Vacation->end_date)); ?></td>
                    <td><?php echo e($Vacation->creator->name); ?></td>
                    <td>
                      <?php
                        if ($Vacation->approved_by > 0) {
                            echo $Vacation->status == 0 ? __('Declined') : __('Approved');
                        } else {
                            echo __('Pending');
                        }
                      ?>

                    </td>
                    <td><?php echo e($Vacation->approved->name); ?></td>

                    <?php if(Gate::check('accept employees Vacations')): ?>
                      <td class="Action">
                        <span>
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('accept employees Vacations')): ?>
                            <?php if($Vacation->acceptVacation): ?>
                              <div class="action-btn bg-primary ms-2">

                                <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                                  data-original-title="<?php echo e(__('Change Status')); ?>" data-title="<?php echo e(__('Accept Vacation')); ?>"
                                  href="<?php echo e(route('vacationAccept', $Vacation->id)); ?>" title="<?php echo e(__('Change Status')); ?>">
                                  <i class="ti ti-pencil text-white"></i>
                                </a>

                              </div>
                            <?php endif; ?>
                          <?php endif; ?>
                        </span>
                      </td>
                    <?php endif; ?>

                    <?php if(Gate::check('edit employees Vacations') || Gate::check('delete employees Vacations')): ?>
                      <td class="Action">
                        <span>

                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit employees Vacations')): ?>
                            <div class="action-btn bg-primary ms-2">

                              <a class="mx-3 btn btn-sm align-items-center" data-ajax-popup="true" data-bs-toggle="tooltip"
                                data-original-title="<?php echo e(__('Edit')); ?>" data-title="<?php echo e(__('Edit Vacation')); ?>"
                                data-url="<?php echo e(route('vacation.edit', $Vacation->id)); ?>" href="#"
                                title="<?php echo e(__('Edit')); ?>">
                                <i class="ti ti-pencil text-white"></i>
                              </a>
                            </div>
                          <?php endif; ?>

                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete employees Vacations')): ?>
                            <?php if(auth()->user()->type == 'Hr manager' && $Vacation->approved_by > 0): ?>
                              <div class="action-btn bg-danger ms-2">

                                <?php echo Form::open([
                                    'method' => 'DELETE',
                                    'route' => ['vacation.destroy', $Vacation->id],
                                    'id' => 'delete-form-' . $Vacation->id,
                                ]); ?>


                                <a class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip"
                                  data-confirm-yes="document.getElementById('delete-form-<?php echo e($Vacation->id); ?>').submit();"
                                  data-confirm="<?php echo e(__('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?')); ?>"
                                  data-original-title="<?php echo e(__('Delete')); ?>" href="#" title="<?php echo e(__('Delete')); ?>">
                                  <i class="ti ti-trash text-white"></i>
                                </a>
                                <?php echo Form::close(); ?>

                              </div>
                            <?php elseif(auth()->user()->type != 'Hr manager'): ?>
                              <div class="action-btn bg-danger ms-2">

                                <?php echo Form::open([
                                    'method' => 'DELETE',
                                    'route' => ['vacation.destroy', $Vacation->id],
                                    'id' => 'delete-form-' . $Vacation->id,
                                ]); ?>


                                <a class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip"
                                  data-confirm-yes="document.getElementById('delete-form-<?php echo e($Vacation->id); ?>').submit();"
                                  data-confirm="<?php echo e(__('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?')); ?>"
                                  data-original-title="<?php echo e(__('Delete')); ?>" href="#" title="<?php echo e(__('Delete')); ?>">
                                  <i class="ti ti-trash text-white"></i>
                                </a>
                                <?php echo Form::close(); ?>

                              </div>
                            <?php endif; ?>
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

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/vacation/index.blade.php ENDPATH**/ ?>