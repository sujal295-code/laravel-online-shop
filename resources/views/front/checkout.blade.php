@extends('front.layouts.app')

@section('content')
<section class="section-5 pt-3 pb-3 mb-3 bg-white">
    <div class="container">
        <div class="light-font">
            <ol class="breadcrumb primary-color mb-0">
                <li class="breadcrumb-item"><a class="white-text" href="#">Home</a></li>
                <li class="breadcrumb-item"><a class="white-text" href="#">Shop</a></li>
                <li class="breadcrumb-item">Checkout</li>
            </ol>
        </div>
    </div>
</section>

<section class="section-9 pt-4">
    <div class="container">
        <form id="orderForm" name="orderForm" method="POST" action="{{ route('front.processCheckout') }}">
            @csrf
            <div class="row">
                {{-- Left side - Shipping address --}}
                <div class="col-md-8">
                    <div class="sub-title">
                        <h2>Shipping Address</h2>
                    </div>
                    <div class="card shadow-lg border-0">
                        <div class="card-body checkout-form">
                            <div class="row">
                                @php $addr = $customerAddress ?? null; @endphp

                                <div class="col-md-6 mb-3">
                                    <input type="text" name="first_name" id="first_name" class="form-control"
                                        placeholder="First Name" value="{{ $addr->first_name ?? '' }}">
                                    <p></p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <input type="text" name="last_name" id="last_name" class="form-control"
                                        placeholder="Last Name" value="{{ $addr->last_name ?? '' }}">
                                    <p></p>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <input type="text" name="email" id="email" class="form-control" placeholder="Email"
                                        value="{{ $addr->email ?? '' }}">
                                    <p></p>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <select name="country" id="country" class="form-control">
                                        <option value="">Select a Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}"
                                                {{ ($addr && $addr->country_id == $country->id) ? 'selected' : '' }}>
                                                {{ $country->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <p></p>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <textarea name="address" id="address" rows="3" class="form-control"
                                        placeholder="Address">{{ $addr->address ?? '' }}</textarea>
                                    <p></p>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <input type="text" name="apartment" id="apartment" class="form-control"
                                        placeholder="Apartment, suite, unit (optional)"
                                        value="{{ $addr->apartment ?? '' }}">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <input type="text" name="city" id="city" class="form-control" placeholder="City"
                                        value="{{ $addr->city ?? '' }}">
                                    <p></p>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <input type="text" name="state" id="state" class="form-control" placeholder="State"
                                        value="{{ $addr->state ?? '' }}">
                                    <p></p>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <input type="text" name="zip" id="zip" class="form-control" placeholder="Zip"
                                        value="{{ $addr->zip ?? '' }}">
                                    <p></p>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <input type="text" name="mobile" id="mobile" class="form-control"
                                        placeholder="Mobile No." value="{{ $addr->mobile ?? '' }}">
                                    <p></p>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <textarea name="order_notes" id="order_notes" rows="2" class="form-control"
                                        placeholder="Order Notes (optional)"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right side - Order Summary --}}
                <div class="col-md-4">
                    <div class="sub-title">
                        <h2>Order Summary</h2>
                    </div>
                    <div class="card cart-summery">
                        <div class="card-body">
                            @foreach (Cart::content() as $item)
                                <div class="d-flex justify-content-between pb-2">
                                    <div class="h6">{{ $item->name }} x {{ $item->qty }}</div>
                                    <div class="h6">${{ $item->price * $item->qty }}</div>
                                </div>
                            @endforeach

                            <div class="d-flex justify-content-between summery-end">
                                <div class="h6"><strong>Subtotal</strong></div>
                                <div class="h6"><strong>${{ Cart::subtotal() }}</strong></div>
                            </div>

                            <div class="d-flex justify-content-between summery-end">
                                <div class="h6"><strong>Discount</strong></div>
                                <div class="h6"><strong id="discount_value">${{ $discount }}</strong></div>
                            </div>

                            <div class="d-flex justify-content-between mt-2">
                                <div class="h6"><strong>Shipping</strong></div>
                                <div class="h6"><strong id="shippingAmount">${{ number_format($totalShippingCharge, 2) }}</strong></div>
                            </div>

                            <div class="d-flex justify-content-between mt-2 summery-end">
                                <div class="h5"><strong>Total</strong></div>
                                <div class="h5"><strong id="grandTotal">${{ number_format($grandTotal, 2) }}</strong></div>
                            </div>
                        </div>
                    </div>

                    <div class="input-group apply-coupan mt-4">
                        <input type="text" placeholder="Coupon Code" class="form-control" id="discount_code">
                        <button class="btn btn-dark" type="button" id="apply-discount">Apply Coupon</button>
                    </div>

                    <div id="discount-response-wrapper" class="mt-3">
                        @if (Session::has('code'))
                            <div id="discount_response">
                                <strong>{{ Session::get('code')->code }}</strong>
                                <a href="javascript:void(0);" class="btn btn-sm btn-danger" id="remove-discount">
                                    <i class="fa fa-times"></i>
                                </a>
                            </div>
                        @endif
                    </div>

                    {{-- Payment --}}
                    <div class="card payment-form mt-4">
                        <h3 class="card-title h5 mb-3">Payment Method</h3>
                        <div>
                            <input checked type="radio" name="payment_method" value="cod" id="payment_method_cod">
                            <label for="payment_method_cod">COD</label>
                        </div>
                        <div>
                            <input type="radio" name="payment_method" value="stripe" id="payment_method_stripe">
                            <label for="payment_method_stripe">Stripe</label>
                        </div>

                        <div class="card-body p-0 d-none mt-3" id="card-payment-form">
                            <div class="mb-3">
                                <label>Card Number</label>
                                <input type="text" id="card_number" class="form-control" placeholder="Valid Card Number">
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Expiry Date</label>
                                    <input type="text" id="expiry_date" class="form-control" placeholder="MM/YYYY">
                                </div>
                                <div class="col-md-6">
                                    <label>CVV</label>
                                    <input type="text" id="cvv_code" class="form-control" placeholder="123">
                                </div>
                            </div>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="btn btn-dark w-100">Pay Now</button>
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
$(document).ready(function() {
    // Toggle card payment form
    $("input[name='payment_method']").change(function() {
        if ($(this).val() === "stripe") {
            $("#card-payment-form").removeClass("d-none");
        } else {
            $("#card-payment-form").addClass("d-none");
        }
    });

    // Submit checkout form
    $("#orderForm").submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: '{{ route("front.processCheckout") }}',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                $("input, textarea, select").removeClass("is-invalid").siblings("p").html("");

                if (response.status === false && response.errors) {
                    $.each(response.errors, function(key, value) {
                        $("#" + key).addClass("is-invalid").siblings("p").addClass("invalid-feedback").html(value[0]);
                    });
                } else if (response.status === true) {
                    window.location.href = "{{ url('thanks') }}/" + response.orderId;
                }
            },
            error: function(xhr) {
                alert("Something went wrong!");
                console.error(xhr.responseText);
            }
        });
    });

    // Country change
    $("#country").change(function() {
        $.ajax({
            url: '{{ route("front.getOrderSummery") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                country_id: $(this).val()
            },
            dataType: 'json',
            success: function(res) {
                $("#shippingAmount").html('$' + res.shippingCharge);
                $("#grandTotal").html('$' + res.grandTotal);
            }
        });
    });

    // Apply discount
    $("#apply-discount").click(function() {
        $.ajax({
            url: '{{ route("front.applyDisount") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                code: $("#discount_code").val(),
                country_id: $("#country").val()
            },
            dataType: 'json',
            success: function(res) {
                if (res.status) {
                    $("#discount_value").html('$' + res.discount);
                    $("#shippingAmount").html('$' + res.shippingCharge);
                    $("#grandTotal").html('$' + res.grandTotal);
                    $("#discount-response-wrapper").html(res.discountString);
                } else {
                    $("#discount-response-wrapper").html("<span class='text-danger'>" + res.message + "</span>");
                }
            }
        });
    });

    // Remove discount
    $(document).on("click", "#remove-discount", function() {
        $.ajax({
            url: '{{ route("front.removeDiscount") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                country_id: $("#country").val()
            },
            dataType: 'json',
            success: function(res) {
                if (res.status) {
                    $("#discount_value").html('$' + res.discount);
                    $("#shippingAmount").html('$' + res.shippingCharge);
                    $("#grandTotal").html('$' + res.grandTotal);
                    $("#discount_response").html('');
                    $("#discount_code").val('');
                }
            }
        });
    });
});
</script>
@endsection
