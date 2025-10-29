@extends('layouts.admin')
@section('page-title')
  {{ __('Invoice Edit') }}
@endsection

@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
  <li class="breadcrumb-item"><a href="{{ route('invoice.index') }}">{{ __('Invoice') }}</a></li>
  <li class="breadcrumb-item">{{ __('Invoice Edit') }}</li>
@endsection
@push('script-page')
  <script src="{{ asset('js/jquery-ui.min.js') }}"></script>
  <script src="{{ asset('js/jquery.repeater.min.js') }}"></script>
  <script>
    var selector = "body";
    if ($(selector + " .repeater").length) {
      var $dragAndDrop = $("body .repeater tbody").sortable({
        handle: '.sort-handler'
      });
      var $repeater = $(selector + ' .repeater').repeater({
        initEmpty: true,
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
          // if($('.select2').length) {
          //     $('.select2').select2();
          // }
        },
        hide: function(deleteElement) {


          $(this).slideUp(deleteElement);
          $(this).remove();
          var inputs = $(".amount");
          var subTotal = 0;
          for (var i = 0; i < inputs.length; i++) {
            subTotal = parseFloat(subTotal) + parseFloat($(inputs[i]).html());
          }
          $('.subTotal').html(subTotal.toFixed(2));
          $('.totalAmount').html(subTotal.toFixed(2));

        },
        ready: function(setIndexes) {
          $dragAndDrop.on('drop', setIndexes);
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

    $(document).on('change', '#customer', function() {
      $('#customer_detail').removeClass('d-none');
      $('#customer_detail').addClass('d-block');
      $('#customer-box').removeClass('d-block');
      $('#customer-box').addClass('d-none');
      var id = $(this).val();
      var url = $(this).data('url');
      $.ajax({
        url: url,
        type: 'POST',
        headers: {
          'X-CSRF-TOKEN': jQuery('#token').val()
        },
        data: {
          'id': id
        },
        cache: false,
        success: function(data) {
          if (data != '') {
            $('#customer_detail').html(data);
          } else {
            $('#customer-box').removeClass('d-none');
            $('#customer-box').addClass('d-block');
            $('#customer_detail').removeClass('d-block');
            $('#customer_detail').addClass('d-none');
          }
        },

      });
    });

    $(document).on('click', '#remove', function() {
      $('#customer-box').removeClass('d-none');
      $('#customer-box').addClass('d-block');
      $('#customer_detail').removeClass('d-block');
      $('#customer_detail').addClass('d-none');
    })

    $(document).on('change', '.item', function() {
      changeItem($(this));
    });

    var invoice_id = '{{ $invoice->id }}';

    function changeItem(element) {


      var iteams_id = element.val();


      var url = element.data('url');
      var el = element;
      $.ajax({
        url: url,
        type: 'POST',
        headers: {
          'X-CSRF-TOKEN': jQuery('#token').val()
        },
        data: {
          'product_id': iteams_id
        },
        cache: false,
        success: function(data) {
          var item = JSON.parse(data);

          $.ajax({
            url: '{{ route('invoice.items') }}',
            type: 'GET',
            headers: {
              'X-CSRF-TOKEN': jQuery('#token').val()
            },
            data: {
              'invoice_id': invoice_id,
              'product_id': iteams_id,
            },
            cache: false,
            success: function(data) {
              var invoiceItems = JSON.parse(data);


              if (invoiceItems != null) {


                var amount = (invoiceItems.price * invoiceItems.quantity);

                $(el.parent().parent().find('.quantity')).val(invoiceItems.quantity);
                $(el.parent().parent().find('.price')).val(invoiceItems.price);
                $(el.parent().parent().find('.discount')).val(invoiceItems.discount);
                $('.pro_description').text(invoiceItems.description);
                $(el.parent().parent().find('.tax_code')).val(invoiceItems.tax_code);

              } else {
                $(el.parent().parent().find('.quantity')).val(1);
                $(el.parent().parent().find('.price')).val(item.product.sale_price);
                $(el.parent().parent().find('.discount')).val(0);
                $(el.parent().parent().find('.pro_description')).val(item.product.sale_price);
                $('.pro_description').text(item.product.sale_price);
                $(el.parent().parent().find('.tax_code')).html(item.tax_code);


              }


              var taxes = '';
              var tax = [];

              var totalItemTaxRate = 0;
              for (var i = 0; i < item.taxes.length; i++) {
                taxes += '<span class="badge bg-primary p-2 px-3 rounded mt-1 mr-1">' + item.taxes[i].name +
                  ' ' + '(' + item.taxes[i].rate + '%)' + '</span>';
                tax.push(item.taxes[i].id);
                totalItemTaxRate += parseFloat(item.taxes[i].rate);
              }

              if (invoiceItems != null) {
                var itemTaxPrice = parseFloat((totalItemTaxRate / 100) * (invoiceItems.price * invoiceItems
                  .quantity));
              } else {
                var itemTaxPrice = parseFloat((totalItemTaxRate / 100) * (item.product.sale_price * 1));
              }

              $(el.parent().parent().find('.itemTaxPrice')).val(itemTaxPrice.toFixed(2));
              $(el.parent().parent().find('.itemTaxRate')).val(totalItemTaxRate.toFixed(2));
              $(el.parent().parent().find('.taxes')).html(taxes);
              $(el.parent().parent().find('.tax')).val(tax);
              $(el.parent().parent().find('.unit')).html(item.unit);



              if (invoiceItems != null) {
                $(el.parent().parent().find('.amount')).html(amount);
              } else {
                $(el.parent().parent().find('.amount')).html(item.totalAmount);
              }

              var inputs = $(".amount");
              var subTotal = 0;
              for (var i = 0; i < inputs.length; i++) {
                subTotal = parseFloat(subTotal) + parseFloat($(inputs[i]).html());
              }
              $('.subTotal').html(subTotal.toFixed(2));

              var totalItemDiscountPrice = 0;
              var itemDiscountPriceInput = $('.discount');

              for (var k = 0; k < itemDiscountPriceInput.length; k++) {

                totalItemDiscountPrice += parseFloat(itemDiscountPriceInput[k].value);
              }


              var totalItemPrice = 0;
              var priceInput = $('.price');
              for (var j = 0; j < priceInput.length; j++) {
                totalItemPrice += parseFloat(priceInput[j].value);
              }

              var totalItemTaxPrice = 0;
              var itemTaxPriceInput = $('.itemTaxPrice');
              for (var j = 0; j < itemTaxPriceInput.length; j++) {
                totalItemTaxPrice += parseFloat(itemTaxPriceInput[j].value);
              }

              $('.totalTax').html(totalItemTaxPrice.toFixed(2));
              $('.totalAmount').html((parseFloat(subTotal) - parseFloat(totalItemDiscountPrice) + parseFloat(
                totalItemTaxPrice)).toFixed(2));
              $('.totalDiscount').html(totalItemDiscountPrice.toFixed(2));

            }
          });


        },
      });
    }

    $(document).on('keyup', '.quantity', function() {
      var quntityTotalTaxPrice = 0;

      var el = $(this).parent().parent().parent().parent();
      var quantity = $(this).val();
      var price = $(el.find('.price')).val();
      var discount = $(el.find('.discount')).val();

      var totalItemPrice = (quantity * price);
      var amount = (totalItemPrice);
      $(el.find('.amount')).html(amount);

      var totalItemTaxRate = $(el.find('.itemTaxRate')).val();
      var itemTaxPrice = parseFloat((totalItemTaxRate / 100) * (totalItemPrice));
      $(el.find('.itemTaxPrice')).val(itemTaxPrice.toFixed(2));


      var totalItemTaxPrice = 0;
      var itemTaxPriceInput = $('.itemTaxPrice');
      for (var j = 0; j < itemTaxPriceInput.length; j++) {
        totalItemTaxPrice += parseFloat(itemTaxPriceInput[j].value);
      }


      var inputs = $(".amount");
      var subTotal = 0;
      for (var i = 0; i < inputs.length; i++) {
        subTotal = parseFloat(subTotal) + parseFloat($(inputs[i]).html());
      }
      $('.subTotal').html(subTotal.toFixed(2));
      $('.totalTax').html(totalItemTaxPrice.toFixed(2));

      $('.totalAmount').html((parseFloat(subTotal) + parseFloat(totalItemTaxPrice)).toFixed(2));

    })


    $(document).on('keyup', '.price', function() {

      var el = $(this).parent().parent().parent().parent();
      var price = $(this).val();
      var quantity = $(el.find('.quantity')).val();
      var discount = $(el.find('.discount')).val();
      var totalItemPrice = (quantity * price);

      var amount = (totalItemPrice);
      $(el.find('.amount')).html(amount);


      var totalItemTaxRate = $(el.find('.itemTaxRate')).val();
      var itemTaxPrice = parseFloat((totalItemTaxRate / 100) * (totalItemPrice));
      $(el.find('.itemTaxPrice')).val(itemTaxPrice.toFixed(2));


      var totalItemTaxPrice = 0;
      var itemTaxPriceInput = $('.itemTaxPrice');
      for (var j = 0; j < itemTaxPriceInput.length; j++) {
        totalItemTaxPrice += parseFloat(itemTaxPriceInput[j].value);
      }


      var inputs = $(".amount");
      var subTotal = 0;
      for (var i = 0; i < inputs.length; i++) {
        subTotal = parseFloat(subTotal) + parseFloat($(inputs[i]).html());
      }
      $('.totalTax').html(totalItemTaxPrice.toFixed(2));

      $('.subTotal').html(subTotal.toFixed(2));
      $('.totalAmount').html((parseFloat(subTotal) + parseFloat(totalItemTaxPrice)).toFixed(2));

    })

    $(document).on('keyup', '.discount', function() {
      var el = $(this).parent().parent().parent().parent();
      var discount = $(this).val();
      var price = $(el.find('.price')).val();

      var quantity = $(el.find('.quantity')).val();
      var totalItemPrice = (quantity * price);

      var totalItemTaxRate = $(el.find('.itemTaxRate')).val();
      var itemTaxPrice = parseFloat((totalItemTaxRate / 100) * (totalItemPrice));
      $(el.find('.itemTaxPrice')).val(itemTaxPrice.toFixed(2));


      var totalItemTaxPrice = 0;
      var itemTaxPriceInput = $('.itemTaxPrice');
      for (var j = 0; j < itemTaxPriceInput.length; j++) {
        totalItemTaxPrice += parseFloat(itemTaxPriceInput[j].value);
      }


      var totalItemDiscountPrice = 0;
      var itemDiscountPriceInput = $('.discount');

      for (var k = 0; k < itemDiscountPriceInput.length; k++) {

        totalItemDiscountPrice += parseFloat(itemDiscountPriceInput[k].value);
      }

      var amount = (totalItemPrice);
      $(el.find('.amount')).html(amount);

      var inputs = $(".amount");
      var subTotal = 0;
      for (var i = 0; i < inputs.length; i++) {
        subTotal = parseFloat(subTotal) + parseFloat($(inputs[i]).html());
      }
      $('.subTotal').html(subTotal.toFixed(2));
      $('.totalDiscount').html(totalItemDiscountPrice.toFixed(2));
      $('.totalTax').html(totalItemTaxPrice.toFixed(2));

      $('.totalAmount').html((parseFloat(subTotal) - parseFloat(totalItemDiscountPrice) + parseFloat(
        totalItemTaxPrice)).toFixed(2));
    })

    $(document).on('click', '[data-repeater-create]', function() {
      $('.item :selected').each(function() {
        var id = $(this).val();
        $(".item option[value=" + id + "]").prop("disabled", true);
      });
    })

    $('.delete_item').click(function() {
      if (confirm('Are you sure you want to delete this element?')) {
        var el = $(this).parent().parent();
        var id = $(el.find('.id')).val();

        $.ajax({
          url: '{{ route('invoice.product.destroy') }}',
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
    });
  </script>
@endpush
@section('content')
  {{--    @dd($invoice) --}}
  <div class="row">
    {{ Form::model($invoice, ['route' => ['invoice.update', ['invoice' => $invoice->id, 'main_type' => request()->query('main_type', 1)]], 'method' => 'PUT', 'class' => 'w-100']) }}
    <div class="col-12">
      <input id="token" name="_token" type="hidden" value="{{ csrf_token() }}">
      <div class="card">
        <div class="card-body">
          <div class="row">
            @if ($invoice->customer_type == 2)
              <div class="col-md-6">
                <div class="form-group" id="customer-box">
                  {{ Form::label('customer_id', __('Vendors'), ['class' => 'form-label']) }}
                  {{ Form::select('customer_id', $vendors, null, ['class' => 'form-control select ', 'id' => 'customer', 'data-url' => route('invoice.vendor'), 'required' => 'required']) }}
                </div>
                <div class="d-none" id="customer_detail">
                </div>
              </div>
            @else
              <div class="col-md-6">
                <div class="form-group" id="customer-box">
                  {{ Form::label('customer_id', __('Customer'), ['class' => 'form-label']) }}
                  {{ Form::select('customer_id', $customers, null, ['class' => 'form-control select ', 'id' => 'customer', 'data-url' => route('invoice.customer'), 'required' => 'required']) }}
                </div>
                <div class="d-none" id="customer_detail">
                </div>
              </div>
            @endif
            <div class="col-md-6">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    {{ Form::label('issue_date', __('Issue Date'), ['class' => 'form-label']) }}
                    <div class="form-icon-user">
                      {{ Form::date('issue_date', null, ['class' => 'form-control', 'required' => 'required']) }}

                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    {{ Form::label('due_date', __('Due Date'), ['class' => 'form-label']) }}
                    <div class="form-icon-user">
                      {{ Form::date('due_date', null, ['class' => 'form-control', 'required' => 'required']) }}
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    {{ Form::label('invoice_number', __('Invoice Number'), ['class' => 'form-label']) }}
                    <div class="form-icon-user">
                      <input class="form-control" readonly type="text" value="{{ $invoice_number }}">
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  {{ Form::label('category_id', __('Category'), ['class' => 'form-label']) }}
                  {{ Form::select('category_id', $category, null, ['class' => 'form-control select', 'required' => 'required']) }}
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    {{ Form::label('invoice_type', __('Invoie Type'), ['class' => 'form-label']) }}
                    {{ Form::select('invoice_type_id', $invoiceTypes, null, ['class' => 'form-control select', 'required' => 'required']) }}
                  </div>
                </div>

                @if (!applyBranch())
                  <div class="col-md-6">
                    <div class="form-group">
                      {{ Form::label('branch_id', __('Branch'), ['class' => 'form-label']) }}
                      {{ Form::select('branch_id', $branches, null, ['class' => 'form-control select', 'required' => 'required']) }}
                    </div>
                  </div>
                @else
                  <div class="col-md-6">
                    <div class="form-group">
                      {{ Form::label('branch_id', __('Branch'), ['class' => 'form-label']) }}
                      {{ Form::select('branch_id', $branches, null, ['class' => 'form-control select', 'required' => 'required', 'disabled']) }}
                    </div>
                  </div>
                  <input name="branch_id" type="hidden" value="{{ applyBranch() }}">
                @endif

                <div class="col-md-6">
                  <div class="form-group">
                    {{ Form::label('ref_number', __('Ref Number'), ['class' => 'form-label']) }}
                    <div class="form-icon-user">
                      <span><i class="ti ti-joint"></i></span>
                      {{ Form::text('ref_number', null, ['class' => 'form-control']) }}
                    </div>
                  </div>
                </div>
                {{--                                <div class="col-md-6"> --}}
                {{--                                    <div class="form-check custom-checkbox mt-4"> --}}
                {{--                                        <input class="form-check-input" type="checkbox" name="discount_apply" id="discount_apply" {{$invoice->discount_apply==1?'checked':''}}> --}}
                {{--                                        <label class="form-check-label" for="discount_apply">{{__('Discount Apply')}}</label> --}}
                {{--                                    </div> --}}
                {{--                                </div> --}}

                @if (!$customFields->isEmpty())
                  <div class="col-md-6">
                    <div class="tab-pane fade show" id="tab-2" role="tabpanel">
                      @include('customFields.formBuilder')
                    </div>
                  </div>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <h5 class=" d-inline-block mb-4">{{ __('Product & Services') }}</h5>
      <div class="card repeater" data-value='{!! json_encode($invoice->items) !!}'>
        <div class="item-section py-2">
          <div class="row justify-content-between align-items-center">
            <div class="col-md-12 d-flex align-items-center justify-content-between justify-content-md-end">
              <div class="all-button-box me-2">
                <a class="btn btn-primary" data-bs-toggle="modal" data-repeater-create="" data-target="#add-bank"
                  href="#">
                  <i class="ti ti-plus"></i> {{ __('Add item') }}
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="card-body table-border-style">
          <div class="table-responsive">
            <table class="table mb-0 table-custom-style" data-repeater-list="items" id="sortable-table">
              <thead>
                <tr>
                  <th>{{ __('Items') }}</th>
                  <th>{{ __('Tax Code') }}</th>
                  <th>{{ __('Quantity') }}</th>
                  <th>{{ __('Price') }} </th>
                  <th>{{ __('Tax') }}</th>
                  <th>{{ __('Discount') }}</th>
                  <th class="text-end">{{ __('Amount') }} </th>
                  <th></th>
                </tr>
              </thead>
              <tbody class="ui-sortable" data-repeater-item>
                <tr>
                  {{ Form::hidden('id', null, ['class' => 'form-control id']) }}
                  <td class="form-group pt-0" width="25%">
                    {{-- {{ Form::select('item', $product_services, null, ['class' => 'form-control item select', 'data-url' => route('invoice.product')]) }} --}}
                    <input class="form-control item" data-url="{{ route('invoice.productdata') }}"
                      id="{{ time() }}" list="products" name="item" type="list" type="text" />
                    <datalist id="products">
                      @foreach ($product_services as $id => $name)
                        <option label="{{ $name }}" value="{{ $id . '-' . $name }}">{{ $name }}
                        </option>
                      @endforeach
                    </datalist>

                  </td>

                  <td>

                    <div class="form-group price-input input-group search-form">
                      {{ Form::text('tax_code', '', ['class' => 'form-control tax_code', 'required' => 'required', 'placeholder' => __('Tax Code'), 'required' => 'required']) }}
                    </div>
                  </td>

                  <td>

                    <div class="form-group price-input input-group search-form">
                      {{ Form::text('quantity', null, ['class' => 'form-control quantity', 'required' => 'required', 'placeholder' => __('Qty'), 'required' => 'required']) }}
                      <span class="unit input-group-text bg-transparent"></span>
                    </div>
                  </td>
                  <td>
                    <div class="form-group price-input input-group search-form">
                      {{ Form::text('price', null, ['class' => 'form-control price', 'required' => 'required', 'placeholder' => __('Price'), 'required' => 'required']) }}
                      <span class="input-group-text bg-transparent">{{ \Auth::user()->currencySymbol() }}</span>
                    </div>
                  </td>
                  <td>
                    <div class="form-group">
                      <div class="input-group colorpickerinput">
                        <div class="taxes"></div>
                        {{ Form::hidden('tax', '', ['class' => 'form-control tax']) }}
                        {{ Form::hidden('itemTaxPrice', '', ['class' => 'form-control itemTaxPrice']) }}
                        {{ Form::hidden('itemTaxRate', '', ['class' => 'form-control itemTaxRate']) }}
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="form-group price-input input-group search-form">
                      {{ Form::text('discount', null, ['class' => 'form-control discount', 'required' => 'required', 'placeholder' => __('Discount')]) }}
                      <span class="input-group-text bg-transparent">{{ \Auth::user()->currencySymbol() }}</span>
                    </div>
                  </td>
                  <td class="text-end amount">0.00</td>

                  <td>
                    @can('delete invoice product')
                      <a class="ti ti-trash text-white text-danger delete_item" data-repeater-delete href="#"></a>
                    @endcan
                  </td>
                </tr>
                <tr>
                  <td colspan="2">
                    <div class="form-group">
                      {{ Form::textarea('description', null, ['class' => 'form-control pro_description', 'rows' => '2', 'placeholder' => __('Description')]) }}
                    </div>
                  </td>
                  <td colspan="5"></td>
                </tr>
              </tbody>
              <tfoot>
                <tr>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td></td>
                  <td><strong>{{ __('Sub Total') }} ({{ \Auth::user()->currencySymbol() }})</strong></td>
                  <td class="text-end subTotal">0.00</td>
                  <td></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td></td>
                  <td><strong>{{ __('Discount') }} ({{ \Auth::user()->currencySymbol() }})</strong></td>
                  <td class="text-end totalDiscount">0.00</td>
                  <td></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td></td>
                  <td><strong>{{ __('Tax') }} ({{ \Auth::user()->currencySymbol() }})</strong></td>
                  <td class="text-end totalTax">0.00</td>
                  <td></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td class="blue-text"><strong>{{ __('Total Amount') }}
                      ({{ \Auth::user()->currencySymbol() }})</strong></td>
                  <td class="text-end totalAmount blue-text">0.00</td>
                  <td></td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <input class="btn btn-light" onclick="location.href = '{{ route('invoice.index') }}';" type="button"
        value="{{ __('Cancel') }}">
      <input class="btn  btn-primary" type="submit" value="{{ __('Update') }}">
    </div>
    {{ Form::close() }}
  </div>
@endsection
