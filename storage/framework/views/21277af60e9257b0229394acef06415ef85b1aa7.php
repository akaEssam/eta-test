
<?php $__env->startSection('page-title'); ?>
  <?php echo e(__('Journal Detail')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
  <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
  <li class="breadcrumb-item"><a href="<?php echo e(route('journal-entry.index')); ?>"><?php echo e(__('Journal Entry')); ?></a></li>
  <li class="breadcrumb-item">
    <?php echo e(AUth::user()->journalNumberFormat($journalEntry->journal_id, \Carbon\Carbon::parse($journalEntry->date)->format('Y'))); ?>

  </li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="row" id="boxes">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <div class="invoice">
            <div class="invoice-print">
              <div class="row invoice-title mt-2">
                <div class="col-xs-12 col-sm-12 col-nd-6 col-lg-6 col-12">
                  <h2><?php echo e(__('View Journal No')); ?>

                    <?php echo e(\AUth::user()->journalNumberFormat($journalEntry->journal_id, \Carbon\Carbon::parse($journalEntry->date)->format('Y'))); ?>

                  </h2>
                </div>
                <div class="col-xs-12 col-sm-12 col-nd-6 col-lg-6 col-12 d-flex justify-content-center">

                  <img src="<?php echo e($img); ?>" width="100">
                </div>
                <div class="col-12">
                  <hr>
                </div>
              </div>
              <div class="row">

                <div class="col-md-6 text-end">
                  <small>
                    <strong><?php echo e(__('Journal No')); ?> :</strong>
                    <?php echo e(\Auth::user()->journalNumberFormat($journalEntry->journal_id, \Carbon\Carbon::parse($journalEntry->date)->format('Y'))); ?>

                  </small><br>
                  <small>
                    <strong><?php echo e(__('Journal Ref')); ?> :</strong>
                    <?php echo e($journalEntry->reference); ?>

                  </small> <br>
                  <small>
                    <strong><?php echo e(__('Journal Date')); ?> :</strong>
                    <?php echo e(\Auth::user()->dateFormat($journalEntry->date)); ?>

                  </small>
                </div>
              </div>

              <div class="row mt-4">
                <div class="col-md-12">
                  <div class="font-weight-bold"><?php echo e(__('Journal Account Summary')); ?></div>
                  <div class="table-responsive mt-2">
                    <table class="table mb-0 ">
                      <tr>
                        <th class="text-dark" data-width="40">#</th>
                        <th class="text-dark"><?php echo e(__('Account')); ?></th>
                        <th class="text-dark" width="25%"><?php echo e(__('Description')); ?></th>
                        <th class="text-dark"><?php echo e(__('Debit')); ?></th>
                        <th class="text-dark"><?php echo e(__('Credit')); ?></th>
                        <th class="text-dark text-end"><?php echo e(__('Amount')); ?></th>
                      </tr>

                      <?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                          <td><?php echo e($key + 1); ?></td>
                          <td>
                            <?php echo e(!empty($account->accounts) ? $account->accounts->code . ' - ' . $account->accounts->name : ''); ?>

                          </td>
                          <td><?php echo e(!empty($account->description) ? $account->description : '-'); ?></td>
                          <td><?php echo e(\Auth::user()->priceFormat($account->debit)); ?></td>
                          <td><?php echo e(\Auth::user()->priceFormat($account->credit)); ?></td>
                          <td class="text-end">
                            <?php if($account->debit != 0): ?>
                              <?php echo e(\Auth::user()->priceFormat($account->debit)); ?>

                            <?php else: ?>
                              <?php echo e(\Auth::user()->priceFormat($account->credit)); ?>

                            <?php endif; ?>
                          </td>
                        </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                      <tfoot>

                        <tr>
                          <td colspan="4"></td>
                          <td class="text-end"><b><?php echo e(__('Total Credit')); ?></b></td>
                          <td class="text-end"><?php echo e(\Auth::user()->priceFormat($journalEntry->totalCredit())); ?></td>
                        </tr>
                        <tr>
                          <td colspan="4"></td>
                          <td class="text-end"><b><?php echo e(__('Total Debit')); ?></b></td>
                          <td class="text-end"><?php echo e(\Auth::user()->priceFormat($journalEntry->totalDebit())); ?></td>
                        </tr>
                      </tfoot>
                    </table>
                  </div>
                  <div class="font-weight-bold">
                    <?php echo e(__('Description')); ?> : <br>
                  </div>
                  <small><?php echo e($journalEntry->description); ?></small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

  <script src="<?php echo e(asset('js/jquery.min.js')); ?> "></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"
    integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

  <script>
    function closeScript() {
      setTimeout(function() {
        window.open(window.location, '_self').close();
      }, 1000);
    }

    $(window).on('load', function() {
      var element = document.getElementById('boxes');
      var opt = {
        filename: '<?php echo e(AUth::user()->journalNumberFormat($journalEntry->journal_id, \Carbon\Carbon::parse($journalEntry->date)->format('Y'))); ?>',
        image: {
          type: 'jpeg',
          quality: 1
        },
        html2canvas: {
          scale: 4,
          dpi: 72,
          letterRendering: true
        },
        jsPDF: {
          unit: 'in',
          format: 'A4'
        }
      };
      html2pdf().set(opt).from(element).save().then(closeScript);
    });
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\PhpWebStudy-Data\server\www\accounting\resources\views/journalEntry/print.blade.php ENDPATH**/ ?>