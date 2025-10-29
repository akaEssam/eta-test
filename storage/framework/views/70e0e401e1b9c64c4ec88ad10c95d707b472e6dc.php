<?php echo e(Form::open([
    'url' => route('chart-of-account.store', ['main_type' => request()->query('main_type', 1)]),
])); ?>

<div class="modal-body">
  <div class="row">
    <div class="form-group col-md-6">
      <?php echo e(Form::label('name', __('Name'), ['class' => 'form-label'])); ?>

      <?php echo e(Form::text('name', '', ['class' => 'form-control', 'required' => 'required'])); ?>

    </div>

    <div class="form-group col-md-6">
      <?php echo e(Form::label('name_ar', __('Name Ar'), ['class' => 'form-label'])); ?>

      <?php echo e(Form::text('name_ar', '', ['class' => 'form-control', 'required' => 'required'])); ?>

    </div>

    
    <div class="form-group col-md-6">
      <?php echo e(Form::label('type', __('Account'), ['class' => 'form-label'])); ?>

      <?php echo e(Form::select('type', $types, null, ['class' => 'form-control select', 'required' => 'required'])); ?>

    </div>

    <div class="form-group col-md-6">
      <?php echo e(Form::label('sub_type', __('Type'), ['class' => 'form-label'])); ?>

      <select class="form-control select" id="sub_type" name="sub_type" required>
      </select>
    </div>

    <div class="form-group col-md-6">
      <?php echo e(Form::label('child_sub_type', __('Sub Type'), ['class' => 'form-label'])); ?>

      <select class="form-control select" id="child_sub_type" name="child_sub_type" required>
      </select>
    </div>

    <div class="form-group col-md-6">
      <?php echo e(Form::label('is_enabled', __('Is Enabled'), ['class' => 'form-label'])); ?>

      <div class="form-check form-switch">
        <input checked class="form-check-input" id="is_enabled" name="is_enabled" type="checkbox">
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
  <input class="btn  btn-primary" type="submit" value="<?php echo e(__('Create')); ?>">
</div>
<?php echo e(Form::close()); ?>


<script>
  $('#sub_type').append('<option value=""><?= __('select') ?></option>');

  $(document).ready(function() {
    // Attach event listener to sub_type input field
    $('#sub_type').on('change', function() {
      var subType = $(this).val();

      // Make AJAX call to retrieve data
      $.ajax({
        url: '<?php echo e(url('chart-of-account/getChieldSubType')); ?>',
        type: 'GET',
        data: {
          subType: subType
        },
        dataType: 'json',
        success: function(data) {
          // Clear existing options
          $('#child_sub_type').empty();
          $('#child_sub_type').append('<option value=""><?= __('select') ?></option>');
          // Append new options
          $.each(data, function(index, value) {
            $('#child_sub_type').append('<option value="' + index + '">' + value + '</option>');
          });
        },
        error: function(xhr, status, error) {
          console.log(xhr.responseText);
        }
      });
    });
  });
</script>
<?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/chartOfAccount/create.blade.php ENDPATH**/ ?>