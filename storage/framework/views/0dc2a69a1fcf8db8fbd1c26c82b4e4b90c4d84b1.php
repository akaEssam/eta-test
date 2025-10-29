
<?php $__env->startSection('page-title'); ?>
  <?php echo e(__('Journal Entry Edit')); ?>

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

            var id = $(this).find('.id').val();

            $.ajax({
              url: '<?php echo e(route('journal.account.destroy')); ?>',
              type: 'POST',
              headers: {
                'X-CSRF-TOKEN': jQuery('#token').val()
              },
              data: {
                'id': id
              },
              cache: false,
              success: function(data) {

              },
            });


          }
        },
        // ready: function (setIndexes) {
        //     $dragAndDrop.on('drop', setIndexes);
        // },
        isFirstItemUndeletable: true
      });
      var value = $(selector + " .repeater").attr('data-value');
      if (typeof value != 'undefined' && value.length != 0) {
        value = JSON.parse(value);
        $repeater.setList(value);
      }

      // After setting list, calculate totals once on page load
      setTimeout(function() {
        recalculateTotals();
      }, 300);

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

    $(document).on('keyup', '.debit, .credit', function() {
      recalculateTotals();
    });

    function recalculateTotals() {
      let totalDebit = 0;
      let totalCredit = 0;

      $(".debit").each(function(index, item) {
        const val = parseFloat($(this).val()) || 0;
        if (val > 0) {
          $(item).parent().parent().parent().find('.credit').prop('disabled', true)
        }
        totalDebit += val;
      });

      $(".credit").each(function(index, item) {
        const val = parseFloat($(item).val()) || 0;
        if (val > 0) {
          $(item).parent().parent().parent().find('.debit').prop('disabled', true)
        }
        totalCredit += val;
      });

      $(".totalDebit").text(totalDebit.toFixed(2));
      $(".totalCredit").text(totalCredit.toFixed(2));
    }


    $(document).on('keyup', '.credit', function() {
      var el = $(this).parent().parent().parent().parent();
      var credit = $(this).val();
      var debit = 0;
      el.find('.debit').val(debit);
      el.find('.amount').html(credit);

      var inputs = $(".credit");
      var totalCredit = 0;
      for (var i = 0; i < inputs.length; i++) {
        totalCredit = parseFloat(totalCredit) + parseFloat($(inputs[i]).val());
      }
      $('.totalCredit').html(totalCredit.toFixed(2));

      el.find('.debit').attr("disabled", true);
      if (credit == '') {
        el.find('.debit').attr("disabled", false);
      }
    })
  </script>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
  <?php echo e(Form::model($journalEntry, ['route' => ['journal-entry.update', $journalEntry->id], 'method' => 'PUT', 'class' => 'w-100'])); ?>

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
                    value="<?php echo e(\Auth::user()->journalNumberFormat($journalEntry->journal_id, \Carbon\Carbon::parse($journalEntry->date)->format('Y'))); ?>">
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-4">
              <div class="form-group">
                <?php echo e(Form::label('date', __('Transaction Date'), ['class' => 'form-label'])); ?>

                <div class="form-icon-user">
                  <?php echo e(Form::date('date', null, ['class' => 'form-control', 'required' => 'required'])); ?>

                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-4">
              <div class="form-group">
                <?php echo e(Form::label('reference', __('Reference'), ['class' => 'form-label'])); ?>

                <div class="form-icon-user">
                  <?php echo e(Form::text('reference', null, ['class' => 'form-control'])); ?>

                </div>
              </div>
            </div>
            <div class="col-lg-8 col-md-8">
              <div class="form-group">
                <?php echo e(Form::label('description', __('Description'), ['class' => 'form-label'])); ?>

                <?php echo e(Form::textarea('description', null, ['class' => 'form-control', 'rows' => '2'])); ?>

              </div>
            </div>

            

          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-12">
      <div class="card repeater" data-value='<?php echo json_encode($journalEntry->accounts); ?>'>
        <div class="item-section py-4">
          <div class="row justify-content-between align-items-center">
            <div class="col-md-12 d-flex align-items-center justify-content-between justify-content-md-end">
              <div class="all-button-box">
                <a class="btn btn-primary mr-2" data-repeater-create="" data-target="#add-bank" data-toggle="modal"
                  href="#">
                  <i class="ti ti-plus"></i> <?php echo e(__('Add Account')); ?>

                </a>
              </div>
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
                  <?php echo e(Form::hidden('id', null, ['class' => 'form-control id'])); ?>

                  <td width="25%">
                    <div class="form-group">
                      <?php echo e(Form::select('account', $accounts, '', ['class' => 'form-control select', 'id' => 'choices-multiple1', 'required' => 'required'])); ?>

                    </div>
                  </td>

                  <td>
                    <div class="form-group price-input">
                      <?php echo e(Form::text('debit', '', ['class' => 'form-control debit', 'required' => 'required', 'placeholder' => __('Debit'), 'required' => 'required'])); ?>

                    </div>
                  </td>
                  <td>
                    <div class="form-group price-input">
                      <?php echo e(Form::text('credit', '', ['class' => 'form-control credit', 'required' => 'required', 'placeholder' => __('Credit'), 'required' => 'required'])); ?>

                    </div>
                  </td>
                  <td>
                    <div class="form-group">
                      <?php echo e(Form::text('description', null, ['class' => 'form-control', 'placeholder' => __('Description')])); ?>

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
                  <td class="text-end"><strong><?php echo e(__('Total Credit')); ?>

                      (<?php echo e(\Auth::user()->currencySymbol()); ?>)</strong>
                  </td>
                  <td class="text-end totalCredit">0.00</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td class="text-end"><strong><?php echo e(__('Total Debit')); ?>

                      (<?php echo e(\Auth::user()->currencySymbol()); ?>)</strong>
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
    <input class="btn btn-primary" type="submit" value="<?php echo e(__('Update')); ?>">
  </div>
  <?php echo e(Form::close()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/journalEntry/edit.blade.php ENDPATH**/ ?>