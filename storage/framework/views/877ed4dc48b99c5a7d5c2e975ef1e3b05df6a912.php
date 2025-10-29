<?php echo e(Form::model($bankAccount, ['route' => ['bank-account.update', $bankAccount->id], 'method' => 'PUT'])); ?>

<input name="main_type" type="hidden" value="<?php echo e(request()->query('main_type')); ?>">
<div class="modal-body">
  <div class="row">
    <div class="form-group col-md-6">
      <?php echo e(Form::label('holder_name', __('Bank Holder Name'), ['class' => 'form-label'])); ?>

      <div class="form-icon-user">
        <span><i class="ti ti-address-card"></i></span>
        <?php echo e(Form::text('holder_name', null, ['class' => 'form-control', 'required' => 'required'])); ?>

      </div>
    </div>
    <div class="form-group  col-md-6">
      <?php echo e(Form::label('bank_name', __('Bank Name'), ['class' => 'form-label'])); ?>

      <div class="form-icon-user">
        <span><i class="ti ti-university"></i></span>
        <?php echo e(Form::text('bank_name', null, ['class' => 'form-control', 'required' => 'required'])); ?>

      </div>
    </div>
    <div class="form-group  col-md-6">
      <?php echo e(Form::label('account_number', __('Account Number'), ['class' => 'form-label'])); ?>

      <div class="form-icon-user">
        <span><i class="ti ti-notes-medical"></i></span>
        <?php echo e(Form::text('account_number', null, ['class' => 'form-control', 'required' => 'required'])); ?>

      </div>
    </div>
    <div class="form-group  col-md-6">
      <?php echo e(Form::label('opening_balance', __('Opening Balance'), ['class' => 'form-label'])); ?>

      <div class="form-icon-user">
        <span><i class="ti ti-dollar-sign"></i></span>
        <?php echo e(Form::number('opening_balance', null, ['class' => 'form-control', 'required' => 'required', 'step' => '0.01'])); ?>

      </div>
    </div>
    <div class="form-group  col-md-12">
      <?php echo e(Form::label('contact_number', __('Contact Number'), ['class' => 'form-label'])); ?>

      <div class="form-icon-user">
        <span><i class="ti ti-mobile-alt"></i></span>
        <?php echo e(Form::text('contact_number', null, ['class' => 'form-control', 'required' => 'required'])); ?>

      </div>
    </div>
    <div class="form-group  col-md-12">
      <?php echo e(Form::label('bank_address', __('Bank Address'), ['class' => 'form-label'])); ?>

      <?php echo e(Form::textarea('bank_address', null, ['class' => 'form-control', 'rows' => 3, 'required' => 'required'])); ?>

    </div>

    <?php if(!applyBranch()): ?>
      <div class="form-group  col-md-12">
        <div class="form-group">
          <?php echo e(Form::label('branch_id', __('Branch'), ['class' => 'form-label'])); ?>

          <?php echo e(Form::select('branch_id', $branches, null, ['class' => 'form-control select', 'required' => 'required'])); ?>

        </div>
      </div>
    <?php else: ?>
      <div class="form-group  col-md-12">
        <div class="form-group">
          <?php echo e(Form::label('branch_id', __('Branch'), ['class' => 'form-label'])); ?>

          <?php echo e(Form::select('branch_id', $branches, applyBranch(), ['class' => 'form-control select', 'required' => 'required', 'disabled' => true])); ?>

        </div>
      </div>
      <input name="branch_id" type="hidden" value="<?php echo e(applyBranch()); ?>">
    <?php endif; ?>

    <?php if(!$customFields->isEmpty()): ?>
      <div class="col-md-12">
        <div class="tab-pane fade show" id="tab-2" role="tabpanel">
          <?php echo $__env->make('customFields.formBuilder', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
      </div>
    <?php endif; ?>

  </div>
</div>
<div class="modal-footer">
  <input class="btn  btn-light" data-bs-dismiss="modal" type="button" value="<?php echo e(__('Cancel')); ?>">
  <input class="btn  btn-primary" type="submit" value="<?php echo e(__('Update')); ?>">
</div>
<?php echo e(Form::close()); ?>

<?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/bankAccount/edit.blade.php ENDPATH**/ ?>