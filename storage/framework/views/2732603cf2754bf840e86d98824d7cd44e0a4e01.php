<?php echo e(Form::open(['url' => 'customer', 'method' => 'post'])); ?>

<div class="modal-body">
  <input name="main_type" type="hidden" value="<?php echo e($mainType); ?>">
  <h6 class="sub-title"><?php echo e(__('Basic Info')); ?></h6>
  <div class="row">
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <label class="form-label"><?php echo e(__('Customer Type')); ?></label>
        <div class="form-icon-user">
          <select class="form-control" name="customer_type" required="required">
            <option value="0"><?php echo e(__('Choose Option')); ?></option>
            <option value="B"><?php echo e(__('Business')); ?></option>
            <option value="P"><?php echo e(__('Person')); ?></option>
            <option value="F"><?php echo e(__('Foreigner')); ?></option>
          </select>
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('name', __('Name'), ['class' => 'form-label'])); ?>

        <div class="form-icon-user">
          <?php echo e(Form::text('name', null, ['class' => 'form-control', 'required' => 'required'])); ?>

        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('contact', __('Contact'), ['class' => 'form-label'])); ?>

        <div class="form-icon-user">
          <?php echo e(Form::text('contact', null, ['class' => 'form-control', 'required' => 'required'])); ?>

        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('email', __('Email'), ['class' => 'form-label'])); ?>

        <div class="form-icon-user">
          <?php echo e(Form::text('email', null, ['class' => 'form-control'])); ?>

        </div>
      </div>
    </div>

    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('tax_number', __('Tax/ID Number'), ['class' => 'form-label'])); ?>

        <div class="form-icon-user">
          <?php echo e(Form::text('tax_number', null, ['class' => 'form-control'])); ?>

        </div>
      </div>
    </div>

    <?php if(!applyBranch()): ?>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          <?php echo e(Form::label('branch_id', __('Branch'), ['class' => 'form-label'])); ?>

          <?php echo e(Form::select('branch_id', $branches, null, ['class' => 'form-control select', 'required' => 'required'])); ?>

        </div>
      </div>
    <?php else: ?>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          <?php echo e(Form::label('branch_id', __('Branch'), ['class' => 'form-label'])); ?>

          <?php echo e(Form::select('branch_id', $branches, applyBranch(), ['class' => 'form-control select', 'required' => 'required', 'disabled' => true])); ?>

        </div>
      </div>
      <input name="branch_id" type="hidden" value="<?php echo e(applyBranch()); ?>">
    <?php endif; ?>

    <?php if(!$customFields->isEmpty()): ?>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="tab-pane fade show" id="tab-2" role="tabpanel">
          <?php echo $__env->make('customFields.formBuilder', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <h6 class="sub-title"><?php echo e(__('Billing Address')); ?></h6>
  <div class="row">
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('billing_name', __('Name'), ['class' => '', 'class' => 'form-label'])); ?>

        <div class="form-icon-user">
          <?php echo e(Form::text('billing_name', null, ['class' => 'form-control', 'required' => 'required'])); ?>

        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('billing_country', __('Country'), ['class' => 'form-label'])); ?>

        <div class="form-icon-user">
          <?php echo e(Form::text('billing_country', null, ['class' => 'form-control', 'required' => 'required'])); ?>

        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('billing_state', __('State'), ['class' => 'form-label'])); ?>

        <div class="form-icon-user">
          <?php echo e(Form::text('billing_state', null, ['class' => 'form-control', 'required' => 'required'])); ?>

        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('billing_city', __('City'), ['class' => 'form-label'])); ?>

        <div class="form-icon-user">
          <?php echo e(Form::text('billing_city', null, ['class' => 'form-control', 'required' => 'required'])); ?>

        </div>
      </div>
    </div>

    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('billing_phone', __('Phone'), ['class' => 'form-label'])); ?>

        <div class="form-icon-user">
          <?php echo e(Form::text('billing_phone', null, ['class' => 'form-control', 'required' => 'required'])); ?>

        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('billing_zip', __('Zip Code'), ['class' => 'form-label'])); ?>

        <div class="form-icon-user">
          <?php echo e(Form::text('billing_zip', null, ['class' => 'form-control', 'required' => 'required'])); ?>

        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('floor', __('Floor'), ['class' => 'form-label'])); ?>

        <div class="form-icon-user">
          <?php echo e(Form::text('billing_floor', null, ['class' => 'form-control', 'required' => 'required'])); ?>

        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('landmark', __('Landmark'), ['class' => 'form-label'])); ?>

        <div class="form-icon-user">
          <?php echo e(Form::text('billing_landmark', null, ['class' => 'form-control', 'required' => 'required'])); ?>

        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('placework', __('Placework'), ['class' => 'form-label'])); ?>

        <div class="form-icon-user">
          <?php echo e(Form::text('billing_placework', null, ['class' => 'form-control', 'required' => 'required'])); ?>

        </div>
      </div>
    </div>
    <div class="col-md-12">
      <div class="form-group">
        <?php echo e(Form::label('additional_information', __('Additional Information'), ['class' => 'form-label'])); ?>

        <div class="input-group">
          <?php echo e(Form::textarea('billing_additional_information', null, ['class' => 'form-control', 'rows' => 3])); ?>

        </div>
      </div>
    </div>
  </div>

  <?php if(App\Models\Utility::getValByName('shipping_display') == 'on'): ?>
    <div class="col-md-12 text-end">
      <input class="btn btn-primary" id="billing_data" type="button" value="<?php echo e(__('Shipping Same As Billing')); ?>">
    </div>
    <h6 class="sub-title"><?php echo e(__('Shipping Address')); ?></h6>
    <div class="row">
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          <?php echo e(Form::label('shipping_name', __('Name'), ['class' => 'form-label'])); ?>

          <div class="form-icon-user">
            <?php echo e(Form::text('shipping_name', null, ['class' => 'form-control', 'required' => 'required'])); ?>

          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          <?php echo e(Form::label('shipping_country', __('Country'), ['class' => 'form-label'])); ?>

          <div class="form-icon-user">
            <?php echo e(Form::text('shipping_country', null, ['class' => 'form-control', 'required' => 'required'])); ?>

          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          <?php echo e(Form::label('shipping_state', __('State'), ['class' => 'form-label'])); ?>

          <div class="form-icon-user">
            <?php echo e(Form::text('shipping_state', null, ['class' => 'form-control', 'required' => 'required'])); ?>

          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          <?php echo e(Form::label('shipping_city', __('City'), ['class' => 'form-label'])); ?>

          <div class="form-icon-user">
            <?php echo e(Form::text('shipping_city', null, ['class' => 'form-control', 'required' => 'required'])); ?>

          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          <?php echo e(Form::label('shipping_phone', __('Phone'), ['class' => 'form-label'])); ?>

          <div class="form-icon-user">
            <?php echo e(Form::text('shipping_phone', null, ['class' => 'form-control', 'required' => 'required'])); ?>

          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          <?php echo e(Form::label('shipping_zip', __('Zip Code'), ['class' => 'form-label'])); ?>

          <div class="form-icon-user">
            <?php echo e(Form::text('shipping_zip', null, ['class' => 'form-control', 'required' => 'required'])); ?>

          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          <?php echo e(Form::label('shipping_floor', __('Floor'), ['class' => 'form-label'])); ?>

          <div class="form-icon-user">
            <?php echo e(Form::text('shipping_floor', null, ['class' => 'form-control', 'required' => 'required'])); ?>

          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          <?php echo e(Form::label('shipping_landmark', __('Landmark'), ['class' => 'form-label'])); ?>

          <div class="form-icon-user">
            <?php echo e(Form::text('shipping_landmark', null, ['class' => 'form-control', 'required' => 'required'])); ?>

          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-6">
        <div class="form-group">
          <?php echo e(Form::label('shipping_placework', __('Placework'), ['class' => 'form-label'])); ?>

          <div class="form-icon-user">
            <?php echo e(Form::text('shipping_placework', null, ['class' => 'form-control', 'required' => 'required'])); ?>

          </div>
        </div>
      </div>
      <div class="col-md-12">
        <div class="form-group">
          <?php echo e(Form::label('shipping_additional_informatio', __('Additional Information'), ['class' => 'form-label'])); ?>

          <label class="form-label" for="example2cols1Input"></label>
          <div class="input-group">
            <?php echo e(Form::textarea('shipping_additional_information', null, ['class' => 'form-control', 'rows' => 3])); ?>

          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>

</div>
<div class="modal-footer">
  <input class="btn btn-light" data-bs-dismiss="modal" type="button" value="<?php echo e(__('Cancel')); ?>">
  <input class="btn btn-primary" type="submit" value="<?php echo e(__('Create')); ?>">
</div>
<?php echo e(Form::close()); ?>

<?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/customer/create.blade.php ENDPATH**/ ?>