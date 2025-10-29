
<?php $__env->startSection('page-title'); ?>
  <?php echo e(__('Manage Invoices')); ?> -
  <?php echo e(request()->filled('customer_type') && request()->query('customer_type') == 2 ? 'شركات' : 'افراد'); ?>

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
    
    
    

    <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip" href="<?php echo e(route('invoice.export')); ?>"
      title="<?php echo e(__('Export')); ?>">
      <i class="ti ti-file-export"></i>
    </a>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create invoice')): ?>
      <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip"
        href="<?php echo e(route('invoice.create', ['cid' => 0, 'main_type' => request()->query('main_type', 1)])); ?>"
        title="<?php echo e(__('Create')); ?>">
        <i class="ti ti-plus"></i>
      </a>

      <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip"
        href="<?php echo e(route('invoice.create', ['cid' => 0, 'customer_type' => 'vendor', 'main_type' => request()->query('main_type', 1)])); ?>"
        title="<?php echo e(__('Create')); ?>">
        اضافة فاتورة لمورد
      </a>

      <!-- Button trigger modal -->
      <button class="btn btn-primary btn-sm" data-bs-target="#invoiceOneImport" data-bs-toggle="modal" type="button">
        نموذج 1
      </button>

      <!-- Modal -->
      <div aria-hidden="true" aria-labelledby="invoiceOneImportLabel" class="modal fade" id="invoiceOneImport"
        tabindex="-1">
        <div class="modal-dialog">
          <form action="<?php echo e(route('invoiceOneImport')); ?>" enctype="multipart/form-data" method="POST">
            <?php echo csrf_field(); ?>
            <div class="modal-content">
              <div class="modal-header">
                <h1 class="modal-title fs-5" id="invoiceOneImportLabel"><?php echo e(__('Invoices Import')); ?></h1>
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

      <!-- Button trigger modal -->
      <button class="btn btn-primary btn-sm" data-bs-target="#invoiceTwoImport" data-bs-toggle="modal" type="button">
        نموذج 2
      </button>

      <!-- Modal -->
      <div aria-hidden="true" aria-labelledby="invoiceTwoImportLabel" class="modal fade" id="invoiceTwoImport"
        tabindex="-1">
        <div class="modal-dialog">
          <form action="<?php echo e(route('invoiceTwoImport')); ?>" enctype="multipart/form-data" method="POST">
            <?php echo csrf_field(); ?>
            <div class="modal-content">
              <div class="modal-header">
                <h1 class="modal-title fs-5" id="invoiceTwoImportLabel"><?php echo e(__('Invoices Import')); ?></h1>
                <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="col-12 mb-2">
                    <a class="btn btn-sm btn-primary" download
                      href="<?php echo e(Storage::url('uploads/sample/invoice-two-sample.xlsx')); ?>"><?php echo e(__('Import Sample')); ?></a>
                  </div>
                  <div class="col-12 mb-2">
                    <label class="form-label" for="invoiceTwoImportFile"><?php echo e(__('File')); ?></label>
                    <input class="form-control" id="invoiceTwoImportFile" name="file" required type="file">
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
    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="row">
    <div class="col-sm-12">
      <div class="mt-2 " id="multiCollapseExample1">
        <div class="card">
          <div class="card-body">
            <?php if(!\Auth::guard('customer')->check()): ?>
              <?php echo e(Form::open(['route' => ['invoice.index'], 'method' => 'GET', 'id' => 'customer_submit'])); ?>

            <?php else: ?>
              <?php echo e(Form::open(['route' => ['customer.invoice'], 'method' => 'GET', 'id' => 'customer_submit'])); ?>

            <?php endif; ?>
            <div class="row d-flex align-items-center justify-content-end">
              <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12 mr-2">
                <div class="btn-box">
                  <?php echo e(Form::label('issue_date', __('Issue Date'), ['class' => 'form-label'])); ?>

                  <?php echo e(Form::date('issue_date', isset($_GET['issue_date']) ? $_GET['issue_date'] : '', ['class' => 'form-control month-btn', 'id' => 'pc-daterangepicker-1'])); ?>


                </div>
              </div>
              <?php if(!\Auth::guard('customer')->check()): ?>
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12 mr-2">
                  <div class="btn-box">
                    <?php echo e(Form::label('customer', __('Customer'), ['class' => 'form-label'])); ?>

                    <?php echo e(Form::select('customer', $customer, isset($_GET['customer']) ? $_GET['customer'] : '', ['class' => 'form-control select'])); ?>

                  </div>
                </div>
              <?php endif; ?>
              <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                <div class="btn-box">
                  <?php echo e(Form::label('status', __('Status'), ['class' => 'form-label'])); ?>

                  <?php echo e(Form::select('status', ['' => __('Select Status')] + $status, isset($_GET['status']) ? $_GET['status'] : '', ['class' => 'form-control select'])); ?>

                </div>
              </div>
              <div class="col-auto float-end ms-2 mt-4">

                <a class="btn btn-sm btn-primary" data-original-title="<?php echo e(__('apply')); ?>" data-toggle="tooltip"
                  href="#" onclick="document.getElementById('customer_submit').submit(); return false;">
                  <span class="btn-inner--icon"><i class="ti ti-search"></i></span>
                </a>

                <?php if(!\Auth::guard('customer')->check()): ?>
                  <a class="btn btn-sm btn-danger" data-original-title="<?php echo e(__('Reset')); ?>" data-toggle="tooltip"
                    href="<?php echo e(route('invoice.index')); ?>">
                    <span class="btn-inner--icon"><i class="ti ti-trash-off text-white-off"></i></span>
                  </a>
                <?php else: ?>
                  <a class="btn btn-sm btn-primary" data-original-title="<?php echo e(__('Reset')); ?>" data-toggle="tooltip"
                    href="<?php echo e(route('customer.index')); ?>">
                    <span class="btn-inner--icon"><i class="ti ti-trash text-white-off"></i></span>
                  </a>
                <?php endif; ?>
              </div>

            </div>
            <?php echo e(Form::close()); ?>

          </div>
        </div>
      </div>
    </div>
  </div>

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
                  <th><?php echo e(__('Branch')); ?></th>
                  
                  <?php if(Gate::check('edit invoice') || Gate::check('delete invoice') || Gate::check('show invoice')): ?>
                    <th><?php echo e(__('Action')); ?></th>
                  <?php endif; ?>
                  
                </tr>
              </thead>

              <tbody>
                <?php $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>
                    <td class="Id">
                      <?php if(\Auth::guard('customer')->check()): ?>
                        <a class="btn btn-outline-primary"
                          href="<?php echo e(route('customer.invoice.show', ['invoice' => \Crypt::encrypt($invoice->id), 'main_type' => request()->query('main_type', 1)])); ?>"><?php echo e(AUth::user()->invoiceNumberFormat($invoice->id)); ?></a>
                      <?php else: ?>
                        <a class="btn btn-outline-primary"
                          href="<?php echo e(route('invoice.show', ['invoice' => \Crypt::encrypt($invoice->id), 'main_type' => request()->query('main_type', 1)])); ?>"><?php echo e(AUth::user()->invoiceNumberFormat($invoice->id)); ?></a>
                      <?php endif; ?>
                    </td>
                    <?php if(!\Auth::guard('customer')->check()): ?>
                      <?php if($invoice->customer_type == 2): ?>
                        <td> <?php echo e(!empty($invoice->vendor) ? $invoice->vendor->name : ''); ?> </td>
                      <?php else: ?>
                        <td> <?php echo e(!empty($invoice->customer) ? $invoice->customer->name : ''); ?> </td>
                      <?php endif; ?>
                    <?php endif; ?>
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
                    <td><?php echo e($invoice->Branchs->name ?? ''); ?></td>
                    

                    <?php if(Gate::check('edit invoice') || Gate::check('delete invoice') || Gate::check('show invoice')): ?>
                      <td class="Action">
                        <span>
                          <?php $invoiceID= Crypt::encrypt($invoice->id); ?>

                          
                          
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('show invoice')): ?>
                            <?php if(\Auth::guard('customer')->check()): ?>
                              <div class="action-btn bg-info ms-2">
                                <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                                  data-original-title="<?php echo e(__('Detail')); ?>"
                                  href="<?php echo e(route('customer.invoice.show', ['invoice' => \Crypt::encrypt($invoice->id), 'main_type' => request()->query('main_type', 1)])); ?>"
                                  title="<?php echo e(__('Show')); ?> ">
                                  <i class="ti ti-eye text-white"></i>
                                </a>
                              </div>
                            <?php else: ?>
                              <div class="action-btn bg-info ms-2">
                                <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                                  data-original-title="<?php echo e(__('Detail')); ?>"
                                  href="<?php echo e(route('invoice.show', ['invoice' => \Crypt::encrypt($invoice->id), 'main_type' => request()->query('main_type', 1)])); ?>"
                                  title="<?php echo e(__('Show')); ?> ">
                                  <i class="ti ti-eye text-white"></i>
                                </a>
                              </div>
                            <?php endif; ?>
                          <?php endif; ?>
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit invoice')): ?>
                            <div class="action-btn bg-primary ms-2">
                              <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                                data-original-title="<?php echo e(__('Edit')); ?>"
                                href="<?php echo e(route('invoice.edit', ['invoice' => \Crypt::encrypt($invoice->id), 'main_type' => request()->query('main_type', 1)])); ?>"
                                title="<?php echo e(__('Edit')); ?> ">
                                <i class="ti ti-pencil text-white"></i>
                              </a>
                            </div>
                          <?php endif; ?>
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete invoice')): ?>
                            <div class="action-btn bg-danger ms-2">
                              <?php echo Form::open([
                                  'method' => 'DELETE',
                                  'route' => ['invoice.destroy', ['invoice' => $invoice->id, 'main_type' => request()->query('main_type', 1)]],
                                  'id' => 'delete-form-' . $invoice->id,
                              ]); ?>

                              <a class="mx-3 btn btn-sm align-items-center bs-pass-para " data-bs-toggle="tooltip"
                                data-confirm-yes="document.getElementById('delete-form-<?php echo e($invoice->id); ?>').submit();"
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
          <div class="mt-3">
            <?php echo e($invoices->links()); ?>

          </div>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/invoice/index.blade.php ENDPATH**/ ?>