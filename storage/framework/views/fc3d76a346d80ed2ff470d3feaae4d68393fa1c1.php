
<?php $__env->startSection('page-title'); ?>
  <?php echo e(__('Manage Invoices')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startPush('script-page'); ?>
  <script>
    function copyToClipboard(element) {

      var copyText = element.id;
      document.addEventListener('copy', function(e) {
        e.clipboardData.setData('text/plain', copyText);
        e.preventDefault();
      }, true);

      document.execCommand('copy');
      show_toastr('success', "<?php echo e(__('Url copied to clipboard')); ?>", 'success');
    }
  </script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
  <li class="breadcrumb-item"><?php echo e(__('Invoice')); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('action-btn'); ?>
  <div class="float-end">

    <!-- Button trigger modal -->
    <button class="btn btn-primary btn-sm" data-bs-target="#etaInvoiceImport" data-bs-toggle="modal" type="button">
      <?php echo e(__('Invoices Import')); ?>

    </button>

    <!-- Modal -->
    <div aria-hidden="true" aria-labelledby="etaInvoiceImportLabel" class="modal fade" id="etaInvoiceImport" tabindex="-1">
      <div class="modal-dialog">
        <form action="<?php echo e(route('etaInvoiceImport')); ?>" enctype="multipart/form-data" method="POST">
          <?php echo csrf_field(); ?>
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="etaInvoiceImportLabel"><?php echo e(__('Invoices Import')); ?></h1>
              <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-12 mb-2">
                  <a class="btn btn-sm btn-primary" data-ajax-popup="false" data-size="lg"
                    data-title="<?php echo e(__('Import Sample')); ?>" download
                    href="<?php echo e(Storage::url('uploads/sample/invoice-one-import.xlsx')); ?>"
                    title="<?php echo e(__('Import')); ?>"><?php echo app('translator')->get('Import Sample'); ?>
                    <i class="ti ti-plus"></i>
                  </a>
                </div>
                <div class="col-12 mb-2">
                  <label class="form-label" for="invoiceOneImport"><?php echo e(__('File')); ?></label>
                  <input class="form-control" id="invoiceOneImport" name="file" required type="file">
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <?php echo e(Form::label('category_id', __('Category'), ['class' => 'form-label'])); ?>

                    <?php echo e(Form::select('category_id', $category, null, ['class' => 'form-control select', 'required' => 'required'])); ?>

                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <?php echo e(Form::label('branch_id', __('Branch'), ['class' => 'form-label'])); ?>

                    <?php echo e(Form::select('branch_id', $branches, null, ['class' => 'form-control select', 'required' => 'required'])); ?>

                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button class="btn btn-sm btn-secondary" data-bs-dismiss="modal"
                type="button"><?php echo e(__('Close')); ?></button>
              <button class="btn btn-sm btn-primary" type="submit"><?php echo e(__('Upload')); ?></button>
            </div>
          </div>
        </form>
      </div>
    </div>

  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body table-border-style">
          <h5></h5>
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th> <?php echo e(__('Invoice')); ?></th>
                  <?php if(!\Auth::guard('customer')->check()): ?>
                    <th><?php echo e(__('Customer')); ?></th>
                  <?php endif; ?>
                  <th><?php echo e(__('Issue Date')); ?></th>
                  <th><?php echo e(__('Due Date')); ?></th>
                  <th><?php echo e(__('Due Amount')); ?></th>
                  <th><?php echo e(__('Status')); ?></th>
                  <?php if(Gate::check('edit invoice') || Gate::check('delete invoice') || Gate::check('show invoice')): ?>
                    <th><?php echo e(__('Action')); ?></th>
                  <?php endif; ?>
                </tr>
              </thead>

              <tbody>
                <?php $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>
                    <td class="Id">
                      <a class="btn btn-outline-primary"
                        href="#"><?php echo e(AUth::user()->invoiceNumberFormat($invoice->invoice_id)); ?></a>
                    </td>
                    <td> <?php echo e(!empty($invoice->customer) ? $invoice->customer->name : ''); ?> </td>
                    <td><?php echo e(Auth::user()->dateFormat($invoice->issue_date)); ?></td>
                    <td>
                      <?php if($invoice->due_date < date('Y-m-d')): ?>
                        <p class="text-danger">
                          <?php echo e(\Auth::user()->dateFormat($invoice->due_date)); ?></p>
                      <?php else: ?>
                        <?php echo e(\Auth::user()->dateFormat($invoice->due_date)); ?>

                      <?php endif; ?>
                    </td>
                    <td><?php echo e(\Auth::user()->priceFormat($invoice->getDue())); ?></td>
                    <td>
                      <?php if($invoice->status == 0): ?>
                        <span
                          class="status_badge badge bg-secondary p-2 px-3 rounded"><?php echo e(__(\App\Models\Invoice::$statues[$invoice->status])); ?></span>
                      <?php elseif($invoice->status == 1): ?>
                        <span
                          class="status_badge badge bg-warning p-2 px-3 rounded"><?php echo e(__(\App\Models\Invoice::$statues[$invoice->status])); ?></span>
                      <?php elseif($invoice->status == 2): ?>
                        <span
                          class="status_badge badge bg-danger p-2 px-3 rounded"><?php echo e(__(\App\Models\Invoice::$statues[$invoice->status])); ?></span>
                      <?php elseif($invoice->status == 3): ?>
                        <span
                          class="status_badge badge bg-info p-2 px-3 rounded"><?php echo e(__(\App\Models\Invoice::$statues[$invoice->status])); ?></span>
                      <?php elseif($invoice->status == 4): ?>
                        <span
                          class="status_badge badge bg-primary p-2 px-3 rounded"><?php echo e(__(\App\Models\Invoice::$statues[$invoice->status])); ?></span>
                      <?php endif; ?>
                    </td>

                    <?php if(Gate::check('edit invoice') || Gate::check('delete invoice') || Gate::check('show invoice')): ?>
                      <td class="Action">
                        <span>
                          <?php $invoiceID= Crypt::encrypt($invoice->id); ?>

                          
                        </span>
                      </td>
                    <?php endif; ?>
                  </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </tbody>
            </table>
          </div>
          <div class="mt-3">
            <?php echo e($invoices->links()); ?>

          </div>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/eta-invoices/index.blade.php ENDPATH**/ ?>