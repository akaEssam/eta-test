{{ Form::open(['url' => url('EG-Invoice/e-invoices/submit'), 'method' => 'post']) }}
<div class="modal-body">
    @csrf

    <span class="section">{{ __('clientInformation') }}</span>

    <div class="field item form-group">
        <label class="col-form-label col-md-3 col-sm-3  label-align">{{ __('clientType') }}<span
                class="required">*</span></label>
        <div class="col-md-9 col-sm-9">
            <select class="form-control" name="client_type" required="required" id="clientType">
                <option>{{ __('choose_option') }}</option>
                <option value="C">{{ __('company') }}</option>
                <option value="P">{{ __('person') }}</option>
                <option value="F">{{ __('foreign') }}</option>
            </select>
        </div>
    </div>

    <div class="field item form-group">
        <label class="col-form-label col-md-3 col-sm-3 label-align">{{ trans('receiver_name') }}<span
                class="required">*</span></label>
        <div class="col-md-9 col-sm-9">
            <select name="clients" id="clients" class="form-control" disabled>
            </select>
        </div>
    </div>

    <div class="field item form-group">
        <label class="col-form-label col-md-3 col-sm-3  label-align">{{ __('ID') }}<span
                class="required">*</span></label>
        <div class="col-md-9 col-sm-9">
            <input id="id" class="form-control" name="id" value="{{ old('id') }}" placeholder="1234566"
                disabled />
        </div>
    </div>


    <span class="section">{{ __('addressInformation') }}</span>
    <div class="row">
        <div class="col-4">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('regionCity') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="regionCity" name="regionCity" value="{{ old('regionCity') }}"
                        placeholder="nasr city" required="required" />
                </div>
            </div>
        </div>

        <div class="col-4">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('street') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="street" name="street" value="{{ old('street') }}"
                        placeholder="{{ trans('street') }}" required="required" />
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('buildingNumber') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="buildingNumber" name="buildingNumber"
                        value="{{ old('buildingNumber') }}" placeholder="{{ trans('buildingNumber') }}"
                        required="required" />
                </div>
            </div>
        </div>

        <div class="col-4">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('floor') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="floor" name="floor" value="{{ old('floor') }}"
                        placeholder="{{ trans('floor') }}" required="required" />
                </div>
            </div>
        </div>

        <div class="col-4">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('room') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="room" name="room" value="{{ old('room') }}"
                        placeholder="{{ trans('room') }}" required="required" />
                </div>
            </div>
        </div>

        <div class="col-4">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('landmark') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="landmark" name="landmark" value="{{ old('landmark') }}"
                        placeholder="{{ trans('landmark') }}" required="required" />
                </div>
            </div>
        </div>

        <div class="col-4">
            <div class="field item form-group">
                <label
                    class="col-form-label col-md-3 col-sm-3 label-align">{{ __('additionalInformation') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="additionalInformation" name="additionalInformation"
                        value="{{ old('additionalInformation') }}"
                        placeholder="{{ trans('additionalInformation') }}" required="required" />
                </div>
            </div>
        </div>
    </div>

    <span class="section">{{ trans('products') }}</span>
    <button id="addProduct" type="button" class="btn btn-primary">+</button>

    <div id="products">

        <div class="productBox">

            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ trans('productType') }}<span
                        class="required">*</span></label>
                <div class="col-md-6 col-sm-6">
                    <select class="form-control productTypes" id="productTypes" name="products_types[]">
                        <option value="none" >{{ __('choose_option') }}</option>
                        <option value="EGS">EGS</option>
                        <option value="GS1">GS1</option>
                    </select>
                </div>
            </div>

            {{-- <div class="field item form-group GSProduct">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ trans('product') }}<span
                        class="required">*</span></label>
                <div class="col-md-6 col-sm-6">
                    <select name="products_codes[]" class="form-control itemCodesArray ">
                        {{-- <option   value="none" disabled selected>{{ __('Choose product') }}</option> --}}
                        {{-- @foreach ($gpc_codes as $code)
                            <option id="{{ $code->code }}" value="{{ $code->code }}">
                                {{ $code->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div> --}}

            <div class="field item form-group EGSProducts">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ trans('product') }}<span
                        class="required">*</span></label>
                <div class="col-md-6 col-sm-6">
                    <select name="products_codes[]" class="form-control itemCodesArray">
                        {{-- <option  value="none" disabled selected>{{ __('Choose product') }}</option> --}}
                        @foreach ($codes['result'] as $code)
                            <option id="{{ $code['itemCode'] }}" value="{{ $code['itemCode'] }}">
                                {{ $code['codeNamePrimaryLang'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3  label-align">{{ trans('quantity') }}<span
                        class="required">*</span></label>
                <div class="col-md-6 col-sm-6">
                    <input type="text" type="number" class="form-control quantities" name="quantity[]">
                </div>
            </div>

            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3  label-align">{{ trans('price') }}<span
                        class="required">*</span></label>
                <div class="col-md-6 col-sm-6">
                    <input type="text" type="number" class="form-control prices" name="price[]">
                </div>
            </div>

            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3  label-align">{{ trans('discount') }}<span
                        class="required">*</span></label>
                <div class="col-md-6 col-sm-6">
                    <input type="text" type="number" class="form-control discounts" name="discount[]"
                        value="0">
                </div>
            </div>

            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3  label-align">{{ trans('valueDifference') }}<span
                        class="required">*</span></label>
                <div class="col-md-6 col-sm-6">
                    <input type="text" type="number" class="form-control valueDifferences"
                        name="valueDifference[]" value="0">
                </div>
            </div>


            <div class="field item form-group">
              <label
                  class="col-form-label col-md-3 col-sm-3 label-align">{{ trans('tax') }}<span
                      class="required">*</span></label>
              <div class="col-md-6 col-sm-6">
                  <select name="main_tax[]" class="form-control maintaxId ">
                      <option disabled selected>{{ __('ChooseMainTax') }}</option>
                      @foreach ($taxesMain as $tax)
                          <option class="maintax" value="{{ $tax->id }}">
                              {{ $tax->title_en }}</option>
                      @endforeach
                  </select>
              </div>
          </div>


          <div class="field item form-group sub_taxes">
              <label
                  class="col-form-label col-md-3 col-sm-3  label-align">{{ trans('subTaxvalue') }}<span
                      class="required">*</span></label>
              <div class="col-md-6 col-sm-6">

              </div>
          </div>

            <div class="field item form-group sub_taxes_value">
                <label
                    class="col-form-label col-md-3 col-sm-3  label-align">{{ trans('totalTaxableFees') }}<span
                        class="required">*</span></label>
                <div class="col-md-6 col-sm-6">
                    <input   type="number" class="form-control taxvalues"
                        name="sub_taxes_value[]" value="0">
                </div>
            </div>
            <hr>
        </div>

        {{--
  <div class="productBox">

    <div class="field item form-group">
      <label class="col-form-label col-md-3 col-sm-3 label-align">{{ trans('product') }}<span class="required">*</span></label>
  <div class="col-md-6 col-sm-6">
    <select name="products_codes[]" class="form-control">
      <option disabled selected>{{ __('Choose product') }}</option>
      @foreach ($codes['result'] as $code)
      <option value="{{ $code['itemCode'] }}">
        {{ $code['codeNamePrimaryLang'] }}
      </option>
      @endforeach
    </select>
  </div>


  <div class="field item form-group">
    <label class="col-form-label col-md-3 col-sm-3  label-align">{{ trans('quantity') }}<span class="required">*</span></label>
    <div class="col-md-6 col-sm-6">
      <input type="text" type="number" class="form-control" name="quantity[]">
    </div>
  </div>

  <div class="field item form-group">
    <label class="col-form-label col-md-3 col-sm-3  label-align">{{ trans('price') }}<span class="required">*</span></label>
    <div class="col-md-6 col-sm-6">
      <input type="text" type="number" class="form-control" name="price[]">
    </div>
  </div>

  <div class="field item form-group">
    <label class="col-form-label col-md-3 col-sm-3  label-align">{{ trans('discount') }}<span class="required">*</span></label>
    <div class="col-md-6 col-sm-6">
      <input type="text" type="number" class="form-control" name="discount[]" value="0">
    </div>
  </div>

  <div class="field item form-group">
    <label class="col-form-label col-md-3 col-sm-3  label-align">{{ trans('valueDifference') }}<span class="required">*</span></label>
    <div class="col-md-6 col-sm-6">
      <input type="text" type="number" class="form-control" name="valueDifference[]" value="0">
    </div>
  </div>

  <div class="field item form-group">
    <label class="col-form-label col-md-3 col-sm-3  label-align">{{ trans('totalTaxableFees') }}<span class="required">*</span></label>
    <div class="col-md-6 col-sm-6">
      <input type="text" type="number" class="form-control" name="totalTaxableFees[]" value="0">
    </div>
  </div>
  <hr>
</div> --}}

    </div>
    <hr>

    <span class="section">{{ __('salesInformation') }}</span>
    <div class="row">
        <div class="col-6">
            <div class="field item form-group">
                <label
                    class="col-form-label col-md-3 col-sm-3 label-align">{{ __('purchaseOrderReference') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="purchaseOrderReference" name="purchaseOrderReference"
                        value="{{ old('purchaseOrderReference') }}"
                        placeholder="{{ trans('purchaseOrderReference') }}" />
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="field item form-group">
                <label
                    class="col-form-label col-md-3 col-sm-3 label-align">{{ __('purchaseOrderDescription') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="purchaseOrderDescription" name="purchaseOrderDescription"
                        value="{{ old('purchaseOrderDescription') }}"
                        placeholder="{{ trans('purchaseOrderDescription') }}" />
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('salesOrderReference') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="salesOrderReference" name="salesOrderReference"
                        value="{{ old('salesOrderReference') }}"
                        placeholder="{{ trans('salesOrderReference') }}" />
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="field item form-group">
                <label
                    class="col-form-label col-md-3 col-sm-3 label-align">{{ __('salesOrderDescription') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="salesOrderDescription" name="salesOrderDescription"
                        value="{{ old('salesOrderDescription') }}"
                        placeholder="{{ trans('salesOrderDescription') }}" />
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="field item form-group">
                <label
                    class="col-form-label col-md-3 col-sm-3 label-align">{{ __('proformaInvoiceNumber') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" type="number" id="proformaInvoiceNumber"
                        name="proformaInvoiceNumber" value="{{ old('proformaInvoiceNumber') }}"
                        placeholder="{{ trans('proformaInvoiceNumber') }}" />
                </div>
            </div>
        </div>

    </div>
    <hr>

    <span class="section">{{ __('paymentInformation') }}</span>
    <div class="row">
        <div class="col-6">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('bankName') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="bankName" name="bankName" value="{{ old('bankName') }}"
                        placeholder="{{ trans('bankName') }}" />
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('bankAddress') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="bankAddress" name="bankAddress"
                        value="{{ old('bankAddress') }}" placeholder="{{ trans('bankAddress') }}" />
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('bankAccountNo') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" type="number" id="bankAccountNo" name="bankAccountNo"
                        value="{{ old('bankAccountNo') }}" placeholder="{{ trans('bankAccountNo') }}" />
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('bankAccountIBAN') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" type="number" id="bankAccountIBAN" name="bankAccountIBAN"
                        value="{{ old('bankAccountIBAN') }}" placeholder="{{ trans('bankAccountIBAN') }}" />
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('swiftCode') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="swiftCode" name="swiftCode" value="{{ old('swiftCode') }}"
                        placeholder="{{ trans('swiftCode') }}" />
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('terms') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="terms" name="terms" value="{{ old('terms') }}"
                        placeholder="{{ trans('terms') }}" />
                </div>
            </div>
        </div>
    </div>

    <span class="section">{{ __('deliveryInformation') }}</span>
    <div class="row">
        <div class="col-6">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('approach') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="approach" name="approach" value="{{ old('approach') }}"
                        placeholder="{{ trans('approach') }}" />
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('packaging') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="packaging" name="packaging" value="{{ old('packaging') }}"
                        placeholder="{{ trans('packaging') }}" />
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('dateValidity') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="dateValidity" name="dateValidity"
                        value="{{ old('dateValidity') }}" placeholder="{{ trans('dateValidity') }}" />
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('exportPort') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="exportPort" name="exportPort" value="{{ old('exportPort') }}"
                        placeholder="{{ trans('exportPort') }}" />
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('grossWeight') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="grossWeight" name="grossWeight"
                        value="{{ old('grossWeight') }}" placeholder="{{ trans('grossWeight') }}" />
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('netWeight') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" type="number" id="netWeight" name="netWeight"
                        value="{{ old('netWeight') }}" placeholder="{{ trans('netWeight') }}" />
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="field item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align">{{ __('terms') }}<span
                        class="required">*</span></label>
                <div class="col-md-9 col-sm-9">
                    <input class="form-control" id="deliveryTerms" name="deliveryTerms"
                        value="{{ old('deliveryTerms') }}" placeholder="{{ trans('terms') }}" />
                </div>
            </div>
        </div>

    </div>

    <div class="ln_solid">
        <div class="form-group">
            <br>
            <div class="col-md-6 offset-md-3">
                {{-- <button type='submit' class="btn btn-primary">{{ trans('save') }}</button> --}}
                <button id="submitButton" type='button' class="btn btn-primary">{{ trans('save') }}</button>
            </div>
        </div>
    </div>

</div>
{{ Form::close() }}


<!-- /page content -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $(".GSProduct").hide();
        $(".EGSProducts").hide();


        // Get Cliets based on type
        $("#clientType").change(function() {
            $("#clients").removeAttr('disabled');
            $("#id").removeAttr('disabled');

            let client_type = $("#clientType").val();
            $.ajax({
                type: "POST",
                url: "{{ url('EG-Invoice/getTypeClients') }}",
                data: {
                    '_token': "{{ csrf_token() }}",
                    'client_type': client_type,
                },
                success: function(response) {
                    $("#clients").empty();
                    $('#clients').append(
                        "<option value='0'>{{ __('choose_option') }}</option>");
                    $("#clients").append(response.data);
                }
            })
        })

        // Get Client Info
        $("#clients").change(function() {
            let client_id = $("#clients").val();
            $.ajax({
                type: "POST",
                url: "{{ url('EG-Invoice/getClientData') }}",
                data: {
                    '_token': "{{ csrf_token() }}",
                    'client_id': client_id,
                },
                success: function(response) {
                    // Clear inputs
                    $("#id").empty();
                    $("#regionCity").empty();
                    $("#street").empty();
                    $("#buildingNumber").empty();
                    $("#floor").empty();
                    $("#room").empty();
                    $("#landmark").empty();
                    $("#additionalInformation").empty();

                    // Add Customer Info
                    if (response.data.client_type == 'B') {
                        $("#id").val(response.data.commercial_register);
                    }
                    // else if (response.data.client_type == 'P')
                    // $("#id").val(response.data.identity_id);
                    // else
                    //   $("#id").val(response.data.identity_id);

                    $("#regionCity").val(response.data.region_city);
                    $("#street").val(response.data.street);
                    $("#buildingNumber").val(response.data.building_number);
                    $("#floor").val(response.data.floor);
                    $("#room").val(response.data.room);
                    $("#landmark").val(response.data.landmark);
                    $("#additionalInformation").val(response.data.additionalInformation);
                }
            })
        })

        // Get client by id
        $("#id").keyup(function() {
            let client_type = $("#clientType").val();
            let id = $("#id").val();
            $.ajax({
                type: "POST",
                url: "{{ url('getClientById') }}",
                data: {
                    '_token': "{{ csrf_token() }}",
                    'id': id,
                    'client_type': client_type,
                },
                success: function(response) {
                    // Clear inputs
                    // $("#id").empty();
                    $("#regionCity").empty();
                    $("#street").empty();
                    $("#buildingNumber").empty();
                    $("#floor").empty();
                    $("#room").empty();
                    $("#landmark").empty();
                    $("#additionalInformation").empty();

                    if (response.data.length == 0) {
                        $("#regionCity").empty();
                        $("#street").empty();
                        $("#buildingNumber").empty();
                        $("#floor").empty();
                        $("#room").empty();
                        $("#landmark").empty();
                        $("#additionalInformation").empty();
                    } else {
                        // Add Customer Info
                        $("#regionCity").val(response.data[0].region_city);
                        $("#street").val(response.data[0].street);
                        $("#buildingNumber").val(response.data[0].building_number);
                        $("#floor").val(response.data[0].floor);
                        $("#room").val(response.data[0].room);
                        $("#landmark").val(response.data[0].landmark);
                        $("#additionalInformation").val(response.data[0]
                            .additionalInformation);
                    }
                }
            })
        })



        // add products
        $('#addProduct').click(function() {
            $('.productBox').last().clone().appendTo('#products');

            $(".productTypes").each(function(i, item) {
                $(this).change(function() {
                    if ($(this).val() == 'EGS') {
                        $(this).parent().parent().next('.GSProduct').hide();
                        $(this).parent().parent().next('.EGSProducts').show();
                    } else if ($(this).val() == 'GS1') {
                        $(this).parent().parent().next('.GSProduct').show();
                        $(this).parent().parent().next('.EGSProducts').hide();
                    } else {
                        $(this).parent().parent().next('.GSProduct').hide();
                        $(this).parent().parent().next('.EGSProducts').hide();
                    }
                })
            });
        });

        // EGS vs GS1

        $('.productTypes').change(function() {
            if ($(this).val() == 'EGS') {

                $(".EGSProducts").css("display", "block");
                $(".GSProduct").css("display", "none");

            } else if ($(this).val() == 'GS1') {

                $(".EGSProducts").css("display", "none");
                $(".GSProduct").css("display", "block");
            }
        });


         // MainTax
         $('.maintaxId').change(function() {
                let MainTax = $(this);
                 $.ajax({
                    type: 'POST',
                    url: "{{ url('EG-Invoice/getsubtax') }}",
                    data: {
                        _token: "{{ csrf_token() }}",
                        main_tax_id: MainTax.val(),
                    },
                    success: function(response) {
                         let _nextItem = MainTax.parent().parent().next('.sub_taxes');
                        console.log(_nextItem)
                         _nextItem.html(response.data);
                        MainTax.parent().parent().next('.sub_taxes_value').show;
                        _nextItem.show();
                    }
                })
            })


            $product_ids = [];
            $("#submitButton").click(function() {
                /* Client Information */
                let clientType = $("#clientType").val();
                let clientName = $("#clients").val();
                let id = $("#id").val();


                /* Address Information */
                let regionCity = $("#regionCity").val();
                let street = $("#street").val();
                let buildingNumber = $("#buildingNumber").val();
                let floor = $("#floor").val();
                let room = $("#room").val();
                let landmark = $("#landmark").val();
                let additionalInformation = $("#additionalInformation").val();

                let general_main_tax = $("#general_main_tax").val();
                let apply_general_tax = $("#apply_general_tax").val();
                let GeneralTaxFees = $('#GeneralTaxFees').val();
                let invoice_version = $('#invoice_version').val();

                let client_id = $("#clients").val();

                /* Products Information */
                let productTypes = [];
                $('.productTypes').each(function(i, item) {
                    productTypes.push(item.value);
                });

                let itemCodes = $(".itemCodesArray option:selected").toArray().map(function(item) {
                    if (item.value.length != null && item.value != "Choose product") {
                        return item.value
                    }
                });

                console.log(itemCodes);
                let quantities = [];
                $('.quantities').each(function(i, item) {
                    quantities.push(item.value);
                });
                let prices = [];
                $('.prices').each(function(i, item) {
                    prices.push(item.value);
                });
                let discounts = [];
                $('.discounts').each(function(i, item) {
                    discounts.push(item.value);
                });
                let valueDifferences = [];
                $('.valueDifferences').each(function(i, item) {
                    valueDifferences.push(item.value);
                });
                let totalTaxableFees = [];
                $('.totalTaxableFees').each(function(i, item) {
                    totalTaxableFees.push(item.value);
                });
                let main_tax = [];
                $('.maintaxId').each(function(i, item) {
                    main_tax.push(item.value);
                });
                let subtasksoptions = [];
                console.log($('.subtasksoptions'))
                $('.subtasksoptions').each(function(i, item) {
                    subtasksoptions.push(item.value);
                });
                let sub_taxes_value = [];
                $('.taxvalues').each(function(i, item) {
                    sub_taxes_value.push(item.value);
                });

                /* Sales Information */
                let purchaseOrderReference = $('#purchaseOrderReference').val();
                let purchaseOrderDescription = $('#purchaseOrderDescription').val();
                let salesOrderReference = $('#salesOrderReference').val();
                let salesOrderDescription = $('#salesOrderDescription').val();
                let proformaInvoiceNumber = $('#proformaInvoiceNumber').val();

                /* Payment Information */
                let bankName = $('#bankName').val();
                let bankAddress = $('#bankAddress').val();
                let bankAccountNo = $('#bankAccountNo').val();
                let bankAccountIBAN = $('#bankAccountIBAN').val();
                let swiftCode = $('#swiftCode').val();
                let terms = $('#terms').val();


                /* Delivery Information */
                let approach = $('#approach').val();
                let packaging = $('#packaging').val();
                let dateValidity = $('#dateValidity').val();
                let exportPort = $('#exportPort').val();
                let grossWeight = $('#grossWeight').val();
                let netWeight = $('#netWeight').val();
                let deliveryTerms = $('#deliveryTerms').val();

                let body = {
                    _token: "{{ csrf_token() }}",
                    client_type: clientType,
                    clients: clientName,
                    client_id: client_id,
                    id: id,
                    regionCity: regionCity,
                    street: street,
                    buildingNumber: buildingNumber,
                    floor: floor,
                    room: room,
                    landmark: landmark,
                    additionalInformation: additionalInformation,
                    productTypes: productTypes,
                    products_codes: itemCodes,
                    quantity: quantities,
                    price: prices,
                    discount: discounts,
                    valueDifferences: valueDifferences,
                    totalTaxableFees: totalTaxableFees,
                    main_tax: main_tax,
                    subtasksoptions: subtasksoptions,
                    sub_taxes_value: sub_taxes_value,
                    purchaseOrderReference: purchaseOrderReference,
                    purchaseOrderDescription: purchaseOrderDescription,
                    salesOrderReference: salesOrderReference,
                    salesOrderDescription: salesOrderDescription,
                    proformaInvoiceNumber: proformaInvoiceNumber,
                    bankName: bankName,
                    bankAddress: bankAddress,
                    bankAccountNo: bankAccountNo,
                    bankAccountIBAN: bankAccountIBAN,
                    swiftCode: swiftCode,
                    terms: terms,
                    approach: approach,
                    packaging: packaging,
                    dateValidity: dateValidity,
                    exportPort: exportPort,
                    grossWeight: grossWeight,
                    netWeight: netWeight,
                    deliveryTerms: deliveryTerms,
                    // general_main_tax: general_main_tax,
                    // apply_general_tax: apply_general_tax,
                    // GeneralTaxFees: GeneralTaxFees,
                    invoice_version: invoice_version,
                };

                // console.log(body);

                $.ajax({
                type: "POST",
                url: "{{ url('EG-Invoice/invoices/submit') }}",
                data: body,
                success: function() {
                    location.replace('{{ url('EG-Invoice/invoices') }}');
                },
            })
            })



        // $product_ids = [];
        // $("#submitButton").click(function() {
        //     /* Client Information */
        //     let clientType = $("#clientType").val();
        //     let clientName = $("#clients").val();
        //     let id = $("#id").val();


        //     /* Address Information */
        //     let regionCity = $("#regionCity").val();
        //     let street = $("#street").val();
        //     let buildingNumber = $("#buildingNumber").val();
        //     let floor = $("#floor").val();
        //     let room = $("#room").val();
        //     let landmark = $("#landmark").val();
        //     let additionalInformation = $("#additionalInformation").val();


        //     /* Products Information */
        //     let productTypes = [];
        //     $('.productTypes').each(function(i, item) {
        //         productTypes.push(item.value);
        //     });
        //     let itemCodes = $(".itemCodesArray option:selected").toArray().map(function(item) {
        //         return item.id
        //     });
        //     let quantities = [];
        //     $('.quantities').each(function(i, item) {
        //         quantities.push(item.value);
        //     });
        //     let prices = [];
        //     $('.prices').each(function(i, item) {
        //         prices.push(item.value);
        //     });
        //     let discounts = [];
        //     $('.discounts').each(function(i, item) {
        //         discounts.push(item.value);
        //     });
        //     let valueDifferences = [];
        //     $('.valueDifferences').each(function(i, item) {
        //         valueDifferences.push(item.value);
        //     });
        //     let totalTaxableFees = [];
        //     $('.totalTaxableFees').each(function(i, item) {
        //         totalTaxableFees.push(item.value);
        //     });

        //     /* Sales Information */
        //     let purchaseOrderReference = $('#purchaseOrderReference').val();
        //     let purchaseOrderDescription = $('#purchaseOrderDescription').val();
        //     let salesOrderReference = $('#salesOrderReference').val();
        //     let salesOrderDescription = $('#salesOrderDescription').val();
        //     let proformaInvoiceNumber = $('#proformaInvoiceNumber').val();

        //     /* Payment Information */
        //     let bankName = $('#bankName').val();
        //     let bankAddress = $('#bankAddress').val();
        //     let bankAccountNo = $('#bankAccountNo').val();
        //     let bankAccountIBAN = $('#bankAccountIBAN').val();
        //     let swiftCode = $('#swiftCode').val();
        //     let terms = $('#terms').val();


        //     /* Delivery Information */
        //     let approach = $('#approach').val();
        //     let packaging = $('#packaging').val();
        //     let dateValidity = $('#dateValidity').val();
        //     let exportPort = $('#exportPort').val();
        //     let grossWeight = $('#grossWeight').val();
        //     let netWeight = $('#netWeight').val();
        //     let deliveryTerms = $('#deliveryTerms').val();

        //     let body = {
        //         _token: "{{ csrf_token() }}",
        //         client_type: clientType,
        //         clients: clientName,
        //         id: id,
        //         regionCity: regionCity,
        //         street: street,
        //         buildingNumber: buildingNumber,
        //         floor: floor,
        //         room: room,
        //         landmark: landmark,
        //         additionalInformation: additionalInformation,
        //         productTypes: productTypes,
        //         products_codes: itemCodes,
        //         quantity: quantities,
        //         price: prices,
        //         discount: discounts,
        //         valueDifferences: valueDifferences,
        //         totalTaxableFees: totalTaxableFees,
        //         purchaseOrderReference: purchaseOrderReference,
        //         purchaseOrderDescription: purchaseOrderDescription,
        //         salesOrderReference: salesOrderReference,
        //         salesOrderDescription: salesOrderDescription,
        //         proformaInvoiceNumber: proformaInvoiceNumber,
        //         bankName: bankName,
        //         bankAddress: bankAddress,
        //         bankAccountNo: bankAccountNo,
        //         bankAccountIBAN: bankAccountIBAN,
        //         swiftCode: swiftCode,
        //         terms: terms,
        //         approach: approach,
        //         packaging: packaging,
        //         dateValidity: dateValidity,
        //         exportPort: exportPort,
        //         grossWeight: grossWeight,
        //         netWeight: netWeight,
        //         deliveryTerms: deliveryTerms
        //     };

        //     console.log(body);

        //     $.ajax({
        //         type: "POST",
        //         url: "{{ url('EG-Invoice/invoices/submit') }}",
        //         data: body,
        //         success: function() {
        //             location.replace('{{ url('EG-Invoice/invoices') }}');
        //         },
        //     })
        // })





    });
</script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('.select2').select2();
    });
</script>
