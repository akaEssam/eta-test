
<?php $__env->startSection('page-title'); ?>
  <?php echo e(__('Manage Journal Entry')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
  <li class="breadcrumb-item"><?php echo e(__('Journal Entry')); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('action-btn'); ?>
  <div class="float-end">
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create journal entry')): ?>
      <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip" data-title="<?php echo e(__('Create New Journal')); ?>"
        href="<?php echo e(route('journal-entry.create', ['main_type' => request()->query('main_type', 1)])); ?>"
        title="<?php echo e(__('Create')); ?>">
        <i class="ti ti-plus"></i>
      </a>
    <?php endif; ?>

    <a class="btn btn-sm btn-primary" href="<?php echo e(route('exportJournalsBalance')); ?>" title="<?php echo e(__('Export')); ?>">
      <svg class="icon icon-tabler icon-tabler-arrow-big-down-line" fill="none" height="24" stroke-linecap="round"
        stroke-linejoin="round" stroke-width="2" stroke="currentColor" viewBox="0 0 24 24" width="24"
        xmlns="http://www.w3.org/2000/svg">
        <path d="M0 0h24v24H0z" fill="none" stroke="none"></path>
        <path
          d="M15 12h3.586a1 1 0 0 1 .707 1.707l-6.586 6.586a1 1 0 0 1 -1.414 0l-6.586 -6.586a1 1 0 0 1 .707 -1.707h3.586v-6h6v6z">
        </path>
        <path d="M15 3h-6"></path>
      </svg>
    </a>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="row">
    <div class="col-xl-12">
      <div class="card">
        <div class="card-body table-border-style">
          <div>
            
          </div>
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>
                  <th> <?php echo e(__('Journal ID')); ?></th>
                  <th> <?php echo e(__('Journal Type')); ?></th>
                  <th> <?php echo e(__('Date')); ?></th>
                  <th> <?php echo e(__('Amount')); ?></th>
                  <th> <?php echo e(__('Description')); ?></th>
                  <th> <?php echo e(__('Company')); ?></th>
                  <th> <?php echo e(__('Status')); ?></th>
                  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit journal entry')): ?>
                    <th> <?php echo e(__('Change Status')); ?></th>
                  <?php endif; ?>
                  <th width="10%"> <?php echo e(__('Action')); ?></th>
                </tr>
              </thead>
              <tbody>
                <?php $__currentLoopData = $journalEntries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $journalEntry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>
                    <td class="Id">
                      <a class="btn btn-outline-primary"
                        href="<?php echo e(route('journal-entry.show', [
                            'main_type' => request()->query('main_type', 1),
                            'journal_entry' => $journalEntry->id,
                        ])); ?>"><?php echo e(AUth::user()->journalNumberFormat($journalEntry->journal_id, \Carbon\Carbon::parse($journalEntry->date)->format('Y'))); ?></a>
                    </td>
                    <td><?php echo e(Auth::user()->dateFormat($journalEntry->date)); ?></td>
                    <td>
                      <?php switch($journalEntry->journal_type):
                        case (1): ?>
                          قيد يومية
                        <?php break; ?>

                        <?php case (2): ?>
                          معاملات بنكية
                        <?php break; ?>

                        <?php case (3): ?>
                          قيد ايرادات
                        <?php break; ?>

                        <?php case (1): ?>
                          قيد مصروفات
                        <?php break; ?>

                        <?php default: ?>
                          قيد مصروفات
                        <?php break; ?>
                      <?php endswitch; ?>
                    </td>
                    <td>
                      <?php echo e(\Auth::user()->priceFormat($journalEntry->totalCredit())); ?>

                    </td>
                    <td><?php echo e(!empty($journalEntry->description) ? $journalEntry->description : '-'); ?></td>
                    <td><?php echo e($journalEntry->company->name_en ?? ''); ?></td>
                    <td><?php  echo ($journalEntry->status == 0)?__('pending'):($journalEntry->status == 2 ? __('confirmed'):__('approved'))?> </td>

                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit journal entry')): ?>
                      <?php if($journalEntry->status == 0): ?>
                        <td>
                          <div class="action-btn bg-success ms-2">
                            <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                              data-original-title="<?php echo e(__('Approve')); ?>" data-title="<?php echo e(__('Approve Journal')); ?>"
                              href="<?php echo e(route('journal-entry.approve', [
                                  'main_type' => request()->query('main_type', 1),
                                  'id' => $journalEntry->id,
                              ])); ?>"
                              title="<?php echo e(__('Approve Journal')); ?>">
                              <i class="ti ti-pencil text-white"></i>
                            </a>
                          </div>

                        </td>
                      <?php elseif($journalEntry->status == 1): ?>
                        <td>
                          <div class="action-btn bg-success ms-2">
                            <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                              data-original-title="<?php echo e(__('Confirm')); ?>" data-title="<?php echo e(__('Confirm Journal')); ?>"
                              href="<?php echo e(route('journal-entry.confirm', [
                                  'main_type' => request()->query('main_type', 1),
                                  'id' => $journalEntry->id,
                              ])); ?>"
                              title="<?php echo e(__('Confirm Journal')); ?>">
                              <i class="ti ti-check text-white"></i>
                            </a>
                          </div>

                        </td>
                      <?php else: ?>
                        <td></td>
                      <?php endif; ?>
                    <?php endif; ?>
                    <td>
                      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit journal entry')): ?>
                        <div class="action-btn bg-primary ms-2">
                          <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                            data-original-title="<?php echo e(__('Edit')); ?>" data-title="<?php echo e(__('Edit Journal')); ?>"
                            href="<?php echo e(route('journal-entry.edit', [
                                'main_type' => request()->query('main_type', 1),
                                'journal_entry' => $journalEntry->id,
                            ])); ?>"
                            title="<?php echo e(__('Edit')); ?>">
                            <i class="ti ti-pencil text-white"></i>
                          </a>
                        </div>
                      <?php endif; ?>
                      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete journal entry')): ?>
                        <div class="action-btn bg-danger ms-2">
                          <?php echo Form::open([
                              'method' => 'DELETE',
                              'route' => [
                                  'journal-entry.destroy',
                                  [
                                      'main_type' => request()->query('main_type', 1),
                                      'journal_entry' => $journalEntry->id,
                                  ],
                              ],
                              'id' => 'delete-form-' . $journalEntry->id,
                          ]); ?>


                          <a class="mx-3 btn btn-sm align-items-center bs-pass-para" data-bs-toggle="tooltip"
                            data-confirm-yes="document.getElementById('delete-form-<?php echo e($journalEntry->id); ?>').submit();"
                            data-confirm="<?php echo e(__('Are You Sure?') . '|' . __('This action can not be undone. Do you want to continue?')); ?>"
                            data-original-title="<?php echo e(__('Delete')); ?>" href="#" title="<?php echo e(__('Delete')); ?>">
                            <i class="ti ti-trash text-white"></i>
                          </a>
                          <?php echo Form::close(); ?>

                        </div>
                      <?php endif; ?>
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

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/journalEntry/index.blade.php ENDPATH**/ ?>