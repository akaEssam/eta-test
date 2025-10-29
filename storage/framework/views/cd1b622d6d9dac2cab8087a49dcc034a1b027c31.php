<?php echo e(Form::open(['url' => 'bank-transfer'])); ?>

<div class="modal-body">
  <input name="main_type" type="hidden" value="<?php echo e(request()->query('main_type', 1)); ?>">
  <div class="row">
    <div class="form-group  col-md-6">
      <?php echo e(Form::label('from_account', __('From Account'), ['class' => 'form-label'])); ?>

      <?php echo e(Form::select('from_account', $bankAccount, null, ['class' => 'form-control select', 'required' => 'required'])); ?>

    </div>
    <div class="form-group  col-md-6">
      <?php echo e(Form::label('to_account', __('To Account'), ['class' => 'form-label'])); ?>

      <?php echo e(Form::select('to_account', $bankAccount, null, ['class' => 'form-control select', 'required' => 'required'])); ?>

    </div>
    <div class="form-group  col-md-6">
      <?php echo e(Form::label('amount', __('Amount'), ['class' => 'form-label'])); ?>

      <?php echo e(Form::number('amount', '', ['class' => 'form-control', 'required' => 'required', 'step' => '0.01'])); ?>

    </div>
    <div class="form-group  col-md-6">
      <?php echo e(Form::label('date', __('Date'), ['class' => 'form-label'])); ?>

      <?php echo e(Form::date('date', null, ['class' => 'form-control', 'required' => 'required'])); ?>

    </div>
    <div class="form-group  col-md-6">
      <?php echo e(Form::label('reference', __('Reference'), ['class' => 'form-label'])); ?>

      <?php echo e(Form::text('reference', '', ['class' => 'form-control'])); ?>

    </div>
    <div class="form-group  col-md-12">
      <?php echo e(Form::label('description', __('Description'), ['class' => 'form-label'])); ?>

      <?php echo e(Form::textarea('description', '', ['class' => 'form-control', 'rows' => 3])); ?>

    </div>

  </div>
</div>
<div class="modal-footer">
  <input class="btn  btn-light" data-bs-dismiss="modal" type="button" value="<?php echo e(__('Cancel')); ?>">
  <input class="btn  btn-primary" type="submit" value="<?php echo e(__('Create')); ?>">
</div>
<?php echo e(Form::close()); ?>

<?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/bank-transfer/create.blade.php ENDPATH**/ ?>