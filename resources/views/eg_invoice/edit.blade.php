{{ Form::open(['url' => url('EG-Invoice/Codes/Update_EGS_CodeUsage'), 'method' => 'post']) }}
     <div class="modal-body">
          <div class="row">
             <div class="form-group col-12">
                 {{ Form::label('is_required', __('Code Type'), ['class' => 'form-label']) }}
                 <select class="form-control" required name="is_required" disabled>
                     <option value="EGS" {{ $data['codeTypeName'] == 'EGS' ? 'selected' : '' }}>EGS</option>
                     <option value="GS1" {{ $data['codeTypeName'] == 'GS1' ? 'selected' : '' }}>GS1</option>
                 </select>
             </div>

             <input type="text" name="codeUsageRequestId" hidden value="{{ $codeUsageRequestID }}">



             <div class="form-group col-12">
                 {{ Form::label('is_required', __('Parent Code'), ['class' => 'form-label']) }}
                 {{ Form::text('itemCode_readonly', $data['parentItemCode'], ['class' => 'form-control', 'placeholder' => __('Enter parent Code'), 'required', 'readonly']) }}
                </div>
             <input type="hidden" name="itemCode"  value="{{ $data['itemCode'] }}">

             <input type="hidden" name="parentCode"  value="{{ $data['parentItemCode'] }}">


             {{-- <div class="form-group col-12">
                 {{ Form::label('name', __('Item Code'), ['class' => 'form-label']) }}
                 {{ Form::text('itemCode', last(explode('-', $data['itemCode'])), ['class' => 'form-control', 'placeholder' => __('Enter Item Code')]) }}
             </div> --}}

             <div class="form-group col-12">
                 {{ Form::label('name', __('Code Name'), ['class' => 'form-label']) }}
                 {{ Form::text('codeName', $data['codeName'], ['class' => 'form-control', 'placeholder' => __('Enter Code Name')]) }}
             </div>


             <div class="form-group col-12">
                 {{ Form::label('name', __('Code Name ar '), ['class' => 'form-label']) }}
                 {{ Form::text('codeNameAr', $data['codeNameAr'], ['class' => 'form-control', 'placeholder' => __('Enter Code Name ar')]) }}
             </div>


             <div class="form-group col-12">
                 {{ Form::label('name', __('Active From'), ['class' => 'form-label']) }}
                 {{ Form::date('activeFrom', date('Y-m-d',strtotime($data['activeFrom'])), ['class' => 'form-control', 'placeholder' => __('Enter Active From')]) }}
             </div>

             <div class="form-group col-12">
                 {{ Form::label('name', __('Active To'), ['class' => 'form-label']) }}
                 {{ Form::date('activeTo', date('Y-m-d',strtotime($data['activeTo'])), ['class' => 'form-control', 'placeholder' => __('Enter Active To')]) }}
             </div>


             <div class="form-group col-12">
                 {{ Form::label('name', __('Code Name ar'), ['class' => 'form-label']) }}
                 {{ Form::text('codeNameAr', $data['codeNameAr'], ['class' => 'form-control', 'placeholder' => __('Enter Code Name ar')]) }}
             </div>

             <div class="form-group col-12">
                 {{ Form::label('name', __('description'), ['class' => 'form-label']) }}
                 {{ Form::textarea('description', $data['description'], ['class' => 'form-control', 'placeholder' => __('Enter description')]) }}
             </div>

             <div class="form-group col-12">
                 {{ Form::label('name', __('description Ar'), ['class' => 'form-label']) }}
                 {{ Form::textarea('descriptionAr', $data['descriptionAr'], ['class' => 'form-control', 'placeholder' => __('Enter description Ar')]) }}
             </div>

             <div class="form-group col-12">
                 {{ Form::label('name', __('Request Reason'), ['class' => 'form-label']) }}
                 {{ Form::text('requestReason', null, ['class' => 'form-control', 'placeholder' => __('Enter Request Reason')]) }}
             </div>


         </div>
     </div>
     <div class="modal-footer">
         <input type="button" value="{{ __('Cancel') }}" class="btn  btn-light" data-bs-dismiss="modal">
         <input type="submit" value="{{ __('Create') }}" class="btn  btn-primary">
     </div>
     {{ Form::close() }}
