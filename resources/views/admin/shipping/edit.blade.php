@extends('admin.layouts.app')

@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">					
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Shipping Management</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('shipping.create') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        @include('admin.message')
        <form action="{{ route('shipping.update', $shippingCharge->id) }}" method="POST" id="shippingForm" name="shippingForm">
            @csrf
            @method('PUT') {{-- Laravel requires this for update --}}
            
            <div class="card">
                <div class="card-body">								
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <select name="country" id="country" class="form-control">
                                    <option value="">Select a Country</option>
                                    @if ($countries->isNotEmpty())
                                      @foreach ($countries as $country)
                                        <option {{ ($shippingCharge->country_id == $country->id) ? 'selected' : '' }} value="{{ $country->id }}">{{ $country->name }}</option>
                                      @endforeach
                                      <option {{ ($shippingCharge->country_id == 'rest_of_world') ? 'selected' : '' }} value="rest_of_world">Rest of the world</option>
                                    @endif
                                </select>
                                <p></p>
                            </div>
                        </div>

                        <div class="col-md-4">	
                            <div class="mb-3">
                                <input value="{{ $shippingCharge->amount }}" type="text" name="amount" id="amount" class="form-control" placeholder="Amount">
                                <p></p>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">	
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </div>
                    </div>
                </div>							
            </div>    
        </form>
    </div> 
</section>
@endsection


@section('customJs')
<script>
/* ---------- FORM SUBMIT ---------- */
$("#shippingForm").submit(function(event) {
    event.preventDefault();
    var element = $(this);
    $("button[type=submit]").prop('disabled', true);

    $.ajax({
        url: element.attr('action'),
        type: 'POST', // Always POST with _method spoofing
        data: element.serialize(),
        dataType: 'json',
        success: function(response) {
            $("button[type=submit]").prop('disabled', false);

            if (response.status === true) {
                window.location.href = "{{ route('shipping.create') }}";
            } else {
                var errors = response.errors;

                // Country validation
                if (errors && errors.country) {
                    $("#country")
                        .addClass('is-invalid')
                        .siblings('p')
                        .addClass('invalid-feedback')
                        .html(errors.country);
                } else {
                    $("#country")
                        .removeClass('is-invalid')
                        .siblings('p')
                        .removeClass('invalid-feedback')
                        .html("");
                }

                // Amount validation
                if (errors && errors.amount) {
                    $("#amount")
                        .addClass('is-invalid')
                        .siblings('p')
                        .addClass('invalid-feedback')
                        .html(errors.amount);
                } else {
                    $("#amount")
                        .removeClass('is-invalid')
                        .siblings('p')
                        .removeClass('invalid-feedback')
                        .html("");
                }
            }
        },
        error: function(jqXHR, exception) {
            $("button[type=submit]").prop('disabled', false);
            console.log("Something went wrong", exception);
        }
    });
});
</script>
@endsection

@section('customJs')
<script>
/* ---------- FORM SUBMIT ---------- */
@section('customJs')
<script>
/* ---------- FORM SUBMIT ---------- */
$("#shippingForm").submit(function(event) {
    event.preventDefault();
    var element = $(this);
    $("button[type=submit]").prop('disabled', true);

    $.ajax({
        url: '{{ route("shipping.update", $shippingCharge->id) }}',
        type: 'PUT',
        data: element.serialize(),
        dataType: 'json',
        success: function(response) {
            $("button[type=submit]").prop('disabled', false);

            if (response.status === true) {
                window.location.href = "{{ route('shipping.create') }}";
            } else {
                var errors = response.errors;

                // Country validation
                if (errors && errors.country) {
                    $("#country")
                        .addClass('is-invalid')
                        .siblings('p')
                        .addClass('invalid-feedback')
                        .html(errors.country);
                } else {
                    $("#country")
                        .removeClass('is-invalid')
                        .siblings('p')
                        .removeClass('invalid-feedback')
                        .html("");
                }

                // Amount validation
                if (errors && errors.amount) {
                    $("#amount")
                        .addClass('is-invalid')
                        .siblings('p')
                        .addClass('invalid-feedback')
                        .html(errors.amount);
                } else {
                    $("#amount")
                        .removeClass('is-invalid')
                        .siblings('p')
                        .removeClass('invalid-feedback')
                        .html("");
                }
            }
        },
        error: function(jqXHR, exception) {
            $("button[type=submit]").prop('disabled', false);
            console.log("Something went wrong", exception);
        }
    });
});
</script>
@endsection

</script>
@endsection
