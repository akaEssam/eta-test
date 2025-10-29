
<?php
  //   $profile=asset(Storage::url('uploads/avatar/'));
  $profile = \App\Models\Utility::get_file('uploads/avatar');
?>
<?php $__env->startPush('script-page'); ?>
  <script>
    $(document).on('click', '#billing_data', function() {
      $("[name='shipping_name']").val($("[name='billing_name']").val());
      $("[name='shipping_country']").val($("[name='billing_country']").val());
      $("[name='shipping_state']").val($("[name='billing_state']").val());
      $("[name='shipping_city']").val($("[name='billing_city']").val());
      $("[name='shipping_phone']").val($("[name='billing_phone']").val());
      $("[name='shipping_zip']").val($("[name='billing_zip']").val());
      $("[name='shipping_address']").val($("[name='billing_address']").val());
      $("[name='shipping_floor']").val($("[name='billing_floor']").val());
      $("[name='shipping_landmark']").val($("[name='billing_landmark']").val());
      $("[name='shipping_placework']").val($("[name='billing_placework']").val());
      $("[name='shipping_additional_information']").val($("[name='billing_additional_information']").val());
    })
  </script>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('page-title'); ?>
  <?php echo e(__('Manage Customers')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
  <li class="breadcrumb-item"><?php echo e(__('Customer')); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('action-btn'); ?>
  <div class="float-end">
    <a class="btn btn-sm btn-primary" data-ajax-popup="true" data-bs-toggle="tooltip" data-size="md"
      data-title="<?php echo e(__('Import customer CSV file')); ?>" data-url="<?php echo e(route('customer.file.import')); ?>" href="#"
      title="<?php echo e(__('Import')); ?>">
      <i class="ti ti-file-import"></i>
    </a>
    <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip" href="<?php echo e(route('customer.export')); ?>"
      title="<?php echo e(__('Export')); ?>">
      <i class="ti ti-file-export"></i>
    </a>

    <a class="btn btn-sm btn-primary" data-ajax-popup="true" data-bs-toggle="tooltip" data-size="lg"
      data-title="<?php echo e(__('Create Customer')); ?>"
      data-url="<?php echo e(route('customer.create', ['main_type' => request()->query('main_type', 1)])); ?>" href="#"
      title="<?php echo e(__('Create')); ?>">
      <i class="ti ti-plus"></i>
    </a>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body table-border-style
table-border-style">
          <div class="table-responsive">
            <table class="table datatable">
              <thead>
                <tr>
                  <th>#</th>
                  <th> <?php echo e(__('Type')); ?></th>
                  <th> <?php echo e(__('Name')); ?></th>
                  <th> <?php echo e(__('Contact')); ?></th>
                  <th> <?php echo e(__('Email')); ?></th>
                  <th> <?php echo e(__('Balance')); ?></th>
                  <th> <?php echo e(__('Branch')); ?></th>
                  
                  <th><?php echo e(__('Action')); ?></th>
                </tr>
              </thead>
              <tbody>
                <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr class="cust_tr" data-id="<?php echo e($customer['id']); ?>"
                    data-url="<?php echo e(route('customer.show', $customer['id'])); ?>" id="cust_detail">
                    <td class="Id">
                      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('show customer')): ?>
                        <a class="btn btn-outline-primary"
                          href="<?php echo e(route('customer.show', [
                              'customer' => \Crypt::encrypt($customer['id']),
                              'main_type' => request()->query('main_type', 1),
                          ])); ?>">
                          <?php echo e(AUth::user()->customerNumberFormat($customer['customer_id'])); ?>

                        </a>
                      <?php else: ?>
                        <a class="btn btn-outline-primary" href="#">
                          <?php echo e(AUth::user()->customerNumberFormat($customer['customer_id'])); ?>

                        </a>
                      <?php endif; ?>
                    </td>
                    <td class="font-style"><?php echo e($customer['customer_type']); ?></td>
                    <td class="font-style"><?php echo e($customer['name']); ?></td>
                    <td><?php echo e($customer['contact']); ?></td>
                    <td><?php echo e($customer['email']); ?></td>
                    <td><?php echo e(\Auth::user()->priceFormat($customer['balance'])); ?></td>
                    <td><?php echo e($customer->Branchs->name ?? ''); ?></td>

                    
                    <td class="Action">
                      <span>
                        <?php if($customer['is_active'] == 0): ?>
                          <i class="ti ti-lock" title="Inactive"></i>
                        <?php else: ?>
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('show customer')): ?>
                            <div class="action-btn bg-info ms-2">
                              <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                                href="<?php echo e(route('customer.show', ['customer' => \Crypt::encrypt($customer['id']), 'main_type' => request()->query('main_type', 1)])); ?>"
                                title="<?php echo e(__('View')); ?>">
                                <i class="ti ti-eye text-white text-white"></i>
                              </a>
                            </div>
                          <?php endif; ?>
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit customer')): ?>
                            <div class="action-btn bg-primary ms-2">
                              <a class="mx-3 btn btn-sm  align-items-center" data-ajax-popup="true" data-bs-toggle="tooltip"
                                data-size="lg" data-title="<?php echo e(__('Edit Customer')); ?>"
                                data-url="<?php echo e(route('customer.edit', ['customer' => $customer['id'], 'main_type' => request()->query('main_type', 1)])); ?>"
                                href="#" title="<?php echo e(__('Edit')); ?>">
                                <i class="ti ti-pencil text-white"></i>
                              </a>
                            </div>
                          <?php endif; ?>

                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete customer')): ?>
                            <div class="action-btn bg-danger ms-2">
                              <?php echo Form::open([
                                  'method' => 'DELETE',
                                  'url' => route('customer.destroy', [
                                      'customer' => $customer['id'],
                                      'main_type' => request()->query('main_type', 1),
                                  ]),
                                  'id' => 'delete-form-' . $customer['id'],
                              ]); ?>

                              <a class="mx-3 btn btn-sm  align-items-center bs-pass-para" data-bs-toggle="tooltip"
                                href="#" title="<?php echo e(__('Delete')); ?>"><i
                                  class="ti ti-trash text-white text-white"></i></a>
                              <?php echo Form::close(); ?>

                            </div>
                          <?php endif; ?>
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

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/customer/index.blade.php ENDPATH**/ ?>