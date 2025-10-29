<?php echo e(Form::model($invoiceType, ['route' => ['invoice-types.update', $invoiceType->id], 'method' => 'PUT'])); ?>

<div class="modal-body">
  <div class="row">
    <div class="form-group col-md-6">
      <?php echo e(Form::label('name', __('Name'), ['class' => 'form-label'])); ?>

      <?php echo e(Form::text('name', $invoiceType->name, ['class' => 'form-control', 'required' => 'required'])); ?>

      <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <small class="invalid-name" role="alert">
          <strong class="text-danger"><?php echo e($message); ?></strong>
        </small>
      <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="form-group  col-md-6">
      <div class="form-group">
        <?php echo e(Form::label('from_account', __('From Account'), ['class' => 'form-label'])); ?>

        <?php echo e(Form::select('from_account', $accounts, $invoiceType->from_account, ['class' => 'form-control select', 'required' => 'required'])); ?>

      </div>
      <?php $__errorArgs = ['from_account'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <small class="invalid-rate" role="alert">
          <strong class="text-danger"><?php echo e($message); ?></strong>
        </small>
      <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="form-group  col-md-6">
      <div class="form-group">
        <?php echo e(Form::label('to_account', __('To Account'), ['class' => 'form-label'])); ?>

        <?php echo e(Form::select('to_account', $accounts, $invoiceType->to_account, ['class' => 'form-control select', 'required' => 'required'])); ?>

      </div>
      <?php $__errorArgs = ['to_account'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <small class="invalid-rate" role="alert">
          <strong class="text-danger"><?php echo e($message); ?></strong>
        </small>
      <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

  </div>
</div>
<div class="modal-footer">
  <input class="btn  btn-light" data-bs-dismiss="modal" type="button" value="<?php echo e(__('Cancel')); ?>">
  <input class="btn  btn-primary" type="submit" value="<?php echo e(__('Update')); ?>">
</div>
<?php echo e(Form::close()); ?>

<?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/invoice-types/edit.blade.php ENDPATH**/ ?>