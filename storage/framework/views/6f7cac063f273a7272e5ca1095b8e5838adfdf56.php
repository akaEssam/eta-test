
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
  <?php echo e(__('Manage Clients')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
  <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
  <li class="breadcrumb-item"><?php echo e(__('Clients')); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('action-btn'); ?>
  <div class="float-end">
    
    <a class="btn btn-sm btn-primary" data-bs-toggle="tooltip" href="<?php echo e(route('clients.export')); ?>"
      title="<?php echo e(__('Export')); ?>">
      <i class="ti ti-file-export"></i>
    </a>

    <a class="btn btn-sm btn-primary" data-ajax-popup="true" data-bs-toggle="tooltip" data-size="lg"
      data-title="<?php echo e(__('Create Client')); ?>" data-url="<?php echo e(route('clients.create')); ?>" href="#"
      title="<?php echo e(__('Create')); ?>">
      <i class="ti ti-plus"></i>
    </a>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body table-border-style table-border-style">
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
                <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr class="cust_tr" data-id="<?php echo e($client['id']); ?>"
                    data-url="<?php echo e(route('clients.show', $client['id'])); ?>" id="cust_detail">
                    <td class="Id">
                      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('show client')): ?>
                        <a class="btn btn-outline-primary"
                          href="<?php echo e(route('clients.show', \Crypt::encrypt($client['id']))); ?>">
                          <?php echo e(AUth::user()->customerNumberFormat($client['customer_id'])); ?>

                        </a>
                      <?php else: ?>
                        <a class="btn btn-outline-primary" href="#">
                          <?php echo e(AUth::user()->customerNumberFormat($client['customer_id'])); ?>

                        </a>
                      <?php endif; ?>
                    </td>
                    <td class="font-style"><?php echo e($client['customer_type']); ?></td>
                    <td class="font-style"><?php echo e($client['name']); ?></td>
                    <td><?php echo e($client['contact']); ?></td>
                    <td><?php echo e($client['email']); ?></td>
                    <td><?php echo e(\Auth::user()->priceFormat($client['balance'])); ?></td>
                    <td><?php echo e($client->Branchs->name ?? ''); ?></td>
                    <td class="Action">
                      <span>
                        <?php if($client['is_active'] == 0): ?>
                          <i class="ti ti-lock" title="Inactive"></i>
                        <?php else: ?>
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage client')): ?>
                            <div class="action-btn bg-info ms-2">
                              <a class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip"
                                href="<?php echo e(route('clients.show', \Crypt::encrypt($client['id']))); ?>"
                                title="<?php echo e(__('View')); ?>">
                                <i class="ti ti-eye text-white text-white"></i>
                              </a>
                            </div>
                          <?php endif; ?>
                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit client')): ?>
                            <div class="action-btn bg-primary ms-2">
                              <a class="mx-3 btn btn-sm  align-items-center" data-ajax-popup="true" data-bs-toggle="tooltip"
                                data-size="lg" data-title="<?php echo e(__('Edit Client')); ?>"
                                data-url="<?php echo e(route('clients.edit', $client['id'])); ?>" href="#"
                                title="<?php echo e(__('Edit')); ?>">
                                <i class="ti ti-pencil text-white"></i>
                              </a>
                            </div>
                          <?php endif; ?>

                          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete client')): ?>
                            <div class="action-btn bg-danger ms-2">
                              <?php echo Form::open([
                                  'method' => 'DELETE',
                                  'route' => ['clients.destroy', $client['id']],
                                  'id' => 'delete-form-' . $client['id'],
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

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/client/index.blade.php ENDPATH**/ ?>