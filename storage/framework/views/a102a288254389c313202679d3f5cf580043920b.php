
<?php $__env->startSection('page-title'); ?>
  <?php echo e(__('Journal Entry Create')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
  <li class="breadcrumb-item"><?php echo e(__('Double Entry')); ?></li>
  <li class="breadcrumb-item"><?php echo e(__('Journal Entry')); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script-page'); ?>
  <script src="<?php echo e(asset('js/jquery.min.js')); ?>"></script>
  <script src="<?php echo e(asset('js/jquery.repeater.min.js')); ?>"></script>
  <script>
    var selector = "body";
    if ($(selector + " .repeater").length) {
      // var $dragAndDrop = $("body .repeater tbody").sortable({
      //     handle: '.sort-handler'
      // });
      var $repeater = $(selector + ' .repeater').repeater({
        initEmpty: false,
        defaultValues: {
          'status': 1
        },
        show: function() {
          $(this).slideDown();
          var file_uploads = $(this).find('input.multi');
          if (file_uploads.length) {
            $(this).find('input.multi').MultiFile({
              max: 3,
              accept: 'png|jpg|jpeg',
              max_size: 2048
            });
          }
          if ($('.select2').length) {
            $('.select2').select2();
          }
        },
        hide: function(deleteElement) {
          if (confirm('Are you sure you want to delete this element?')) {
            $(this).slideUp(deleteElement);
            $(this).remove();

            var inputs = $(".debit");
            var totalDebit = 0;
            for (var i = 0; i < inputs.length; i++) {
              totalDebit = parseFloat(totalDebit) + parseFloat($(inputs[i]).val());
            }
            $('.totalDebit').html(totalDebit.toFixed(2));


            var inputs = $(".credit");
            var totalCredit = 0;
            for (var i = 0; i < inputs.length; i++) {
              totalCredit = parseFloat(totalCredit) + parseFloat($(inputs[i]).val());
            }
            $('.totalCredit').html(totalCredit.toFixed(2));


          }
        },
        ready: function(setIndexes) {
          // $dragAndDrop.on('drop', setIndexes);
        },
        isFirstItemUndeletable: true
      });
      var value = $(selector + " .repeater").attr('data-value');

      if (typeof value != 'undefined' && value.length != 0) {
        value = JSON.parse(value);
        $repeater.setList(value);
        for (var i = 0; i < value.length; i++) {
          var tr = $('#sortable-table .id[value="' + value[i].id + '"]').parent();
          tr.find('.item').val(value[i].product_id);
          changeItem(tr.find('.item'));
        }
      }


    }

    $(document).on('keyup', '.debit', function() {
      var el = $(this).parent().parent().parent().parent();
      var debit = $(this).val();
      var credit = 0;
      el.find('.credit').val(credit);
      el.find('.amount').html(debit);


      var inputs = $(".debit");
      var totalDebit = 0;
      for (var i = 0; i < inputs.length; i++) {
        totalDebit = parseFloat(totalDebit) + parseFloat($(inputs[i]).val());
      }
      $('.totalDebit').html(totalDebit.toFixed(2));

      el.find('.credit').attr("disabled", true);
      if (debit == '') {
        el.find('.credit').attr("disabled", false);
      }
    })

    $(document).on('keyup', '.credit', function() {
      const el = $(this).closest('tr'); // cleaner DOM traversal
      const creditVal = parseFloat($(this).val()) || 0;

      // Reset debit and update amount
      el.find('.debit').val(0).prop('disabled', creditVal > 0);
      el.find('.amount').text(creditVal.toFixed(2));

      // Calculate total credit safely
      let totalCredit = 0;
      $('.credit').each(function() {
        const val = parseFloat($(this).val()) || 0;
        totalCredit += val;
      });

      // Update total credit display
      $('.totalCredit').text(totalCredit.toFixed(2));
    });
  </script>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>

  

  <?php if(count($dateRangeCustom)): ?>
    <div class="alert alert-warning" role="alert">
      <?php if(!Request()->has('mode')): ?>
        <?php echo e(__('Based on custom Configration You have a permissions to add journals within the below dates.')); ?>

        <ul>

          <?php $__currentLoopData = $dateRangeCustom; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li> <?php echo sprintf(__('Month') . ': %s ||  ' . __('days') . ' = %s ', $value['from'], $value['count']) .
                sprintf('<a href="%s"> %s</a>', route('journal-entry.create') . '?mode=custom&key=' . $key, __('Switch')); ?></li>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
      <?php else: ?>
        <li> <?php echo sprintf('<a href="%s"> %s</a>', route('journal-entry.create'), __('Switch To Normal Mode!!')); ?></li>
      <?php endif; ?>

    </div>
  <?php endif; ?>

  <?php echo e(Form::open(['url' => 'journal-entry', 'class' => 'w-100'])); ?>

  <input id="token" name="_token" type="hidden" value="<?php echo e(csrf_token()); ?>">
  <div class="row mt-4">
    <div class="col-xl-12">
      <div class="card">
        <div class="card-body">
          <input name="main_type" type="hidden" value="<?php echo e(request()->query('main_type', 1)); ?>">
          <div class="row">
            <div class="col-lg-4 col-md-4">
              <div class="form-group">
                <?php echo e(Form::label('journal_number', __('Journal Number'), ['class' => 'form-label'])); ?>

                <div class="form-icon-user">
                  <input class="form-control" readonly type="text"
                    value="<?php echo e(\Auth::user()->journalNumberFormat($journalId, date('Y'))); ?>">
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-4">
              <div class="form-group">
                <?php echo e(Form::label('date', __('Transaction Date'), ['class' => 'form-label'])); ?>

                <div class="form-icon-user">
                  <?php echo e(Form::date('date', old('date'), ['class' => 'form-control', 'required' => 'required', 'min' => $from, 'max' => $to])); ?>


                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-4">
              <div class="form-group">
                <?php echo e(Form::label('reference', __('Reference'), ['class' => 'form-label'])); ?>

                <div class="form-icon-user">
                  <span><i class="ti ti-joint"></i></span>
                  <?php echo e(Form::text('reference', '', ['class' => 'form-control'])); ?>

                </div>
              </div>
            </div>
            <div class="col-lg-8 col-md-8">
              <div class="form-group">
                <?php echo e(Form::label('description', __('Description'), ['class' => 'form-label'])); ?>

                <?php echo e(Form::textarea('description', old('description'), ['class' => 'form-control', 'rows' => '2'])); ?>

              </div>
            </div>

            

          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-xl-12">
      <div class="card repeater" data-value='<?php echo json_encode(old('accounts') ?? [], 15, 512) ?>'>
        <div class="item-section py-4">
          <div class="row justify-content-between align-items-center">
            <div class="col-md-12 d-flex align-items-center justify-content-between justify-content-md-end">
              <a class="btn btn-primary mr-2" data-repeater-create="" data-target="#add-bank" data-toggle="modal"
                href="#">
                <i class="ti ti-plus"></i> <?php echo e(__('Add Accounts')); ?>

              </a>
            </div>
          </div>
        </div>
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table mb-0" data-repeater-list="accounts" id="sortable-table">
              <thead>
                <tr>
                  <th><?php echo e(__('Account')); ?></th>
                  <th><?php echo e(__('Debit')); ?></th>
                  <th><?php echo e(__('Credit')); ?> </th>
                  <th><?php echo e(__('Description')); ?></th>
                  <th class="text-end"><?php echo e(__('Amount')); ?> </th>
                  <th width="2%"></th>
                </tr>
              </thead>

              <tbody class="ui-sortable" data-repeater-item>
                <tr>
                  <td class="form-group pt-0" width="25%">
                    <?php echo e(Form::select('account', $accounts, '', ['class' => 'form-control select', 'required' => 'required'])); ?>


                  </td>

                  <td>
                    <div class="form-group price-input">
                      <?php echo e(Form::number('debit', '', ['class' => 'form-control debit', 'required' => 'required', 'placeholder' => __('Debit'), 'required' => 'required'])); ?>

                    </div>
                  </td>
                  <td>
                    <div class="form-group price-input">
                      <?php echo e(Form::number('credit', '', ['class' => 'form-control credit', 'required' => 'required', 'placeholder' => __('Credit'), 'required' => 'required'])); ?>

                    </div>
                  </td>

                  <td>
                    <div class="form-group">
                      <?php echo e(Form::text('description', '', ['class' => 'form-control', 'placeholder' => __('Description')])); ?>

                    </div>
                  </td>
                  <td class="text-end amount">0.00</td>
                  <td>
                    <a class="ti ti-trash text-white text-danger" data-repeater-delete href="#"></a>
                  </td>
                </tr>
              </tbody>
              <tfoot>
                <tr>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td></td>
                  <td class="text-end"><strong><?php echo e(__('Total Credit')); ?> (<?php echo e(\Auth::user()->currencySymbol()); ?>)</strong>
                  </td>
                  <td class="text-end totalCredit">0.00</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td class="text-end"><strong><?php echo e(__('Total Debit')); ?> (<?php echo e(\Auth::user()->currencySymbol()); ?>)</strong>
                  </td>
                  <td class="text-end totalDebit">0.00</td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal-footer">
    <input class="btn btn-light" onclick="location.href = '<?php echo e(route('journal-entry.index')); ?>';" type="button"
      value="<?php echo e(__('Cancel')); ?>">
    <input class="btn btn-primary" type="submit" value="<?php echo e(__('Create')); ?>">
  </div>
  <?php echo e(Form::close()); ?>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/journalEntry/create.blade.php ENDPATH**/ ?>