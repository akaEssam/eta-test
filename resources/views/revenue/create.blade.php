{{ Form::open(['url' => route('revenue.store'), 'enctype' => 'multipart/form-data', 'class' => 'ajax-revenue-form']) }}
<div class="modal-body">
    <div class="row">
        <div class="form-group col-md-6">
            {{ Form::label('date', __('Date'), ['class'=>'form-label']) }}
            {{ Form::date('date', old('date'), ['class'=>'form-control', 'required'=>'required']) }}
        </div>

        <div class="form-group col-md-6">
            {{ Form::label('amount', __('Amount'), ['class'=>'form-label']) }}
            {{ Form::number('amount', old('amount'), ['class'=>'form-control', 'required'=>'required', 'step'=>'0.01']) }}
        </div>

        <div class="form-group col-md-6">
            {{ Form::label('account_id', __('Account'), ['class'=>'form-label']) }}
            {{ Form::select('account_id', $accounts, old('account_id'), ['class'=>'form-control select', 'required'=>'required']) }}
        </div>

        <div class="form-group col-md-6">
            {{ Form::label('customer_id', __('Customer'), ['class'=>'form-label']) }}
            {{ Form::select('customer_id', $customers, old('customer_id'), ['class'=>'form-control select', 'required'=>'required']) }}
        </div>

        <div class="form-group col-md-12">
            {{ Form::label('description', __('Description'), ['class'=>'form-label']) }}
            {{ Form::textarea('description', old('description'), ['class'=>'form-control', 'rows'=>3]) }}
        </div>

        <div class="form-group col-md-6">
            {{ Form::label('category_id', __('Category'), ['class'=>'form-label']) }}
            {{ Form::select('category_id', $categories, old('category_id'), ['class'=>'form-control select', 'required'=>'required']) }}
        </div>

        <div class="form-group col-md-6">
            {{ Form::label('reference', __('Reference'), ['class'=>'form-label']) }}
            {{ Form::text('reference', old('reference'), ['class'=>'form-control']) }}
        </div>

        @if(!applyBranch())
            <div class="col-md-6">
                <div class="form-group">
                    {{ Form::label('branch_id', __('Branch'), ['class'=>'form-label']) }}
                    {{ Form::select('branch_id', $branches, old('branch_id'), ['class'=>'form-control select', 'required'=>'required']) }}
                </div>
            </div>
        @else
            <div class="col-md-6">
                <div class="form-group">
                    {{ Form::label('branch_id', __('Branch'), ['class'=>'form-label']) }}
                    {{ Form::select('branch_id', $branches, applyBranch(), ['class'=>'form-control select', 'required'=>'required', 'disabled'=>true]) }}
                </div>
            </div>
            <input type="hidden" name="branch_id" value="{{ applyBranch() }}">
        @endif

        <div class="form-group col-md-6">
            {{ Form::label('add_receipt', __('Payment Receipt'), ['class'=>'form-label']) }}
            {{ Form::file('add_receipt', ['class'=>'form-control', 'id'=>'files']) }}
            <img id="image" class="mt-3" style="width:25%; display:none;"/>
        </div>
    </div>
</div>

<div class="modal-footer">
    <input type="button" value="{{ __('Cancel') }}" class="btn btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{ __('Create') }}" class="btn btn-primary">
</div>
{{ Form::close() }}

{{-- === IMAGE PREVIEW === --}}
<script>
    document.getElementById('files').onchange = function () {
        const src = URL.createObjectURL(this.files[0]);
        const img = document.getElementById('image');
        img.src = src;
        img.style.display = 'block';
    };
</script>

{{-- === jQuery + SweetAlert2 === --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- === AJAX Submit === --}}
<script>
$(document).on('submit', '.ajax-revenue-form', function(e) {
    e.preventDefault();

    let form = $(this);
    let url = form.attr('action');
    let formData = new FormData(this);
    let submitBtn = form.find('input[type=submit]');

    submitBtn.prop('disabled', true).val('Saving...');

    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            submitBtn.prop('disabled', false).val('Create');

            if (response.redirect_url) {
                // ✅ If controller sent redirect
                window.location.href = response.redirect_url;
                return;
            }

            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: response.message || 'Revenue created successfully!',
                timer: 2000,
                showConfirmButton: false
            });

            setTimeout(() => {
                $('.modal').modal('hide');
                location.reload();
            }, 1500);
        },
        error: function(xhr) {
            submitBtn.prop('disabled', false).val('Create');
            $('.alert.alert-danger').remove();

            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let errorList = '<div class="alert alert-danger"><ul>';
                $.each(errors, function(key, value) {
                    errorList += '<li>' + value[0] + '</li>';
                });
                errorList += '</ul></div>';
                form.find('.modal-body .row').prepend(errorList);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: xhr.responseJSON?.message || 'Something went wrong. Please try again.'
                });
            }
        }
    });
});
</script>
