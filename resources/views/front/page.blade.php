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

            <!-- Product Images -->
            <div class="col-md-5">
                <div id="product-carousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner bg-light">
                        @if($product->product_images->isNotEmpty())
                            @foreach($product->product_images as $key => $productImage)
                                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                    <img class="w-100 h-100" src="{{ asset('uploads/product/large/' . $productImage->image) }}" alt="Product Image">
                                </div>
                            @endforeach
                        @endif
                    </div>
                    <a class="carousel-control-prev" href="#product-carousel" data-bs-slide="prev">
                        <i class="fa fa-2x fa-angle-left text-dark"></i>
                    </a>
                    <a class="carousel-control-next" href="#product-carousel" data-bs-slide="next">
                        <i class="fa fa-2x fa-angle-right text-dark"></i>
                    </a>
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-md-7">
                <div class="bg-light p-3">
                    <h1>{{ $product->title }}</h1>
                    
                    <div class="d-flex mb-3 align-items-center">
                        <div class="star-rating product mt-2" title="">
                            <div class="back-stars">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <div class="front-stars" style="width: {{ $avgRatingPer }}%">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <small class="pt-1 ps-2">({{ $product->product_rating_count }} {{ $product->product_rating_count > 1 ? 'Reviews' : 'Review' }})</small>
                    </div>

                    @if($product->compare_price > 0)
                        <h2 class="price text-secondary"><del>{{ $product->compare_price }}</del></h2>
                    @endif

                    <h2 class="price">{{ $product->price }}</h2>
                    {!! $product->short_description !!}

                    @if($product->track_qty == 'Yes')
                        @if($product->qty > 0)
                            <div class="mt-3">
                                <a class="btn btn-dark me-2" href="javascript:void(0);" onclick="addToCart({{ $product->id }});">
                                    <i class="fa fa-shopping-cart"></i> Add To Cart
                                </a>
                                <a class="btn btn-primary" href="javascript:void(0);" onclick="buyNow({{ $product->id }});">
                                    <i class="fa fa-bolt"></i> Buy Now
                                </a>
                            </div>
                        @else
                            <a class="btn btn-secondary mt-2" href="javascript:void(0);">Out of Stock</a>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Tabs: Description, Shipping, Reviews -->
            <div class="col-md-12 mt-5">
                <div class="bg-light p-3">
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

                    <div class="tab-content mt-3">
                        <div class="tab-pane fade show active" id="description">
                            {!! $product->description !!}
                        </div>
                        <div class="tab-pane fade" id="shipping">
                            {!! $product->shipping_returns !!}
                        </div>
                        <div class="tab-pane fade" id="reviews">
                            <div class="row">
                                <div class="col-md-8">
                                    <form id="productRatingForm">
                                        @csrf
                                        <h3 class="h4 pb-3">Write a Review</h3>
                                        <div class="mb-3">
                                            <label>Name</label>
                                            <input type="text" name="name" id="name" class="form-control">
                                        </div>
                                        <div class="mb-3">
                                            <label>Email</label>
                                            <input type="email" name="email" id="email" class="form-control">
                                        </div>
                                        <div class="mb-3">
                                            <label>Rating</label>
                                            <br>
                                            <div class="rating">
                                                @for($i=5;$i>=1;$i--)
                                                    <input type="radio" name="rating" id="rating-{{ $i }}" value="{{ $i }}">
                                                    <label for="rating-{{ $i }}"><i class="fas fa-3x fa-star"></i></label>
                                                @endfor
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label>Comment</label>
                                            <textarea name="comment" id="comment" class="form-control" rows="5"></textarea>
                                        </div>
                                        <button class="btn btn-dark">Submit</button>
                                    </form>
                                </div>

                                <div class="col-md-12 mt-5">
                                    @if($product->product_ratings->isNotEmpty())
                                        @foreach($product->product_ratings as $rating)
                                            @php $ratingPer = ($rating->rating*100)/5; @endphp
                                            <div class="mb-4">
                                                <strong>{{ $rating->username }}</strong>
                                                <div class="star-rating mt-2">
                                                    <div class="back-stars">
                                                        @for($i=0;$i<5;$i++)
                                                            <i class="fa fa-star"></i>
                                                        @endfor
                                                        <div class="front-stars" style="width: {{ $ratingPer }}%">
                                                            @for($i=0;$i<5;$i++)
                                                                <i class="fa fa-star"></i>
                                                            @endfor
                                                        </div>
                                                    </div>
                                                </div>
                                                <p>{{ $rating->comment }}</p>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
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
                                        <img src="{{ $productImage ? asset('uploads/product/small/'.$productImage->image) : asset('uploads/img/public/default-150x150.png') }}" class="card-img-top">
                                    </a>
                                    <div class="card-body text-center">
                                        <h6>{{ $relProduct->title }}</h6>
                                        <strong>{{ $relProduct->price }}</strong>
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
$("#productRatingForm").submit(function(event) {
    event.preventDefault();
    $.ajax({
        url: '{{ route("front.saveRating",$product->id) }}',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(response) {
            if(response.status === false){
                alert('Please fill all fields correctly.');
            } else {
                location.reload();
            }
        }
    });
});

// Add to Cart function
function addToCart(productId) {
    $.ajax({
        url: '/cart/add/' + productId,
        method: 'POST',
        data: { _token: '{{ csrf_token() }}', qty: 1 },
        success: function(response) {
            alert('Product added to cart!');
            // Optionally update cart count here
        },
        error: function() {
            alert('Something went wrong!');
        }
    });
}

// Buy Now function
function buyNow(productId) {
    $.ajax({
        url: '/cart/add/' + productId,
        method: 'POST',
        data: { _token: '{{ csrf_token() }}', qty: 1 },
        success: function(response) {
            window.location.href = '/checkout';
        },
        error: function() {
            alert('Something went wrong!');
        }
    });
}
</script>
@endsection
