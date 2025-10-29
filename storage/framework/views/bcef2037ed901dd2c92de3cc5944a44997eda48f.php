<?php echo e(Form::model($chartOfAccount, ['route' => ['chart-of-account.update', $chartOfAccount->id], 'method' => 'PUT'])); ?>

<div class="modal-body">
  <input name="main_type" type="hidden" value="<?php echo e(request()->query('main_type', 1)); ?>">
  <input name="main_type" type="hidden" value="<?php echo e(request()->query('main_type', 1)); ?>">
  <div class="row">
    <div class="form-group col-md-6">
      <?php echo e(Form::label('name', __('Name'), ['class' => 'form-label'])); ?>

      <?php echo e(Form::text('name', null, ['class' => 'form-control', 'required' => 'required'])); ?>

    </div>

    <div class="form-group col-md-6">
      <?php echo e(Form::label('name_ar', __('Name Ar'), ['class' => 'form-label'])); ?>

      <?php echo e(Form::text('name_ar', $chartOfAccount->name_ar, ['class' => 'form-control', 'required' => 'required'])); ?>

    </div>

    <div class="form-group col-md-6">
      <?php echo e(Form::label('code', __('Code'), ['class' => 'form-label'])); ?>

      <?php echo e(Form::text('code', null, ['class' => 'form-control', 'required' => 'required', 'disabled'])); ?>

    </div>

    <div class="form-group col-md-6">
      <?php echo e(Form::label('is_enabled', __('Is Enabled'), ['class' => 'form-label'])); ?>

      <div class="form-check form-switch">
        <input <?php echo e($chartOfAccount->is_enabled == 1 ? 'checked' : ''); ?> class="form-check-input" id="is_enabled"
          name="is_enabled" type="checkbox">
        <label class="custom-control-label form-check-label" for="is_enabled"></label>
      </div>
    </div>

    <div class="form-group col-md-12">
      <?php echo e(Form::label('description', __('Description'), ['class' => 'form-label'])); ?>

      <?php echo Form::textarea('description', null, ['class' => 'form-control', 'rows' => '2']); ?>

    </div>

  </div>
</div>
<div class="modal-footer">
  <input class="btn  btn-light" data-bs-dismiss="modal" type="button" value="<?php echo e(__('Cancel')); ?>">
  <input class="btn  btn-primary" type="submit" value="<?php echo e(__('Update')); ?>">
</div>
<?php echo e(Form::close()); ?>

<?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/chartOfAccount/edit.blade.php ENDPATH**/ ?>