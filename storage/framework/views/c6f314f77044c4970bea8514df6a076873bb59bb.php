<?php echo e(Form::model($vender, ['url' => route('vender.update', ['vender' => $vender->id, 'main_type' => request()->query('main_type', 1)]), 'method' => 'PUT'])); ?>

<div class="modal-body">

  <h6 class="sub-title"><?php echo e(__('Basic Info')); ?></h6>
  <div class="row">
    <div class="col-lg-6 col-md-6 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('name', __('Name'), ['class' => 'form-label'])); ?>

        <div class="form-icon-user">
          <span><i class="ti ti-address-card"></i></span>
          <?php echo e(Form::text('name', null, ['class' => 'form-control', 'required' => 'required'])); ?>

        </div>
      </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('contact', __('Contact'), ['class' => 'form-label'])); ?>

        <div class="form-icon-user">
          <span><i class="ti ti-mobile-alt"></i></span>
          <?php echo e(Form::text('contact', null, ['class' => 'form-control', 'required' => 'required'])); ?>

        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('tax_number', __('Tax Number'), ['class' => 'form-label'])); ?>

        <div class="form-icon-user">
          <span><i class="ti ti-crosshairs"></i></span>
          <?php echo e(Form::text('tax_number', null, ['class' => 'form-control'])); ?>

        </div>
      </div>
    </div>

    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('file_number', __('File Number'), ['class' => 'form-label'])); ?>

        <?php echo e(Form::text('file_number', null, ['class' => 'form-control'])); ?>

      </div>
    </div>

    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('tax_office', __('Taxes Office'), ['class' => 'form-label'])); ?>

        <?php echo e(Form::text('tax_office', null, ['class' => 'form-control'])); ?>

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

    
    <div class="row">
      
      <div class="col-md-12">
        <div class="form-group">
          <?php echo e(Form::label('billing_address', __('Address'), ['class' => 'form-label'])); ?>

          <div class="input-group">
            <?php echo e(Form::textarea('billing_address', null, ['class' => 'form-control', 'rows' => 3])); ?>

          </div>
        </div>
      </div>
    </div>

    

  </div>

  <div class="modal-footer">
    <input class="btn btn-light" data-bs-dismiss="modal" type="button" value="<?php echo e(__('Cancel')); ?>">
    <input class="btn btn-primary" type="submit" value="<?php echo e(__('Update')); ?>">
  </div>

  <?php echo e(Form::close()); ?>

<?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/vender/edit.blade.php ENDPATH**/ ?>