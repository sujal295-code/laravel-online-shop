@extends('front.layouts.app')

@section('content')
<!-- Breadcrumb -->
<section class="section-5 pt-3 pb-3 mb-3 bg-white">
    <div class="container">
        <div class="light-font">
            <ol class="breadcrumb primary-color mb-0">
                <li class="breadcrumb-item"><a class="white-text" href="{{ route('front.home') }}">Home</a></li>
                <li class="breadcrumb-item active">My Wishlist</li>
            </ol>
        </div>
    </div>
</section>

<!-- Wishlist Section -->
<section class="section-11">
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">@include('front.account.common.message')</div>
            <div class="col-md-3">@include('front.account.common.sidebar')</div>
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">
                        <h2 class="h5 mb-0 pt-2 pb-2">My Wishlist</h2>
                    </div>
                    <div class="card-body p-4">
                        @if($wishlists->isNotEmpty())
                            @foreach($wishlists as $wishlist)
                                @php $product = $wishlist->product; @endphp
                                @if($product)
                                    @php $productImage = getProductImage($product->id); @endphp
                                    <div class="d-sm-flex justify-content-between mt-lg-4 mb-4 pb-3 pb-sm-2 border-bottom">
                                        <div class="d-block d-sm-flex align-items-start text-center text-sm-start">
                                            <a class="d-block flex-shrink-0 mx-auto me-sm-4" href="{{ route('front.product', $product->slug) }}">
                                                <img src="{{ $productImage ? asset('uploads/product/small/'.$productImage->image) : asset('uploads/img/public/default-150x150.png') }}" alt="{{ $product->title }}">
                                            </a>
                                            <div class="pt-2">
                                                <h3 class="product-title fs-base mb-2">
                                                    <a href="{{ route('front.product', $product->slug) }}">{{ $product->title }}</a>
                                                </h3>
                                                <div class="fs-lg text-accent pt-2">
                                                    <span class="h5"><strong>₹{{ number_format($product->price, 2) }}</strong></span>
                                                    @if($product->compare_price > 0)
                                                        <span class="h6 text-underline"><del>₹{{ number_format($product->compare_price, 2) }}</del></span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pt-2 ps-sm-3 mx-auto mx-sm-0 text-center">
                                            <button onclick="addToCart({{ $product->id }})" class="btn btn-outline-primary btn-sm mb-2" type="button">
                                                <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                            </button>
                                            <br>
                                            <button onclick="removeProduct({{ $wishlist->id }})" class="btn btn-outline-danger btn-sm" type="button">
                                                <i class="fas fa-trash-alt me-2"></i>Remove
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        @else
                            <div><h3 class="h5">Your Wishlist is empty!</h3></div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('customJs')
<script>
/*
  Make sure <meta name="csrf-token" content="{{ csrf_token() }}"> is present in your layout <head>.
*/
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Accept': 'application/json'
    }
});

function addToCart(productId) {
    fetch('{{ route("front.addToCart") }}', {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            qty: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status) {
            alert('Product added to cart successfully!');
        } else {
            alert(data.message || 'Something went wrong adding to cart');
        }
    })
    .catch(error => {
        console.error('Add to cart error:', error);
        alert('Something went wrong while adding to cart. Check console.');
    });
}

function removeProduct(wishlistId) {
    $.ajax({
        url: "{{ route('wishlist.remove') }}",
        type: "POST",
        data: { id: wishlistId }, // CSRF header is already set
        success: function(response) {
            // response should be JSON with 'status' and 'message'
            var msg = (response && response.message) ? response.message : 'Action completed';
            alert(msg);
            if (response && response.status) {
                // success -> reload to reflect removed item
                location.reload();
            }
        },
        error: function(xhr, textStatus, errorThrown) {
            console.error('Remove wishlist XHR:', xhr);
            // try to parse JSON message
            try {
                var json = JSON.parse(xhr.responseText);
                var message = (json && json.message) ? json.message : (errorThrown || textStatus);
                alert('Error: ' + message + ' (HTTP ' + xhr.status + ')');
            } catch (e) {
                // not JSON
                alert('Something went wrong while removing item. Open console (F12) and check network/response for details.');
            }
        }
    });
}
</script>
@endsection
