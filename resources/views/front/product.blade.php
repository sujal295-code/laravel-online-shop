@extends('front.layouts.app')

@section('content')
<section class="section-5 pt-3 pb-3 mb-3 bg-white">
    <div class="container">
        <div class="light-font">
            <ol class="breadcrumb primary-color mb-0">
                <li class="breadcrumb-item"><a class="white-text" href="{{ route('front.home') }}">Home</a></li>
                <li class="breadcrumb-item"><a class="white-text" href="{{ route('front.shop') }}">Shop</a></li>
                <li class="breadcrumb-item">{{ $product->title }}</li>
            </ol>
        </div>
    </div>
</section>

<section class="section-7 pt-3 mb-3">
    <div class="container">
        <div class="row">
            @include('front.account.common.message')

            <!-- Product Images Carousel -->
            <div class="col-md-5">
                <div id="product-carousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner bg-light">
                        @forelse($product->product_images as $key => $productImage)
                            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                <img class="d-block w-100 h-100"
     src="{{ file_exists(public_path('uploads/product/large/'.$productImage->image)) 
            ? asset('uploads/product/large/'.$productImage->image) 
            : asset('uploads/img/public/default.png') }}"
     alt="{{ $product->title }}">

                            </div>
                        @empty
                            <div class="carousel-item active">
                                <img class="d-block w-100 h-100" src="{{ asset('uploads/default.png') }}" alt="No Image">
                            </div>
                        @endforelse
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#product-carousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#product-carousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-md-7">
                <div class="bg-light p-3">
                    <h1>{{ $product->title }}</h1>

                    {{-- ⭐ Product Rating --}}
                    <div class="d-flex mb-3 align-items-center">
                        <div class="star-rating product mt-2">
                            <div class="back-stars text-warning">
                                @for($i = 0; $i < 5; $i++)
                                    <i class="fa fa-star"></i>
                                @endfor
                            </div>
                        </div>
                        <small class="pt-1 ps-2">
                            ({{ $product->product_rating_count }} 
                            {{ $product->product_rating_count > 1 ? 'Reviews' : 'Review' }})
                        </small>
                    </div>

                    {{-- 💰 Product Prices --}}
                    @if($product->compare_price > 0)
                        <h2 class="price text-secondary">
                            <del>₹{{ number_format($product->compare_price, 2) }}</del>
                        </h2>
                    @endif
                    <h2 class="price text-success">₹{{ number_format($product->price, 2) }}</h2>

                    {{-- 📝 Short Description --}}
                      @php
    // Raw short description (strip HTML to avoid breaking tags)
    $shortText = strip_tags($product->short_description ?? '');

    $min = 100;       // minimum characters before line break
    $lookahead = 200; // maximum lookahead to find next space

    $len = mb_strlen($shortText);
    $pos = 0;
    $lines = [];

    while ($pos < $len) {
        if ($pos + $min >= $len) {
            $lines[] = mb_substr($shortText, $pos);
            break;
        }

        $chunk = mb_substr($shortText, $pos, $min);
        $remaining = mb_substr($shortText, $pos + $min, $lookahead);
        $spacePos = mb_strpos($remaining, ' ');

        if ($spacePos !== false) {
            $breakAt = $pos + $min + $spacePos;
            $lines[] = mb_substr($shortText, $pos, $breakAt - $pos);
            $pos = $breakAt + 1;
        } else {
            $lines[] = $chunk;
            $pos += $min;
        }
    }

    // Join lines with <br> and trim spaces
    $formattedShortDescription = implode('<br>', array_map('trim', $lines));
@endphp

<div class="short-description" 
     style="
        line-height: 1.8; 
        text-align: justify; 
        word-wrap: break-word; 
        overflow-wrap: break-word; 
        white-space: normal;
        max-width: 100%;
     ">
    {!! $formattedShortDescription !!}
</div>


               

                    {{-- 🛒 Add to Cart Section --}}
                    <div class="mt-3">
                        <label>Quantity</label>
                        <input type="number" id="productQty" class="form-control mb-2" value="1" min="1" @if($product->track_qty === 'Yes') max="{{ $product->qty }}" @endif>

                        @if($product->track_qty === 'Yes' && $product->qty <= 0)
                            <a class="btn btn-secondary mt-2" href="javascript:void(0);">Out of Stock</a>
                        @else
                            <a class="btn btn-dark me-2" href="javascript:void(0);" onclick="addToCart({{ $product->id }});">
                                <i class="fa fa-shopping-cart"></i> Add To Cart
                            </a>
                            <a class="btn btn-primary" href="javascript:void(0);" onclick="buyNow({{ $product->id }});">
                                <i class="fa fa-bolt"></i> Buy Now
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Tabs: Description, Shipping, Reviews -->
            <div class="col-md-12 mt-5">
    <div class="bg-light p-3">
        {{-- Tabs --}}
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button">Description</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="shipping-tab" data-bs-toggle="tab" data-bs-target="#shipping" type="button">Shipping & Returns</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button">Reviews</button>
            </li>
        </ul>

        {{-- Tab Contents --}}
        <div class="tab-content mt-3">

            {{-- Description Tab --}}
       @php
    // Raw text (strip HTML to avoid breaking tags)
    $text = strip_tags($product->description ?? '');

    $min = 180;       // minimum characters before considering a break
    $lookahead = 250; // how far to search for next space after min (adjust if needed)

    $len = mb_strlen($text);
    $pos = 0;
    $lines = [];

    while ($pos < $len) {
        if ($pos + $min >= $len) {
            $lines[] = mb_substr($text, $pos);
            break;
        }

        $chunk = mb_substr($text, $pos, $min);
        $remaining = mb_substr($text, $pos + $min, $lookahead);
        $spacePos = mb_strpos($remaining, ' ');

        if ($spacePos !== false) {
            $breakAt = $pos + $min + $spacePos;
            $lines[] = mb_substr($text, $pos, $breakAt - $pos);
            $pos = $breakAt + 1;
        } else {
            $lines[] = $chunk;
            $pos += $min;
        }
    }

    $formattedDescription = implode('<br>', array_map('trim', $lines));
@endphp

<div class="tab-pane fade show active" id="description" 
     style="
        line-height: 1.8; 
        text-align: justify; 
        word-wrap: break-word; 
        overflow-wrap: break-word; 
        white-space: normal;
        max-width: 100%;
     ">
    {!! $formattedDescription !!}
</div>




            {{-- Shipping & Returns Tab --}}
           @php
    // Raw shipping & returns text (strip HTML to avoid breaking tags)
    $shippingText = strip_tags($product->shipping_returns ?? '');

    $min = 180;       // minimum characters before line break
    $lookahead = 250; // maximum lookahead to find next space

    $len = mb_strlen($shippingText);
    $pos = 0;
    $lines = [];

    while ($pos < $len) {
        if ($pos + $min >= $len) {
            $lines[] = mb_substr($shippingText, $pos);
            break;
        }

        $chunk = mb_substr($shippingText, $pos, $min);
        $remaining = mb_substr($shippingText, $pos + $min, $lookahead);
        $spacePos = mb_strpos($remaining, ' ');

        if ($spacePos !== false) {
            $breakAt = $pos + $min + $spacePos;
            $lines[] = mb_substr($shippingText, $pos, $breakAt - $pos);
            $pos = $breakAt + 1;
        } else {
            $lines[] = $chunk;
            $pos += $min;
        }
    }

    // Join lines with <br> and trim spaces
    $formattedShippingReturns = implode('<br>', array_map('trim', $lines));
@endphp

<div class="tab-pane fade" id="shipping"
     style="
        line-height: 1.8; 
        text-align: justify; 
        word-wrap: break-word; 
        overflow-wrap: break-word; 
        white-space: normal;
        max-width: 100%;
     ">
    {!! $formattedShippingReturns !!}
</div>


            {{-- Reviews Tab --}}
            <div class="tab-pane fade" id="reviews">
    <div class="row">

        {{-- ✅ Review Form --}}
 <div class="col-md-8">
    <form id="productRatingForm">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">

        <h3 class="h4 pb-3">Write a Review</h3>

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" id="review_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" id="review_email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Rating</label><br>
            <div class="rating">
                @for($i = 5; $i >= 1; $i--)
                    <input type="radio" name="rating" id="rating-{{ $i }}" value="{{ $i }}" required>
                    <label for="rating-{{ $i }}"><i class="fas fa-2x fa-star"></i></label>
                @endfor
            </div>
        </div>

        <div class="mb-3">
            <label>Comment</label>
            <textarea name="comment" id="review_comment" class="form-control" rows="5" required></textarea>
        </div>

        <button type="submit" class="btn btn-dark" id="submitReviewBtn">Submit</button>
        <p id="reviewMsg" class="mt-3 text-success d-none">Review submitted successfully!</p>
    </form>
</div>


        {{-- ✅ Display Existing Reviews --}}
        <div class="col-md-12 mt-5">
            <h4 class="pb-3 border-bottom">Customer Reviews</h4>

            <div id="reviewsList">
           @forelse($product->product_ratings as $rating)
    @php 
        $ratingPer = ($rating->rating * 100) / 5; 
    @endphp
    <div class="mb-4 p-3 bg-light rounded shadow-sm">
        <strong>{{ $rating->username }}</strong>
        
        {{-- Star Rating --}}
        <div class="star-rating position-relative mt-2" style="display: inline-block; font-size: 18px;">
            {{-- Background Stars --}}
            <div class="text-muted">
                @for($i = 0; $i < 5; $i++)
                    <i class="fa fa-star"></i>
                @endfor
            </div>

            {{-- Filled Stars --}}
            <div class="text-warning position-absolute top-0 start-0 overflow-hidden" style="width: {{ $ratingPer }}%;">
                @for($i = 0; $i < 5; $i++)
                    <i class="fa fa-star"></i>
                @endfor
            </div>
        </div>

        {{-- Comment --}}
        <p class="mt-2 mb-0" style="text-align: justify; word-wrap: break-word;">
            {{ $rating->comment }}
        </p>
    </div>
@empty
    <p class="text-muted">No reviews yet. Be the first to review this product!</p>
@endforelse

            </div>
        </div>
    </div>
</div>

{{-- ✅ CSS for Stars --}}
<style>
    .star-rating {
    position: relative;
    display: inline-block;
    line-height: 1;
}
.star-rating .fa-star {
    color: #ccc;
}
.star-rating .text-warning .fa-star {
    color: #f8ce0b;
}

.rating input {
    display: none;
}
.rating label {
    color: #ddd;
    cursor: pointer;
    transition: color 0.2s;
}
.rating input:checked ~ label,
.rating label:hover,
.rating label:hover ~ label {
    color: gold;
}
.star-rating {
    position: relative;
    display: inline-block;
    color: #ddd;
}
.star-rating .front-stars {
    color: gold;
    position: absolute;
    top: 0;
    left: 0;
    white-space: nowrap;
    overflow: hidden;
}
</style>
        </div>
    </div>
</div>


            <!-- Related Products -->
            @if($relatedProducts->isNotEmpty())
                <div class="col-md-12 mt-5">
                    <h2>Related Products</h2>
                    <div class="row">
                        @foreach($relatedProducts as $relProduct)
                            @php $productImage = $relProduct->product_images->first(); @endphp
                            <div class="col-md-3 mb-4">
                                <div class="card product-card">
                                    <a href="{{ route('front.product', $relProduct->slug) }}">
                                        <img src="{{ ($productImage && file_exists(public_path('uploads/product/small/'.$productImage->image))) ? asset('uploads/product/small/'.$productImage->image) : asset('uploads/img/public/default-150x150.png') }}" class="card-img-top">
                                    </a>
                                    <div class="card-body text-center">
                                        <h6>{{ $relProduct->title }}</h6>
                                        <strong>₹{{ number_format($relProduct->price,2) }}</strong>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</section>
@endsection

@section('customJs')
<script>
function addToCart(productId) {
    const qty = document.getElementById('productQty') ? document.getElementById('productQty').value : 1;

    $.ajax({
        url: "{{ route('front.addToCart') }}",
        method: "POST",
        data: {
            product_id: productId,
            qty: qty,
            _token: "{{ csrf_token() }}"
        },
        success: function(response) {
            if (response.status === true) {
                alert(response.message || "Product added to cart!");
                $(".cart-count").text(response.cartCount);
            } else {
                console.error("Add to Cart Error:", response.error);
                alert(response.message || "Failed to add to cart.");
            }
        },
        error: function(xhr) {
            console.error("AJAX Error:", xhr.responseText);
            if (xhr.status === 401) {
                alert("Please login to add products to your cart.");
                window.location.href = "{{ route('account.login') }}";
            } else {
                alert("Something went wrong! Please try again.");
            }
        }
    });
}

// 🛍️ Buy Now Function
function buyNow(productId) {
    addToCart(productId);
    setTimeout(() => {
        window.location.href = "{{ route('front.checkout') }}";
    }, 1000);
}
</script>
@endsection

