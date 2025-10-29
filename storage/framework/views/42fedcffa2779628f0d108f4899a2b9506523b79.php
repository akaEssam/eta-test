

<?php $__env->startSection('page-title'); ?>
  <?php echo e(__('Invoices System')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
  <li class="breadcrumb-item"><?php echo e(__('Invoices System')); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('action-btn'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="card">
    <div class="card-body">
      <form>
        <div class="row g-2">
          <div class="col-3">
            <label class="form-label" for="date_from"><?php echo e(__('From Date')); ?></label>
            <input class="form-control" name="date_from" type="date" value="<?php echo e(request()->query('date_from')); ?>">
          </div>

          <div class="col-3">
            <label class="form-label" for="date_to"><?php echo e(__('To Date')); ?></label>
            <input class="form-control" name="date_to" type="date" value="<?php echo e(request()->query('date_to')); ?>">
          </div>

          <div class="col-3 d-flex align-items-end">
            <button class="btn btn-primary" type="submit"><?php echo e(__('Search')); ?></button>
            <?php if(request()->anyFilled(['date_from', 'date_to', 'date_on', 'branch'])): ?>
              <a class="btn btn-danger" href="<?php echo e(route('viewBranchInvoice.show', $branchId)); ?>"><?php echo e(__('Reset')); ?></a>
            <?php endif; ?>
          </div>
        </div>
      </form>
    </div>
  </div>

  <div class="row mt-1">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th><?php echo e(__('Invoice Number')); ?></th>
                  <th><?php echo e(__('Date')); ?></th>
                  <th><?php echo e(__('Service')); ?></th>
                  <th><?php echo e(__('Client')); ?></th>
                  <th><?php echo e(__('Total')); ?></th>
                  <th><?php echo e(__('Submission Id')); ?></th>
                  <th><?php echo e(__('Internal Id')); ?></th>
                  <th><?php echo e(__('Status')); ?></th>
                  

                  
                  

                  

                  
                  <th><?php echo e(__('Action')); ?></th>
                </tr>
              </thead>
              <tbody class="font-style">
                <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>
                    <td><?php echo e($invoice->invoice_number); ?></td>
                    <td><?php echo e(\Carbon\Carbon::parse($invoice->invoice_date)->format('Y-m-d H:i:s')); ?></td>
                    <td><?php echo e($invoice->service); ?></td>
                    <td><?php echo e($invoice->user_name); ?></td>
                    <td><?php echo e($invoice->invoice_total); ?></td>
                    <td><?php echo e($invoice->submission_id ?? '-'); ?></td>
                    <td><?php echo e($invoice->internal_id ?? '-'); ?></td>
                    <td>
                      <?php if($invoice->status == 0): ?>
                        <?php echo e(__('Pending')); ?>

                      <?php else: ?>
                        <?php echo e(__('confirmed')); ?>

                      <?php endif; ?>
                    </td>
                    

                    
                    

                    

                    

                    <td class="Action">
                      <div class="action-btn bg-primary ms-2">
                        <a class="mx-3 btn btn-sm align-items-center" data-original-title="<?php echo e(__('Show')); ?>"
                          data-title="<?php echo e(__('Show Invoice')); ?>"
                          href="<?php echo e(route('viewBranchInvoice.showSingleInvoice', ['invoiceId' => $invoice->id, 'branchId' => $branchId])); ?>"
                          title="<?php echo e(__('Show')); ?>">
                          <i class="ti ti-eye text-white"></i>
                        </a>
                      </div>

                      <?php if($invoice->status == 0): ?>
                        <div class="action-btn bg-success ms-2">
                          <a class="mx-3 btn btn-sm align-items-center" data-original-title="<?php echo e(__('Confirm')); ?>"
                            data-title="<?php echo e(__('Confirm')); ?>" href="<?php echo e(route('invoices-system.confirm', $invoice->id)); ?>"
                            title="<?php echo e(__('Confirm')); ?>">
                            <i class="ti ti-check text-white"></i>
                          </a>
                        </div>
                      <?php else: ?>
                        <div class="action-btn bg-primary ms-2">
                          <a aria-label="<?php echo e(__('Send invoice')); ?>" class="mx-3 btn btn-sm btn-success align-items-center"
                            data-original-title="<?php echo e(__('Send')); ?>" data-title="<?php echo e(__('Send Invoice')); ?>"
                            href="<?php echo e(route('viewBranchInvoice.send', ['invoiceId' => $invoice->id])); ?>"
                            title="<?php echo e(__('Send to ETA')); ?>">
                            <i class="ti ti-send text-white"></i>
                          </a>
                        </div>
                      <?php endif; ?>

                    </td>
                  </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </tbody>
            </table>
          </div>
          <div class="mt-3 d-flex justify-content-end">
            <?php echo e($data->links()); ?>

          </div>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/invoice-systems/branch-invoices.blade.php ENDPATH**/ ?>