@extends('admin.layouts.app')

@section('content')
<!-- Content Header -->
<section class="content-header">					
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Create Coupon Code</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('coupons.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <form action="{{ route('coupons.store') }}" method="POST" id="discountForm">
            @csrf
            <div class="card">
                <div class="card-body">								
                    <div class="row">
                        <!-- Code -->
                        <div class="col-md-6 mb-3">
                            <label for="code">Code</label>
                            <input type="text" name="code" id="code" class="form-control" placeholder="Coupon Code">	
                            <p class="error"></p>
                        </div>

                        <!-- Name -->
                        <div class="col-md-6 mb-3">
                            <label for="name">Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Coupon Name">	
                            <p class="error"></p> 
                        </div>

                        <!-- Max Uses -->
                        <div class="col-md-6 mb-3">
                            <label for="max_uses">Max Uses</label>
                            <input type="number" name="max_uses" id="max_uses" class="form-control" placeholder="Max Uses">	
                            <p class="error"></p> 
                        </div>	

                        <!-- Max Uses Per User -->
                        <div class="col-md-6 mb-3">
                            <label for="max_uses_user">Max Uses Per User</label> 
                            <input type="number" name="max_uses_user" id="max_uses_user" class="form-control" placeholder="Max Uses Per User">	
                            <p class="error"></p> 
                        </div>	
                        
                        <!-- Type -->
                        <div class="col-md-6 mb-3">
                            <label for="type">Type</label>
                            <select name="type" id="type" class="form-control">
                                <option value="percent">Percent</option>
                                <option value="fixed">Fixed</option>
                            </select>
                        </div>
                        
                        <!-- Discount Amount -->
                        <div class="col-md-6 mb-3">
                            <label for="discount_amount">Discount Amount</label> 
                            <input type="number" name="discount_amount" id="discount_amount" class="form-control" placeholder="Discount Amount">	
                            <p class="error"></p> 
                        </div>	

                        <!-- Min Amount -->
                        <div class="col-md-6 mb-3">
                            <label for="min_amount">Min Amount</label> 
                            <input type="number" name="min_amount" id="min_amount" class="form-control" placeholder="Min Amount">	
                            <p class="error"></p> 
                        </div>	

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                        
                        <!-- Starts At -->
                        <div class="col-md-6 mb-3">
                            <label for="starts_at">Starts At</label> 
                            <input autocomplete="off" type="text" name="starts_at" id="starts_at" class="form-control" placeholder="YYYY-MM-DD HH:mm:ss">	
                            <p class="error"></p> 
                        </div>

                        <!-- Expires At -->
                        <div class="col-md-6 mb-3">
                            <label for="expires_at">Expires At</label> 
                            <input autocomplete="off" type="text" name="expires_at" id="expires_at" class="form-control" placeholder="YYYY-MM-DD HH:mm:ss">	
                            <p class="error"></p> 
                        </div>
                        
                        <!-- Description -->
                        <div class="col-md-12 mb-3">
                            <label for="description">Description</label>
                            <textarea class="form-control" name="description" id="description" rows="4" placeholder="Enter coupon description..."></textarea>
                        </div>
                    </div>
                </div>							
            </div>

            <!-- Buttons -->
            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Create</button>
                <a href="{{ route('coupons.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
</section>
@endsection

@section('customJs')
<script>
$(document).ready(function() {

    // Initialize datetimepickers (requires jquery.datetimepicker.full.min.js)
    if ($.fn.datetimepicker) {
        $('#starts_at').datetimepicker({ format:'Y-m-d H:i:s' });
        $('#expires_at').datetimepicker({ format:'Y-m-d H:i:s' });
    }

    // Form submit
    $("#discountForm").submit(function(event) {
        event.preventDefault();
        let form = $(this);
        $("button[type=submit]").prop('disabled', true);
        $(".error").html('').removeClass('invalid-feedback');
        $(".form-control").removeClass('is-invalid');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            dataType: 'json',
            success: function(response) {
                $("button[type=submit]").prop('disabled', false);

                if (response.status === true) {
                    window.location.href = "{{ route('coupons.index') }}";
                } else {
                    if (response.errors) {
                        $.each(response.errors, function(field, message) {
                            $("#" + field)
                                .addClass('is-invalid')
                                .siblings('p.error')
                                .addClass('invalid-feedback')
                                .html(message);
                        });
                    }
                }
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert('Something went wrong. Please check the console for details.');
                $("button[type=submit]").prop('disabled', false);
            }
        });
    });
});
</script>
@endsection
