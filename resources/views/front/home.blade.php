@extends('front.layouts.app')

@section('content')
<!-- Top Header -->
<section>
    <div class="bg-light top-header">        
        <div class="container">
            <div class="row align-items-center py-3 d-none d-lg-flex justify-content-between">
                <div class="col-lg-4 logo">
                    <a href="{{ route('front.home') }}" class="text-decoration-none">
                        <span class="h1 text-uppercase text-primary bg-dark px-2">Online</span>
                        <span class="h1 text-uppercase text-dark bg-primary px-2 ml-n1">SHOP</span>
                    </a>
                </div>		
            </div>
        </div>
    </div>
</section>

<!-- Carousel Section -->
<section class="section-1">
    <div id="carouselExampleIndicators" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="false">
        <div class="carousel-inner">
            @foreach([
                ['title'=>'Kids Fashion','image'=>'carousel-1.jpg','image_m'=>'carousel-1-m.jpg'],
                ['title'=>'Womens Fashion','image'=>'carousel-2.jpg','image_m'=>'carousel-2-m.jpg'],
                ['title'=>'Shop Online at Flat 70% off on Branded Clothes','image'=>'carousel-3.jpg','image_m'=>'carousel-3-m.jpg']
            ] as $key => $slide)
            <div class="carousel-item {{ $key==0 ? 'active' : '' }}">
                <picture>
                    <source media="(max-width: 799px)" srcset="{{ asset('front-assets/images/'.$slide['image_m']) }}">
                    <source media="(min-width: 800px)" srcset="{{ asset('front-assets/images/'.$slide['image']) }}">
                    <img src="{{ asset('front-assets/images/'.$slide['image']) }}" class="d-block w-100" alt="{{ $slide['title'] }}">
                </picture>
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                    <div class="p-3 text-center">
                        <h1 class="display-4 text-white mb-3">{{ $slide['title'] }}</h1>
                        <p class="mx-md-5 px-5">Lorem rebum magna amet lorem magna erat diam stet. Sadips duo stet amet amet ndiam elitr ipsum diam</p>
                        <a class="btn btn-outline-light py-2 px-4 mt-3" href="#">Shop Now</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>

<!-- Features Section -->
<section class="section-2 py-5">
    <div class="container">
        <div class="row text-center g-3">
            @foreach([
                ['icon'=>'fa-check','text'=>'Quality Product'],
                ['icon'=>'fa-shipping-fast','text'=>'Free Shipping'],
                ['icon'=>'fa-exchange-alt','text'=>'14-Day Return'],
                ['icon'=>'fa-phone-volume','text'=>'24/7 Support']
            ] as $item)
            <div class="col-lg-3">
                <div class="box shadow-lg d-flex align-items-center justify-content-center p-3">
                    <div class="fa {{ $item['icon'] }} text-primary me-3"></div>
                    <h5 class="m-0">{{ $item['text'] }}</h5>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="section-3 py-5">
    <div class="container">
        <div class="section-title mb-4"><h2>Categories</h2></div>
        <div class="row g-3">
            @php $categories = function_exists('getCategories') ? getCategories() : collect(); @endphp

            @if($categories && $categories->isNotEmpty())
                @foreach($categories as $category)
                    <div class="col-lg-3">
                        <a href="{{ route('front.category', $category->slug) }}" class="text-decoration-none text-dark">
                            <div class="cat-card d-flex shadow-sm">
                                <div class="left">
                                    @if(!empty($category->image))
                                        <img src="{{ asset('uploads/category/thumb/'.$category->image) }}" class="img-fluid" alt="{{ $category->name }}">
                                    @else
                                        <img src="{{ asset('uploads/img/public/default-150x150.png') }}" class="img-fluid" alt="Default">
                                    @endif
                                </div>
                                <div class="right d-flex align-items-center">
                                    <h5 class="mb-0">{{ $category->name }}</h5>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            @else
                <p class="text-center">No categories found.</p>
            @endif
        </div>
    </div>
</section>


<!-- Products Section -->
@php
    $featuredProducts = $featuredProducts ?? collect();
    $latestProducts = $latestProducts ?? collect();
@endphp

@foreach([
    ['title'=>'Featured Products','data'=>$featuredProducts],
    ['title'=>'Latest Products','data'=>$latestProducts]
] as $section)
<section class="section-4 pt-5">
    <div class="container">
        <div class="section-title mb-4"><h2>{{ $section['title'] }}</h2></div>
        <div class="row g-3">
            @if(!empty($section['data']) && $section['data']->isNotEmpty())
                @foreach($section['data'] as $product)
                    @php
                        $productImage = $product->product_images->first() ?? null;
                    @endphp

                    <div class="col-md-3 mb-4">
                        <div class="card product-card">
                            <div class="product-image position-relative">
                                <a href="{{ route('front.product', $product->slug ?? '#') }}" class="product-img">
                                    @if($productImage && !empty($productImage->image))
                                        <img class="card-img-top" src="{{ asset('uploads/product/small/'.$productImage->image) }}" alt="{{ $product->title }}">
                                    @elseif(!empty($product->category->image))
                                        <img class="card-img-top" src="{{ asset('uploads/category/thumb/'.$product->category->image) }}" alt="{{ $product->category->name }}">
                                    @else
                                        <img class="card-img-top" src="{{ asset('uploads/img/public/default-150x150.png') }}" alt="Default">
                                    @endif
                                </a>

                                <a class="whishlist" href="javascript:void(0);"
                                   data-product-id="{{ $product->id }}"
                                   onclick="addToWishlist(this);"
                                   title="Add to wishlist">
                                    <i class="far fa-heart"></i>
                                </a>

                                @if($product->track_qty == 'Yes')
                                    @if($product->qty > 0)
                                        <a class="btn btn-dark w-100 mt-2 add-to-cart" href="javascript:void(0);" onclick="addToCart({{ $product->id }});">
                                            <i class="fa fa-shopping-cart"></i> Add To Cart
                                        </a>
                                    @else
                                        <a class="btn btn-dark w-100 mt-2 disabled" href="javascript:void(0);">Out of Stock</a>
                                    @endif
                                @else
                                    <a class="btn btn-dark w-100 mt-2 add-to-cart" href="javascript:void(0);" onclick="addToCart({{ $product->id }});">
                                        <i class="fa fa-shopping-cart"></i> Add To Cart
                                    </a>
                                @endif
                            </div>

                            <div class="card-body text-center">
                                <h6 class="product-title">{{ $product->title }}</h6>
                                @if(!empty($product->compare_price) && $product->compare_price > 0)
                                    <del class="text-muted">₹{{ number_format($product->compare_price, 2) }}</del>
                                @endif
                                <p class="price text-success">₹{{ number_format($product->price, 2) }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-center">No products found.</p>
            @endif
        </div>
    </div>
</section>
@endforeach

<!-- Footer -->
<footer class="bg-dark mt-5">
    <div class="container pb-5 pt-3">
        <div class="row">
            <div class="col-md-4">
                <div class="footer-card text-white">
                    <h3>Get In Touch</h3>
                    <p>No dolore ipsum accusam no lorem.<br>
                    123 Street, New York, USA <br>
                    example@example.com <br>
                    +91 000 000 0000</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="footer-card text-white">
                    <h3>My Account</h3>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('account.login') }}" class="text-white">Login</a></li>
                        <li><a href="{{ route('account.register') }}" class="text-white">Register</a></li>
                        <li><a href="{{ route('account.orders') }}" class="text-white">My Orders</a></li>
                    </ul>
                </div>	
            </div>		
        </div>
    </div>

    <div class="copyright-area bg-black text-center text-white py-3">
        <p>© {{ date('Y') }} Online Shop. All Rights Reserved.</p>
    </div>
</footer>
@endsection

@section('customJs')
<script>
function addToWishlist(el) {
    if (typeof $ === 'undefined') {
        alert('jQuery is required for this action.');
        return;
    }

    var $el = $(el);
    var productId = $el.data('product-id');
    if (!productId) {
        alert('Product not found. Please refresh the page.');
        return;
    }

    if ($el.data('loading')) return;
    $el.data('loading', true);

    var originalHtml = $el.html();
    $el.html('<i class="fa fa-spinner fa-spin"></i>');

    $.ajax({
        url: "{{ route('front.addToWishlist') }}",
        method: "POST",
        data: {
            product_id: productId,
            _token: "{{ csrf_token() }}"
        },
        success: function(response) {
            if (response && response.status === true) {
                alert(response.message || 'Product added to wishlist!');
            } else {
                alert(response.message || 'Something went wrong.');
                if (response.code === 401) {
                    window.location.href = "{{ route('account.login') }}";
                }
            }
        },
        error: function(xhr) {
            if (xhr.status === 401) {
                alert('Please login to add items to wishlist.');
                window.location.href = "{{ route('account.login') }}";
            } else {
                alert('Something went wrong. Please try again.');
            }
        },
        complete: function() {
            $el.data('loading', false);
            $el.html(originalHtml);
        }
    });
}
function addToCart(productId) {
    if (typeof $ === 'undefined') {
        alert('jQuery is required for this action.');
        return;
    }

    if (!productId) {
        alert('Invalid product selected.');
        return;
    }

    // Button loader
    var $btn = $('a[onclick="addToCart(' + productId + ')"]');
    var originalHtml = $btn.html();
    $btn.html('<i class="fa fa-spinner fa-spin"></i> Adding...').attr('disabled', true);

  $.ajax({
    url: "{{ route('front.addToCart') }}",
    method: "POST",
    data: {
        product_id: productId,
        qty: 1, // or get from quantity input field
        _token: "{{ csrf_token() }}"
    },
    success: function(response) {
        if (response.status === true) {
            alert(response.message);
            $('.cart-count').text(response.cartCount);
        } else {
            alert(response.message + (response.error ? "\n" + response.error : ""));
        }
    },
    error: function(xhr) {
        console.error(xhr.responseText);
        alert("Something went wrong! Check console for details.");
    }
});

}

</script>
@endsection
