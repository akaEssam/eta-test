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

          <div class="col-3">
            <label class="form-label" for="branch"><?php echo e(__('Branch')); ?></label>
            <select class="form-control" id="branch" name="branch">
              <option disabled selected><?php echo e(__('Please Select')); ?></option>
              <?php $__currentLoopData = Utility::getBranches(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option <?php echo e(request()->query('branch') == $branch->id ? 'selected' : ''); ?> value="<?php echo e($branch->id); ?>">
                  <?php echo e($branch->name); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>

          <div class="col-3 d-flex align-items-end">
            <button class="btn btn-primary me-2" type="submit"><?php echo e(__('Search')); ?></button>
            <?php if(request()->anyFilled(['date_from', 'date_to', 'branch'])): ?>
              <a class="btn btn-danger" href="<?php echo e(route('invoices-system.index')); ?>"><?php echo e(__('Reset')); ?></a>
            <?php endif; ?>
          </div>
        </div>
      </form>
    </div>
  </div>

  
  <div class="mt-3" id="bulkActionBar" style="display: none;">
    <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded border">
      <span><strong id="selectedCount">0</strong> <?php echo e(__('invoices selected')); ?></span>
      <div>
        <form id="bulkSendForm" action="<?php echo e(route('invoices-system.bulk-send', ['main_type' => $mainType])); ?>" method="POST">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="invoice_ids" id="selectedInvoices">
          <button type="submit" class="btn btn-success"><?php echo e(__('Send to ETA')); ?></button>
          <button type="button" id="cancelSelection" class="btn btn-secondary"><?php echo e(__('Cancel')); ?></button>
        </form>
      </div>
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
                  <th><input type="checkbox" id="selectAll"></th>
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
                    <?php if(!$invoice->submission_id): ?>
                        <td><input type="checkbox" class="invoiceCheckbox" value="<?php echo e($invoice->id); ?>"></td>
                    <?php else: ?>
                        <td></td>
                    <?php endif; ?>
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
                        <?php echo e(__('Confirmed')); ?>

                      <?php endif; ?>
                    </td>
                    <td class="Action d-flex">
                        <div class="action-btn bg-primary ms-2">
                            <a class="mx-3 btn btn-sm align-items-center" data-original-title="<?php echo e(__('Show')); ?>"
                              data-title="<?php echo e(__('Show Invoice')); ?>" href="<?php echo e(route('invoices-system.show', $invoice->id)); ?>"
                              title="<?php echo e(__('Show')); ?>">
                              <i class="ti ti-eye text-white"></i>
                            </a>
                          </div>

                      <?php if($invoice->status == 0): ?>
                        <div class="action-btn bg-success ms-2">
                          <a class="mx-3 btn btn-sm align-items-center"
                            href="<?php echo e(route('invoices-system.confirm', $invoice->id)); ?>">
                            <i class="ti ti-check text-white"></i>
                          </a>
                        </div>
                      <?php elseif(!$invoice->submission_id): ?>
                        <div class="action-btn bg-primary ms-2">
                          <a class="mx-3 btn btn-sm btn-success align-items-center"
                            href="<?php echo e(route('viewBranchInvoice.send', ['invoiceId' => $invoice->id , 'main_type' => $mainType])); ?>">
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
  $(document).ready(function () {
    console.log("✅ jQuery loaded and script running");

    const $selectAll = $('#selectAll');
    const $checkboxes = $('.invoiceCheckbox');
    const $bulkBar = $('#bulkActionBar');
    const $selectedCount = $('#selectedCount');
    const $selectedInvoicesInput = $('#selectedInvoices');
    const $cancelBtn = $('#cancelSelection');

    function updateSelection() {
      const selected = $checkboxes.filter(':checked').map(function () {
        return $(this).val();
      }).get();

      $selectedCount.text(selected.length);
      $selectedInvoicesInput.val(selected.join(','));
      $bulkBar.toggle(selected.length > 0);
    }

    $selectAll.on('change', function () {
      $checkboxes.prop('checked', this.checked);
      updateSelection();
    });

    $checkboxes.on('change', updateSelection);

    $cancelBtn.on('click', function () {
      $checkboxes.prop('checked', false);
      $selectAll.prop('checked', false);
      updateSelection();
    });
  });
</script>
  <?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/accounting/resources/views/invoice-systems/index.blade.php ENDPATH**/ ?>