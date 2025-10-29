<?php echo e(Form::open(['url' => 'vender', 'method' => 'post'])); ?>

<div class="modal-body">
  <input name="main_type" type="hidden" value="<?php echo e($mainType); ?>">
  <h6 class="sub-title"><?php echo e(__('Basic Info')); ?></h6>
  <div class="row">
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('name', __('Name'), ['class' => 'form-label'])); ?>

        <?php echo e(Form::text('name', null, ['class' => 'form-control', 'required' => 'required'])); ?>


      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('contact', __('Contact'), ['class' => 'form-label'])); ?>

        <?php echo e(Form::text('contact', null, ['class' => 'form-control', 'required' => 'required'])); ?>


      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('email', __('Email'), ['class' => 'form-label'])); ?>

        <?php echo e(Form::text('email', null, ['class' => 'form-control', 'required' => 'required'])); ?>


      </div>
    </div>

    <div class="col-lg-4 col-md-4 col-sm-6">
      <div class="form-group">
        <?php echo e(Form::label('tax_number', __('Tax Number'), ['class' => 'form-label'])); ?>

        <?php echo e(Form::text('tax_number', null, ['class' => 'form-control'])); ?>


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

    
  </div>
  
  <div class="row">
    
    <div class="col-md-12">
      <div class="form-group">
        <?php echo e(Form::label('billing_address', __('Address'), ['class' => 'form-label'])); ?>

        <?php echo e(Form::textarea('billing_address', null, ['class' => 'form-control', 'rows' => 3])); ?>

      </div>
    </div>
  </div>
  

</div>
<div class="modal-footer">
  <input class="btn btn-light" data-bs-dismiss="modal" type="button" value="<?php echo e(__('Cancel')); ?>">
  <input class="btn btn-primary" type="submit" value="<?php echo e(__('Create')); ?>">
</div>
<?php echo e(Form::close()); ?>

<?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/vender/create.blade.php ENDPATH**/ ?>