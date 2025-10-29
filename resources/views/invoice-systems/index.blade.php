

@extends('layouts.admin')

@section('page-title')
  {{ __('Invoices System') }}
@endsection

@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item">{{ __('Invoices System') }}</li>
@endsection

@section('action-btn')
@endsection

@section('content')
<div class="card">
    <div class="card-body">
      <form>
        <div class="row g-2">
          <div class="col-3">
            <label class="form-label" for="date_from">{{ __('From Date') }}</label>
            <input class="form-control" name="date_from" type="date" value="{{ request()->query('date_from') }}">
          </div>

          <div class="col-3">
            <label class="form-label" for="date_to">{{ __('To Date') }}</label>
            <input class="form-control" name="date_to" type="date" value="{{ request()->query('date_to') }}">
          </div>

          <div class="col-3">
            <label class="form-label" for="branch">{{ __('Branch') }}</label>
            <select class="form-control" id="branch" name="branch">
              <option disabled selected>{{ __('Please Select') }}</option>
              @foreach (Utility::getBranches() as $branch)
                <option {{ request()->query('branch') == $branch->id ? 'selected' : '' }} value="{{ $branch->id }}">
                  {{ $branch->name }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-3 d-flex align-items-end">
            <button class="btn btn-primary me-2" type="submit">{{ __('Search') }}</button>
            @if (request()->anyFilled(['date_from', 'date_to', 'branch']))
              <a class="btn btn-danger" href="{{ route('invoices-system.index') }}">{{ __('Reset') }}</a>
            @endif
          </div>
        </div>
      </form>
    </div>
  </div>

  {{-- ✅ Bulk send bar --}}
  <div class="mt-3" id="bulkActionBar" style="display: none;">
    <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded border">
      <span><strong id="selectedCount">0</strong> {{ __('invoices selected') }}</span>
      <div>
        <form id="bulkSendForm" action="{{ route('invoices-system.bulk-send', ['main_type' => $mainType]) }}" method="POST">
          @csrf
          <input type="hidden" name="invoice_ids" id="selectedInvoices">
          <button type="submit" class="btn btn-success">{{ __('Send to ETA') }}</button>
          <button type="button" id="cancelSelection" class="btn btn-secondary">{{ __('Cancel') }}</button>
        </form>
      </div>
    </div>
  </div>

  <div class="row mt-1">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th><input type="checkbox" id="selectAll"></th>
                  <th>{{ __('Invoice Number') }}</th>
                  <th>{{ __('Date') }}</th>
                  <th>{{ __('Service') }}</th>
                  <th>{{ __('Client') }}</th>
                  <th>{{ __('Total') }}</th>
                  <th>{{ __('Submission Id') }}</th>
                  <th>{{ __('Internal Id') }}</th>
                  <th>{{ __('Status') }}</th>
                  <th>{{ __('Action') }}</th>
                </tr>
              </thead>
              <tbody class="font-style">
                @foreach ($data as $invoice)
                  <tr>
                    @if(!$invoice->submission_id)
                        <td><input type="checkbox" class="invoiceCheckbox" value="{{ $invoice->id }}"></td>
                    @else
                        <td></td>
                    @endif
                    <td>{{ $invoice->invoice_number }}</td>
                    <td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('Y-m-d H:i:s') }}</td>
                    <td>{{ $invoice->service }}</td>
                    <td>{{ $invoice->user_name }}</td>
                    <td>{{ $invoice->invoice_total }}</td>
                    <td>{{ $invoice->submission_id ?? '-' }}</td>
                    <td>{{ $invoice->internal_id ?? '-' }}</td>
                    <td>
                      @if ($invoice->status == 0)
                        {{ __('Pending') }}
                      @else
                        {{ __('Confirmed') }}
                      @endif
                    </td>
                    <td class="Action d-flex">
                        <div class="action-btn bg-primary ms-2">
                            <a class="mx-3 btn btn-sm align-items-center" data-original-title="{{ __('Show') }}"
                              data-title="{{ __('Show Invoice') }}" href="{{ route('invoices-system.show', $invoice->id) }}"
                              title="{{ __('Show') }}">
                              <i class="ti ti-eye text-white"></i>
                            </a>
                          </div>

                      @if ($invoice->status == 0)
                        <div class="action-btn bg-success ms-2">
                          <a class="mx-3 btn btn-sm align-items-center"
                            href="{{ route('invoices-system.confirm', $invoice->id) }}">
                            <i class="ti ti-check text-white"></i>
                          </a>
                        </div>
                      @elseif (!$invoice->submission_id)
                        <div class="action-btn bg-primary ms-2">
                          <a class="mx-3 btn btn-sm btn-success align-items-center"
                            href="{{ route('viewBranchInvoice.send', ['invoiceId' => $invoice->id , 'main_type' => $mainType]) }}">
                            <i class="ti ti-send text-white"></i>
                          </a>
                        </div>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          <div class="mt-3 d-flex justify-content-end">
            {{ $data->links() }}
          </div>
        </div>
      </div>
    </div>
  </div>
{{-- ✅ Add jQuery --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
  $(document).ready(function () {
    console.log("✅ jQuery loaded and script running");

    const $selectAll = $('#selectAll');
    const $checkboxes = $('.invoiceCheckbox');
    const $bulkBar = $('#bulkActionBar');
    const $selectedCount = $('#selectedCount');
    const $selectedInvoicesInput = $('#selectedInvoices');
    const $cancelBtn = $('#cancelSelection');

    function updateSelection() {
      const selected = $checkboxes.filter(':checked').map(function () {
        return $(this).val();
      }).get();

      $selectedCount.text(selected.length);
      $selectedInvoicesInput.val(selected.join(','));
      $bulkBar.toggle(selected.length > 0);
    }

    $selectAll.on('change', function () {
      $checkboxes.prop('checked', this.checked);
      updateSelection();
    });

    $checkboxes.on('change', updateSelection);

    $cancelBtn.on('click', function () {
      $checkboxes.prop('checked', false);
      $selectAll.prop('checked', false);
      updateSelection();
    });
  });
</script>
  @endsection


